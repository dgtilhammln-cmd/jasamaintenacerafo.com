<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Google Search Console Verification (set via Admin > Pengaturan) --}}
    @if(!empty($googleVerif))
        {!! $googleVerif !!}
    @endif

    @php
        // Single cached DB call for ALL settings — prevents N+1 queries per page load
        $layoutSettings  = \App\Models\Setting::getAllAsArray();
        $favicon         = !empty($layoutSettings['favicon']) ? asset('storage/'.$layoutSettings['favicon']) : asset('favicon.ico');
        $tAccent         = $layoutSettings['color_accent'] ?? null;
        $tMain           = $layoutSettings['color_main']   ?? null;
        $tText           = $layoutSettings['color_text']   ?? null;
        $breadcrumbBg    = $layoutSettings['breadcrumb_bg'] ?? null;
        $preloaderLogo   = $layoutSettings['logo'] ?? null;
        $headScripts     = $layoutSettings['head_scripts']  ?? '';
        $bodyScripts     = $layoutSettings['body_scripts']  ?? '';
        $headerAccent    = $layoutSettings['header_accent_color'] ?? '#0F172A';
        $brandColor      = !empty($layoutSettings['brand_color']) ? $layoutSettings['brand_color'] : $headerAccent;
        $preloaderAccent = $layoutSettings['preloader_accent_color'] ?? $headerAccent;
        $preloaderEnable = $layoutSettings['preloader_enable'] ?? '1';
        $preloaderStyle  = $layoutSettings['preloader_style'] ?? 'option_2';
        $scrollbarThumb  = $layoutSettings['scrollbar_thumb_color'] ?? '#00875A';
        $scrollbarTrack  = $layoutSettings['scrollbar_track_color'] ?? '#F1F5F9';
        $googleVerif     = $layoutSettings['google_verification'] ?? '';
    @endphp

    {{-- SEO Component --}}
    @include('components.seo')

    {{-- Favicon (single source of truth: /storage/settings/favicon.png) --}}
    <link rel="icon" type="image/png" href="{{ $favicon }}">
    <link rel="shortcut icon" href="{{ $favicon }}">
    <link rel="apple-touch-icon" href="{{ $favicon }}">

    {{-- Resource Hints: Preconnect & DNS Prefetch for fast CDN lookups --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://unpkg.com">
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://api.whatsapp.com">

    {{-- Google Fonts: Montserrat — Non-blocking --}}
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,600;0,700;0,800&display=swap" onload="this.rel='stylesheet'" crossorigin>
    <noscript><link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,600;0,700;0,800&display=swap" rel="stylesheet"></noscript>

    {{-- AOS Animate on Scroll — Non-blocking (deferred via media trick, self-hosted) --}}
    <link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet"></noscript>

    @stack('head')

    {{-- App CSS (Inlined for 99+ Lighthouse Score) --}}
    @if(file_exists(public_path('build/assets')) && count(glob(public_path('build/assets/*.css'))) > 0)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        @if(file_exists(public_path('css/app.css')))
            <style>
                {!! file_get_contents(public_path('css/app.css')) !!}
            </style>
        @else
            <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        @endif
    @endif

    {{-- Dynamic Theme Colors --}}
    <style>
        :root {
            --brand: {{ $brandColor }};
            --brand-dark: {{ $brandColor }};
            @if($tAccent) --accent: {{ $tAccent }} !important; --accent-dark: {{ $tAccent }} !important; @endif
            @if($tMain)   --bg-base: {{ $tMain }} !important; --bg-1: {{ $tMain }} !important; @endif
            @if($tText)   --text-1: {{ $tText }} !important; @endif
        }
        /* ── Global Scrollbar ───────────────── */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: {{ $scrollbarTrack }}; }
        ::-webkit-scrollbar-thumb {
            background: {{ $scrollbarThumb }};
            border-radius: 99px;
            border: 2px solid {{ $scrollbarTrack }};
        }
        ::-webkit-scrollbar-thumb:hover { background: {{ $scrollbarThumb }}; filter: brightness(0.85); }
        * { scrollbar-width: thin; scrollbar-color: {{ $scrollbarThumb }} {{ $scrollbarTrack }}; }
    </style>

    {{-- Page Hero Component — Global CSS --}}
    <style>
        /* ═══ PAGE HERO (ph-*) Component ═══════════════════════════════════
           Dipakai di: equipment, services, about, gallery, contact, artikel
           padding-top di-override via inline style dari component blade
        ═══════════════════════════════════════════════════════════════════ */
        .ph-hero {
            position: relative;
            display: flex;
            align-items: flex-end;
            min-height: 150px;
            padding-bottom: 2rem;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
            overflow: hidden;
            /* default fallback bg jika tidak ada image/overlay */
            background: #0F172A;
        }
        .ph-bg-img {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            z-index: 0;
            transition: opacity 0.3s;
        }
        .ph-bg-overlay {
            position: absolute;
            inset: 0;
            z-index: 1;
        }
        .ph-inner {
            position: relative;
            z-index: 2;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            text-align: left;
        }
        .ph-title {
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(1.4rem, 3.5vw, 2.25rem);
            font-weight: 700;
            color: #ffffff;
            line-height: 1.2;
            letter-spacing: -0.02em;
            margin: 0 0 0.5rem;
        }
        .ph-breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            flex-wrap: wrap;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.78rem;
            font-weight: 500;
        }
        .ph-crumb-link {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            transition: color 0.2s;
        }
        .ph-crumb-link:hover {
            color: #fff;
        }
        .ph-crumb-sep {
            color: rgba(255,255,255,0.3);
            font-size: 0.65rem;
            user-select: none;
        }
        .ph-crumb-current {
            color: rgba(255,255,255,0.88);
            font-weight: 600;
        }
        @media (max-width: 768px) {
            .ph-hero {
                min-height: 110px;
                padding-left: 1rem;
                padding-right: 1rem;
                padding-bottom: 1.5rem;
            }
            .ph-title { font-size: clamp(1.1rem, 5vw, 1.5rem); }
            .ph-breadcrumb { font-size: 0.7rem; }
        }

        /* Legacy .page-hero (breadcrumb bg setting) */
        @if($breadcrumbBg)
        .page-hero {
            background-image: url('{{ asset('storage/'.$breadcrumbBg) }}') !important;
            background-size: cover !important;
            background-position: center center !important;
            position: relative;
        }
        .page-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(12,26,58, 0.75);
            z-index: 0;
        }
        .page-hero > div, .page-hero .sv-hero-inner, .page-hero .article-hero-inner {
            position: relative;
            z-index: 2;
        }
        @endif
    </style>

    @stack('styles')

    {{-- Performance: Critical rendering path meta --}}
    <meta name="theme-color" content="{{ $brandColor }}">

    {{-- Custom Head Scripts (e.g. GTM, Analytics) --}}
    {!! $headScripts !!}
