@extends('layouts.app')

@section('content')

@php
    $rawWa = \App\Models\Setting::get('company_whatsapp') ?? '081131102828';
    $cleanWa = preg_replace('/[^0-9]/', '', $rawWa);
    if (str_starts_with($cleanWa, '0')) {
        $cleanWa = '62' . substr($cleanWa, 1);
    }
@endphp

<style>
    :root {
        --eq-bg: #FFFFFF;
        --eq-surface: #F8FAFC;
        --eq-border: #E2E8F0;
        --eq-text: #0F172A;
        --eq-muted: #64748B;
        --eq-primary: #DC2626;
        --eq-primary-dark: #991B1B;
        --font: 'Montserrat', sans-serif;
    }

    body {
        background-color: var(--eq-bg);
    }

    /* ── PAGE HERO ── */
    .eq-hero {
        position: relative;
        padding: 8.5rem 1.5rem 4.5rem;
        background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 100%);
        overflow: hidden;
        border-bottom: 1px solid var(--eq-border);
    }

    .eq-hero-inner {
        max-width: 1200px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
        text-align: center;
    }

    .eq-breadcrumb {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--eq-muted);
        margin-bottom: 2rem;
        font-family: var(--font);
    }

    .eq-breadcrumb a {
        color: var(--eq-muted);
        text-decoration: none;
        transition: color 0.2s;
    }

    .eq-breadcrumb a:hover {
        color: var(--eq-primary);
    }

    .eq-breadcrumb-sep {
        font-size: 0.65rem;
        color: #94A3B8;
    }

    .eq-breadcrumb-current {
        color: var(--eq-text);
        font-weight: 700;
    }

    .eq-label {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: var(--eq-primary);
        margin-bottom: 1rem;
        font-family: var(--font);
    }

    .eq-label::before,
    .eq-label::after {
        content: '';
        display: block;
        width: 18px;
        height: 2px;
        background: var(--eq-primary);
    }

    .eq-title {
        font-size: clamp(2rem, 3.8vw, 3.25rem);
        font-weight: 800;
        color: var(--eq-text);
        line-height: 1.18;
        letter-spacing: -0.025em;
        font-family: var(--font);
        margin: 0 auto 1.25rem;
        max-width: 860px;
    }

    .eq-intro {
        margin: 0 auto 1.5rem;
        max-width: 780px;
        font-size: 0.98rem;
        font-weight: 400;
        color: var(--eq-muted);
        line-height: 1.7;
        font-family: var(--font);
    }

    /* Disclaimer Notice Box */
    .eq-disclaimer-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.65rem;
        background: #FEF2F2;
        border: 1px solid #FECACA;
        border-radius: 9999px;
        padding: 0.55rem 1.25rem;
        font-size: 0.8rem;
        font-weight: 600;
        color: #991B1B;
        font-family: var(--font);
        line-height: 1.4;
        max-width: 820px;
        margin: 0 auto;
        box-shadow: 0 2px 8px rgba(220, 38, 38, 0.05);
    }

    /* ── 3 BENEFIT HIGHLIGHTS ── */
    .eq-benefits-row {
        max-width: 1200px;
        margin: -2.25rem auto 3rem;
        padding: 0 1.5rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.25rem;
        position: relative;
        z-index: 10;
    }

    .eq-benefit-card {
        background: #ffffff;
        border: 1px solid var(--eq-border);
        padding: 1.25rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .eq-benefit-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        border-color: #CBD5E1;
    }

    .eq-benefit-icon {
        width: 44px;
        height: 44px;
        background: #FEE2E2;
        color: var(--eq-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .eq-benefit-title {
        font-size: 0.9rem;
        font-weight: 800;
        color: var(--eq-text);
        margin: 0 0 0.2rem;
        font-family: var(--font);
    }

    .eq-benefit-desc {
        font-size: 0.775rem;
        color: var(--eq-muted);
        margin: 0;
        line-height: 1.45;
        font-family: var(--font);
    }

    /* ── UNIFIED FILTER & SEARCH BAR ── */
    .eq-filter-container {
        max-width: 1200px;
        margin: 0 auto 3rem;
        padding: 0 1.5rem;
    }

    .eq-unified-search-box {
        display: flex;
        align-items: stretch;
        height: 52px;
        background: #ffffff;
        border: 1.5px solid #CBD5E1;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        margin-bottom: 1.5rem;
        box-sizing: border-box;
    }

    .eq-unified-search-box:focus-within {
        border-color: var(--eq-primary);
        box-shadow: 0 6px 24px rgba(220, 38, 38, 0.12);
    }

    .eq-search-input {
        flex: 1;
        min-width: 0;
        border: none;
        outline: none;
        font-family: var(--font);
        font-size: 0.925rem;
        color: #0F172A;
        padding: 0 1rem;
        background: transparent;
    }

    .eq-search-btn {
        background: linear-gradient(135deg, var(--eq-primary) 0%, var(--eq-primary-dark) 100%);
        color: #ffffff;
        border: none;
        padding: 0 1.75rem;
        font-family: var(--font);
        font-size: 0.85rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: opacity 0.2s;
    }

    .eq-search-btn:hover {
        opacity: 0.92;
    }

    /* Category & Brand Pills */
    .eq-pills-row {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        align-items: center;
    }

    .eq-pill {
        padding: 0.45rem 1rem;
        font-size: 0.8rem;
        font-weight: 700;
        font-family: var(--font);
        background: #F1F5F9;
        color: #334155;
        text-decoration: none;
        transition: all 0.2s;
        border: 1px solid #E2E8F0;
    }

    .eq-pill:hover {
        background: #E2E8F0;
        color: var(--eq-primary);
        border-color: #CBD5E1;
    }

    .eq-pill.is-active {
        background: var(--eq-primary);
        color: #ffffff;
        border-color: var(--eq-primary);
    }

    /* ── EQUIPMENT CARDS GRID (INDUSTRIAL SHARP EDGES) ── */
    .eq-grid-section {
        max-width: 1200px;
        margin: 0 auto 5rem;
        padding: 0 1.5rem;
    }

    .eq-cards-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
    }

    @media (max-width: 1024px) {
        .eq-cards-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }
    }

    @media (max-width: 640px) {
        .eq-cards-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
    }

    .eq-card {
        background: #ffffff;
        border: 1px solid var(--eq-border);
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        position: relative;
        overflow: hidden;
    }

    .eq-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.1);
        border-color: #CBD5E1;
    }

    /* Card Image 4:3 */
    .eq-card-img-wrap {
        width: 100%;
        aspect-ratio: 4 / 3;
        background: #F8FAFC;
        position: relative;
        overflow: hidden;
        border-bottom: 1px solid var(--eq-border);
    }

    .eq-card-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        transition: transform 0.5s ease;
    }

    .eq-card:hover .eq-card-img {
        transform: scale(1.04);
    }

    .eq-card-brand-badge {
        position: absolute;
        top: 0.85rem;
        left: 0.85rem;
        background: #0F172A;
        color: #ffffff;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        padding: 0.3rem 0.65rem;
        border-left: 3px solid var(--eq-primary);
        z-index: 2;
    }

    .eq-card-status-badge {
        position: absolute;
        top: 0.85rem;
        right: 0.85rem;
        background: rgba(16, 185, 129, 0.95);
        color: #ffffff;
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0.25rem 0.6rem;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        z-index: 2;
    }

    .eq-card-body {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .eq-card-cat {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--eq-primary);
        margin-bottom: 0.4rem;
        font-family: var(--font);
    }

    .eq-card-title {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--eq-text);
        line-height: 1.35;
        margin: 0 0 0.5rem;
        font-family: var(--font);
    }

    .eq-card-model {
        display: inline-block;
        background: #F1F5F9;
        color: #475569;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.2rem 0.55rem;
        margin-bottom: 0.85rem;
        font-family: var(--font);
        border: 1px solid #E2E8F0;
    }

    .eq-card-desc {
        font-size: 0.835rem;
        color: var(--eq-muted);
        line-height: 1.6;
        margin: 0 0 1.25rem;
        font-family: var(--font);
        flex-grow: 1;
    }

    .eq-card-footer {
        padding-top: 1rem;
        border-top: 1px solid #F1F5F9;
        margin-top: auto;
    }

    .eq-card-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        background: linear-gradient(135deg, var(--eq-primary) 0%, var(--eq-primary-dark) 100%);
        color: #ffffff !important;
        font-size: 0.8rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        padding: 0.75rem 1rem;
        text-decoration: none !important;
        transition: all 0.25s ease;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);
    }

    .eq-card:hover .eq-card-btn {
        background: linear-gradient(135deg, #EF4444 0%, #B91C1C 100%);
        box-shadow: 0 6px 18px rgba(220, 38, 38, 0.4);
        transform: translateY(-1px);
    }

    /* ── EMPTY STATE ── */
    .eq-empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 4rem 1.5rem;
        background: #F8FAFC;
        border: 1.5px dashed #CBD5E1;
    }

    .eq-empty-state h3 {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--eq-text);
        margin: 0 0 0.5rem;
        font-family: var(--font);
    }

    .eq-empty-state p {
        color: var(--eq-muted);
        font-size: 0.9rem;
        margin: 0 0 1.25rem;
        font-family: var(--font);
    }

    /* ── BOTTOM CTA ── */
    .eq-cta-section {
        background: #0F172A;
        color: #ffffff;
        padding: 4.5rem 1.5rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .eq-cta-inner {
        max-width: 800px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }

    .eq-cta-title {
        font-size: clamp(1.8rem, 3.2vw, 2.6rem);
        font-weight: 800;
        margin: 0 0 1rem;
        line-height: 1.25;
        font-family: var(--font);
    }

    .eq-cta-desc {
        font-size: 1rem;
        color: #94A3B8;
        line-height: 1.7;
        margin: 0 auto 2rem;
        max-width: 650px;
        font-family: var(--font);
    }

    .eq-cta-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: var(--eq-primary);
        color: #ffffff !important;
        font-size: 0.9rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        padding: 0.9rem 2rem;
        text-decoration: none !important;
        transition: all 0.25s ease;
        box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
    }

    .eq-cta-btn:hover {
        background: #EF4444;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(220, 38, 38, 0.5);
    }
