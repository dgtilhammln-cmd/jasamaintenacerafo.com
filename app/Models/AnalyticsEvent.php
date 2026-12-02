<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class AnalyticsEvent extends Model
{
    protected $fillable = [
        'event_type', 'page_url', 'page_title', 'referrer',
        'utm_source', 'ai_source',
        'user_agent', 'ip_address', 'country', 'device_type'
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('event_type', $type);
    }

    public function scopeInDateRange(Builder $query, $from, $to): Builder
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }

    /**
     * Detect device type from User Agent
     */
    public static function detectDevice(string $userAgent): string
    {
        $userAgent = strtolower($userAgent);
        if (str_contains($userAgent, 'mobile') || str_contains($userAgent, 'android')) {
            if (str_contains($userAgent, 'tablet') || str_contains($userAgent, 'ipad')) {
                return 'tablet';
            }
            return 'mobile';
        }
        if (str_contains($userAgent, 'tablet') || str_contains($userAgent, 'ipad')) {
            return 'tablet';
        }
        return 'desktop';
    }

    /**
     * Extract utm_source query parameter from URL if present.
     */
    public static function extractUtmSource(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }
        $queryStr = parse_url($url, PHP_URL_QUERY);
        if (empty($queryStr)) {
            return null;
        }
        parse_str($queryStr, $params);
        $utm = trim((string) ($params['utm_source'] ?? ''));
        return $utm !== '' ? mb_substr($utm, 0, 255) : null;
    }

    /**
     * Two-layer AI Search detection:
     * 1. Check URL query (utm_source) for AI platform keywords.
     * 2. Fallback to Referer / document.referrer domain matching.
     */
    public static function detectAiSource(?string $url, ?string $referrer): ?string
    {
        $utmKeywords = [
            'chatgpt'    => 'ChatGPT',
            'openai'     => 'ChatGPT',
            'perplexity' => 'Perplexity AI',
            'claude'     => 'Claude',
            'anthropic'  => 'Claude',
            'gemini'     => 'Google Gemini',
            'bard'       => 'Google Gemini',
            'aistudio'   => 'Google Gemini',
            'copilot'    => 'Microsoft Copilot',
            'grok'       => 'Grok (xAI)',
            'x.ai'       => 'Grok (xAI)',
            'deepseek'   => 'DeepSeek',
            'meta.ai'    => 'Meta AI',
            'you.com'    => 'You.com',
            'phind'      => 'Phind',
            'poe'        => 'Poe',
            'mistral'    => 'Mistral Le Chat',
        ];

        // Layer 1: Check utm_source query parameter
        $utmSource = static::extractUtmSource($url);
        if ($utmSource !== null) {
            $utmLower = strtolower($utmSource);
            foreach ($utmKeywords as $needle => $label) {
                if (str_contains($utmLower, $needle)) {
                    return $label;
                }
            }
        }

        // Layer 2: Check Referrer domain
        if (!empty($referrer)) {
            $host = parse_url($referrer, PHP_URL_HOST);
            if (!empty($host)) {
                $host = preg_replace('/^www\./i', '', strtolower($host));
                $domainMap = [
                    'chatgpt.com'          => 'ChatGPT',
                    'chat.openai.com'      => 'ChatGPT',
                    'openai.com'           => 'ChatGPT',
                    'perplexity.ai'        => 'Perplexity AI',
                    'claude.ai'            => 'Claude',
                    'anthropic.com'        => 'Claude',
                    'gemini.google.com'    => 'Google Gemini',
                    'bard.google.com'      => 'Google Gemini',
                    'aistudio.google.com'  => 'Google Gemini',
                    'copilot.microsoft.com'=> 'Microsoft Copilot',
                    'edgeservices.bing.com'=> 'Microsoft Copilot',
                    'grok.com'             => 'Grok (xAI)',
                    'x.ai'                 => 'Grok (xAI)',
                    'deepseek.com'         => 'DeepSeek',
                    'meta.ai'              => 'Meta AI',
                    'you.com'              => 'You.com',
                    'phind.com'            => 'Phind',
                    'poe.com'              => 'Poe',
                    'chat.mistral.ai'      => 'Mistral Le Chat',
                ];
                foreach ($domainMap as $domain => $label) {
                    if ($host === $domain || str_ends_with($host, '.' . $domain)) {
                        return $label;
                    }
                }
            }
        }

        return null;
    }

    /**
     * Resolve visitor IP (with public IP fallback for local environments).
     */
    public static function resolveVisitorIp(): ?string
    {
        $ip = request()->ip();
        if ($ip === '127.0.0.1' || $ip === '::1' || str_starts_with((string) $ip, '192.168.') || str_starts_with((string) $ip, '10.')) {
            try {
                $publicIp = \Illuminate\Support\Facades\Cache::remember('public_ip_machine', 3600, function () {
                    $r = \Illuminate\Support\Facades\Http::timeout(2)->get('https://api.ipify.org?format=json');
                    return $r->successful() ? $r->json('ip') : null;
                });
                if ($publicIp) {
                    $ip = $publicIp;
                }
            } catch (\Exception $e) {
            }
        }
        return $ip;
    }

    /**
     * Record an event
     */
    public static function record(string $type, ?string $url = null, array $extra = []): void
    {
        try {
            $ip = static::resolveVisitorIp();

            $location = \Illuminate\Support\Facades\Cache::remember('ip_loc_'.$ip, 86400, function() use($ip) {
                try {
                    $res = \Illuminate\Support\Facades\Http::timeout(2)->get("http://ip-api.com/json/{$ip}?fields=status,city,regionName,countryCode");
                    if ($res->successful() && $res['status'] === 'success' && !empty($res['city'])) {
                        return $res['city'] . ', ' . $res['countryCode'];
                    }
                } catch (\Exception $e) {}
                return 'Unknown';
            });

            $resolvedUrl      = $url ?? request()->fullUrl();
            $resolvedReferrer = $extra['referrer'] ?? request()->header('referer');
            $utmSource        = $extra['utm_source'] ?? static::extractUtmSource($resolvedUrl);
            $aiSource         = $extra['ai_source'] ?? static::detectAiSource($resolvedUrl, $resolvedReferrer);

            static::create(array_merge([
                'event_type'  => $type,
                'page_url'    => $resolvedUrl,
                'page_title'  => $extra['page_title'] ?? null,
                'referrer'    => $resolvedReferrer,
                'utm_source'  => $utmSource,
                'ai_source'   => $aiSource,
                'user_agent'  => request()->userAgent(),
                'ip_address'  => $ip,
                'country'     => $location,
                'device_type' => static::detectDevice(request()->userAgent() ?? ''),
            ], $extra));
        } catch (\Exception $e) {
            // Silently fail - analytics should not break the site
        }
    }

    /**
     * Aggregate top visited pages normalized by clean URL path (merges domains, schemes, queries, trailing slashes).
     */
    public static function topPagesByPath($from, $to, int $limit = 10): \Illuminate\Support\Collection
    {
        $rows = static::ofType('pageview')
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('page_url, COUNT(*) as views')
            ->groupBy('page_url')
            ->get();

        $merged = [];
        foreach ($rows as $row) {
            $path = parse_url($row->page_url ?? '/', PHP_URL_PATH) ?: '/';
            if ($path !== '/') {
                $path = rtrim($path, '/');
                if ($path === '') {
                    $path = '/';
                }
            }
            $merged[$path] = ($merged[$path] ?? 0) + (int) $row->views;
        }

        arsort($merged);

        return collect($merged)
            ->take($limit)
            ->map(fn($views, $path) => (object) [
                'page_url' => $path,
                'path'     => $path,
                'views'    => $views,
            ])
            ->values();
    }

    /**
     * Aggregate AI Search platform breakdown for a date range.
     */
    public static function aiSourceBreakdown($from, $to): \Illuminate\Support\Collection
    {
        return static::ofType('pageview')
            ->whereBetween('created_at', [$from, $to])
            ->whereNotNull('ai_source')
            ->selectRaw('ai_source, COUNT(*) as count')
            ->groupBy('ai_source')
            ->orderByDesc('count')
            ->pluck('count', 'ai_source');
    }

    /**
     * Update visitor IP location cache & recent pageviews using verified GPS city.
     */
    public static function updateGpsLocation(string $cityLabel): void
    {
        try {
            $cityLabel = trim(mb_substr($cityLabel, 0, 120));
            if ($cityLabel === '') {
                return;
            }
            $ip = static::resolveVisitorIp();
            if ($ip) {
                \Illuminate\Support\Facades\Cache::put('ip_loc_' . $ip, $cityLabel, 86400);
                static::where('ip_address', $ip)
                    ->where('created_at', '>=', now()->subHours(2))
                    ->update(['country' => $cityLabel]);
            }
        } catch (\Exception $e) {
            // Silently fail
        }
    }
}
