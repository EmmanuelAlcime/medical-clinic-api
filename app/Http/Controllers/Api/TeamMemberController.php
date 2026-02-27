<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $flat = $request->boolean('flat');
        if ($flat) {
            return response()->json(TeamMember::orderBy('role')->orderBy('order')->get());
        }

        $members = TeamMember::orderBy('role')->orderBy('order')->get()->groupBy('role');
        $result = [
            'founders' => $members->get('founder', collect())->values(),
            'physicians' => $members->get('physician', collect())->values(),
            'clinical' => $members->get('clinical', collect())->values(),
            'registration' => $members->get('registration', collect())->values(),
            'office_manager' => $members->get('office_manager', collect())->first(),
        ];

        return response()->json($result);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'title' => 'nullable|string',
            'bio' => 'nullable|string',
            'image_url' => 'nullable|string',
            'role' => 'required|in:founder,physician,clinical,registration,office_manager',
            'order' => 'nullable|integer',
        ]);

        $member = TeamMember::create($validated);

        return response()->json($member, 201);
    }

    public function update(Request $request, TeamMember $teamMember): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string',
            'title' => 'nullable|string',
            'bio' => 'nullable|string',
            'image_url' => 'nullable|string',
            'role' => 'sometimes|in:founder,physician,clinical,registration,office_manager',
            'order' => 'nullable|integer',
        ]);

        $teamMember->update($validated);

        return response()->json($teamMember);
    }

    public function destroy(TeamMember $teamMember): JsonResponse
    {
        $teamMember->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
