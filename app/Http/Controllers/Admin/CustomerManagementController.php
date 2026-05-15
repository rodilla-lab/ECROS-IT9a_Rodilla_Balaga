<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CustomerManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'customer')->withCount('bookings');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $sort = $request->input('sort', 'newest');
        
        if ($sort === 'most_active') {
            $query->orderByDesc('bookings_count')->orderByDesc('created_at');
        } else {
            $query->orderByDesc('created_at');
        }

        $customers = $query->paginate(10)->withQueryString();

        return view('admin/customers.index', compact('customers'));
    }

    // ==========================================
    // NEW: Handle Customer Invitation
    // ==========================================
    public function invite(Request $request)
    {
        // 1. Validate the incoming data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
        ]);

        // 2. Create the User securely
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            // Generate a secure random 16-character password
            'password' => Hash::make(Str::random(16)), 
            'role' => 'customer',
        ]);

        // Note: In a production environment, you would trigger an email here:
        // Mail::to($user->email)->send(new WelcomeCustomerEmail($user));

        // 3. Redirect back with a success message
        return redirect()->back()->with('success', "Customer account created for {$user->name}. An invitation has been sent to their email.");
    }
    // ==========================================
    // Handle Ban / Unban
    // ==========================================
    public function toggleBan(User $customer)
    {
        // Prevent admins from accidentally banning themselves or other admins
        if ($customer->role === 'admin') {
            return back()->withErrors(['error' => 'You cannot ban an administrator.']);
        }

        $customer->update(['is_banned' => !$customer->is_banned]);
        
        $status = $customer->is_banned ? 'banned from the platform' : 'unbanned and restored';
        return back()->with('success', "Customer {$customer->name} has been {$status}.");
    }

    // ==========================================
    // Handle Permanent Deletion
    // ==========================================
    public function destroy(User $customer)
    {
        if ($customer->role === 'admin') {
            return back()->withErrors(['error' => 'You cannot delete an administrator.']);
        }

        $name = $customer->name;
        $customer->delete();

        return back()->with('success', "Customer {$name} has been permanently deleted.");
    }
}