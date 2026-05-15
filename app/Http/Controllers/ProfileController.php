<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // ==========================================
    // 1. Display the Profile Page
    // ==========================================
    public function show()
    {
        // Return the profile view. 
        // (Assuming your blade file is at resources/views/profile.blade.php)
        return view('profile'); 
    }

    // ==========================================
    // 2. Handle the Form Submission
    // ==========================================
   public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'preferred_zone' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // 2MB max
        ]);

        // Handle the avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if it exists
            if ($user->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar);
            }

            // Store the new image in the 'avatars' directory on the public disk
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $avatarPath;
        }

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }
    // ==========================================
    // 3. Delete the User Account
    // ==========================================
    public function destroy(\Illuminate\Http\Request $request)
    {
        $user = auth()->user();

        // 1. Log the user out first
        auth()->logout();

        // 2. Delete the user from the database
        $user->delete();

        // 3. Invalidate the session for security
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // 4. Redirect to the login/home page
        return redirect('/login')->with('success', 'Your account has been successfully deleted.');
    }
}