</style>

{{-- ── 1. HERO SECTION ── --}}
<section class="eq-hero">
    <div class="eq-hero-inner">
        <nav class="eq-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span class="eq-breadcrumb-sep">/</span>
            <span class="eq-breadcrumb-current">Equipment</span>
        </nav>

        <div class="eq-label">Peralatan Pengujian & Perawatan Mandiri</div>
        <h1 class="eq-title">Peralatan Modern & Terkalibrasi Berkala</h1>
        <p class="eq-intro">
            Kami memiliki perangkat pengujian dan purifikasi milik sendiri yang terkalibrasi secara berkala.
            Kepemilikan mandiri ini memastikan kecepatan respon, efisiensi biaya, dan hasil pengujian yang sangat akurat tanpa perlu menyewa alat dari pihak ketiga.
        </p>

        <div class="eq-disclaimer-pill">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <span>Informasi Transparansi: Seluruh peralatan di bawah ini merupakan fasilitas uji in-house milik PT. Mardika Sarana Engineering dan <strong>tidak untuk diperjualbelikan</strong>.</span>
        </div>
    </div>
</section>

{{-- ── 2. THREE KEY BENEFITS ── --}}
<div class="eq-benefits-row">
    <div class="eq-benefit-card">
        <div class="eq-benefit-icon">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            </svg>
        </div>
        <div>
            <h4 class="eq-benefit-title">100% Milik Sendiri</h4>
            <p class="eq-benefit-desc">Armada alat uji lengkap tanpa sewa, menjamin mobilisasi cepat ke gardu Anda.</p>
        </div>
    </div>

    <div class="eq-benefit-card">
        <div class="eq-benefit-icon">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/><path d="M9 12l2 2 4-4"/>
            </svg>
        </div>
        <div>
            <h4 class="eq-benefit-title">Terkalibrasi Rutin</h4>
            <p class="eq-benefit-desc">Kalibrasi berkala bersertifikat untuk akurasi data uji yang valid dan presisi.</p>
        </div>
    </div>

    <div class="eq-benefit-card">
        <div class="eq-benefit-icon">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
            </svg>
        </div>
        <div>
            <h4 class="eq-benefit-title">Standar Internasional</h4>
            <p class="eq-benefit-desc">Sesuai standar pengujian kelistrikan IEC, IEEE, ANSI, SPLN, dan PUIL.</p>
        </div>
    </div>
