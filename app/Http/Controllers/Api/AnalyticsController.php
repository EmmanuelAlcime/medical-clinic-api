<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PageView;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class AnalyticsController extends Controller
{
    /** Paths starting with these prefixes are not counted (dashboard, auth). */
    private const IGNORED_PATH_PREFIXES = ['/dashboard', '/auth'];

    private function isPublicPath(string $path): bool
    {
        foreach (self::IGNORED_PATH_PREFIXES as $prefix) {
            if (str_starts_with($path, $prefix)) {
                return false;
            }
        }
        return true;
    }

    public function track(Request $request): JsonResponse
    {
        $validated = $request->validate(['path' => 'required|string|max:500']);
        $path = $validated['path'];

        if (! $this->isPublicPath($path)) {
            return response()->json(['ok' => true]);
        }

        PageView::create([
            'path' => $path,
            'session_id' => $request->hasSession() ? $request->session()->getId() : null,
            'user_agent' => $request->userAgent(),
            'ip_address' => $request->ip(),
            'referer' => $request->header('Referer'),
        ]);

        return response()->json(['ok' => true]);
    }

    public function overview(Request $request): JsonResponse
    {
        $days = (int) $request->get('days', 30);
        $since = Carbon::now()->subDays($days);

        $query = PageView::where('created_at', '>=', $since);
        foreach (self::IGNORED_PATH_PREFIXES as $prefix) {
            $query->where('path', 'not like', $prefix.'%');
        }
        $views = $query->get();

        $totalViews = $views->count();
        $sessions = $views->groupBy('session_id')->filter(fn ($g) => ! empty($g->first()->session_id));
        $uniqueSessions = $sessions->count();

        // Bounce rate: sessions that viewed exactly 1 page
        $bouncedSessions = $sessions->filter(fn ($g) => $g->count() === 1)->count();
        $bounceRate = $uniqueSessions > 0 ? round(($bouncedSessions / $uniqueSessions) * 100, 1) : 0;

        // Avg session duration (seconds): per session, max(created_at) - min(created_at)
        $totalDuration = 0;
        $sessionsWithDuration = 0;
        foreach ($sessions as $sessionViews) {
            $count = $sessionViews->count();
            if ($count < 2) {
                continue;
            }
            $min = $sessionViews->min('created_at');
            $max = $sessionViews->max('created_at');
            $totalDuration += Carbon::parse($max)->diffInSeconds(Carbon::parse($min));
            $sessionsWithDuration++;
        }
        $avgDuration = $sessionsWithDuration > 0
            ? round($totalDuration / $sessionsWithDuration)
            : 0;

        $byDay = $views->groupBy(fn ($v) => Carbon::parse($v->created_at)->format('Y-m-d'))
            ->map->count()
            ->sortKeys();

        $topPages = $views->groupBy('path')
            ->map->count()
            ->sortDesc()
            ->take(10)
            ->map(fn ($count, $path) => ['path' => $path, 'views' => $count])
            ->values();

        // Countries: resolve IPs via ip-api.com (free, 45 req/min)
        $viewsByCountry = $this->getViewsByCountry($views);

        return response()->json([
            'totalViews' => $totalViews,
            'uniqueSessions' => $uniqueSessions,
            'bounceRate' => $bounceRate,
            'avgSessionDuration' => $avgDuration,
            'viewsByDay' => $byDay,
            'topPages' => $topPages,
            'viewsByCountry' => $viewsByCountry,
        ]);
    }

    /** @return array<int, array{country: string, countryCode: string, views: int}> */
    private function getViewsByCountry($views): array
    {
        $byIp = $views->filter(fn ($v) => ! empty($v->ip_address))
            ->groupBy('ip_address')
            ->map->count();

        $ipToCountry = [];
        $uniqueIps = $byIp->keys()->take(100)->values()->all();

        foreach ($uniqueIps as $ip) {
            if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
                continue;
            }
            $cacheKey = "geo_{$ip}";
            $cached = Cache::get($cacheKey);
            if ($cached !== null) {
                $ipToCountry[$ip] = $cached;
                continue;
            }
            try {
                $res = Http::timeout(2)->get("http://ip-api.com/json/{$ip}?fields=country,countryCode");
                if ($res->successful()) {
                    $data = $res->json();
                    $ipToCountry[$ip] = $data;
                    Cache::put($cacheKey, $data, now()->addDays(7));
                }
            } catch (\Throwable) {
                // Skip on failure
            }
        }

        $byCountry = [];
        foreach ($byIp as $ip => $count) {
            $country = $ipToCountry[$ip] ?? null;
            $countryName = $country['country'] ?? 'Unknown';
            $countryCode = $country['countryCode'] ?? 'XX';
            if (! isset($byCountry[$countryCode])) {
                $byCountry[$countryCode] = ['country' => $countryName, 'countryCode' => $countryCode, 'views' => 0];
            }
            $byCountry[$countryCode]['views'] += $count;
        }

        return array_values(collect($byCountry)->sortByDesc('views')->values()->all());
    }

    public function pages(): JsonResponse
    {
        $query = PageView::query();
        foreach (self::IGNORED_PATH_PREFIXES as $prefix) {
            $query->where('path', 'not like', $prefix.'%');
        }
        $pages = $query->selectRaw('path, COUNT(*) as views')
            ->groupBy('path')
            ->orderByDesc('views')
            ->get();

        return response()->json($pages);
    }
}
