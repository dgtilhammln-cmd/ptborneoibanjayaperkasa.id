<?php

namespace App\Services;

use App\Models\Visitor;
use App\Models\PageView;
use App\Models\BlogView;
use App\Models\CtaClick;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;
use Throwable;

class TrackingService
{
    /**
     * Known AI platforms & matching tokens (domain, utm_source, referrer)
     */
    public const AI_PLATFORM_PATTERNS = [
        'ChatGPT' => ['chatgpt.com', 'chat.openai.com', 'openai.com', 'chatgpt', 'openai'],
        'Perplexity' => ['perplexity.ai', 'perplexity'],
        'Google Gemini' => ['gemini.google.com', 'bard.google.com', 'aistudio.google.com', 'gemini'],
        'Claude' => ['claude.ai', 'anthropic.com', 'claude'],
        'Microsoft Copilot' => ['copilot.microsoft.com', 'edgeservices.bing.com', 'copilot'],
        'Grok' => ['grok.com', 'x.ai', 'grok'],
        'DeepSeek' => ['deepseek.com', 'chat.deepseek.com', 'deepseek'],
        'Meta AI' => ['meta.ai', 'metaai'],
        'You.com' => ['you.com'],
        'Poe' => ['poe.com'],
        'Phind' => ['phind.com'],
        'Kagi' => ['kagi.com'],
    ];

    /**
     * Detect canonical AI platform name from UTM source, HTTP referer, or landing URL
     */
    public static function detectAiSource(?string $utmSource = null, ?string $referer = null, ?string $landingUrl = null): ?string
    {
        $candidates = array_filter([
            strtolower(trim((string) $utmSource)),
            strtolower(trim((string) $referer)),
            strtolower(trim((string) $landingUrl)),
        ]);

        if (empty($candidates)) {
            return null;
        }

        // Extract utm_source inside landingUrl if present
        if ($landingUrl) {
            $parsedQuery = parse_url($landingUrl, PHP_URL_QUERY);
            if ($parsedQuery) {
                parse_str($parsedQuery, $qParams);
                if (!empty($qParams['utm_source'])) {
                    array_unshift($candidates, strtolower(trim((string) $qParams['utm_source'])));
                }
            }
        }

        foreach (self::AI_PLATFORM_PATTERNS as $platform => $tokens) {
            foreach ($candidates as $text) {
                foreach ($tokens as $token) {
                    if ($token !== '' && str_contains($text, $token)) {
                        return $platform;
                    }
                }
            }
        }

        return null;
    }

    /**
     * Resolve UTM & AI attribution from current request + session
     */
    protected static function resolveRequestAttribution(Request $request): array
    {
        $queryUtm = trim((string) ($request->query('utm_source') ?? ''));
        $referer = trim((string) ($request->header('referer') ?? ''));
        $fullUrl = $request->fullUrl();

        $detectedAi = self::detectAiSource($queryUtm, $referer, $fullUrl);
        $utmSource = $queryUtm !== '' ? $queryUtm : null;

        // Ignore internal same-host referers when checking session persistence
        $appHost = parse_url(config('app.url') ?: url('/'), PHP_URL_HOST);
        $refHost = $referer !== '' ? parse_url($referer, PHP_URL_HOST) : null;
        $isInternalRef = $appHost && $refHost && strcasecmp($appHost, $refHost) === 0;

        if ($detectedAi || $utmSource) {
            if ($request->hasSession()) {
                if ($detectedAi) {
                    $request->session()->put('tracked_ai_source', $detectedAi);
                }
                if ($utmSource) {
                    $request->session()->put('tracked_utm_source', $utmSource);
                }
            }
        } elseif ($request->hasSession()) {
            $detectedAi = $request->session()->get('tracked_ai_source');
            $utmSource = $request->session()->get('tracked_utm_source');
        }

        // Also inspect front-end persisted cookies if available
        if (!$detectedAi && $request->cookie('bijp_ai_source')) {
            $detectedAi = self::detectAiSource((string) $request->cookie('bijp_ai_source'), null, null);
        }
        if (!$utmSource && $request->cookie('bijp_utm_source')) {
            $utmSource = trim((string) $request->cookie('bijp_utm_source')) ?: null;
        }

        return [
            'ai_source' => $detectedAi,
            'utm_source' => $utmSource,
            'referer' => $isInternalRef ? null : ($referer !== '' ? $referer : null),
            'landing_url' => $fullUrl,
        ];
    }

