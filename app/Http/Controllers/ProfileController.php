<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\GeminiModerationService;
class ProfileController extends Controller
{
    public function show(Request $request) 
    {
        $user = $request->user();
        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'role' => $user->role,
                'bio' => $user->bio,
                'avatar_url' => $user->avatar ? asset('storage/' . $user->avatar) : null,
            ]
        ]);
    }
    public function update(Request $request)
    {
        $user = $request->user();;

        $request->validate([
            'nama' => 'sometimes|required|string|max:255',
            'bio' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
           }
           $path = $request->file('avatar')->store('avatars'. 'public');
           $user->avatar = $path;
        }
        if ($request->has('name')) {
            $user->name = $request->name;
        }
        if ($request->has('bio')) {
            $user->bio = $request->bio;
        }
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Profile berhasil diperbaui',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'bio' => $user->bio,
                'avatar_url' => $user->avatar ? asset('storage/' . $user->avatar) : null,
            ]
        ]);
    }
    public function security(Request $request, GeminiModerationService $moderation)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'bio' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        $check = $moderation->isContentSafe(
            $request->input('bio'),
            $request->file('avatar')
        );
        if (!$check['is_safe']) {
            return response()->json([
                'status'=> 'error',
                'message' => 'Konten ditolak: ' . ($check['reason']?? 'Mengandungg kata kasar atau gambar tidak pantas.'),

            ],422);
        }

    }
}
