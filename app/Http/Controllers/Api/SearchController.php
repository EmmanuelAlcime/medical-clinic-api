<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = trim($request->get('q', ''));
        if (strlen($q) < 2) {
            return response()->json([
                'doctors' => [],
                'blog' => [],
                'services' => [],
                'team' => [],
                'pages' => [],
            ]);
        }

        $term = '%' . $q . '%';

        $doctors = Doctor::where('name', 'like', $term)
            ->orWhere('specialty', 'like', $term)
            ->orWhere('location', 'like', $term)
            ->limit(5)
            ->get()
            ->map(fn ($d) => ['id' => $d->id, 'name' => $d->name, 'url' => '/book-appointment', 'type' => 'doctor']);

        $blog = BlogPost::where('title', 'like', $term)
            ->orWhere('excerpt', 'like', $term)
            ->orWhere('category', 'like', $term)
            ->limit(5)
            ->get()
            ->map(fn ($p) => ['id' => $p->id, 'title' => $p->title, 'url' => '/blog/' . $p->slug, 'type' => 'blog']);

        $services = Service::where('title', 'like', $term)
            ->orWhere('description', 'like', $term)
            ->orWhere('category', 'like', $term)
            ->limit(5)
            ->get()
            ->map(fn ($s) => ['id' => $s->id, 'title' => $s->title, 'url' => '/services', 'type' => 'service']);

        $team = TeamMember::where('name', 'like', $term)
            ->orWhere('title', 'like', $term)
            ->limit(5)
            ->get()
            ->map(fn ($t) => ['id' => $t->id, 'name' => $t->name, 'url' => '/about/team', 'type' => 'team']);

        $pageTitles = [
            '/' => 'Home',
            '/about' => 'About Us',
            '/about/history' => 'History',
            '/about/team' => 'Team',
            '/services' => 'Services',
            '/blog' => 'Blog',
            '/contact' => 'Contact',
            '/book-appointment' => 'Book Appointment',
        ];

        $pages = collect($pageTitles)
            ->filter(fn ($title) => stripos($title, $q) !== false || stripos($q, $title) !== false)
            ->map(fn ($title, $path) => ['path' => $path, 'title' => $title, 'url' => $path, 'type' => 'page'])
            ->values()
            ->take(5);

        return response()->json([
            'doctors' => $doctors,
            'blog' => $blog,
            'services' => $services,
            'team' => $team,
            'pages' => $pages,
        ]);
    }
}
