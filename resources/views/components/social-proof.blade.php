{{-- ════ CLIENT SOCIAL PROOF SECTION (After About) ════ --}}
@php
    $spClients = [
        [
            'key'       => 'freeport',
            'name'      => 'PT Freeport Indonesia',
            'short'     => 'PT Freeport',
            'year'      => '2024–2025',
            'location'  => 'Smelter Manyar, Kabupaten Gresik',
            'scope'     => 'Purifikasi Oli Trafo & Penarikan Kabel HV',
            'headline'  => 'Dukungan Kelistrikan Proyek Smelter Gresik',
            'value'     => 'Melaksanakan transformer oil purification serta penarikan kabel tegangan tinggi di kompleks Smelter PT Freeport Indonesia Gresik dengan standar keselamatan zero-incident untuk menjaga keandalan suplai daya operasi smelter.',
            'metrics'   => ['Zero Incident K3', 'Smelter Manyar Gresik', 'Purifikasi & SKTT'],
            'logo'      => asset('images/social-proof/logo-freeport.webp'),
            'logo_alt'  => 'Logo PT Freeport Indonesia',
            'is_icon'   => false,
            'photo'     => asset('images/social-proof/photo-freeport.webp'),
            'photo_alt' => 'Pekerjaan penarikan kabel dan kelistrikan PT MSE di Smelter Gresik PT Freeport Indonesia',
            'caption'   => 'Tim teknis PT MSE di area Smelter Manyar, Gresik — standar keselamatan kerja proyek strategis nasional.',
        ],
        [
            'key'       => 'pln',
            'name'      => 'PT PLN (Persero)',
            'short'     => 'PT PLN',
            'year'      => '1982–Kini',
            'location'  => 'Gardu Induk & GITET Seluruh Indonesia',
            'scope'     => 'Konstruksi GI, IBT 500 kV & Uji Lab Trafo',
            'headline'  => 'Mitra Strategis Gardu Induk & Transmisi PLN',
            'value'     => 'Lebih dari 40 tahun dipercaya menangani pembangunan gardu induk, purifikasi oli trafo IBT 500 kV, pengujian relai proteksi, dan komisioning jaringan SKTT 150 kV berstandar ketat PLN & IEC di berbagai region.',
            'metrics'   => ['Hingga 500 kV', 'Standar PLN & IEC', 'Puluhan Unit Wilayah'],
            'logo'      => asset('images/social-proof/logo-pln.webp'),
            'logo_alt'  => 'Logo PT PLN (Persero)',
            'is_icon'   => false,
            'photo'     => asset('images/social-proof/photo-pln.webp'),
            'photo_alt' => 'Pekerjaan jaringan transmisi dan SKTT PT PLN (Persero) oleh tim PT MSE',
            'caption'   => 'Pekerjaan infrastruktur transmisi tegangan tinggi & SKTT untuk keandalan jaringan PT PLN (Persero).',
        ],
        [
            'key'       => 'pltu-bima',
            'name'      => 'PLTU Bima (2×10 MW)',
            'short'     => 'PLTU Bima',
            'year'      => '2026',
            'location'  => 'Asakota, Kota Bima, NTB',
            'scope'     => 'Maintenance Trafo Pembangkit & Heavy Lifting',
            'headline'  => 'Pemeliharaan Trafo Utama Pembangkit Bima',
            'value'     => 'Menangani overhaul dan pemeliharaan transformator unit pembangkit PLTU Bima beserta inspeksi lifting crane 80T secara presisi untuk meminimalkan downtime dan menjaga pasokan listrik regional NTB.',
            'metrics'   => ['Unit PLTU 2×10 MW', 'Heavy Lifting & Overhaul', 'Mobilisasi NTB'],
            'logo'      => null,
            'logo_alt'  => 'Ikon Pembangkit PLTU Bima',
            'is_icon'   => true,
            'photo'     => asset('images/social-proof/photo-pltu-bima.webp'),
            'photo_alt' => 'Pekerjaan maintenance transformator unit pembangkit di PLTU Bima oleh tim PT MSE',
            'caption'   => 'Mobilisasi crane & tim spesialis PT MSE dalam pemeliharaan transformator di area switchyard PLTU Bima.',
        ],
    ];