</div>

{{-- ── 3. FILTER & SEARCH SECTION ── --}}
<div class="eq-filter-container">
    <form action="{{ route('equipment') }}" method="GET" class="eq-unified-search-box">
        @if(request('category') && request('category') !== 'all')
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        @if(request('brand') && request('brand') !== 'all')
            <input type="hidden" name="brand" value="{{ request('brand') }}">
        @endif
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama alat, merk (Fluke, Megger, Omicron...), atau tipe..." class="eq-search-input">
        <button type="submit" class="eq-search-btn">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <span>Cari Alat</span>
        </button>
    </form>

    {{-- Kategori Filter Pills --}}
    <div style="margin-bottom: 0.85rem;">
        <div style="font-size:0.75rem; font-weight:800; color:#475569; text-transform:uppercase; margin-bottom:0.5rem; letter-spacing:0.06em;">Kategori Pengujian:</div>
        <div class="eq-pills-row">
            <a href="{{ route('equipment', array_merge(request()->except(['category', 'page']), ['category' => 'all'])) }}" class="eq-pill {{ (!request('category') || request('category') === 'all') ? 'is-active' : '' }}">
                Semua Kategori
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('equipment', array_merge(request()->except(['category', 'page']), ['category' => $cat])) }}" class="eq-pill {{ request('category') === $cat ? 'is-active' : '' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Brand Filter Pills (Top Brands) --}}
    @if(count($brands) > 0)
    <div>
        <div style="font-size:0.75rem; font-weight:800; color:#475569; text-transform:uppercase; margin-bottom:0.5rem; letter-spacing:0.06em;">Merk / Brand:</div>
        <div class="eq-pills-row">
            <a href="{{ route('equipment', array_merge(request()->except(['brand', 'page']), ['brand' => 'all'])) }}" class="eq-pill {{ (!request('brand') || request('brand') === 'all') ? 'is-active' : '' }}">
                Semua Merk
            </a>
            @foreach($brands as $br)
                <a href="{{ route('equipment', array_merge(request()->except(['brand', 'page']), ['brand' => $br])) }}" class="eq-pill {{ request('brand') === $br ? 'is-active' : '' }}">
                    {{ $br }}
                </a>
            @endforeach
        </div>
    </div>
    @endif
