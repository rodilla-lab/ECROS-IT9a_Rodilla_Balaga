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
        ]);

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }
}