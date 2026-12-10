<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Analitik — {{ $report['company']['name'] }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-navy: #0f2453;
            --brand-blue: #1e3a8a;
            --brand-soft: #eff6ff;
            --ink: #0f172a;
            --ink-2: #334155;
            --muted: #64748b;
            --border: #e2e8f0;
            --bg: #f8fafc;
            --surface: #ffffff;
            --green: #16a34a;
            --green-soft: #f0fdf4;
            --amber: #b45309;
            --amber-soft: #fffbeb;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink-2);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            font-size: 13.5px;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }
        .toolbar {
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border);
            padding: 10px 16px;
        }
        .toolbar-inner {
            max-width: 840px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }
        .toolbar-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--brand-navy);
        }
        .toolbar-actions {
            display: flex;
            gap: 8px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--ink-2);
        }
        .btn-primary {
            background: var(--brand-navy);
            border-color: var(--brand-navy);
            color: #ffffff;
        }
        .sheet {
            max-width: 840px;
            margin: 18px auto 36px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(15, 36, 83, 0.05);
        }
        .sheet-accent {
            height: 4px;
            background: linear-gradient(90deg, var(--brand-navy) 0%, var(--brand-blue) 100%);
        }
        .sheet-body {
            padding: 24px 20px;
        }
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            flex-wrap: wrap;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 20px;
        }
        .brand-block {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .brand-logo {
            height: 40px;
            width: auto;
            max-width: 150px;
            object-fit: contain;
        }
        .brand-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--brand-navy);
        }
        .brand-sub {
            font-size: 11.5px;
            color: var(--muted);
        }
        .report-meta {
            text-align: left;
        }
        .report-meta-badge {
            display: inline-block;
            background: var(--brand-soft);
            color: var(--brand-blue);
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 4px;
        }
        .report-meta-date {
            font-size: 11.5px;
            color: var(--muted);
        }
        .report-title {
            font-size: 19px;
            font-weight: 700;
            color: var(--ink);
            margin: 0 0 4px;
        }
        .report-desc {
            font-size: 12.5px;
            color: var(--muted);
            margin: 0 0 18px;
        }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-bottom: 24px;
        }
        .kpi-card {
            background: var(--bg);
            border: 1px solid var(--border);
            border-top: 2.5px solid var(--brand-blue);
            border-radius: 10px;
            padding: 12px 14px;
        }
        .kpi-card.is-green { border-top-color: var(--green); }
        .kpi-card.is-amber { border-top-color: #d97706; }
        .kpi-label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--muted);
        }
        .kpi-value {
            font-size: 22px;
            font-weight: 700;
            color: var(--brand-navy);
            margin: 4px 0 2px;
        }
        .kpi-sub {
            font-size: 11px;
            color: var(--muted);
        }
        .sec {
            margin-bottom: 22px;
            break-inside: avoid;
        }
        .sec-title {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--brand-navy);
            margin: 0 0 10px;
            padding-left: 10px;
            border-left: 3px solid var(--brand-blue);
        }
        .tbl-wrap {
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
        }
        th {
            background: var(--bg);
            color: var(--muted);
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            text-align: left;
            padding: 9px 12px;
            border-bottom: 1px solid var(--border);
        }
        td {
            padding: 9px 12px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }
        tr:last-child td { border-bottom: none; }
        .num { text-align: right; font-weight: 600; color: var(--ink); white-space: nowrap; }
        .sub-text { display: block; font-size: 11px; color: var(--muted); margin-top: 2px; }
        .pill {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 600;
            background: var(--bg);
            color: var(--ink-2);
            border: 1px solid var(--border);
        }
        .pill-new { background: var(--brand-soft); color: var(--brand-blue); border-color: rgba(30, 58, 138, 0.2); }
        .pill-contacted { background: var(--amber-soft); color: var(--amber); border-color: rgba(180, 83, 9, 0.2); }
        .pill-closed { background: var(--green-soft); color: var(--green); border-color: rgba(22, 163, 74, 0.2); }
        .two-col {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }
        .chart-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--surface);
            overflow: hidden;
            margin-bottom: 20px;
            break-inside: avoid;
        }
        .chart-card-head {
            padding: 11px 16px;
            background: var(--bg);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }
        .chart-card-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--brand-navy);
            margin: 0;
        }
        .chart-card-legend {
            display: flex;
            gap: 12px;
            font-size: 11px;
            font-weight: 600;
            color: var(--muted);
        }
        .legend-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 4px;
        }
        .chart-card-body {
            padding: 14px 16px;
            position: relative;
        }
        .wa-link {
            color: var(--brand-blue);
            font-weight: 600;
            text-decoration: none;
        }
        .wa-link:hover { text-decoration: underline; }
        .report-footer {
            margin-top: 26px;
            padding-top: 14px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 11px;
            color: var(--muted);
        }

        @media (min-width: 680px) {
            .sheet-body { padding: 30px 32px; }
            .report-meta { text-align: right; }
            .kpi-grid { grid-template-columns: repeat(5, 1fr); }
            .two-col { grid-template-columns: 1fr 1fr; }
        }
        @media print {
            @page { size: A4 portrait; margin: 12mm; }
            body { background: #ffffff; }
            .toolbar { display: none !important; }
            .sheet { margin: 0; border: none; border-radius: 0; box-shadow: none; max-width: none; }
            .sheet-body { padding: 14px 0 0; }
            .kpi-grid { grid-template-columns: repeat(5, 1fr); }
            .two-col { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <div class="toolbar-inner">
            <span class="toolbar-title">Pratinjau Laporan — {{ $report['meta']['period_label'] }}</span>
            <div class="toolbar-actions">
                <a href="{{ route('admin.analytics.index', ['period' => $report['meta']['period'], 'start_date' => $report['meta']['start_date'], 'end_date' => $report['meta']['end_date']]) }}" class="btn">Kembali</a>
                <button type="button" onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
            </div>
        </div>
    </div>

    <div class="sheet">
        <div class="sheet-accent"></div>
        <div class="sheet-body">
            <header class="report-header">
                <div class="brand-block">
                    @if(!empty($report['company']['logo_url']))
                        <img src="{{ $report['company']['logo_url'] }}" alt="{{ $report['company']['name'] }}" class="brand-logo">
                    @endif
                    <div>
                        <div class="brand-name">{{ $report['company']['name'] }}</div>
                        <div class="brand-sub">{{ $report['company']['website'] }}</div>
                    </div>
                </div>
                <div class="report-meta">
                    <div class="report-meta-badge">Periode: {{ $report['meta']['period_label'] }}</div>
                    <div class="report-meta-date">Dicetak: {{ $report['meta']['exported_at'] }}</div>
                </div>
            </header>

            <h1 class="report-title">Laporan Performa Digital &amp; Analitik</h1>
            <p class="report-desc">Ringkasan trafik pengunjung, interaksi WhatsApp CTA, konten teratas{{ $report['meta']['include_leads'] ? ', dan laporan leads masuk' : '' }}.</p>

            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-label">Pengunjung</div>
                    <div class="kpi-value">{{ number_format($report['summary']['visitors_period']) }}</div>
                    <div class="kpi-sub">Unik hari ini: {{ number_format($report['summary']['visitors_today']) }}</div>
                </div>
                <div class="kpi-card is-green">
                    <div class="kpi-label">Tampilan Halaman</div>
                    <div class="kpi-value">{{ number_format($report['summary']['page_views_period']) }}</div>
                    <div class="kpi-sub">Total: {{ number_format($report['summary']['page_views_total']) }}</div>
                </div>
                <div class="kpi-card is-green">
                    <div class="kpi-label">Klik WA CTA</div>
                    <div class="kpi-value">{{ number_format($report['summary']['wa_clicks_period']) }}</div>
                    <div class="kpi-sub">Semua CTA: {{ number_format($report['summary']['cta_clicks_period']) }}</div>
                </div>
                <div class="kpi-card is-amber">
                    <div class="kpi-label">Leads Periode</div>
                    <div class="kpi-value">{{ number_format($report['summary']['leads_period']) }}</div>
                    <div class="kpi-sub">Total DB: {{ number_format($report['summary']['leads_total']) }}</div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-label">Pengunjung AI</div>
                    <div class="kpi-value">{{ number_format($report['summary']['ai_visitors_period']) }}</div>
                    <div class="kpi-sub">Leads AI: {{ number_format($report['summary']['ai_leads_period']) }} (Total: {{ number_format($report['summary']['ai_leads_total']) }})</div>
                </div>
            </div>

            <section class="sec">
                <h2 class="sec-title">Trafik Pengunjung dari AI (UTM &amp; Referral)</h2>
                @if(!empty($report['ai_traffic']['by_platform']))
                <div class="chart-card" style="margin-bottom:12px;">
                    <div class="chart-card-head">
                        <h2 class="chart-card-title">Grafik Trafik AI Per Platform</h2>
                    </div>
                    <div class="chart-card-body" style="height:190px;">
                        <canvas id="printAiChart"></canvas>
                    </div>
                </div>
                @endif
                <div class="tbl-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Platform AI</th>
                                <th class="num">Pengunjung</th>
                                <th class="num">Tayangan</th>
                                <th class="num">Leads (Periode)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($report['ai_traffic']['by_platform'] as $ai)
                            <tr>
                                <td><strong>{{ $ai['platform'] }}</strong></td>
                                <td class="num">{{ number_format($ai['visitors']) }}</td>
                                <td class="num">{{ number_format($ai['page_views']) }}</td>
                                <td class="num">{{ number_format($ai['leads']) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" style="color:var(--muted);text-align:center;">Belum ada trafik AI terdeteksi pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(!empty($report['ai_traffic']['all_time_leads_by_platform']))
                <div style="margin-top:8px;display:flex;gap:6px;flex-wrap:wrap;">
                    <span style="font-size:11px;color:var(--muted);align-self:center;">Total Leads AI (Semua Waktu):</span>
                    @foreach($report['ai_traffic']['all_time_leads_by_platform'] as $al)
                        <span class="pill pill-closed">{{ $al['platform'] }}: {{ number_format($al['count']) }} leads</span>
                    @endforeach
                </div>
                @endif
            </section>

            <div class="chart-card">
                <div class="chart-card-head">
                    <h2 class="chart-card-title">Tren Visual Konversi</h2>
                    <div class="chart-card-legend">
                        <span><span class="legend-dot" style="background:#3b6ef8;"></span>Pengunjung</span>
                        <span><span class="legend-dot" style="background:#16a34a;"></span>WA Leads</span>
                    </div>
                </div>
                <div class="chart-card-body" style="height:230px;">
                    <canvas id="printTrendChart"></canvas>
                </div>
            </div>

            <div class="two-col">
                <div class="chart-card">
                    <div class="chart-card-head">
                        <h2 class="chart-card-title">Sebaran Lokasi Leads</h2>
                    </div>
                    <div class="chart-card-body" style="height:220px;">
                        <canvas id="printGeoChart"></canvas>
                        @if(empty($report['geo_leads']))
                        <div style="text-align:center;color:var(--muted);padding-top:75px;font-size:12px;">Belum ada data lokasi leads</div>
                        @endif
                    </div>
                </div>
                <div class="chart-card">
                    <div class="chart-card-head">
                        <h2 class="chart-card-title">Sumber Leads (UTM)</h2>
                    </div>
                    <div class="chart-card-body" style="height:220px;">
                        <canvas id="printUtmChart"></canvas>
                        @if(empty($report['utm_leads']))
                        <div style="text-align:center;color:var(--muted);padding-top:75px;font-size:12px;">Belum ada data UTM source</div>
                        @endif
                    </div>
                </div>
            </div>

            @if(count($report['daily_rows']) > 0)
            <section class="sec">
                <h2 class="sec-title">Tren Harian</h2>
                <div class="tbl-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th class="num">Pengunjung</th>
                                <th class="num">Tayangan</th>
                                <th class="num">Klik WA</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($report['daily_rows'] as $row)
                            <tr>
                                <td>{{ $row['date_label'] }}</td>
                                <td class="num">{{ number_format($row['visitors']) }}</td>
                                <td class="num">{{ number_format($row['page_views']) }}</td>
                                <td class="num">{{ number_format($row['wa_clicks']) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
            @endif

            <div class="two-col">
                <section class="sec">
                    <h2 class="sec-title">Halaman Terpopuler</h2>
                    <div class="tbl-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Halaman</th>
                                    <th class="num">Tayangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($report['popular_pages'] as $p)
                                <tr>
                                    <td>
                                        {{ $p['name'] }}
                                        <span class="sub-text">{{ $p['path'] }}</span>
                                    </td>
                                    <td class="num">{{ number_format($p['views']) }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="2" style="color:var(--muted);text-align:center;">Belum ada data</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="sec">
                    <h2 class="sec-title">Konten Blog Teratas</h2>
                    <div class="tbl-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Artikel</th>
                                    <th class="num">Tayangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($report['popular_blogs'] as $b)
                                <tr>
                                    <td>
                                        {{ \Illuminate\Support\Str::limit($b['title'], 55) }}
                                        <span class="sub-text">{{ $b['slug'] }}</span>
                                    </td>
                                    <td class="num">{{ number_format($b['views']) }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="2" style="color:var(--muted);text-align:center;">Belum ada data</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            @if($report['meta']['include_leads'])
            <section class="sec" style="margin-top:8px;">
                <h2 class="sec-title">Laporan Leads ({{ number_format($report['leads_summary']['total']) }} Leads)</h2>
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px;">
                    <span class="pill pill-new">Baru: {{ $report['leads_summary']['new'] }}</span>
                    <span class="pill pill-contacted">Dihubungi: {{ $report['leads_summary']['contacted'] }}</span>
                    <span class="pill pill-closed">Selesai: {{ $report['leads_summary']['closed'] }}</span>
                </div>
                <div class="tbl-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Kontak &amp; Lokasi</th>
                                <th>Kebutuhan</th>
                                <th>Sumber</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($report['leads'] as $lead)
                            <tr>
                                <td style="white-space:nowrap;">{{ $lead['created_short'] }}</td>
                                <td>
                                    @php
                                        $waDigits = preg_replace('/[^0-9]/', '', (string) $lead['whatsapp']);
                                        if ($waDigits && str_starts_with($waDigits, '0')) {
                                            $waDigits = '62' . substr($waDigits, 1);
                                        }
                                    @endphp
                                    <strong>{{ $lead['name'] }}</strong>
                                    @if($waDigits)
                                        <span class="sub-text"><a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener" class="wa-link">{{ $lead['whatsapp'] }}</a></span>
                                    @else
                                        <span class="sub-text">{{ $lead['whatsapp'] }}</span>
                                    @endif
                                    <span class="sub-text">{{ $lead['location'] }}</span>
                                </td>
                                <td>{{ $lead['requirements'] }}</td>
                                <td>
                                    {{ $lead['utm_source'] }}
                                    @if($lead['utm_campaign'] !== '-')
                                        <span class="sub-text">{{ $lead['utm_campaign'] }}</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $pillCls = match($lead['status']) {
                                            'contacted' => 'pill-contacted',
                                            'closed' => 'pill-closed',
                                            default => 'pill-new',
                                        };
                                    @endphp
                                    <span class="pill {{ $pillCls }}">{{ $lead['status_label'] }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" style="color:var(--muted);text-align:center;">Tidak ada leads pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
            @endif

            <footer class="report-footer">
                <span>{{ $report['company']['name'] }}</span>
                <span>{{ $report['company']['phone'] ? $report['company']['phone'] . ' · ' : '' }}{{ $report['company']['email'] }}</span>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const dailyRows = @json($report['daily_rows'] ?? []);
        const geoLeads  = @json($report['geo_leads'] ?? []);
        const utmLeads  = @json($report['utm_leads'] ?? []);
        const aiList    = @json($report['ai_traffic']['by_platform'] ?? []);
        const palette   = ['#3b6ef8','#22c55e','#f59e0b','#ef4444','#8b5cf6','#06b6d4','#ec4899','#84cc16'];

        if (dailyRows.length > 0 && document.getElementById('printTrendChart')) {
            new Chart(document.getElementById('printTrendChart').getContext('2d'), {
                type: 'line',
                data: {
                    labels: dailyRows.map(r => r.date_label),
                    datasets: [
                        {
                            label: 'Pengunjung',
                            data: dailyRows.map(r => r.visitors),
                            borderColor: '#3b6ef8',
                            backgroundColor: 'rgba(59,110,248,0.1)',
                            tension: 0.35,
                            fill: true,
                            pointRadius: 3,
                            borderWidth: 2.2,
                        },
                        {
                            label: 'WA Leads',
                            data: dailyRows.map(r => r.wa_clicks),
                            borderColor: '#16a34a',
                            backgroundColor: 'rgba(22,163,74,0.08)',
                            tension: 0.35,
                            fill: true,
                            pointRadius: 3,
                            borderWidth: 2,
                            borderDash: [5, 4],
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { color: 'rgba(15,23,42,0.06)' }, ticks: { color: '#64748b', font: { size: 10 } } },
                        y: { beginAtZero: true, grid: { color: 'rgba(15,23,42,0.06)' }, ticks: { precision: 0, color: '#64748b', font: { size: 10 } } }
                    }
                }
            });
        }

        if (geoLeads.length > 0 && document.getElementById('printGeoChart')) {
            new Chart(document.getElementById('printGeoChart').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: geoLeads.slice(0, 7).map(g => g.region),
                    datasets: [{
                        label: 'Leads',
                        data: geoLeads.slice(0, 7).map(g => g.total),
                        backgroundColor: geoLeads.slice(0, 7).map((_, i) => palette[i % palette.length]),
                        borderRadius: 6,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { beginAtZero: true, grid: { color: 'rgba(15,23,42,0.06)' }, ticks: { precision: 0, font: { size: 10 } } },
                        y: { grid: { display: false }, ticks: { color: '#0f172a', font: { size: 10 } } }
                    }
                }
            });
        }

        if (utmLeads.length > 0 && document.getElementById('printUtmChart')) {
            new Chart(document.getElementById('printUtmChart').getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: utmLeads.map(u => u.source + ' (' + u.total + ')'),
                    datasets: [{
                        data: utmLeads.map(u => u.total),
                        backgroundColor: utmLeads.map((_, i) => palette[i % palette.length]),
                        borderColor: '#ffffff',
                        borderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 10, padding: 8, font: { size: 10 } }
                        }
                    }
                }
            });
        }

        if (aiList.length > 0 && document.getElementById('printAiChart')) {
            new Chart(document.getElementById('printAiChart').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: aiList.map(a => a.platform),
                    datasets: [
                        {
                            label: 'Pengunjung AI',
                            data: aiList.map(a => a.visitors),
                            backgroundColor: 'rgba(15,36,83,0.88)',
                            borderRadius: 6,
                        },
                        {
                            label: 'Leads AI',
                            data: aiList.map(a => a.leads),
                            backgroundColor: 'rgba(22,163,74,0.88)',
                            borderRadius: 6,
                        }
                    ]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top', labels: { boxWidth: 10, font: { size: 10 } } }
                    },
                    scales: {
                        x: { beginAtZero: true, grid: { color: 'rgba(15,23,42,0.06)' }, ticks: { precision: 0, font: { size: 10 } } },
                        y: { grid: { display: false }, ticks: { color: '#0f172a', font: { size: 10 } } }
                    }
                }
            });
        }
    });
    </script>
</body>
</html>
