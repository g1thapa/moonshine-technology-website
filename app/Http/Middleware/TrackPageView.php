<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if (!$request->isMethod('GET') || $request->expectsJson()) return $response;
        if ($request->cookie('analytics_consent') !== 'yes') return $response;

        $visitorId = $request->cookie('ms_visitor_id');
        if (!is_string($visitorId) || !Str::isUuid($visitorId)) {
            $visitorId = (string) Str::uuid();
            $response->headers->setCookie(cookie('ms_visitor_id', $visitorId, 0, '/', null, $request->isSecure(), true, false, 'Lax'));
        }

        $referrerHost = null;
        $referrer = $request->headers->get('referer');
        if (is_string($referrer) && filter_var($referrer, FILTER_VALIDATE_URL)) {
            $host = parse_url($referrer, PHP_URL_HOST);
            if (is_string($host)) {
                $host = strtolower($host);
                if (!in_array($host, [strtolower($request->getHost()), 'www.' . strtolower($request->getHost())], true)) {
                    $referrerHost = substr($host, 0, 190);
                }
            }
        }

        PageView::create([
            'path' => substr('/' . ltrim($request->path(), '/'), 0, 500),
            'visitor_hash' => hash_hmac('sha256', $visitorId, (string) config('app.key')),
            'referrer_domain' => $referrerHost,
            'utm_source' => $this->safeValue($request->query('utm_source'), 120),
            'utm_medium' => $this->safeValue($request->query('utm_medium'), 120),
            'utm_campaign' => $this->safeValue($request->query('utm_campaign'), 160),
            'viewed_at' => now(),
        ]);
        return $response;
    }

    private function safeValue(mixed $value, int $limit): ?string
    {
        if (!is_string($value)) return null;
        $value = trim(strip_tags($value));
        return $value === '' ? null : substr($value, 0, $limit);
    }
}