@endphp

<section id="social-proof" class="mse-sp-section" aria-label="Portofolio Klien Strategis PT Mardika Sarana Engineering">
    <div class="container mse-sp-container">

        {{-- Section Header (Font & Warna selaras dengan section About Us) --}}
        <div class="mse-sp-tophead">
            <div class="mse-sp-head-left">
                <div class="mse-badge">
                    <span class="mse-badge-dot"></span>
                    SOCIAL PROOF &amp; KLIEN STRATEGIS
                </div>
                <h2 class="mse-about-heading mse-sp-heading">
                    Rekam Jejak Nyata di<br>
                    <strong>Proyek Vital Nasional</strong>
                </h2>
            </div>
            <p class="mse-sp-subdesc">
                Klik klien di bawah untuk melihat dokumentasi proyek lapangan dan nilai engineering yang kami berikan bagi sektor pertambangan, utilitas nasional, dan pembangkit listrik.
            </p>
        </div>

        {{-- 3 Client Selector Cards (Logo / Icon + Nama + Scope) --}}
        <div class="mse-sp-tabs" role="tablist" aria-label="Pilih Klien Unggulan">
            @foreach($spClients as $idx => $cl)
                <button
                    type="button"
                    role="tab"
                    id="sp-tab-{{ $cl['key'] }}"
                    aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                    aria-controls="sp-panel-main"
                    data-sp-index="{{ $idx }}"
                    class="mse-sp-tab {{ $idx === 0 ? 'is-active' : '' }}"
                >
                    <span class="mse-sp-tab-media {{ $cl['is_icon'] ? 'is-icon-box' : '' }}">
                        @if(!$cl['is_icon'])
                            <img src="{{ $cl['logo'] }}" alt="{{ $cl['logo_alt'] }}" loading="lazy">
                        @else
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>
                            </svg>
                        @endif
                    </span>
                    <span class="mse-sp-tab-text">
                        <strong class="mse-sp-tab-name-full">{{ $cl['name'] }}</strong>
                        <strong class="mse-sp-tab-name-short">{{ $cl['short'] }}</strong>
                        <span class="mse-sp-tab-loc">{{ $cl['year'] }} · {{ Str::limit($cl['scope'], 32) }}</span>
                    </span>
                    <span class="mse-sp-tab-indicator" aria-hidden="true">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </span>
                </button>
            @endforeach
        </div>

        {{-- Split Showcase Card (Mirip Referensi Image 1 + Gaya & Warna Home MSE) --}}
        <div id="sp-panel-main" class="mse-sp-card" role="tabpanel" aria-live="polite">

            {{-- Left Dark Panel --}}
            <div class="mse-sp-left">
                @foreach($spClients as $idx => $cl)
                    <div class="mse-sp-slide-content {{ $idx === 0 ? 'is-active' : '' }}" data-sp-slide="{{ $idx }}">
                        <div class="mse-sp-brand-bar">
                            <div class="mse-sp-logo-badge {{ $cl['is_icon'] ? 'is-pltu-icon' : '' }}">
                                @if(!$cl['is_icon'])
                                    <img src="{{ $cl['logo'] }}" alt="{{ $cl['logo_alt'] }}" loading="lazy">
                                @else
                                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-label="Ikon Pembangkit Listrik PLTU Bima">
                                        <path d="M2 20h20"/>
                                        <path d="M5 20V9l4 3V9l4 3V5h5l1 15"/>
                                        <path d="M13.5 14.5l2-3h-2.2l1.2-2.5" stroke="#FCA5A5"/>
                                    </svg>
                                @endif
                            </div>
                            <div class="mse-sp-brand-meta">
                                <span class="mse-sp-client-eyebrow">{{ $cl['name'] }}</span>
                                <span class="mse-sp-location-line">
                                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                        <circle cx="12" cy="11" r="3"/>
                                    </svg>
                                    {{ $cl['location'] }}
                                </span>
                            </div>
                        </div>

                        <div class="mse-sp-big-year">{{ $cl['year'] }}</div>
                        <h3 class="mse-sp-project-sub">{{ $cl['headline'] }}</h3>

                        <p class="mse-sp-value-text">{{ $cl['value'] }}</p>

                        <div class="mse-sp-metrics">
                            @foreach($cl['metrics'] as $m)
                                <span class="mse-sp-metric-chip">
                                    <span class="mse-sp-chip-dot"></span>{{ $m }}
                                </span>
                            @endforeach
                        </div>

                        <div class="mse-sp-actions">
                            <button type="button" class="mse-sp-btn-primary" onclick="if(typeof openOrderModal==='function'){openOrderModal('Konsultasi Proyek ({{ $cl['name'] }})');}">
                                <span>Konsultasi Proyek</span>
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/>
                                </svg>
                            </button>
                            <a href="{{ route('projects.index') }}" class="mse-sp-btn-secondary">
                                Lihat Portofolio
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Center Circular Rotating Stamp Badge (Ciri khas Referensi Image 1) --}}
            <button type="button" class="mse-sp-seal" id="sp-next-seal" title="Lihat klien berikutnya" aria-label="Lanjut ke klien berikutnya">
                <svg class="mse-sp-seal-ring" viewBox="0 0 120 120" width="112" height="112" aria-hidden="true">
                    <defs>
                        <path id="mseSpSealPath" d="M 60, 60 m -44, 0 a 44,44 0 1,1 88,0 a 44,44 0 1,1 -88,0" />
                    </defs>
                    <text fill="#0F172A" font-size="10.2" font-weight="800" letter-spacing="2.35" font-family="Montserrat, sans-serif">
                        <textPath href="#mseSpSealPath" startOffset="0%">
                            TRUSTED CLIENT • PT MSE 1982 •
                        </textPath>
                    </text>
                </svg>
                <span class="mse-sp-seal-core">
                    <svg width="20" height="20" fill="none" stroke="#FFFFFF" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                    </svg>
                </span>
            </button>

            {{-- Right Full-Bleed Photo Panel --}}
            <div class="mse-sp-right">
                @foreach($spClients as $idx => $cl)
                    <div class="mse-sp-photo-slide {{ $idx === 0 ? 'is-active' : '' }}" data-sp-photo="{{ $idx }}">
                        <img
                            src="{{ $cl['photo'] }}"
                            alt="{{ $cl['photo_alt'] }}"
                            class="mse-sp-photo-img"
                            loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
                        >
                        <div class="mse-sp-photo-scrim"></div>
                        <div class="mse-sp-photo-caption">
                            <span class="mse-sp-photo-count">0{{ $idx + 1 }} / 0{{ count($spClients) }}</span>
                            <p>{{ $cl['caption'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</section>

<style>
    /* ══ SOCIAL PROOF SECTION (HOME THEME + IMAGE 1 SPLIT) ══ */
    .mse-sp-section {
        background: #FFFFFF;
        padding: 4.5rem 0 5rem;
        position: relative;
        z-index: 2;
        border-top: 1px solid #F1F5F9;
        overflow-x: hidden;
    }

    .mse-sp-section * {
        box-sizing: border-box;
    }

    .mse-sp-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }

    .mse-sp-tophead {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 2rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }

    .mse-sp-heading {
        margin-bottom: 0;
    }

    .mse-sp-subdesc {
        max-width: 440px;
        font-size: 0.92rem;
        line-height: 1.65;
        color: #475569;
        margin: 0;
    }

    /* ── 3 CLIENT SELECTOR TABS ── */
    .mse-sp-tabs {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.875rem;
        margin-bottom: 1.25rem;
    }

    .mse-sp-tab {
        display: flex;
        align-items: center;
        gap: 0.875rem;
        padding: 0.85rem 1rem;
        background: #F8FAFC;
        border: 1.5px solid #E2E8F0;
        border-radius: 14px;
        cursor: pointer;
        text-align: left;
        transition: all 0.25s ease;
        font-family: inherit;
        min-width: 0;
    }

    .mse-sp-tab:hover {
        background: #FFFFFF;
        border-color: #CBD5E1;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -8px rgba(15, 23, 42, 0.12);
    }

    .mse-sp-tab.is-active {
        background: #FFFFFF;
        border-color: #DC2626;
        box-shadow: 0 10px 24px -10px rgba(220, 38, 38, 0.24);
    }

    .mse-sp-tab-media {
        width: 46px;
        height: 46px;
        border-radius: 10px;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 5px;
        flex-shrink: 0;
        overflow: hidden;
    }

    .mse-sp-tab-media img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .mse-sp-tab-media.is-icon-box {
        background: linear-gradient(135deg, #0F172A, #1E293B);
        color: #FFFFFF;
        border-color: #0F172A;
    }

    .mse-sp-tab.is-active .mse-sp-tab-media.is-icon-box {
        background: linear-gradient(135deg, #DC2626, #991B1B);
        border-color: #DC2626;
    }

    .mse-sp-tab-text {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
        flex: 1;
    }

    .mse-sp-tab-name-full {
        font-size: 0.9rem;
        font-weight: 700;
        color: #0F172A;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .mse-sp-tab-name-short {
        display: none;
        font-size: 0.78rem;
        font-weight: 700;
        color: #0F172A;
    }

    .mse-sp-tab-loc {
        font-size: 0.74rem;
        color: #64748B;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .mse-sp-tab-indicator {
        color: #94A3B8;
        flex-shrink: 0;
        transition: transform 0.2s ease, color 0.2s ease;
    }

    .mse-sp-tab.is-active .mse-sp-tab-indicator {
        color: #DC2626;
        transform: translateX(2px);
    }

    /* ── SPLIT CARD (IMAGE 1 STRUCTURE + MSE HOME PALETTE) ── */
    .mse-sp-card {
        position: relative;
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-radius: 22px;
        overflow: hidden;
        background: #0F172A;
        box-shadow: 0 24px 60px -15px rgba(15, 23, 42, 0.24);
        min-height: 470px;
        border: 1px solid rgba(15, 23, 42, 0.08);
    }

    .mse-sp-left {
        background: radial-gradient(circle at top left, rgba(220, 38, 38, 0.14), transparent 52%),
                    linear-gradient(145deg, #0F172A 0%, #161E2E 100%);
        padding: 3rem 4rem 3rem 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        z-index: 2;
    }

    .mse-sp-slide-content {
        display: none;
        animation: mseSpFadeIn 0.35s ease;
    }

    .mse-sp-slide-content.is-active {
        display: block;
    }

    @keyframes mseSpFadeIn {
        from { opacity: 0; transform: translateY(6px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .mse-sp-brand-bar {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .mse-sp-logo-badge {
        width: 72px;
        height: 54px;
        background: #FFFFFF;
        border-radius: 12px;
        padding: 6px 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
    }

    .mse-sp-logo-badge img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .mse-sp-logo-badge.is-pltu-icon {
        width: 56px;
        height: 54px;
        background: linear-gradient(135deg, #DC2626 0%, #991B1B 100%);
        border: 1px solid rgba(255, 255, 255, 0.22);
    }

    .mse-sp-brand-meta {
        display: flex;
        flex-direction: column;
        gap: 3px;
        min-width: 0;
    }

    .mse-sp-client-eyebrow {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #F87171;
    }

    .mse-sp-location-line {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.82rem;
        color: #94A3B8;
        font-weight: 500;
    }

    .mse-sp-big-year {
        font-size: clamp(2rem, 3.2vw, 2.75rem);
        font-weight: 300;
        letter-spacing: -0.03em;
        color: #FFFFFF;
        line-height: 1.05;
        margin-bottom: 0.35rem;
    }

    .mse-sp-project-sub {
        font-size: clamp(1rem, 1.4vw, 1.15rem);
        font-weight: 700;
        color: #F8FAFC;
        margin: 0 0 1rem;
        line-height: 1.35;
    }

    .mse-sp-value-text {
        font-size: 0.93rem;
        line-height: 1.7;
        color: #CBD5E1;
        margin: 0 0 1.25rem;
        max-width: 470px;
    }

    .mse-sp-metrics {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1.75rem;
    }

    .mse-sp-metric-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0.35rem 0.75rem;
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 100px;
        font-size: 0.75rem;
        font-weight: 600;
        color: #E2E8F0;
    }

    .mse-sp-chip-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #DC2626;
        flex-shrink: 0;
    }

    .mse-sp-actions {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .mse-sp-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0.78rem 1.4rem;
        background: #DC2626;
        color: #FFFFFF;
        border: none;
        border-radius: 100px;
        font-family: inherit;
        font-size: 0.86rem;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: 0 8px 20px -6px rgba(220, 38, 38, 0.55);
        min-height: 44px;
    }

    .mse-sp-btn-primary:hover {
        background: #B91C1C;
        transform: translateY(-2px);
    }

    .mse-sp-btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.78rem 1.35rem;
        background: #FFFFFF;
        color: #0F172A;
        border-radius: 10px;
        font-size: 0.86rem;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.2s ease, transform 0.2s ease;
        min-height: 44px;
    }

    .mse-sp-btn-secondary:hover {
        background: #F1F5F9;
        color: #DC2626;
        transform: translateY(-2px);
    }

    /* ── CENTER CIRCULAR BADGE (IMAGE 1 SIGNATURE) ── */
    .mse-sp-seal {
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        z-index: 6;
        width: 108px;
        height: 108px;
        border-radius: 50%;
        background: #FFFFFF;
        border: none;
        padding: 0;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.28);
        transition: transform 0.25s ease;
    }

    .mse-sp-seal:hover {
        transform: translate(-50%, -50%) scale(1.06);
    }

    .mse-sp-seal-ring {
        animation: mseSpSpin 18s linear infinite;
        display: block;
    }

    @keyframes mseSpSpin {
        from { transform: rotate(0deg); }
        to   { transform: rotate(360deg); }
    }

    .mse-sp-seal-core {
        position: absolute;
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: #0F172A;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s ease;
    }

    .mse-sp-seal:hover .mse-sp-seal-core {
        background: #DC2626;
    }

    /* ── RIGHT FULL-BLEED PHOTO PANEL ── */
    .mse-sp-right {
        position: relative;
        min-height: 470px;
        background: #1E293B;
        overflow: hidden;
    }

    .mse-sp-photo-slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.45s ease, visibility 0.45s ease;
    }

    .mse-sp-photo-slide.is-active {
        opacity: 1;
        visibility: visible;
    }

    .mse-sp-photo-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    .mse-sp-photo-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.08) 0%, rgba(15, 23, 42, 0.18) 55%, rgba(15, 23, 42, 0.85) 100%);
        pointer-events: none;
    }

    .mse-sp-photo-caption {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        padding: 1.5rem 2rem 1.5rem 2.75rem;
        color: #FFFFFF;
        z-index: 2;
    }

    .mse-sp-photo-count {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        color: #FFFFFF;
        background: #DC2626;
        padding: 0.2rem 0.6rem;
        border-radius: 100px;
        margin-bottom: 0.45rem;
    }

    .mse-sp-photo-caption p {
        margin: 0;
        font-size: 0.82rem;
        line-height: 1.5;
        color: #E2E8F0;
        max-width: 92%;
    }

    /* ── RESPONSIVE / MOBILE FRIENDLY ── */
    @media (max-width: 991px) {
        .mse-sp-section {
            padding: 3.25rem 0 3.75rem;
        }

        .mse-sp-card {
            grid-template-columns: 1fr;
            min-height: auto;
        }

        .mse-sp-right {
            order: 1;
            min-height: 250px;
            height: 250px;
        }

        .mse-sp-left {
            order: 2;
            padding: 2rem 1.5rem 2.25rem;
        }

        .mse-sp-seal {
            width: 78px;
            height: 78px;
            top: 211px;
            left: auto;
            right: 16px;
            transform: none;
        }

        .mse-sp-seal:hover {
            transform: scale(1.05);
        }

        .mse-sp-seal-ring {
            width: 78px;
            height: 78px;
        }

        .mse-sp-seal-core {
            width: 34px;
            height: 34px;
        }

        .mse-sp-seal-core svg {
            width: 15px;
            height: 15px;
        }

        .mse-sp-photo-caption {
            padding: 1rem 5.5rem 1rem 1.25rem;
        }
    }

    @media (max-width: 640px) {
        .mse-sp-container {
            padding: 0 1rem;
        }

        .mse-sp-tophead {
            gap: 0.75rem;
            margin-bottom: 1.25rem;
        }

        .mse-sp-tabs {
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .mse-sp-tab {
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 0.65rem 0.4rem;
            gap: 0.45rem;
            border-radius: 12px;
        }

        .mse-sp-tab-media {
            width: 40px;
            height: 40px;
            border-radius: 9px;
        }

        .mse-sp-tab-name-full,
        .mse-sp-tab-loc,
        .mse-sp-tab-indicator {
            display: none;
        }

        .mse-sp-tab-name-short {
            display: block;
            line-height: 1.2;
        }

        .mse-sp-card {
            border-radius: 16px;
        }

        .mse-sp-right {
            min-height: 220px;
            height: 220px;
        }

        .mse-sp-seal {
            width: 68px;
            height: 68px;
            top: 186px;
            right: 12px;
        }

        .mse-sp-seal-ring {
            width: 68px;
            height: 68px;
        }

        .mse-sp-seal-core {
            width: 30px;
            height: 30px;
        }

        .mse-sp-left {
            padding: 1.65rem 1.15rem 1.75rem;
        }

        .mse-sp-brand-bar {
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .mse-sp-logo-badge {
            width: 58px;
            height: 44px;
            border-radius: 10px;
        }

        .mse-sp-logo-badge.is-pltu-icon {
            width: 46px;
            height: 44px;
        }

        .mse-sp-big-year {
            font-size: 1.65rem;
        }

        .mse-sp-value-text {
            font-size: 0.87rem;
            margin-bottom: 1rem;
        }

        .mse-sp-actions {
            width: 100%;
        }

        .mse-sp-btn-primary,
        .mse-sp-btn-secondary {
            flex: 1 1 auto;
            font-size: 0.82rem;
            padding: 0.72rem 1rem;
        }
    }
</style>

<script>
    (function () {
        var section = document.getElementById('social-proof');
        if (!section) return;

        var tabs = Array.prototype.slice.call(section.querySelectorAll('.mse-sp-tab'));
        var slides = Array.prototype.slice.call(section.querySelectorAll('.mse-sp-slide-content'));
        var photos = Array.prototype.slice.call(section.querySelectorAll('.mse-sp-photo-slide'));
        var sealBtn = document.getElementById('sp-next-seal');
        var currentIndex = 0;
        var autoTimer = null;

        function setActive(index) {
            if (!tabs.length) return;
            currentIndex = (index + tabs.length) % tabs.length;

            tabs.forEach(function (tab, i) {
                var active = i === currentIndex;
                tab.classList.toggle('is-active', active);
                tab.setAttribute('aria-selected', active ? 'true' : 'false');
            });

            slides.forEach(function (sl, i) {
                sl.classList.toggle('is-active', i === currentIndex);
            });

            photos.forEach(function (ph, i) {
                ph.classList.toggle('is-active', i === currentIndex);
            });
        }

        function startAuto() {
            stopAuto();
            autoTimer = setInterval(function () {
                setActive(currentIndex + 1);
            }, 6500);
        }

        function stopAuto() {
            if (autoTimer) {
                clearInterval(autoTimer);
                autoTimer = null;
            }
        }

        tabs.forEach(function (tab, i) {
            tab.addEventListener('click', function () {
                setActive(i);
                startAuto();
            });
        });

        if (sealBtn) {
            sealBtn.addEventListener('click', function () {
                setActive(currentIndex + 1);
                startAuto();
            });
        }

        section.addEventListener('mouseenter', stopAuto);
        section.addEventListener('mouseleave', startAuto);
        startAuto();
    })();
</script>