</head>
<body>
    {{-- Preloader --}}
    {{-- Preloader Options --}}
    <style>
        #cv-preloader {
            position: fixed; inset: 0; z-index: 99999;
            display: flex; align-items: center; justify-content: center;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        body.loaded #cv-preloader { opacity: 0; visibility: hidden; pointer-events: none; }
        @if(($preloaderEnable ?? '1') == '0')
        #cv-preloader { display: none !important; }
        @endif

        /* ── OPSI 1: KLASIK MINIMALIS ── */
        .cv-preloader-op1 {
            background: #ffffff;
            width: 100%; height: 100%;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
        }
        .cv-op1-logo-wrap {
            position: relative; margin-bottom: 1.5rem;
            display: flex; align-items: center; justify-content: center;
        }
        .cv-op1-logo {
            max-width: 170px; max-height: 85px; object-fit: contain;
            animation: op1-pulse 1.8s ease-in-out infinite;
        }
        .cv-op1-bar {
            width: 180px; height: 3px; background: #F1F5F9;
            position: relative; overflow: hidden; border-radius: 0;
        }
        .cv-op1-bar-fill {
            position: absolute; left: 0; top: 0; height: 100%; width: 50%;
            background: {{ $preloaderAccent }};
            animation: op1-slide 1.4s ease-in-out infinite;
        }
        @keyframes op1-pulse {
            0%, 100% { opacity: 0.85; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.03); }
        }
        @keyframes op1-slide {
            0% { left: -50%; }
            100% { left: 100%; }
        }

        /* ── OPSI 2: ENGINEERING / TEKNIK TELEMETRY GRID ── */
        .cv-preloader-op2 {
            background: #090E17;
            width: 100%; height: 100%;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            position: relative; overflow: hidden; font-family: 'Montserrat', monospace, sans-serif;
        }
        /* Blueprint grid background */
        .cv-op2-grid {
            position: absolute; inset: 0;
            background-size: 36px 36px;
            background-image: 
                linear-gradient(to right, rgba(220, 38, 38, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(220, 38, 38, 0.05) 1px, transparent 1px);
            pointer-events: none;
        }
        /* HUD Circuit Box (Sharp corners) */
        .cv-op2-box {
            position: relative; z-index: 2;
            background: rgba(15, 23, 42, 0.85);
            border: 1.5px solid rgba(220, 38, 38, 0.35);
            border-radius: 0 !important;
            padding: 2.25rem 2.5rem;
            width: 90%; max-width: 440px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.6), 0 0 30px rgba(220, 38, 38, 0.12);
            backdrop-filter: blur(10px);
            text-align: center;
        }
        /* 4 Crosshairs on corners */
        .cv-op2-corner {
            position: absolute; width: 10px; height: 10px;
            border-color: #DC2626; border-style: solid;
        }
        .cv-op2-corner-tl { top: -1px; left: -1px; border-width: 2.5px 0 0 2.5px; }
        .cv-op2-corner-tr { top: -1px; right: -1px; border-width: 2.5px 2.5px 0 0; }
        .cv-op2-corner-bl { bottom: -1px; left: -1px; border-width: 0 0 2.5px 2.5px; }
        .cv-op2-corner-br { bottom: -1px; right: -1px; border-width: 0 2.5px 2.5px 0; }

        .cv-op2-badge {
            display: inline-flex; align-items: center; gap: 0.5rem;
            font-size: 0.7rem; font-weight: 800; color: #DC2626;
            letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 1rem;
        }
        .cv-op2-badge-dot {
            width: 7px; height: 7px; background: #DC2626; border-radius: 0;
            animation: op2-blink 1s infinite alternate;
        }
        .cv-op2-logo {
            max-width: 170px; max-height: 70px; object-fit: contain; margin: 0 auto 1.25rem;
            display: block; filter: brightness(1.1);
        }
        /* Wave / Circuit Signal */
        .cv-op2-wave {
            width: 100%; height: 26px; margin: 0.75rem auto 1.25rem;
            stroke: #DC2626; fill: none; stroke-width: 2;
            stroke-dasharray: 200; stroke-dashoffset: 200;
            animation: op2-dash 2s linear infinite;
        }
        /* Telemetry Status text */
        .cv-op2-telemetry {
            font-size: 0.72rem; font-family: monospace, 'Courier New', sans-serif;
            color: #94A3B8; letter-spacing: 0.05em; line-height: 1.5; margin-bottom: 1.25rem;
        }
        .cv-op2-telemetry strong { color: #F8FAFC; }
        /* Technical Progress Bar */
        .cv-op2-track {
            width: 100%; height: 4px; background: rgba(255, 255, 255, 0.08);
            position: relative; overflow: hidden; border-radius: 0;
        }
        .cv-op2-fill {
            position: absolute; left: 0; top: 0; height: 100%; width: 40%;
            background: linear-gradient(90deg, transparent, #DC2626, #F87171);
            animation: op2-scan 1.2s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        }

        @keyframes op2-blink { 0% { opacity: 0.2; } 100% { opacity: 1; } }
        @keyframes op2-dash { 0% { stroke-dashoffset: 200; } 100% { stroke-dashoffset: 0; } }
        @keyframes op2-scan { 0% { left: -40%; } 100% { left: 100%; } }
    </style>

    <div id="cv-preloader">
        @if($preloaderStyle === 'option_1')
            {{-- OPSI 1: KLASIK MINIMALIS --}}
            <div class="cv-preloader-op1">
                <div class="cv-op1-logo-wrap">
                    @if($preloaderLogo)
                        <img src="{{ asset('storage/'.$preloaderLogo) }}" alt="Loading..." class="cv-op1-logo">
                    @else
                        <div style="font-family:'Montserrat',sans-serif;font-size:1.4rem;font-weight:800;color:#0F172A;">{{ strtoupper($companyName) }}</div>
                    @endif
                </div>
                <div class="cv-op1-bar">
                    <div class="cv-op1-bar-fill"></div>
                </div>
            </div>
        @else
            {{-- OPSI 2: ENGINEERING / TEKNIK TELEMETRY --}}
            <div class="cv-preloader-op2">
                <div class="cv-op2-grid"></div>
                <div class="cv-op2-box">
                    <div class="cv-op2-corner cv-op2-corner-tl"></div>
                    <div class="cv-op2-corner cv-op2-corner-tr"></div>
                    <div class="cv-op2-corner cv-op2-corner-bl"></div>
                    <div class="cv-op2-corner cv-op2-corner-br"></div>

                    <div class="cv-op2-badge">
                        <span class="cv-op2-badge-dot"></span>
                        HIGH-VOLTAGE ENGINEERING TELEMETRY
                    </div>

                    @if($preloaderLogo)
                        <img src="{{ asset('storage/'.$preloaderLogo) }}" alt="PT. Mardika Sarana Engineering" class="cv-op2-logo">
                    @else
                        <div style="font-size:1.25rem;font-weight:800;color:#FFFFFF;letter-spacing:-0.02em;margin-bottom:1rem;">
                            {{ strtoupper($companyName) }}
                        </div>
                    @endif

                    <svg class="cv-op2-wave" viewBox="0 0 200 24">
                        <path d="M0,12 L50,12 L65,2 L80,22 L95,8 L105,16 L115,12 L200,12" />
                    </svg>

                    <div class="cv-op2-telemetry">
                        <div>FREQUENCY: <strong>50.0 Hz AC</strong> &bull; STATUS: <strong style="color:#22C55E;">ACTIVE</strong></div>
                        <div>CALIBRATION: <strong>IEC 60422 / SPLN</strong></div>
                    </div>

                    <div class="cv-op2-track">
                        <div class="cv-op2-fill"></div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script>
        (function() {
            function removePreloader() {
                document.body.classList.add('loaded');
                var p = document.getElementById('cv-preloader');
                if (p) {
                    setTimeout(function() {
                        if (p && p.parentNode) p.parentNode.removeChild(p);
                    }, 200);
                }
            }
            if (document.readyState === 'complete' || document.readyState === 'interactive') {
                removePreloader();
            } else {
                window.addEventListener('DOMContentLoaded', removePreloader);
                window.addEventListener('load', removePreloader);
            }
        })();
    </script>    {{-- Navbar --}}
    @include('components.navbar')

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('components.footer')

    {{-- Floating WA Button --}}
    @include('components.wa-button')

    {{-- Request Order Modal (global) --}}
    @include('components.order-modal')

    {{-- AOS — Defer --}}
    <script>
    (function() {
        var style = document.createElement('style');
        style.textContent = '[data-aos]{opacity:1!important;transform:none!important;}';
        style.id = 'aos-fallback';
        document.head.appendChild(style);
    })();
    </script>
    <script defer src="{{ asset('vendor/aos/aos.js') }}" onload="
        var fb = document.getElementById('aos-fallback');
        if(fb) fb.remove();
        AOS.init({ duration: 600, once: true, offset: 60, easing: 'ease-out-cubic', disable: function(){ return window.innerWidth < 768; } });
    "></script>

    {{-- Intersection Observer Lazy Load: enable native lazy load fallback --}}
    <script>
    if ('loading' in HTMLImageElement.prototype) {
        // Browser supports native lazy loading — already handled by loading="lazy" attributes
    } else {
        // Fallback: dynamically load lozad.js for older browsers
        var s = document.createElement('script');
        s.src = "{{ asset('vendor/lozad/lozad.min.js') }}";
        s.onload = function() {
            var observer = lozad('[data-src]', {
                loaded: function(el) { el.classList.add('loaded'); }
            });
            observer.observe();
        };
        document.head.appendChild(s);
    }
    </script>

    {{-- Global WA Link Interceptor --}}
    <script>
    document.addEventListener('click', function(e) {
        const link = e.target.closest('a');
        if (!link) return;
        if (link.href && (link.href.includes('wa.me') || link.href.includes('api.whatsapp.com/send') || link.href.includes('whatsapp.com') || link.href.includes('wa.link'))) {
            e.preventDefault();
            let trackName = link.getAttribute('data-track') ? link.getAttribute('data-track') : 'In-Text Link';
            if (typeof openOrderModal === 'function') {
                window.pendingWaUrl = link.href;
                openOrderModal('WhatsApp CTA: ' + trackName);
            } else {
                window.open(link.href, '_blank', 'noopener,noreferrer');
            }
        }
    });
    </script>

    {{-- AI Search Tracking (2-Layer Detection: utm_source + document.referrer) --}}
    <script>
    (function() {
        try {
            var params = new URLSearchParams(window.location.search);
            var utm = (params.get('utm_source') || '').toLowerCase();
            var ref = (document.referrer || '').toLowerCase();
            var aiPatterns = ['chatgpt', 'openai', 'perplexity', 'claude', 'anthropic', 'gemini', 'bard', 'aistudio', 'copilot', 'grok', 'x.ai', 'deepseek', 'meta.ai', 'you.com', 'phind', 'poe', 'mistral'];
            var isAi = aiPatterns.some(function(p) { return utm.indexOf(p) !== -1 || ref.indexOf(p) !== -1; });
            var storageKey = 'mse_ai_tracked_' + window.location.pathname + window.location.search;
            if (isAi && !sessionStorage.getItem(storageKey)) {
                sessionStorage.setItem(storageKey, '1');
                var token = document.querySelector('meta[name="csrf-token"]')?.content;
                if (token) {
                    fetch('/track/ai_visit', {
                        method: 'POST',
                        keepalive: true,
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                        body: JSON.stringify({ url: window.location.href, referrer: document.referrer })
                    }).catch(function() {});
                }
            }
        } catch (e) {}
    })();
    </script>

    {{-- Service Worker: Offline & Fast Cache for User Devices --}}
    <script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
            navigator.serviceWorker.register('/sw.js').catch(function(err) {
                console.debug('SW registration skipped:', err);
            });
        });
    }
    </script>

    @stack('scripts')

    {{-- Custom Body Scripts --}}
    {!! $bodyScripts !!}
</body>
</html>
