<?php

namespace App\Http\Controllers;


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
                 'absen' => $user->absen,
                 'kelas' => $user->kelas,
                'avatar_url' => $user->avatar ? asset('storage/' . $user->avatar) : null,
            ]
        ]);
    }

   
public function update(Request $request, GeminiModerationService $moderation)
{
    $user = $request->user();

    $request->validate([
        'name' => 'sometimes|required|string|max:255',
        'bio' => 'nullable|string|max:255',
        'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'absen' => 'sometimes|required',
        'kelas' => 'sometimes|required',
    ]);

    $check = $moderation->isContentSafe(
        $request->input('name'),
        $request->input('bio'),
        $request->input('absen'),
        $request->input('kelas'),
        $request->file('avatar')
   
    );

    if (!$check['is_safe']) {
        return response()->json([
            'status' => 'error',
            'message' => 'Konten ditolak: ' . ($check ['reason']?? 'Konten tidak pantas.'),
        ], 422);
    }

    if ($request->hasFile('avatar')) {
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->avatar = $request->file('avatar')->store('avatars', 'public');
    }

    if ($request->has('name')) {
        $user->name = $request->name;
    }

    if ($request->has('bio')) {
        $user->bio = $request->bio;
    }
    if ($request->has('kelas')) {
        $user->kelas = $request->kelas;
    }
    if ($request->has('absen')) {
        $user->absen = $request->absen;
    }

    $user->save();

    return response()->json([
        'status' => 'success',
        'message' => 'Profile berhasil diperbarui',
        'data' => [
            'id' => $user->id,
            'name' => $user->name,
            'bio' => $user->bio,
            'kelas' => $user->kelas,
            'absen' => $user->absen,
            'avatar_url' => $user->avatar
                ? asset('storage/' . $user->avatar)
                : null,
        ],
    ]);
}
}