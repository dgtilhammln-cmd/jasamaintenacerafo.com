{{-- ════ CLIENT SOCIAL PROOF SECTION (After About — Clean Light Corporate Editorial Style) ════ --}}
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
            'value'     => 'Melaksanakan transformer oil purification dan penarikan kabel tegangan tinggi di kompleks Smelter PT Freeport Indonesia Gresik dengan standar keselamatan zero-incident demi menjaga kontinuitas suplai daya smelter.',
            'meta'      => 'Zero Incident K3 · Smelter Manyar · Purifikasi & SKTT',
            'logo'      => asset('images/social-proof/logo-freeport.webp'),
            'logo_alt'  => 'Logo PT Freeport Indonesia',
            'is_icon'   => false,
            'photo'     => asset('images/social-proof/photo-freeport.webp'),
            'photo_alt' => 'Pekerjaan penarikan kabel dan kelistrikan PT MSE di Smelter Gresik PT Freeport Indonesia',
            'caption'   => 'Tim teknis PT MSE di kompleks Smelter Manyar, Gresik — eksekusi kelistrikan berstandar keselamatan tinggi.',
        ],
        [
            'key'       => 'pln',
            'name'      => 'PT PLN (Persero)',
            'short'     => 'PT PLN',
            'year'      => '1982–Kini',
            'location'  => 'Gardu Induk & GITET Seluruh Indonesia',
            'scope'     => 'Konstruksi GI, IBT 500 kV & Uji Lab Trafo',
            'headline'  => 'Mitra Strategis Gardu Induk & Transmisi PLN',
            'value'     => 'Lebih dari 40 tahun dipercaya menangani pembangunan gardu induk, purifikasi oli trafo IBT 500 kV, pengujian relai proteksi, dan komisioning SKTT 150 kV sesuai standar ketat PLN & IEC di berbagai region.',
            'meta'      => 'Tegangan Hingga 500 kV · Standar PLN & IEC · Skala Nasional',
            'logo'      => asset('images/social-proof/logo-pln.webp'),
            'logo_alt'  => 'Logo PT PLN (Persero)',
            'is_icon'   => false,
            'photo'     => asset('images/social-proof/photo-pln.webp'),
            'photo_alt' => 'Pekerjaan jaringan transmisi dan SKTT PT PLN (Persero) oleh tim PT MSE',
            'caption'   => 'Pekerjaan infrastruktur transmisi tegangan tinggi & SKTT untuk keandalan sistem PT PLN (Persero).',
        ],
        [
            'key'       => 'pltu-bima',
            'name'      => 'PLTU Bima (2×10 MW)',
            'short'     => 'PLTU Bima',
            'year'      => '2026',
            'location'  => 'Asakota, Kota Bima, NTB',
            'scope'     => 'Maintenance Trafo Pembangkit & Heavy Lifting',
            'headline'  => 'Pemeliharaan Trafo Utama Pembangkit Bima',
            'value'     => 'Menangani overhaul dan pemeliharaan transformator unit pembangkit PLTU Bima beserta inspeksi lifting crane 80T secara presisi untuk menekan downtime pembangkit dan menjaga pasokan listrik NTB.',
            'meta'      => 'Unit Pembangkit 2×10 MW · Heavy Lifting 80T · Area NTB',
            'logo'      => null,
            'logo_alt'  => 'Ikon Pembangkit PLTU Bima',
            'is_icon'   => true,
            'photo'     => asset('images/social-proof/photo-pltu-bima.webp'),
            'photo_alt' => 'Pekerjaan maintenance transformator unit pembangkit di PLTU Bima oleh tim PT MSE',
            'caption'   => 'Mobilisasi crane & tim spesialis PT MSE dalam pemeliharaan transformator di switchyard PLTU Bima.',
        ],
    ];
@endphp

