<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;


class CustomerProfileController extends Controller
{
    // Show customer profile
    public function edit()
    {
        $user = Auth::user();

        return view('customer.profile.edit', compact('user'));
    }

    // Update customer profile
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:1000',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('profile_image')) {

            if ($user->profile_image) {
                Storage::disk('public')->delete($user->profile_image);
            }

            $validated['profile_image'] = $request->file('profile_image')
                ->store('customer_profiles', 'public');
        }

        $user->update($validated);

        return redirect()
            ->route('customer.profile.edit')
            ->with('success', 'Your profile has been updated successfully!');
    }
    // Change Customer Password
public function updatePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|string|min:8|confirmed',
    ]);

    $user = Auth::user();

    // Check current password
    if (!Hash::check($request->current_password, $user->password)) {
        return back()->withErrors([
            'current_password' => 'Your current password is incorrect.'
        ]);
    }

    // Update new password
    $user->update([
        'password' => Hash::make($request->new_password),
    ]);

    return back()->with(
        'password_success',
        'Your password has been changed successfully!'
    );
}
}
