<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldTrack($request)) {
            PageView::create([
                'path' => $request->path(),
                'session_id' => $request->session()->getId(),
                'user_agent' => $request->userAgent(),
                'ip_address' => $request->ip(),
                'referer' => $request->header('Referer'),
            ]);
        }

        return $response;
    }

    protected function shouldTrack(Request $request): bool
    {
        if ($request->is('api/*') || $request->is('sanctum/*')) {
            return false;
        }
        if ($request->is('*.js') || $request->is('*.css') || $request->is('*.ico')) {
            return false;
        }

        return true;
    }
}
