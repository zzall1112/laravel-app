<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    /**
     * Menampilkan daftar pengumuman (Dashboard / Index Pengumuman)
     */
    public function index(Request $request)
    {
        // 1. Query Dasar & Filter Kategori (jika ada checkbox yang dipilih)
        $query = Pengumuman::query();

        if ($request->has('kategori') && is_array($request->kategori)) {
            $query->whereIn('kategori', $request->kategori);
        }

        // 2. Ambil Pengumuman Utama (Terbaru / Paling Atas)
        $pengumumanUtama = (clone $query)->latest()->first();

        // 3. Ambil Pengumuman Lainnya (Kecuali pengumuman utama)
        $pengumumanLain = (clone $query)
            ->when($pengumumanUtama, function ($q) use ($pengumumanUtama) {
                return $q->where('id', '!=', $pengumumanUtama->id);
            })
            ->latest()
            ->paginate(4) // Jumlah per halaman
            ->withQueryString(); // Mempertahankan filter kategori saat klik pagination

        // 4. Hitung Statistik Singkat (Kartu di bagian atas)
        $totalAktif   = Pengumuman::count();
        $totalTayangan = Pengumuman::sum('views'); // Pastikan ada kolom 'views' di database
        $perluRespon  = Pengumuman::where('kategori', 'Darurat / Mendesak')->count();

        // 5. Kirim data ke View Blade
        return view('pengumuman.index', compact(
            'pengumumanUtama',
            'pengumumanLain',
            'totalAktif',
            'totalTayangan',
            'perluRespon'
        ));
    }

    /**
     * Menampilkan form tambah pengumuman
     */
    public function create()
    {
        return view('pengumuman.create');
    }

    /**
     * Menampilkan detail pengumuman & menambah statistik tayangan
     */
    public function show($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        
        // Tambah jumlah tayangan / views
        $pengumuman->increment('views');

        return view('pengumuman.show', compact('pengumuman'));
    }

    /**
     * Menampilkan form edit pengumuman
     */
    public function edit($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        return view('pengumuman.edit', compact('pengumuman'));
    }

    /**
     * Menghapus pengumuman
     */
    public function destroy($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        
        // Hapus gambar jika ada di storage (Opsional)
        if ($pengumuman->gambar && \Storage::exists('public/' . $pengumuman->gambar)) {
            \Storage::delete('public/' . $pengumuman->gambar);
        }

        $pengumuman->delete();

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}