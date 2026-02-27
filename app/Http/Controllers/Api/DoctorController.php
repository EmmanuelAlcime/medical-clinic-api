<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(): JsonResponse
    {
        $doctors = Doctor::orderBy('order')->get()->map(fn ($d) => [
            'id' => $d->id,
            'name' => $d->name,
            'image' => $d->image_url,
            'specialty' => $d->specialty,
            'location' => $d->location,
            'locationFull' => $d->location_full,
            'link' => $d->booking_link,
            'availability' => $d->availability,
            'availableDays' => $d->available_days ?? [],
        ]);

        return response()->json($doctors);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'image_url' => 'nullable|string',
            'specialty' => 'required|string',
            'location' => 'required|string',
            'location_full' => 'required|string',
            'booking_link' => 'nullable|string',
            'availability' => 'required|string',
            'available_days' => 'nullable|array',
            'order' => 'nullable|integer',
        ]);

        $doctor = Doctor::create($validated);

        return response()->json($doctor, 201);
    }

    public function update(Request $request, Doctor $doctor): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string',
            'image_url' => 'nullable|string',
            'specialty' => 'sometimes|string',
            'location' => 'sometimes|string',
            'location_full' => 'sometimes|string',
            'booking_link' => 'nullable|string',
            'availability' => 'sometimes|string',
            'available_days' => 'nullable|array',
            'order' => 'nullable|integer',
        ]);

        $doctor->update($validated);

        return response()->json($doctor);
    }

    public function destroy(Doctor $doctor): JsonResponse
    {
        $doctor->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
