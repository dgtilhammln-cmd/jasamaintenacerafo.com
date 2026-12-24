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
    }

    .prd-hero {
        position: relative;
        background: #0F172A;
        color: #FFFFFF;
        padding: 8.5rem 1.5rem 4rem;
        border-bottom: 3px solid var(--c-red);
    }
    .prd-hero-inner {
        max-width: 1100px;
        margin: 0 auto;
    }
    .prd-crumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        font-size: 0.78rem;
        color: rgba(255, 255, 255, 0.72);
        margin-bottom: 1.5rem;
    }
    .prd-crumb a { color: rgba(255, 255, 255, 0.78); text-decoration: none; }
    .prd-crumb a:hover { color: #FFFFFF; }
    .prd-badges {
        display: flex;
        gap: 0.6rem;
        flex-wrap: wrap;
        margin-bottom: 1rem;
    }
    .prd-badge-cat {
        background: var(--c-red);
        color: #FFFFFF;
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        padding: 0.35rem 0.85rem;
    }
    .prd-badge-yr {
        background: rgba(255, 255, 255, 0.12);
        color: #FFFFFF;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.35rem 0.85rem;
    }
    .prd-h1 {
        font-size: clamp(1.6rem, 3.2vw, 2.5rem);
        font-weight: 800;
        line-height: 1.25;
        margin: 0 0 1rem;
        color: #FFFFFF;
    }
    .prd-lead {
        font-size: 1rem;
        line-height: 1.7;
        color: rgba(255, 255, 255, 0.84);
        max-width: 780px;
        margin: 0;
    }

    .prd-body {
        max-width: 1100px;
        margin: 0 auto;
        padding: 3.5rem 1.5rem 5rem;
    }
    .prd-grid {
        display: grid;
        grid-template-columns: 1.45fr 1fr;
        gap: 2.25rem;
        align-items: start;
    }
    .prd-box {
        background: var(--c-surface);
        border: 1.5px solid var(--c-border);
        border-left: 4px solid var(--c-red);
        padding: 1.75rem;
        margin-bottom: 1.5rem;
    }
    .prd-sec-title {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--c-text);
        margin: 0 0 1rem;
    }
    .prd-ul {
        list-style: none;
        padding: 0;
        margin: 1rem 0 0;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    .prd-ul li {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        font-size: 0.92rem;
        color: #334155;
        line-height: 1.6;
    }
    .prd-ul svg { color: var(--c-red); flex-shrink: 0; margin-top: 3px; }

    /* Spec Table (<dl>) matching mse.co.id & Home industrial style */
    .prd-dl {
        background: #FFFFFF;
        border: 1.5px solid var(--c-border);
        margin: 0;
    }
    .prd-dl-row {
        display: grid;
        grid-template-columns: 130px 1fr;
        border-bottom: 1px solid var(--c-border);
    }
    .prd-dl-row:last-child { border-bottom: none; }
    .prd-dl dt {
        background: var(--c-surface);
        padding: 0.9rem 1rem;
        font-size: 0.78rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--c-muted);
    }
    .prd-dl dd {
        padding: 0.9rem 1rem;
        margin: 0;
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--c-text);
        word-break: break-word;
    }

    .prd-cta-card {
        background: #0F172A;
        color: #FFFFFF;
        padding: 1.75rem;
        margin-top: 1.5rem;
        border-top: 3px solid var(--c-red);
    }
    .prd-btn-wa {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        width: 100%;
        background: var(--c-red);
        color: #FFFFFF;
        border: none;
        padding: 0.9rem 1.25rem;
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        margin-top: 1rem;
    }
    .prd-btn-wa:hover { background: #B91C1C; }

    .prd-rel-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.25rem;
        margin-top: 1.5rem;
    }
    .prd-rel-card {
        background: #FFFFFF;
        border: 1px solid var(--c-border);
        border-top: 2px solid var(--c-red);
        padding: 1.5rem 1.6rem;
        text-decoration: none !important;
        color: inherit;
        transition: box-shadow 0.25s, transform 0.25s;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 0.75rem;
    }
    .prd-rel-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(15,23,42,0.07); }

    @media (max-width: 900px) {
        .prd-grid { grid-template-columns: 1fr; }
        .prd-rel-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .prd-hero { padding: 6.5rem 1rem 3rem; }
        .prd-body { padding: 2.25rem 1rem 3.5rem; }
        .prd-dl-row { grid-template-columns: 1fr; }
        .prd-dl dt { padding-bottom: 0.35rem; }
        .prd-rel-grid { grid-template-columns: 1fr; }
    }
</style>

