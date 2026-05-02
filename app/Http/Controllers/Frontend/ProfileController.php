<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;

class ProfileController extends Controller
{
    /**
     * Display user profile page
     */
    public function edit()
    {
        $user = auth()->user();
        return view('fe.profile', compact('user'));
    }

    /**
     * Update user profile
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        // Validate input
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['required', 'string', 'regex:/^(\+62|0)[0-9]{9,12}$/', 'unique:users,phone,' . $user->id],
            'bank_account_number' => ['nullable', 'string', 'max:100'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'profile_picture' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        // Backward compatibility: support old field name from frontend.
        if (!$request->filled('bank_account_number') && $request->filled('bank_account')) {
            $validated['bank_account_number'] = $request->input('bank_account');
        }

        // Update user data
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'];
        $user->bank_account_number = $validated['bank_account_number'] ?? null;

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old image if exists
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            // Store new image
            $path = $request->file('profile_picture')->store('profile-pictures', 'public');
            $user->profile_picture = $path;
        }

        // Update password if provided
        if ($validated['password']) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Profil Anda berhasil diperbarui!');
    }

    /**
     * Display user bookings
     */
    public function bookings()
    {
        $bookings = auth()->user()->bookings()
            ->with(['room', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $restaurantOrders = auth()->user()->restaurantOrders()
            ->with('details.menu')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('fe.bookings', compact('bookings', 'restaurantOrders'));
    }
}
