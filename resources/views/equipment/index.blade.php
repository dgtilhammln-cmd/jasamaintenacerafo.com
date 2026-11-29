@extends('layouts.app')
@section('content')

<style>
    /* ═══════════════════════════════════════
       DESIGN TOKENS — same as /product
    ═══════════════════════════════════════ */
    :root {
        --c-bg:      #ffffff;
        --c-surface: #F8FAFC;
        --c-card:    #ffffff;
        --c-border:  #E2E8F0;
        --c-text:    #0F172A;
        --c-muted:   #64748B;
        --c-accent:  #0F172A;
        --c-accent-hover: #1E293B;
        --c-white:   #ffffff;
        --radius-sm: 8px;
        --radius-md: 14px;
        --radius-lg: 20px;
        --font:      'Montserrat', sans-serif;
        --ease:      cubic-bezier(0.22, 1, 0.36, 1);
    }
    body { background-color: var(--c-bg); }

    /* PAGE HERO */
    .sv-hero-premium {
        position: relative;
        padding: 9rem 1.5rem 5rem;
        background: var(--c-surface);
        overflow: hidden;
        border-bottom: 1px solid var(--c-border);
    }
    .sv-hero-premium::before {
        content: '';
        position: absolute;
        top: -150px; right: -100px;
        width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(220,38,38,0.05) 0%, transparent 70%);
        pointer-events: none; border-radius: 50%;
    }
    .sv-hero-premium::after {
        content: '';
        position: absolute;
        bottom: -150px; left: -100px;
        width: 600px; height: 600px;
        background: radial-gradient(circle, rgba(220,38,38,0.03) 0%, transparent 70%);
        pointer-events: none; border-radius: 50%;
    }
    .sv-hero-inner {
        max-width: 1200px; margin: 0 auto;
        position: relative; z-index: 2; text-align: center;
    }
    .sv-breadcrumb {
        display: flex; align-items: center; justify-content: center;
        gap: 0.5rem; font-size: 0.75rem; font-weight: 500;
        color: var(--c-muted); margin-bottom: 2.5rem; font-family: var(--font);
    }
    .sv-breadcrumb a { color: var(--c-muted); text-decoration: none; transition: color 0.2s; }
    .sv-breadcrumb a:hover { color: var(--c-accent); }
    .sv-breadcrumb-sep { font-size: 0.6rem; color: var(--c-muted); opacity: 0.5; }
    .sv-breadcrumb-current { color: var(--c-text); font-weight: 600; }
    .sv-label {
        display: inline-flex; align-items: center; justify-content: center;
        gap: 0.5rem; font-size: 0.75rem; font-weight: 700;
        letter-spacing: 0.15em; text-transform: uppercase;
        color: var(--c-muted); margin-bottom: 1.25rem; font-family: var(--font);
    }
    .sv-label::before {
        content: ''; display: block;
        width: 5px; height: 5px;
        background: #DC2626; border-radius: 50%;
    }
    .sv-title {
        font-size: clamp(2rem, 4vw, 3.5rem);
        font-weight: 500; color: var(--c-text);
        line-height: 1.15; letter-spacing: -0.03em;
        font-family: var(--font); margin-bottom: 1.5rem;
        max-width: 800px; margin-left: auto; margin-right: auto;
    }
    .sv-intro {
        margin: 0 auto; max-width: 650px;
        font-size: 1rem; font-weight: 400;
        color: var(--c-muted); line-height: 1.7; font-family: var(--font);
    }

    /* ══════════════════════════════════════════════════
       UNIFIED 1-ROW GEOMETRIC INDUSTRIAL SEARCH & FILTER BAR
       ══════════════════════════════════════════════════ */
    .sv-unified-bar-wrap {
        max-width: 960px;
        margin: 0 auto 2.25rem;
        position: relative;
        z-index: 50;
    }

    .sv-unified-bar {
        display: flex;
        align-items: stretch;
        height: 52px;
        background: #ffffff;
        border: 1.5px solid #CBD5E1;
        border-radius: 0 !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        transition: border-color 0.25s, box-shadow 0.25s;
        box-sizing: border-box;
        position: relative;
    }

    .sv-unified-bar:focus-within {
        border-color: #DC2626 !important;
        box-shadow: 0 6px 24px rgba(220, 38, 38, 0.12);
    }

    /* Category Dropdown */
    .sv-cat-unified-dropdown {
        position: relative;
        flex-shrink: 0;
        display: flex;
        align-items: stretch;
    }

    .sv-cat-unified-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: #F8FAFC;
        border: none;
        border-right: 1.5px solid #E2E8F0;
        border-radius: 0 !important;
        padding: 0 1.25rem;
        font-size: 0.85rem;
        font-weight: 700;
        font-family: var(--font);
        color: #0F172A;
        cursor: pointer;
        outline: none;
        transition: all 0.2s ease;
        user-select: none;
        white-space: nowrap;
        height: 100%;
        box-sizing: border-box;
    }

    .sv-cat-unified-btn:hover,
    .sv-cat-unified-dropdown.is-open .sv-cat-unified-btn {
        background: #F1F5F9;
        color: #DC2626;
    }

    .sv-filter-icon { color: #DC2626; flex-shrink: 0; }

    .sv-cat-btn-text {
        max-width: 160px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .sv-cat-badge-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #0F172A;
        color: #ffffff;
        font-size: 0.7rem;
        font-weight: 800;
        padding: 2px 7px;
        border-radius: 0 !important;
        flex-shrink: 0;
    }

    .sv-cat-chevron {
        width: 12px; height: 12px;
        color: #64748B;
        transition: transform 0.25s ease;
        flex-shrink: 0;
    }

    .sv-cat-unified-dropdown.is-open .sv-cat-chevron,
    .sv-cat-unified-dropdown:hover .sv-cat-chevron {
        transform: rotate(180deg);
        color: #DC2626;
    }

    .sv-cat-dropdown-menu-bridge {
        position: absolute; top: 100%; left: 0; right: 0; height: 8px; display: block;
    }

    .sv-cat-dropdown-menu {
        position: absolute; left: 0; top: calc(100% + 4px);
        min-width: 290px; max-width: 360px;
        background: #ffffff;
        border: 1.5px solid #CBD5E1;
        border-top: 3px solid #DC2626;
        border-radius: 0 !important;
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.15);
        padding: 0.5rem 0; z-index: 1050;
        opacity: 0; visibility: hidden;
        transform: translateY(6px);
        transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s;
        pointer-events: none;
    }

    .sv-cat-unified-dropdown.is-open .sv-cat-dropdown-menu {
        opacity: 1; visibility: visible; transform: translateY(0); pointer-events: auto;
    }

    .sv-cat-menu-header {
        font-size: 0.65rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.06em;
        color: #94A3B8; padding: 0.35rem 0.6rem 0.45rem;
        border-bottom: 1px solid #F1F5F9; margin-bottom: 0.35rem;
    }

    .sv-cat-list {
        list-style: none; margin: 0; padding: 0;
        max-height: 280px; overflow-y: auto;
        overscroll-behavior: contain;
        scrollbar-width: thin; scrollbar-color: #E2E8F0 transparent;
    }
    .sv-cat-list::-webkit-scrollbar { width: 4px; }
    .sv-cat-list::-webkit-scrollbar-track { background: transparent; }
    .sv-cat-list::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 4px; }

    .sv-cat-item-link {
        display: flex; align-items: center; justify-content: space-between;
        gap: 0.75rem; padding: 0.55rem 0.75rem; border-radius: 0;
        font-size: 0.8125rem; font-weight: 500; color: #334155;
        text-decoration: none !important; transition: all 0.15s ease;
        border-left: 3px solid transparent;
    }
    .sv-cat-item-link:hover { background: #FEF2F2; color: #DC2626; border-left-color: #DC2626; }
    .sv-cat-item-link.is-active { background: #0F172A; color: #ffffff; font-weight: 600; border-left-color: #DC2626; }

    .sv-cat-item-name {
        display: inline-flex; align-items: center; gap: 0.4rem;
        overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }

    .sv-cat-item-count {
        flex-shrink: 0; font-size: 0.6875rem; font-weight: 600;
        padding: 0.15rem 0.45rem; border-radius: 0;
        background: #F1F5F9; color: #64748B; transition: all 0.15s;
    }
    .sv-cat-item-link.is-active .sv-cat-item-count { background: rgba(255,255,255,0.2); color: #ffffff; }

    /* Search Form */
    .sv-unified-search-form {
        flex: 1; min-width: 0; display: flex; align-items: center; height: 100%; margin: 0; padding: 0;
    }

    .sv-search-icon {
        color: #94A3B8; flex-shrink: 0;
        margin-left: 1rem; margin-right: 0.5rem; transition: color 0.2s;
    }
    .sv-unified-bar:focus-within .sv-search-icon { color: #DC2626; }

    .sv-unified-search-input {
        flex: 1; min-width: 0; border: none; outline: none;
        font-family: var(--font); font-size: 0.925rem;
        color: #0F172A; background: transparent;
        padding: 0 0.5rem; height: 100%; box-sizing: border-box;
    }
    .sv-unified-search-input::placeholder { color: #94A3B8; font-weight: 400; }

    .sv-search-clear {
        display: none; align-items: center; justify-content: center;
        width: 26px; height: 26px; border-radius: 0 !important;
        background: #F1F5F9; color: #64748B;
        border: 1px solid #E2E8F0; cursor: pointer;
        transition: all 0.2s; margin-right: 0.5rem; flex-shrink: 0;
    }
    .sv-search-clear:hover { background: #DC2626; color: #ffffff; border-color: #DC2626; }

    .sv-unified-search-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
        background: linear-gradient(135deg, #DC2626 0%, #991B1B 100%);
        color: #ffffff; font-family: var(--font);
        font-size: 0.85rem; font-weight: 800;
        letter-spacing: 0.06em; text-transform: uppercase;
        padding: 0 1.5rem; border: none; border-radius: 0 !important;
        cursor: pointer; transition: all 0.2s ease;
        flex-shrink: 0; height: 100%; box-sizing: border-box;
    }
    .sv-unified-search-btn:hover { background: linear-gradient(135deg, #EF4444 0%, #B91C1C 100%); }

    /* Mobile Bar */
    @media (max-width: 640px) {
        .sv-unified-bar-wrap { margin-bottom: 1.5rem; }
        .sv-unified-bar { height: 46px; }
        .sv-cat-unified-btn { padding: 0 0.65rem; font-size: 0.775rem; gap: 0.35rem; }
        .sv-cat-btn-text { max-width: 80px; font-size: 0.75rem; }
        .sv-cat-badge-count { display: none !important; }
        .sv-search-icon { margin-left: 0.5rem; margin-right: 0.25rem; width: 15px; height: 15px; }
        .sv-unified-search-input { font-size: 0.825rem; padding: 0 0.25rem; }
        .sv-unified-search-btn { padding: 0 0.9rem; font-size: 0.75rem; gap: 0.3rem; }
        .sv-cat-dropdown-menu { min-width: 100%; width: 100%; left: 0; right: 0; }
    }

    /* GRID */
    .sv-section {
        padding: 3rem 1.5rem 7rem;
        max-width: 1200px; margin: 0 auto; background: var(--c-bg);
    }
    .sv-grid-header {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 2rem; flex-wrap: wrap; gap: 0.75rem;
    }
    .sv-grid-count {
        font-size: 0.875rem; font-weight: 500; color: var(--c-muted); font-family: var(--font);
    }
    .sv-grid {
        display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem;
    }

    /* CARD — same as product */
    .sv-card {
        display: flex; flex-direction: column;
        background: var(--c-card);
        border: 1.5px solid #E2E8F0 !important;
        border-radius: 0 !important; overflow: hidden;
        text-decoration: none !important;
        transition: transform 0.35s var(--ease), box-shadow 0.35s var(--ease), border-color 0.25s ease;
        position: relative; outline: none !important;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
    }
    .sv-card * { text-decoration: none !important; }
    .sv-card:hover, .sv-card:focus {
        border-color: #DC2626 !important;
        outline: none !important;
        transform: translateY(-6px) !important;
        box-shadow: 0 12px 24px rgba(220, 38, 38, 0.15) !important;
    }
    .sv-card-img {
        width: 100%; aspect-ratio: 4 / 3 !important;
        overflow: hidden; position: relative;
        background: var(--c-surface);
        border-radius: 0 !important;
        border-bottom: 1.5px solid #E2E8F0;
    }
    .sv-card-img img {
        width: 100%; height: 100%;
        object-fit: cover;
        border-radius: 0 !important;
        transition: opacity 0.4s ease-in-out;
    }
    .sv-card-main-img { position: relative; z-index: 1; opacity: 1; }
    .sv-card-hover-img { position: absolute; inset: 0; z-index: 2; opacity: 0; pointer-events: none; }
    .sv-card:has(.sv-card-hover-img):hover .sv-card-main-img { opacity: 0; }
    .sv-card:hover .sv-card-hover-img { opacity: 1; }
    .sv-card:hover .sv-card-img img { transform: none !important; }

    /* Badges */
    .sv-card-badge-top {
        position: absolute; top: 12px; left: 12px; right: 12px;
        display: flex; justify-content: space-between; align-items: center;
        gap: 6px; z-index: 3; pointer-events: none;
    }
    .sv-card-brand-badge {
        background: #0F172A; color: #ffffff;
        font-size: 0.72rem; font-weight: 700;
        padding: 4px 8px; border-radius: 0 !important;
        display: inline-flex; align-items: center; gap: 4px;
        border: 1px solid #334155;
    }
    .sv-card-cat-badge {
        background: #DC2626; color: #ffffff;
        font-size: 0.7rem; font-weight: 800;
        padding: 4px 8px; border-radius: 0 !important;
        margin-left: auto;
    }

    .sv-card-body {
        padding: 1.25rem; display: flex; flex-direction: column; flex-grow: 1;
    }
    .sv-card-cat {
        display: inline-flex; align-items: center; gap: 0.35rem;
        background: #0F172A; color: #ffffff;
        font-size: 0.65rem; font-weight: 800;
        letter-spacing: 0.1em; text-transform: uppercase;
        padding: 0.35rem 0.75rem; border-radius: 0 !important;
        border-left: 3px solid #DC2626;
        margin-bottom: 0.875rem; align-self: flex-start;
        font-family: var(--font);
    }
    .sv-card-name {
        font-size: 1.05rem; font-weight: 800;
        color: var(--c-text); margin-bottom: 0.4rem;
        line-height: 1.4; font-family: var(--font); transition: color 0.3s;
    }
    .sv-card:hover .sv-card-name { color: #DC2626; }
    .sv-card-model {
        font-size: 0.8rem; font-weight: 600;
        color: #DC2626; margin-bottom: 0.5rem;
        font-family: var(--font); font-style: italic;
    }
    .sv-card-desc {
        font-size: 0.85rem; font-weight: 400;
        color: var(--c-muted); line-height: 1.6;
        margin-bottom: 1.25rem; font-family: var(--font); flex-grow: 1;
    }
    .sv-card-link {
        font-size: 0.825rem; font-weight: 800;
        letter-spacing: 0.08em; text-transform: uppercase;
        color: #ffffff !important;
        background: linear-gradient(135deg, #DC2626 0%, #991B1B 100%) !important;
        display: flex; align-items: center; justify-content: center; gap: 0.5rem;
        font-family: var(--font); transition: all 0.25s ease;
        padding: 0.75rem 1rem; margin-top: auto;
        border-radius: 0 !important; border: 1px solid #991B1B;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        width: 100%; box-sizing: border-box; text-decoration: none !important;
    }
    .sv-card:hover .sv-card-link {
        background: linear-gradient(135deg, #EF4444 0%, #B91C1C 100%) !important;
        box-shadow: 0 6px 18px rgba(220, 38, 38, 0.45);
        color: #ffffff !important; transform: translateY(-2px);
    }

    /* Calibration badge */
    .sv-calibration-badge {
        display: inline-flex; align-items: center; gap: 4px;
        font-size: 0.65rem; font-weight: 700; padding: 3px 8px;
        border-radius: 0 !important; margin-bottom: 0.75rem; align-self: flex-start;
        background: rgba(16,185,129,0.1); color: #059669;
        border: 1px solid rgba(16,185,129,0.3);
    }

    /* EMPTY STATE */
    .sv-empty {
        grid-column: 1/-1; text-align: center; padding: 5rem 1rem;
        color: var(--c-muted); font-family: var(--font);
    }
    .sv-empty svg { width: 48px; height: 48px; margin: 0 auto 1rem; opacity: 0.3; }
    .sv-empty h3 { font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--c-text); }

    /* SHIMMER SKELETON */
    .sv-skeleton-container { width: 100%; margin-top: 1.5rem; }
    .sv-skeleton-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; width: 100%; }
    .sv-skeleton-card {
        background: #ffffff; border-radius: 0; overflow: hidden;
        border: 1px solid rgba(226,232,240,0.7);
        display: flex; flex-direction: column; position: relative;
    }
    .sv-shimmer {
        background: linear-gradient(90deg, #F1F5F9 0%, #E2E8F0 50%, #F1F5F9 100%);
        background-size: 200% 100%; animation: svShimmer 1.4s ease-in-out infinite;
    }
    @keyframes svShimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
    .sv-skel-img { width: 100%; aspect-ratio: 4/3; min-height: 180px; }
    .sv-skel-body { padding: 1.25rem; display: flex; flex-direction: column; flex: 1; }
    .sv-skel-cat { width: 75px; height: 14px; border-radius: 0; margin-bottom: 0.75rem; }
    .sv-skel-title-1 { width: 92%; height: 16px; border-radius: 0; margin-bottom: 0.45rem; }
    .sv-skel-title-2 { width: 65%; height: 16px; border-radius: 0; margin-bottom: 0.85rem; }
    .sv-skel-desc-1 { width: 100%; height: 11px; border-radius: 0; margin-bottom: 0.35rem; }
    .sv-skel-desc-2 { width: 78%; height: 11px; border-radius: 0; margin-bottom: 1rem; }
    .sv-skel-link { width: 75px; height: 12px; border-radius: 0; margin-top: auto; }

    .sv-infinite-end {
        padding: 3rem 0 1rem; text-align: center; color: #94A3B8;
        font-size: 0.8125rem; font-weight: 500; font-family: var(--font);
        display: flex; align-items: center; justify-content: center; gap: 0.75rem;
    }
    .sv-infinite-end::before, .sv-infinite-end::after {
        content: ''; height: 1px; width: 60px; background: #E2E8F0;
    }

    .sv-card.sv-fade-in { animation: svCardFadeIn 0.35s ease-out forwards; }
    @keyframes svCardFadeIn { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }

    /* RESPONSIVE */
    @media (max-width: 1024px) {
        .sv-grid { grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
        .sv-skeleton-grid { grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
    }
    @media (max-width: 640px) {
        .sv-grid { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
        .sv-section { padding: 1.5rem 0.75rem 4rem; }
        .sv-hero-premium { padding: 7rem 1rem 3.5rem; }
        .sv-card-body { padding: 0.875rem; }
        .sv-card-name { font-size: 0.875rem; margin-bottom: 0.25rem; line-height: 1.3; }
        .sv-card-model { font-size: 0.72rem; }
        .sv-card-desc { font-size: 0.75rem; margin-bottom: 0.6rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.4; }
        .sv-card-cat { font-size: 0.55rem; padding: 0.2rem 0.45rem; margin-bottom: 0.35rem; }
        .sv-card-link { font-size: 0.75rem; padding: 0.6rem 0.5rem; }
        .sv-card-badge-top { top: 6px; left: 6px; right: 6px; }
        .sv-skeleton-grid { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; margin-top: 0.5rem; }
        .sv-skel-img { min-height: 120px; }
        .sv-skel-body { padding: 0.875rem; }
    }
</style>

{{-- ═══ HERO ═══ --}}
<section class="sv-hero-premium">
    <div class="sv-hero-inner" data-aos="fade-up">
        <nav class="sv-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span class="sv-breadcrumb-sep">/</span>
            <span class="sv-breadcrumb-current">Peralatan</span>
        </nav>

        <div class="sv-label">Peralatan Modern & Terkalibrasi</div>
        <h1 class="sv-title">Perangkat Pengujian<br>Milik Sendiri</h1>

        <p class="sv-intro">
            Kami memiliki perangkat pengujian transformator sendiri yang terkalibrasi secara berkala. Kepemilikan ini memastikan kecepatan, efisiensi biaya, dan hasil yang sangat akurat tanpa perlu menyewa alat.
        </p>
    </div>
</section>

{{-- ═══ EQUIPMENT GRID WITH UNIFIED SEARCH & FILTER BAR ═══ --}}
<section class="sv-section">
    <div class="sv-unified-bar-wrap">
        <div class="sv-unified-bar">
            {{-- Category Filter Dropdown --}}
            <div class="sv-cat-unified-dropdown" id="svCategoryDropdown">
                <button type="button" class="sv-cat-unified-btn" id="svCatToggleBtn" aria-haspopup="true" aria-expanded="false" title="Pilih Kategori">
                    <svg class="sv-filter-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="14" y2="12"/><line x1="4" y1="18" x2="18" y2="18"/>
                    </svg>
                    <span class="sv-cat-btn-text" id="svCatBtnText">
                        {{ request('category') && request('category') !== 'all' ? request('category') : 'Semua Kategori' }}
                    </span>
                    <span class="sv-cat-badge-count">{{ $equipments->count() }}</span>
                    <svg class="sv-cat-chevron" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </button>

                <div class="sv-cat-dropdown-menu-bridge"></div>

                <div class="sv-cat-dropdown-menu" id="svCatMenu" role="menu">
                    <div class="sv-cat-menu-header">Filter Kategori Alat</div>
                    <ul class="sv-cat-list">
                        <li>
                            <a href="{{ route('equipment') }}" class="sv-cat-item-link {{ (!request('category') || request('category') === 'all') && !request('brand') ? 'is-active' : '' }}" role="menuitem">
                                <span class="sv-cat-item-name">
                                    @if(!request('category') || request('category') === 'all')
                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                    @endif
                                    Semua Kategori
                                </span>
                                <span class="sv-cat-item-count">{{ $equipments->count() }}</span>
                            </a>
                        </li>
                        @foreach($categories as $cat)
                            @php
                                $isActiveCat = request('category') === $cat;
                                $catUrl = route('equipment') . '?' . http_build_query(array_merge(request()->except(['category','page']), ['category' => $cat]));
                            @endphp
                            <li>
                                <a href="{{ $catUrl }}" class="sv-cat-item-link {{ $isActiveCat ? 'is-active' : '' }}" role="menuitem">
                                    <span class="sv-cat-item-name">
                                        @if($isActiveCat)
                                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                        @endif
                                        {{ $cat }}
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Search Form --}}
            <form id="equipmentSearchForm" class="sv-unified-search-form" method="GET" action="{{ route('equipment') }}">
                @if(request('category') && request('category') !== 'all')
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <svg class="sv-search-icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" id="equipmentSearchInput" name="q" class="sv-unified-search-input" placeholder="Cari alat pengujian, brand, model..." value="{{ request('q') }}" autocomplete="off">
                <button type="button" id="equipmentSearchClear" class="sv-search-clear" title="Hapus pencarian">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
                <button type="submit" class="sv-unified-search-btn">
                    <span>Cari</span>
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </form>
        </div>
    </div>

    <div class="sv-grid-header">
        <p class="sv-grid-count">
            Menampilkan <strong>{{ $equipments->count() }}</strong> peralatan
            @if(request('q'))<span> untuk "<em>{{ request('q') }}</em>"</span>@endif
            @if(request('category') && request('category') !== 'all')<span> — Kategori: <strong>{{ request('category') }}</strong></span>@endif
        </p>
    </div>

    <div class="sv-grid" id="equipmentGrid">
        @forelse($equipments as $item)
            @php
                $imgSrc = null;
                if (!empty($item->image)) {
                    if (str_starts_with($item->image, 'http')) {
                        $imgSrc = $item->image;
                    } elseif (str_starts_with($item->image, 'storage/') || str_starts_with($item->image, '/storage/')) {
                        $imgSrc = asset($item->image);
                    } elseif (str_starts_with($item->image, 'images/')) {
                        $imgSrc = asset($item->image);
                    } else {
                        $imgSrc = asset('storage/' . $item->image);
                    }
                }
                $fallbackImg = asset('images/equipment/default-equipment.webp');
                $displayImg = $imgSrc ?? $fallbackImg;
            @endphp

            <div class="sv-card">
                <div class="sv-card-img">
                    <img class="sv-card-main-img"
                         src="{{ $displayImg }}"
                         alt="{{ $item->name ?? 'Peralatan' }} - {{ $item->brand ?? '' }}"
                         loading="lazy"
                         onerror="this.src='{{ $fallbackImg }}'">

                    <div class="sv-card-badge-top">
                        @if(!empty($item->brand))
                            <span class="sv-card-brand-badge">
                                <svg width="9" height="9" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/></svg>
                                {{ $item->brand }}
                            </span>
                        @endif
                        @if(!empty($item->category))
                            <span class="sv-card-cat-badge">{{ $item->category }}</span>
                        @endif
                    </div>
                </div>

                <div class="sv-card-body">
                    @if(!empty($item->category))
                        <span class="sv-card-cat">
                            <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>
                            {{ $item->category }}
                        </span>
                    @endif

                    <h3 class="sv-card-name">{{ $item->name }}</h3>

                    @if(!empty($item->model_type))
                        <div class="sv-card-model">Tipe: {{ $item->model_type }}</div>
                    @endif

                    @if(!empty($item->calibration_status))
                        <span class="sv-calibration-badge">
                            <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            {{ $item->calibration_status }}
                        </span>
                    @endif

                    @if(!empty($item->description))
                        <p class="sv-card-desc">{{ Str::limit($item->description, 100) }}</p>
                    @elseif(!empty($item->specs))
                        <p class="sv-card-desc">{{ Str::limit($item->specs, 100) }}</p>
                    @else
                        <p class="sv-card-desc">Perangkat pengujian milik sendiri, terkalibrasi berkala untuk hasil akurat.</p>
                    @endif

                    <a href="{{ route('home') }}#contact" class="sv-card-link">
                        Konsultasi Gratis
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>
        @empty
            <div class="sv-empty">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 4a7 7 0 100 14A7 7 0 0011 4zm10 10l-3-3"/>
                </svg>
                <h3>Tidak Ada Peralatan Ditemukan</h3>
                <p>Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                <a href="{{ route('equipment') }}" style="display:inline-flex;align-items:center;gap:.5rem;margin-top:1.5rem;padding:.75rem 1.5rem;background:#DC2626;color:#fff;text-decoration:none;font-weight:700;font-family:var(--font);font-size:.875rem;">Reset Pencarian</a>
            </div>
        @endforelse
    </div>

    {{-- Skeleton --}}
    <div id="equipmentSkeleton" class="sv-skeleton-container" style="display:none;">
        <div class="sv-skeleton-grid">
            @for($k=0;$k<6;$k++)
                <div class="sv-skeleton-card">
                    <div class="sv-skel-img sv-shimmer"></div>
                    <div class="sv-skel-body">
                        <div class="sv-skel-cat sv-shimmer"></div>
                        <div class="sv-skel-title-1 sv-shimmer"></div>
                        <div class="sv-skel-title-2 sv-shimmer"></div>
                        <div class="sv-skel-desc-1 sv-shimmer"></div>
                        <div class="sv-skel-desc-2 sv-shimmer"></div>
                    </div>
                </div>
            @endfor
        </div>
    </div>

    <div class="sv-infinite-end" style="display:{{ $equipments->count() > 0 ? 'flex' : 'none' }};">
        <span>{{ $equipments->count() }} peralatan ditampilkan</span>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Category Dropdown Toggle
    const catWrap = document.getElementById('svCategoryDropdown');
    const catBtn  = document.getElementById('svCatToggleBtn');
    if (catWrap && catBtn) {
        catBtn.addEventListener('click', function (e) {
            e.preventDefault(); e.stopPropagation();
            const isOpen = catWrap.classList.toggle('is-open');
            catBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
        document.addEventListener('click', function (e) {
            if (!catWrap.contains(e.target)) {
                catWrap.classList.remove('is-open');
                catBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // Clear button
    const searchInput = document.getElementById('equipmentSearchInput');
    const searchClear = document.getElementById('equipmentSearchClear');
    function updateClear() {
        if (searchClear && searchInput) {
            searchClear.style.display = searchInput.value.trim().length > 0 ? 'inline-flex' : 'none';
        }
    }
    if (searchInput) { searchInput.addEventListener('input', updateClear); updateClear(); }
    if (searchClear) {
        searchClear.addEventListener('click', function () {
            if (searchInput) { searchInput.value = ''; searchInput.focus(); updateClear(); }
        });
    }
});
</script>
@endpush

@endsection
