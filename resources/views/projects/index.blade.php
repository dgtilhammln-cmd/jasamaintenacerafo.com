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
    }

    .pr-wrap {
        max-width: 1240px;
        margin: 0 auto;
        padding: 3.5rem 1.5rem 5rem;
    }

    /* Stats Strip (Home Theme) */
    .pr-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.25rem;
        margin-bottom: 2.5rem;
    }
    .pr-stat-card {
        background: var(--c-surface);
        border: 1.5px solid var(--c-border);
        border-left: 4px solid var(--c-red);
        padding: 1.35rem 1.5rem;
        border-radius: 0 !important;
    }
    .pr-stat-val {
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--c-text);
        line-height: 1.1;
        margin-bottom: 0.35rem;
    }
    .pr-stat-lbl {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--c-muted);
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    /* Filter Toolbar */
    .pr-filter-box {
        background: var(--c-surface);
        border: 1.5px solid var(--c-border);
        padding: 1.25rem;
        margin-bottom: 2.25rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .pr-filter-row {
        display: flex;
        gap: 0.85rem;
        flex-wrap: wrap;
        align-items: center;
    }
    .pr-search-input {
        flex: 1;
        min-width: 220px;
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
        font-weight: 600;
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
        font-weight: 700;
        font-family: var(--font);
        cursor: pointer;
        border-radius: 0 !important;
        transition: background 0.2s;
    }
    .pr-btn-filter:hover { background: var(--c-red); }

    .pr-cats-scroll {
        display: flex;
        gap: 0.5rem;
        overflow-x: auto;
        padding-bottom: 0.25rem;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
    }
    .pr-cat-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 0.9rem;
        font-size: 0.78rem;
        font-weight: 700;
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

    /* Project Cards Grid */
    .pr-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
    }
    .pr-card {
        background: #FFFFFF;
        border: 1.5px solid var(--c-border);
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        text-decoration: none !important;
        color: inherit;
        transition: transform 0.3s var(--ease), border-color 0.25s ease, box-shadow 0.3s var(--ease);
        position: relative;
        border-radius: 0 !important;
    }
    .pr-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: transparent;
        transition: background 0.25s ease;
    }
    .pr-card:hover {
        transform: translateY(-5px);
        border-color: var(--c-red);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
    }
    .pr-card:hover::before { background: var(--c-red); }

    .pr-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }
    .pr-badge-cat {
        font-size: 0.68rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        background: #0F172A;
        color: #FFFFFF;
        border-left: 3px solid var(--c-red);
        padding: 0.28rem 0.65rem;
    }
    .pr-badge-year {
        font-size: 0.72rem;
        font-weight: 800;
        color: var(--c-red);
        background: rgba(220, 38, 38, 0.08);
        padding: 0.22rem 0.6rem;
    }
    .pr-card-title {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--c-text);
        line-height: 1.4;
        margin: 0 0 0.75rem;
        transition: color 0.2s;
    }
    .pr-card:hover .pr-card-title { color: var(--c-red); }

    .pr-card-meta {
        font-size: 0.82rem;
        color: var(--c-muted);
        line-height: 1.6;
        margin-bottom: 1.15rem;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
    }
    .pr-meta-line {
        display: flex;
        align-items: flex-start;
        gap: 0.45rem;
    }
    .pr-meta-line svg { flex-shrink: 0; margin-top: 3px; color: var(--c-red); }

    .pr-card-foot {
        border-top: 1px solid var(--c-border);
        padding-top: 0.9rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.8rem;
        font-weight: 700;
    }
    .pr-status-dot {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        color: #059669;
        font-size: 0.75rem;
    }
    .pr-status-dot::before {
        content: '';
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10B981;
    }
    .pr-more-link {
        color: var(--c-red);
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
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
        font-weight: 700;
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
        .pr-stats { grid-template-columns: repeat(2, 1fr); }
        .pr-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .pr-wrap { padding: 2.25rem 1rem 3.5rem; }
        .pr-stats { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
        .pr-stat-card { padding: 1rem; }
        .pr-stat-val { font-size: 1.35rem; }
        .pr-grid { grid-template-columns: 1fr; gap: 1rem; }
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

    {{-- Stats Bar --}}
    <div class="pr-stats">
        <div class="pr-stat-card">
            <div class="pr-stat-val">{{ number_format($totalAll) }}+</div>
            <div class="pr-stat-lbl">Proyek Terdokumentasi</div>
        </div>
        <div class="pr-stat-card">
            <div class="pr-stat-val">{{ $minYear }}–{{ $maxYear }}</div>
            <div class="pr-stat-lbl">Rentang Tahun Proyek</div>
        </div>
        <div class="pr-stat-card">
            <div class="pr-stat-val">{{ $categories->count() }}</div>
            <div class="pr-stat-lbl">Kategori Spesialisasi</div>
        </div>
        <div class="pr-stat-card">
            <div class="pr-stat-val">Seluruh RI</div>
            <div class="pr-stat-lbl">PLN, Pembangkit &amp; Industri</div>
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
        <button type="button" onclick="openOrderModal('Konsultasi Proyek & Penawaran')" style="background:#DC2626;color:#FFF;border:none;padding:0.65rem 1.25rem;font-weight:700;font-size:0.82rem;cursor:pointer;">
            Konsultasi Proyek Serupa
        </button>
    </div>

    {{-- Grid Cards --}}
    @if($projects->count())
        <div class="pr-grid">
            @foreach($projects as $proj)
                <a href="{{ route('projects.show', $proj->slug) }}" class="pr-card">
                    <div class="pr-card-top">
                        <span class="pr-badge-cat">{{ $proj->category }}</span>
                        @if($proj->year)
                            <span class="pr-badge-year">{{ $proj->year }}</span>
                        @endif
                    </div>

                    <h2 class="pr-card-title">{{ $proj->title }}</h2>

                    <div class="pr-card-meta">
                        @if($proj->client)
                            <div class="pr-meta-line">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/></svg>
                                <span><strong>{{ $proj->client }}</strong></span>
                            </div>
                        @endif
                        @if($proj->location)
                            <div class="pr-meta-line">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span>{{ $proj->location }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="pr-card-foot">
                        <span class="pr-status-dot">{{ $proj->status ?: 'Selesai' }}</span>
                        <span class="pr-more-link">
                            Detail Proyek
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                        </span>
                    </div>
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
        <div style="font-size:0.75rem;font-weight:800;text-transform:uppercase;letter-spacing:0.12em;color:#DC2626;margin-bottom:0.5rem;">AEO • Informasi Teknis Proyek</div>
        <h2 style="font-size:1.5rem;font-weight:800;color:#0F172A;margin:0 0 1.5rem;">Pertanyaan Umum Seputar Pengalaman Proyek MSE</h2>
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

@endsection