<section id="social-proof" class="mse-sp-section" aria-label="Portofolio Klien Strategis PT Mardika Sarana Engineering">
    <div class="container mse-sp-container">

        {{-- Section Header (Selaras 100% dengan section About Us) --}}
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
                Pilih salah satu klien di bawah untuk melihat dokumentasi lapangan dan kontribusi teknis yang telah kami berikan.
            </p>
        </div>

        {{-- 3 Client Selector Tabs (Logo / Icon + Nama + Scope) --}}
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
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>
                            </svg>
                        @endif
                    </span>
                    <span class="mse-sp-tab-text">
                        <strong class="mse-sp-tab-name-full">{{ $cl['name'] }}</strong>
                        <strong class="mse-sp-tab-name-short">{{ $cl['short'] }}</strong>
                        <span class="mse-sp-tab-loc">{{ $cl['year'] }} · {{ Str::limit($cl['scope'], 32) }}</span>
                    </span>
                </button>
            @endforeach
        </div>

        {{-- Split Showcase Card (Architectural Light Theme + Image 1 Split Layout) --}}
        <div id="sp-panel-main" class="mse-sp-card" role="tabpanel" aria-live="polite">

            {{-- Left Clean Editorial Panel --}}
            <div class="mse-sp-left">
                @foreach($spClients as $idx => $cl)
                    <div class="mse-sp-slide-content {{ $idx === 0 ? 'is-active' : '' }}" data-sp-slide="{{ $idx }}">
                        <div class="mse-sp-brand-bar">
                            <div class="mse-sp-logo-badge {{ $cl['is_icon'] ? 'is-pltu-icon' : '' }}">
                                @if(!$cl['is_icon'])
                                    <img src="{{ $cl['logo'] }}" alt="{{ $cl['logo_alt'] }}" loading="lazy">
                                @else
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-label="Ikon Pembangkit Listrik PLTU Bima">
                                        <path d="M2 20h20"/>
                                        <path d="M5 20V9l4 3V9l4 3V5h5l1 15"/>
                                        <path d="M13.5 14.5l2-3h-2.2l1.2-2.5" stroke="#FECACA"/>
                                    </svg>
                                @endif
                            </div>
                            <div class="mse-sp-brand-meta">
                                <span class="mse-sp-client-eyebrow">{{ $cl['name'] }}</span>
                                <span class="mse-sp-location-line">{{ $cl['location'] }}</span>
                            </div>
                        </div>

                        <div class="mse-sp-big-year">{{ $cl['year'] }}</div>
                        <h3 class="mse-sp-project-sub">{{ $cl['headline'] }}</h3>

                        <p class="mse-sp-value-text">{{ $cl['value'] }}</p>

                        <div class="mse-sp-meta-line">
                            <span>{{ $cl['meta'] }}</span>
                        </div>

                        <div class="mse-sp-actions">
                            <button type="button" class="mse-sp-btn-primary" onclick="if(typeof openOrderModal==='function'){openOrderModal('Konsultasi Proyek ({{ $cl['name'] }})');}">
                                Konsultasi Proyek
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                                </svg>
                            </button>
                            <a href="{{ route('projects.index') }}" class="mse-sp-btn-secondary">
                                Lihat Portofolio
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Center Circular Rotating Stamp Badge (Signature Detail Image 1) --}}
            <button type="button" class="mse-sp-seal" id="sp-next-seal" title="Lihat klien berikutnya" aria-label="Lanjut ke klien berikutnya">
                <svg class="mse-sp-seal-ring" viewBox="0 0 120 120" width="108" height="108" aria-hidden="true">
                    <defs>
                        <path id="mseSpSealPath" d="M 60, 60 m -43, 0 a 43,43 0 1,1 86,0 a 43,43 0 1,1 -86,0" />
                    </defs>
                    <text fill="#0F172A" font-size="8.6" font-weight="800" letter-spacing="1.65" font-family="Montserrat, sans-serif">
                        <textPath href="#mseSpSealPath" startOffset="0%" textLength="264">
                            • TRUSTED CLIENT • PT MSE SEJAK 1982&nbsp;
                        </textPath>
                    </text>
                </svg>
                <span class="mse-sp-seal-core">
                    <svg width="18" height="18" fill="none" stroke="#FFFFFF" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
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

        {{-- Elegant Executive Closing Strip (Mereka sudah, giliran fasilitas Anda kapan?) --}}
        <div class="mse-sp-cta-bar">
            <div class="mse-sp-cta-copy">
                <p class="mse-sp-cta-eyebrow">STANDAR YANG SAMA UNTUK ASET ANDA</p>
                <h3 class="mse-sp-cta-title">
                    Mereka telah mempercayakan keandalan sistem kelistrikannya bersama kami — <span>kapan giliran fasilitas Anda?</span>
                </h3>
                <p class="mse-sp-cta-desc">
                    Konsultasikan kebutuhan audit trafo, purifikasi oli online, maupun komisioning gardu listrik bersama tim engineer bersertifikat PT MSE.
                </p>
            </div>
            <div class="mse-sp-cta-action">
                <button type="button" class="mse-sp-cta-btn" onclick="if(typeof openOrderModal==='function'){openOrderModal('Jadwalkan Konsultasi Fasilitas');}">
                    Jadwalkan Konsultasi
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                    </svg>
                </button>
            </div>
        </div>

    </div>
