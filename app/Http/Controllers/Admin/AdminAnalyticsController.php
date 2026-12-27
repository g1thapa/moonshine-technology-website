<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageView;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AdminAnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        $days = (int) $request->query('range', 30);
        if (!in_array($days, [7, 30, 90], true)) {
            $days = 30;
        }
        $start = now()->subDays($days - 1)->startOfDay();

        $summary = [
            'views' => PageView::where('viewed_at', '>=', $start)->count(),
            'visitors' => PageView::where('viewed_at', '>=', $start)->distinct('visitor_hash')->count('visitor_hash'),
            'referrals' => PageView::where('viewed_at', '>=', $start)->whereNotNull('referrer_domain')->count(),
            'campaigns' => PageView::where('viewed_at', '>=', $start)->whereNotNull('utm_campaign')->distinct('utm_campaign')->count('utm_campaign'),
        ];

        $topPages = PageView::selectRaw('path, COUNT(*) as views, COUNT(DISTINCT visitor_hash) as visitors')
            ->where('viewed_at', '>=', $start)->groupBy('path')->orderByDesc('views')->limit(15)->get();

        $topReferrers = PageView::selectRaw('referrer_domain, COUNT(*) as visits')
            ->where('viewed_at', '>=', $start)->whereNotNull('referrer_domain')
            ->groupBy('referrer_domain')->orderByDesc('visits')->limit(10)->get();

        $campaigns = PageView::selectRaw('utm_source, utm_medium, utm_campaign, COUNT(*) as visits')
            ->where('viewed_at', '>=', $start)->whereNotNull('utm_campaign')
            ->groupBy('utm_source', 'utm_medium', 'utm_campaign')->orderByDesc('visits')->limit(15)->get();

        $daily = PageView::selectRaw('DATE(viewed_at) as visit_date, COUNT(*) as views, COUNT(DISTINCT visitor_hash) as visitors')
            ->where('viewed_at', '>=', $start)->groupBy('visit_date')->orderBy('visit_date')->get();

        return view('admin.analytics.index', compact('summary', 'topPages', 'topReferrers', 'campaigns', 'daily', 'days'));
    }
}
