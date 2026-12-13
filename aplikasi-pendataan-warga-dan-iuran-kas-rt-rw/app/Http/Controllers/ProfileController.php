<?php

namespace App\Http\Controllers;

use App\Http\Requests\PasswordUpdateRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil & pengaturan.
     */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        return view('pengaturan.index', compact('user'));
    }

    /**
     * Memperbarui informasi profil utama.
     */
    public function updateProfile(ProfileUpdateRequest $request)
    {
        /** @var User $user */
        $user = Auth::user();

        // Mengambil data yang sudah lolos validasi dari FormRequest
        $validated = $request->validated();

        // Upload avatar jika file disertakan di form utama
        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Memperbarui foto profil / avatar secara terpisah (AJAX / Form Auto-Submit).
     */
    public function updateAvatar(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Hapus avatar lama jika ada
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Simpan avatar baru
        $path = $request->file('avatar')->store('avatars', 'public');

        $user->update([
            'avatar' => $path,
        ]);

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }

    /**
     * Memperbarui kata sandi.
     */
    public function updatePassword(PasswordUpdateRequest $request)
    {
        /** @var User $user */
        $user = Auth::user();

        // Ambil data password baru dari FormRequest yang sudah tervalidasi
        $user->update([
            'password' => Hash::make($request->validated('password')),
        ]);

        return back()->with('success', 'Kata sandi berhasil diperbarui!');
    }

    /**
     * Memperbarui preferensi akun via AJAX (Switch Notifikasi / Mode Gelap).
     */
    public function updatePreference(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'email_notifications' => 'nullable|boolean',
            'dark_mode'           => 'nullable|boolean',
        ]);

        $user->update($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Preferensi berhasil diperbarui.',
        ]);
    }

    /**
     * Menonaktifkan / Menghapus akun pengguna.
     */
    public function destroy(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        // Hapus avatar pengguna jika ada
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Logout dan hapus akun
        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Akun Anda berhasil dinonaktifkan.');
    }

    /**
     * Reset password pengguna oleh Admin dari web tanpa butuh email.
     */
    public function adminResetPassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::findOrFail($id);
        
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password pengguna ' . $user->name . ' berhasil diperbarui!');
    }
}