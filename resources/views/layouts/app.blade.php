<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        // Single cached DB call for ALL settings — prevents N+1 queries per page load
        $layoutSettings  = \App\Models\Setting::getAllAsArray();
        $favRel          = !empty($layoutSettings['favicon']) ? ltrim($layoutSettings['favicon'], '/') : null;
        if ($favRel === 'settings/favicon.png') {
            $favRel = null;
        }
        $favVer          = ($favRel && file_exists(storage_path('app/public/' . $favRel)))
            ? filemtime(storage_path('app/public/' . $favRel))
            : (file_exists(public_path('mse-icon.png')) ? filemtime(public_path('mse-icon.png')) : '2');
        $favicon         = ($favRel ? asset('storage/' . $favRel) : asset('mse-icon.png')) . '?v=' . $favVer;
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
        $rawGtmId        = trim((string) ($layoutSettings['gtm_id'] ?? ''));
        $gtmId           = preg_match('/^GTM-[A-Z0-9]+$/i', $rawGtmId) ? strtoupper($rawGtmId) : '';
        $rawGa4Id        = trim((string) ($layoutSettings['ga4_id'] ?? ''));
        $ga4Id           = preg_match('/^G-[A-Z0-9]+$/i', $rawGa4Id) ? strtoupper($rawGa4Id) : '';
    @endphp

    {{-- SEO Component --}}
    @include('components.seo')

    {{-- Favicon (Google Search standard 192x192 + 32x32 + .ico) --}}
    <link rel="icon" type="image/png" sizes="192x192" href="{{ $favicon }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('mse-icon-32.png') }}?v={{ $favVer }}">
    <link rel="shortcut icon" href="{{ asset('mse-icon.ico') }}?v={{ $favVer }}">
    <link rel="apple-touch-icon" sizes="192x192" href="{{ $favicon }}">

    {{-- Resource Hints: Preconnect & DNS Prefetch for fast CDN lookups --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://unpkg.com">
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://api.whatsapp.com">

    {{-- Google Fonts: Montserrat — Non-blocking (loaded weights match all public CSS: 400, 500, 600, 700, 800) --}}
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800&display=swap" onload="this.rel='stylesheet'" crossorigin>
    <noscript><link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800&display=swap" rel="stylesheet"></noscript>

    {{-- AOS Animate on Scroll — Non-blocking (deferred via media trick, self-hosted) --}}
    <link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet"></noscript>

    @stack('head')

    {{-- App CSS (External cacheable stylesheet with version hash) --}}
    @if(file_exists(public_path('build/assets')) && count(glob(public_path('build/assets/*.css'))) > 0)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ file_exists(public_path('css/app.css')) ? filemtime(public_path('css/app.css')) : '1' }}">
    @endif

    {{-- Dynamic Theme Variables & Scrollbar --}}
    <style>
        html, body { max-width: 100% !important; overflow-x: clip !important; }
        main { max-width: 100%; overflow-x: clip; }
        *, *::before, *::after { box-sizing: border-box; }
        :root {
            --brand: {{ $brandColor }};
            --brand-dark: {{ $brandColor }};
            --preloader-accent: {{ $preloaderAccent }};
            @if($tAccent) --accent: {{ $tAccent }} !important; --accent-dark: {{ $tAccent }} !important; @endif
            @if($tMain)   --bg-base: {{ $tMain }} !important; --bg-1: {{ $tMain }} !important; @endif
            @if($tText)   --text-1: {{ $tText }} !important; @endif
        }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: {{ $scrollbarTrack }}; }
        ::-webkit-scrollbar-thumb {
            background: {{ $scrollbarThumb }};
            border-radius: 99px;
            border: 2px solid {{ $scrollbarTrack }};
        }
        ::-webkit-scrollbar-thumb:hover { background: {{ $scrollbarThumb }}; filter: brightness(0.85); }
        * { scrollbar-width: thin; scrollbar-color: {{ $scrollbarThumb }} {{ $scrollbarTrack }}; }
        @if(($preloaderEnable ?? '1') == '0')
        #cv-preloader { display: none !important; }
        @else
        #cv-preloader {
            position: fixed; inset: 0; z-index: 99999;
            display: flex; align-items: center; justify-content: center;
            background: {{ ($preloaderStyle ?? 'option_2') === 'option_1' ? '#ffffff' : '#090E17' }};
            opacity: 1; visibility: visible;
            transition: opacity 0.45s ease, visibility 0.45s ease;
        }
        body.loaded #cv-preloader { opacity: 0; visibility: hidden; pointer-events: none; }
        .cv-preloader-op1 {
            background: #ffffff; width: 100%; height: 100%;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
        }
        .cv-op1-logo-wrap { position: relative; margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: center; }
        .cv-op1-logo { max-width: 170px; max-height: 85px; object-fit: contain; animation: op1-pulse 1.6s ease-in-out infinite; }
        .cv-op1-bar { width: 180px; height: 3px; background: #F1F5F9; position: relative; overflow: hidden; }
        .cv-op1-bar-fill { position: absolute; left: 0; top: 0; height: 100%; width: 50%; background: var(--preloader-accent, #0F172A); animation: op1-slide 1.2s ease-in-out infinite; }
        @keyframes op1-pulse { 0%, 100% { opacity: 0.88; transform: scale(1); } 50% { opacity: 1; transform: scale(1.03); } }
        @keyframes op1-slide { 0% { left: -50%; } 100% { left: 100%; } }
        @endif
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

    {{-- Google Tag Manager (Head) --}}
    @if(!empty($gtmId))
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $gtmId }}');</script>
    @endif

    {{-- Google Analytics 4 (gtag.js) --}}
    @if(!empty($ga4Id))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga4Id }}"></script>
    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ $ga4Id }}');</script>
    @endif

    {{-- Custom Head Scripts (e.g. GTM, Analytics) --}}
    {!! $headScripts !!}
</head>
<body>
    {{-- Google Tag Manager (noscript) --}}
    @if(!empty($gtmId))
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif
    {{-- Preloader --}}
    @if(($preloaderEnable ?? '1') !== '0')
    <div id="cv-preloader">
        @if($preloaderStyle === 'option_1')
            {{-- OPSI 1: KLASIK MINIMALIS --}}
            <div class="cv-preloader-op1">
                <div class="cv-op1-logo-wrap">
                    @if($preloaderLogo)
                        <img src="{{ asset('storage/'.$preloaderLogo) }}" alt="{{ $companyName }}" class="cv-op1-logo" loading="eager" fetchpriority="high">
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
                        <img src="{{ asset('storage/'.$preloaderLogo) }}" alt="{{ $companyName }}" class="cv-op2-logo" loading="eager" fetchpriority="high">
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
            var startTime = Date.now();
            var minVisibleMs = 450;
            var hidden = false;

            function hidePreloader() {
                if (hidden) return;
                hidden = true;
                var elapsed = Date.now() - startTime;
                var wait = Math.max(0, minVisibleMs - elapsed);
                setTimeout(function() {
                    document.body.classList.add('loaded');
                    var p = document.getElementById('cv-preloader');
                    if (p) {
                        setTimeout(function() {
                            if (p && p.parentNode) p.parentNode.removeChild(p);
                        }, 500);
                    }
                }, wait);
            }

            if (document.readyState === 'complete') {
                hidePreloader();
            } else {
                window.addEventListener('load', hidePreloader);
                // Fallback max wait so slow external scripts never trap the preloader
                setTimeout(hidePreloader, 2200);
            }
        })();
    </script>
    @endif    {{-- Navbar --}}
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