</div>

{{-- ── 4. CARDS GRID ── --}}
<section class="eq-grid-section">
    <div class="eq-cards-grid">
        @forelse($equipments as $item)
            @php
                $itemImage = !empty($item->image) ? asset($item->image) : asset('images/equipment/machine-12a_Eart_Tester_-_Constant_25ER.webp');
                $waText = "Halo PT. Mardika Sarana Engineering, saya melihat peralatan pengujian {$item->brand} {$item->name} ({$item->model_type}) di website. Saya ingin berkonsultasi mengenai layanan pengujian/treatment trafo menggunakan spesifikasi alat ini.";
                $waLink = "https://wa.me/{$cleanWa}?text=" . urlencode($waText);
            @endphp
            <div class="eq-card">
                <div class="eq-card-img-wrap">
                    @if(!empty($item->brand))
                        <div class="eq-card-brand-badge">{{ $item->brand }}</div>
                    @endif
                    <div class="eq-card-status-badge">
                        <svg width="10" height="10" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/></svg>
                        <span>Milik Sendiri</span>
                    </div>
                    <img src="{{ $itemImage }}" alt="{{ $item->name }} {{ $item->model_type }}" class="eq-card-img" loading="lazy">
                </div>

                <div class="eq-card-body">
                    <div class="eq-card-cat">{{ $item->category ?? 'Testing Equipment' }}</div>
                    <h3 class="eq-card-title">{{ $item->name }}</h3>
                    @if(!empty($item->model_type))
                        <div>
                            <span class="eq-card-model">Tipe: {{ $item->model_type }}</span>
                        </div>
                    @endif
                    <p class="eq-card-desc">
                        {{ $item->description }}
                    </p>

                    <div class="eq-card-footer">
                        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="eq-card-btn">
                            <span>Konsultasi Pengujian</span>
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="eq-empty-state">
                <svg width="48" height="48" fill="none" stroke="#94A3B8" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 1rem;">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <h3>Tidak Ada Peralatan yang Ditemukan</h3>
                <p>Silakan coba kata kunci pencarian lain atau pilih kategori/merk lainnya.</p>
                <a href="{{ route('equipment') }}" class="eq-pill is-active" style="display:inline-block;">Reset Semua Filter</a>
            </div>
        @endforelse
    </div>
</section>

{{-- ── 5. BOTTOM CTA BANNER ── --}}
<section class="eq-cta-section">
    <div class="eq-cta-inner">
        <h2 class="eq-cta-title">Butuh Pengujian & Perawatan Trafo dengan Alat Mandiri?</h2>
        <p class="eq-cta-desc">
            Hindari risiko downtime dengan uji preventif dan predictive maintenance dari teknisi berpengalaman MSE menggunakan perangkat uji terkalibrasi milik sendiri.
        </p>
        <a href="https://wa.me/{{ $cleanWa }}?text={{ urlencode('Halo PT. Mardika Sarana Engineering, saya ingin mengajukan penawaran dan jadwal pengujian trafo di lokasi kami.') }}" target="_blank" rel="noopener" class="eq-cta-btn">
            <span>Hubungi Teknisi Kami (WhatsApp)</span>
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
</section>

@endsection
