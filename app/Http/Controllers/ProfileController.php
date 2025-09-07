<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateProfileRequest;

class ProfileController extends Controller
{
    /**
     * Show the profile settings page.
     */
    public function show()
    {
        $user = Auth::user();
        return view('profile.settings', compact('user'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(UpdateProfileRequest $request)
    {
        $user = Auth::user();
        $validated = $request->validated();

        // Handle avatar upload
        if ($request->hasFile('author_avatar')) {
            // Delete old avatar if exists
            if ($user->author_avatar) {
                Storage::disk('public')->delete($user->author_avatar);
            }

            // Store new avatar
            $avatarPath = $request->file('author_avatar')->store('avatars', 'public');
            $validated['author_avatar'] = $avatarPath;
        }

        // Clean up social links - remove empty values
        if (isset($validated['social_links'])) {
            $validated['social_links'] = array_filter($validated['social_links'], function($value) {
                return !empty($value);
            });
        }

        // Update user
        $user->update($validated);

        return redirect()->route('profile.settings')
            ->with('success', 'Profile updated successfully!');
    }

    /**
     * Show the public author profile page.
     */
    public function publicProfile($id)
    {
        $user = \App\Models\User::findOrFail($id);

        // Get the author's published posts
        $posts = $user->publishedPosts()
            ->with(['category', 'tags'])
            ->latest('published_at')
            ->get();

        return view('profile.public', compact('user', 'posts'));
    }
}
