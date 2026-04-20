<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        return response()->json($request->user()->load('role', 'profile'));
    }

    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'      => 'sometimes|string|max:255',
            'community' => 'sometimes|nullable|string|max:150',
            'phone'     => 'sometimes|nullable|string|max:20',
            'address'   => 'sometimes|nullable|string|max:500',
        ]);

        $user = $request->user();

        if (isset($data['name'])) {
            $user->update(['name' => $data['name']]);
        }

        $profileData = array_filter([
            'community' => $data['community'] ?? null,
            'phone'     => $data['phone'] ?? null,
            'address'   => $data['address'] ?? null,
        ], fn($v) => $v !== null);

        if (!empty($profileData)) {
            $user->profile()->updateOrCreate(['user_id' => $user->id], $profileData);
        }

        return response()->json($user->fresh(['role', 'profile']));
    }
}
