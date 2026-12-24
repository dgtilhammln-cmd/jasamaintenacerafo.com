<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Analytics - {{ \App\Models\Setting::get('company_name', config('app.name')) }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap');

        @page {
            size: A4 portrait;
            margin: 0;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Montserrat', sans-serif;
            color: #0F172A;
            margin: 0;
            padding: 0;
            background: #F1F5F9;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Interactive Top Toolbar (hidden on print) ── */
        .toolbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid #E2E8F0;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .toolbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .toolbar-title {
            font-size: 0.85rem;
            font-weight: 800;
            color: #0F172A;
        }
        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .toggle-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.78rem;
            font-weight: 600;
            color: #334155;
            background: #F8FAFC;
            border: 1px solid #CBD5E1;
            padding: 7px 12px;
            border-radius: 6px;
            cursor: pointer;
            user-select: none;
        }
        .toggle-label input { accent-color: #0F172A; cursor: pointer; }
        .print-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            background: #0F172A;
            color: #FFFFFF;
            border: none;
            border-radius: 6px;
            font-family: inherit;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.2s;
        }
        .print-btn:hover { background: #334155; }

        /* ── A4 Page Sheet ── */
        .report-sheet {
            max-width: 900px;
            margin: 22px auto 40px;
            background: #FFFFFF;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            padding: 28px 30px;
            position: relative;
            overflow: hidden;
        }

        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-38deg);
            font-size: 4.5rem;
            color: rgba(15, 23, 42, 0.025);
            font-weight: 800;
            text-transform: uppercase;
            white-space: nowrap;
            z-index: 0;
            pointer-events: none;
            user-select: none;
        }

        .content-layer { position: relative; z-index: 1; }

        /* ── Header ── */
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 16px;
            padding-bottom: 14px;
            border-bottom: 2px solid #0F172A;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }
        .report-badge {
            display: inline-block;
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #475569;
            margin-bottom: 4px;
        }
        .report-header h1 {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 800;
            color: #0F172A;
            letter-spacing: -0.02em;
        }
        .report-header .company-name {
            margin: 3px 0 0;
            font-size: 0.82rem;
            font-weight: 600;
            color: #475569;
        }
        .report-meta {
            text-align: right;
            font-size: 0.72rem;
            color: #475569;
            line-height: 1.55;
        }
        .report-meta strong { color: #0F172A; }

        /* ── 4 KPI Summary Cards (Always 1 Row Monochrome) ── */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 14px;
        }
        .kpi-card {
            background: #F8FAFC;
            border: 1px solid #CBD5E1;
            border-top: 3px solid #0F172A;
            border-radius: 6px;
            padding: 12px 13px;
            min-width: 0;
        }
        .kpi-card.muted {
            border-top-color: #475569;
        }
        .kpi-label {
            font-size: 0.64rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #475569;
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .kpi-value {
            font-size: 1.4rem;
            font-weight: 800;
            color: #0F172A;
            line-height: 1.1;
        }
        .kpi-sub {
            font-size: 0.63rem;
            color: #64748B;
            margin-top: 4px;
            font-weight: 500;
        }

        /* ── Section Cards ── */
        .section-card {
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            padding: 14px 16px;
            margin-bottom: 14px;
        }
        .section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }
        .section-title {
            font-size: 0.78rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #0F172A;
            margin: 0;
        }
        .section-sub {
            font-size: 0.68rem;
            color: #64748B;
            margin: 2px 0 0;
        }

        /* Interactive chart filter pills */
        .chart-pills {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        .chart-pill {
            border: 1px solid #CBD5E1;
            background: #FFFFFF;
            color: #475569;
            font-family: inherit;
            font-size: 0.68rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 100px;
            cursor: pointer;
            transition: all 0.15s;
        }
        .chart-pill.active {
            background: #0F172A;
            color: #FFFFFF;
            border-color: #0F172A;
        }

        .chart-box {
            width: 100%;
            position: relative;
        }
        .chart-box canvas {
            display: block;
            width: 100% !important;
            max-width: 100% !important;
            height: auto !important;
        }

        /* ── 2 Column Grid: Top 5 Pages & AI Search ── */
        .two-col {
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            gap: 12px;
            margin-bottom: 12px;
        }

        .rank-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .rank-row {
            padding: 7px 10px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            transition: border-color 0.15s;
        }
        .rank-row:hover { border-color: #94A3B8; }
        .rank-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 5px;
        }
        .rank-left {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }
        .rank-num {
            width: 19px;
            height: 19px;
            border-radius: 4px;
            background: #0F172A;
            color: #FFFFFF;
            font-size: 0.65rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .rank-path {
            font-size: 0.74rem;
            font-weight: 700;
            color: #0F172A;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .rank-val {
            font-size: 0.74rem;
            font-weight: 800;
            color: #0F172A;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .rank-pct {
            font-size: 0.66rem;
            font-weight: 600;
            color: #64748B;
            margin-left: 3px;
        }
        .bar-track {
            width: 100%;
            height: 5px;
            background: #E2E8F0;
            border-radius: 100px;
            overflow: hidden;
        }
        .bar-fill {
            height: 100%;
            border-radius: 100px;
        }

        /* AI Search Layout (Monochrome) */
        .ai-summary-strip {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            background: #F8FAFC;
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            margin-bottom: 10px;
        }
        .ai-donut-wrap {
            width: 64px;
            height: 64px;
            flex-shrink: 0;
        }
        .ai-donut-wrap canvas {
            width: 64px !important;
            height: 64px !important;
        }
        .ai-total-num {
            font-size: 1.45rem;
            font-weight: 800;
            color: #0F172A;
            line-height: 1.1;
        }
        .ai-total-lbl {
            font-size: 0.68rem;
            font-weight: 600;
            color: #475569;
            margin-top: 2px;
        }

        /* ── Daily Breakdown Table (toggleable) ── */
        .daily-section {
            display: none;
            margin-top: 14px;
            page-break-before: always;
            break-before: page;
        }
        .daily-section.visible { display: block; }
        table.daily-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.74rem;
        }
        table.daily-table th,
        table.daily-table td {
            border: 1px solid #CBD5E1;
            padding: 6px 8px;
            text-align: center;
        }
        table.daily-table th {
            background: #F8FAFC;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.66rem;
            color: #334155;
        }
        table.daily-table td.date-col { text-align: left; font-weight: 600; }
        table.daily-table tr:nth-child(even) { background: #F8FAFC; }
        table.daily-table tr.total-row { background: #E2E8F0; font-weight: 800; }

        .report-footer {
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px solid #E2E8F0;
            display: flex;
            justify-content: space-between;
            font-size: 0.66rem;
            color: #64748B;
            flex-wrap: wrap;
            gap: 8px;
        }

        /* Screen-only mobile responsive (never applied on Print!) */
        @media screen and (max-width: 720px) {
            .report-sheet { margin: 12px; padding: 16px; }
            .kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .two-col { grid-template-columns: 1fr; }
            .report-meta { text-align: left; }
        }

        @media print {
            .no-print { display: none !important; }
            body {
                background: #FFFFFF;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .report-sheet {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 10mm 12mm !important;
                box-shadow: none !important;
                border-radius: 0 !important;
            }
            .daily-section {
                padding-top: 10mm !important;
            }
            .report-header {
                padding-bottom: 10px !important;
                margin-bottom: 12px !important;
            }
            .kpi-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
                gap: 8px !important;
                margin-bottom: 12px !important;
            }
            .kpi-card {
                padding: 10px 11px !important;
            }
            .kpi-value { font-size: 1.25rem !important; }
            .section-card {
                padding: 12px 14px !important;
                margin-bottom: 12px !important;
            }
            .two-col {
                grid-template-columns: 1.15fr 1fr !important;
                gap: 10px !important;
                margin-bottom: 10px !important;
            }
            .chart-box canvas {
                width: 100% !important;
                max-width: 100% !important;
                height: auto !important;
            }
            .kpi-card, .section-card, .rank-row, .ai-summary-strip {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

<div class="watermark">hvmdigital.id analytics</div>

{{-- Interactive Top Toolbar --}}
<div class="toolbar no-print">
    <div class="toolbar-left">
        <span class="toolbar-title">Preview Laporan Analytics Interaktif</span>
        <span style="font-size:0.75rem;color:#64748B;">Periode: {{ $from->format('d M Y') }} – {{ $to->format('d M Y') }}</span>
    </div>
    <div class="toolbar-actions">
        <label class="toggle-label">
            <input type="checkbox" id="toggle-daily" onchange="toggleDailyTable(this.checked)">
            Sertakan Tabel Rincian Harian
        </label>
        <button type="button" class="print-btn" onclick="triggerPrint()">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Cetak / Simpan PDF
        </button>
    </div>
</div>

<div class="report-sheet">
    <div class="content-layer">

        {{-- Header --}}
        <div class="report-header">
            <div>
                <div class="report-badge">Executive Analytics Report</div>
                <h1>Laporan Performa Website &amp; Konversi</h1>
                <p class="company-name">{{ \App\Models\Setting::get('company_name', config('app.name')) }}</p>
            </div>
            <div class="report-meta">
                <div><strong>Periode:</strong> {{ $from->format('d M Y') }} – {{ $to->format('d M Y') }}</div>
                <div><strong>Tanggal Cetak:</strong> {{ now('Asia/Jakarta')->format('d M Y, H:i') }} WIB</div>
                <div><strong>Sumber:</strong> System hvmdigital.id</div>
            </div>
        </div>

        {{-- 1-4: Summary KPI Cards (1 Row Monochrome) --}}
        <div class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-label">Visitor Unik</div>
                <div class="kpi-value">{{ number_format($totals['v']) }}</div>
                <div class="kpi-sub">Pengunjung unik (anti-F5 &amp; bot)</div>
            </div>
            <div class="kpi-card muted">
                <div class="kpi-label">Klik WA Unik</div>
                <div class="kpi-value">{{ number_format($totals['w']) }}</div>
                <div class="kpi-sub">Klik WA unik per pengunjung</div>
            </div>
            <div class="kpi-card muted">
                <div class="kpi-label">Total Leads</div>
                <div class="kpi-value">{{ number_format($totals['l']) }}</div>
                <div class="kpi-sub">Prospek form masuk</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">CTR Conversi Leads</div>
                <div class="kpi-value">{{ $totals['c'] }}%</div>
                <div class="kpi-sub">Rumus: (Leads ÷ Klik WA Unik) × 100%</div>
            </div>
        </div>

        {{-- Trend Line Chart --}}
        <div class="section-card">
            <div class="section-head">
                <div>
                    <h2 class="section-title">Grafik Tren Visitor Unik, Klik WA Unik &amp; Leads</h2>
                    <p class="section-sub">Pergerakan performa harian unik selama periode {{ $from->format('d/m/Y') }} – {{ $to->format('d/m/Y') }}</p>
                </div>
                <div class="chart-pills no-print">
                    <button type="button" class="chart-pill active" onclick="filterTrend('all', this)">Semua</button>
                    <button type="button" class="chart-pill" onclick="filterTrend('traffic', this)">Traffic Saja</button>
                    <button type="button" class="chart-pill" onclick="filterTrend('conv', this)">Klik WA &amp; Leads</button>
                </div>
            </div>
            <div class="chart-box">
                <canvas id="pdfTrendChart"></canvas>
            </div>
        </div>

        {{-- Top 5 Halaman & AI Search Tracking --}}
        <div class="two-col">

            {{-- 5: Top 5 Halaman Teramai --}}
            <div class="section-card" style="margin-bottom:0;">
                <div class="section-head" style="margin-bottom:8px;">
                    <div>
                        <h2 class="section-title">Top 5 Halaman Teramai</h2>
                        <p class="section-sub">Halaman paling banyak dikunjungi (digabung per path)</p>
                    </div>
                </div>
                @if(isset($topPages) && $topPages->count())
                    @php $maxViews = max(1, (int) ($topPages->first()->views ?? 1)); @endphp
                    <div class="rank-list">
                        @foreach($topPages as $idx => $tp)
                            @php
                                $sharePct = $totals['v'] > 0 ? round(($tp->views / $totals['v']) * 100, 1) : 0;
                                $barPct   = round(($tp->views / $maxViews) * 100);
                            @endphp
                            <div class="rank-row">
                                <div class="rank-top">
                                    <div class="rank-left">
                                        <span class="rank-num">{{ $idx + 1 }}</span>
                                        <span class="rank-path" title="{{ $tp->path }}">{{ $tp->path }}</span>
                                    </div>
                                    <div class="rank-val">
                                        {{ number_format($tp->views) }}
                                        <span class="rank-pct">({{ $sharePct }}%)</span>
                                    </div>
                                </div>
                                <div class="bar-track">
                                    <div class="bar-fill" style="width:{{ $barPct }}%;background:{{ $idx === 0 ? '#0F172A' : '#64748B' }};"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p style="font-size:0.78rem;color:#94A3B8;text-align:center;padding:20px 0;margin:0;">Belum ada data kunjungan halaman.</p>
                @endif
            </div>

            {{-- 6: AI Search Tracking --}}
            <div class="section-card" style="margin-bottom:0;display:flex;flex-direction:column;">
                <div class="section-head" style="margin-bottom:8px;">
                    <div>
                        <h2 class="section-title">AI Search Tracking</h2>
                        <p class="section-sub">Trafik dari ChatGPT, Perplexity, Gemini, Claude &amp; Copilot</p>
                    </div>
                </div>

                <div class="ai-summary-strip">
                    @if(($aiTotal ?? 0) > 0)
                        <div class="ai-donut-wrap">
                            <canvas id="pdfAiChart"></canvas>
                        </div>
                    @endif
                    <div>
                        <div class="ai-total-num">{{ number_format($aiTotal ?? 0) }}</div>
                        <div class="ai-total-lbl">Total Kunjungan AI Search (UTM &amp; Referrer)</div>
                    </div>
                </div>

                @if(isset($aiSources) && $aiSources->count())
                    @php
                        $monoShades = ['#0F172A', '#334155', '#475569', '#64748B', '#94A3B8'];
                        $ci = 0;
                    @endphp
                    <div class="rank-list">
                        @foreach($aiSources as $platform => $count)
                            @php
                                $pct   = $aiTotal > 0 ? round(($count / $aiTotal) * 100, 1) : 0;
                                $color = $monoShades[$ci % count($monoShades)];
                                $ci++;
                            @endphp
                            <div class="rank-row">
                                <div class="rank-top">
                                    <div class="rank-left">
                                        <span style="width:9px;height:9px;border-radius:50%;background:{{ $color }};flex-shrink:0;"></span>
                                        <span class="rank-path">{{ $platform }}</span>
                                    </div>
                                    <div class="rank-val">
                                        {{ number_format($count) }}
                                        <span class="rank-pct">({{ $pct }}%)</span>
                                    </div>
                                </div>
                                <div class="bar-track">
                                    <div class="bar-fill" style="width:{{ $pct }}%;background:{{ $color }};"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="margin:auto 0;padding:14px;background:#F8FAFC;border:1px dashed #CBD5E1;border-radius:6px;text-align:center;font-size:0.72rem;color:#64748B;line-height:1.5;">
                        Belum ada trafik AI Search tercatat pada periode ini.<br>
                        Kunjungan dengan <code>?utm_source=...</code> maupun referrer langsung dari AI akan otomatis muncul di sini.
                    </div>
                @endif
            </div>

        </div>

        {{-- Optional Daily Breakdown Table --}}
        <div id="daily-section" class="section-card daily-section">
            <div class="section-head">
                <div>
                    <h2 class="section-title">Rincian Tabel Harian</h2>
                    <p class="section-sub">Data harian Visitor Unik, Klik WA Unik, Leads, dan CTR Conversi Leads</p>
                </div>
            </div>
            <table class="daily-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Visitor Unik</th>
                        <th>Klik WA Unik</th>
                        <th>Leads</th>
                        <th>CTR Conversi Leads</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $row)
                        <tr>
                            <td class="date-col">{{ $row['date'] }}</td>
                            <td>{{ number_format($row['v']) }}</td>
                            <td>{{ number_format($row['w']) }}</td>
                            <td>{{ number_format($row['l']) }}</td>
                            <td>{{ $row['c'] }}%</td>
                        </tr>
                    @endforeach
                    <tr class="total-row">
                        <td class="date-col">TOTAL KESELURUHAN</td>
                        <td>{{ number_format($totals['v']) }}</td>
                        <td>{{ number_format($totals['w']) }}</td>
                        <td>{{ number_format($totals['l']) }}</td>
                        <td>{{ $totals['c'] }}%</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="report-footer">
            <span>{{ \App\Models\Setting::get('company_name', config('app.name')) }}</span>
            <span>Digenerate oleh sistem hvmdigital.id · {{ now('Asia/Jakarta')->format('d F Y') }}</span>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const trendLabels  = @json(array_column($data, 'label'));
const trendVisitor = @json(array_column($data, 'v'));
const trendWa      = @json(array_column($data, 'w'));
const trendLeads   = @json(array_column($data, 'l'));

const trendCtx = document.getElementById('pdfTrendChart').getContext('2d');
const trendChart = new Chart(trendCtx, {
    type: 'line',
    data: {
        labels: trendLabels,
        datasets: [
            {
                label: 'Visitor Unik',
                data: trendVisitor,
                borderColor: '#0F172A',
                backgroundColor: 'rgba(15, 23, 42, 0.08)',
                borderWidth: 2.2,
                tension: 0.35,
                fill: true,
                pointRadius: 2,
                pointHoverRadius: 5,
            },
            {
                label: 'Klik WA Unik',
                data: trendWa,
                borderColor: '#475569',
                backgroundColor: 'rgba(71, 85, 105, 0.08)',
                borderWidth: 2,
                borderDash: [5, 3],
                tension: 0.35,
                fill: false,
                pointRadius: 2,
                pointHoverRadius: 5,
            },
            {
                label: 'Leads',
                data: trendLeads,
                borderColor: '#94A3B8',
                backgroundColor: 'rgba(148, 163, 184, 0.12)',
                borderWidth: 2,
                borderDash: [2, 2],
                tension: 0.35,
                fill: false,
                pointRadius: 2,
                pointHoverRadius: 5,
            }
        ]
    },
    options: {
        animation: false,
        responsive: true,
        maintainAspectRatio: true,
        aspectRatio: 3.7,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: {
                position: 'top',
                align: 'end',
                labels: {
                    boxWidth: 12,
                    font: { family: 'Montserrat', size: 10, weight: '600' },
                    color: '#334155'
                }
            },
            tooltip: {
                backgroundColor: '#0F172A',
                titleFont: { family: 'Montserrat', size: 11, weight: '700' },
                bodyFont: { family: 'Montserrat', size: 11 }
            }
        },
        scales: {
            x: {
                grid: { display: false },
                ticks: { color: '#475569', font: { size: 9.5 }, maxTicksLimit: 10 }
            },
            y: {
                beginAtZero: true,
                grid: { color: '#F1F5F9' },
                ticks: { color: '#475569', font: { size: 9.5 }, precision: 0 }
            }
        }
    }
});

function filterTrend(mode, btn) {
    document.querySelectorAll('.chart-pill').forEach(p => p.classList.remove('active'));
    if (btn) btn.classList.add('active');
    trendChart.data.datasets[0].hidden = (mode === 'conv');
    trendChart.data.datasets[1].hidden = (mode === 'traffic');
    trendChart.data.datasets[2].hidden = (mode === 'traffic');
    trendChart.update('none');
}

function toggleDailyTable(show) {
    const el = document.getElementById('daily-section');
    if (el) el.classList.toggle('visible', show);
}

let aiChart = null;
@if(($aiTotal ?? 0) > 0 && isset($aiSources) && $aiSources->count())
const aiCanvas = document.getElementById('pdfAiChart');
if (aiCanvas) {
    const aiLabels = @json($aiSources->keys()->values());
    const aiCounts = @json($aiSources->values()->values());
    const monoShades = ['#0F172A', '#334155', '#475569', '#64748B', '#94A3B8'];
    const bgColors = aiLabels.map((_, i) => monoShades[i % monoShades.length]);

    aiChart = new Chart(aiCanvas.getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: aiLabels,
            datasets: [{
                data: aiCounts,
                backgroundColor: bgColors,
                borderWidth: 2,
                borderColor: '#FFFFFF'
            }]
        },
        options: {
            animation: false,
            responsive: true,
            maintainAspectRatio: true,
            cutout: '62%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0F172A',
                    bodyFont: { family: 'Montserrat', size: 11 }
                }
            }
        }
    });
}
@endif

function triggerPrint() {
    if (trendChart) trendChart.resize();
    if (aiChart) aiChart.resize();
    setTimeout(() => window.print(), 80);
}

window.addEventListener('beforeprint', function() {
    if (trendChart) trendChart.resize();
    if (aiChart) aiChart.resize();
});
window.addEventListener('afterprint', function() {
    if (trendChart) trendChart.resize();
    if (aiChart) aiChart.resize();
});
</script>
</body>
</html>
