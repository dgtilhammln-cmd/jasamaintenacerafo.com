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
    <style>
        #cv-preloader {
            position: fixed; inset: 0; background: #ffffff; z-index: 99999;
            display: flex; align-items: center; justify-content: center;
            transition: opacity 0.6s ease, visibility 0.6s ease;
        }
        
        .cv-preloader-logo {
            max-width: 160px;
            max-height: 80px;
            filter: grayscale(100%) opacity(0.6);
            animation: wind-sway 2s ease-in-out infinite;
            position: relative;
        }

        /* Wind lines effect container */
        .cv-wind-container {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 250px;
            height: 150px;
            overflow: hidden;
        }

        /* The wind lines */
        .cv-wind-line {
            position: absolute;
            height: 2px;
            background: linear-gradient(90deg, transparent, {{ $preloaderAccent }}, transparent) !important;
            border-radius: 50%;
            opacity: 0;
            animation: wind-blow 1.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        }

        .cv-wind-line-1 { top: 20%; width: 120px; animation-delay: 0s; }
        .cv-wind-line-2 { top: 50%; width: 180px; animation-delay: 0.3s; }
        .cv-wind-line-3 { top: 80%; width: 140px; animation-delay: 0.6s; }

        @keyframes wind-sway {
            0%, 100% { transform: skewX(0deg) translateX(0); }
            50% { transform: skewX(-6deg) translateX(8px); }
        }

        @keyframes wind-blow {
            0% { transform: translateX(-150px); opacity: 0; }
            50% { opacity: 0.8; }
            100% { transform: translateX(150px); opacity: 0; }
        }

        body.loaded #cv-preloader { opacity: 0; visibility: hidden; }
        @if(($preloaderEnable ?? '1') == '0')
        #cv-preloader { display: none !important; }
        @endif
    </style>
    <div id="cv-preloader">
        <div class="cv-wind-container">
            <div class="cv-wind-line cv-wind-line-1"></div>
            <div class="cv-wind-line cv-wind-line-2"></div>
            <div class="cv-wind-line cv-wind-line-3"></div>
            
            @if($preloaderLogo)
                <img src="{{ asset('storage/'.$preloaderLogo) }}" alt="Loading..." class="cv-preloader-logo">
            @else
                <div class="cv-preloader-logo" style="font-family:'Montserrat', sans-serif; font-size:1.5rem; font-weight:800; color:#333;">{{ strtoupper($companyName) }}</div>
            @endif
        </div>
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
