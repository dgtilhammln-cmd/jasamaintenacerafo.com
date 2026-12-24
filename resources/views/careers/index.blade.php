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
    .ph-title { font-weight: 500 !important; letter-spacing: -0.02em; }

    .kr-wrap { max-width: 1200px; width: 100%; box-sizing: border-box; margin: 0 auto; padding: 4rem 1.5rem 5rem; }
    .kr-wrap *, .kr-wrap *::before, .kr-wrap *::after { box-sizing: border-box; }

    .kr-intro { max-width: 820px; margin-bottom: 3.5rem; }
    .kr-eyebrow {
        font-size: 0.74rem; font-weight: 600; letter-spacing: 0.14em;
        text-transform: uppercase; color: var(--c-red); margin-bottom: 0.65rem;
        display: inline-flex; align-items: center; gap: 0.5rem;
    }
    .kr-eyebrow::before { content: ''; width: 18px; height: 2px; background: var(--c-red); }
    .kr-h2 { font-size: clamp(1.5rem, 2.8vw, 2.15rem); font-weight: 400; letter-spacing: -0.02em; line-height: 1.22; color: var(--c-text); margin: 0 0 1rem; }
    .kr-h2 strong { font-weight: 700; }
    .kr-p { font-size: 0.98rem; line-height: 1.8; color: #475569; margin: 0 0 1rem; font-weight: 400; }

    .kr-btn {
        display: inline-flex; align-items: center; gap: 0.5rem;
        background: var(--c-red); color: #FFFFFF; border: none;
        padding: 0.9rem 1.65rem; font-size: 0.88rem; font-weight: 600;
        text-decoration: none !important; cursor: pointer;
        transition: background 0.2s, transform 0.2s;
    }
    .kr-btn:hover { background: #B91C1C; transform: translateY(-2px); color: #FFFFFF; }

    /* Divisions split grid matching mse.co.id/karir + Home */
    .kr-div-grid {
        display: grid; grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.15fr); gap: 2.5rem;
        align-items: start; margin-bottom: 4rem; padding-top: 3rem;
        border-top: 1px solid var(--c-border);
    }
    .kr-div-grid > * { min-width: 0; max-width: 100%; }
    .kr-div-photos img {
        width: 100%; aspect-ratio: 16/10; object-fit: cover; display: block;
        border: 1.5px solid var(--c-border);
    }
    .kr-div-photos img + img { margin-top: 1rem; }

    .kr-dl { background: #FFFFFF; border: 1px solid var(--c-border); margin: 1.25rem 0 1.5rem; max-width: 100%; }
    .kr-dl-row {
        display: grid; grid-template-columns: 200px minmax(0, 1fr);
        border-bottom: 1px solid var(--c-border);
    }
    .kr-dl-row:last-child { border-bottom: none; }
    .kr-dl dt {
        background: var(--c-surface); padding: 1rem 1.1rem;
        font-size: 0.84rem; font-weight: 600; color: var(--c-text);
    }
    .kr-dl dd {
        padding: 1rem 1.15rem; margin: 0; font-size: 0.88rem; color: #475569; line-height: 1.6;
        overflow-wrap: anywhere;
    }

    /* Job Cards (Clean Editorial Image-2 Style) */
    .kr-sec { margin-bottom: 4rem; padding-top: 3rem; border-top: 1px solid var(--c-border); }
    .kr-jobs-grid {
        display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.5rem; margin-top: 1.5rem;
    }
    .kr-job-card {
        background: #FFFFFF; border: 1px solid var(--c-border); border-top: 2px solid var(--c-red);
        padding: 1.6rem 1.75rem; display: flex; flex-direction: column; justify-content: space-between;
        text-decoration: none !important; color: inherit; min-width: 0; overflow-wrap: anywhere;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .kr-job-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(15, 23, 42, 0.07); }
    .kr-job-top {
        display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; margin-bottom: 0.7rem;
    }
    .kr-job-div { font-size: 0.82rem; font-weight: 600; color: var(--c-red); }
    .kr-job-close { font-size: 0.8rem; font-weight: 500; color: #475569; }
    .kr-job-title { font-size: 1.08rem; font-weight: 600; color: var(--c-text); margin: 0 0 0.65rem; transition: color 0.2s; }
    .kr-job-card:hover .kr-job-title { color: var(--c-red); }
    .kr-job-sub { font-size: 0.86rem; color: var(--c-muted); margin: 0; line-height: 1.6; }

    /* Apply Steps */
    .kr-steps {
        margin: 1.25rem 0 1.5rem; padding-left: 1.35rem;
        display: flex; flex-direction: column; gap: 0.85rem;
        font-size: 0.95rem; color: #334155; line-height: 1.7;
    }
    .kr-steps a { color: var(--c-red); font-weight: 700; }

    /* Fraud Warning */
    .kr-notice {
        background: var(--c-surface); border: 1.5px solid var(--c-border); border-left: 4px solid var(--c-red);
        padding: 1.75rem 2rem; margin-bottom: 4rem;
    }

    /* FAQ */
    .kr-faq-item { background: var(--c-surface); border: 1.5px solid var(--c-border); margin-bottom: 0.75rem; }
    .kr-faq-item summary {
        padding: 1.1rem 1.25rem; font-weight: 600; font-size: 0.95rem; cursor: pointer;
        list-style: none; display: flex; justify-content: space-between; align-items: center; gap: 1rem;
    }
    .kr-faq-item summary::-webkit-details-marker { display: none; }
    .kr-faq-ans { padding: 0 1.25rem 1.15rem; font-size: 0.9rem; color: #475569; line-height: 1.7; }

    @media (max-width: 960px) {
        .kr-div-grid { grid-template-columns: minmax(0, 1fr); }
    }
    @media (max-width: 640px) {
        .kr-wrap { padding: 2.5rem 1rem 3.5rem; }
        .kr-dl-row { grid-template-columns: minmax(0, 1fr); }
        .kr-dl dt { padding-bottom: 0.35rem; }
        .kr-jobs-grid { grid-template-columns: minmax(0, 1fr); }
        .kr-notice { padding: 1.25rem; }
        .kr-p, .kr-steps, .kr-faq-ans { overflow-wrap: anywhere; }
    }
</style>

@include('components.page-hero', [
    'pageTitle'         => 'Karir',
    'heroSettingPrefix' => 'about',
    'crumbs'            => [
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Karir'],
    ],
])

<div class="kr-wrap">

    {{-- Pembuka --}}
    <div class="kr-intro">
        <div class="kr-eyebrow">Karir PT. Mardika Sarana Engineering</div>
        <h2 class="kr-h2">Listrik Menyala <strong>Karena Ada yang Menjaganya</strong></h2>
        <p class="kr-p">
            Rumah sakit, pabrik, dan rumah keluarga kita bergantung pada jaringan listrik yang andal. Membangun dan merawatnya adalah pekerjaan MSE sejak 1982, lewat ratusan proyek kelistrikan dan perawatan transformator untuk industri dan utilitas di seluruh Indonesia.
        </p>
        <p class="kr-p">
            Pekerjaan itu butuh tenaga teknik di lapangan dan tim administrasi di kantor. Pilih divisi yang sesuai dengan kemampuan Anda.
        </p>
        <a href="#melamar" class="kr-btn">
            Lihat Cara Melamar
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
    </div>

    {{-- Divisi di MSE --}}
    <div class="kr-div-grid">
        <div class="kr-div-photos">
            <img src="{{ asset('images/karir/gardu-induk.webp') }}" alt="Teknisi MSE bekerja di struktur gardu induk tegangan tinggi" loading="lazy">
            <img src="{{ asset('images/karir/penarikan-kabel.webp') }}" alt="Alat penarik kabel MSE di jalur kabel tegangan menengah" loading="lazy">
        </div>
        <div>
            <div class="kr-eyebrow">Divisi di MSE</div>
            <h2 class="kr-h2" style="font-size:1.6rem;">Teknis atau administrasi, <strong>setiap divisi punya peran.</strong></h2>
            <dl class="kr-dl">
                @foreach($divisions as $div)
                    <div class="kr-dl-row">
                        <dt>{{ $div['name'] }}</dt>
                        <dd>{{ $div['desc'] }}</dd>
                    </div>
                @endforeach
            </dl>
            <a href="{{ route('products') }}" style="font-size:0.88rem;font-weight:700;color:var(--c-red);text-decoration:none;">
                Pelajari layanan MSE &rarr;
            </a>
        </div>
    </div>

    {{-- Lowongan Aktif --}}
    <div class="kr-sec" id="lowongan">
        <div class="kr-eyebrow">Posisi Dibuka</div>
        <h2 class="kr-h2" style="font-size:1.65rem;margin-bottom:0.35rem;">Lowongan <strong>Tersedia</strong></h2>
        <p class="kr-p" style="margin-bottom:0;">Klik posisi di bawah ini untuk melihat uraian tugas, persyaratan, dan pengiriman lamaran.</p>

        @if($careers->count())
            <div class="kr-jobs-grid">
                @foreach($careers as $job)
                    <a href="{{ route('careers.show', $job->slug) }}" class="kr-job-card">
                        <div>
                            <div class="kr-job-top">
                                <span class="kr-job-div">{{ $job->division ?: 'Karir MSE' }}</span>
                                @if($job->closing_label)
                                    <span class="kr-job-close">Ditutup {{ $job->closing_label }}</span>
                                @endif
                            </div>
                            <h3 class="kr-job-title">{{ $job->title }}</h3>
                        </div>
                        <p class="kr-job-sub">{{ $job->location }} · {{ $job->summary }}</p>
                    </a>
                @endforeach
            </div>
        @else
            <div style="background:var(--c-surface);border:1px solid var(--c-border);padding:1.5rem;margin-top:1rem;color:#64748B;">
                Saat ini belum ada lowongan terbuka. Anda tetap dapat mengirim CV ke <strong>office@mse.co.id</strong>.
            </div>
        @endif
    </div>

    {{-- Cara Melamar --}}
    <div class="kr-sec" id="melamar">
        <div class="kr-eyebrow">Prosedur Rekrutmen</div>
        <h2 class="kr-h2" style="font-size:1.65rem;">Cara <strong>Melamar</strong></h2>
        <ol class="kr-steps">
            <li><strong>Siapkan CV dalam satu berkas PDF.</strong> Tulis divisi yang Anda tuju, pendidikan, pengalaman kerja, dan sertifikat bila ada.</li>
            <li><strong>Kirim ke <a href="mailto:office@mse.co.id?subject=Lamaran%20-%20Divisi%20-%20Nama%20Anda">office@mse.co.id</a></strong> dengan subjek <em>“Lamaran - Divisi - Nama Anda”</em>.</li>
            <li><strong>Tunggu kabar dari kami.</strong> Bila kemampuan Anda sesuai kebutuhan, kami menghubungi lewat kontak yang tertulis di CV.</li>
        </ol>
        <p class="kr-p" style="font-size:0.9rem;">Kirim lamaran lewat email, bukan WhatsApp. Nomor WhatsApp kantor dipakai untuk melayani permintaan klien.</p>
        <a href="mailto:office@mse.co.id?subject=Lamaran%20-%20Divisi%20-%20Nama%20Anda" class="kr-btn">
            Kirim CV lewat Email
        </a>
    </div>

    {{-- Anti-Penipuan --}}
    <div class="kr-notice">
        <h2 style="font-size:1.22rem;font-weight:600;margin:0 0 0.65rem;color:var(--c-text);">Melamar di MSE Tidak Dipungut Biaya</h2>
        <p class="kr-p" style="font-size:0.92rem;margin-bottom:0.65rem;">
            MSE tidak meminta uang dalam bentuk apa pun kepada pelamar, termasuk untuk seragam, pelatihan, tiket, atau pemeriksaan kesehatan. Bila ada yang memintanya atas nama MSE, jangan dibayar dan laporkan ke <a href="mailto:office@mse.co.id" style="color:var(--c-red);font-weight:600;">office@mse.co.id</a>.
        </p>
        <p class="kr-p" style="font-size:0.92rem;margin:0;">
            Jangan kirim KTP, Kartu Keluarga, ijazah, atau nomor rekening bersama CV. Data lamaran hanya kami pakai untuk proses penerimaan karyawan.
        </p>
    </div>

    {{-- FAQ / AEO --}}
    <div class="kr-sec" style="padding-top:0;border-top:none;margin-bottom:0;">
        <div class="kr-eyebrow">AEO • Informasi Pelamar</div>
        <h2 class="kr-h2" style="font-size:1.55rem;margin-bottom:1.25rem;">Pertanyaan <strong>Calon Pelamar</strong></h2>

        <details class="kr-faq-item" open>
            <summary><span>Apakah lulusan nonteknik bisa melamar?</span></summary>
            <div class="kr-faq-ans">Bisa. Selain Teknik &amp; Proyek, ada empat divisi yang membutuhkan kemampuan administrasi: Komersial &amp; QHSE, Pengadaan &amp; Logistik, Keuangan &amp; Pajak, serta SDM &amp; Umum.</div>
        </details>
        <details class="kr-faq-item">
            <summary><span>Apa saja pekerjaan tim teknik di MSE?</span></summary>
            <div class="kr-faq-ans">
                <ul style="margin:0.25rem 0 0.5rem;padding-left:1.25rem;">
                    <li><strong>Gardu induk dan GIS:</strong> pekerjaan sipil, pemasangan peralatan, dan instalasi elektrikal</li>
                    <li><strong>Transmisi dan kabel:</strong> saluran udara, serta penarikan kabel tanah dan kabel laut</li>
                    <li><strong>Pengujian dan komisioning:</strong> memastikan peralatan siap sebelum listrik dialirkan</li>
                    <li><strong>Trafo tenaga:</strong> pemasangan, perawatan, pemurnian oli, dan pengujian</li>
                </ul>
                Rinciannya ada di halaman <a href="{{ route('products') }}" style="color:var(--c-red);font-weight:700;">Layanan</a>.
            </div>
        </details>
        <details class="kr-faq-item">
            <summary><span>Apakah teknisi perlu sertifikat kompetensi?</span></summary>
            <div class="kr-faq-ans">
                Tenaga teknik yang bekerja pada usaha ketenagalistrikan wajib memiliki sertifikat kompetensi, sesuai <a href="https://jdih.esdm.go.id/storage/document/Permen%20ESDM%20No%206%20Tahun%202021%20tentang%20SKTTK_salinan-1.pdf" target="_blank" rel="noopener" style="color:var(--c-red);font-weight:700;">Peraturan Menteri ESDM Nomor 6 Tahun 2021</a>. Bila Anda sudah memilikinya, tulis bidang dan jenjangnya di CV.
            </div>
        </details>
        <details class="kr-faq-item">
            <summary><span>Di mana lokasi kerjanya?</span></summary>
            <div class="kr-faq-ans">
                Kantor MSE berada di Surabaya. Pekerjaan lapangan mengikuti lokasi proyek di berbagai provinsi. Lihat contohnya di halaman <a href="{{ route('projects.index') }}" style="color:var(--c-red);font-weight:700;">Proyek</a>.
            </div>
        </details>
    </div>

</div>

@endsection
