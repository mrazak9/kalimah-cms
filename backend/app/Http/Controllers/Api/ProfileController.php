<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Get authenticated user profile.
     */
    public function show(Request $request)
    {
        $user = $request->user()->load('roles');

        return response()->json([
            'user' => $user,
        ]);
    }

    /**
     * Update authenticated user profile.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $user->id,
        ]);

        $user->update($validated);

        // Log activity
        ActivityLog::log('update', $user, 'Updated profile');

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user->load('roles'),
        ]);
    }

    /**
     * Update authenticated user password.
     */
    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        // Verify current password
        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'message' => 'Current password is incorrect',
                'errors' => [
                    'current_password' => ['Current password is incorrect']
                ]
            ], 422);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        // Log activity
        ActivityLog::log('update', $user, 'Changed password');

        return response()->json([
            'message' => 'Password updated successfully',
        ]);
    }

    /**
     * Upload avatar for authenticated user.
     */
    public function uploadAvatar(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Delete old avatar if exists
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Store new avatar
        $path = $request->file('avatar')->store('avatars', 'public');

        $user->update([
            'avatar' => $path,
        ]);

        // Log activity
        ActivityLog::log('update', $user, 'Updated avatar');

        return response()->json([
            'message' => 'Avatar uploaded successfully',
            'user' => $user->load('roles'),
            'avatar_url' => url(Storage::url($path)),
        ]);
    }

    /**
     * Delete avatar for authenticated user.
     */
    public function deleteAvatar(Request $request)
    {
        $user = $request->user();

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $user->update(['avatar' => null]);

            // Log activity
            ActivityLog::log('update', $user, 'Deleted avatar');
        }

        return response()->json([
            'message' => 'Avatar deleted successfully',
            'user' => $user->load('roles'),
        ]);
    }
}