<section class="prd-hero">
    <div class="prd-hero-inner">
        <nav class="prd-crumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>/</span>
            <a href="{{ route('projects.index') }}">Proyek</a>
            <span>/</span>
            <span style="color:#FFFFFF;font-weight:600;">{{ Str::limit($project->title, 55) }}</span>
        </nav>

        <div class="prd-badges">
            <span class="prd-badge-cat">{{ $project->category }}</span>
            @if($project->year)
                <span class="prd-badge-yr">Tahun {{ $project->year }}</span>
            @endif
            <span class="prd-badge-yr" style="background:rgba(16,185,129,0.2);color:#6EE7B7;">{{ $project->status ?: 'Selesai' }}</span>
        </div>

        <h1 class="prd-h1">{{ $project->title }}</h1>
        @if($project->description || $project->summary)
            <p class="prd-lead">{{ $project->description ?: $project->summary }}</p>
        @endif
    </div>
</section>

<div class="prd-body">
    <div class="prd-grid">
        <div>
            @if($project->image)
                <div style="margin-bottom:1.5rem;border:1.5px solid var(--c-border);overflow:hidden;">
                    <img src="{{ $project->image_url }}" alt="{{ $project->title }}" style="width:100%;aspect-ratio:16/9;object-fit:cover;display:block;">
                </div>
            @endif

            <div class="prd-box">
                <h2 class="prd-sec-title">Detail &amp; Ruang Lingkup Proyek</h2>
                <p style="font-size:0.95rem;color:#334155;line-height:1.75;margin:0;">
                    {{ $project->summary ?: ($project->description ?: "Proyek {$project->title} — Kategori {$project->category}, klien {$project->client}, lokasi {$project->location}.") }}
                </p>

                <ul class="prd-ul">
                    @foreach($highlights as $hl)
                        <li>
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>{{ $hl }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <a href="{{ route('projects.index', ['category' => $project->category]) }}" style="display:inline-flex;align-items:center;gap:0.45rem;font-size:0.85rem;font-weight:700;color:#0F172A;text-decoration:none;border:1.5px solid #CBD5E1;padding:0.7rem 1.15rem;">
                &larr; Lihat Semua Proyek {{ $project->category }}
            </a>
        </div>

        <aside>
            <dl class="prd-dl">
                @if($project->client)
                    <div class="prd-dl-row"><dt>Klien</dt><dd>{{ $project->client }}</dd></div>
                @endif
                <div class="prd-dl-row"><dt>Kategori</dt><dd>{{ $project->category }}</dd></div>
                @if($project->location)
                    <div class="prd-dl-row"><dt>Lokasi</dt><dd>{{ $project->location }}</dd></div>
                @endif
                @if($project->period)
                    <div class="prd-dl-row"><dt>Periode</dt><dd>{{ $project->period }}</dd></div>
                @elseif($project->year)
                    <div class="prd-dl-row"><dt>Tahun</dt><dd>{{ $project->year }}</dd></div>
                @endif
                <div class="prd-dl-row"><dt>Status</dt><dd style="color:#059669;">{{ $project->status ?: 'Selesai' }}</dd></div>
                <div class="prd-dl-row"><dt>Pelaksana</dt><dd>PT. Mardika Sarana Engineering</dd></div>
            </dl>

            <div class="prd-cta-card">
                <div style="font-size:0.72rem;font-weight:800;letter-spacing:0.1em;text-transform:uppercase;color:#FCA5A5;margin-bottom:0.4rem;">Konsultasi Teknis &amp; Penawaran</div>
                <h3 style="font-size:1.12rem;font-weight:800;margin:0 0 0.6rem;color:#FFFFFF;">Butuh Pekerjaan Serupa di Fasilitas Anda?</h3>
                <p style="font-size:0.85rem;color:#CBD5E1;line-height:1.6;margin:0;">Diskusikan kebutuhan maintenance trafo, uji minyak lab, atau commissioning gardu induk bersama tim engineer MSE.</p>
                <button type="button" onclick="openOrderModal('Proyek: ' + {{ json_encode($project->title) }})" class="prd-btn-wa">
                    Konsultasi via WhatsApp
                </button>
            </div>
        </aside>
    </div>

    @if($related->count())
        <div style="margin-top:4rem;padding-top:3rem;border-top:1px solid var(--c-border);">
            <div style="font-size:0.72rem;font-weight:800;text-transform:uppercase;letter-spacing:0.12em;color:#DC2626;margin-bottom:0.35rem;">Portofolio Terkait</div>
            <h2 style="font-size:1.4rem;font-weight:800;color:#0F172A;margin:0;">Proyek Lainnya</h2>
            <div class="prd-rel-grid">
                @foreach($related as $rel)
                    <a href="{{ route('projects.show', $rel->slug) }}" class="prd-rel-card">
                        <div>
                            <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.84rem;font-weight:700;margin-bottom:0.65rem;">
                                <span style="color:#DC2626;">{{ $rel->category }}</span>
                                @if($rel->year)<span style="color:#475569;">{{ $rel->year }}</span>@endif
                            </div>
                            <div style="font-size:1.02rem;font-weight:800;color:#0F172A;line-height:1.45;">{{ $rel->title }}</div>
                        </div>
                        <div style="font-size:0.84rem;color:#64748B;line-height:1.55;">{{ collect([$rel->client, $rel->location])->filter()->implode(' · ') }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>

@endsection
