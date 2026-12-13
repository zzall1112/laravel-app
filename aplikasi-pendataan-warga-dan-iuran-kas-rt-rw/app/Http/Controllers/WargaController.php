<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Exports\WargaExport; // <-- Import WargaExport
use Maatwebsite\Excel\Facades\Excel; // <-- Import Facade Excel
use Illuminate\Http\Request;

class WargaController extends Controller
{
    public function index(Request $request)
    {
        $query = Warga::query();

        // Fitur Pencarian Global
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'LIKE', "%{$search}%")
                  ->orWhere('nik', 'LIKE', "%{$search}%")
                  ->orWhere('alamat', 'LIKE', "%{$search}%");
            });
        }

        // appends($request->all()) memastikan parameter 'q' tidak hilang saat klik halaman berikutnya (pagination)
        $wargas = $query->latest()->paginate(10)->appends($request->all());

        return view('warga.index', compact('wargas'));
    }

    public function create()
    {
        return view('warga.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik'               => 'required|digits:16|unique:wargas,nik',
            'nama_lengkap'      => 'required|string|max:255',
            'jenis_kelamin'     => 'required|in:L,P',
            'no_rt'             => 'required|string|max:3',
            'no_rw'             => 'required|string|max:3',
            'alamat'            => 'required|string',
            'status_pembayaran' => 'required|in:Lunas,Belum Lunas',
        ]);

        Warga::create($validated);

        return redirect()->route('warga.index')->with('success', 'Data warga berhasil ditambahkan.');
    }

    public function edit(Warga $warga)
    {
        return view('warga.edit', compact('warga'));
    }

    public function update(Request $request, Warga $warga)
    {
        $validated = $request->validate([
            'nik'               => 'required|digits:16|unique:wargas,nik,' . $warga->id,
            'nama_lengkap'      => 'required|string|max:255',
            'jenis_kelamin'     => 'required|in:L,P',
            'no_rt'             => 'required|string|max:3',
            'no_rw'             => 'required|string|max:3',
            'alamat'            => 'required|string',
            'status_pembayaran' => 'required|in:Lunas,Belum Lunas',
        ]);

        $warga->update($validated);

        return redirect()->route('warga.index')->with('success', 'Data warga berhasil diperbarui.');
    }

    public function destroy(Warga $warga)
    {
        $warga->delete();
        return redirect()->route('warga.index')->with('success', 'Data warga berhasil dihapus.');
    }

    /**
     * Fungsi Ekspor Excel Data Warga
     */
    public function export()
    {
        $namaFile = 'Data_Warga_RT_' . date('Y-m-d_H-i-s') . '.xlsx';
        return Excel::download(new WargaExport, $namaFile);
    }
}