    protected static function hasColumnCached(string $table, string $column): bool
    {
        static $cache = [];
        $key = $table . '.' . $column;
        if (!array_key_exists($key, $cache)) {
            $cache[$key] = Schema::hasColumn($table, $column);
        }
        return $cache[$key];
    }

    /**
     * Get or create visitor based on IP address
     */
    public static function getOrCreateVisitor(Request $request): Visitor
    {
        $ipAddress = $request->ip();
        $userAgent = $request->userAgent();
        $attribution = self::resolveRequestAttribution($request);
        $hasAiCol = self::hasColumnCached('visitors', 'ai_source');
        $hasUtmCol = self::hasColumnCached('visitors', 'utm_source');
        $hasLandingCol = self::hasColumnCached('visitors', 'landing_url');

        $visitor = Visitor::where('ip_address', $ipAddress)->first();

        if ($visitor) {
            $updates = [
                'last_visit' => now(),
                'visit_count' => $visitor->visit_count + 1,
                'user_agent' => $userAgent,
            ];
            if ($hasAiCol && $attribution['ai_source']) {
                $updates['ai_source'] = $attribution['ai_source'];
            }
            if ($hasUtmCol && $attribution['utm_source']) {
                $updates['utm_source'] = $attribution['utm_source'];
            }
            if ($attribution['referer'] && empty($visitor->referer)) {
                $updates['referer'] = $attribution['referer'];
            }
            $visitor->update($updates);
        } else {
            // Create new visitor
            $deviceInfo = self::parseUserAgent($userAgent);
            $locationInfo = self::getLocationFromIp($ipAddress);

            $createData = [
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'referer' => $request->header('referer'),
                'device_type' => $deviceInfo['device_type'],
                'browser' => $deviceInfo['browser'],
                'os' => $deviceInfo['os'],
                'country' => $locationInfo['country'] ?? null,
                'city' => $locationInfo['city'] ?? null,
                'first_visit' => now(),
                'last_visit' => now(),
                'visit_count' => 1,
            ];
            if ($hasAiCol) {
                $createData['ai_source'] = $attribution['ai_source'];
            }
            if ($hasUtmCol) {
                $createData['utm_source'] = $attribution['utm_source'];
            }
            if ($hasLandingCol) {
                $createData['landing_url'] = $attribution['landing_url'];
            }

            $visitor = Visitor::create($createData);
        }

        return $visitor;
    }

