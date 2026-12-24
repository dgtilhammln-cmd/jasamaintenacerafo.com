<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Client;
use App\Models\Equipment;
use App\Models\GalleryProject;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class McpController extends Controller
{
    private const PROTOCOL_VERSION = '2025-03-26';

    private function mcpHeaders(): array
    {
        return [
            'Access-Control-Allow-Origin'   => '*',
            'Access-Control-Allow-Methods'  => 'GET, POST, DELETE, OPTIONS',
            'Access-Control-Allow-Headers'  => 'Content-Type, Authorization, X-MCP-Token, X-API-Key, Accept, Mcp-Session-Id, MCP-Protocol-Version',
            'Access-Control-Expose-Headers' => 'Mcp-Session-Id, MCP-Protocol-Version',
            'MCP-Protocol-Version'          => self::PROTOCOL_VERSION,
        ];
    }

    private function mcpJson(mixed $data, int $status = 200, array $extraHeaders = []): JsonResponse
    {
        return response()->json($data, $status, array_merge($this->mcpHeaders(), $extraHeaders));
    }

    private function mcpRpcResponse(Request $request, mixed $data, int $status = 200, array $extraHeaders = [])
    {
        $accept = strtolower((string) $request->header('Accept', ''));
        if ($status === 200 && str_contains($accept, 'text/event-stream') && !str_contains($accept, 'application/json')) {
            $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $sse  = "event: message\ndata: {$json}\n\n";
            return response($sse, 200, array_merge($this->mcpHeaders(), $extraHeaders, [
                'Content-Type'  => 'text/event-stream; charset=utf-8',
                'Cache-Control' => 'no-cache, no-transform',
            ]));
        }
        return $this->mcpJson($data, $status, $extraHeaders);
    }

    /**
     * Authenticate a Super Admin via email + password and issue a personal MCP Bearer token.
     */
    public function authenticate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $email = trim(strtolower($validated['email']));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (!$user || !Hash::check((string) $validated['password'], $user->password)) {
            return $this->mcpJson([
                'ok'    => false,
                'error' => 'Email atau password tidak valid.',
            ], 401);
        }

        if (!$user->is_active) {
            return $this->mcpJson([
                'ok'    => false,
                'error' => 'Akun pengguna tidak aktif.',
            ], 403);
        }

        if (!$user->canAccessMcp()) {
            return $this->mcpJson([
                'ok'    => false,
                'error' => 'Akses ditolak. Hanya Super Admin atau user yang diberi hak akses menu MCP di Peran & User.',
            ], 403);
        }

        $plainToken = 'mse_mcp_' . bin2hex(random_bytes(24));

        DB::table('users')->where('id', $user->id)->update([
            'mcp_token_hash'       => hash('sha256', $plainToken),
            'mcp_token_created_at' => now(),
        ]);

        return $this->mcpJson([
            'ok'         => true,
            'token_type' => 'Bearer',
            'token'      => $plainToken,
            'mcp_url'    => url('/mcp'),
            'user'       => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role,
            ],
        ]);
    }

    /**
     * Revoke the caller's active MCP Bearer token.
     */
    public function logout(Request $request): JsonResponse
    {
        [$user, $errorResponse] = $this->authenticateBearer($request);
        if ($errorResponse) {
            return $errorResponse;
        }

        DB::table('users')->where('id', $user->id)->update([
            'mcp_token_hash'       => null,
            'mcp_token_created_at' => null,
        ]);

        return $this->mcpJson([
            'ok'      => true,
            'message' => 'Token MCP berhasil dicabut.',
        ]);
    }

    /**
     * Streamable HTTP JSON-RPC 2.0 MCP Endpoint (Claude, ChatGPT, Gemini, Antigravity, Cursor, etc.).
     * Strictly requires an active Super Admin token.
     */
    public function handle(Request $request)
    {
        if ($request->isMethod('OPTIONS')) {
            return response('', 204, $this->mcpHeaders());
        }

        if ($request->isMethod('DELETE')) {
            [$user, $errorResponse] = $this->authenticateBearer($request);
            if ($errorResponse) {
                return $errorResponse;
            }
            return $this->mcpJson(['ok' => true, 'sessionClosed' => true]);
        }

        [$user, $errorResponse] = $this->authenticateBearer($request);
        if ($errorResponse) {
            return $errorResponse;
        }

        DB::table('users')->where('id', $user->id)->update([
            'mcp_token_last_used_at' => now(),
        ]);

        $sessionId = $request->header('Mcp-Session-Id') ?: ('mse-mcp-' . $user->id);

        if ($request->isMethod('GET')) {
            return $this->mcpJson([
                'name'            => 'jasamaintenancetrafo-mcp',
                'version'         => '1.0.0',
                'protocolVersion' => self::PROTOCOL_VERSION,
                'transports'      => ['streamable-http', 'stdio-bridge'],
                'authenticatedAs' => [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                    'role'  => $user->role,
                ],
                'tools_count'     => count($this->toolDefinitions()),
            ], 200, ['Mcp-Session-Id' => $sessionId]);
        }

        $payload = json_decode($request->getContent(), true);
        if (!is_array($payload)) {
            return $this->rpcError(null, -32700, 'Parse error: invalid JSON payload.');
        }

        // Batch request support
        if (array_is_list($payload)) {
            $responses = [];
            foreach ($payload as $item) {
                if (!is_array($item)) {
                    $responses[] = $this->rpcErrorPayload(null, -32600, 'Invalid Request');
                    continue;
                }
                $resp = $this->dispatchRpc($item, $user);
                if ($resp !== null) {
                    $responses[] = $resp;
                }
            }
            return $this->mcpRpcResponse($request, $responses, 200, ['Mcp-Session-Id' => $sessionId]);
        }

        $resp = $this->dispatchRpc($payload, $user);
        if ($resp === null) {
            return response('', 202, array_merge($this->mcpHeaders(), ['Mcp-Session-Id' => $sessionId]));
        }

        return $this->mcpRpcResponse($request, $resp, 200, ['Mcp-Session-Id' => $sessionId]);
    }

    /**
     * Authenticate Bearer / X-MCP-Token / X-API-Key / ?token= and enforce active superadmin role.
     *
     * @return array{0: ?User, 1: ?JsonResponse}
     */
    private function authenticateBearer(Request $request): array
    {
        $base = rtrim(config('app.url') ?: url('/'), '/');
        $wwwAuth = 'Bearer realm="jasamaintenancetrafo-mcp", resource_metadata="' . $base . '/.well-known/oauth-protected-resource"';

        $token = $request->bearerToken()
            ?: $request->header('X-MCP-Token')
            ?: $request->header('X-API-Key')
            ?: $request->query('token');

        if (!$token || !is_string($token)) {
            return [null, $this->mcpJson([
                'jsonrpc' => '2.0',
                'id'      => null,
                'error'   => [
                    'code'    => -32001,
                    'message' => 'Unauthorized: OAuth 2.1 or Super Admin Bearer token required.',
                ],
            ], 401, ['WWW-Authenticate' => $wwwAuth])];
        }

        $tokenHash = hash('sha256', trim($token));

        // 1. Check OAuth 2.1 access tokens (Gemini / Claude / ChatGPT Connected Apps)
        $oauthRow = DB::table('mcp_oauth_tokens')
            ->where('access_token_hash', $tokenHash)
            ->whereNull('revoked_at')
            ->first();

        if ($oauthRow) {
            if ($oauthRow->expires_at && now()->greaterThan($oauthRow->expires_at)) {
                return [null, $this->mcpJson([
                    'jsonrpc' => '2.0',
                    'id'      => null,
                    'error'   => ['code' => -32001, 'message' => 'Unauthorized: OAuth access token expired.'],
                ], 401, ['WWW-Authenticate' => $wwwAuth . ', error="invalid_token"'])];
            }

            $user = User::find($oauthRow->user_id);
            if (!$user || !$user->canAccessMcp()) {
                return [null, $this->mcpJson([
                    'jsonrpc' => '2.0',
                    'id'      => null,
                    'error'   => [
                        'code'    => -32003,
                        'message' => 'Forbidden: active Super Admin or user with MCP role permission is required.',
                    ],
                ], 403)];
            }

            DB::table('mcp_oauth_tokens')->where('id', $oauthRow->id)->update(['last_used_at' => now()]);
            return [$user, null];
        }

        // 2. Check direct personal MCP token stored on user record
        $user = User::where('mcp_token_hash', $tokenHash)->first();

        if (!$user) {
            return [null, $this->mcpJson([
                'jsonrpc' => '2.0',
                'id'      => null,
                'error'   => [
                    'code'    => -32001,
                    'message' => 'Unauthorized: invalid or revoked MCP token.',
                ],
            ], 401, ['WWW-Authenticate' => $wwwAuth . ', error="invalid_token"'])];
        }

        if (!$user->canAccessMcp()) {
            return [null, $this->mcpJson([
                'jsonrpc' => '2.0',
                'id'      => null,
                'error'   => [
                    'code'    => -32003,
                    'message' => 'Forbidden: active Super Admin or user with MCP role permission is required.',
                ],
            ], 403)];
        }

        return [$user, null];
    }

    private function dispatchRpc(array $rpc, User $user): ?array
    {
        $id     = $rpc['id'] ?? null;
        $method = $rpc['method'] ?? null;
        $params = $rpc['params'] ?? [];
        $hasId  = array_key_exists('id', $rpc);

        if (!is_string($method) || $method === '') {
            return $hasId ? $this->rpcErrorPayload($id, -32600, 'Invalid Request: missing method.') : null;
        }

        if (str_starts_with($method, 'notifications/')) {
            return null;
        }

        switch ($method) {
            case 'initialize':
                $requestedVersion = is_array($params) ? ($params['protocolVersion'] ?? self::PROTOCOL_VERSION) : self::PROTOCOL_VERSION;
                return $this->rpcResultPayload($id, [
                    'protocolVersion' => $requestedVersion ?: self::PROTOCOL_VERSION,
                    'capabilities'    => [
                        'tools' => ['listChanged' => false],
                    ],
                    'serverInfo'      => [
                        'name'    => 'jasamaintenancetrafo-mcp',
                        'version' => '1.0.0',
                    ],
                    'instructions'    => 'Authenticated Super Admin MCP server for jasamaintenancetrafo.com CMS CRUD operations.',
                ]);

            case 'ping':
                return $this->rpcResultPayload($id, (object) []);

            case 'tools/list':
                return $this->rpcResultPayload($id, [
                    'tools' => $this->toolDefinitions(),
                ]);

            case 'tools/call':
                $toolName = is_array($params) ? ($params['name'] ?? '') : '';
                $args     = is_array($params) ? ($params['arguments'] ?? []) : [];
                if (!is_string($toolName) || $toolName === '') {
                    return $this->rpcErrorPayload($id, -32602, 'Invalid params: tool name is required.');
                }
                if (!is_array($args)) {
                    $args = [];
                }
                try {
                    $result = $this->executeTool($toolName, $args, $user);
                    return $this->rpcResultPayload($id, [
                        'content' => [[
                            'type' => 'text',
                            'text' => json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT),
                        ]],
                        'isError' => false,
                    ]);
                } catch (\InvalidArgumentException $e) {
                    return $this->rpcResultPayload($id, [
                        'content' => [[
                            'type' => 'text',
                            'text' => 'Validation error: ' . $e->getMessage(),
                        ]],
                        'isError' => true,
                    ]);
                } catch (\Throwable $e) {
                    return $this->rpcResultPayload($id, [
                        'content' => [[
                            'type' => 'text',
                            'text' => 'Tool execution error: ' . $e->getMessage(),
                        ]],
                        'isError' => true,
                    ]);
                }

            default:
                return $hasId ? $this->rpcErrorPayload($id, -32601, "Method not found: {$method}") : null;
        }
    }

    private function rpcResultPayload(mixed $id, mixed $result): array
    {
        return ['jsonrpc' => '2.0', 'id' => $id, 'result' => $result];
    }

    private function rpcErrorPayload(mixed $id, int $code, string $message): array
    {
        return ['jsonrpc' => '2.0', 'id' => $id, 'error' => ['code' => $code, 'message' => $message]];
    }

    private function rpcError(mixed $id, int $code, string $message, int $httpStatus = 400): JsonResponse
    {
        return $this->mcpJson($this->rpcErrorPayload($id, $code, $message), $httpStatus);
    }

    private function executeTool(string $name, array $args, User $user): mixed
    {
        return match ($name) {
            'whoami'              => [
                'id'           => $user->id,
                'name'         => $user->name,
                'email'        => $user->email,
                'role'         => $user->role,
                'is_active'    => (bool) $user->is_active,
                'token_issued' => optional($user->mcp_token_created_at)->toIso8601String(),
                'last_used_at' => optional($user->mcp_token_last_used_at)->toIso8601String(),
            ],

            // Articles
            'articles_list'       => $this->articlesList($args),
            'article_get'         => $this->articleGet($args),
            'article_create'      => $this->articleCreate($args),
            'article_update'      => $this->articleUpdate($args),
            'article_delete'      => $this->articleDelete($args),

            // Services / Products
            'services_list'       => $this->servicesList($args),
            'service_get'         => $this->serviceGet($args),
            'service_create'      => $this->serviceCreate($args),
            'service_update'      => $this->serviceUpdate($args),
            'service_delete'      => $this->serviceDelete($args),

            // Categories
            'categories_list'     => $this->categoriesList($args),
            'category_get'        => $this->categoryGet($args),
            'category_create'     => $this->categoryCreate($args),
            'category_update'     => $this->categoryUpdate($args),
            'category_delete'     => $this->categoryDelete($args),

            // Equipment
            'equipment_list'      => $this->equipmentList($args),
            'equipment_create'    => $this->equipmentCreate($args),
            'equipment_update'    => $this->equipmentUpdate($args),
            'equipment_delete'    => $this->equipmentDelete($args),

            // Gallery
            'gallery_list'        => $this->galleryList($args),
            'gallery_create'      => $this->galleryCreate($args),
            'gallery_update'      => $this->galleryUpdate($args),
            'gallery_delete'      => $this->galleryDelete($args),

            // Projects
            'projects_list'       => $this->projectsList($args),
            'project_get'         => $this->projectGet($args),
            'project_create'      => $this->projectCreate($args),
            'project_update'      => $this->projectUpdate($args),
            'project_delete'      => $this->projectDelete($args),

            // Testimonials
            'testimonials_list'   => $this->testimonialsList($args),
            'testimonial_create'  => $this->testimonialCreate($args),
            'testimonial_update'  => $this->testimonialUpdate($args),
            'testimonial_delete'  => $this->testimonialDelete($args),

            // Clients
            'clients_list'        => $this->clientsList($args),
            'client_create'       => $this->clientCreate($args),
            'client_update'       => $this->clientUpdate($args),
            'client_delete'       => $this->clientDelete($args),

            // Leads
            'leads_list'          => $this->leadsList($args),
            'lead_update'         => $this->leadUpdate($args),
            'lead_delete'         => $this->leadDelete($args),

            [
                'name'        => 'projects_list',
                'description' => 'List track record engineering projects with category, year, and search filters.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => [
                        'search'    => ['type' => 'string'],
                        'category'  => ['type' => 'string'],
                        'year'      => ['type' => 'integer'],
                        'is_active' => ['type' => 'boolean'],
                        'limit'     => ['type' => 'integer', 'default' => 30],
                        'page'      => ['type' => 'integer', 'default' => 1],
                    ],
                ],
            ],
            [
                'name'        => 'project_get',
                'description' => 'Get full project details by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => ['id' => ['type' => 'integer'], 'slug' => ['type' => 'string']],
                ],
            ],
            [
                'name'        => 'project_create',
                'description' => 'Create a new track record project item.',
                'inputSchema' => [
                    'type'       => 'object',
                    'required'   => ['title'],
                    'properties' => [
                        'title'        => ['type' => 'string'],
                        'slug'         => ['type' => 'string'],
                        'category'     => ['type' => 'string'],
                        'year'         => ['type' => 'integer'],
                        'client'       => ['type' => 'string'],
                        'location'     => ['type' => 'string'],
                        'period'       => ['type' => 'string'],
                        'status'       => ['type' => 'string'],
                        'summary'      => ['type' => 'string'],
                        'description'  => ['type' => 'string'],
                        'highlights'   => ['type' => 'array', 'items' => ['type' => 'string']],
                        'is_featured'  => ['type' => 'boolean'],
                        'is_active'    => ['type' => 'boolean'],
                        'image_base64' => ['type' => 'string'],
                        'image_url'    => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'project_update',
                'description' => 'Update an existing project by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => [
                        'id'           => ['type' => 'integer'],
                        'slug'         => ['type' => 'string'],
                        'title'        => ['type' => 'string'],
                        'category'     => ['type' => 'string'],
                        'year'         => ['type' => 'integer'],
                        'client'       => ['type' => 'string'],
                        'location'     => ['type' => 'string'],
                        'period'       => ['type' => 'string'],
                        'status'       => ['type' => 'string'],
                        'summary'      => ['type' => 'string'],
                        'description'  => ['type' => 'string'],
                        'highlights'   => ['type' => 'array', 'items' => ['type' => 'string']],
                        'is_featured'  => ['type' => 'boolean'],
                        'is_active'    => ['type' => 'boolean'],
                        'image_base64' => ['type' => 'string'],
                        'image_url'    => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'project_delete',
                'description' => 'Delete a project by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => ['id' => ['type' => 'integer'], 'slug' => ['type' => 'string']],
                ],
            ],

            // Settings
            'settings_get'        => $this->settingsGet($args),
            'settings_set'        => $this->settingsSet($args),

            default               => throw new \InvalidArgumentException("Unknown tool: {$name}"),
        };
    }

    // =========================================================================
    // ARTICLES CRUD
    // =========================================================================

    private function articlesList(array $args): array
    {
        $limit = min(max((int) ($args['limit'] ?? 20), 1), 100);
        $page  = max((int) ($args['page'] ?? 1), 1);

        $q = Article::query()->select([
            'id', 'title', 'slug', 'excerpt', 'key_takeaways', 'category', 'tags', 'author',
            'image', 'is_published', 'published_at', 'views', 'show_toc', 'created_at', 'updated_at',
        ]);

        if (!empty($args['search'])) {
            $s = '%' . $args['search'] . '%';
            $q->where(fn ($sub) => $sub->where('title', 'like', $s)->orWhere('slug', 'like', $s));
        }
        if (!empty($args['category'])) {
            $q->where('category', $args['category']);
        }
        if (array_key_exists('is_published', $args)) {
            $q->where('is_published', (bool) $args['is_published']);
        }

        $p = $q->orderByDesc('published_at')->orderByDesc('id')->paginate($limit, ['*'], 'page', $page);
        return [
            'total' => $p->total(),
            'page'  => $p->currentPage(),
            'items' => $p->items(),
        ];
    }

    private function articleGet(array $args): array
    {
        $article = $this->findByIdOrSlug(Article::class, $args);
        $data = $article->toArray();
        $data['public_url'] = route('articles.show', $article->slug);
        return $data;
    }

    private function articleCreate(array $args): array
    {
        $title   = $this->requireString($args, 'title');
        $content = $this->requireString($args, 'content');
        $slug    = $this->uniqueSlug(Article::class, $args['slug'] ?? $title);

        $tags = $args['tags'] ?? null;
        if (is_string($tags)) {
            $tags = array_values(array_filter(array_map('trim', explode(',', $tags))));
        }

        $isPublished = (bool) ($args['is_published'] ?? false);
        $image = $this->handleImageInput($args, 'articles', $slug);

        $article = Article::create([
            'title'         => $title,
            'slug'          => $slug,
            'content'       => $content,
            'excerpt'       => $args['excerpt'] ?? Str::limit(strip_tags($content), 180),
            'key_takeaways' => $args['key_takeaways'] ?? null,
            'image'         => $image ?? ($args['image'] ?? null),
            'alt_text'      => $args['alt_text'] ?? $title,
            'category'      => $args['category'] ?? 'Edukasi',
            'tags'          => is_array($tags) ? $tags : null,
            'author'        => $args['author'] ?? 'Tim Teknis MSE',
            'is_published'  => $isPublished,
            'published_at'  => $args['published_at'] ?? ($isPublished ? now() : null),
            'meta_title'    => $args['meta_title'] ?? null,
            'meta_desc'     => $args['meta_desc'] ?? null,
            'meta_keywords' => $args['meta_keywords'] ?? null,
            'faqs'          => isset($args['faqs']) && is_array($args['faqs']) ? $args['faqs'] : null,
            'cta_button'    => isset($args['cta_button']) && is_array($args['cta_button']) ? $args['cta_button'] : null,
            'show_toc'      => (bool) ($args['show_toc'] ?? true),
        ]);

        Cache::forget('sitemap_xml_content');
        return ['created' => true, 'article' => $article->toArray(), 'public_url' => route('articles.show', $article->slug)];
    }

    private function articleUpdate(array $args): array
    {
        $article = $this->findByIdOrSlug(Article::class, $args);
        $data = [];

        foreach (['title', 'content', 'excerpt', 'key_takeaways', 'alt_text', 'category', 'author', 'meta_title', 'meta_desc', 'meta_keywords'] as $field) {
            if (array_key_exists($field, $args)) {
                $data[$field] = $args[$field];
            }
        }
        if (!empty($args['new_slug'])) {
            $data['slug'] = $this->uniqueSlug(Article::class, $args['new_slug'], $article->id);
        }
        if (array_key_exists('tags', $args)) {
            $tags = $args['tags'];
            $data['tags'] = is_string($tags)
                ? array_values(array_filter(array_map('trim', explode(',', $tags))))
                : (is_array($tags) ? $tags : null);
        }
        if (array_key_exists('is_published', $args)) {
            $data['is_published'] = (bool) $args['is_published'];
            if ($data['is_published'] && empty($article->published_at) && empty($args['published_at'])) {
                $data['published_at'] = now();
            }
        }
        if (array_key_exists('published_at', $args)) {
            $data['published_at'] = $args['published_at'];
        }
        if (array_key_exists('show_toc', $args)) {
            $data['show_toc'] = (bool) $args['show_toc'];
        }
        if (array_key_exists('faqs', $args)) {
            $data['faqs'] = is_array($args['faqs']) ? $args['faqs'] : null;
        }
        if (array_key_exists('cta_button', $args)) {
            $data['cta_button'] = is_array($args['cta_button']) ? $args['cta_button'] : null;
        }
        $image = $this->handleImageInput($args, 'articles', $data['slug'] ?? $article->slug);
        if ($image) {
            $data['image'] = $image;
        }

        $article->update($data);
        Cache::forget('sitemap_xml_content');

        return ['updated' => true, 'article' => $article->fresh()->toArray()];
    }

    private function articleDelete(array $args): array
    {
        $article = $this->findByIdOrSlug(Article::class, $args);
        $id = $article->id;
        $slug = $article->slug;
        $article->delete();
        Cache::forget('sitemap_xml_content');

        return ['deleted' => true, 'id' => $id, 'slug' => $slug];
    }

    // =========================================================================
    // SERVICES / PRODUCTS CRUD
    // =========================================================================

    private function servicesList(array $args): array
    {
        $limit = min(max((int) ($args['limit'] ?? 30), 1), 100);
        $page  = max((int) ($args['page'] ?? 1), 1);

        $q = Service::with('category:id,name,slug')->select([
            'id', 'service_category_id', 'name', 'slug', 'short_desc',
            'image', 'price', 'order', 'is_active', 'created_at', 'updated_at',
        ]);

        if (!empty($args['search'])) {
            $s = '%' . $args['search'] . '%';
            $q->where(fn ($sub) => $sub->where('name', 'like', $s)->orWhere('slug', 'like', $s));
        }
        if (!empty($args['category_id'])) {
            $q->where('service_category_id', (int) $args['category_id']);
        }
        if (array_key_exists('is_active', $args)) {
            $q->where('is_active', (bool) $args['is_active']);
        }

        $p = $q->orderBy('order')->orderBy('id')->paginate($limit, ['*'], 'page', $page);
        return [
            'total' => $p->total(),
            'page'  => $p->currentPage(),
            'items' => $p->items(),
        ];
    }

    private function serviceGet(array $args): array
    {
        $service = $this->findByIdOrSlug(Service::class, $args);
        $service->load('category:id,name,slug');
        $data = $service->toArray();
        $data['public_url'] = route('products.show', $service->slug);
        return $data;
    }

    private function serviceCreate(array $args): array
    {
        $name = $this->requireString($args, 'name');
        $slug = $this->uniqueSlug(Service::class, $args['slug'] ?? $name);
        $image = $this->handleImageInput($args, 'services', $slug);

        $service = Service::create([
            'service_category_id' => isset($args['service_category_id']) ? (int) $args['service_category_id'] : null,
            'name'                => $name,
            'slug'                => $slug,
            'short_desc'          => $args['short_desc'] ?? null,
            'description'         => $args['description'] ?? null,
            'image'               => $image ?? ($args['image'] ?? null),
            'specifications'      => isset($args['specifications']) && is_array($args['specifications']) ? $args['specifications'] : null,
            'faqs'                => isset($args['faqs']) && is_array($args['faqs']) ? $args['faqs'] : null,
            'price'               => isset($args['price']) ? (float) $args['price'] : null,
            'icon'                => $args['icon'] ?? null,
            'order'               => (int) ($args['order'] ?? 0),
            'is_active'           => (bool) ($args['is_active'] ?? true),
            'meta_title'          => $args['meta_title'] ?? null,
            'meta_desc'           => $args['meta_desc'] ?? null,
            'meta_keywords'       => $args['meta_keywords'] ?? null,
        ]);

        $this->clearServiceCaches();
        return ['created' => true, 'service' => $service->toArray(), 'public_url' => route('products.show', $service->slug)];
    }

    private function serviceUpdate(array $args): array
    {
        $service = $this->findByIdOrSlug(Service::class, $args);
        $data = [];

        foreach (['name', 'short_desc', 'description', 'icon', 'meta_title', 'meta_desc', 'meta_keywords'] as $field) {
            if (array_key_exists($field, $args)) {
                $data[$field] = $args[$field];
            }
        }
        if (array_key_exists('service_category_id', $args)) {
            $data['service_category_id'] = $args['service_category_id'] !== null ? (int) $args['service_category_id'] : null;
        }
        if (!empty($args['new_slug'])) {
            $data['slug'] = $this->uniqueSlug(Service::class, $args['new_slug'], $service->id);
        }
        if (array_key_exists('price', $args)) {
            $data['price'] = $args['price'] !== null ? (float) $args['price'] : null;
        }
        if (array_key_exists('order', $args)) {
            $data['order'] = (int) $args['order'];
        }
        if (array_key_exists('is_active', $args)) {
            $data['is_active'] = (bool) $args['is_active'];
        }
        foreach (['specifications', 'faqs', 'gallery'] as $jsonField) {
            if (array_key_exists($jsonField, $args)) {
                $data[$jsonField] = is_array($args[$jsonField]) ? $args[$jsonField] : null;
            }
        }
        $image = $this->handleImageInput($args, 'services', $data['slug'] ?? $service->slug);
        if ($image) {
            $data['image'] = $image;
        }

        $service->update($data);
        $this->clearServiceCaches();
        return ['updated' => true, 'service' => $service->fresh()->toArray()];
    }

    private function serviceDelete(array $args): array
    {
        $service = $this->findByIdOrSlug(Service::class, $args);
        $id = $service->id;
        $slug = $service->slug;
        $service->delete();
        $this->clearServiceCaches();

        return ['deleted' => true, 'id' => $id, 'slug' => $slug];
    }

    private function clearServiceCaches(): void
    {
        Cache::forget('home_page_data');
        Cache::forget('services_page_data');
        Cache::forget('sitemap_xml_content');
    }

    // =========================================================================
    // SERVICE CATEGORIES CRUD
    // =========================================================================

    private function categoriesList(array $args): array
    {
        $q = ServiceCategory::withCount('services');
        if (!empty($args['search'])) {
            $s = '%' . $args['search'] . '%';
            $q->where(fn ($sub) => $sub->where('name', 'like', $s)->orWhere('slug', 'like', $s));
        }
        return ['items' => $q->orderBy('name')->get()->toArray()];
    }

    private function categoryGet(array $args): array
    {
        $cat = $this->findByIdOrSlug(ServiceCategory::class, $args);
        $cat->load('services:id,service_category_id,name,slug,is_active');
        $data = $cat->toArray();
        $data['public_url'] = route('products.category', $cat->slug);
        return $data;
    }

    private function categoryCreate(array $args): array
    {
        $name  = $this->requireString($args, 'name');
        $slug  = $this->uniqueSlug(ServiceCategory::class, $args['slug'] ?? $name);
        $image = $this->handleImageInput($args, 'categories', $slug);

        $cat = ServiceCategory::create([
            'name'          => $name,
            'slug'          => $slug,
            'description'   => $args['description'] ?? null,
            'image'         => $image ?? ($args['image'] ?? null),
            'parent_id'     => isset($args['parent_id']) ? (int) $args['parent_id'] : null,
            'meta_title'    => $args['meta_title'] ?? null,
            'meta_desc'     => $args['meta_desc'] ?? null,
            'meta_keywords' => $args['meta_keywords'] ?? null,
        ]);

        $this->clearServiceCaches();
        return ['created' => true, 'category' => $cat->toArray(), 'public_url' => route('products.category', $cat->slug)];
    }

    private function categoryUpdate(array $args): array
    {
        $cat = $this->findByIdOrSlug(ServiceCategory::class, $args);
        $data = [];
        foreach (['name', 'description', 'meta_title', 'meta_desc', 'meta_keywords'] as $field) {
            if (array_key_exists($field, $args)) {
                $data[$field] = $args[$field];
            }
        }
        if (array_key_exists('parent_id', $args)) {
            $data['parent_id'] = $args['parent_id'] !== null ? (int) $args['parent_id'] : null;
        }
        if (!empty($args['new_slug'])) {
            $data['slug'] = $this->uniqueSlug(ServiceCategory::class, $args['new_slug'], $cat->id);
        }
        $image = $this->handleImageInput($args, 'categories', $data['slug'] ?? $cat->slug);
        if ($image) {
            $data['image'] = $image;
        }

        $cat->update($data);
        $this->clearServiceCaches();
        return ['updated' => true, 'category' => $cat->fresh()->toArray()];
    }

    private function categoryDelete(array $args): array
    {
        $cat = $this->findByIdOrSlug(ServiceCategory::class, $args);
        $id = $cat->id;
        $slug = $cat->slug;
        $cat->delete();
        $this->clearServiceCaches();

        return ['deleted' => true, 'id' => $id, 'slug' => $slug];
    }

    // =========================================================================
    // EQUIPMENT CRUD
    // =========================================================================

    private function equipmentList(array $args): array
    {
        $limit = min(max((int) ($args['limit'] ?? 30), 1), 100);
        $page  = max((int) ($args['page'] ?? 1), 1);

        $q = Equipment::query();
        if (!empty($args['search'])) {
            $s = '%' . $args['search'] . '%';
            $q->where(fn ($sub) => $sub->where('name', 'like', $s)->orWhere('brand', 'like', $s)->orWhere('model_type', 'like', $s));
        }
        if (!empty($args['category'])) {
            $q->where('category', $args['category']);
        }
        if (array_key_exists('is_active', $args)) {
            $q->where('is_active', (bool) $args['is_active']);
        }

        $p = $q->orderBy('order')->orderBy('brand')->paginate($limit, ['*'], 'page', $page);
        return ['total' => $p->total(), 'page' => $p->currentPage(), 'items' => $p->items()];
    }

    private function equipmentCreate(array $args): array
    {
        $name  = $this->requireString($args, 'name');
        $brand = $this->requireString($args, 'brand');
        $cat   = $this->requireString($args, 'category');
        $slug  = $this->uniqueSlug(Equipment::class, $args['slug'] ?? ($name . '-' . $brand));
        $image = $this->handleImageInput($args, 'equipment', $slug);

        $eq = Equipment::create([
            'name'               => $name,
            'slug'               => $slug,
            'brand'              => $brand,
            'model_type'         => $args['model_type'] ?? null,
            'category'           => $cat,
            'specs'              => $args['specs'] ?? null,
            'description'        => $args['description'] ?? null,
            'image'              => $image ?? ($args['image'] ?? null),
            'calibration_status' => $args['calibration_status'] ?? 'Terkalibrasi Berkala',
            'ownership'          => $args['ownership'] ?? 'Milik Sendiri',
            'order'              => (int) ($args['order'] ?? 0),
            'is_active'          => (bool) ($args['is_active'] ?? true),
            'is_featured'        => (bool) ($args['is_featured'] ?? false),
        ]);

        Cache::forget('equipment_all');
        return ['created' => true, 'equipment' => $eq->toArray()];
    }

    private function equipmentUpdate(array $args): array
    {
        $eq = $this->findByIdOrSlug(Equipment::class, $args);
        $data = [];
        foreach (['name', 'brand', 'model_type', 'category', 'specs', 'description', 'calibration_status', 'ownership'] as $field) {
            if (array_key_exists($field, $args)) {
                $data[$field] = $args[$field];
            }
        }
        foreach (['is_active', 'is_featured'] as $boolField) {
            if (array_key_exists($boolField, $args)) {
                $data[$boolField] = (bool) $args[$boolField];
            }
        }
        if (array_key_exists('order', $args)) {
            $data['order'] = (int) $args['order'];
        }
        $image = $this->handleImageInput($args, 'equipment', $eq->slug);
        if ($image) {
            $data['image'] = $image;
        }

        $eq->update($data);
        Cache::forget('equipment_all');
        return ['updated' => true, 'equipment' => $eq->fresh()->toArray()];
    }

    private function equipmentDelete(array $args): array
    {
        $eq = $this->findByIdOrSlug(Equipment::class, $args);
        $id = $eq->id;
        $eq->delete();
        Cache::forget('equipment_all');
        return ['deleted' => true, 'id' => $id];
    }

    // =========================================================================
    // GALLERY CRUD
    // =========================================================================

    private function galleryList(array $args): array
    {
        $limit = min(max((int) ($args['limit'] ?? 30), 1), 100);
        $page  = max((int) ($args['page'] ?? 1), 1);

        $q = GalleryProject::query();
        if (!empty($args['search'])) {
            $s = '%' . $args['search'] . '%';
            $q->where(fn ($sub) => $sub->where('title', 'like', $s)->orWhere('client', 'like', $s));
        }
        if (!empty($args['category'])) {
            $q->where('category', $args['category']);
        }
        if (array_key_exists('is_active', $args)) {
            $q->where('is_active', (bool) $args['is_active']);
        }

        $p = $q->orderBy('order')->orderByDesc('id')->paginate($limit, ['*'], 'page', $page);
        return ['total' => $p->total(), 'page' => $p->currentPage(), 'items' => $p->items()];
    }

    private function galleryCreate(array $args): array
    {
        $title = $this->requireString($args, 'title');
        $slug  = $this->uniqueSlug(GalleryProject::class, $args['slug'] ?? $title);
        $image = $this->handleImageInput($args, 'gallery', $slug);

        $gp = GalleryProject::create([
            'title'         => $title,
            'slug'          => $slug,
            'description'   => $args['description'] ?? null,
            'content'       => $args['content'] ?? null,
            'image'         => $image ?? ($args['image'] ?? ''),
            'alt_text'      => $args['alt_text'] ?? $title,
            'category'      => $args['category'] ?? 'maintenance',
            'client'        => $args['client'] ?? null,
            'location'      => $args['location'] ?? null,
            'year'          => isset($args['year']) ? (int) $args['year'] : (int) date('Y'),
            'order'         => (int) ($args['order'] ?? 0),
            'is_active'     => (bool) ($args['is_active'] ?? true),
            'is_published'  => (bool) ($args['is_published'] ?? true),
            'is_featured'   => (bool) ($args['is_featured'] ?? false),
            'meta_title'    => $args['meta_title'] ?? null,
            'meta_desc'     => $args['meta_desc'] ?? null,
            'meta_keywords' => $args['meta_keywords'] ?? null,
            'tags'          => $args['tags'] ?? null,
        ]);

        Cache::forget('home_gallery');
        Cache::forget('sitemap_xml_content');
        return ['created' => true, 'project' => $gp->toArray()];
    }

    private function galleryUpdate(array $args): array
    {
        $gp = $this->findByIdOrSlug(GalleryProject::class, $args);
        $data = [];
        foreach (['title', 'description', 'content', 'alt_text', 'category', 'client', 'location', 'meta_title', 'meta_desc', 'meta_keywords', 'tags'] as $field) {
            if (array_key_exists($field, $args)) {
                $data[$field] = $args[$field];
            }
        }
        foreach (['is_active', 'is_published', 'is_featured'] as $boolField) {
            if (array_key_exists($boolField, $args)) {
                $data[$boolField] = (bool) $args[$boolField];
            }
        }
        if (array_key_exists('year', $args)) {
            $data['year'] = $args['year'] !== null ? (int) $args['year'] : null;
        }
        if (array_key_exists('order', $args)) {
            $data['order'] = (int) $args['order'];
        }
        $image = $this->handleImageInput($args, 'gallery', $gp->slug);
        if ($image) {
            $data['image'] = $image;
        }

        $gp->update($data);
        Cache::forget('home_gallery');
        Cache::forget('sitemap_xml_content');
        return ['updated' => true, 'project' => $gp->fresh()->toArray()];
    }

    private function galleryDelete(array $args): array
    {
        $gp = $this->findByIdOrSlug(GalleryProject::class, $args);
        $id = $gp->id;
        $gp->delete();
        Cache::forget('home_gallery');
        Cache::forget('sitemap_xml_content');
        return ['deleted' => true, 'id' => $id];
    }

    // =========================================================================
    // TESTIMONIALS CRUD
    // =========================================================================

    private function testimonialsList(array $args): array
    {
        $limit = min(max((int) ($args['limit'] ?? 30), 1), 100);
        $page  = max((int) ($args['page'] ?? 1), 1);

        $q = Testimonial::query();
        if (array_key_exists('is_active', $args)) {
            $q->where('is_active', (bool) $args['is_active']);
        }
        $p = $q->orderBy('order')->orderByDesc('id')->paginate($limit, ['*'], 'page', $page);
        return ['total' => $p->total(), 'page' => $p->currentPage(), 'items' => $p->items()];
    }

    private function testimonialCreate(array $args): array
    {
        $name    = $this->requireString($args, 'name');
        $content = $this->requireString($args, 'content');
        $photo   = $this->handleImageInput($args, 'testimonials', Str::slug($name));

        $item = Testimonial::create([
            'name'      => $name,
            'company'   => $args['company'] ?? null,
            'position'  => $args['position'] ?? null,
            'content'   => $content,
            'rating'    => min(max((int) ($args['rating'] ?? 5), 1), 5),
            'photo'     => $photo ?? ($args['photo'] ?? null),
            'order'     => (int) ($args['order'] ?? 0),
            'is_active' => (bool) ($args['is_active'] ?? true),
        ]);

        Cache::forget('home_page_data');
        return ['created' => true, 'testimonial' => $item->toArray()];
    }

    private function testimonialUpdate(array $args): array
    {
        $item = Testimonial::findOrFail((int) ($args['id'] ?? 0));
        $data = [];
        foreach (['name', 'company', 'position', 'content'] as $field) {
            if (array_key_exists($field, $args)) {
                $data[$field] = $args[$field];
            }
        }
        if (array_key_exists('rating', $args)) {
            $data['rating'] = min(max((int) $args['rating'], 1), 5);
        }
        if (array_key_exists('order', $args)) {
            $data['order'] = (int) $args['order'];
        }
        if (array_key_exists('is_active', $args)) {
            $data['is_active'] = (bool) $args['is_active'];
        }
        $photo = $this->handleImageInput($args, 'testimonials', Str::slug($data['name'] ?? $item->name));
        if ($photo) {
            $data['photo'] = $photo;
        }

        $item->update($data);
        Cache::forget('home_page_data');
        return ['updated' => true, 'testimonial' => $item->fresh()->toArray()];
    }

    private function testimonialDelete(array $args): array
    {
        $item = Testimonial::findOrFail((int) ($args['id'] ?? 0));
        $id = $item->id;
        $item->delete();
        Cache::forget('home_page_data');
        return ['deleted' => true, 'id' => $id];
    }

    // =========================================================================
    // CLIENTS CRUD
    // =========================================================================

    private function clientsList(array $args): array
    {
        $limit = min(max((int) ($args['limit'] ?? 50), 1), 200);
        $page  = max((int) ($args['page'] ?? 1), 1);

        $q = Client::query();
        if (!empty($args['search'])) {
            $s = '%' . $args['search'] . '%';
            $q->where(fn ($sub) => $sub->where('name', 'like', $s)->orWhere('city', 'like', $s)->orWhere('industry', 'like', $s));
        }
        if (array_key_exists('is_active', $args)) {
            $q->where('is_active', (bool) $args['is_active']);
        }
        $p = $q->orderBy('order')->orderBy('name')->paginate($limit, ['*'], 'page', $page);
        return ['total' => $p->total(), 'page' => $p->currentPage(), 'items' => $p->items()];
    }

    private function clientCreate(array $args): array
    {
        $name = $this->requireString($args, 'name');
        $logo = $this->handleImageInput($args, 'clients', Str::slug($name));

        $client = Client::create([
            'name'      => $name,
            'logo'      => $logo ?? ($args['logo'] ?? null),
            'alt_text'  => $args['alt_text'] ?? $name,
            'city'      => $args['city'] ?? null,
            'industry'  => $args['industry'] ?? null,
            'order'     => (int) ($args['order'] ?? 0),
            'is_active' => (bool) ($args['is_active'] ?? true),
        ]);

        Cache::forget('home_page_data');
        return ['created' => true, 'client' => $client->toArray()];
    }

    private function clientUpdate(array $args): array
    {
        $client = Client::findOrFail((int) ($args['id'] ?? 0));
        $data = [];
        foreach (['name', 'alt_text', 'city', 'industry'] as $field) {
            if (array_key_exists($field, $args)) {
                $data[$field] = $args[$field];
            }
        }
        if (array_key_exists('order', $args)) {
            $data['order'] = (int) $args['order'];
        }
        if (array_key_exists('is_active', $args)) {
            $data['is_active'] = (bool) $args['is_active'];
        }
        $logo = $this->handleImageInput($args, 'clients', Str::slug($data['name'] ?? $client->name));
        if ($logo) {
            $data['logo'] = $logo;
        }

        $client->update($data);
        Cache::forget('home_page_data');
        return ['updated' => true, 'client' => $client->fresh()->toArray()];
    }

    private function clientDelete(array $args): array
    {
        $client = Client::findOrFail((int) ($args['id'] ?? 0));
        $id = $client->id;
        $client->delete();
        Cache::forget('home_page_data');
        return ['deleted' => true, 'id' => $id];
    }

    // =========================================================================
    // LEADS READ / UPDATE / DELETE
    // =========================================================================

    private function leadsList(array $args): array
    {
        $limit = min(max((int) ($args['limit'] ?? 30), 1), 100);
        $page  = max((int) ($args['page'] ?? 1), 1);

        $q = Lead::query();
        if (!empty($args['status'])) {
            $q->where('status', $args['status']);
        }
        if (!empty($args['search'])) {
            $s = '%' . $args['search'] . '%';
            $q->where(fn ($sub) => $sub->where('name', 'like', $s)->orWhere('company', 'like', $s)->orWhere('phone', 'like', $s)->orWhere('ref_code', 'like', $s));
        }

        $p = $q->orderByDesc('id')->paginate($limit, ['*'], 'page', $page);
        return ['total' => $p->total(), 'page' => $p->currentPage(), 'items' => $p->items()];
    }

    private function leadUpdate(array $args): array
    {
        $lead = Lead::findOrFail((int) ($args['id'] ?? 0));
        $data = [];
        if (array_key_exists('status', $args)) {
            $allowed = ['new', 'contacted', 'closed'];
            if (!in_array($args['status'], $allowed, true)) {
                throw new \InvalidArgumentException('status must be one of: new, contacted, closed');
            }
            $data['status'] = $args['status'];
        }
        if (array_key_exists('notes', $args)) {
            $data['notes'] = $args['notes'];
        }
        $lead->update($data);
        return ['updated' => true, 'lead' => $lead->fresh()->toArray()];
    }

    private function leadDelete(array $args): array
    {
        $lead = Lead::findOrFail((int) ($args['id'] ?? 0));
        $id = $lead->id;
        $lead->delete();
        return ['deleted' => true, 'id' => $id];
    }

    // =========================================================================
    // PROJECTS CRUD
    // =========================================================================

    private function projectsList(array $args): array
    {
        $limit = min(max((int) ($args['limit'] ?? 30), 1), 100);
        $page  = max((int) ($args['page'] ?? 1), 1);

        $q = Project::query();
        if (!empty($args['search'])) {
            $s = '%' . $args['search'] . '%';
            $q->where(fn ($sub) => $sub->where('title', 'like', $s)->orWhere('client', 'like', $s)->orWhere('location', 'like', $s));
        }
        if (!empty($args['category'])) {
            $q->where('category', $args['category']);
        }
        if (!empty($args['year'])) {
            $q->where('year', (int) $args['year']);
        }
        if (array_key_exists('is_active', $args)) {
            $q->where('is_active', (bool) $args['is_active']);
        }

        $p = $q->ordered()->paginate($limit, ['*'], 'page', $page);
        return ['total' => $p->total(), 'page' => $p->currentPage(), 'items' => $p->items()];
    }

    private function projectGet(array $args): array
    {
        $proj = $this->findByIdOrSlug(Project::class, $args);
        $data = $proj->toArray();
        $data['public_url'] = route('projects.show', $proj->slug);
        return $data;
    }

    private function projectCreate(array $args): array
    {
        $title = $this->requireString($args, 'title');
        $slug  = $this->uniqueSlug(Project::class, $args['slug'] ?? $title);
        $image = $this->handleImageInput($args, 'projects', $slug);

        $proj = Project::create([
            'title'         => $title,
            'slug'          => $slug,
            'category'      => $args['category'] ?? 'Maintenance',
            'year'          => isset($args['year']) ? (int) $args['year'] : (int) date('Y'),
            'client'        => $args['client'] ?? null,
            'location'      => $args['location'] ?? null,
            'period'        => $args['period'] ?? null,
            'status'        => $args['status'] ?? 'Selesai',
            'summary'       => $args['summary'] ?? null,
            'description'   => $args['description'] ?? null,
            'highlights'    => isset($args['highlights']) && is_array($args['highlights']) ? $args['highlights'] : [],
            'image'         => $image ?? ($args['image'] ?? null),
            'meta_title'    => $args['meta_title'] ?? null,
            'meta_desc'     => $args['meta_desc'] ?? null,
            'meta_keywords' => $args['meta_keywords'] ?? null,
            'order'         => (int) ($args['order'] ?? 0),
            'is_featured'   => (bool) ($args['is_featured'] ?? false),
            'is_active'     => (bool) ($args['is_active'] ?? true),
        ]);

        return ['created' => true, 'project' => $proj->toArray(), 'public_url' => route('projects.show', $proj->slug)];
    }

    private function projectUpdate(array $args): array
    {
        $proj = $this->findByIdOrSlug(Project::class, $args);
        $data = [];
        foreach (['title', 'category', 'client', 'location', 'period', 'status', 'summary', 'description', 'meta_title', 'meta_desc', 'meta_keywords'] as $field) {
            if (array_key_exists($field, $args)) {
                $data[$field] = $args[$field];
            }
        }
        foreach (['is_active', 'is_featured'] as $boolField) {
            if (array_key_exists($boolField, $args)) {
                $data[$boolField] = (bool) $args[$boolField];
            }
        }
        if (array_key_exists('year', $args)) {
            $data['year'] = $args['year'] !== null ? (int) $args['year'] : null;
        }
        if (array_key_exists('order', $args)) {
            $data['order'] = (int) $args['order'];
        }
        if (array_key_exists('highlights', $args)) {
            $data['highlights'] = is_array($args['highlights']) ? $args['highlights'] : [];
        }
        $image = $this->handleImageInput($args, 'projects', $proj->slug);
        if ($image) {
            $data['image'] = $image;
        }

        $proj->update($data);
        return ['updated' => true, 'project' => $proj->fresh()->toArray()];
    }

    private function projectDelete(array $args): array
    {
        $proj = $this->findByIdOrSlug(Project::class, $args);
        $id = $proj->id;
        $proj->delete();
        return ['deleted' => true, 'id' => $id];
    }

    // =========================================================================
    // SETTINGS READ / UPSERT
    // =========================================================================

    private function settingsGet(array $args): array
    {
        $q = Setting::query();
        if (!empty($args['group'])) {
            $q->where('group', $args['group']);
        }
        if (!empty($args['keys']) && is_array($args['keys'])) {
            $q->whereIn('key', $args['keys']);
        }
        return ['settings' => $q->orderBy('group')->orderBy('key')->get(['key', 'value', 'type', 'group', 'label'])->toArray()];
    }

    private function settingsSet(array $args): array
    {
        $items = $args['items'] ?? null;
        if (is_string($items)) {
            $decoded = json_decode($items, true);
            if (is_array($decoded)) {
                $items = $decoded;
            }
        }
        if (!is_array($items) || empty($items)) {
            throw new \InvalidArgumentException('items map (key => value) is required.');
        }

        $blockedPrefixes = ['app_', 'db_', 'mcp_'];
        $updatedKeys = [];

        foreach ($items as $key => $value) {
            if (!is_string($key) || $key === '') {
                continue;
            }
            $lower = strtolower($key);
            foreach ($blockedPrefixes as $bp) {
                if (str_starts_with($lower, $bp)) {
                    throw new \InvalidArgumentException("Protected setting key cannot be modified: {$key}");
                }
            }
            Setting::set($key, is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : (string) $value);
            $updatedKeys[] = $key;
        }

        Setting::clearCache();
        Cache::forget('home_page_data');
        return ['updated' => true, 'keys' => $updatedKeys];
    }

    // =========================================================================
    // HELPERS
    // =========================================================================

    private function requireString(array $args, string $key): string
    {
        $val = trim((string) ($args[$key] ?? ''));
        if ($val === '') {
            throw new \InvalidArgumentException("Missing required string argument: {$key}");
        }
        return $val;
    }

    private function findByIdOrSlug(string $modelClass, array $args): mixed
    {
        if (!empty($args['id'])) {
            $record = $modelClass::find((int) $args['id']);
            if (!$record) {
                throw new \InvalidArgumentException(class_basename($modelClass) . " ID {$args['id']} not found.");
            }
            return $record;
        }
        if (!empty($args['slug'])) {
            $record = $modelClass::where('slug', $args['slug'])->first();
            if (!$record) {
                throw new \InvalidArgumentException(class_basename($modelClass) . " slug '{$args['slug']}' not found.");
            }
            return $record;
        }
        throw new \InvalidArgumentException('Either id or slug must be provided.');
    }

    private function uniqueSlug(string $modelClass, string $raw, ?int $ignoreId = null): string
    {
        $base = Str::slug($raw) ?: ('item-' . time());
        $slug = $base;
        $i = 1;
        while (
            $modelClass::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    private function handleImageInput(array $args, string $folder, string $baseName): ?string
    {
        $binary = null;

        if (!empty($args['image_base64']) && is_string($args['image_base64'])) {
            $raw = $args['image_base64'];
            if (str_contains($raw, ',')) {
                $raw = explode(',', $raw, 2)[1];
            }
            $decoded = base64_decode($raw, true);
            if ($decoded === false || strlen($decoded) > 5 * 1024 * 1024) {
                throw new \InvalidArgumentException('Invalid or oversized image_base64 (max 5MB).');
            }
            $binary = $decoded;
        } elseif (!empty($args['image_url']) && is_string($args['image_url'])) {
            $url = trim($args['image_url']);
            $parts = parse_url($url);
            if (!$parts || !in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true) || empty($parts['host'])) {
                throw new \InvalidArgumentException('image_url must be a valid http/https URL.');
            }
            $ip = gethostbyname($parts['host']);
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                throw new \InvalidArgumentException('Refused image_url resolving to private/local IP range.');
            }
            $ctx = stream_context_create(['http' => ['timeout' => 15, 'max_redirects' => 2]]);
            $fetched = @file_get_contents($url, false, $ctx);
            if ($fetched === false || strlen($fetched) > 5 * 1024 * 1024) {
                throw new \InvalidArgumentException('Failed downloading image_url or size exceeded 5MB.');
            }
            $binary = $fetched;
        }

        if ($binary === null) {
            return null;
        }

        $cleanName = preg_replace('/[^a-zA-Z0-9_\-]/', '-', $baseName) ?: 'img';
        $img = @imagecreatefromstring($binary);
        if (!$img) {
            throw new \InvalidArgumentException('Decoded bytes are not a valid raster image.');
        }

        $w = imagesx($img);
        $h = imagesy($img);
        $maxW = 1600;
        if ($w > $maxW) {
            $nh = (int) round(($h / $w) * $maxW);
            $resized = imagecreatetruecolor($maxW, $nh);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $img, 0, 0, 0, 0, $maxW, $nh, $w, $h);
            imagedestroy($img);
            $img = $resized;
        } else {
            imagepalettetotruecolor($img);
            imagealphablending($img, true);
            imagesavealpha($img, true);
        }

        ob_start();
        imagewebp($img, null, 82);
        $webpData = ob_get_clean();
        imagedestroy($img);

        $path = "{$folder}/{$cleanName}_" . time() . '.webp';
        Storage::disk('public')->put($path, $webpData);
        return $path;
    }

    // =========================================================================
    // MCP TOOL SCHEMAS
    // =========================================================================

    private function toolDefinitions(): array
    {
        return [
            [
                'name'        => 'whoami',
                'description' => 'Return the currently authenticated Super Admin user identity and MCP token timestamps.',
                'inputSchema' => ['type' => 'object', 'properties' => (object) []],
            ],

            // Articles
            [
                'name'        => 'articles_list',
                'description' => 'List blog articles with optional search, category, published filter, and pagination.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => [
                        'search'       => ['type' => 'string'],
                        'category'     => ['type' => 'string'],
                        'is_published' => ['type' => 'boolean'],
                        'limit'        => ['type' => 'integer', 'default' => 20],
                        'page'         => ['type' => 'integer', 'default' => 1],
                    ],
                ],
            ],
            [
                'name'        => 'article_get',
                'description' => 'Get full article details by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => ['id' => ['type' => 'integer'], 'slug' => ['type' => 'string']],
                ],
            ],
            [
                'name'        => 'article_create',
                'description' => 'Create a new article (HTML content supported) with optional SEO meta, FAQs, TOC toggle, and image.',
                'inputSchema' => [
                    'type'       => 'object',
                    'required'   => ['title', 'content'],
                    'properties' => [
                        'title'         => ['type' => 'string'],
                        'content'       => ['type' => 'string', 'description' => 'HTML article body'],
                        'slug'          => ['type' => 'string'],
                        'excerpt'       => ['type' => 'string'],
                        'key_takeaways' => ['type' => 'string', 'description' => 'Ringkasan Teknis (Key Takeaways) shown in the highlight box; separate points with newlines'],
                        'category'      => ['type' => 'string'],
                        'tags'          => ['type' => 'array', 'items' => ['type' => 'string']],
                        'author'        => ['type' => 'string'],
                        'is_published'  => ['type' => 'boolean', 'default' => false],
                        'published_at'  => ['type' => 'string'],
                        'show_toc'      => ['type' => 'boolean', 'default' => true],
                        'meta_title'    => ['type' => 'string'],
                        'meta_desc'     => ['type' => 'string'],
                        'meta_keywords' => ['type' => 'string'],
                        'alt_text'      => ['type' => 'string'],
                        'faqs'          => ['type' => 'array', 'items' => ['type' => 'object']],
                        'cta_button'    => ['type' => 'object'],
                        'image_base64'  => ['type' => 'string'],
                        'image_url'     => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'article_update',
                'description' => 'Update an existing article identified by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => [
                        'id'            => ['type' => 'integer'],
                        'slug'          => ['type' => 'string'],
                        'new_slug'      => ['type' => 'string'],
                        'title'         => ['type' => 'string'],
                        'content'       => ['type' => 'string'],
                        'excerpt'       => ['type' => 'string'],
                        'key_takeaways' => ['type' => 'string', 'description' => 'Ringkasan Teknis (Key Takeaways) shown in the highlight box; separate points with newlines'],
                        'category'      => ['type' => 'string'],
                        'tags'          => ['type' => 'array', 'items' => ['type' => 'string']],
                        'author'        => ['type' => 'string'],
                        'is_published'  => ['type' => 'boolean'],
                        'published_at'  => ['type' => 'string'],
                        'show_toc'      => ['type' => 'boolean'],
                        'meta_title'    => ['type' => 'string'],
                        'meta_desc'     => ['type' => 'string'],
                        'meta_keywords' => ['type' => 'string'],
                        'alt_text'      => ['type' => 'string'],
                        'faqs'          => ['type' => 'array', 'items' => ['type' => 'object']],
                        'cta_button'    => ['type' => 'object'],
                        'image_base64'  => ['type' => 'string'],
                        'image_url'     => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'article_delete',
                'description' => 'Delete an article by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => ['id' => ['type' => 'integer'], 'slug' => ['type' => 'string']],
                ],
            ],

            // Services / Products
            [
                'name'        => 'services_list',
                'description' => 'List products/services with category relationship.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => [
                        'search'      => ['type' => 'string'],
                        'category_id' => ['type' => 'integer'],
                        'is_active'   => ['type' => 'boolean'],
                        'limit'       => ['type' => 'integer', 'default' => 30],
                        'page'        => ['type' => 'integer', 'default' => 1],
                    ],
                ],
            ],
            [
                'name'        => 'service_get',
                'description' => 'Get full product/service details by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => ['id' => ['type' => 'integer'], 'slug' => ['type' => 'string']],
                ],
            ],
            [
                'name'        => 'service_create',
                'description' => 'Create a new product/service.',
                'inputSchema' => [
                    'type'       => 'object',
                    'required'   => ['name'],
                    'properties' => [
                        'name'                => ['type' => 'string'],
                        'slug'                => ['type' => 'string'],
                        'service_category_id' => ['type' => 'integer'],
                        'short_desc'          => ['type' => 'string'],
                        'description'         => ['type' => 'string'],
                        'specifications'      => ['type' => 'array', 'items' => ['type' => 'object']],
                        'faqs'                => ['type' => 'array', 'items' => ['type' => 'object']],
                        'price'               => ['type' => 'number'],
                        'icon'                => ['type' => 'string'],
                        'order'               => ['type' => 'integer'],
                        'is_active'           => ['type' => 'boolean', 'default' => true],
                        'meta_title'          => ['type' => 'string'],
                        'meta_desc'           => ['type' => 'string'],
                        'meta_keywords'       => ['type' => 'string'],
                        'image_base64'        => ['type' => 'string'],
                        'image_url'           => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'service_update',
                'description' => 'Update a product/service by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => [
                        'id'                  => ['type' => 'integer'],
                        'slug'                => ['type' => 'string'],
                        'new_slug'            => ['type' => 'string'],
                        'name'                => ['type' => 'string'],
                        'service_category_id' => ['type' => 'integer'],
                        'short_desc'          => ['type' => 'string'],
                        'description'         => ['type' => 'string'],
                        'specifications'      => ['type' => 'array', 'items' => ['type' => 'object']],
                        'faqs'                => ['type' => 'array', 'items' => ['type' => 'object']],
                        'price'               => ['type' => 'number'],
                        'icon'                => ['type' => 'string'],
                        'order'               => ['type' => 'integer'],
                        'is_active'           => ['type' => 'boolean'],
                        'meta_title'          => ['type' => 'string'],
                        'meta_desc'           => ['type' => 'string'],
                        'meta_keywords'       => ['type' => 'string'],
                        'image_base64'        => ['type' => 'string'],
                        'image_url'           => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'service_delete',
                'description' => 'Delete a product/service by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => ['id' => ['type' => 'integer'], 'slug' => ['type' => 'string']],
                ],
            ],

            // Categories
            [
                'name'        => 'categories_list',
                'description' => 'List product/service categories with item counts.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => ['search' => ['type' => 'string']],
                ],
            ],
            [
                'name'        => 'category_get',
                'description' => 'Get category details and its products by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => ['id' => ['type' => 'integer'], 'slug' => ['type' => 'string']],
                ],
            ],
            [
                'name'        => 'category_create',
                'description' => 'Create a new product/service category.',
                'inputSchema' => [
                    'type'       => 'object',
                    'required'   => ['name'],
                    'properties' => [
                        'name'          => ['type' => 'string'],
                        'slug'          => ['type' => 'string'],
                        'description'   => ['type' => 'string'],
                        'parent_id'     => ['type' => 'integer'],
                        'meta_title'    => ['type' => 'string'],
                        'meta_desc'     => ['type' => 'string'],
                        'meta_keywords' => ['type' => 'string'],
                        'image_base64'  => ['type' => 'string'],
                        'image_url'     => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'category_update',
                'description' => 'Update a category by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => [
                        'id'            => ['type' => 'integer'],
                        'slug'          => ['type' => 'string'],
                        'new_slug'      => ['type' => 'string'],
                        'name'          => ['type' => 'string'],
                        'description'   => ['type' => 'string'],
                        'parent_id'     => ['type' => 'integer'],
                        'meta_title'    => ['type' => 'string'],
                        'meta_desc'     => ['type' => 'string'],
                        'meta_keywords' => ['type' => 'string'],
                        'image_base64'  => ['type' => 'string'],
                        'image_url'     => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'category_delete',
                'description' => 'Delete a category by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => ['id' => ['type' => 'integer'], 'slug' => ['type' => 'string']],
                ],
            ],

            // Equipment
            [
                'name'        => 'equipment_list',
                'description' => 'List testing & filtration equipment.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => [
                        'search'    => ['type' => 'string'],
                        'category'  => ['type' => 'string'],
                        'is_active' => ['type' => 'boolean'],
                        'limit'     => ['type' => 'integer', 'default' => 30],
                        'page'      => ['type' => 'integer', 'default' => 1],
                    ],
                ],
            ],
            [
                'name'        => 'equipment_create',
                'description' => 'Create a new equipment item.',
                'inputSchema' => [
                    'type'       => 'object',
                    'required'   => ['name', 'brand', 'category'],
                    'properties' => [
                        'name'               => ['type' => 'string'],
                        'brand'              => ['type' => 'string'],
                        'model_type'         => ['type' => 'string'],
                        'category'           => ['type' => 'string'],
                        'specs'              => ['type' => 'string'],
                        'description'        => ['type' => 'string'],
                        'calibration_status' => ['type' => 'string'],
                        'ownership'          => ['type' => 'string'],
                        'order'              => ['type' => 'integer'],
                        'is_active'          => ['type' => 'boolean'],
                        'is_featured'        => ['type' => 'boolean'],
                        'image_base64'       => ['type' => 'string'],
                        'image_url'          => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'equipment_update',
                'description' => 'Update an equipment item by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => [
                        'id'                 => ['type' => 'integer'],
                        'slug'               => ['type' => 'string'],
                        'name'               => ['type' => 'string'],
                        'brand'              => ['type' => 'string'],
                        'model_type'         => ['type' => 'string'],
                        'category'           => ['type' => 'string'],
                        'specs'              => ['type' => 'string'],
                        'description'        => ['type' => 'string'],
                        'calibration_status' => ['type' => 'string'],
                        'ownership'          => ['type' => 'string'],
                        'order'              => ['type' => 'integer'],
                        'is_active'          => ['type' => 'boolean'],
                        'is_featured'        => ['type' => 'boolean'],
                        'image_base64'       => ['type' => 'string'],
                        'image_url'          => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'equipment_delete',
                'description' => 'Delete an equipment item by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => ['id' => ['type' => 'integer'], 'slug' => ['type' => 'string']],
                ],
            ],

            // Gallery
            [
                'name'        => 'gallery_list',
                'description' => 'List gallery / portfolio projects.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => [
                        'search'    => ['type' => 'string'],
                        'category'  => ['type' => 'string'],
                        'is_active' => ['type' => 'boolean'],
                        'limit'     => ['type' => 'integer', 'default' => 30],
                        'page'      => ['type' => 'integer', 'default' => 1],
                    ],
                ],
            ],
            [
                'name'        => 'gallery_create',
                'description' => 'Create a gallery project item.',
                'inputSchema' => [
                    'type'       => 'object',
                    'required'   => ['title'],
                    'properties' => [
                        'title'        => ['type' => 'string'],
                        'slug'         => ['type' => 'string'],
                        'description'  => ['type' => 'string'],
                        'content'      => ['type' => 'string'],
                        'category'     => ['type' => 'string'],
                        'client'       => ['type' => 'string'],
                        'location'     => ['type' => 'string'],
                        'year'         => ['type' => 'integer'],
                        'order'        => ['type' => 'integer'],
                        'is_active'    => ['type' => 'boolean'],
                        'is_published' => ['type' => 'boolean'],
                        'is_featured'  => ['type' => 'boolean'],
                        'alt_text'     => ['type' => 'string'],
                        'tags'         => ['type' => 'string'],
                        'image_base64' => ['type' => 'string'],
                        'image_url'    => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'gallery_update',
                'description' => 'Update a gallery project by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => [
                        'id'           => ['type' => 'integer'],
                        'slug'         => ['type' => 'string'],
                        'title'        => ['type' => 'string'],
                        'description'  => ['type' => 'string'],
                        'content'      => ['type' => 'string'],
                        'category'     => ['type' => 'string'],
                        'client'       => ['type' => 'string'],
                        'location'     => ['type' => 'string'],
                        'year'         => ['type' => 'integer'],
                        'order'        => ['type' => 'integer'],
                        'is_active'    => ['type' => 'boolean'],
                        'is_published' => ['type' => 'boolean'],
                        'is_featured'  => ['type' => 'boolean'],
                        'alt_text'     => ['type' => 'string'],
                        'tags'         => ['type' => 'string'],
                        'image_base64' => ['type' => 'string'],
                        'image_url'    => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'gallery_delete',
                'description' => 'Delete a gallery project by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => ['id' => ['type' => 'integer'], 'slug' => ['type' => 'string']],
                ],
            ],

            // Testimonials
            [
                'name'        => 'testimonials_list',
                'description' => 'List customer testimonials.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => [
                        'is_active' => ['type' => 'boolean'],
                        'limit'     => ['type' => 'integer', 'default' => 30],
                        'page'      => ['type' => 'integer', 'default' => 1],
                    ],
                ],
            ],
            [
                'name'        => 'testimonial_create',
                'description' => 'Create a customer testimonial.',
                'inputSchema' => [
                    'type'       => 'object',
                    'required'   => ['name', 'content'],
                    'properties' => [
                        'name'         => ['type' => 'string'],
                        'company'      => ['type' => 'string'],
                        'position'     => ['type' => 'string'],
                        'content'      => ['type' => 'string'],
                        'rating'       => ['type' => 'integer', 'default' => 5],
                        'order'        => ['type' => 'integer'],
                        'is_active'    => ['type' => 'boolean'],
                        'image_base64' => ['type' => 'string'],
                        'image_url'    => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'testimonial_update',
                'description' => 'Update a testimonial by id.',
                'inputSchema' => [
                    'type'       => 'object',
                    'required'   => ['id'],
                    'properties' => [
                        'id'           => ['type' => 'integer'],
                        'name'         => ['type' => 'string'],
                        'company'      => ['type' => 'string'],
                        'position'     => ['type' => 'string'],
                        'content'      => ['type' => 'string'],
                        'rating'       => ['type' => 'integer'],
                        'order'        => ['type' => 'integer'],
                        'is_active'    => ['type' => 'boolean'],
                        'image_base64' => ['type' => 'string'],
                        'image_url'    => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'testimonial_delete',
                'description' => 'Delete a testimonial by id.',
                'inputSchema' => [
                    'type'       => 'object',
                    'required'   => ['id'],
                    'properties' => ['id' => ['type' => 'integer']],
                ],
            ],

            // Clients
            [
                'name'        => 'clients_list',
                'description' => 'List client / partner entries.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => [
                        'search'    => ['type' => 'string'],
                        'is_active' => ['type' => 'boolean'],
                        'limit'     => ['type' => 'integer', 'default' => 50],
                        'page'      => ['type' => 'integer', 'default' => 1],
                    ],
                ],
            ],
            [
                'name'        => 'client_create',
                'description' => 'Create a client / partner logo entry.',
                'inputSchema' => [
                    'type'       => 'object',
                    'required'   => ['name'],
                    'properties' => [
                        'name'         => ['type' => 'string'],
                        'city'         => ['type' => 'string'],
                        'industry'     => ['type' => 'string'],
                        'alt_text'     => ['type' => 'string'],
                        'order'        => ['type' => 'integer'],
                        'is_active'    => ['type' => 'boolean'],
                        'image_base64' => ['type' => 'string'],
                        'image_url'    => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'client_update',
                'description' => 'Update a client entry by id.',
                'inputSchema' => [
                    'type'       => 'object',
                    'required'   => ['id'],
                    'properties' => [
                        'id'           => ['type' => 'integer'],
                        'name'         => ['type' => 'string'],
                        'city'         => ['type' => 'string'],
                        'industry'     => ['type' => 'string'],
                        'alt_text'     => ['type' => 'string'],
                        'order'        => ['type' => 'integer'],
                        'is_active'    => ['type' => 'boolean'],
                        'image_base64' => ['type' => 'string'],
                        'image_url'    => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'client_delete',
                'description' => 'Delete a client entry by id.',
                'inputSchema' => [
                    'type'       => 'object',
                    'required'   => ['id'],
                    'properties' => ['id' => ['type' => 'integer']],
                ],
            ],

            // Leads
            [
                'name'        => 'leads_list',
                'description' => 'List incoming leads / WA inquiries.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => [
                        'status' => ['type' => 'string', 'enum' => ['new', 'contacted', 'closed']],
                        'search' => ['type' => 'string'],
                        'limit'  => ['type' => 'integer', 'default' => 30],
                        'page'   => ['type' => 'integer', 'default' => 1],
                    ],
                ],
            ],
            [
                'name'        => 'lead_update',
                'description' => 'Update lead status (new, contacted, closed) and/or notes by id.',
                'inputSchema' => [
                    'type'       => 'object',
                    'required'   => ['id'],
                    'properties' => [
                        'id'     => ['type' => 'integer'],
                        'status' => ['type' => 'string', 'enum' => ['new', 'contacted', 'closed']],
                        'notes'  => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'lead_delete',
                'description' => 'Delete a lead by id.',
                'inputSchema' => [
                    'type'       => 'object',
                    'required'   => ['id'],
                    'properties' => ['id' => ['type' => 'integer']],
                ],
            ],

            [
                'name'        => 'projects_list',
                'description' => 'List track record engineering projects with category, year, and search filters.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => [
                        'search'    => ['type' => 'string'],
                        'category'  => ['type' => 'string'],
                        'year'      => ['type' => 'integer'],
                        'is_active' => ['type' => 'boolean'],
                        'limit'     => ['type' => 'integer', 'default' => 30],
                        'page'      => ['type' => 'integer', 'default' => 1],
                    ],
                ],
            ],
            [
                'name'        => 'project_get',
                'description' => 'Get full project details by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => ['id' => ['type' => 'integer'], 'slug' => ['type' => 'string']],
                ],
            ],
            [
                'name'        => 'project_create',
                'description' => 'Create a new track record project item.',
                'inputSchema' => [
                    'type'       => 'object',
                    'required'   => ['title'],
                    'properties' => [
                        'title'        => ['type' => 'string'],
                        'slug'         => ['type' => 'string'],
                        'category'     => ['type' => 'string'],
                        'year'         => ['type' => 'integer'],
                        'client'       => ['type' => 'string'],
                        'location'     => ['type' => 'string'],
                        'period'       => ['type' => 'string'],
                        'status'       => ['type' => 'string'],
                        'summary'      => ['type' => 'string'],
                        'description'  => ['type' => 'string'],
                        'highlights'   => ['type' => 'array', 'items' => ['type' => 'string']],
                        'is_featured'  => ['type' => 'boolean'],
                        'is_active'    => ['type' => 'boolean'],
                        'image_base64' => ['type' => 'string'],
                        'image_url'    => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'project_update',
                'description' => 'Update an existing project by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => [
                        'id'           => ['type' => 'integer'],
                        'slug'         => ['type' => 'string'],
                        'title'        => ['type' => 'string'],
                        'category'     => ['type' => 'string'],
                        'year'         => ['type' => 'integer'],
                        'client'       => ['type' => 'string'],
                        'location'     => ['type' => 'string'],
                        'period'       => ['type' => 'string'],
                        'status'       => ['type' => 'string'],
                        'summary'      => ['type' => 'string'],
                        'description'  => ['type' => 'string'],
                        'highlights'   => ['type' => 'array', 'items' => ['type' => 'string']],
                        'is_featured'  => ['type' => 'boolean'],
                        'is_active'    => ['type' => 'boolean'],
                        'image_base64' => ['type' => 'string'],
                        'image_url'    => ['type' => 'string'],
                    ],
                ],
            ],
            [
                'name'        => 'project_delete',
                'description' => 'Delete a project by id or slug.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => ['id' => ['type' => 'integer'], 'slug' => ['type' => 'string']],
                ],
            ],

            // Settings
            [
                'name'        => 'settings_get',
                'description' => 'Read website settings by group or key list.',
                'inputSchema' => [
                    'type'       => 'object',
                    'properties' => [
                        'group' => ['type' => 'string'],
                        'keys'  => ['type' => 'array', 'items' => ['type' => 'string']],
                    ],
                ],
            ],
            [
                'name'        => 'settings_set',
                'description' => 'Update non-protected website settings using a key-value JSON object.',
                'inputSchema' => [
                    'type'       => 'object',
                    'required'   => ['items'],
                    'properties' => [
                        'items' => [
                            'type'        => 'object',
                            'description' => 'Object mapping setting keys to values, e.g. {"company_name": "PT. Mardika Sarana Engineering"}',
                        ],
                    ],
                ],
            ],
        ];
    }
}
