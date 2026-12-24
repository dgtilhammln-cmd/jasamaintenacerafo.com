<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class AnalyticsEvent extends Model
{
    protected $fillable = [
        'event_type', 'page_url', 'page_path', 'page_title', 'referrer',
        'utm_source', 'ai_source',
        'user_agent', 'ip_address', 'country', 'device_type', 'visitor_hash'
    ];

    /**
     * Detect automated bots, scrapers, CLI HTTP clients, and headless monitors.
     */
    public static function isBotUserAgent(?string $ua): bool
    {
        $ua = trim((string) $ua);
        if ($ua === '') {
            return true;
        }

        return (bool) preg_match(
            '/(bot|crawl|spider|slurp|mediapartners|bingpreview|facebookexternalhit|facebot|whatsapp|telegrambot|twitterbot|linkedinbot|discordbot|pinterest|applebot|semrush|ahrefs|mj12bot|dotbot|petalbot|bytespider|gptbot|claudebot|chatgpt|perplexity|yandex|baidu|duckduckbot|ia_archiver|curl\/|wget\/|python-requests|python-urllib|httpx|aiohttp|axios|node-fetch|undici|go-http-client|java\/|okhttp|libwww-perl|php\/|guzzle|postman|insomnia|headlesschrome|phantomjs|selenium|playwright|puppeteer|lighthouse|gtmetrix|pagespeed|uptimerobot|pingdom|statuscake|hetrixtools|datadog)/i',
            $ua
        );
    }

    /**
     * Normalize a full URL or path to a clean path (no query string or trailing slash).
     */
    public static function normalizePath(?string $url): string
    {
        $rawPath = parse_url((string) ($url ?? ''), PHP_URL_PATH);
        $path = '/' . ltrim((string) ($rawPath ?: '/'), '/');
        if (strlen($path) > 1) {
            $path = rtrim($path, '/');
        }
        return substr($path, 0, 500);
    }

    /**
     * Compute a deterministic daily/persistent visitor fingerprint from IP + User-Agent.
     */
    public static function makeVisitorHash(?string $ip, ?string $ua): string
    {
        $cleanIp = trim((string) ($ip ?: 'unknown'));
        $cleanUa = strtolower(substr(trim((string) ($ua ?? '')), 0, 250));
        return hash('sha256', $cleanIp . '|' . $cleanUa);
    }

    /**
     * SQL expression for unique visitor identity (falls back to ip_address if null).
     */
    public static function uniqueVisitorSql(string $alias = ''): string
    {
        $prefix = $alias !== '' ? $alias . '.' : '';
        return "COALESCE(NULLIF({$prefix}visitor_hash, ''), {$prefix}ip_address)";
    }

    /**
     * Count distinct unique visitors for an event type within a date range.
     */
    public static function countUnique(string $type, $from, $to): int
    {
        $expr = static::uniqueVisitorSql();
        return (int) static::ofType($type)
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw("COUNT(DISTINCT {$expr}) as total")
            ->value('total');
    }

    /**
     * Count daily distinct unique visitors keyed by Y-m-d date.
     */
    public static function dailyUnique(string $type, $from, $to)
    {
        $expr = static::uniqueVisitorSql();
        return static::ofType($type)
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw("DATE(created_at) as date, COUNT(DISTINCT {$expr}) as count")
            ->groupBy('date')
            ->pluck('count', 'date');
    }

    /**
     * Top pages ranked by unique visitors within a date range.
     */
    public static function uniqueTopPages($from, $to, int $limit = 10)
    {
        $rows = static::ofType('pageview')
            ->whereBetween('created_at', [$from, $to])
            ->get(['page_path', 'page_url', 'visitor_hash', 'ip_address']);

        $buckets = [];
        foreach ($rows as $row) {
            $path = $row->page_path ?: static::normalizePath($row->page_url);
            $visitorKey = $row->visitor_hash ?: ($row->ip_address ?: spl_object_id($row));
            $buckets[$path][$visitorKey] = true;
        }

        $result = [];
        foreach ($buckets as $path => $visitors) {
            $result[] = (object) [
                'path'  => $path,
                'views' => count($visitors),
            ];
        }

        usort($result, fn ($a, $b) => $b->views <=> $a->views);
        return collect(array_slice($result, 0, $limit));
    }

    /**
     * Device breakdown counted by unique visitors.
     */
    public static function uniqueDevices($from, $to)
    {
        $expr = static::uniqueVisitorSql();
        return static::ofType('pageview')
            ->whereBetween('created_at', [$from, $to])
            ->whereNotNull('device_type')
            ->selectRaw("device_type, COUNT(DISTINCT {$expr}) as count")
            ->groupBy('device_type')
            ->pluck('count', 'device_type');
    }

    /**
     * Location breakdown counted by unique visitors.
     */
    public static function uniqueLocations($from, $to, int $limit = 10)
    {
        $expr = static::uniqueVisitorSql();
        return static::ofType('pageview')
            ->whereBetween('created_at', [$from, $to])
            ->whereNotNull('country')
            ->where('country', '!=', '')
            ->selectRaw("country, COUNT(DISTINCT {$expr}) as count")
            ->groupBy('country')
            ->orderByDesc('count')
            ->limit($limit)
            ->pluck('count', 'country');
    }

    /**
     * AI search traffic breakdown counted by unique visitors.
     */
    public static function uniqueAiSourceBreakdown($from, $to)
    {
        $expr = static::uniqueVisitorSql();
        return static::ofType('pageview')
            ->whereBetween('created_at', [$from, $to])
            ->whereNotNull('ai_source')
            ->where('ai_source', '!=', '')
            ->selectRaw("ai_source, COUNT(DISTINCT {$expr}) as count")
            ->groupBy('ai_source')
            ->orderByDesc('count')
            ->pluck('count', 'ai_source');
    }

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
            $ua = (string) (request()->userAgent() ?? '');
            if (static::isBotUserAgent($ua)) {
                return;
            }

            $ip          = static::resolveVisitorIp();
            $visitorHash = $extra['visitor_hash'] ?? static::makeVisitorHash($ip, $ua);
            $pagePath    = $extra['page_path'] ?? static::normalizePath($url ?? request()->fullUrl());

            // Deduplicate per day so F5 refreshes or spam clicks cannot inflate stats
            if ($type === 'pageview') {
                $alreadyRecorded = static::where('event_type', 'pageview')
                    ->where('visitor_hash', $visitorHash)
                    ->where('page_path', $pagePath)
                    ->where('created_at', '>=', now()->startOfDay())
                    ->exists();
                if ($alreadyRecorded) {
                    return;
                }
            } elseif (in_array($type, ['wa_click', 'phone_click', 'email_click'], true)) {
                $alreadyRecorded = static::where('event_type', $type)
                    ->where('visitor_hash', $visitorHash)
                    ->where('created_at', '>=', now()->startOfDay())
                    ->exists();
                if ($alreadyRecorded) {
                    return;
                }
            }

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
                'event_type'   => $type,
                'page_url'     => $resolvedUrl,
                'page_path'    => $pagePath,
                'page_title'   => $extra['page_title'] ?? null,
                'referrer'     => $resolvedReferrer,
                'utm_source'   => $utmSource,
                'ai_source'    => $aiSource,
                'user_agent'   => request()->userAgent(),
                'ip_address'   => $ip,
                'country'      => $location,
                'device_type'  => static::detectDevice(request()->userAgent() ?? ''),
                'visitor_hash' => $visitorHash,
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