</section>

<style>
    /* ══ SOCIAL PROOF SECTION (LIGHT CORPORATE EDITORIAL) ══ */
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
        max-width: 430px;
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
        border: 1px solid #E2E8F0;
        border-radius: 10px;
        cursor: pointer;
        text-align: left;
        transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        font-family: inherit;
        min-width: 0;
    }

    .mse-sp-tab:hover {
        background: #FFFFFF;
        border-color: #CBD5E1;
    }

    .mse-sp-tab.is-active {
        background: #FFFFFF;
        border-color: #DC2626;
        box-shadow: 0 4px 14px -4px rgba(15, 23, 42, 0.08);
    }

    .mse-sp-tab-media {
        width: 46px;
        height: 46px;
        border-radius: 8px;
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
        background: #0F172A;
        color: #FFFFFF;
        border-color: #0F172A;
    }

    .mse-sp-tab.is-active .mse-sp-tab-media.is-icon-box {
        background: #DC2626;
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

    /* ── SPLIT CARD (CLEAN LIGHT ARCHITECTURAL PANEL + PHOTO) ── */
    .mse-sp-card {
        position: relative;
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-radius: 14px;
        overflow: hidden;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        box-shadow: 0 18px 44px -20px rgba(15, 23, 42, 0.14);
        min-height: 460px;
    }

    .mse-sp-left {
        background: #F8FAFC;
        padding: 3rem 4rem 3rem 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        z-index: 2;
    }

    .mse-sp-slide-content {
        display: none;
        animation: mseSpFadeIn 0.3s ease;
    }

    .mse-sp-slide-content.is-active {
        display: block;
    }

    @keyframes mseSpFadeIn {
        from { opacity: 0; transform: translateY(4px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .mse-sp-brand-bar {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        margin-bottom: 1.5rem;
    }

    .mse-sp-logo-badge {
        width: 70px;
        height: 52px;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        padding: 6px 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .mse-sp-logo-badge img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .mse-sp-logo-badge.is-pltu-icon {
        width: 54px;
        height: 52px;
        background: #DC2626;
        border-color: #DC2626;
    }

    .mse-sp-brand-meta {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }

    .mse-sp-client-eyebrow {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #DC2626;
    }

    .mse-sp-location-line {
        font-size: 0.82rem;
        color: #64748B;
        font-weight: 500;
    }

    .mse-sp-big-year {
        font-size: clamp(2rem, 3vw, 2.65rem);
        font-weight: 300;
        letter-spacing: -0.03em;
        color: #0F172A;
        line-height: 1.08;
        margin-bottom: 0.35rem;
    }

    .mse-sp-project-sub {
        font-size: clamp(1rem, 1.35vw, 1.15rem);
        font-weight: 700;
        color: #0F172A;
        margin: 0 0 0.9rem;
        line-height: 1.35;
    }

    .mse-sp-value-text {
        font-size: 0.93rem;
        line-height: 1.72;
        color: #475569;
        margin: 0 0 1.25rem;
        max-width: 470px;
    }

    .mse-sp-meta-line {
        font-size: 0.78rem;
        font-weight: 600;
        color: #334155;
        padding-top: 0.85rem;
        border-top: 1px solid #E2E8F0;
        margin-bottom: 1.5rem;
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
        border: 1px solid #DC2626;
        border-radius: 6px;
        font-family: inherit;
        font-size: 0.85rem;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        min-height: 44px;
    }

    .mse-sp-btn-primary:hover {
        background: #B91C1C;
        border-color: #B91C1C;
        transform: translateY(-1px);
    }

    .mse-sp-btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.78rem 1.35rem;
        background: #FFFFFF;
        color: #0F172A;
        border: 1px solid #CBD5E1;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 700;
        text-decoration: none;
        transition: border-color 0.2s ease, color 0.2s ease;
        min-height: 44px;
    }

    .mse-sp-btn-secondary:hover {
        border-color: #0F172A;
        color: #DC2626;
    }

    /* ── CENTER CIRCULAR STAMP BADGE ── */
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
        border: 1px solid #E2E8F0;
        padding: 0;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.16);
        transition: transform 0.2s ease;
    }

    .mse-sp-seal:hover {
        transform: translate(-50%, -50%) scale(1.05);
    }

    .mse-sp-seal-ring {
        animation: mseSpSpin 20s linear infinite;
        display: block;
    }

    @keyframes mseSpSpin {
        from { transform: rotate(0deg); }
        to   { transform: rotate(360deg); }
    }

    .mse-sp-seal-core {
        position: absolute;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #0F172A;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.2s ease;
    }

    .mse-sp-seal:hover .mse-sp-seal-core {
        background: #DC2626;
    }

    /* ── RIGHT FULL-BLEED PHOTO PANEL ── */
    .mse-sp-right {
        position: relative;
        min-height: 460px;
        background: #E2E8F0;
        overflow: hidden;
    }

    .mse-sp-photo-slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.4s ease, visibility 0.4s ease;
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
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.04) 0%, rgba(15, 23, 42, 0.12) 55%, rgba(15, 23, 42, 0.78) 100%);
        pointer-events: none;
    }

    .mse-sp-photo-caption {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        padding: 1.4rem 1.75rem 1.4rem 2.75rem;
        color: #FFFFFF;
        z-index: 2;
    }

    .mse-sp-photo-count {
        display: inline-block;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        color: #FFFFFF;
        background: #DC2626;
        padding: 0.18rem 0.58rem;
        border-radius: 4px;
        margin-bottom: 0.45rem;
    }

    .mse-sp-photo-caption p {
        margin: 0;
        font-size: 0.82rem;
        line-height: 1.5;
        color: #F8FAFC;
        max-width: 94%;
    }

    /* ── ELEGANT CLOSING CTA BAR ── */
    .mse-sp-cta-bar {
        margin-top: 1.5rem;
        padding: 1.75rem 2rem;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-left: 4px solid #DC2626;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        flex-wrap: wrap;
    }

    .mse-sp-cta-copy {
        flex: 1 1 480px;
        min-width: 0;
    }

    .mse-sp-cta-eyebrow {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #DC2626;
        margin: 0 0 0.35rem;
    }

    .mse-sp-cta-title {
        font-size: clamp(1.05rem, 1.65vw, 1.28rem);
        font-weight: 700;
        color: #0F172A;
        line-height: 1.38;
        margin: 0 0 0.35rem;
    }

    .mse-sp-cta-title span {
        color: #DC2626;
    }

    .mse-sp-cta-desc {
        font-size: 0.875rem;
        line-height: 1.6;
        color: #64748B;
        margin: 0;
    }

    .mse-sp-cta-action {
        flex-shrink: 0;
    }

    .mse-sp-cta-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0.85rem 1.55rem;
        background: #0F172A;
        color: #FFFFFF;
        border: none;
        border-radius: 6px;
        font-family: inherit;
        font-size: 0.875rem;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.2s ease, transform 0.2s ease;
        min-height: 46px;
    }

    .mse-sp-cta-btn:hover {
        background: #DC2626;
        transform: translateY(-1px);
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
            transform: scale(1.04);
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
        }

        .mse-sp-tab-media {
            width: 40px;
            height: 40px;
        }

        .mse-sp-tab-name-full,
        .mse-sp-tab-loc {
            display: none;
        }

        .mse-sp-tab-name-short {
            display: block;
            line-height: 1.2;
        }

        .mse-sp-card {
            border-radius: 12px;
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

        .mse-sp-cta-bar {
            padding: 1.35rem 1.15rem;
            gap: 1rem;
        }

        .mse-sp-cta-action,
        .mse-sp-cta-btn {
            width: 100%;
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