    /**
     * Get location from IP address using free IP geolocation API
     */
    protected static function getLocationFromIp(string $ipAddress): array
    {
        // Skip local/private IPs
        if (filter_var($ipAddress, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return ['country' => null, 'city' => null];
        }

        try {
            // Using ip-api.com (free, no API key required, 45 requests/minute)
            $url = "http://ip-api.com/json/{$ipAddress}?fields=status,country,city";
            $context = stream_context_create([
                'http' => [
                    'timeout' => 2,
                    'method' => 'GET',
                ]
            ]);
            
            $response = @file_get_contents($url, false, $context);
            
            if ($response) {
                $data = json_decode($response, true);
                if (isset($data['status']) && $data['status'] === 'success') {
                    return [
                        'country' => $data['country'] ?? null,
                        'city' => $data['city'] ?? null,
                    ];
                }
            }
        } catch (\Exception $e) {
            // Silently fail if geolocation service is unavailable
        }

        return ['country' => null, 'city' => null];
    }

    /**
     * Track page view
     */
    public static function trackPageView(Request $request, string $pagePath, ?string $pageName = null): ?PageView
    {
        try {
            $visitor = self::getOrCreateVisitor($request);
            $attribution = self::resolveRequestAttribution($request);

            $data = [
                'page_path' => $pagePath,
                'page_name' => $pageName,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'referer' => $request->header('referer'),
                'visitor_id' => $visitor->id,
            ];

            if (self::hasColumnCached('page_views', 'ai_source')) {
                $data['ai_source'] = $attribution['ai_source'];
            }
            if (self::hasColumnCached('page_views', 'utm_source')) {
                $data['utm_source'] = $attribution['utm_source'];
            }

            return PageView::create($data);
        } catch (Throwable $e) {
            \Log::warning('trackPageView failed', ['message' => $e->getMessage(), 'path' => $pagePath]);
            return null;
        }
    }

    /**
     * Track blog view
     */
    public static function trackBlogView(Request $request, int $blogId): ?BlogView
    {
        try {
            $visitor = self::getOrCreateVisitor($request);

            return BlogView::create([
                'blog_id' => $blogId,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'referer' => $request->header('referer'),
                'visitor_id' => $visitor->id,
            ]);
        } catch (Throwable $e) {
            \Log::warning('trackBlogView failed', ['message' => $e->getMessage(), 'blog_id' => $blogId]);
            return null;
        }
    }

    /**
     * Track CTA click
     */
    public static function trackCtaClick(Request $request, string $ctaType, ?string $ctaLabel = null, ?string $ctaUrl = null, ?string $pagePath = null): ?CtaClick
    {
        try {
            $visitor = self::getOrCreateVisitor($request);

            return CtaClick::create([
                'cta_type' => $ctaType,
                'cta_label' => $ctaLabel,
                'cta_url' => $ctaUrl,
                'page_path' => $pagePath ?? $request->path(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'visitor_id' => $visitor->id,
            ]);
        } catch (Throwable $e) {
            \Log::warning('trackCtaClick failed', ['message' => $e->getMessage(), 'cta_type' => $ctaType]);
            return null;
        }
    }

    /**
     * Parse user agent to get device info
     */
    protected static function parseUserAgent(?string $userAgent): array
    {
        if (!$userAgent) {
            return [
                'device_type' => 'unknown',
                'browser' => 'unknown',
                'os' => 'unknown',
            ];
        }

        $deviceType = 'desktop';
        $browser = 'unknown';
        $os = 'unknown';

        // Detect device type
        if (preg_match('/(tablet|ipad|playbook)|(android(?!.*mobi))/i', $userAgent)) {
            $deviceType = 'tablet';
        } elseif (preg_match('/(up.browser|up.link|mmp|symbian|smartphone|midp|wap|phone|android|iemobile)/i', $userAgent)) {
            $deviceType = 'mobile';
        }

        // Detect browser
        if (preg_match('/MSIE|Trident/i', $userAgent)) {
            $browser = 'Internet Explorer';
        } elseif (preg_match('/Edg/i', $userAgent)) {
            $browser = 'Microsoft Edge';
        } elseif (preg_match('/Chrome/i', $userAgent)) {
            $browser = 'Chrome';
        } elseif (preg_match('/Safari/i', $userAgent)) {
            $browser = 'Safari';
        } elseif (preg_match('/Firefox/i', $userAgent)) {
            $browser = 'Firefox';
        } elseif (preg_match('/Opera|OPR/i', $userAgent)) {
            $browser = 'Opera';
        }

        // Detect OS
        if (preg_match('/Windows/i', $userAgent)) {
            $os = 'Windows';
        } elseif (preg_match('/Mac OS X/i', $userAgent)) {
            $os = 'macOS';
        } elseif (preg_match('/Android/i', $userAgent)) {
            $os = 'Android';
        } elseif (preg_match('/iOS|iPhone|iPad/i', $userAgent)) {
            $os = 'iOS';
        } elseif (preg_match('/Linux/i', $userAgent)) {
            $os = 'Linux';
        }

        return [
            'device_type' => $deviceType,
            'browser' => $browser,
            'os' => $os,
        ];
    }

    /**
     * Get statistics for analytics dashboard
     */
    public static function getStatistics(?string $period = '7d', ?string $startDate = null, ?string $endDate = null): array
    {
        [$rangeStart, $rangeEnd] = self::resolveDateRange($period, $startDate, $endDate);

        $applyDateRange = function ($query, string $column = 'created_at') use ($rangeStart, $rangeEnd) {
            if ($rangeEnd) {
                $query->whereBetween($column, [$rangeStart, $rangeEnd]);
            } else {
                $query->where($column, '>=', $rangeStart);
            }

            return $query;
        };

        return [
            'visitors' => [
                'total' => Visitor::count(),
                'period' => $applyDateRange(Visitor::query())->count(),
                'unique_today' => Visitor::whereDate('last_visit', today())->count(),
            ],
            'page_views' => [
                'total' => PageView::count(),
                'period' => $applyDateRange(PageView::query())->count(),
                'today' => PageView::whereDate('created_at', today())->count(),
                'popular_pages' => PageView::select('page_path', 'page_name', DB::raw('count(*) as views'))
                    ->when(true, fn ($query) => $applyDateRange($query))
                    ->groupBy('page_path', 'page_name')
                    ->orderBy('views', 'desc')
                    ->limit(10)
                    ->get(),
            ],
            'blog_views' => [
                'total' => BlogView::count(),
                'period' => $applyDateRange(BlogView::query())->count(),
                'today' => BlogView::whereDate('created_at', today())->count(),
                'popular_blogs' => BlogView::with('blog')
                    ->select('blog_id', DB::raw('count(*) as views'))
                    ->when(true, fn ($query) => $applyDateRange($query))
                    ->groupBy('blog_id')
                    ->orderBy('views', 'desc')
                    ->limit(10)
                    ->get(),
            ],
            'cta_clicks' => [
                'total' => CtaClick::count(),
                'period' => $applyDateRange(CtaClick::query())->count(),
                'today' => CtaClick::whereDate('created_at', today())->count(),
                'by_type' => CtaClick::select('cta_type', DB::raw('count(*) as clicks'))
                    ->when(true, fn ($query) => $applyDateRange($query))
                    ->groupBy('cta_type')
                    ->orderBy('clicks', 'desc')
                    ->get(),
            ],
            'device_stats' => [
                'by_device' => Visitor::select('device_type', DB::raw('count(*) as count'))
                    ->when(true, fn ($query) => $applyDateRange($query))
                    ->groupBy('device_type')
                    ->get(),
                'by_browser' => Visitor::select('browser', DB::raw('count(*) as count'))
                    ->when(true, fn ($query) => $applyDateRange($query))
                    ->groupBy('browser')
                    ->orderBy('count', 'desc')
                    ->limit(5)
                    ->get(),
            ],
            'location_stats' => [
                'by_country' => Visitor::select('country', DB::raw('count(*) as count'))
                    ->when(true, fn ($query) => $applyDateRange($query))
                    ->whereNotNull('country')
                    ->groupBy('country')
                    ->orderBy('count', 'desc')
                    ->limit(10)
                    ->get(),
                'by_city' => Visitor::select('city', 'country', DB::raw('count(*) as count'))
                    ->when(true, fn ($query) => $applyDateRange($query))
                    ->whereNotNull('city')
                    ->groupBy('city', 'country')
                    ->orderBy('count', 'desc')
                    ->limit(10)
                    ->get(),
            ],
            'daily_stats' => [
                'visitors' => Visitor::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
                    ->when(true, fn ($query) => $applyDateRange($query))
                    ->groupBy(DB::raw('DATE(created_at)'))
                    ->orderBy('date', 'asc')
                    ->get()
                    ->map(function($item) {
                        return [
                            'date' => $item->date instanceof \Carbon\Carbon ? $item->date->format('Y-m-d') : $item->date,
                            'count' => (int)$item->count
                        ];
                    }),
                'page_views' => PageView::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
                    ->when(true, fn ($query) => $applyDateRange($query))
                    ->groupBy(DB::raw('DATE(created_at)'))
                    ->orderBy('date', 'asc')
                    ->get()
                    ->map(function($item) {
                        return [
                            'date' => $item->date instanceof \Carbon\Carbon ? $item->date->format('Y-m-d') : $item->date,
                            'count' => (int)$item->count
                        ];
                    }),
                'cta_clicks' => CtaClick::select(
                        DB::raw('DATE(created_at) as date'),
                        DB::raw('cta_type as type'),
                        DB::raw('count(*) as count')
                    )
                    ->when(true, fn ($query) => $applyDateRange($query))
                    ->groupBy(DB::raw('DATE(created_at)'), 'cta_type')
                    ->orderBy('date', 'asc')
                    ->get()
                    ->map(function ($item) {
                        return [
                            'date' => $item->date instanceof Carbon ? $item->date->format('Y-m-d') : $item->date,
                            'type' => (string) $item->type,
                            'count' => (int) $item->count,
                        ];
                    }),
            ],
            'ai_traffic' => self::getAiTrafficStats($period, $startDate, $endDate),
        ];
    }

    /**
     * Get AI referral & UTM traffic statistics (Visitors, Page Views, Leads)
     */
    public static function getAiTrafficStats(?string $period = '7d', ?string $startDate = null, ?string $endDate = null): array
    {
        [$rangeStart, $rangeEnd] = self::resolveDateRange($period ?? '7d', $startDate, $endDate);

        $applyDateRange = function ($query, string $column = 'created_at') use ($rangeStart, $rangeEnd) {
            if ($rangeEnd) {
                $query->whereBetween($column, [$rangeStart, $rangeEnd]);
            } else {
                $query->where($column, '>=', $rangeStart);
            }
            return $query;
        };

        $allTokens = collect(self::AI_PLATFORM_PATTERNS)->flatten()->unique()->values()->all();

        $applyAiTokenMatch = function ($query, array $columns) use ($allTokens) {
            return $query->where(function ($q) use ($columns, $allTokens) {
                foreach ($columns as $col) {
                    foreach ($allTokens as $token) {
                        $q->orWhere($col, 'like', '%' . $token . '%');
                    }
                }
            });
        };

        $platforms = [];
        $ensurePlatform = function (string $name) use (&$platforms) {
            if (!isset($platforms[$name])) {
                $platforms[$name] = [
                    'platform' => $name,
                    'visitors' => 0,
                    'page_views' => 0,
                    'leads' => 0,
                ];
            }
        };

        // 1. Visitors from AI (match ai_source, utm_source, or referer)
        $hasVisitorAi = self::hasColumnCached('visitors', 'ai_source');
        $hasVisitorUtm = self::hasColumnCached('visitors', 'utm_source');
        $hasVisitorLanding = self::hasColumnCached('visitors', 'landing_url');

        $visitorMatchCols = ['referer'];
        if ($hasVisitorUtm) $visitorMatchCols[] = 'utm_source';
        if ($hasVisitorLanding) $visitorMatchCols[] = 'landing_url';

        $visitorColsToSelect = array_values(array_filter([
            'id',
            'referer',
            'last_visit',
            'created_at',
            $hasVisitorAi ? 'ai_source' : null,
            $hasVisitorUtm ? 'utm_source' : null,
            $hasVisitorLanding ? 'landing_url' : null,
        ]));

        $allAiVisitors = Visitor::select($visitorColsToSelect)
            ->where(function ($q) use ($hasVisitorAi, $applyAiTokenMatch, $visitorMatchCols) {
                if ($hasVisitorAi) {
                    $q->whereNotNull('ai_source')->orWhere(fn ($sub) => $applyAiTokenMatch($sub, $visitorMatchCols));
                } else {
                    $applyAiTokenMatch($q, $visitorMatchCols);
                }
            })
            ->get();

        $visitorsTotal = $allAiVisitors->count();
        $periodAiVisitors = $allAiVisitors->filter(function ($v) use ($rangeStart, $rangeEnd) {
            $ts = $v->last_visit ?? $v->created_at;
            if (!$ts) return false;
            return $rangeEnd ? ($ts >= $rangeStart && $ts <= $rangeEnd) : ($ts >= $rangeStart);
        });
        $visitorsPeriod = $periodAiVisitors->count();

        foreach ($periodAiVisitors as $v) {
            $platform = ($hasVisitorAi && !empty($v->ai_source))
                ? $v->ai_source
                : (self::detectAiSource($hasVisitorUtm ? $v->utm_source : null, $v->referer, $hasVisitorLanding ? $v->landing_url : null) ?? 'AI Lainnya');
            $ensurePlatform($platform);
            $platforms[$platform]['visitors']++;
        }

        // 2. Page Views from AI
        $hasPvAi = self::hasColumnCached('page_views', 'ai_source');
        $hasPvUtm = self::hasColumnCached('page_views', 'utm_source');
        $pvMatchCols = ['referer'];
        if ($hasPvUtm) $pvMatchCols[] = 'utm_source';

        $pvCols = array_values(array_filter([
            'id',
            'page_path',
            'page_name',
            'referer',
            'created_at',
            $hasPvAi ? 'ai_source' : null,
            $hasPvUtm ? 'utm_source' : null,
        ]));

        $pvBaseQuery = PageView::select($pvCols)->where(function ($q) use ($hasPvAi, $applyAiTokenMatch, $pvMatchCols) {
            if ($hasPvAi) {
                $q->whereNotNull('ai_source')->orWhere(fn ($sub) => $applyAiTokenMatch($sub, $pvMatchCols));
            } else {
                $applyAiTokenMatch($q, $pvMatchCols);
            }
        });

        $pageViewsTotal = (clone $pvBaseQuery)->count();
        $periodAiPageViews = $applyDateRange(clone $pvBaseQuery)->get();
        $pageViewsPeriod = $periodAiPageViews->count();

        $landingPageCounts = [];
        foreach ($periodAiPageViews as $pv) {
            $platform = ($hasPvAi && !empty($pv->ai_source))
                ? $pv->ai_source
                : (self::detectAiSource($hasPvUtm ? $pv->utm_source : null, $pv->referer, null) ?? 'AI Lainnya');
            $ensurePlatform($platform);
            $platforms[$platform]['page_views']++;

            $pathKey = $pv->page_path ?: '/';
            if (!isset($landingPageCounts[$pathKey])) {
                $landingPageCounts[$pathKey] = [
                    'path' => $pathKey,
                    'name' => $pv->page_name ?: $pathKey,
                    'views' => 0,
                ];
            }
            $landingPageCounts[$pathKey]['views']++;
        }

        // 3. Leads from AI (includes historical leads with utm_source=chatgpt.com etc.)
        $leadsTotal = 0;
        $leadsPeriod = 0;
        try {
            $leadQuery = Lead::select(['id', 'utm_source', 'source_url', 'created_at'])
                ->where(function ($q) use ($applyAiTokenMatch) {
                    $applyAiTokenMatch($q, ['utm_source', 'source_url']);
                });

            $allAiLeads = $leadQuery->get();
            $leadsTotal = $allAiLeads->count();

            $periodAiLeads = $allAiLeads->filter(function ($l) use ($rangeStart, $rangeEnd) {
                if (!$l->created_at) return false;
                return $rangeEnd ? ($l->created_at >= $rangeStart && $l->created_at <= $rangeEnd) : ($l->created_at >= $rangeStart);
            });
            $leadsPeriod = $periodAiLeads->count();

            foreach ($periodAiLeads as $lead) {
                $platform = self::detectAiSource($lead->utm_source, null, $lead->source_url) ?? 'AI Lainnya';
                $ensurePlatform($platform);
                $platforms[$platform]['leads']++;
            }
        } catch (Throwable $e) {
            \Log::warning('AI leads stats query warning: ' . $e->getMessage());
        }

        // Sort platforms by combined volume (leads + visitors + page_views)
        $byPlatform = collect(array_values($platforms))
            ->sortByDesc(fn ($p) => ($p['visitors'] * 10) + ($p['leads'] * 20) + $p['page_views'])
            ->values();

        // Also compute all-time leads breakdown by AI platform so user always sees exact ChatGPT etc. count
        $allTimeLeadsByPlatform = collect();
        try {
            $allAiLeadsList = Lead::select(['id', 'utm_source', 'source_url'])
                ->where(function ($q) use ($applyAiTokenMatch) {
                    $applyAiTokenMatch($q, ['utm_source', 'source_url']);
                })->get();

            $groupedAllLeads = [];
            foreach ($allAiLeadsList as $l) {
                $pName = self::detectAiSource($l->utm_source, null, $l->source_url) ?? 'AI Lainnya';
                $groupedAllLeads[$pName] = ($groupedAllLeads[$pName] ?? 0) + 1;
            }
            arsort($groupedAllLeads);
            foreach ($groupedAllLeads as $name => $cnt) {
                $allTimeLeadsByPlatform->push(['platform' => $name, 'count' => $cnt]);
            }
        } catch (Throwable $e) {
            // ignore
        }

        $topLandingPages = collect(array_values($landingPageCounts))
            ->sortByDesc('views')
            ->take(6)
            ->values();

        return [
            'visitors_period' => $visitorsPeriod,
            'visitors_total' => $visitorsTotal,
            'page_views_period' => $pageViewsPeriod,
            'page_views_total' => $pageViewsTotal,
            'leads_period' => $leadsPeriod,
            'leads_total' => $leadsTotal,
            'by_platform' => $byPlatform,
            'all_time_leads_by_platform' => $allTimeLeadsByPlatform,
            'top_landing_pages' => $topLandingPages,
        ];
    }

    /**
     * Get date filter based on period
     */
    public static function resolveDateRange(string $period, ?string $startDate = null, ?string $endDate = null): array
    {
        if ($startDate || $endDate) {
            $start = $startDate ? Carbon::parse($startDate)->startOfDay() : now()->subDays(7)->startOfDay();
            $end = $endDate ? Carbon::parse($endDate)->endOfDay() : now()->endOfDay();
            return [$start, $end];
        }

        $start = match($period) {
            'today' => today()->startOfDay(),
            '7d' => now()->subDays(7)->startOfDay(),
            '30d' => now()->subDays(30)->startOfDay(),
            '90d' => now()->subDays(90)->startOfDay(),
            '1y' => now()->subYear()->startOfDay(),
            default => now()->subDays(7)->startOfDay(),
        };

        return [$start, null];
    }

    /**
     * Human-readable label for selected date range
     */
    public static function getPeriodLabel(string $period, ?string $startDate = null, ?string $endDate = null): string
    {
        if ($startDate || $endDate) {
            $from = $startDate ? Carbon::parse($startDate)->translatedFormat('d M Y') : '...';
            $to = $endDate ? Carbon::parse($endDate)->translatedFormat('d M Y') : Carbon::now()->translatedFormat('d M Y');
            return "{$from} – {$to}";
        }

        return match($period) {
            'today' => 'Hari Ini (' . Carbon::today()->translatedFormat('d M Y') . ')',
            '7d' => '7 Hari Terakhir',
            '30d' => '30 Hari Terakhir',
            '90d' => '90 Hari Terakhir',
            '1y' => '12 Bulan Terakhir',
            default => '7 Hari Terakhir',
        };
    }
}

