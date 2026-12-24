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
    }

    body {
        background: var(--c-bg);
        font-family: var(--font);
        color: var(--c-text);
        font-weight: 400;
    }
    .ph-title { font-weight: 500 !important; letter-spacing: -0.02em; }

    .eq-wrap {
        max-width: 1240px;
        width: 100%;
        margin: 0 auto;
        padding: 3.25rem 1.5rem 4.5rem;
        box-sizing: border-box;
    }
    .eq-wrap *, .eq-wrap *::before, .eq-wrap *::after { box-sizing: border-box; }

    /* Intro header matching Home + MSE */
    .eq-intro {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.5rem;
        flex-wrap: wrap;
        margin-bottom: 2rem;
    }
    .eq-intro-copy { max-width: 780px; min-width: 0; }
    .eq-eyebrow {
        font-size: 0.74rem;
        font-weight: 600;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--c-red);
        margin-bottom: 0.65rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .eq-eyebrow::before { content: ''; width: 18px; height: 2px; background: var(--c-red); }
    .eq-heading {
        font-size: clamp(1.45rem, 2.6vw, 2.15rem);
        font-weight: 400;
        letter-spacing: -0.02em;
        line-height: 1.25;
        color: var(--c-text);
        margin: 0;
    }
    .eq-heading strong { font-weight: 700; }
    .eq-total-pill {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-left: 3px solid var(--c-red);
        padding: 0.75rem 1.15rem;
        font-size: 0.86rem;
        font-weight: 500;
        color: var(--c-muted);
        flex-shrink: 0;
    }
    .eq-total-pill strong {
        color: var(--c-text);
        font-weight: 600;
        font-size: 1.05rem;
        margin-right: 0.25rem;
    }

    /* Filter Toolbar */
    .eq-filter-box {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        padding: 1.15rem 1.25rem;
        margin-bottom: 2.25rem;
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
        max-width: 100%;
        min-width: 0;
    }
    .eq-search-row {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        align-items: center;
        min-width: 0;
    }
    .eq-search-input {
        flex: 1 1 200px;
        min-width: 0;
        width: 100%;
        padding: 0.72rem 1rem;
        border: 1px solid #CBD5E1;
        background: #FFFFFF;
        font-size: 0.875rem;
        font-family: var(--font);
        color: var(--c-text);
        outline: none;
    }
    .eq-search-input:focus { border-color: var(--c-red); }
    .eq-btn-filter {
        background: #0F172A;
        color: #FFFFFF;
        border: none;
        padding: 0.76rem 1.4rem;
        font-size: 0.84rem;
        font-weight: 600;
        font-family: var(--font);
        cursor: pointer;
        transition: background 0.2s;
    }
    .eq-btn-filter:hover { background: var(--c-red); }

    .eq-cats-scroll {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
        max-width: 100%;
        min-width: 0;
    }
    .eq-cat-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.45rem 0.85rem;
        font-size: 0.78rem;
        font-weight: 500;
        border: 1px solid var(--c-border);
        background: #FFFFFF;
        color: #334155;
        text-decoration: none !important;
        white-space: nowrap;
        transition: all 0.2s;
    }
    .eq-cat-pill:hover, .eq-cat-pill.active {
        background: var(--c-red);
        border-color: var(--c-red);
        color: #FFFFFF;
    }
    .eq-cat-pill span { font-size: 0.72rem; opacity: 0.85; }

    /* 4-Col Photo Cards Grid (100% matching uploaded MSE screenshot) */
    .eq-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1.5rem;
    }
    .eq-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-top: 2px solid #DC2626;
        display: flex;
        flex-direction: column;
        text-decoration: none !important;
        color: inherit;
        min-width: 0;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .eq-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.07);
        border-color: #CBD5E1;
        border-top-color: #DC2626;
    }
    .eq-card-img {
        width: 100%;
        aspect-ratio: 3 / 2;
        background: #F8FAFC;
        overflow: hidden;
        border-bottom: 1px solid #F1F5F9;
    }
    .eq-card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.35s ease;
    }
    .eq-card:hover .eq-card-img img { transform: scale(1.03); }

    .eq-card-body {
        padding: 1.25rem 1.35rem 1.4rem;
        display: flex;
        flex-direction: column;
        flex: 1;
        min-width: 0;
    }
    .eq-card-cat {
        font-size: 0.84rem;
        font-weight: 600;
        color: #DC2626;
        margin-bottom: 0.45rem;
        line-height: 1.35;
    }
    .eq-card-title {
        font-size: 1rem;
        font-weight: 600;
        color: #0F172A;
        line-height: 1.42;
        margin: 0 0 0.6rem;
        overflow-wrap: anywhere;
        transition: color 0.2s;
    }
    .eq-card:hover .eq-card-title { color: #DC2626; }
    .eq-card-spec {
        font-size: 0.86rem;
        color: #64748B;
        font-weight: 400;
        line-height: 1.5;
        margin: 0;
        overflow-wrap: anywhere;
    }

    /* "Alat lain milik MSE" Section */
    .eq-other-sec {
        margin-top: 3.75rem;
        padding-top: 3rem;
        border-top: 1px solid var(--c-border);
    }
    .eq-other-heading {
        font-size: clamp(1.35rem, 2.4vw, 1.85rem);
        font-weight: 400;
        letter-spacing: -0.02em;
        color: var(--c-text);
        margin: 0 0 1.25rem;
    }
    .eq-other-heading strong { font-weight: 700; }
    .eq-other-list {
        list-style: none;
        margin: 0;
        padding: 0;
        border-bottom: 1px solid var(--c-border);
    }
    .eq-other-list li {
        border-top: 1px solid var(--c-border);
        padding: 0.95rem 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        min-width: 0;
    }
    .eq-other-link {
        font-size: 0.96rem;
        font-weight: 600;
        color: var(--c-text);
        text-decoration: none;
        overflow-wrap: anywhere;
        transition: color 0.2s;
    }
    .eq-other-link:hover { color: var(--c-red); text-decoration: underline; }
    .eq-other-spec {
        font-size: 0.86rem;
        color: var(--c-muted);
        font-weight: 400;
        text-align: right;
        flex-shrink: 0;
    }

    /* Landscape Dark CTA Strip */
    .eq-cta-band {
        background: #000000;
        color: #FFFFFF;
        width: 100%;
        padding: 3.5rem 1.5rem;
        box-sizing: border-box;
    }
    .eq-cta-inner {
        max-width: 1240px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 2rem;
    }
    .eq-cta-title {
        font-size: clamp(1.4rem, 2.6vw, 2rem);
        font-weight: 400;
        letter-spacing: -0.02em;
        color: #FFFFFF;
        line-height: 1.25;
        margin: 0 0 0.5rem;
    }
    .eq-cta-title strong { font-weight: 700; }
    .eq-cta-desc { font-size: 0.94rem; color: #A1A1AA; line-height: 1.65; margin: 0; }
    .eq-btn-cta {
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        background: var(--c-red);
        color: #FFFFFF;
        border: none;
        padding: 0.45rem 0.45rem 0.45rem 1.35rem;
        font-family: var(--font);
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        white-space: nowrap;
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.2s;
    }
    .eq-btn-cta:hover { background: #B91C1C; }
    .eq-btn-cta-icon {
        width: 34px;
        height: 34px;
        background: #FFFFFF;
        color: var(--c-red);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    @media (max-width: 1120px) {
        .eq-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 860px) {
        .eq-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.15rem; }
        .eq-cta-inner { flex-direction: column; align-items: flex-start; gap: 1.35rem; }
    }
    @media (max-width: 580px) {
        .eq-wrap { padding: 2.25rem 1rem 3.25rem; }
        .eq-grid { grid-template-columns: minmax(0, 1fr); gap: 1rem; }
        .eq-btn-filter { width: 100%; }
        .eq-cats-scroll { flex-wrap: nowrap; overflow-x: auto; padding-bottom: 0.25rem; -webkit-overflow-scrolling: touch; }
        .eq-other-list li { flex-direction: column; align-items: flex-start; gap: 0.25rem; }
        .eq-other-spec { text-align: left; }
        .eq-cta-band { padding: 2.5rem 1rem; }
        .eq-btn-cta { width: 100%; max-width: 100%; white-space: normal; text-align: left; }
    }
</style>

@include('components.page-hero', [
    'pageTitle'         => 'Peralatan',
    'heroSettingPrefix' => 'equipment',
    'crumbs'            => [
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Peralatan'],
    ],
])

<div class="eq-wrap">

    {{-- Intro Header --}}
    <div class="eq-intro">
        <div class="eq-intro-copy">
            <div class="eq-eyebrow">Peralatan Kami</div>
            <h2 class="eq-heading">Mesin pemurni oli trafo, alat uji trafo, dan <strong>alat uji proteksi milik PT. Mardika Sarana Engineering.</strong></h2>
        </div>
        <div class="eq-total-pill">
            <strong>{{ $totalAll }} alat</strong> terkalibrasi berkala
        </div>
    </div>

    {{-- Search + Categories --}}
    <form method="GET" action="{{ route('equipment') }}" class="eq-filter-box">
        <div class="eq-search-row">
            <input type="text" name="q" value="{{ $search }}" class="eq-search-input" placeholder="Cari alat (mis. KATO, MEGGER, OMICRON, Rol kabel, SF6...)">
            @if($selectedCategory !== '' && strtolower($selectedCategory) !== 'all')
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
            @endif
            <button type="submit" class="eq-btn-filter">Cari Alat</button>
            @if($search !== '' || ($selectedCategory !== '' && strtolower($selectedCategory) !== 'all'))
                <a href="{{ route('equipment') }}" class="eq-cat-pill" style="padding:0.72rem 1rem;">Reset Filter</a>
            @endif
        </div>

        <div class="eq-cats-scroll">
            <a href="{{ route('equipment', array_filter(['q' => $search])) }}"
               class="eq-cat-pill {{ $selectedCategory === '' || strtolower($selectedCategory) === 'all' ? 'active' : '' }}">
                Semua <span>({{ $totalAll }})</span>
            </a>
            @foreach($categories as $c)
                <a href="{{ route('equipment', array_filter(['category' => $c->name, 'q' => $search])) }}"
                   class="eq-cat-pill {{ strcasecmp($selectedCategory, $c->name) === 0 ? 'active' : '' }}">
                    {{ $c->name }} <span>({{ $c->total }})</span>
                </a>
            @endforeach
        </div>
    </form>

    {{-- Filter status info --}}
    @if($search !== '' || ($selectedCategory !== '' && strtolower($selectedCategory) !== 'all'))
        <div style="font-size:0.86rem;color:#475569;margin-bottom:1.25rem;">
            Menampilkan <strong>{{ $equipments->count() }}</strong> peralatan
            @if($selectedCategory !== '' && strtolower($selectedCategory) !== 'all') pada kategori <strong>{{ $selectedCategory }}</strong>@endif
            @if($search !== '') untuk kata kunci "<em>{{ $search }}</em>"@endif
        </div>
    @endif

    {{-- 4-Column Equipment Cards Grid --}}
    @if($cardItems->count())
        <div class="eq-grid">
            @foreach($cardItems as $item)
                @php
                    $rawImg = trim((string) ($item->image ?? ''));
                    $imgSrc = str_starts_with($rawImg, 'http')
                        ? $rawImg
                        : asset((str_starts_with($rawImg, 'images/') || str_starts_with($rawImg, 'storage/')) ? $rawImg : 'storage/' . ltrim($rawImg, '/'));
                @endphp
                <a href="{{ route('equipment.show', $item->slug) }}" class="eq-card">
                    <div class="eq-card-img">
                        <img src="{{ $imgSrc }}" alt="{{ $item->name }}" width="720" height="480" loading="lazy" decoding="async">
                    </div>
                    <div class="eq-card-body">
                        <div class="eq-card-cat">{{ $item->category }}</div>
                        <h3 class="eq-card-title">{{ $item->name }}</h3>
                        @if(!empty($item->specs))
                            <p class="eq-card-spec">{{ $item->specs }}</p>
                        @elseif(!empty($item->model_type))
                            <p class="eq-card-spec">{{ $item->model_type }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    @endif

    {{-- List "Alat lain milik MSE" --}}
    @if($listItems->count())
        <div class="eq-other-sec">
            <h2 class="eq-other-heading">Alat lain <strong>milik MSE</strong></h2>
            <ul class="eq-other-list">
                @foreach($listItems as $item)
                    <li>
                        <a href="{{ route('equipment.show', $item->slug) }}" class="eq-other-link">{{ $item->name }}</a>
                        <span class="eq-other-spec">{{ $item->specs ?: $item->category }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($equipments->isEmpty())
        <div style="text-align:center;padding:3.5rem 1.5rem;border:1px dashed #CBD5E1;background:#F8FAFC;">
            <h3 style="font-size:1.15rem;font-weight:600;margin-bottom:0.5rem;">Tidak Ada Peralatan Ditemukan</h3>
            <p style="font-size:0.875rem;color:#64748B;margin-bottom:1.25rem;">Coba ubah kata kunci pencarian atau pilih kategori lainnya.</p>
            <a href="{{ route('equipment') }}" class="eq-btn-filter" style="display:inline-block;text-decoration:none;">Tampilkan Semua Alat</a>
        </div>
    @endif

</div>

{{-- Landscape CTA Strip --}}
<section class="eq-cta-band" aria-label="Konsultasi Peralatan & Pekerjaan">
    <div class="eq-cta-inner">
        <div>
            <h2 class="eq-cta-title">Siap menjadwalkan <strong>pengujian atau perawatan trafo?</strong></h2>
            <p class="eq-cta-desc">Seluruh unit uji dan mesin filtrasi oli MSE milik sendiri, terkalibrasi berkala, dan siap dimobilisasi ke seluruh Indonesia.</p>
        </div>
        <button type="button" onclick="openOrderModal('Konsultasi Peralatan & Jadwal Survei')" class="eq-btn-cta">
            <span>KONSULTASI VIA WHATSAPP</span>
            <span class="eq-btn-cta-icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="square" stroke-linejoin="miter">
                    <path d="M7 17L17 7M9 7h8v8"/>
                </svg>
            </span>
        </button>
    </div>
</section>

@endsection
