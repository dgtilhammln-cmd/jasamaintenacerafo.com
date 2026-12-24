@php
    /*
    |─────────────────────────────────────────────────────────────────────────
    | COMPONENT: page-hero (Banner Breadcrumb Industrial MSE + Animated Ruler)
    |─────────────────────────────────────────────────────────────────────────
    */
    $_phTitle  = $pageTitle ?? 'Halaman';
    $_phCrumbs = $crumbs ?? [];

    $_phBgUrl = !empty($bgImage)
        ? (str_starts_with($bgImage, 'http') || str_starts_with($bgImage, '/')
            ? $bgImage
            : asset(str_starts_with($bgImage, 'images/') || str_starts_with($bgImage, 'storage/') ? $bgImage : 'storage/' . ltrim($bgImage, '/')))
        : asset('images/page-hero-bg.webp');

    $_headerModel = \App\Models\Setting::get('header_model', 'model_1');
    $_isModel2    = ($_headerModel === 'model_2');
    $_ptDesk      = $_isModel2 ? '4.25rem' : 'calc(74px + 3.75rem)';
    $_pbDesk      = '5.25rem';
    $_ptMob       = $_isModel2 ? '2.5rem'  : 'calc(62px + 2.25rem)';
    $_pbMob       = '3.5rem';
@endphp

<section class="ph-hero ph-hero-{{ $_headerModel }}"
         style="--ph-pt:{{ $_ptDesk }}; --ph-pb:{{ $_pbDesk }}; --ph-pt-mob:{{ $_ptMob }}; --ph-pb-mob:{{ $_pbMob }};"
         aria-label="Page Header">
    {{-- Crisp Bima field transformer background --}}
    <div class="ph-bg-img" style="background-image:url('{{ $_phBgUrl }}');"></div>

    {{-- Dark left-to-right gradient overlay matching MSE industrial banner --}}
    <div class="ph-bg-overlay"></div>

    {{-- Title & Breadcrumb --}}
    <div class="ph-inner">
        <h1 class="ph-title">{{ $_phTitle }}</h1>
        <nav class="ph-breadcrumb" aria-label="Breadcrumb">
            @foreach($_phCrumbs as $_crumb)
                @if(isset($_crumb['url']) && $_crumb['url'])
                    <a href="{{ $_crumb['url'] }}" class="ph-crumb-link">{{ $_crumb['label'] }}</a>
                @else
                    <span class="ph-crumb-current">{{ $_crumb['label'] }}</span>
                @endif
                @if(!$loop->last)
                    <span class="ph-crumb-sep" aria-hidden="true">/</span>
                @endif
            @endforeach
        </nav>
    </div>

    {{-- Animated Bottom Engineering Ruler Ticks (Gerigi Presisi) --}}
    <div class="ph-ruler" aria-hidden="true">
        <div class="ph-ruler-track">
            <svg class="ph-ruler-svg" width="100%" height="34" preserveAspectRatio="none">
                <defs>
                    <pattern id="phRulerTicks" width="100" height="34" patternUnits="userSpaceOnUse">
                        <rect x="0"  y="2"  width="1.5" height="32" fill="rgba(255,255,255,0.78)" />
                        <rect x="10" y="18" width="1"   height="16" fill="rgba(255,255,255,0.48)" />
                        <rect x="20" y="18" width="1"   height="16" fill="rgba(255,255,255,0.48)" />
                        <rect x="30" y="18" width="1"   height="16" fill="rgba(255,255,255,0.48)" />
                        <rect x="40" y="18" width="1"   height="16" fill="rgba(255,255,255,0.48)" />
                        <rect x="50" y="18" width="1"   height="16" fill="rgba(255,255,255,0.48)" />
                        <rect x="60" y="18" width="1"   height="16" fill="rgba(255,255,255,0.48)" />
                        <rect x="70" y="18" width="1"   height="16" fill="rgba(255,255,255,0.48)" />
                        <rect x="80" y="18" width="1"   height="16" fill="rgba(255,255,255,0.48)" />
                        <rect x="90" y="18" width="1"   height="16" fill="rgba(255,255,255,0.48)" />
                    </pattern>
                </defs>
                <rect x="0" y="0" width="100%" height="34" fill="url(#phRulerTicks)" />
            </svg>
        </div>
    </div>
</section>

<style>
    .ph-hero {
        position: relative;
        display: flex;
        align-items: center;
        min-height: 290px;
        padding: var(--ph-pt, 4.25rem) 1.5rem var(--ph-pb, 5.25rem);
        overflow: hidden;
        background: #0B0D10;
        box-sizing: border-box;
        width: 100%;
        max-width: 100%;
    }
    .ph-bg-img {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center 45%;
        background-repeat: no-repeat;
        z-index: 0;
    }
    .ph-bg-overlay {
        position: absolute;
        inset: 0;
        z-index: 1;
        background: linear-gradient(90deg, rgba(10, 11, 14, 0.86) 0%, rgba(12, 13, 16, 0.62) 48%, rgba(12, 13, 16, 0.30) 100%);
    }
    .ph-inner {
        position: relative;
        z-index: 2;
        max-width: 1200px;
        width: 100%;
        margin: 0 auto;
        text-align: left;
        min-width: 0;
    }
    .ph-title {
        font-family: 'Montserrat', sans-serif;
        font-size: clamp(1.5rem, 3.6vw, 2.75rem);
        font-weight: 700;
        color: #FFFFFF;
        text-transform: uppercase;
        line-height: 1.15;
        letter-spacing: 0.01em;
        margin: 0 0 0.65rem;
        text-shadow: 0 2px 14px rgba(0, 0, 0, 0.45);
        overflow-wrap: anywhere;
    }
    .ph-breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        flex-wrap: wrap;
        font-family: 'Montserrat', sans-serif;
        font-size: 0.88rem;
        font-weight: 400;
        line-height: 1.4;
    }
    .ph-crumb-link {
        color: rgba(255, 255, 255, 0.82);
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .ph-crumb-link:hover {
        color: #FFFFFF;
        text-decoration: underline;
    }
    .ph-crumb-sep {
        color: rgba(255, 255, 255, 0.65);
        font-size: 0.8rem;
        user-select: none;
    }
    .ph-crumb-current {
        color: #FFFFFF;
        font-weight: 700;
    }

    /* Animated Bottom Ruler Ticks */
    .ph-ruler {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 34px;
        z-index: 3;
        pointer-events: none;
        overflow: hidden;
    }
    .ph-ruler-track {
        position: absolute;
        left: 0;
        bottom: 0;
        width: calc(100% + 200px);
        height: 34px;
        will-change: transform;
        animation: phRulerGlide 6s linear infinite;
    }
    .ph-ruler-svg {
        display: block;
        width: 100%;
        height: 34px;
    }
    @keyframes phRulerGlide {
        0%   { transform: translate3d(0, 0, 0); }
        100% { transform: translate3d(-100px, 0, 0); }
    }
    @media (prefers-reduced-motion: reduce) {
        .ph-ruler-track { animation: none; }
    }

    @media (max-width: 768px) {
        .ph-hero {
            min-height: 195px;
            padding: var(--ph-pt-mob, 2.5rem) 1rem var(--ph-pb-mob, 3.5rem) !important;
        }
        .ph-title {
            font-size: clamp(1.3rem, 5.4vw, 1.85rem);
            margin-bottom: 0.45rem;
        }
        .ph-breadcrumb {
            font-size: 0.78rem;
            gap: 0.35rem;
        }
        .ph-ruler, .ph-ruler-track, .ph-ruler-svg {
            height: 24px;
        }
    }
</style>
