<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Setting;
use App\Services\TrackingService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', '7d');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        try {
            $stats = $this->normalizeStats(TrackingService::getStatistics($period, $startDate, $endDate));
            return view('admin.analytics.index', compact('stats', 'period'));
        } catch (\Exception $e) {
            \Log::error('Analytics error: ' . $e->getMessage());
            $stats = $this->normalizeStats([]);

            return view('admin.analytics.index', compact('stats', 'period'))
                ->with('error', 'Error loading analytics data. Please try again.');
        }
    }

    public function exportCsv(Request $request)
    {
        $payload = $this->buildReportPayload($request);
        $filename = 'Laporan-Analitik-BIJP-' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($payload) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM so Microsoft Excel / Google Sheets reads Indonesian text properly
            fwrite($out, "\xEF\xBB\xBF");

            $row = fn (array $cols) => fputcsv($out, $cols);

            $row(['LAPORAN ANALITIK & PERFORMA DIGITAL']);
            $row(['Perusahaan', $payload['company']['name']]);
            $row(['Periode', $payload['meta']['period_label']]);
            $row(['Diekspor Pada', $payload['meta']['exported_at']]);
            $row(['Sertakan Leads', $payload['meta']['include_leads'] ? 'Ya' : 'Tidak']);
            $row([]);

            $row(['=== RINGKASAN METRIK UTAMA ===']);
            $row(['Metrik', 'Nilai']);
            $row(['Pengunjung (Periode)', $payload['summary']['visitors_period']]);
            $row(['Pengunjung Unik Hari Ini', $payload['summary']['visitors_today']]);
            $row(['Total Pengunjung (Sepanjang Waktu)', $payload['summary']['visitors_total']]);
            $row(['Tampilan Halaman (Periode)', $payload['summary']['page_views_period']]);
            $row(['Total Tampilan Halaman', $payload['summary']['page_views_total']]);
            $row(['Klik WhatsApp CTA (Periode)', $payload['summary']['wa_clicks_period']]);
            $row(['Total Klik Semua CTA (Periode)', $payload['summary']['cta_clicks_period']]);
            $row(['Leads Masuk (Periode)', $payload['summary']['leads_period']]);
            $row(['Total Leads Tersimpan', $payload['summary']['leads_total']]);
            $row(['Pengunjung dari AI (Periode)', $payload['summary']['ai_visitors_period']]);
            $row(['Total Pengunjung dari AI', $payload['summary']['ai_visitors_total']]);
            $row(['Tampilan Halaman dari AI (Periode)', $payload['summary']['ai_page_views_period']]);
            $row(['Leads dari AI (Periode)', $payload['summary']['ai_leads_period']]);
            $row(['Total Leads dari AI (Sepanjang Waktu)', $payload['summary']['ai_leads_total']]);
            $row([]);

            $row(['=== TRAFIK PENGUNJUNG DARI AI (PER PLATFORM - PERIODE) ===']);
            $row(['Platform AI', 'Pengunjung', 'Tampilan Halaman', 'Leads']);
            foreach ($payload['ai_traffic']['by_platform'] as $ai) {
                $row([$ai['platform'], $ai['visitors'], $ai['page_views'], $ai['leads']]);
            }
            $row([]);

            $row(['=== TOTAL LEADS DARI AI (SEPANJANG WAKTU PER PLATFORM) ===']);
            $row(['Platform AI', 'Total Leads']);
            foreach ($payload['ai_traffic']['all_time_leads_by_platform'] as $al) {
                $row([$al['platform'], $al['count']]);
            }
            $row([]);

            if (!empty($payload['ai_traffic']['top_landing_pages'])) {
                $row(['=== HALAMAN MASUK TERPOPULER DARI AI ===']);
                $row(['Halaman', 'Path', 'Tayangan AI']);
                foreach ($payload['ai_traffic']['top_landing_pages'] as $lp) {
                    $row([$lp['name'], $lp['path'], $lp['views']]);
                }
                $row([]);
            }

            $row(['=== TREN HARIAN ===']);
            $row(['Tanggal', 'Pengunjung', 'Tampilan Halaman', 'Klik WA CTA']);
            foreach ($payload['daily_rows'] as $d) {
                $row([$d['date_label'], $d['visitors'], $d['page_views'], $d['wa_clicks']]);
            }
            $row([]);

            $row(['=== HALAMAN TERPOPULER ===']);
            $row(['No', 'Nama Halaman', 'Path URL', 'Tayangan']);
            foreach ($payload['popular_pages'] as $idx => $p) {
                $row([$idx + 1, $p['name'], $p['path'], $p['views']]);
            }
            $row([]);

            $row(['=== KONTEN BLOG TERATAS ===']);
            $row(['No', 'Judul Artikel', 'Slug', 'Tayangan']);
            foreach ($payload['popular_blogs'] as $idx => $b) {
                $row([$idx + 1, $b['title'], $b['slug'], $b['views']]);
            }
            $row([]);

            $row(['=== PERANGKAT PENGUNJUNG ===']);
            $row(['Tipe Perangkat', 'Jumlah']);
            foreach ($payload['devices'] as $dev) {
                $row([ucfirst($dev['label']), $dev['count']]);
            }
            $row([]);

            $row(['=== LOKASI PENGUNJUNG (KOTA) ===']);
            $row(['Kota', 'Negara', 'Jumlah']);
            foreach ($payload['cities'] as $city) {
                $row([$city['city'], $city['country'], $city['count']]);
            }

            if ($payload['meta']['include_leads']) {
                $row([]);
                $row(['=== RINGKASAN STATUS LEADS (PERIODE) ===']);
                $row(['Total Leads Periode', $payload['leads_summary']['total']]);
                $row(['Baru (New)', $payload['leads_summary']['new']]);
                $row(['Dihubungi (Contacted)', $payload['leads_summary']['contacted']]);
                $row(['Selesai (Closed)', $payload['leads_summary']['closed']]);
                $row([]);

                $row(['=== DAFTAR REPORT LEADS ===']);
                $row([
                    'No',
                    'Tanggal Masuk',
                    'Nama Lengkap',
                    'No. WhatsApp',
                    'Perusahaan / Lokasi',
                    'Kebutuhan / Catatan',
                    'Status',
                    'UTM Source',
                    'UTM Medium',
                    'UTM Campaign',
                    'Halaman Sumber',
                ]);
                foreach ($payload['leads'] as $idx => $lead) {
                    $row([
                        $idx + 1,
                        $lead['created_at'],
                        $lead['name'],
                        $lead['whatsapp'],
                        $lead['location'],
                        $lead['requirements'],
                        $lead['status_label'],
                        $lead['utm_source'],
                        $lead['utm_medium'],
                        $lead['utm_campaign'],
                        $lead['source_url'],
                    ]);
                }
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportData(Request $request)
    {
        return response()->json($this->buildReportPayload($request));
    }

    public function printReport(Request $request)
    {
        $payload = $this->buildReportPayload($request);
        return view('admin.analytics.report-print', ['report' => $payload]);
    }

    private function buildReportPayload(Request $request): array
    {
        $period = $request->get('period', '7d');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $includeLeads = $request->boolean('include_leads');

        $stats = $this->normalizeStats(TrackingService::getStatistics($period, $startDate, $endDate));
        [$rangeStart, $rangeEnd] = TrackingService::resolveDateRange($period, $startDate, $endDate);

        $applyLeadRange = function ($query) use ($rangeStart, $rangeEnd) {
            if ($rangeEnd) {
                $query->whereBetween('created_at', [$rangeStart, $rangeEnd]);
            } else {
                $query->where('created_at', '>=', $rangeStart);
            }
            return $query;
        };

        $leadsPeriodCount = 0;
        $leadsTotalCount = 0;
        $leadsSummary = ['total' => 0, 'new' => 0, 'contacted' => 0, 'closed' => 0];
        $leadsList = [];
        $geoLeads = [];
        $utmLeads = [];

        try {
            $leadsTotalCount = Lead::count();
            $periodLeadQuery = $applyLeadRange(Lead::query());
            $leadsPeriodCount = (clone $periodLeadQuery)->count();
            $leadsSummary = [
                'total' => $leadsPeriodCount,
                'new' => (clone $periodLeadQuery)->where('status', 'new')->count(),
                'contacted' => (clone $periodLeadQuery)->where('status', 'contacted')->count(),
                'closed' => (clone $periodLeadQuery)->where('status', 'closed')->count(),
            ];

            $geoLeads = $applyLeadRange(Lead::query())
                ->selectRaw('TRIM(SUBSTRING_INDEX(company_location, "-", -1)) as region, COUNT(*) as total')
                ->whereNotNull('company_location')
                ->where('company_location', '!=', '')
                ->groupBy('region')
                ->orderByDesc('total')
                ->limit(10)
                ->get()
                ->map(fn ($g) => ['region' => trim((string) $g->region), 'total' => (int) $g->total])
                ->values()
                ->all();

            $utmLeads = $applyLeadRange(Lead::query())
                ->selectRaw('COALESCE(NULLIF(utm_source, ""), "Organik") as source, COUNT(*) as total')
                ->groupBy('source')
                ->orderByDesc('total')
                ->limit(8)
                ->get()
                ->map(fn ($u) => ['source' => (string) $u->source, 'total' => (int) $u->total])
                ->values()
                ->all();

            if ($includeLeads) {
                $statusLabels = [
                    'new' => 'Baru',
                    'contacted' => 'Dihubungi',
                    'closed' => 'Selesai',
                ];

                $leadsList = $applyLeadRange(Lead::query())
                    ->latest()
                    ->get()
                    ->map(fn ($lead) => [
                        'created_at' => $lead->created_at ? $lead->created_at->format('d/m/Y H:i') : '-',
                        'created_short' => $lead->created_at ? $lead->created_at->format('d M Y') : '-',
                        'name' => $lead->name ?: '-',
                        'whatsapp' => $lead->whatsapp_number ?: '-',
                        'location' => $lead->company_location ?: '-',
                        'requirements' => $lead->requirements ?: '-',
                        'status' => $lead->status ?: 'new',
                        'status_label' => $statusLabels[$lead->status] ?? ucfirst((string) $lead->status),
                        'utm_source' => $lead->utm_source ?: 'Organik',
                        'utm_medium' => $lead->utm_medium ?: '-',
                        'utm_campaign' => $lead->utm_campaign ?: '-',
                        'source_url' => $lead->source_url ?: '-',
                    ])
                    ->values()
                    ->all();
            }
        } catch (\Exception $e) {
            \Log::warning('Analytics leads export query warning: ' . $e->getMessage());
        }

        // Merge daily stats into chronological rows
        $dailyVisitors = collect($stats['daily_stats']['visitors'] ?? [])->keyBy('date');
        $dailyPageViews = collect($stats['daily_stats']['page_views'] ?? [])->keyBy('date');
        $dailyWa = collect($stats['daily_stats']['cta_clicks'] ?? [])
            ->where('type', 'whatsapp')
            ->keyBy('date');

        $allDates = $dailyVisitors->keys()
            ->merge($dailyPageViews->keys())
            ->merge($dailyWa->keys())
            ->unique()
            ->sort()
            ->values();

        $dailyRows = $allDates->map(function ($date) use ($dailyVisitors, $dailyPageViews, $dailyWa) {
            return [
                'date' => $date,
                'date_label' => Carbon::parse($date)->translatedFormat('d M Y'),
                'visitors' => (int) ($dailyVisitors[$date]['count'] ?? 0),
                'page_views' => (int) ($dailyPageViews[$date]['count'] ?? 0),
                'wa_clicks' => (int) ($dailyWa[$date]['count'] ?? 0),
            ];
        })->all();

        $waClicks = (int) ($stats['cta_clicks']['by_type']->where('cta_type', 'whatsapp')->first()->clicks ?? 0);
        $aiStats = $stats['ai_traffic'] ?? [];
        $siteLogo = Setting::get('site_logo');

        return [
            'company' => [
                'name' => Setting::get('site_name', 'PT. Borneo Iban Jaya Perkasa'),
                'logo_url' => $siteLogo ? asset($siteLogo) : asset('assets/images/logo.svg'),
                'phone' => Setting::get('contact_phone', ''),
                'email' => Setting::get('contact_email', ''),
                'address' => Setting::get('contact_address', ''),
                'website' => url('/'),
            ],
            'meta' => [
                'period' => $period,
                'period_label' => TrackingService::getPeriodLabel($period, $startDate, $endDate),
                'start_date' => $startDate,
                'end_date' => $endDate,
                'include_leads' => $includeLeads,
                'exported_at' => Carbon::now()->translatedFormat('d M Y, H:i') . ' WIB',
                'file_date' => Carbon::now()->format('Y-m-d'),
            ],
            'summary' => [
                'visitors_period' => (int) ($stats['visitors']['period'] ?? 0),
                'visitors_today' => (int) ($stats['visitors']['unique_today'] ?? 0),
                'visitors_total' => (int) ($stats['visitors']['total'] ?? 0),
                'page_views_period' => (int) ($stats['page_views']['period'] ?? 0),
                'page_views_total' => (int) ($stats['page_views']['total'] ?? 0),
                'wa_clicks_period' => $waClicks,
                'cta_clicks_period' => (int) ($stats['cta_clicks']['period'] ?? 0),
                'leads_period' => $leadsPeriodCount,
                'leads_total' => $leadsTotalCount,
                'ai_visitors_period' => (int) ($aiStats['visitors_period'] ?? 0),
                'ai_visitors_total' => (int) ($aiStats['visitors_total'] ?? 0),
                'ai_page_views_period' => (int) ($aiStats['page_views_period'] ?? 0),
                'ai_leads_period' => (int) ($aiStats['leads_period'] ?? 0),
                'ai_leads_total' => (int) ($aiStats['leads_total'] ?? 0),
            ],
            'daily_rows' => $dailyRows,
            'popular_pages' => collect($stats['page_views']['popular_pages'] ?? [])->map(fn ($p) => [
                'name' => $p->page_name ?: $p->page_path,
                'path' => $p->page_path,
                'views' => (int) $p->views,
            ])->values()->all(),
            'popular_blogs' => collect($stats['blog_views']['popular_blogs'] ?? [])->map(fn ($b) => [
                'title' => optional($b->blog)->title ?? ('Blog ID: ' . $b->blog_id),
                'slug' => optional($b->blog)->slug ? '/blog/' . $b->blog->slug : '-',
                'views' => (int) $b->views,
            ])->values()->all(),
            'devices' => collect($stats['device_stats']['by_device'] ?? [])->map(fn ($d) => [
                'label' => $d->device_type ?: 'Lainnya',
                'count' => (int) $d->count,
            ])->values()->all(),
            'browsers' => collect($stats['device_stats']['by_browser'] ?? [])->map(fn ($b) => [
                'label' => $b->browser ?: 'Lainnya',
                'count' => (int) $b->count,
            ])->values()->all(),
            'cities' => collect($stats['location_stats']['by_city'] ?? [])->map(fn ($c) => [
                'city' => $c->city ?: '-',
                'country' => $c->country ?: '-',
                'count' => (int) $c->count,
            ])->values()->all(),
            'geo_leads' => $geoLeads,
            'utm_leads' => $utmLeads,
            'ai_traffic' => [
                'by_platform' => collect($aiStats['by_platform'] ?? [])->values()->all(),
                'all_time_leads_by_platform' => collect($aiStats['all_time_leads_by_platform'] ?? [])->values()->all(),
                'top_landing_pages' => collect($aiStats['top_landing_pages'] ?? [])->values()->all(),
            ],
            'leads_summary' => $leadsSummary,
            'leads' => $leadsList,
        ];
    }

    private function normalizeStats(array $stats): array
    {
        $defaultStats = [
            'visitors' => ['total' => 0, 'period' => 0, 'unique_today' => 0],
            'page_views' => ['total' => 0, 'period' => 0, 'today' => 0, 'popular_pages' => collect()],
            'blog_views' => ['total' => 0, 'period' => 0, 'today' => 0, 'popular_blogs' => collect()],
            'cta_clicks' => ['total' => 0, 'period' => 0, 'today' => 0, 'by_type' => collect()],
            'device_stats' => ['by_device' => collect(), 'by_browser' => collect()],
            'location_stats' => ['by_country' => collect(), 'by_city' => collect()],
            'daily_stats' => ['visitors' => collect(), 'page_views' => collect(), 'cta_clicks' => collect()],
            'ai_traffic' => [
                'visitors_period' => 0,
                'visitors_total' => 0,
                'page_views_period' => 0,
                'page_views_total' => 0,
                'leads_period' => 0,
                'leads_total' => 0,
                'by_platform' => collect(),
                'all_time_leads_by_platform' => collect(),
                'top_landing_pages' => collect(),
            ],
        ];

        return array_merge($defaultStats, $stats);
    }
}
