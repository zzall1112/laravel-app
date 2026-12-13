<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan Form Login SIPRESMA
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Memproses Otentikasi Pengguna Administrator
     */
    public function login(Request $request)
    {
        // Validasi Input
        $request->validate([
            'identity' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'identity.required' => 'Nomor Induk atau Surel wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // Cek tipe input identity (email atau username)
        $loginType = filter_var($request->identity, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $loginType => $request->identity,
            'password' => $request->password,
        ];

        // Eksekusi Login dengan Auth
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            if (Auth::user()->role !== 'admin') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'identity' => 'Akun ini bukan akun administrator.',
                ])->onlyInput('identity');
            }

            $request->session()->regenerate();

            // Redirect ke halaman dashboard
            return redirect()->intended(route('admin.dashboard'));
        }

        // Kembalikan ke form jika kredensial tidak cocok
        return back()->withErrors([
            'identity' => 'Kredensial yang Anda masukkan tidak cocok dengan data kami.',
        ])->onlyInput('identity');
    }

    /**
     * Memproses Logout Pengguna
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}