<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        return view('admin.profile', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'username' => ['nullable', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:32'],
            'school_name' => ['nullable', 'string', 'max:255'],
            'school_address' => ['nullable', 'string', 'max:2000'],
        ]);

        $user->fill($validated)->save();

        return redirect()->route('profile.show')->with('status', 'Profil berhasil diperbarui.');
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $user = $request->user();
        $file = $validated['avatar'];
        $filename = uniqid('avatar_', true) . '.' . $file->getClientOriginalExtension();
        $destination = public_path('avatars');

        if (!is_dir($destination)) {
            mkdir($destination, 0755, true);
        }

        if ($user->avatar_path && file_exists(public_path($user->avatar_path))) {
            @unlink(public_path($user->avatar_path));
        }

        $file->move($destination, $filename);

        $user->avatar_path = 'avatars/' . $filename;
        $user->save();

        return redirect()->route('profile.show')->with('status', 'Foto profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sama.',
        ]);

        $user = $request->user();
        $user->password = $validated['password'];
        $user->save();

        return redirect()->route('profile.show')->with('status', 'Kata sandi berhasil diperbarui.');
    }
}
