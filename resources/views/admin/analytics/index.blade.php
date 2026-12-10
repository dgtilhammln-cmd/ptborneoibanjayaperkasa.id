@extends('layouts.app')

@section('title', 'Analitik')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    :root {
        --bg-base:           #f0f2f7;
        --bg-surface:        #ffffff;
        --bg-surface-2:      #f7f8fc;
        --border:            #e4e8f0;
        --border-strong:     #d0d6e4;
        --text-primary:      #0f1724;
        --text-secondary:    #5a6478;
        --text-muted:        #9aa3b8;
        --accent:            #3b6ef8;
        --accent-soft:       #eef2ff;
        --accent-green:      #22c55e;
        --accent-green-soft: #f0fdf4;
        --accent-red:        #ef4444;
        --accent-red-soft:   #fef2f2;
        --accent-amber:      #f59e0b;
        --accent-amber-soft: #fffbeb;
        --shadow-sm: 0 1px 3px rgba(15,23,36,.06), 0 1px 2px rgba(15,23,36,.04);
        --shadow-md: 0 4px 16px rgba(15,23,36,.08), 0 2px 6px rgba(15,23,36,.04);
        --r: 16px; --r-sm: 10px; --r-xs: 8px;
    }

    * { box-sizing: border-box; }
    a, a:hover { text-decoration: none !important; outline: none; }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: var(--bg-base); }
    ::-webkit-scrollbar-thumb { background: var(--border-strong); border-radius: 10px; }

    body {
        background: var(--bg-base);
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--text-primary);
        -webkit-font-smoothing: antialiased;
    }

    /* ── Shell ── */
    .ps { padding: 2rem 2.5rem; max-width: 1320px; margin: 0 auto; }

    /* ── Breadcrumb ── */
    .bc { display:flex; align-items:center; gap:6px; font-size:.75rem; color:var(--text-muted); margin-bottom:1.5rem; }
    .bc a { color:var(--text-muted); transition:color .2s; } .bc a:hover { color:var(--accent); }
    .bc .sep { color:var(--border-strong); } .bc .cur { color:var(--text-secondary); font-weight:600; }

    /* ── Page Header ── */
    .ph { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem; }
    .ph h1 { font-size:1.55rem; font-weight:800; letter-spacing:-.5px; margin:0 0 4px; }
    .ph p { font-size:.82rem; color:var(--text-secondary); margin:0; }

    /* ── Period Filter ── */
    .filter-wrap { display:flex; align-items:center; gap:.75rem; flex-wrap:wrap; }
    .period-group { display:flex; background:var(--bg-surface); border:1px solid var(--border); border-radius:var(--r-sm); overflow:hidden; box-shadow:var(--shadow-sm); }
    .period-btn {
        padding:9px 16px; font-family:'Plus Jakarta Sans',sans-serif; font-size:.78rem; font-weight:700;
        color:var(--text-secondary); background:transparent; border:none; cursor:pointer;
        border-right:1px solid var(--border); transition:all .2s; white-space:nowrap;
    }
    .period-btn:last-child { border-right:none; }
    .period-btn:hover { background:var(--bg-surface-2); color:var(--accent); }
    .period-btn.active { background:var(--accent); color:#fff; box-shadow:inset 0 1px 3px rgba(0,0,0,.1); }

    .date-form { display:flex; align-items:center; gap:6px; background:var(--bg-surface); border:1px solid var(--border); border-radius:var(--r-sm); padding:5px 8px; box-shadow:var(--shadow-sm); }
    .date-inp {
        background:var(--bg-surface-2); border:1px solid var(--border); border-radius:var(--r-xs);
        padding:6px 10px; font-size:.78rem; font-family:'Plus Jakarta Sans',sans-serif;
        color:var(--text-primary); outline:none; transition:border-color .2s;
    }
    .date-inp:focus { border-color:var(--accent); box-shadow:0 0 0 2px rgba(59,110,248,.1); }
    .date-sep { font-size:.72rem; color:var(--text-muted); font-weight:600; }
    .btn-filter {
        display:inline-flex; align-items:center; gap:5px;
        background:var(--accent); color:#fff; font-family:'Plus Jakarta Sans',sans-serif;
        font-weight:700; font-size:.75rem; padding:7px 14px; border-radius:var(--r-xs);
        border:none; cursor:pointer; transition:all .2s;
    }
    .btn-filter:hover { background:#2c5ce8; }

    /* ── Stats Grid ── */
    .stats { display:grid; grid-template-columns:repeat(auto-fit, minmax(185px,1fr)); gap:1rem; margin-bottom:1.5rem; }
    .sc { background:var(--bg-surface); border:1px solid var(--border); border-radius:var(--r); padding:1.3rem 1.5rem; display:flex; align-items:center; gap:1rem; box-shadow:var(--shadow-sm); transition:box-shadow .2s,transform .2s; }
    .sc:hover { box-shadow:var(--shadow-md); transform:translateY(-1px); }
    .si { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.15rem; flex-shrink:0; }
    .si.blue   { background:var(--accent-soft); color:var(--accent); }
    .si.green  { background:var(--accent-green-soft); color:var(--accent-green); }
    .si.amber  { background:var(--accent-amber-soft); color:var(--accent-amber); }
    .si.red    { background:var(--accent-red-soft); color:var(--accent-red); }
    .si.indigo { background:#eef2ff; color:#0f2453; }
    .ai-pill-row { display:flex; flex-wrap:wrap; gap:8px; }
    .ai-mini-pill { display:inline-flex; align-items:center; gap:6px; padding:5px 11px; border-radius:999px; font-size:.73rem; font-weight:700; background:var(--bg-surface-2); border:1px solid var(--border); color:var(--text-primary); }
    .ai-mini-pill.brand { background:#eef2ff; border-color:rgba(30,58,138,.18); color:#0f2453; }
    .ai-mini-pill.green { background:var(--accent-green-soft); border-color:rgba(34,197,94,.25); color:#15803d; }
    .sv { font-size:1.65rem; font-weight:800; line-height:1; color:var(--text-primary); font-family:'Inter',sans-serif; }
    .sl { font-size:.67rem; color:var(--text-muted); margin-top:3px; text-transform:uppercase; letter-spacing:.8px; font-weight:600; }

    /* ── Card ── */
    .card-lux { background:var(--bg-surface); border:1px solid var(--border); border-radius:var(--r); box-shadow:var(--shadow-sm); overflow:hidden; }
    .card-head { padding:1.1rem 1.6rem; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; }
    .card-head h3 { font-size:.9rem; font-weight:700; margin:0; display:flex; align-items:center; gap:8px; }
    .live-dot { width:8px; height:8px; border-radius:50%; background:var(--accent-green); box-shadow:0 0 0 3px rgba(34,197,94,.15); animation:blink 1.6s infinite; }
    @keyframes blink { 0%,100%{opacity:1} 50%{opacity:.35} }

    /* ── Chart Container ── */
    .chart-wrap { padding:1.5rem 1.6rem; }
    .chart-box { position:relative; height:340px; }

    /* ── Legend Pills ── */
    .chart-legend { display:flex; align-items:center; gap:.75rem; flex-wrap:wrap; }
    .leg-item { display:flex; align-items:center; gap:6px; font-size:.72rem; font-weight:600; color:var(--text-secondary); }
    .leg-dot { width:8px; height:8px; border-radius:50%; }

    /* ── Table ── */
    .tbl { width:100%; border-collapse:collapse; }
    .tbl thead th { padding:10px 18px; text-align:left; font-size:.68rem; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:1px; background:var(--bg-surface-2); border-bottom:1px solid var(--border); }
    .tbl thead th:last-child { text-align:right; }
    .tbl tbody tr { border-bottom:1px solid var(--border); transition:background .15s; }
    .tbl tbody tr:last-child { border-bottom:none; }
    .tbl tbody tr:hover { background:var(--bg-surface-2); }
    .tbl td { padding:13px 18px; vertical-align:middle; font-size:.84rem; color:var(--text-primary); }
    .tbl td:last-child { text-align:right; }

    /* ── Rank badge ── */
    .rank { width:24px; height:24px; border-radius:6px; background:var(--accent-soft); color:var(--accent); font-size:.68rem; font-weight:800; display:inline-flex; align-items:center; justify-content:center; font-family:'Inter',sans-serif; }
    .rank.g1 { background:var(--accent-soft); color:var(--accent); }
    .rank.g2 { background:var(--bg-surface-2); color:var(--text-secondary); }

    /* ── View count ── */
    .vc { font-size:.82rem; font-weight:700; color:var(--text-primary); font-family:'Inter',sans-serif; }
    .vc-bar-wrap { display:flex; align-items:center; gap:10px; }
    .vc-bar { flex:1; height:4px; background:var(--border); border-radius:10px; overflow:hidden; max-width:80px; }
    .vc-bar-fill { height:100%; border-radius:10px; background:var(--accent); }

    /* ── Empty ── */
    .empty-row td { padding:2.5rem; text-align:center; color:var(--text-muted); font-size:.82rem; }

    /* ── Grid 2col ── */
    .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; }

    /* ── Export Bar ── */
    .export-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        background: var(--bg-surface);
        border: 1px solid var(--border);
        border-radius: var(--r);
        padding: 14px 18px;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-sm);
    }
    .export-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .export-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #eef2ff;
        color: #0f2453;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .export-title {
        font-size: .84rem;
        font-weight: 700;
        color: var(--text-primary);
    }
    .export-sub {
        font-size: .72rem;
        color: var(--text-muted);
    }
    .export-controls {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .leads-toggle {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 13px;
        border-radius: var(--r-xs);
        border: 1px solid var(--border);
        background: var(--bg-surface-2);
        font-size: .78rem;
        font-weight: 600;
        color: var(--text-primary);
        cursor: pointer;
        user-select: none;
        transition: all .2s;
        margin: 0;
    }
    .leads-toggle:hover {
        border-color: #1e3a8a;
        background: #eff6ff;
    }
    .leads-toggle input[type="checkbox"] {
        width: 15px;
        height: 15px;
        accent-color: #0f2453;
        cursor: pointer;
    }
    .btn-exp {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: var(--r-xs);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .78rem;
        font-weight: 700;
        cursor: pointer;
        border: 1px solid var(--border);
        background: var(--bg-surface);
        color: var(--text-primary);
        transition: all .2s;
        white-space: nowrap;
    }
    .btn-exp:hover {
        border-color: #1e3a8a;
        color: #1e3a8a;
        background: #f8fafc;
        transform: translateY(-1px);
    }
    .btn-exp-pdf {
        background: #0f2453;
        border-color: #0f2453;
        color: #ffffff !important;
        box-shadow: 0 3px 10px rgba(15, 36, 83, 0.18);
    }
    .btn-exp-pdf:hover {
        background: #1e3a8a;
        border-color: #1e3a8a;
        color: #ffffff !important;
    }
    .btn-exp:disabled {
        opacity: 0.65;
        cursor: wait;
        transform: none;
    }

    /* ── Animations ── */
    @keyframes fadeUp { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:translateY(0)} }
    .fu { animation:fadeUp .35s ease-out both; }

    @media(max-width:900px) { .grid-2 { grid-template-columns:1fr; } }
    @media(max-width:768px) {
        .ps{padding:1rem;}
        .stats{grid-template-columns:1fr 1fr;}
        .ph{flex-direction:column;align-items:flex-start;}
        .filter-wrap{flex-direction:column;align-items:flex-start;}
        .date-form{flex-wrap:wrap;width:100%;}
        .export-bar{padding:14px;}
        .export-controls{width:100%;}
        .leads-toggle{width:100%;}
    }
</style>

<div class="ps">

    {{-- Breadcrumb --}}
    <nav class="bc fu" style="animation-delay:.05s">
        <a href="#"><i class="mdi mdi-home-outline"></i></a>
        <span class="sep">/</span>
        <span class="cur">Analitik</span>
    </nav>

    {{-- Page Header --}}
    <div class="ph fu" style="animation-delay:.08s">
        <div>
            <h1>Laporan Analitik</h1>
            <p>Laporan performa konversi dan trafik secara realtime</p>
        </div>

        {{-- Period Filter --}}
        <div class="filter-wrap">
            <div class="period-group">
                <a href="{{ route('admin.analytics.index', ['period' => 'today']) }}"
                   class="period-btn {{ $period == 'today' ? 'active' : '' }}">Hari Ini</a>
                <a href="{{ route('admin.analytics.index', ['period' => '7d']) }}"
                   class="period-btn {{ $period == '7d' ? 'active' : '' }}">7 Hari</a>
                <a href="{{ route('admin.analytics.index', ['period' => '30d']) }}"
                   class="period-btn {{ $period == '30d' ? 'active' : '' }}">30 Hari</a>
            </div>
            <form action="{{ route('admin.analytics.index') }}" method="GET" class="date-form">
                <input type="hidden" name="period" value="{{ $period }}">
                <input type="date" name="start_date" class="date-inp" value="{{ request('start_date') }}">
                <span class="date-sep">—</span>
                <input type="date" name="end_date" class="date-inp" value="{{ request('end_date') }}">
                <button type="submit" class="btn-filter"><i class="mdi mdi-filter-outline"></i> Filter</button>
            </form>
        </div>
    </div>

    {{-- Export Bar --}}
    <div class="export-bar fu" style="animation-delay:.1s">
        <div class="export-info">
            <div class="export-icon"><i class="mdi mdi-file-chart-outline"></i></div>
            <div>
                <div class="export-title">Ekspor Laporan Analitik</div>
                <div class="export-sub">Unduh laporan sesuai periode terpilih dalam format CSV atau PDF siap baca di HP &amp; cetak</div>
            </div>
        </div>
        <div class="export-controls">
            <label class="leads-toggle" for="includeLeadsExport">
                <input type="checkbox" id="includeLeadsExport" checked>
                <span>Sertakan Report Leads</span>
            </label>
            <button type="button" id="btnExportCsv" class="btn-exp">
                <i class="mdi mdi-file-delimited-outline" style="color:#16a34a;font-size:1rem;"></i>
                <span>Download CSV</span>
            </button>
            <button type="button" id="btnExportPdf" class="btn-exp btn-exp-pdf">
                <i class="mdi mdi-file-pdf-box" style="font-size:1rem;"></i>
                <span>Download PDF</span>
            </button>
            <button type="button" id="btnPrintPreview" class="btn-exp" title="Buka Pratinjau & Cetak">
                <i class="mdi mdi-printer-outline" style="font-size:1rem;"></i>
                <span>Pratinjau</span>
            </button>
        </div>
    </div>

    {{-- Stats Cards --}}
    @php
        $periodLabel = (request('start_date') || request('end_date'))
            ? 'Rentang custom'
            : match($period) {
                'today' => 'Hari ini',
                '7d'    => '7 hari terakhir',
                '30d'   => '30 hari terakhir',
                '90d'   => '90 hari terakhir',
                '1y'    => '12 bulan terakhir',
                default => 'Periode terpilih',
            };

        $waClicks    = $stats['cta_clicks']['by_type']->where('cta_type', 'whatsapp')->first()->clicks ?? 0;
        $aiTraffic   = $stats['ai_traffic'] ?? [
            'visitors_period' => 0, 'visitors_total' => 0,
            'page_views_period' => 0, 'page_views_total' => 0,
            'leads_period' => 0, 'leads_total' => 0,
            'by_platform' => collect(), 'all_time_leads_by_platform' => collect(), 'top_landing_pages' => collect(),
        ];
        try {
            $totalLeads = \App\Models\Lead::count();
            $newLeads   = \App\Models\Lead::where('status', 'new')->count();
        } catch (\Exception $e) {
            $totalLeads = 0;
            $newLeads   = 0;
        }

        $stat_items = [
            ['label' => 'Pengunjung',        'val' => $stats['visitors']['period'],       'icon' => 'mdi-account-group-outline', 'color' => 'blue',   'sub' => $periodLabel],
            ['label' => 'Tampilan Halaman',  'val' => $stats['page_views']['period'],     'icon' => 'mdi-eye-outline',           'color' => 'green',  'sub' => $periodLabel],
            ['label' => 'Pengunjung dari AI','val' => $aiTraffic['visitors_period'],      'icon' => 'mdi-robot-outline',         'color' => 'indigo', 'sub' => 'Leads AI: ' . number_format($aiTraffic['leads_period']) . ' · Total: ' . number_format($aiTraffic['leads_total'])],
            ['label' => 'WA Leads (Klik)',   'val' => $waClicks,                          'icon' => 'mdi-whatsapp',              'color' => 'green',  'sub' => $periodLabel],
            ['label' => 'Leads Tersimpan',   'val' => $totalLeads,                        'icon' => 'mdi-account-star-outline',  'color' => 'amber',  'sub' => 'Baru: ' . number_format($newLeads)],
        ];
    @endphp

    <div class="stats fu" style="animation-delay:.12s">
        @foreach($stat_items as $item)
            <div class="sc">
                <div class="si {{ $item['color'] }}"><i class="mdi {{ $item['icon'] }}"></i></div>
                <div>
                    <div class="sv">{{ number_format($item['val']) }}</div>
                    <div class="sl">{{ $item['label'] }}</div>
                    <div style="font-size:.67rem;color:var(--text-muted);margin-top:1px;">{{ $item['sub'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Trend Chart --}}
    <div class="card-lux fu" style="animation-delay:.16s;margin-bottom:1.25rem;">
        <div class="card-head">
            <h3><span class="live-dot"></span> Tren Visual Konversi</h3>
            <div class="chart-legend">
                <div class="leg-item"><div class="leg-dot" style="background:#3b6ef8;"></div> Pengunjung</div>
                <div class="leg-item"><div class="leg-dot" style="background:#22c55e;"></div> WA Leads</div>
            </div>
        </div>
        <div class="chart-wrap">
            <div class="chart-box">
                <canvas id="unifiedChart"></canvas>
            </div>
        </div>
    </div>

    {{-- AI Traffic Card (ChatGPT, Perplexity, Gemini, Claude, dll) --}}
    <div class="card-lux fu" style="animation-delay:.17s;margin-bottom:1.25rem;">
        <div class="card-head">
            <div>
                <h3><i class="mdi mdi-robot-outline" style="color:#0f2453;"></i> Trafik Pengunjung dari AI (UTM &amp; Referral)</h3>
                <div style="font-size:.72rem;color:var(--text-muted);margin-top:2px;">Melacak pengunjung &amp; leads dari ChatGPT, Perplexity, Google Gemini, Claude, Copilot, Grok, DeepSeek, dll.</div>
            </div>
            <div class="ai-pill-row">
                <span class="ai-mini-pill brand">Pengunjung AI ({{ $periodLabel }}): {{ number_format($aiTraffic['visitors_period']) }}</span>
                <span class="ai-mini-pill">Tayangan AI: {{ number_format($aiTraffic['page_views_period']) }}</span>
                <span class="ai-mini-pill green">Leads AI ({{ $periodLabel }}): {{ number_format($aiTraffic['leads_period']) }}</span>
                <span class="ai-mini-pill green">Total Leads AI: {{ number_format($aiTraffic['leads_total']) }}</span>
            </div>
        </div>

        <div class="grid-2" style="gap:0;">
            {{-- Left: Breakdown per Platform AI --}}
            <div style="border-right:1px solid var(--border);">
                <div style="padding:12px 18px;background:var(--bg-surface-2);border-bottom:1px solid var(--border);font-size:.74rem;font-weight:700;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.6px;">
                    Rincian Per Platform AI ({{ $periodLabel }})
                </div>
                <div class="table-responsive">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>Platform AI</th>
                                <th style="text-align:right;">Pengunjung</th>
                                <th style="text-align:right;">Tayangan</th>
                                <th style="text-align:right;">Leads</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($aiTraffic['by_platform'] as $ai)
                                <tr>
                                    <td>
                                        <span style="font-weight:700;color:#0f2453;">{{ $ai['platform'] }}</span>
                                    </td>
                                    <td style="text-align:right;font-weight:700;">{{ number_format($ai['visitors']) }}</td>
                                    <td style="text-align:right;">{{ number_format($ai['page_views']) }}</td>
                                    <td style="text-align:right;font-weight:700;color:#16a34a;">{{ number_format($ai['leads']) }}</td>
                                </tr>
                            @empty
                                <tr class="empty-row">
                                    <td colspan="4">Belum ada trafik AI terdeteksi pada {{ strtolower($periodLabel) }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(count($aiTraffic['all_time_leads_by_platform']) > 0)
                    <div style="padding:12px 18px;border-top:1px solid var(--border);background:#fafbfd;">
                        <div style="font-size:.7rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;">
                            Total Leads AI Tercatat di Leads Tracker (Semua Waktu)
                        </div>
                        <div class="ai-pill-row">
                            @foreach($aiTraffic['all_time_leads_by_platform'] as $al)
                                <span class="ai-mini-pill green">{{ $al['platform'] }}: {{ number_format($al['count']) }} leads</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Right: Halaman Masuk Terpopuler dari AI --}}
            <div>
                <div style="padding:12px 18px;background:var(--bg-surface-2);border-bottom:1px solid var(--border);font-size:.74rem;font-weight:700;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.6px;">
                    Halaman Tujuan Pengunjung AI
                </div>
                <div class="table-responsive">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>Halaman</th>
                                <th style="text-align:right;">Tayangan AI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($aiTraffic['top_landing_pages'] as $lp)
                                <tr>
                                    <td>
                                        <div style="font-weight:600;font-size:.82rem;">{{ $lp['name'] }}</div>
                                        <div style="font-size:.68rem;color:var(--text-muted);font-family:'Inter',sans-serif;">{{ $lp['path'] }}</div>
                                    </td>
                                    <td style="text-align:right;font-weight:700;">{{ number_format($lp['views']) }}</td>
                                </tr>
                            @empty
                                <tr class="empty-row">
                                    <td colspan="2">Belum ada halaman masuk dari AI pada periode ini</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Geolocation Chart --}}
    @php
        $geoLeads = \App\Models\Lead::selectRaw('TRIM(SUBSTRING_INDEX(company_location, "-", -1)) as region, COUNT(*) as total')
            ->whereNotNull('company_location')
            ->groupBy('region')
            ->orderByDesc('total')
            ->limit(10)
            ->get();
        $geoLeadsLabels = $geoLeads->pluck('region')->map(fn($r) => trim($r))->toArray();
        $geoLeadsData   = $geoLeads->pluck('total')->toArray();

        // UTM Source breakdown from leads
        $utmSources = \App\Models\Lead::selectRaw('COALESCE(utm_source, "Organik") as source, COUNT(*) as total')
            ->groupBy('source')
            ->orderByDesc('total')
            ->limit(8)
            ->get();
        $utmLabels = $utmSources->pluck('source')->toArray();
        $utmData   = $utmSources->pluck('total')->toArray();
    @endphp

    <div class="grid-2 fu" style="animation-delay:.18s;margin-bottom:1.25rem;">
        {{-- Geolocation Bar Chart --}}
        <div class="card-lux">
            <div class="card-head">
                <h3><i class="mdi mdi-map-marker-radius-outline" style="color:#3b6ef8;"></i> Sebaran Lokasi Leads</h3>
            </div>
            <div class="chart-wrap" style="padding:1.2rem;">
                <div class="chart-box" style="height:250px;">
                    <canvas id="geoChart"></canvas>
                </div>
                @if(count($geoLeadsData) === 0)
                    <div style="text-align:center;color:var(--text-muted);padding:30px 0;font-size:.83rem;"><i class="mdi mdi-map-marker-off-outline" style="font-size:2rem;display:block;margin-bottom:6px;"></i>Belum ada data lokasi leads</div>
                @endif
            </div>
        </div>

        {{-- UTM Source Doughnut Chart --}}
        <div class="card-lux">
            <div class="card-head">
                <h3><i class="mdi mdi-source-branch" style="color:#22c55e;"></i> Sumber Leads (UTM)</h3>
            </div>
            <div class="chart-wrap" style="padding:1.2rem;">
                <div style="position:relative;height:250px;display:flex;align-items:center;justify-content:center;">
                    <canvas id="utmChart"></canvas>
                </div>
                @if(count($utmData) === 0)
                    <div style="text-align:center;color:var(--text-muted);padding:30px 0;font-size:.83rem;"><i class="mdi mdi-chart-pie-outline" style="font-size:2rem;display:block;margin-bottom:6px;"></i>Belum ada data UTM source</div>
                @endif
            </div>
        </div>
    </div>

    {{-- Tables --}}
    <div class="grid-2 fu" style="animation-delay:.2s">

        {{-- Halaman Terpopuler --}}
        <div class="card-lux">
            <div class="card-head">
                <h3><i class="mdi mdi-fire" style="color:var(--accent-red);"></i> Halaman Terpopuler</h3>
            </div>
            <div class="table-responsive">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th style="width:36px">#</th>
                            <th>Halaman</th>
                            <th>Tayangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stats['page_views']['popular_pages'] as $i => $page)
                            <tr>
                                <td><span class="rank {{ $i < 3 ? 'g1' : 'g2' }}">{{ $i + 1 }}</span></td>
                                <td>
                                    <div style="font-weight:600;font-size:.83rem;">{{ $page->page_name ?: $page->page_path }}</div>
                                    @if($page->page_name)
                                        <div style="font-size:.68rem;color:var(--text-muted);font-family:'Inter',sans-serif;">{{ $page->page_path }}</div>
                                    @endif
                                </td>
                                <td>
                                    @php $maxPV = $stats['page_views']['popular_pages']->max('views'); @endphp
                                    <div class="vc-bar-wrap" style="justify-content:flex-end;">
                                        <div class="vc-bar">
                                            <div class="vc-bar-fill" style="width:{{ $maxPV ? round(($page->views / $maxPV) * 100) : 0 }}%;"></div>
                                        </div>
                                        <span class="vc">{{ number_format($page->views) }}</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="empty-row"><td colspan="3"><i class="mdi mdi-chart-line" style="font-size:1.4rem;display:block;margin-bottom:6px;"></i>Belum ada data halaman</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Blog Teratas --}}
        <div class="card-lux">
            <div class="card-head">
                <h3><i class="mdi mdi-newspaper-variant-outline" style="color:var(--accent);"></i> Konten Blog Teratas</h3>
            </div>
            <div class="table-responsive">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th style="width:36px">#</th>
                            <th>Judul Artikel</th>
                            <th>Tayangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stats['blog_views']['popular_blogs'] as $i => $blogView)
                            <tr>
                                <td><span class="rank {{ $i < 3 ? 'g1' : 'g2' }}">{{ $i + 1 }}</span></td>
                                <td>
                                    <div style="font-weight:600;font-size:.83rem;">
                                        {{ optional($blogView->blog)->title ?? 'Blog ID: ' . $blogView->blog_id }}
                                    </div>
                                    @if(optional($blogView->blog)->slug)
                                        <div style="font-size:.68rem;color:var(--text-muted);font-family:'Inter',sans-serif;">/blog/{{ $blogView->blog->slug }}</div>
                                    @endif
                                </td>
                                <td>
                                    @php $maxBV = $stats['blog_views']['popular_blogs']->max('views'); @endphp
                                    <div class="vc-bar-wrap" style="justify-content:flex-end;">
                                        <div class="vc-bar">
                                            <div class="vc-bar-fill" style="width:{{ $maxBV ? round(($blogView->views / $maxBV) * 100) : 0 }}%;background:var(--accent-green);"></div>
                                        </div>
                                        <span class="vc">{{ number_format($blogView->views) }}</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="empty-row"><td colspan="3"><i class="mdi mdi-newspaper-variant-multiple-outline" style="font-size:1.4rem;display:block;margin-bottom:6px;"></i>Belum ada data artikel</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.8.2/dist/jspdf.plugin.autotable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // === EXPORT HANDLERS (CSV, Branded PDF, Print Preview) ===
    const exportConfig = {
        period: @json($period),
        startDate: @json(request('start_date')),
        endDate: @json(request('end_date')),
        csvUrl: @json(route('admin.analytics.export.csv')),
        jsonUrl: @json(route('admin.analytics.export.json')),
        printUrl: @json(route('admin.analytics.report.print')),
    };

    function buildExportQueryUrl(baseUrl) {
        const params = new URLSearchParams();
        if (exportConfig.period) params.set('period', exportConfig.period);
        if (exportConfig.startDate) params.set('start_date', exportConfig.startDate);
        if (exportConfig.endDate) params.set('end_date', exportConfig.endDate);
        const includeLeads = document.getElementById('includeLeadsExport')?.checked ? '1' : '0';
        params.set('include_leads', includeLeads);
        return baseUrl + '?' + params.toString();
    }

    document.getElementById('btnExportCsv')?.addEventListener('click', function () {
        window.location.href = buildExportQueryUrl(exportConfig.csvUrl);
    });

    document.getElementById('btnPrintPreview')?.addEventListener('click', function () {
        window.open(buildExportQueryUrl(exportConfig.printUrl), '_blank', 'noopener');
    });

    function loadLogoAsPngDataUrl(url) {
        return new Promise(function (resolve) {
            if (!url) return resolve(null);
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = function () {
                try {
                    const scale = 2;
                    const w = (img.naturalWidth || 200) * scale;
                    const h = (img.naturalHeight || 60) * scale;
                    const canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, w, h);
                    resolve({
                        dataUrl: canvas.toDataURL('image/png'),
                        ratio: (img.naturalWidth || 200) / (img.naturalHeight || 60),
                    });
                } catch (e) {
                    resolve(null);
                }
            };
            img.onerror = function () { resolve(null); };
            img.src = url;
        });
    }

    function formatNum(n) {
        return Number(n || 0).toLocaleString('id-ID');
    }

    function renderChartToPng(width, height, chartConfig) {
        return new Promise(function (resolve) {
            if (typeof Chart === 'undefined') return resolve(null);
            const canvas = document.createElement('canvas');
            const scale = 2.5;
            canvas.width = Math.round(width * scale);
            canvas.height = Math.round(height * scale);
            canvas.style.width = width + 'px';
            canvas.style.height = height + 'px';
            canvas.style.position = 'fixed';
            canvas.style.left = '-99999px';
            document.body.appendChild(canvas);

            const ctx = canvas.getContext('2d');
            ctx.scale(scale, scale);

            const whiteBgPlugin = {
                id: 'pdfWhiteBg',
                beforeDraw: function (chart) {
                    const c = chart.ctx;
                    c.save();
                    c.fillStyle = '#ffffff';
                    c.fillRect(0, 0, chart.width, chart.height);
                    c.restore();
                }
            };

            const cfg = {
                ...chartConfig,
                options: {
                    ...(chartConfig.options || {}),
                    responsive: false,
                    animation: false,
                    devicePixelRatio: 1,
                },
                plugins: [whiteBgPlugin, ...(chartConfig.plugins || [])],
            };

            const instance = new Chart(ctx, cfg);
            try {
                const url = canvas.toDataURL('image/png');
                instance.destroy();
                canvas.remove();
                resolve(url);
            } catch (e) {
                try { instance.destroy(); } catch (_) {}
                canvas.remove();
                resolve(null);
            }
        });
    }

    function toWaMeUrl(phone) {
        let digits = String(phone || '').replace(/[^0-9]/g, '');
        if (!digits) return null;
        if (digits.startsWith('0')) digits = '62' + digits.slice(1);
        return 'https://wa.me/' + digits;
    }

    document.getElementById('btnExportPdf')?.addEventListener('click', async function () {
        const btn = this;
        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> <span>Menyiapkan PDF...</span>';

        try {
            if (!window.jspdf || !window.jspdf.jsPDF) {
                throw new Error('Library PDF belum termuat. Periksa koneksi internet Anda.');
            }

            const res = await fetch(buildExportQueryUrl(exportConfig.jsonUrl), {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) throw new Error('Gagal mengambil data laporan (' + res.status + ')');
            const data = await res.json();

            const logoInfo = await loadLogoAsPngDataUrl(data.company.logo_url);

            // Render High-DPI Offscreen Charts matching Dashboard Cards
            const dailyLabels = (data.daily_rows || []).map(r => r.date_label);
            const dailyVis    = (data.daily_rows || []).map(r => r.visitors);
            const dailyWa     = (data.daily_rows || []).map(r => r.wa_clicks);

            const trendPng = dailyLabels.length > 0 ? await renderChartToPng(820, 260, {
                type: 'line',
                data: {
                    labels: dailyLabels,
                    datasets: [
                        {
                            label: 'Pengunjung',
                            data: dailyVis,
                            borderColor: '#3b6ef8',
                            backgroundColor: 'rgba(59,110,248,0.10)',
                            tension: 0.35,
                            fill: true,
                            pointRadius: 3.5,
                            pointBackgroundColor: '#3b6ef8',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 1.5,
                            borderWidth: 2.5,
                        },
                        {
                            label: 'WA Leads',
                            data: dailyWa,
                            borderColor: '#22c55e',
                            backgroundColor: 'rgba(34,197,94,0.08)',
                            tension: 0.35,
                            fill: true,
                            pointRadius: 3.5,
                            pointBackgroundColor: '#22c55e',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 1.5,
                            borderWidth: 2,
                            borderDash: [5, 4],
                        }
                    ]
                },
                options: {
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { color: 'rgba(15,23,42,0.06)' }, ticks: { color: '#64748b', font: { size: 11 } } },
                        y: { beginAtZero: true, grid: { color: 'rgba(15,23,42,0.06)' }, ticks: { color: '#64748b', precision: 0, font: { size: 11 } } }
                    }
                }
            }) : null;

            const aiPlatforms = (data.ai_traffic && data.ai_traffic.by_platform) ? data.ai_traffic.by_platform : [];
            const aiChartPng = aiPlatforms.length > 0 ? await renderChartToPng(820, 210, {
                type: 'bar',
                data: {
                    labels: aiPlatforms.map(a => a.platform),
                    datasets: [
                        {
                            label: 'Pengunjung AI',
                            data: aiPlatforms.map(a => a.visitors),
                            backgroundColor: 'rgba(15,36,83,0.88)',
                            borderRadius: 6,
                        },
                        {
                            label: 'Leads AI',
                            data: aiPlatforms.map(a => a.leads),
                            backgroundColor: 'rgba(34,197,94,0.88)',
                            borderRadius: 6,
                        }
                    ]
                },
                options: {
                    indexAxis: 'y',
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: { boxWidth: 10, font: { size: 11 }, color: '#334155' }
                        }
                    },
                    scales: {
                        x: { beginAtZero: true, grid: { color: 'rgba(15,23,42,0.06)' }, ticks: { precision: 0, color: '#64748b', font: { size: 11 } } },
                        y: { grid: { display: false }, ticks: { color: '#0f172a', font: { size: 11, weight: '600' } } }
                    }
                }
            }) : null;

            const geoLeads = data.geo_leads || [];
            const geoPalette = ['#3b6ef8','#22c55e','#f59e0b','#ef4444','#8b5cf6','#06b6d4','#ec4899','#84cc16'];
            const geoPng = geoLeads.length > 0 ? await renderChartToPng(420, 250, {
                type: 'bar',
                data: {
                    labels: geoLeads.slice(0, 7).map(g => g.region),
                    datasets: [{
                        label: 'Leads',
                        data: geoLeads.slice(0, 7).map(g => g.total),
                        backgroundColor: geoLeads.slice(0, 7).map((_, i) => geoPalette[i % geoPalette.length]),
                        borderRadius: 6,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { beginAtZero: true, grid: { color: 'rgba(15,23,42,0.06)' }, ticks: { precision: 0, color: '#64748b', font: { size: 11 } } },
                        y: { grid: { display: false }, ticks: { color: '#0f172a', font: { size: 11, weight: '600' } } }
                    }
                }
            }) : null;

            const utmLeads = data.utm_leads || [];
            const utmPng = utmLeads.length > 0 ? await renderChartToPng(420, 250, {
                type: 'doughnut',
                data: {
                    labels: utmLeads.map(u => u.source + ' (' + u.total + ')'),
                    datasets: [{
                        data: utmLeads.map(u => u.total),
                        backgroundColor: utmLeads.map((_, i) => geoPalette[i % geoPalette.length]),
                        borderColor: '#ffffff',
                        borderWidth: 2,
                    }]
                },
                options: {
                    cutout: '62%',
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',
                            labels: { boxWidth: 10, padding: 10, font: { size: 11 }, color: '#334155' }
                        }
                    }
                }
            }) : null;

            const { jsPDF } = window.jspdf;
            const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });

            const pageW = 210;
            const pageH = 297;
            const marginX = 16;
            const contentW = pageW - marginX * 2; // 178mm

            // Brand Palette (PT Borneo Iban Jaya Perkasa)
            const NAVY  = [15, 36, 83];
            const BLUE  = [30, 58, 138];
            const INK   = [15, 23, 42];
            const INK2  = [51, 65, 85];
            const MUTED = [100, 116, 139];
            const BDR   = [226, 232, 240];
            const BG    = [248, 250, 252];
            const GREEN = [22, 163, 74];
            const AMBER = [217, 119, 6];

            // Top Brand Accent Strip
            doc.setFillColor(...NAVY);
            doc.rect(0, 0, pageW, 2.5, 'F');

            // Header Block
            let y = 11;
            let textLeftX = marginX;
            if (logoInfo && logoInfo.dataUrl) {
                const logoH = 10.5;
                const logoW = Math.min(36, logoH * logoInfo.ratio);
                doc.addImage(logoInfo.dataUrl, 'PNG', marginX, y, logoW, logoH);
                textLeftX = marginX + logoW + 4;
            }

            doc.setFont('helvetica', 'bold');
            doc.setFontSize(11);
            doc.setTextColor(...NAVY);
            doc.text(String(data.company.name || 'PT. Borneo Iban Jaya Perkasa'), textLeftX, y + 4.5);

            const siteUrl = String(data.company.website || '');
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(8.5);
            doc.setTextColor(...BLUE);
            doc.textWithLink(siteUrl, textLeftX, y + 9.2, { url: siteUrl });

            // Right Period Pill & Timestamp
            const periodText = 'Periode: ' + (data.meta.period_label || '');
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(8);
            const pillW = Math.min(72, doc.getTextWidth(periodText) + 8);
            const pillX = pageW - marginX - pillW;
            doc.setFillColor(239, 246, 255);
            doc.setDrawColor(191, 219, 254);
            doc.setLineWidth(0.25);
            doc.roundedRect(pillX, y + 0.5, pillW, 6.2, 2.5, 2.5, 'FD');
            doc.setTextColor(...BLUE);
            doc.text(periodText, pillX + pillW / 2, y + 4.6, { align: 'center' });

            doc.setFont('helvetica', 'normal');
            doc.setFontSize(7.8);
            doc.setTextColor(...MUTED);
            doc.text('Dicetak: ' + (data.meta.exported_at || ''), pageW - marginX, y + 10.2, { align: 'right' });

            y += 15;
            doc.setDrawColor(...BDR);
            doc.setLineWidth(0.3);
            doc.line(marginX, y, pageW - marginX, y);

            // Report Title
            y += 8;
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(15.5);
            doc.setTextColor(...INK);
            doc.text('Laporan Performa Digital & Analitik', marginX, y);

            y += 5.2;
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(9);
            doc.setTextColor(...MUTED);
            const subtitle = data.meta.include_leads
                ? 'Laporan interaktif mencakup grafik tren, trafik AI, sebaran leads, konten teratas & daftar leads.'
                : 'Laporan interaktif mencakup grafik tren visual, trafik AI, dan performa konten website.';
            doc.text(subtitle, marginX, y);

            // KPI Stat Cards (Row 1: 2 cards, Row 2: 2 cards, Row 3: 1 full-width AI Highlight Card)
            y += 6;
            const kpiGap = 3.5;
            const kpiW = (contentW - kpiGap) / 2;
            const kpiH = 19.5;
            const mainKpis = [
                {
                    label: 'PENGUNJUNG PERIODE',
                    value: formatNum(data.summary.visitors_period),
                    sub: 'Unik hari ini: ' + formatNum(data.summary.visitors_today) + '  ·  Total: ' + formatNum(data.summary.visitors_total),
                    accent: BLUE,
                },
                {
                    label: 'TAMPILAN HALAMAN',
                    value: formatNum(data.summary.page_views_period),
                    sub: 'Total keseluruhan: ' + formatNum(data.summary.page_views_total),
                    accent: GREEN,
                },
                {
                    label: 'KLIK WHATSAPP CTA',
                    value: formatNum(data.summary.wa_clicks_period),
                    sub: 'Total semua CTA periode: ' + formatNum(data.summary.cta_clicks_period),
                    accent: GREEN,
                },
                {
                    label: 'LEADS MASUK (PERIODE)',
                    value: formatNum(data.summary.leads_period),
                    sub: 'Total leads tersimpan: ' + formatNum(data.summary.leads_total),
                    accent: AMBER,
                },
            ];

            mainKpis.forEach(function (kpi, idx) {
                const col = idx % 2;
                const row = Math.floor(idx / 2);
                const x = marginX + col * (kpiW + kpiGap);
                const cy = y + row * (kpiH + kpiGap);

                doc.setFillColor(...BG);
                doc.setDrawColor(...BDR);
                doc.setLineWidth(0.3);
                doc.roundedRect(x, cy, kpiW, kpiH, 2.5, 2.5, 'FD');

                doc.setFillColor(...kpi.accent);
                doc.roundedRect(x, cy, kpiW, 1.3, 1, 1, 'F');

                doc.setFont('helvetica', 'bold');
                doc.setFontSize(7.5);
                doc.setTextColor(...MUTED);
                doc.text(kpi.label, x + 4, cy + 5.8);

                doc.setFont('helvetica', 'bold');
                doc.setFontSize(14);
                doc.setTextColor(...NAVY);
                doc.text(kpi.value, x + 4, cy + 12.2);

                doc.setFont('helvetica', 'normal');
                doc.setFontSize(7.3);
                doc.setTextColor(...MUTED);
                doc.text(kpi.sub, x + 4, cy + 16.8);
            });

            y += (kpiH * 2 + kpiGap * 2);

            // Full-width Highlight Card: Pengunjung dari AI
            const aiCardH = 18;
            doc.setFillColor(239, 246, 255);
            doc.setDrawColor(191, 219, 254);
            doc.setLineWidth(0.35);
            doc.roundedRect(marginX, y, contentW, aiCardH, 2.5, 2.5, 'FD');
            doc.setFillColor(...NAVY);
            doc.roundedRect(marginX, y, 1.6, aiCardH, 1, 1, 'F');

            doc.setFont('helvetica', 'bold');
            doc.setFontSize(7.5);
            doc.setTextColor(...BLUE);
            doc.text('PENGUNJUNG & LEADS DARI AI (CHATGPT, PERPLEXITY, GEMINI, DLL)', marginX + 5, y + 5.5);

            doc.setFont('helvetica', 'bold');
            doc.setFontSize(13.5);
            doc.setTextColor(...NAVY);
            doc.text(formatNum(data.summary.ai_visitors_period) + ' Pengunjung', marginX + 5, y + 12.5);

            doc.setFont('helvetica', 'bold');
            doc.setFontSize(8.8);
            doc.setTextColor(...GREEN);
            doc.text(
                'Tayangan AI: ' + formatNum(data.summary.ai_page_views_period) +
                '   ·   Leads AI Periode: ' + formatNum(data.summary.ai_leads_period) +
                '   ·   Total Leads AI: ' + formatNum(data.summary.ai_leads_total),
                pageW - marginX - 4,
                y + 12.2,
                { align: 'right' }
            );

            y += aiCardH + 7;

            function ensureSpace(needed) {
                if (y + needed > pageH - 22) {
                    doc.addPage();
                    y = 18;
                }
            }

            function drawCardBox(x, topY, w, h, title, rightLegendItems) {
                doc.setFillColor(255, 255, 255);
                doc.setDrawColor(...BDR);
                doc.setLineWidth(0.3);
                doc.roundedRect(x, topY, w, h, 3, 3, 'FD');

                // Header band
                doc.setFillColor(...BG);
                doc.roundedRect(x, topY, w, 9.5, 3, 3, 'F');
                doc.rect(x, topY + 6, w, 3.5, 'F');
                doc.setDrawColor(...BDR);
                doc.line(x, topY + 9.5, x + w, topY + 9.5);

                // Accent dot + Title
                doc.setFillColor(...BLUE);
                doc.circle(x + 4.5, topY + 4.8, 1.1, 'F');
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(9.2);
                doc.setTextColor(...NAVY);
                doc.text(title, x + 7.5, topY + 5.8);

                if (rightLegendItems && rightLegendItems.length) {
                    let rx = x + w - 4;
                    doc.setFont('helvetica', 'bold');
                    doc.setFontSize(7.5);
                    for (let i = rightLegendItems.length - 1; i >= 0; i--) {
                        const item = rightLegendItems[i];
                        const tw = doc.getTextWidth(item.label);
                        rx -= tw;
                        doc.setTextColor(...MUTED);
                        doc.text(item.label, rx, topY + 5.7);
                        rx -= 3.2;
                        doc.setFillColor(...item.color);
                        doc.circle(rx, topY + 4.8, 1.1, 'F');
                        rx -= 4.5;
                    }
                }
            }

            function drawSectionTitle(title) {
                ensureSpace(16);
                doc.setFillColor(...BLUE);
                doc.rect(marginX, y - 3.6, 1.3, 4.5, 'F');
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(11);
                doc.setTextColor(...NAVY);
                doc.text(title, marginX + 3.5, y);
                y += 4;
            }

            const baseTableOpts = {
                margin: { left: marginX, right: marginX, top: 16, bottom: 18 },
                theme: 'plain',
                styles: {
                    font: 'helvetica',
                    fontSize: 9,
                    textColor: INK2,
                    cellPadding: { top: 2.8, bottom: 2.8, left: 3, right: 3 },
                    lineColor: BDR,
                    lineWidth: { bottom: 0.2 },
                    overflow: 'linebreak',
                },
                headStyles: {
                    fillColor: BG,
                    textColor: MUTED,
                    fontSize: 8,
                    fontStyle: 'bold',
                    cellPadding: { top: 2.6, bottom: 2.6, left: 3, right: 3 },
                    lineColor: BDR,
                    lineWidth: { top: 0.25, bottom: 0.35 },
                },
                alternateRowStyles: { fillColor: [252, 253, 255] },
            };

            // 1. Card Grafik: Tren Visual Konversi
            if (trendPng) {
                const cardH = 68;
                ensureSpace(cardH + 4);
                drawCardBox(marginX, y, contentW, cardH, 'Tren Visual Konversi', [
                    { label: 'Pengunjung', color: [59, 110, 248] },
                    { label: 'WA Leads', color: GREEN },
                ]);
                doc.addImage(trendPng, 'PNG', marginX + 3, y + 11.5, contentW - 6, cardH - 14);
                y += cardH + 7;
            }

            // 2. Card Grafik: Sebaran Lokasi Leads & Sumber Leads (UTM) (2-Column Cards)
            if (geoPng || utmPng) {
                const twoCardH = 64;
                ensureSpace(twoCardH + 6);
                const colW = (contentW - 4) / 2;

                drawCardBox(marginX, y, colW, twoCardH, 'Sebaran Lokasi Leads');
                if (geoPng) {
                    doc.addImage(geoPng, 'PNG', marginX + 2.5, y + 11, colW - 5, twoCardH - 13);
                } else {
                    doc.setFont('helvetica', 'normal');
                    doc.setFontSize(8.5);
                    doc.setTextColor(...MUTED);
                    doc.text('Belum ada data lokasi leads', marginX + colW / 2, y + 36, { align: 'center' });
                }

                const rightX = marginX + colW + 4;
                drawCardBox(rightX, y, colW, twoCardH, 'Sumber Leads (UTM)');
                if (utmPng) {
                    doc.addImage(utmPng, 'PNG', rightX + 2.5, y + 11, colW - 5, twoCardH - 13);
                } else {
                    doc.setFont('helvetica', 'normal');
                    doc.setFontSize(8.5);
                    doc.setTextColor(...MUTED);
                    doc.text('Belum ada data UTM source', rightX + colW / 2, y + 36, { align: 'center' });
                }

                y += twoCardH + 7;
            }

            // 3. Card Grafik & Tabel: Trafik Pengunjung dari AI
            if (aiChartPng) {
                const aiChartCardH = 58;
                ensureSpace(aiChartCardH + 6);
                drawCardBox(marginX, y, contentW, aiChartCardH, 'Grafik Trafik Pengunjung dari AI');
                doc.addImage(aiChartPng, 'PNG', marginX + 3, y + 11, contentW - 6, aiChartCardH - 13);
                y += aiChartCardH + 7;
            }

            drawSectionTitle('Rincian Trafik AI Per Platform');
            const aiAllTimeLeads = (data.ai_traffic && data.ai_traffic.all_time_leads_by_platform) ? data.ai_traffic.all_time_leads_by_platform : [];
            const aiBody = aiPlatforms.length > 0
                ? aiPlatforms.map(a => [
                    a.platform,
                    formatNum(a.visitors),
                    formatNum(a.page_views),
                    formatNum(a.leads),
                ])
                : [['Belum ada trafik AI pada periode ini', '0', '0', '0']];

            doc.autoTable({
                ...baseTableOpts,
                startY: y,
                head: [['Platform AI', 'Pengunjung', 'Tayangan', 'Leads (Periode)']],
                body: aiBody,
                columnStyles: {
                    0: { cellWidth: 74, fontStyle: 'bold', textColor: NAVY },
                    1: { cellWidth: 34, halign: 'right', fontStyle: 'bold', textColor: INK },
                    2: { cellWidth: 36, halign: 'right', textColor: INK2 },
                    3: { cellWidth: 34, halign: 'right', fontStyle: 'bold', textColor: GREEN },
                },
            });
            y = doc.lastAutoTable.finalY + 5;

            if (aiAllTimeLeads.length > 0) {
                ensureSpace(10);
                doc.setFont('helvetica', 'normal');
                doc.setFontSize(8.2);
                doc.setTextColor(...MUTED);
                const allTimeText = 'Total Leads AI (Semua Waktu): ' + aiAllTimeLeads.map(x => x.platform + ' (' + formatNum(x.count) + ')').join('  ·  ');
                doc.text(allTimeText, marginX, y, { maxWidth: contentW });
                y += 7;
            } else {
                y += 4;
            }

            // 4. Tren Harian Table
            if (data.daily_rows && data.daily_rows.length > 0) {
                drawSectionTitle('Ringkasan Data Harian');
                doc.autoTable({
                    ...baseTableOpts,
                    startY: y,
                    head: [['Tanggal', 'Pengunjung', 'Tampilan Halaman', 'Klik WA CTA']],
                    body: data.daily_rows.map(r => [
                        r.date_label,
                        formatNum(r.visitors),
                        formatNum(r.page_views),
                        formatNum(r.wa_clicks),
                    ]),
                    columnStyles: {
                        0: { cellWidth: 68 },
                        1: { halign: 'right', cellWidth: 36, fontStyle: 'bold', textColor: INK },
                        2: { halign: 'right', cellWidth: 40, fontStyle: 'bold', textColor: INK },
                        3: { halign: 'right', cellWidth: 34, fontStyle: 'bold', textColor: GREEN },
                    },
                });
                y = doc.lastAutoTable.finalY + 9;
            }

            // 5. Halaman Terpopuler
            drawSectionTitle('Halaman Terpopuler');
            doc.autoTable({
                ...baseTableOpts,
                startY: y,
                head: [['#', 'Halaman', 'Path URL', 'Tayangan']],
                body: (data.popular_pages && data.popular_pages.length > 0)
                    ? data.popular_pages.map((p, i) => [i + 1, p.name, p.path, formatNum(p.views)])
                    : [['-', 'Belum ada data halaman pada periode ini', '-', '0']],
                columnStyles: {
                    0: { cellWidth: 10, halign: 'center', fontStyle: 'bold', textColor: BLUE },
                    1: { cellWidth: 74, fontStyle: 'bold', textColor: INK },
                    2: { cellWidth: 66, textColor: MUTED, fontSize: 8.2 },
                    3: { cellWidth: 28, halign: 'right', fontStyle: 'bold', textColor: INK },
                },
            });
            y = doc.lastAutoTable.finalY + 9;

            // 6. Konten Blog Teratas
            drawSectionTitle('Konten Blog Teratas');
            doc.autoTable({
                ...baseTableOpts,
                startY: y,
                head: [['#', 'Judul Artikel', 'Tayangan']],
                body: (data.popular_blogs && data.popular_blogs.length > 0)
                    ? data.popular_blogs.map((b, i) => [i + 1, b.title + (b.slug !== '-' ? '\n' + b.slug : ''), formatNum(b.views)])
                    : [['-', 'Belum ada data tayangan artikel pada periode ini', '0']],
                columnStyles: {
                    0: { cellWidth: 10, halign: 'center', fontStyle: 'bold', textColor: BLUE },
                    1: { cellWidth: 140, textColor: INK },
                    2: { cellWidth: 28, halign: 'right', fontStyle: 'bold', textColor: GREEN },
                },
            });
            y = doc.lastAutoTable.finalY + 9;

            // 7. Report Leads (Jika Dicentang) — dengan link WhatsApp interaktif!
            if (data.meta.include_leads) {
                ensureSpace(34);
                drawSectionTitle('Laporan Leads (' + formatNum(data.leads_summary.total) + ' Leads)');

                const sPills = [
                    { label: 'Total: ' + formatNum(data.leads_summary.total), bg: BG, fg: NAVY, bd: BDR },
                    { label: 'Baru: ' + formatNum(data.leads_summary.new), bg: [239, 246, 255], fg: BLUE, bd: [191, 219, 254] },
                    { label: 'Dihubungi: ' + formatNum(data.leads_summary.contacted), bg: [255, 251, 235], fg: AMBER, bd: [253, 230, 138] },
                    { label: 'Selesai: ' + formatNum(data.leads_summary.closed), bg: [240, 253, 244], fg: GREEN, bd: [187, 247, 208] },
                ];
                let px = marginX;
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(8);
                sPills.forEach(function (sp) {
                    const pw = doc.getTextWidth(sp.label) + 7;
                    doc.setFillColor(...sp.bg);
                    doc.setDrawColor(...sp.bd);
                    doc.setLineWidth(0.25);
                    doc.roundedRect(px, y, pw, 6.2, 2.5, 2.5, 'FD');
                    doc.setTextColor(...sp.fg);
                    doc.text(sp.label, px + 3.5, y + 4.3);
                    px += pw + 3;
                });
                y += 10;

                const leadsData = data.leads || [];
                const leadRows = leadsData.length > 0
                    ? leadsData.map((l, idx) => [
                        (idx + 1) + '\n' + l.created_short,
                        l.name + '\n' + l.whatsapp + (l.location !== '-' ? '\n' + l.location : ''),
                        l.requirements,
                        l.utm_source + (l.utm_campaign !== '-' ? '\n' + l.utm_campaign : ''),
                        l.status_label,
                    ])
                    : [['-', 'Tidak ada leads masuk pada periode ini', '-', '-', '-']];

                doc.autoTable({
                    ...baseTableOpts,
                    startY: y,
                    head: [['No / Tgl', 'Kontak & Lokasi (Klik WA)', 'Kebutuhan', 'Sumber', 'Status']],
                    body: leadRows,
                    styles: {
                        ...baseTableOpts.styles,
                        fontSize: 8.5,
                        cellPadding: { top: 2.8, bottom: 2.8, left: 2.6, right: 2.6 },
                    },
                    columnStyles: {
                        0: { cellWidth: 22, textColor: MUTED, fontSize: 8 },
                        1: { cellWidth: 48, textColor: INK },
                        2: { cellWidth: 58, textColor: INK2 },
                        3: { cellWidth: 28, textColor: MUTED, fontSize: 8 },
                        4: { cellWidth: 22, halign: 'center', fontStyle: 'bold' },
                    },
                    didParseCell: function (hookData) {
                        if (hookData.section === 'body' && hookData.column.index === 4) {
                            const val = String(hookData.cell.raw || '');
                            if (val === 'Baru') hookData.cell.styles.textColor = BLUE;
                            else if (val === 'Dihubungi') hookData.cell.styles.textColor = AMBER;
                            else if (val === 'Selesai') hookData.cell.styles.textColor = GREEN;
                        }
                    },
                    didDrawCell: function (hookData) {
                        if (hookData.section === 'body' && hookData.column.index === 1 && leadsData[hookData.row.index]) {
                            const waUrl = toWaMeUrl(leadsData[hookData.row.index].whatsapp);
                            if (waUrl) {
                                doc.link(hookData.cell.x, hookData.cell.y, hookData.cell.width, hookData.cell.height, { url: waUrl });
                            }
                        }
                    },
                });
            }

            // Running Header Strip & Footer on Every Page
            const totalPages = doc.internal.getNumberOfPages();
            for (let i = 1; i <= totalPages; i++) {
                doc.setPage(i);
                if (i > 1) {
                    doc.setFillColor(...NAVY);
                    doc.rect(0, 0, pageW, 2, 'F');
                }
                doc.setDrawColor(...BDR);
                doc.setLineWidth(0.25);
                doc.line(marginX, pageH - 13, pageW - marginX, pageH - 13);

                doc.setFont('helvetica', 'normal');
                doc.setFontSize(7.8);
                doc.setTextColor(...MUTED);
                doc.text((data.company.name || 'PT. Borneo Iban Jaya Perkasa') + '  ·  Laporan Analitik', marginX, pageH - 8);
                doc.text('Halaman ' + i + ' dari ' + totalPages, pageW - marginX, pageH - 8, { align: 'right' });
            }

            const filename = 'Laporan-Analitik-BIJP-' + (data.meta.file_date || 'export') + '.pdf';
            doc.save(filename);
        } catch (err) {
            alert('Gagal membuat PDF: ' + (err.message || err));
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    });

    const dailyStats  = @json($stats['daily_stats']);
    const period      = '{{ $period }}';
    const fallbackDays = period === 'today' ? 1 : period === '30d' ? 30 : 7;

    const dateSet = new Set([
        ...(dailyStats.visitors   || []).map(d => d.date),
        ...(dailyStats.page_views || []).map(d => d.date),
        ...(dailyStats.cta_clicks || []).map(d => d.date),
    ]);

    const sortedDates = Array.from(dateSet).sort();
    const chartDates  = sortedDates.length ? sortedDates : Array.from({ length: fallbackDays }, (_, i) => {
        const d = new Date();
        d.setDate(d.getDate() - (fallbackDays - i - 1));
        return `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
    });

    const labels      = chartDates.map(s => new Date(`${s}T00:00:00`).toLocaleDateString('id-ID', { month: 'short', day: 'numeric' }));
    const visitorData = chartDates.map(s => (dailyStats.visitors   || []).find(d => d.date === s)?.count ?? 0);
    const waData      = chartDates.map(s => (dailyStats.cta_clicks || []).find(d => d.date === s && d.type === 'whatsapp')?.count ?? 0);

    // Theme colors
    const blue   = '#3b6ef8';
    const green  = '#22c55e';
    const amber  = '#f59e0b';
    const gridC  = 'rgba(15,23,36,.06)';
    const tickC  = '#9aa3b8';

    new Chart(document.getElementById('unifiedChart').getContext('2d'), {
        type: 'line',
        data: {
            labels,
            datasets: [
                {
                    label: 'Pengunjung',
                    data: visitorData,
                    borderColor: blue,
                    backgroundColor: 'rgba(59,110,248,.08)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointBackgroundColor: blue,
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    borderWidth: 2.5,
                },
                {
                    label: 'WA Leads',
                    data: waData,
                    borderColor: green,
                    backgroundColor: 'rgba(34,197,94,0.08)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointBackgroundColor: green,
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    borderWidth: 2,
                    borderDash: [5, 4],
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#ffffff',
                    titleColor: '#0f1724',
                    bodyColor: '#5a6478',
                    borderColor: '#e4e8f0',
                    borderWidth: 1,
                    padding: 12,
                    boxPadding: 5,
                    titleFont: { family: "'Plus Jakarta Sans', sans-serif", weight: '700', size: 12 },
                    bodyFont: { family: "'Plus Jakarta Sans', sans-serif", size: 12 },
                    callbacks: {
                        label: ctx => ` ${ctx.dataset.label}: ${ctx.parsed.y.toLocaleString('id-ID')}`
                    }
                }
            },
            scales: {
                x: {
                    grid: { color: gridC, drawBorder: false },
                    ticks: { color: tickC, font: { family: "'Plus Jakarta Sans', sans-serif", size: 11 } }
                },
                y: {
                    grid: { color: gridC, drawBorder: false },
                    ticks: { color: tickC, font: { family: "'Plus Jakarta Sans', sans-serif", size: 11 }, precision: 0 },
                    beginAtZero: true
                }
            }
        }
    });

    // === Geolocation Bar Chart ===
    const geoLabels = @json($geoLeadsLabels);
    const geoData   = @json($geoLeadsData);
    const geoColors = [
        '#3b6ef8','#22c55e','#f59e0b','#ef4444','#8b5cf6',
        '#06b6d4','#ec4899','#84cc16','#f97316','#14b8a6'
    ];

    if (geoLabels.length > 0) {
        new Chart(document.getElementById('geoChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: geoLabels,
                datasets: [{
                    label: 'Jumlah Leads',
                    data: geoData,
                    backgroundColor: geoColors.slice(0, geoData.length).map(c => c + 'cc'),
                    borderColor: geoColors.slice(0, geoData.length),
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#fff',
                        titleColor: '#0f1724',
                        bodyColor: '#5a6478',
                        borderColor: '#e4e8f0',
                        borderWidth: 1,
                        padding: 10,
                        titleFont: { family: "'Plus Jakarta Sans', sans-serif", weight: '700', size: 12 },
                        bodyFont: { family: "'Plus Jakarta Sans', sans-serif", size: 12 },
                        callbacks: { label: ctx => ` ${ctx.parsed.x} leads` }
                    }
                },
                scales: {
                    x: { grid: { color: gridC }, ticks: { color: tickC, precision: 0, font: { size: 11 } } },
                    y: { grid: { display: false }, ticks: { color: '#0f1724', font: { size: 11, weight: '600' } } }
                }
            }
        });
    }

    // === UTM Source Doughnut Chart ===
    const utmLabels = @json($utmLabels);
    const utmData   = @json($utmData);
    const utmColors = ['#3b6ef8','#22c55e','#f59e0b','#ef4444','#8b5cf6','#06b6d4','#ec4899','#84cc16'];

    if (utmLabels.length > 0) {
        new Chart(document.getElementById('utmChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: utmLabels,
                datasets: [{
                    data: utmData,
                    backgroundColor: utmColors.slice(0, utmData.length).map(c => c + 'cc'),
                    borderColor: utmColors.slice(0, utmData.length),
                    borderWidth: 2,
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        display: true,
                        position: 'right',
                        labels: {
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 11 },
                            color: '#5a6478',
                            usePointStyle: true,
                            pointStyleWidth: 8,
                            padding: 10
                        }
                    },
                    tooltip: {
                        backgroundColor: '#fff',
                        titleColor: '#0f1724',
                        bodyColor: '#5a6478',
                        borderColor: '#e4e8f0',
                        borderWidth: 1,
                        padding: 10,
                        callbacks: {
                            label: ctx => ` ${ctx.label}: ${ctx.parsed} leads (${Math.round(ctx.parsed/utmData.reduce((a,b)=>a+b,0)*100)}%)`
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush
@endsection