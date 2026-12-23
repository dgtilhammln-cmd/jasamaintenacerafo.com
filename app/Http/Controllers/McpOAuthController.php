<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class McpOAuthController extends Controller
{
    private function logOAuth(string $event, array $context = []): void
    {
        try {
            $line = '[' . now()->toIso8601String() . '] ' . $event . ' ' . json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL;
            @file_put_contents(storage_path('logs/mcp-oauth.log'), $line, FILE_APPEND);
        } catch (\Throwable $e) {
            // ignore logging errors
        }
    }

    private function corsHeaders(): array
    {
        return [
            'Access-Control-Allow-Origin'  => '*',
            'Access-Control-Allow-Methods' => 'GET, POST, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Authorization, Accept, MCP-Protocol-Version',
            'Cache-Control'                => 'no-store, no-cache, must-revalidate',
        ];
    }

    private function jsonCors(mixed $data, int $status = 200, array $extraHeaders = []): JsonResponse
    {
        return response()->json($data, $status, array_merge($this->corsHeaders(), $extraHeaders));
    }

    public function preflight()
    {
        return response('', 204, $this->corsHeaders());
    }

    /**
     * RFC 9728 OAuth 2.0 Protected Resource Metadata.
     * Required by Gemini, Claude, and ChatGPT MCP OAuth discovery.
     */
    public function protectedResourceMetadata(Request $request)
    {
        $this->logOAuth('DISCOVERY_RESOURCE', ['path' => $request->path(), 'ua' => $request->userAgent()]);
        $base = rtrim(config('app.url') ?: url('/'), '/');

        return $this->jsonCors([
            'resource'                 => $base . '/mcp',
            'authorization_servers'    => [$base],
            'bearer_methods_supported' => ['header'],
            'scopes_supported'         => ['mcp:read', 'mcp:write'],
            'resource_name'            => 'PT. Mardika Sarana Engineering CMS MCP',
        ]);
    }

    /**
     * RFC 8414 OAuth 2.0 Authorization Server Metadata.
     */
    public function authorizationServerMetadata(Request $request)
    {
        $this->logOAuth('DISCOVERY_AUTH_SERVER', ['path' => $request->path(), 'ua' => $request->userAgent()]);
        $base = rtrim(config('app.url') ?: url('/'), '/');

        return $this->jsonCors([
            'issuer'                                => $base,
            'authorization_endpoint'                => $base . '/mcp/oauth/authorize',
            'token_endpoint'                        => $base . '/mcp/oauth/token',
            'registration_endpoint'                 => $base . '/mcp/oauth/register',
            'revocation_endpoint'                   => $base . '/mcp/oauth/revoke',
            'response_types_supported'              => ['code'],
            'response_modes_supported'              => ['query'],
            'grant_types_supported'                 => ['authorization_code', 'refresh_token'],
            'token_endpoint_auth_methods_supported' => ['none', 'client_secret_post', 'client_secret_basic'],
            'code_challenge_methods_supported'      => ['S256'],
            'scopes_supported'                      => ['mcp:read', 'mcp:write'],
            'client_id_metadata_document_supported' => true,
        ]);
    }

    /**
     * RFC 7591 Dynamic Client Registration.
     */
    public function registerClient(Request $request): JsonResponse
    {
        $body = json_decode($request->getContent(), true);
        if (!is_array($body)) {
            $body = $request->all();
        }

        $redirectUris = $body['redirect_uris'] ?? [];
        if (!is_array($redirectUris) || empty($redirectUris)) {
            return $this->jsonCors([
                'error'             => 'invalid_redirect_uri',
                'error_description' => 'redirect_uris must be a non-empty array of valid URLs.',
            ], 400);
        }

        $validUris = [];
        foreach ($redirectUris as $uri) {
            if (!is_string($uri) || !$this->isAllowedRedirectUri($uri)) {
                return $this->jsonCors([
                    'error'             => 'invalid_redirect_uri',
                    'error_description' => 'Each redirect_uri must use https:// or http://localhost / http://127.0.0.1.',
                ], 400);
            }
            $validUris[] = $uri;
        }

        $authMethod = (string) ($body['token_endpoint_auth_method'] ?? 'none');
        if (!in_array($authMethod, ['none', 'client_secret_post', 'client_secret_basic'], true)) {
            $authMethod = 'none';
        }

        $clientName = mb_substr(trim((string) ($body['client_name'] ?? 'AI MCP Client')), 0, 200) ?: 'AI MCP Client';
        $grantTypes = $body['grant_types'] ?? ['authorization_code', 'refresh_token'];
        if (!is_array($grantTypes) || empty($grantTypes)) {
            $grantTypes = ['authorization_code', 'refresh_token'];
        }

        $clientId = 'mse_client_' . bin2hex(random_bytes(16));
        $clientSecret = $authMethod === 'none' ? null : ('mse_sec_' . bin2hex(random_bytes(24)));

        DB::table('mcp_oauth_clients')->insert([
            'client_id'                  => $clientId,
            'client_secret_hash'         => $clientSecret ? hash('sha256', $clientSecret) : null,
            'client_name'                => $clientName,
            'redirect_uris'              => json_encode($validUris, JSON_UNESCAPED_SLASHES),
            'grant_types'                => json_encode(array_values($grantTypes)),
            'token_endpoint_auth_method' => $authMethod,
            'created_at'                 => now(),
            'updated_at'                 => now(),
        ]);

        $response = [
            'client_id'                  => $clientId,
            'client_name'                => $clientName,
            'redirect_uris'              => $validUris,
            'grant_types'                => array_values($grantTypes),
            'response_types'             => ['code'],
            'token_endpoint_auth_method' => $authMethod,
            'client_id_issued_at'        => time(),
        ];

        $this->logOAuth('DCR_REGISTER', [
            'client_id'   => $clientId,
            'client_name' => $clientName,
            'auth_method' => $authMethod,
            'redirects'   => $validUris,
        ]);

        if ($clientSecret !== null) {
            $response['client_secret'] = $clientSecret;
            $response['client_secret_expires_at'] = 0;
        }

        return $this->jsonCors($response, 201);
    }

    /**
     * OAuth 2.1 Authorization & Role Consent Page (GET /mcp/oauth/authorize).
     */
    public function showAuthorize(Request $request)
    {
        $this->logOAuth('AUTHORIZE_GET', [
            'client_id'             => $request->query('client_id'),
            'redirect_uri'          => $request->query('redirect_uri'),
            'response_type'         => $request->query('response_type'),
            'scope'                 => $request->query('scope'),
            'code_challenge_method' => $request->query('code_challenge_method'),
            'has_challenge'         => $request->filled('code_challenge'),
            'all_keys'              => array_keys($request->query()),
        ]);

        [$client, $error] = $this->validateAuthorizationRequest($request);
        if ($error) {
            $this->logOAuth('AUTHORIZE_GET_ERR', ['error' => $error]);
            return response()->view('mcp.oauth-authorize', [
                'fatalError' => $error,
                'oauthParams' => [],
                'clientName' => 'MCP Client',
                'redirectHost' => '',
                'loggedInAdmin' => null,
            ], 400)->header('Cache-Control', 'no-store, no-cache, must-revalidate');
        }

        $loggedInAdmin = null;
        if (session('admin_logged_in') && session('admin_id')) {
            $candidate = User::find(session('admin_id'));
            if ($candidate && $candidate->canAccessMcp()) {
                $loggedInAdmin = $candidate;
            }
        }

        $redirectHost = parse_url((string) $request->query('redirect_uri'), PHP_URL_HOST) ?: '';

        return response()->view('mcp.oauth-authorize', [
            'fatalError'    => null,
            'oauthParams'   => $request->only([
                'response_type', 'client_id', 'redirect_uri',
                'scope', 'state', 'code_challenge', 'code_challenge_method', 'resource',
            ]),
            'clientName'    => $client['client_name'],
            'redirectHost'  => $redirectHost,
            'loggedInAdmin' => $loggedInAdmin,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    /**
     * Handle OAuth 2.1 Approve / Deny / Super Admin Login (POST /mcp/oauth/authorize).
     */
    public function handleAuthorize(Request $request)
    {
        [$client, $error] = $this->validateAuthorizationRequest($request);
        if ($error) {
            return response()->view('mcp.oauth-authorize', [
                'fatalError'    => $error,
                'oauthParams'   => [],
                'clientName'    => 'MCP Client',
                'redirectHost'  => '',
                'loggedInAdmin' => null,
            ], 400);
        }

        $redirectUri = (string) $request->input('redirect_uri');
        $state       = $request->input('state');

        if ($request->input('action') === 'deny') {
            return redirect()->away($this->appendQuery($redirectUri, [
                'error'             => 'access_denied',
                'error_description' => 'User denied MCP authorization request.',
                'state'             => $state,
            ]));
        }

        $user = null;
        if ($request->boolean('use_current_session') && session('admin_logged_in') && session('admin_id')) {
            $user = User::find(session('admin_id'));
        } else {
            $email    = trim(strtolower((string) $request->input('email')));
            $password = (string) $request->input('password');
            if ($email === '' || $password === '') {
                return back()->with('oauth_error', 'Email dan password wajib diisi.');
            }

            $user = User::whereRaw('LOWER(email) = ?', [$email])->first();
            if (!$user || !Hash::check($password, $user->password)) {
                return back()->withInput(['email' => $email])->with('oauth_error', 'Email atau password salah.');
            }
        }

        if (!$user || !$user->is_active) {
            return back()->with('oauth_error', 'Akun tidak aktif.');
        }

        if (!$user->canAccessMcp()) {
            return back()->with('oauth_error', 'Akses ditolak: hanya Super Admin atau akun yang diceklis hak akses MCP di Peran & User yang diizinkan.');
        }

        $plainCode = 'mse_code_' . bin2hex(random_bytes(24));
        $scope     = trim((string) ($request->input('scope') ?: 'mcp:read mcp:write')) ?: 'mcp:read mcp:write';

        DB::table('mcp_oauth_codes')->insert([
            'code_hash'             => hash('sha256', $plainCode),
            'client_id'             => $client['client_id'],
            'user_id'               => $user->id,
            'redirect_uri'          => $redirectUri,
            'code_challenge'        => $request->input('code_challenge'),
            'code_challenge_method' => $request->input('code_challenge_method'),
            'scope'                 => mb_substr($scope, 0, 255),
            'resource'              => $request->input('resource'),
            'expires_at'            => now()->addMinutes(5),
            'created_at'            => now(),
            'updated_at'            => now(),
        ]);

        return redirect()->away($this->appendQuery($redirectUri, [
            'code'  => $plainCode,
            'state' => $state,
        ]));
    }

    /**
     * OAuth 2.1 Token Endpoint (POST /mcp/oauth/token).
     */
    public function token(Request $request): JsonResponse
    {
        $grantType = (string) $request->input('grant_type', '');
        [$clientId, $clientSecret] = $this->extractClientCredentials($request);
        $this->logOAuth('TOKEN_POST', [
            'grant_type'   => $grantType,
            'client_id'    => $clientId,
            'has_secret'   => !empty($clientSecret),
            'has_verifier' => $request->filled('code_verifier'),
            'redirect_uri' => $request->input('redirect_uri'),
        ]);

        if ($grantType === 'authorization_code') {
            return $this->handleAuthorizationCodeGrant($request, $clientId, $clientSecret);
        }

        if ($grantType === 'refresh_token') {
            return $this->handleRefreshTokenGrant($request, $clientId);
        }

        return $this->jsonCors([
            'error'             => 'unsupported_grant_type',
            'error_description' => 'Only authorization_code and refresh_token are supported.',
        ], 400, ['Cache-Control' => 'no-store']);
    }

    /**
     * OAuth 2.0 Token Revocation Endpoint (POST /mcp/oauth/revoke).
     */
    public function revoke(Request $request): JsonResponse
    {
        $token = trim((string) $request->input('token', ''));
        if ($token !== '') {
            $hash = hash('sha256', $token);
            DB::table('mcp_oauth_tokens')
                ->where('access_token_hash', $hash)
                ->orWhere('refresh_token_hash', $hash)
                ->update(['revoked_at' => now(), 'updated_at' => now()]);
        }

        return $this->jsonCors(['ok' => true], 200);
    }

    // =========================================================================
    // INTERNAL HELPERS
    // =========================================================================

    private function handleAuthorizationCodeGrant(Request $request, string $clientId, ?string $clientSecret): JsonResponse
    {
        $code        = (string) $request->input('code', '');
        $redirectUri = (string) $request->input('redirect_uri', '');
        $verifier    = (string) $request->input('code_verifier', '');

        if ($code === '') {
            return $this->jsonCors(['error' => 'invalid_request', 'error_description' => 'Missing authorization code.'], 400, ['Cache-Control' => 'no-store']);
        }

        $record = DB::table('mcp_oauth_codes')->where('code_hash', hash('sha256', $code))->first();
        if (!$record || $record->used_at !== null || now()->greaterThan($record->expires_at)) {
            return $this->jsonCors(['error' => 'invalid_grant', 'error_description' => 'Authorization code is invalid, already used, or expired.'], 400, ['Cache-Control' => 'no-store']);
        }

        if ($clientId !== '' && $clientId !== $record->client_id) {
            return $this->jsonCors(['error' => 'invalid_client', 'error_description' => 'client_id mismatch.'], 401, ['Cache-Control' => 'no-store']);
        }

        $clientRow = DB::table('mcp_oauth_clients')->where('client_id', $record->client_id)->first();
        if ($clientRow && $clientRow->client_secret_hash) {
            if (!$clientSecret || !hash_equals($clientRow->client_secret_hash, hash('sha256', $clientSecret))) {
                return $this->jsonCors(['error' => 'invalid_client', 'error_description' => 'Invalid client_secret.'], 401, ['Cache-Control' => 'no-store']);
            }
        }

        if ($redirectUri !== '' && $redirectUri !== $record->redirect_uri) {
            return $this->jsonCors(['error' => 'invalid_grant', 'error_description' => 'redirect_uri mismatch.'], 400, ['Cache-Control' => 'no-store']);
        }

        // Verify PKCE S256 if code_challenge was supplied (required in OAuth 2.1)
        if ($record->code_challenge) {
            if ($verifier === '') {
                return $this->jsonCors(['error' => 'invalid_grant', 'error_description' => 'code_verifier is required for PKCE.'], 400, ['Cache-Control' => 'no-store']);
            }
            $method = strtoupper((string) ($record->code_challenge_method ?: 'S256'));
            $expected = $method === 'PLAIN'
                ? $verifier
                : rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');

            if (!hash_equals($record->code_challenge, $expected)) {
                return $this->jsonCors(['error' => 'invalid_grant', 'error_description' => 'PKCE code_verifier verification failed.'], 400, ['Cache-Control' => 'no-store']);
            }
        }

        $user = User::find($record->user_id);
        if (!$user || !$user->canAccessMcp()) {
            return $this->jsonCors(['error' => 'access_denied', 'error_description' => 'User no longer has MCP permission.'], 403, ['Cache-Control' => 'no-store']);
        }

        DB::table('mcp_oauth_codes')->where('id', $record->id)->update(['used_at' => now(), 'updated_at' => now()]);

        $clientName = $clientRow->client_name ?? $this->guessClientName($record->client_id, $record->redirect_uri);

        return $this->issueOAuthTokenPair($user, $record->client_id, $clientName, $record->scope);
    }

    private function handleRefreshTokenGrant(Request $request, string $clientId): JsonResponse
    {
        $refreshToken = (string) $request->input('refresh_token', '');
        if ($refreshToken === '') {
            return $this->jsonCors(['error' => 'invalid_request', 'error_description' => 'Missing refresh_token.'], 400, ['Cache-Control' => 'no-store']);
        }

        $row = DB::table('mcp_oauth_tokens')
            ->where('refresh_token_hash', hash('sha256', $refreshToken))
            ->whereNull('revoked_at')
            ->first();

        if (!$row || ($row->refresh_expires_at && now()->greaterThan($row->refresh_expires_at))) {
            return $this->jsonCors(['error' => 'invalid_grant', 'error_description' => 'Refresh token is invalid or expired.'], 400, ['Cache-Control' => 'no-store']);
        }

        if ($clientId !== '' && $clientId !== $row->client_id) {
            return $this->jsonCors(['error' => 'invalid_client', 'error_description' => 'client_id mismatch.'], 401, ['Cache-Control' => 'no-store']);
        }

        $user = User::find($row->user_id);
        if (!$user || !$user->canAccessMcp()) {
            return $this->jsonCors(['error' => 'access_denied', 'error_description' => 'User no longer has MCP permission.'], 403, ['Cache-Control' => 'no-store']);
        }

        DB::table('mcp_oauth_tokens')->where('id', $row->id)->update(['revoked_at' => now(), 'updated_at' => now()]);

        return $this->issueOAuthTokenPair($user, $row->client_id, $row->client_name ?? 'AI MCP Client', $row->scope);
    }

    private function issueOAuthTokenPair(User $user, string $clientId, string $clientName, string $scope): JsonResponse
    {
        $accessToken  = 'mse_oat_' . bin2hex(random_bytes(24));
        $refreshToken = 'mse_ort_' . bin2hex(random_bytes(24));
        $ttlSeconds   = 30 * 24 * 3600; // 30 days

        DB::table('mcp_oauth_tokens')->insert([
            'access_token_hash'  => hash('sha256', $accessToken),
            'refresh_token_hash' => hash('sha256', $refreshToken),
            'client_id'          => $clientId,
            'client_name'        => mb_substr($clientName, 0, 200),
            'user_id'            => $user->id,
            'scope'              => $scope,
            'expires_at'         => now()->addSeconds($ttlSeconds),
            'refresh_expires_at' => now()->addDays(90),
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        return $this->jsonCors([
            'access_token'  => $accessToken,
            'token_type'    => 'Bearer',
            'expires_in'    => $ttlSeconds,
            'refresh_token' => $refreshToken,
            'scope'         => $scope,
        ], 200, ['Cache-Control' => 'no-store']);
    }

    /**
     * @return array{0: ?array, 1: ?string}
     */
    private function validateAuthorizationRequest(Request $request): array
    {
        $responseType = (string) $request->input('response_type', '');
        $clientId     = trim((string) $request->input('client_id', ''));
        $redirectUri  = trim((string) $request->input('redirect_uri', ''));
        $challenge    = (string) $request->input('code_challenge', '');
        $method       = strtoupper((string) ($request->input('code_challenge_method') ?: 'PLAIN'));

        if ($responseType !== 'code') {
            return [null, 'Parameter response_type harus bernilai "code".'];
        }
        if ($clientId === '' || $redirectUri === '') {
            return [null, 'Parameter client_id dan redirect_uri wajib dikirim oleh aplikasi AI.'];
        }
        if (!$this->isAllowedRedirectUri($redirectUri)) {
            return [null, 'redirect_uri tidak valid atau tidak menggunakan HTTPS / localhost.'];
        }
        if ($challenge !== '' && !in_array($method, ['S256', 'PLAIN'], true)) {
            return [null, 'code_challenge_method hanya mendukung S256 atau plain.'];
        }

        // Lookup dynamically registered client first
        $clientRow = DB::table('mcp_oauth_clients')->where('client_id', $clientId)->first();
        if ($clientRow) {
            $registeredUris = json_decode($clientRow->redirect_uris, true) ?: [];
            if (!in_array($redirectUri, $registeredUris, true)) {
                return [null, 'redirect_uri tidak cocok dengan yang didaftarkan client_id ini.'];
            }
            return [[
                'client_id'   => $clientRow->client_id,
                'client_name' => $clientRow->client_name,
            ], null];
        }

        // Support MCP Client ID Metadata Document (URL client_id per draft/2025-11 spec)
        if (str_starts_with($clientId, 'https://')) {
            return [[
                'client_id'   => $clientId,
                'client_name' => $this->guessClientName($clientId, $redirectUri),
            ], null];
        }

        return [null, 'client_id tidak terdaftar. Pastikan aplikasi AI mendukung Dynamic Client Registration (/mcp/oauth/register).'];
    }

    private function extractClientCredentials(Request $request): array
    {
        $clientId     = (string) $request->input('client_id', '');
        $clientSecret = $request->input('client_secret');

        $authHeader = $request->header('Authorization', '');
        if (str_starts_with($authHeader, 'Basic ')) {
            $decoded = base64_decode(substr($authHeader, 6), true);
            if ($decoded && str_contains($decoded, ':')) {
                [$basicId, $basicSecret] = explode(':', $decoded, 2);
                $clientId     = $clientId ?: urldecode($basicId);
                $clientSecret = $clientSecret ?: urldecode($basicSecret);
            }
        }

        return [$clientId, $clientSecret];
    }

    private function isAllowedRedirectUri(string $uri): bool
    {
        $parts = parse_url($uri);
        if (!$parts || empty($parts['scheme']) || empty($parts['host'])) {
            return false;
        }
        $scheme = strtolower($parts['scheme']);
        $host   = strtolower($parts['host']);

        if ($scheme === 'https') {
            return true;
        }
        if ($scheme === 'http' && in_array($host, ['localhost', '127.0.0.1', '[::1]'], true)) {
            return true;
        }
        return false;
    }

    private function guessClientName(string $clientId, string $redirectUri): string
    {
        $hay = strtolower($clientId . ' ' . $redirectUri);
        if (str_contains($hay, 'gemini') || str_contains($hay, 'google')) {
            return 'Google Gemini';
        }
        if (str_contains($hay, 'claude') || str_contains($hay, 'anthropic')) {
            return 'Claude (Anthropic)';
        }
        if (str_contains($hay, 'chatgpt') || str_contains($hay, 'openai')) {
            return 'ChatGPT (OpenAI)';
        }
        return parse_url($redirectUri, PHP_URL_HOST) ?: 'AI MCP Client';
    }

    private function appendQuery(string $url, array $params): string
    {
        $filtered = array_filter($params, fn ($v) => $v !== null && $v !== '');
        $sep = str_contains($url, '?') ? '&' : '?';
        return $url . $sep . http_build_query($filtered);
    }
}
