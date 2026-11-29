@php
    /*
    |─────────────────────────────────────────────────────────────────────────
    | COMPONENT: page-hero (Banner Breadcrumb / Header Halaman)
    |
    | Cara pakai:
    |   @include('components.page-hero', [
    |       'pageTitle'          => 'Equipment',
    |       'crumbs'             => [
    |           ['label' => 'Beranda', 'url' => route('home')],
    |           ['label' => 'Equipment'], // tanpa url = item aktif
    |       ],
    |       'heroSettingPrefix'  => 'equipment', // opsional (fallback ke global)
    |   ])
    |─────────────────────────────────────────────────────────────────────────
    */

    $_phSettings = \App\Models\Setting::getAllAsArray();
    $_pfx        = $heroSettingPrefix ?? 'global';

    // Prioritas: prop eksplisit > setting per-page > setting global > fallback (filter empty string!)
    $_candidateImages = array_filter([
        $bgImage ?? null,
        $_phSettings["page_hero_{$_pfx}_bg_image"] ?? null,
        $_phSettings['page_hero_global_bg_image'] ?? null,
        $_phSettings['breadcrumb_bg'] ?? null,
        $_phSettings['hero_bg_image'] ?? null,
    ], fn($v) => !empty(trim((string)$v)));

    $_phBgImage = !empty($_candidateImages) ? reset($_candidateImages) : null;
    $_phBgUrl = null;
    if ($_phBgImage) {
        if (str_starts_with($_phBgImage, 'http://') || str_starts_with($_phBgImage, 'https://')) {
            $_phBgUrl = $_phBgImage;
        } elseif (str_starts_with($_phBgImage, 'storage/')) {
            $_phBgUrl = asset($_phBgImage);
        } else {
            $_phBgUrl = asset('storage/' . ltrim($_phBgImage, '/'));
        }
    }

    $_candidateBgColors = array_filter([
        $bgColor ?? null,
        $_phSettings["page_hero_{$_pfx}_bg_color"] ?? null,
        $_phSettings['page_hero_global_bg_color'] ?? null,
        '#0F172A'
    ], fn($v) => !empty(trim((string)$v)));
    $_phBgColor = reset($_candidateBgColors);

    $_phOverlayOp = $bgOpacity  ?? ($_phSettings["page_hero_{$_pfx}_overlay_opacity"] ?? ($_phSettings['page_hero_global_overlay_opacity'] ?? 65));
    $_phImgOp     = $imgOpacity ?? ($_phSettings["page_hero_{$_pfx}_img_opacity"]     ?? ($_phSettings['page_hero_global_img_opacity']     ?? 100));

    $_phTitle  = $pageTitle ?? 'Halaman';
    $_phCrumbs = $crumbs ?? [];

    // Parse overlay color (RGBA conversion untuk hex)
    $_hex = ltrim($_phBgColor, '#');
    if (!str_starts_with($_phBgColor, 'rgba') && !str_starts_with($_phBgColor, 'rgb') && !str_starts_with($_phBgColor, 'linear') && strlen($_hex) >= 6) {
        if (strlen($_hex) === 3) { $_hex = $_hex[0].$_hex[0].$_hex[1].$_hex[1].$_hex[2].$_hex[2]; }
        $_r = hexdec(substr($_hex,0,2)); $_g = hexdec(substr($_hex,2,2)); $_b = hexdec(substr($_hex,4,2));
        $_overlayColor = "rgba({$_r},{$_g},{$_b}," . round($_phOverlayOp / 100, 2) . ')';
    } else {
        $_overlayColor = $_phBgColor;
    }

    $_headerModel = \App\Models\Setting::get('header_model', 'model_1');

    // Model 2: Header berada di aliran dokumen normal (bukan fixed saat load), jadi padding atas cukup 2.25rem (tidak ada gap kosong jauh!)
    // Model 1: Pill floating fixed navbar di atas hero, butuh offset agar judul tidak tertutup (~72px + 2rem)
    $_isModel2 = ($_headerModel === 'model_2');
    $_ptDesk   = $_isModel2 ? '2.25rem' : 'calc(74px + 2rem)';
    $_pbDesk   = '2.25rem';
    $_ptMob    = $_isModel2 ? '1.5rem'  : 'calc(62px + 1.25rem)';
    $_pbMob    = '1.5rem';
@endphp

<section class="ph-hero ph-hero-{{ $_headerModel }}" style="--ph-pt:{{ $_ptDesk }}; --ph-pb:{{ $_pbDesk }}; --ph-pt-mob:{{ $_ptMob }}; --ph-pb-mob:{{ $_pbMob }};" aria-label="Page Header">
    {{-- Background image layer (bisa diatur opacity-nya agar dominan atau samar) --}}
    @if($_phBgUrl)
        <div class="ph-bg-img" style="background-image:url('{{ $_phBgUrl }}'); opacity:{{ $_phImgOp / 100 }};"></div>
    @endif

    {{-- Background overlay / tint color --}}
    <div class="ph-bg-overlay" style="background:{{ $_overlayColor }};"></div>

    {{-- Content --}}
    <div class="ph-inner">
        <h1 class="ph-title">{{ $_phTitle }}</h1>
        <nav class="ph-breadcrumb" aria-label="Breadcrumb">
            @foreach($_phCrumbs as $i => $_crumb)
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
</section>

<style>
    .ph-hero {
        position: relative;
        display: flex;
        align-items: center;
        min-height: 120px;
        padding-top: var(--ph-pt, 2.25rem);
        padding-bottom: var(--ph-pb, 2.25rem);
        padding-left: 1.5rem;
        padding-right: 1.5rem;
        overflow: hidden;
        background: #0F172A;
        box-sizing: border-box;
    }
    .ph-bg-img {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        z-index: 0;
        transition: opacity 0.3s ease;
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
        font-size: clamp(1.4rem, 3.2vw, 2.2rem);
        font-weight: 700;
        color: #FFFFFF;
        line-height: 1.25;
        letter-spacing: -0.02em;
        margin: 0 0 0.5rem;
        text-shadow: 0 2px 8px rgba(0,0,0,0.25);
    }
    .ph-breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        flex-wrap: wrap;
        font-family: 'Montserrat', sans-serif;
        font-size: 0.82rem;
        font-weight: 500;
        letter-spacing: 0.01em;
    }
    .ph-crumb-link {
        color: rgba(255, 255, 255, 0.72);
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .ph-crumb-link:hover {
        color: #FFFFFF;
        text-decoration: underline;
    }
    .ph-crumb-sep {
        color: rgba(255, 255, 255, 0.4);
        font-size: 0.72rem;
        user-select: none;
    }
    .ph-crumb-current {
        color: #FFFFFF;
        font-weight: 700;
    }
    @media (max-width: 768px) {
        .ph-hero {
            min-height: 95px;
            padding-top: var(--ph-pt-mob, 1.5rem) !important;
            padding-bottom: var(--ph-pb-mob, 1.5rem) !important;
            padding-left: 1rem;
            padding-right: 1rem;
        }
        .ph-title {
            font-size: clamp(1.15rem, 4.8vw, 1.5rem);
            margin-bottom: 0.35rem;
        }
        .ph-breadcrumb {
            font-size: 0.74rem;
            gap: 0.35rem;
        }
    }
</style>
