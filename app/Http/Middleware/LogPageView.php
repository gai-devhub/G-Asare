<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;

class LogPageView
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if ($request->isMethod('get')
            && $response->getStatusCode() >= 200
            && $response->getStatusCode() < 300
            && ! $request->is('admin*', 'storage/*', 'up', 'sitemap.xml')
            && ! $request->expectsJson()
            && ! preg_match('/bot|crawl|spider|slurp|curl|wget|python|headless/i', (string) $request->userAgent())
        ) {
            try {
                ActivityLog::recordFromRequest('View', 'Someone viewed page');
            } catch (\Throwable $e) {
                // Never break a user request due to activity logging
            }
        }

        return $response;
    }
}

