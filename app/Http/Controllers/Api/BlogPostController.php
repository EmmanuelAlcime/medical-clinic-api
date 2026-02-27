<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BlogPostController extends Controller
{
    public function index(): JsonResponse
    {
        $posts = BlogPost::orderBy('published_at', 'desc')->get()->map(fn ($p) => [
            'id' => $p->id,
            'title' => $p->title,
            'slug' => $p->slug,
            'excerpt' => $p->excerpt,
            'category' => $p->category,
            'image' => $p->image_url,
            'date' => $p->published_at?->format('F j, Y'),
            'dateStamp' => $p->published_at?->format('Y-m-d'),
        ]);

        return response()->json($posts);
    }

    public function show(string $slug): JsonResponse
    {
        $post = BlogPost::where('slug', $slug)->firstOrFail();

        return response()->json([
            'id' => $post->id,
            'title' => $post->title,
            'slug' => $post->slug,
            'excerpt' => $post->excerpt,
            'content' => $post->content,
            'category' => $post->category,
            'image' => $post->image_url,
            'date' => $post->published_at?->format('F j, Y'),
            'dateStamp' => $post->published_at?->format('Y-m-d'),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'slug' => 'required|string|unique:blog_posts,slug',
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'image_url' => 'nullable|string',
            'category' => 'nullable|string',
            'published_at' => 'nullable|date',
        ]);

        $post = BlogPost::create($validated);

        return response()->json($post, 201);
    }

    public function update(Request $request, BlogPost $blogPost): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|string',
            'slug' => 'sometimes|string|unique:blog_posts,slug,' . $blogPost->id,
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'image_url' => 'nullable|string',
            'category' => 'nullable|string',
            'published_at' => 'nullable|date',
        ]);

        $blogPost->update($validated);

        return response()->json($blogPost);
    }

    public function destroy(BlogPost $blogPost): JsonResponse
    {
        $blogPost->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
