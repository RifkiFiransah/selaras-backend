<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserProfileController extends Controller
{
    public function edit()
    {
        return view('pages.page_user.profile.index', [
            'title' => 'Profile',
            'user' => auth('web')->user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = auth('web')->user();

        $validated = $request->validate([
            'name' => 'required|min:3|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'no_hp' => 'nullable|min:5|max:16',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:pria,wanita',
            'profile' => 'nullable|image|max:4096',
            'password' => 'nullable|min:8|confirmed',
        ]);

        if ($request->hasFile('profile')) {
            $path = $request->file('profile')->store('user_images', 'public');

            if ($user->profile && Storage::disk('public')->exists($user->profile)) {
                Storage::disk('public')->delete($user->profile);
            }

            $validated['profile'] = $path;
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('user.profile.edit')->with('success', 'Profile berhasil diupdate');
    }
}
