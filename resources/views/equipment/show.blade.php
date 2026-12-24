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

    body { background: var(--c-bg); font-family: var(--font); color: var(--c-text); font-weight: 400; }

    .eqd-hero {
        background: #0F172A;
        color: #FFFFFF;
        padding: 8.25rem 1.5rem 3.5rem;
        border-bottom: 3px solid var(--c-red);
    }
    .eqd-inner { max-width: 1100px; margin: 0 auto; }
    .eqd-crumb {
        display: flex; align-items: center; flex-wrap: wrap; gap: 0.5rem;
        font-size: 0.78rem; color: rgba(255,255,255,0.72); margin-bottom: 1.25rem;
    }
    .eqd-crumb a { color: rgba(255,255,255,0.78); text-decoration: none; }
    .eqd-crumb a:hover { color: #FFFFFF; }
    .eqd-badge {
        display: inline-block; background: var(--c-red); color: #FFFFFF;
        font-size: 0.72rem; font-weight: 600; text-transform: uppercase;
        letter-spacing: 0.08em; padding: 0.35rem 0.85rem; margin-bottom: 0.9rem;
    }
    .eqd-h1 {
        font-size: clamp(1.5rem, 3vw, 2.3rem); font-weight: 600;
        letter-spacing: -0.02em; line-height: 1.25; margin: 0 0 0.85rem; color: #FFFFFF;
    }
    .eqd-lead { font-size: 0.98rem; color: rgba(255,255,255,0.84); line-height: 1.7; max-width: 740px; margin: 0; }

    .eqd-body { max-width: 1100px; margin: 0 auto; padding: 3.25rem 1.5rem; box-sizing: border-box; }
    .eqd-body *, .eqd-body *::before, .eqd-body *::after { box-sizing: border-box; }

    .eqd-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
        gap: 2.25rem;
        align-items: start;
    }
    .eqd-photo-box {
        border: 1px solid var(--c-border);
        border-top: 3px solid var(--c-red);
        background: var(--c-surface);
        overflow: hidden;
    }
    .eqd-photo-box img {
        width: 100%; aspect-ratio: 3 / 2; object-fit: cover; display: block;
    }

    .eqd-dl { background: #FFFFFF; border: 1px solid var(--c-border); margin: 0 0 1.5rem; }
    .eqd-dl-row {
        display: grid; grid-template-columns: 145px minmax(0, 1fr);
        border-bottom: 1px solid var(--c-border);
    }
    .eqd-dl-row:last-child { border-bottom: none; }
    .eqd-dl dt {
        background: var(--c-surface); padding: 0.9rem 1rem;
        font-size: 0.76rem; font-weight: 600; text-transform: uppercase;
        letter-spacing: 0.06em; color: var(--c-muted);
    }
    .eqd-dl dd {
        padding: 0.9rem 1rem; margin: 0; font-size: 0.92rem; font-weight: 500;
        color: var(--c-text); overflow-wrap: anywhere;
    }

    .eqd-rel-wrap { max-width: 1100px; margin: 0 auto; padding: 3.25rem 1.5rem 4.25rem; box-sizing: border-box; }
    .eqd-rel-grid {
        display: grid; grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1.25rem; margin-top: 1.25rem;
    }
    .eqd-rel-card {
        background: #FFFFFF; border: 1px solid var(--c-border); border-top: 2px solid var(--c-red);
        text-decoration: none !important; color: inherit; display: flex; flex-direction: column; min-width: 0;
        transition: transform 0.25s, box-shadow 0.25s;
    }
    .eqd-rel-card:hover { transform: translateY(-4px); box-shadow: 0 10px 20px rgba(15,23,42,0.06); }
    .eqd-rel-card img { width: 100%; aspect-ratio: 3 / 2; object-fit: cover; display: block; }

    .eqd-cta-band { background: #000000; color: #FFFFFF; width: 100%; padding: 3.5rem 1.5rem; box-sizing: border-box; }
    .eqd-cta-inner { max-width: 1100px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 2rem; }
    .eqd-cta-title { font-size: clamp(1.4rem, 2.6vw, 2rem); font-weight: 400; letter-spacing: -0.02em; color: #FFFFFF; margin: 0 0 0.5rem; }
    .eqd-cta-title strong { font-weight: 700; }
    .eqd-cta-desc { font-size: 0.94rem; color: #A1A1AA; margin: 0; line-height: 1.65; }
    .eqd-btn-cta {
        display: inline-flex; align-items: center; justify-content: space-between; gap: 1rem;
        background: var(--c-red); color: #FFFFFF; border: none; padding: 0.45rem 0.45rem 0.45rem 1.35rem;
        font-family: var(--font); font-size: 0.78rem; font-weight: 600; letter-spacing: 0.08em;
        text-transform: uppercase; white-space: nowrap; cursor: pointer; flex-shrink: 0;
    }
    .eqd-btn-cta:hover { background: #B91C1C; }
    .eqd-btn-cta-icon {
        width: 34px; height: 34px; background: #FFFFFF; color: var(--c-red);
        display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
    }

    @media (max-width: 960px) {
        .eqd-grid { grid-template-columns: minmax(0, 1fr); }
        .eqd-rel-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .eqd-cta-inner { flex-direction: column; align-items: flex-start; gap: 1.35rem; }
    }
    @media (max-width: 640px) {
        .eqd-hero { padding: 6.5rem 1rem 2.75rem; }
        .eqd-body, .eqd-rel-wrap { padding: 2.25rem 1rem 3rem; }
        .eqd-dl-row { grid-template-columns: minmax(0, 1fr); }
        .eqd-dl dt { padding-bottom: 0.3rem; }
        .eqd-rel-grid { grid-template-columns: minmax(0, 1fr); }
        .eqd-cta-band { padding: 2.5rem 1rem; }
        .eqd-btn-cta { width: 100%; max-width: 100%; white-space: normal; text-align: left; }
    }
</style>

<section class="eqd-hero">
    <div class="eqd-inner">
        <nav class="eqd-crumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>/</span>
            <a href="{{ route('equipment') }}">Peralatan</a>
            <span>/</span>
            <span style="color:#FFFFFF;font-weight:500;">{{ $equipment->name }}</span>
        </nav>

        <span class="eqd-badge">{{ $equipment->category }}</span>
        <h1 class="eqd-h1">{{ $equipment->name }}</h1>
        @if($equipment->description)
            <p class="eqd-lead">{{ $equipment->description }}</p>
        @endif
    </div>
</section>

<div class="eqd-body">
    <div class="eqd-grid">
        @if(!empty($equipment->image))
            <div class="eqd-photo-box">
                <img src="{{ $imgUrl }}" alt="{{ $equipment->name }}" width="720" height="480">
            </div>
        @endif

        <div style="{{ empty($equipment->image) ? 'grid-column: 1 / -1;' : '' }}">
            <dl class="eqd-dl">
                <div class="eqd-dl-row"><dt>Nama Alat</dt><dd>{{ $equipment->name }}</dd></div>
                <div class="eqd-dl-row"><dt>Jenis / Kategori</dt><dd style="color:var(--c-red);">{{ $equipment->category }}</dd></div>
                @if(!empty($equipment->brand))
                    <div class="eqd-dl-row"><dt>Merek</dt><dd>{{ $equipment->brand }}</dd></div>
                @endif
                @if(!empty($equipment->model_type))
                    <div class="eqd-dl-row"><dt>Tipe / Model</dt><dd>{{ $equipment->model_type }}</dd></div>
                @endif
                @if(!empty($equipment->specs))
                    <div class="eqd-dl-row"><dt>Kemampuan</dt><dd>{{ $equipment->specs }}</dd></div>
                @endif
                <div class="eqd-dl-row"><dt>Kalibrasi</dt><dd style="color:#059669;">{{ $equipment->calibration_status ?: 'Terkalibrasi Berkala' }}</dd></div>
                <div class="eqd-dl-row"><dt>Kepemilikan</dt><dd>{{ $equipment->ownership ?: 'Milik Sendiri (PT. Mardika Sarana Engineering)' }}</dd></div>
            </dl>

            <a href="{{ route('equipment', ['category' => $equipment->category]) }}" style="display:inline-flex;align-items:center;gap:0.45rem;font-size:0.85rem;font-weight:600;color:#0F172A;text-decoration:none;border:1px solid #CBD5E1;padding:0.7rem 1.15rem;">
                &larr; Lihat Semua {{ $equipment->category }}
            </a>
        </div>
    </div>
</div>

<section class="eqd-cta-band" aria-label="Konsultasi Teknis Peralatan">
    <div class="eqd-cta-inner">
        <div>
            <h2 class="eqd-cta-title">Butuh pengujian atau pekerjaan <strong>menggunakan alat ini?</strong></h2>
            <p class="eqd-cta-desc">Hubungi tim engineer MSE untuk jadwal inspeksi lapangan, maintenance trafo, atau pengujian proteksi di fasilitas Anda.</p>
        </div>
        <button type="button" onclick="openOrderModal('Peralatan: ' + {{ json_encode($equipment->name) }})" class="eqd-btn-cta">
            <span>KONSULTASI VIA WHATSAPP</span>
            <span class="eqd-btn-cta-icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="square" stroke-linejoin="miter">
                    <path d="M7 17L17 7M9 7h8v8"/>
                </svg>
            </span>
        </button>
    </div>
</section>

@if($related->count())
    <div class="eqd-rel-wrap">
        <h2 style="font-size:clamp(1.3rem,2.4vw,1.75rem);font-weight:400;letter-spacing:-0.02em;margin:0;">Peralatan <strong style="font-weight:700;">Terkait</strong></h2>
        <div class="eqd-rel-grid">
            @foreach($related as $rel)
                @php
                    $rRaw = trim((string) ($rel->image ?? ''));
                    $rSrc = str_starts_with($rRaw, 'http')
                        ? $rRaw
                        : asset((str_starts_with($rRaw, 'images/') || str_starts_with($rRaw, 'storage/')) ? $rRaw : 'storage/' . ltrim($rRaw, '/'));
                @endphp
                <a href="{{ route('equipment.show', $rel->slug) }}" class="eqd-rel-card">
                    <img src="{{ $rSrc }}" alt="{{ $rel->name }}" width="720" height="480" loading="lazy">
                    <div style="padding:1.1rem 1.2rem;">
                        <div style="font-size:0.8rem;font-weight:600;color:#DC2626;margin-bottom:0.35rem;">{{ $rel->category }}</div>
                        <div style="font-size:0.95rem;font-weight:600;color:#0F172A;line-height:1.4;">{{ $rel->name }}</div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endif

@endsection
