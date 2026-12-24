@extends('layouts.app')
@section('content')

<style>
    :root {
        --c-bg: #ffffff;
        --c-surface: #F8FAFC;
        --c-border: #E2E8F0;
        --c-text: #0F172A;
        --c-muted: #64748B;
        --c-red: #DC2626;
        --font: 'Montserrat', sans-serif;
        --ease: cubic-bezier(0.22, 1, 0.36, 1);
    }

    body {
        background: var(--c-bg);
        font-family: var(--font);
        color: var(--c-text);
        font-weight: 400;
    }
    .ph-title { font-weight: 500 !important; letter-spacing: -0.02em; }

    .pr-wrap {
        max-width: 1240px;
        width: 100%;
        box-sizing: border-box;
        margin: 0 auto;
        padding: 3.5rem 1.5rem 5rem;
    }
    .pr-wrap *, .pr-wrap *::before, .pr-wrap *::after { box-sizing: border-box; }

    /* Stats Strip (100% matching MSE Home 5-Card Shield/Wings Grid) */
    .pr-stats {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        border: 1px solid #E5E7EB;
        background: #FFFFFF;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        margin-bottom: 2.5rem;
        width: 100%;
    }
    .pr-stat-card {
        background: #FFFFFF;
        padding: 2.25rem 1.25rem 2rem;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
        border-right: 1px solid #E5E7EB;
        overflow: hidden;
        min-width: 0;
        transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.4s ease;
    }
    .pr-stat-card:last-child { border-right: none; }
    .pr-stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.14);
        z-index: 10;
    }
    .pr-stat-card-bg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        opacity: 0;
        transform: scale(1.08);
        transition: opacity 0.45s cubic-bezier(0.16, 1, 0.3, 1), transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        z-index: 0;
        pointer-events: none;
    }
    .pr-stat-card-bg::after {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.88);
    }
    .pr-stat-card:hover .pr-stat-card-bg { opacity: 1; transform: scale(1); }
    .pr-stat-card::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 6px;
        background: repeating-linear-gradient(-45deg, #F97316, #F97316 8px, #000000 8px, #000000 16px);
        transform: scaleX(0);
        transform-origin: left;
        opacity: 0;
        transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease;
        z-index: 5;
    }
    .pr-stat-card:hover::after { opacity: 1; transform: scaleX(1); }
    .pr-stat-content {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
    }
    .pr-badge-wrap {
        position: relative;
        width: 70px;
        height: 60px;
        margin: 0 auto 1.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .pr-badge-svg { position: absolute; inset: 0; width: 100%; height: 100%; z-index: 1; }
    .pr-badge-wings { fill: #DC2626; transition: fill 0.4s ease; }
    .pr-badge-shield { fill: #000000; transition: fill 0.4s ease; }
    .pr-badge-icon { position: relative; z-index: 2; display: flex; align-items: center; justify-content: center; margin-top: -3px; transition: transform 0.4s ease; }
    .pr-stat-card:hover .pr-badge-icon { transform: scale(1.08); }
    .pr-stat-card:hover .pr-badge-wings { fill: #FFFFFF; }
    .pr-stat-card:hover .pr-badge-shield { fill: #DC2626; }
    .pr-stat-val {
        font-family: var(--font);
        font-size: clamp(1.85rem, 2.4vw, 2.3rem);
        font-weight: 700;
        color: #DC2626;
        line-height: 1;
        margin: 0 0 0.5rem;
        letter-spacing: -0.02em;
        font-variant-numeric: tabular-nums;
        transition: color 0.4s ease, transform 0.4s ease;
    }
    .pr-stat-card:hover .pr-stat-val { color: #FFFFFF; transform: scale(1.05); }
    .pr-stat-lbl {
        font-family: var(--font);
        font-size: 0.88rem;
        font-weight: 500;
        color: #374151;
        line-height: 1.35;
        margin: 0;
        transition: color 0.4s ease;
    }
    .pr-stat-card:hover .pr-stat-lbl { color: #FFFFFF; }

    /* Filter Toolbar */
    .pr-filter-box {
        background: var(--c-surface);
        border: 1.5px solid var(--c-border);
        padding: 1.25rem;
        margin-bottom: 2.25rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        max-width: 100%;
        min-width: 0;
    }
    .pr-filter-row {
        display: flex;
        gap: 0.85rem;
        flex-wrap: wrap;
        align-items: center;
        min-width: 0;
    }
    .pr-search-input {
        flex: 1 1 200px;
        min-width: 0;
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1.5px solid #CBD5E1;
        background: #FFFFFF;
        font-size: 0.875rem;
        font-family: var(--font);
        color: var(--c-text);
        border-radius: 0 !important;
        outline: none;
    }
    .pr-search-input:focus { border-color: var(--c-red); }
    .pr-year-select {
        padding: 0.75rem 1rem;
        border: 1.5px solid #CBD5E1;
        background: #FFFFFF;
        font-size: 0.875rem;
        font-weight: 500;
        font-family: var(--font);
        color: var(--c-text);
        border-radius: 0 !important;
        outline: none;
        min-width: 170px;
    }
    .pr-btn-filter {
        background: #0F172A;
        color: #FFFFFF;
        border: none;
        padding: 0.78rem 1.4rem;
        font-size: 0.85rem;
        font-weight: 600;
        font-family: var(--font);
        cursor: pointer;
        border-radius: 0 !important;
        transition: background 0.2s;
    }
    .pr-btn-filter:hover { background: var(--c-red); }

    .pr-cats-scroll {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        max-width: 100%;
        min-width: 0;
    }
    .pr-cat-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 0.9rem;
        font-size: 0.78rem;
        font-weight: 500;
        border: 1.5px solid var(--c-border);
        background: #FFFFFF;
        color: #334155;
        text-decoration: none !important;
        white-space: nowrap;
        transition: all 0.2s;
        border-radius: 0 !important;
    }
    .pr-cat-pill:hover,
    .pr-cat-pill.active {
        background: var(--c-red);
        border-color: var(--c-red);
        color: #FFFFFF;
    }
    .pr-cat-pill span {
        font-size: 0.7rem;
        opacity: 0.8;
    }

    /* Project Cards Grid (Clean Editorial Style matching Image 2) */
    .pr-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.5rem;
    }
    .pr-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-top: 2px solid #DC2626;
        padding: 1.6rem 1.75rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-width: 0;
        overflow-wrap: anywhere;
        text-decoration: none !important;
        color: inherit;
        transition: transform 0.25s var(--ease), box-shadow 0.25s var(--ease), border-color 0.25s ease;
        border-radius: 0 !important;
    }
    .pr-card:hover {
        transform: translateY(-4px);
        border-color: #CBD5E1;
        border-top-color: #DC2626;
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.07);
    }

    .pr-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.7rem;
    }
    .pr-badge-cat {
        font-size: 0.85rem;
        font-weight: 600;
        color: #DC2626;
        letter-spacing: -0.01em;
    }
    .pr-badge-year {
        font-size: 0.85rem;
        font-weight: 500;
        color: #475569;
    }
    .pr-card-title {
        font-size: 1.04rem;
        font-weight: 600;
        color: #0F172A;
        line-height: 1.45;
        margin: 0 0 0.85rem;
        transition: color 0.2s;
    }
    .pr-card:hover .pr-card-title { color: #DC2626; }

    .pr-card-sub {
        font-size: 0.86rem;
        color: #64748B;
        line-height: 1.6;
        margin: 0;
        font-weight: 400;
    }

    /* Pagination */
    .pr-pagination { margin-top: 2.5rem; }
    .pr-pagination nav { display: flex; justify-content: center; flex-wrap: wrap; gap: 0.35rem; }

    /* AEO FAQ */
    .pr-faq-sec {
        margin-top: 4rem;
        padding-top: 3.5rem;
        border-top: 1px solid var(--c-border);
    }
    .pr-faq-item {
        background: var(--c-surface);
        border: 1.5px solid var(--c-border);
        margin-bottom: 0.75rem;
    }
    .pr-faq-item summary {
        padding: 1.1rem 1.25rem;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        list-style: none;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
    }
    .pr-faq-item summary::-webkit-details-marker { display: none; }
    .pr-faq-ans {
        padding: 0 1.25rem 1.15rem;
        font-size: 0.9rem;
        color: #475569;
        line-height: 1.7;
    }

    @media (max-width: 1024px) {
        .pr-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .pr-stat-card:nth-child(2n) { border-right: none; }
        .pr-stat-card:nth-child(-n+4) { border-bottom: 1px solid #E5E7EB; }
        .pr-stat-card:nth-child(5) { grid-column: span 2; border-right: none; }
        .pr-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .pr-wrap { padding: 2.25rem 1rem 3.5rem; }
        .pr-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .pr-stat-card { padding: 1.5rem 0.75rem 1.35rem; }
        .pr-stat-card:nth-child(2n) { border-right: none; }
        .pr-stat-card:nth-child(-n+4) { border-bottom: 1px solid #E5E7EB; }
        .pr-stat-card:nth-child(5) { grid-column: span 2; border-right: none; }
        .pr-badge-wrap { width: 58px; height: 50px; margin-bottom: 0.9rem; }
        .pr-stat-val { font-size: 1.65rem; }
        .pr-stat-lbl { font-size: 0.8rem; }
        .pr-grid { grid-template-columns: minmax(0, 1fr); gap: 1rem; }
        .pr-cats-scroll { flex-wrap: wrap; }
        .pr-year-select, .pr-btn-filter { width: 100%; }
    }
</style>

@include('components.page-hero', [
    'pageTitle'         => 'Track Record Proyek',
    'heroSettingPrefix' => 'gallery',
    'crumbs'            => [
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Proyek'],
    ],
])

<div class="pr-wrap">

    @php
        $stat1Val   = $settings['about_stat1_val']   ?? ((date('Y') - 1982) . '+');
        $stat1Label = $settings['about_stat1_label'] ?? 'Tahun Pengalaman';
        $stat2Val   = $settings['about_stat2_val']   ?? '500+';
        $stat2Label = $settings['about_stat2_label'] ?? 'Unit Trafo Ditangani';
        $stat3Val   = $settings['about_stat3_val']   ?? '300+';
        $stat3Label = $settings['about_stat3_label'] ?? 'Klien Industri';
        $stat4Val   = $settings['about_stat4_val']   ?? '12+';
        $stat4Label = $settings['about_stat4_label'] ?? 'Proyek Berjalan';
        $stat5Val   = $settings['about_stat5_val']   ?? '34+';
        $stat5Label = $settings['about_stat5_label'] ?? 'Kota Jangkauan';
    @endphp

    {{-- Stats Bar (MSE 5-Card Shield/Wings + Count-Up Animation) --}}
    <div class="pr-stats" id="prStatsGrid">
        {{-- Card 1: Tahun Pengalaman --}}
        <div class="pr-stat-card">
            <div class="pr-stat-card-bg" style="background-image: url('{{ $statsHoverBg }}');"></div>
            <div class="pr-stat-content">
                <div class="pr-badge-wrap">
                    <svg class="pr-badge-svg" viewBox="0 0 80 68" width="70" height="60" aria-hidden="true">
                        <path class="pr-badge-wings" d="M 4 8 L 76 8 L 62 26 L 18 26 Z" />
                        <path class="pr-badge-shield" d="M 16 8 L 64 8 L 64 45 L 48 62 L 32 62 L 16 45 Z" />
                    </svg>
                    <div class="pr-badge-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 9H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h2" />
                            <path d="M18 9h2a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2h-2" />
                            <path d="M4 22h16" />
                            <path d="M10 14.66V17c0 .55-.45 1-1 1H7v4h10v-4h-2c-.55 0-1-.45-1-1v-2.34" />
                            <path d="M6 3h12v7a6 6 0 0 1-12 0V3z" />
                            <polygon points="12 6.5 13.09 8.7 15.5 9.06 13.75 10.77 14.16 13.17 12 12.03 9.84 13.17 10.25 10.77 8.5 9.06 10.91 8.7 12 6.5" fill="#FFFFFF" />
                        </svg>
                    </div>
                </div>
                <div class="pr-stat-val" data-counter="{{ $stat1Val }}">{{ $stat1Val }}</div>
                <div class="pr-stat-lbl">{{ $stat1Label }}</div>
            </div>
        </div>

        {{-- Card 2: Unit Trafo Ditangani --}}
        <div class="pr-stat-card">
            <div class="pr-stat-card-bg" style="background-image: url('{{ $statsHoverBg }}');"></div>
            <div class="pr-stat-content">
                <div class="pr-badge-wrap">
                    <svg class="pr-badge-svg" viewBox="0 0 80 68" width="70" height="60" aria-hidden="true">
                        <path class="pr-badge-wings" d="M 4 8 L 76 8 L 62 26 L 18 26 Z" />
                        <path class="pr-badge-shield" d="M 16 8 L 64 8 L 64 45 L 48 62 L 32 62 L 16 45 Z" />
                    </svg>
                    <div class="pr-badge-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v4" />
                            <rect x="10" y="2" width="10" height="7" rx="1" />
                            <line x1="12" y1="4.5" x2="16" y2="4.5" />
                            <path d="m11 14 2 2 4-4" />
                            <path d="m4 17 4-4 2.5 2.5a2 2 0 0 0 2.8 0L17 12" />
                            <path d="m20 17-3-3" />
                            <path d="M4 21l3.5-3.5" />
                            <path d="M20 21l-3.5-3.5" />
                        </svg>
                    </div>
                </div>
                <div class="pr-stat-val" data-counter="{{ $stat2Val }}">{{ $stat2Val }}</div>
                <div class="pr-stat-lbl">{{ $stat2Label }}</div>
            </div>
        </div>

        {{-- Card 3: Klien Industri --}}
        <div class="pr-stat-card">
            <div class="pr-stat-card-bg" style="background-image: url('{{ $statsHoverBg }}');"></div>
            <div class="pr-stat-content">
                <div class="pr-badge-wrap">
                    <svg class="pr-badge-svg" viewBox="0 0 80 68" width="70" height="60" aria-hidden="true">
                        <path class="pr-badge-wings" d="M 4 8 L 76 8 L 62 26 L 18 26 Z" />
                        <path class="pr-badge-shield" d="M 16 8 L 64 8 L 64 45 L 48 62 L 32 62 L 16 45 Z" />
                    </svg>
                    <div class="pr-badge-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="12 2 12.8 3.8 14.8 4.1 13.4 5.5 13.7 7.5 12 6.5 10.3 7.5 10.6 5.5 9.2 4.1 11.2 3.8 12 2" fill="#FFFFFF" />
                            <polygon points="6 4 6.6 5.3 8.1 5.5 7 6.6 7.3 8 6 7.3 4.7 8 5 6.6 3.9 5.5 5.4 5.3 6 4" fill="#FFFFFF" />
                            <polygon points="18 4 18.6 5.3 20.1 5.5 19 6.6 19.3 8 18 7.3 16.7 8 17 6.6 15.9 5.5 17.4 5.3 18 4" fill="#FFFFFF" />
                            <circle cx="12" cy="11.5" r="2.5" />
                            <path d="M7 21v-2a4 4 0 0 1 8 0v2" />
                            <circle cx="4.5" cy="13.5" r="1.8" />
                            <path d="M1 21v-1.5a3 3 0 0 1 4.5-2.2" />
                            <circle cx="19.5" cy="13.5" r="1.8" />
                            <path d="M23 21v-1.5a3 3 0 0 0-4.5-2.2" />
                        </svg>
                    </div>
                </div>
                <div class="pr-stat-val" data-counter="{{ $stat3Val }}">{{ $stat3Val }}</div>
                <div class="pr-stat-lbl">{{ $stat3Label }}</div>
            </div>
        </div>

        {{-- Card 4: Proyek Berjalan --}}
        <div class="pr-stat-card">
            <div class="pr-stat-card-bg" style="background-image: url('{{ $statsHoverBg }}');"></div>
            <div class="pr-stat-content">
                <div class="pr-badge-wrap">
                    <svg class="pr-badge-svg" viewBox="0 0 80 68" width="70" height="60" aria-hidden="true">
                        <path class="pr-badge-wings" d="M 4 8 L 76 8 L 62 26 L 18 26 Z" />
                        <path class="pr-badge-shield" d="M 16 8 L 64 8 L 64 45 L 48 62 L 32 62 L 16 45 Z" />
                    </svg>
                    <div class="pr-badge-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 9a6 6 0 0 1 12 0" />
                            <path d="M4 10h16" />
                            <path d="M12 3v7" />
                            <circle cx="12" cy="13" r="2.8" />
                            <path d="M6 21v-2a4 4 0 0 1 8 0v2" />
                            <path d="M9 19v2" />
                            <path d="M15 19v2" />
                        </svg>
                    </div>
                </div>
                <div class="pr-stat-val" data-counter="{{ $stat4Val }}">{{ $stat4Val }}</div>
                <div class="pr-stat-lbl">{{ $stat4Label }}</div>
            </div>
        </div>

        {{-- Card 5: Kota Jangkauan --}}
        <div class="pr-stat-card">
            <div class="pr-stat-card-bg" style="background-image: url('{{ $statsHoverBg }}');"></div>
            <div class="pr-stat-content">
                <div class="pr-badge-wrap">
                    <svg class="pr-badge-svg" viewBox="0 0 80 68" width="70" height="60" aria-hidden="true">
                        <path class="pr-badge-wings" d="M 4 8 L 76 8 L 62 26 L 18 26 Z" />
                        <path class="pr-badge-shield" d="M 16 8 L 64 8 L 64 45 L 48 62 L 32 62 L 16 45 Z" />
                    </svg>
                    <div class="pr-badge-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
                            <circle cx="12" cy="9" r="3" />
                        </svg>
                    </div>
                </div>
                <div class="pr-stat-val" data-counter="{{ $stat5Val }}">{{ $stat5Val }}</div>
                <div class="pr-stat-lbl">{{ $stat5Label }}</div>
            </div>
        </div>
    </div>

    {{-- Search + Year + Category Filter --}}
    <form method="GET" action="{{ route('projects.index') }}" class="pr-filter-box">
        <div class="pr-filter-row">
            <input type="text" name="q" value="{{ $search }}" class="pr-search-input" placeholder="Cari proyek, nama perusahaan klien, atau lokasi (mis. PLTGU, 150 kV, Surabaya)...">
            @if($category !== '')
                <input type="hidden" name="category" value="{{ $category }}">
            @endif
            <select name="year" class="pr-year-select" onchange="this.form.submit()">
                <option value="">Semua Tahun ({{ $minYear }}–{{ $maxYear }})</option>
                @foreach($years as $y)
                    <option value="{{ $y->year }}" {{ (string) $year === (string) $y->year ? 'selected' : '' }}>
                        Tahun {{ $y->year }} ({{ $y->total }})
                    </option>
                @endforeach
            </select>
            <button type="submit" class="pr-btn-filter">Cari Proyek</button>
            @if($search !== '' || $category !== '' || $year !== '')
                <a href="{{ route('projects.index') }}" class="pr-cat-pill" style="padding:0.75rem 1rem;">Reset Filter</a>
            @endif
        </div>

        <div class="pr-cats-scroll">
            <a href="{{ route('projects.index', array_filter(['year' => $year, 'q' => $search])) }}"
               class="pr-cat-pill {{ $category === '' || strtolower($category) === 'all' ? 'active' : '' }}">
                Semua Kategori <span>({{ $totalAll }})</span>
            </a>
            @foreach($categories as $c)
                <a href="{{ route('projects.index', array_filter(['category' => $c->category, 'year' => $year, 'q' => $search])) }}"
                   class="pr-cat-pill {{ $category === $c->category ? 'active' : '' }}">
                    {{ $c->category }} <span>({{ $c->total }})</span>
                </a>
            @endforeach
        </div>
    </form>

    {{-- Result Info --}}
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;margin-bottom:1.25rem;font-size:0.85rem;color:#475569;">
        <div>
            Menampilkan <strong>{{ $projects->firstItem() ?? 0 }}–{{ $projects->lastItem() ?? 0 }}</strong> dari <strong>{{ number_format($projects->total()) }}</strong> proyek
            @if($category) pada kategori <strong>{{ $category }}</strong>@endif
            @if($year) tahun <strong>{{ $year }}</strong>@endif
        </div>
        <button type="button" onclick="openOrderModal('Konsultasi Proyek & Penawaran')" style="background:#DC2626;color:#FFF;border:none;padding:0.65rem 1.25rem;font-weight:600;font-size:0.82rem;cursor:pointer;">
            Konsultasi Proyek Serupa
        </button>
    </div>

    {{-- Grid Cards --}}
    @if($projects->count())
        <div class="pr-grid">
            @foreach($projects as $proj)
                <a href="{{ route('projects.show', $proj->slug) }}" class="pr-card">
                    <div>
                        <div class="pr-card-top">
                            <span class="pr-badge-cat">{{ $proj->category }}</span>
                            @if($proj->year)
                                <span class="pr-badge-year">{{ $proj->year }}</span>
                            @endif
                        </div>
                        <h2 class="pr-card-title">{{ $proj->title }}</h2>
                    </div>

                    <p class="pr-card-sub">
                        {{ collect([$proj->client, $proj->location])->filter()->implode(' · ') }}
                    </p>
                </a>
            @endforeach
        </div>

        <div class="pr-pagination">{{ $projects->links() }}</div>
    @else
        <div style="text-align:center;padding:3.5rem 1.5rem;border:1.5px dashed #CBD5E1;background:#F8FAFC;">
            <h3 style="font-size:1.15rem;font-weight:700;margin-bottom:0.5rem;">Tidak Ada Proyek yang Cocok</h3>
            <p style="font-size:0.875rem;color:#64748B;margin-bottom:1.25rem;">Coba ubah kata kunci pencarian atau pilih kategori/tahun lainnya.</p>
            <a href="{{ route('projects.index') }}" class="pr-btn-filter" style="display:inline-block;text-decoration:none;">Tampilkan Semua Proyek</a>
        </div>
    @endif

    {{-- AEO FAQ Section --}}
    <div class="pr-faq-sec">
        <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.12em;color:#DC2626;margin-bottom:0.5rem;">AEO • Informasi Teknis Proyek</div>
        <h2 style="font-size:clamp(1.4rem,2.6vw,2rem);font-weight:400;color:#0F172A;letter-spacing:-0.02em;margin:0 0 1.5rem;">Pertanyaan Umum <strong style="font-weight:700;">Seputar Proyek MSE</strong></h2>
        @foreach($faqs as $f)
            <details class="pr-faq-item">
                <summary>
                    <span>{{ $f['q'] }}</span>
                    <svg width="16" height="16" fill="none" stroke="#DC2626" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                </summary>
                <div class="pr-faq-ans">{{ $f['a'] }}</div>
            </details>
        @endforeach
    </div>

</div>

<script>
(function () {
    function startProjectsCounter() {
        var grid = document.getElementById('prStatsGrid');
        if (!grid) return;

        var counters = grid.querySelectorAll('.pr-stat-val[data-counter]');
        var targets = [];
        counters.forEach(function (el) {
            var rawVal = (el.getAttribute('data-counter') || el.textContent).trim();
            var match = rawVal.match(/^([^\d]*)([\d,.]+)([^\d]*)$/);
            if (!match) return;
            var prefix = match[1] || '';
            var target = parseFloat(match[2].replace(/,/g, ''));
            var suffix = match[3] || '';
            if (isNaN(target)) return;
            el.textContent = prefix + '0' + suffix;
            targets.push({ el: el, rawVal: rawVal, prefix: prefix, target: target, suffix: suffix });
        });

        var animated = false;
        function runCountUp() {
            if (animated || !targets.length) return;
            animated = true;
            var duration = 2200;
            var startTime = null;
            function step(ts) {
                if (!startTime) startTime = ts;
                var progress = Math.min((ts - startTime) / duration, 1);
                var easeOut = 1 - Math.pow(1 - progress, 3);
                targets.forEach(function (t) {
                    if (progress < 1) {
                        var current = Math.floor(easeOut * t.target);
                        t.el.textContent = t.prefix + current.toLocaleString('id-ID') + t.suffix;
                    } else {
                        t.el.textContent = t.rawVal;
                    }
                });
                if (progress < 1) {
                    requestAnimationFrame(step);
                }
            }
            requestAnimationFrame(step);
        }

        function triggerWhenReady() {
            if (document.body.classList.contains('loaded') || !document.getElementById('cv-preloader')) {
                setTimeout(runCountUp, 120);
                return true;
            }
            return false;
        }

        if (!triggerWhenReady()) {
            var mo = new MutationObserver(function () {
                if (triggerWhenReady()) mo.disconnect();
            });
            mo.observe(document.body, { attributes: true, attributeFilter: ['class'] });
            setTimeout(function () { mo.disconnect(); runCountUp(); }, 2700);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startProjectsCounter);
    } else {
        startProjectsCounter();
    }
})();
</script>

@endsection
