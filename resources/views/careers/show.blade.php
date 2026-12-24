@extends('layouts.app')
@section('content')

<style>
    :root { --c-bg:#fff; --c-surface:#F8FAFC; --c-border:#E2E8F0; --c-text:#0F172A; --c-muted:#64748B; --c-red:#DC2626; --font:'Montserrat',sans-serif; }
    body { background: var(--c-bg); font-family: var(--font); color: var(--c-text); }

    .krd-hero {
        background: #0F172A; color: #FFFFFF; padding: 8.5rem 1.5rem 3.5rem;
        border-bottom: 3px solid var(--c-red);
    }
    .krd-inner { max-width: 960px; margin: 0 auto; }
    .krd-crumb { display:flex; align-items:center; flex-wrap:wrap; gap:0.5rem; font-size:0.78rem; color:rgba(255,255,255,0.72); margin-bottom:1.25rem; }
    .krd-crumb a { color:rgba(255,255,255,0.78); text-decoration:none; }
    .krd-crumb a:hover { color:#FFFFFF; }
    .krd-h1 { font-size: clamp(1.65rem, 3.2vw, 2.35rem); font-weight: 600; letter-spacing: -0.02em; margin: 0 0 0.75rem; color: #FFFFFF; }
    .krd-meta { font-size: 0.9rem; color: #FCA5A5; font-weight: 500; margin-bottom: 1rem; }
    .krd-lead { font-size: 1rem; color: rgba(255,255,255,0.86); line-height: 1.7; max-width: 720px; margin: 0; }

    .krd-body { max-width: 960px; width: 100%; box-sizing: border-box; margin: 0 auto; padding: 3.25rem 1.5rem 4.5rem; }
    .krd-body *, .krd-body *::before, .krd-body *::after { box-sizing: border-box; }
    .krd-card { background: var(--c-surface); border: 1.5px solid var(--c-border); border-left: 4px solid var(--c-red); padding: 1.75rem; margin-bottom: 1.5rem; overflow-wrap: anywhere; }
    .krd-card h2 { font-size: 1.15rem; font-weight: 600; color: var(--c-text); margin: 0 0 1rem; }
    .krd-ul { margin: 0; padding-left: 1.25rem; display: flex; flex-direction: column; gap: 0.65rem; font-size: 0.95rem; color: #334155; line-height: 1.65; }

    .krd-btn {
        display: inline-flex; align-items: center; gap: 0.5rem; background: var(--c-red); color: #FFFFFF;
        padding: 0.9rem 1.65rem; font-size: 0.9rem; font-weight: 600; text-decoration: none !important;
        transition: background 0.2s;
    }
    .krd-btn:hover { background: #B91C1C; color: #FFFFFF; }

    .krd-other-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.25rem; margin-top: 1.25rem; }
    .krd-other-card {
        background: #FFFFFF; border: 1px solid var(--c-border); border-top: 2px solid var(--c-red);
        padding: 1.25rem; text-decoration: none !important; color: inherit; display: block;
        min-width: 0; overflow-wrap: anywhere;
    }
    .krd-other-card:hover { box-shadow: 0 10px 20px rgba(15,23,42,0.06); }

    @media (max-width: 768px) { .krd-other-grid { grid-template-columns: minmax(0, 1fr); } }
    @media (max-width: 640px) {
        .krd-hero { padding: 6.5rem 1rem 2.75rem; }
        .krd-body { padding: 2.25rem 1rem 3.5rem; }
    }
</style>

<section class="krd-hero">
    <div class="krd-inner">
        <nav class="krd-crumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>/</span>
            <a href="{{ route('careers.index') }}">Karir</a>
            <span>/</span>
            <span style="color:#FFFFFF;font-weight:600;">{{ $career->title }}</span>
        </nav>

        <h1 class="krd-h1">{{ $career->title }}</h1>
        <div class="krd-meta">{{ $career->location }} @if($career->closing_label) · Ditutup {{ $career->closing_label }} @endif</div>
        @if($career->summary)
            <p class="krd-lead">{{ $career->summary }}</p>
        @endif
    </div>
</section>

<div class="krd-body">
    @if(!empty($career->responsibilities))
        <div class="krd-card">
            <h2>Tugas</h2>
            <ul class="krd-ul">
                @foreach($career->responsibilities as $r)
                    <li>{{ $r }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(!empty($career->requirements))
        <div class="krd-card">
            <h2>Syarat</h2>
            <ul class="krd-ul">
                @foreach($career->requirements as $req)
                    <li>{{ $req }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="background:#FFFFFF;border:1.5px solid var(--c-border);padding:1.5rem 1.75rem;margin-bottom:2.5rem;">
        @php
            $mailTo = $career->apply_email ?: 'office@mse.co.id';
            $subj   = rawurlencode("Lamaran - {$career->title} - Nama Anda");
        @endphp
        <p style="font-size:0.95rem;color:#334155;line-height:1.7;margin:0 0 1.1rem;">
            Kirim CV dalam satu berkas PDF ke <a href="mailto:{{ $mailTo }}?subject={{ $subj }}" style="color:var(--c-red);font-weight:700;">{{ $mailTo }}</a>. MSE tidak memungut biaya apa pun dari pelamar.
        </p>
        <div style="display:flex;gap:0.75rem;flex-wrap:wrap;align-items:center;">
            <a href="mailto:{{ $mailTo }}?subject={{ $subj }}" class="krd-btn">Kirim CV lewat Email</a>
            <a href="{{ route('careers.index') }}" style="padding:0.9rem 1.4rem;border:1.5px solid #CBD5E1;font-size:0.86rem;font-weight:600;color:#0F172A;text-decoration:none;">&larr; Semua Lowongan</a>
        </div>
    </div>

    @if($others->count())
        <div style="padding-top:2rem;border-top:1px solid var(--c-border);">
            <h2 style="font-size:1.35rem;font-weight:400;letter-spacing:-0.015em;margin:0;">Lowongan <strong style="font-weight:700;">Lainnya</strong></h2>
            <div class="krd-other-grid">
                @foreach($others as $o)
                    <a href="{{ route('careers.show', $o->slug) }}" class="krd-other-card">
                        <div style="font-size:0.78rem;font-weight:600;color:var(--c-red);margin-bottom:0.35rem;">{{ $o->division ?: 'Karir' }}</div>
                        <div style="font-size:0.98rem;font-weight:600;color:#0F172A;margin-bottom:0.35rem;">{{ $o->title }}</div>
                        <div style="font-size:0.8rem;color:#64748B;">{{ $o->location }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>

@endsection
