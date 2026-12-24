<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\AnalyticsEvent;

class TrackPageView
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Only track GET requests from real human browsers, skip admin, AJAX/assets, and bots
        if ($request->isMethod('GET')
            && !$request->is('admin*')
            && !$request->is('track*')
            && !$request->is('sitemap*')
            && !$request->ajax()
            && !$request->expectsJson()
            && !AnalyticsEvent::isBotUserAgent($request->userAgent())
        ) {
            AnalyticsEvent::record('pageview', $request->fullUrl());
        }

        return $response;
    }
}
