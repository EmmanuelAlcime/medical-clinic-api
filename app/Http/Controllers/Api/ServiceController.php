<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        if ($request->boolean('flat')) {
            return response()->json(Service::orderBy('is_primary', 'desc')->orderBy('order')->get());
        }

        $primary = Service::where('is_primary', true)->orderBy('order')->get();
        $otherLeft = Service::where('is_primary', false)->where('side', 'left')->orderBy('order')->pluck('title')->values();
        $otherRight = Service::where('is_primary', false)->where('side', 'right')->orderBy('order')->pluck('title')->values();

        return response()->json([
            'primary' => $primary,
            'otherLeft' => $otherLeft,
            'otherRight' => $otherRight,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'subtitle' => 'nullable|string',
            'category' => 'nullable|string',
            'description' => 'nullable|string',
            'icon_type' => 'nullable|string',
            'bullets' => 'nullable|array',
            'order' => 'nullable|integer',
            'is_primary' => 'nullable|boolean',
            'side' => 'nullable|in:left,right',
        ]);

        $validated['is_primary'] = $validated['is_primary'] ?? true;

        $service = Service::create($validated);

        return response()->json($service, 201);
    }

    public function update(Request $request, Service $service): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|string',
            'subtitle' => 'nullable|string',
            'category' => 'nullable|string',
            'description' => 'nullable|string',
            'icon_type' => 'nullable|string',
            'bullets' => 'nullable|array',
            'order' => 'nullable|integer',
            'is_primary' => 'nullable|boolean',
            'side' => 'nullable|in:left,right',
        ]);

        $service->update($validated);

        return response()->json($service);
    }

    public function destroy(Service $service): JsonResponse
    {
        $service->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
