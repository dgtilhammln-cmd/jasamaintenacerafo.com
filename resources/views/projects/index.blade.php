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

    /* Stats Strip (Home Theme) */
    .pr-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1.25rem;
        margin-bottom: 2.5rem;
    }
    .pr-stat-card {
        background: var(--c-surface);
        border: 1.5px solid var(--c-border);
        border-left: 4px solid var(--c-red);
        padding: 1.35rem 1.5rem;
        border-radius: 0 !important;
        min-width: 0;
        overflow-wrap: anywhere;
    }
    .pr-stat-val {
        font-size: 1.75rem;
        font-weight: 600;
        color: var(--c-text);
        line-height: 1.1;
        margin-bottom: 0.35rem;
    }
    .pr-stat-lbl {
        font-size: 0.78rem;
        font-weight: 500;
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
        .pr-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .pr-wrap { padding: 2.25rem 1rem 3.5rem; }
        .pr-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.75rem; }
        .pr-stat-card { padding: 0.9rem; }
        .pr-stat-val { font-size: 1.25rem; }
        .pr-stat-lbl { font-size: 0.7rem; letter-spacing: 0.04em; }
        .pr-grid { grid-template-columns: minmax(0, 1fr); gap: 1rem; }
        .pr-cats-scroll { flex-wrap: nowrap; overflow-x: auto; padding-bottom: 0.25rem; -webkit-overflow-scrolling: touch; }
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

@endsection
