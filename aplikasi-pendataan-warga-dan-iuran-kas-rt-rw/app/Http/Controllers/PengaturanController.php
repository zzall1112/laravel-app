<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengaturanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('pengaturan.index', compact('user'));
    }

    public function updatePreferences(Request $request)
    {
        $user = Auth::user();

        $user->update([
            'email_notifications' => $request->has('email_notifications'),
            'dark_mode'           => $request->has('dark_mode'),
            'language'            => $request->input('language', 'id'),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Preferensi berhasil diperbarui!',
            'dark_mode' => $user->dark_mode,
            'language'  => $user->language,
        ]);
    }
}