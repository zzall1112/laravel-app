<?php

namespace App\Http\Controllers;

use App\Models\KartuKeluarga;
use App\Models\Warga;
use Illuminate\Http\Request;

class KartuKeluargaController extends Controller
{
    /**
     * Tampilkan daftar Kartu Keluarga dari Database
     */
    public function index()
    {
        // Mengambil data KK beserta relasi anggotanya
        $kartuKeluarga = KartuKeluarga::with('anggota')
            ->latest()
            ->paginate(10);

        return view('kartu-keluarga.index', compact('kartuKeluarga'));
    }

    /**
     * Form Tambah Kartu Keluarga
     */
    public function create()
    {
        return view('kartu-keluarga.create');
    }

    /**
     * Simpan Kartu Keluarga Baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_kk'             => 'required|digits:16|unique:kartu_keluarga,nomor_kk',
            'nama_kepala_keluarga' => 'required|string|max:255',
            'rt'                   => 'required|string|max:3',
            'rw'                   => 'required|string|max:3',
            'alamat'               => 'required|string',
            'kode_pos'             => 'nullable|numeric',
        ]);

        KartuKeluarga::create($validated);

        return redirect()->route('kartu-keluarga.index')
            ->with('success', 'Data Kartu Keluarga berhasil ditambahkan!');
    }

    /**
     * Detail Kartu Keluarga & Anggota Keluarga
     */
    public function show($id)
    {
        $kk = KartuKeluarga::with('anggota')->findOrFail($id);
        
        // Ambil data warga yang belum terhubung ke KK mana pun
        $wargaTersedia = Warga::whereNull('kartu_keluarga_id')->get();

        return view('kartu-keluarga.show', compact('kk', 'wargaTersedia'));
    }

    /**
     * Hubungkan Data Warga ke KK ini sebagai Anggota
     */
    public function addAnggota(Request $request, $id)
    {
        $request->validate([
            'warga_id'        => 'required|exists:wargas,id',
            'status_hubungan' => 'required|string',
        ]);

        Warga::where('id', $request->warga_id)->update([
            'kartu_keluarga_id' => $id,
            'status_hubungan'   => $request->status_hubungan,
        ]);

        return back()->with('success', 'Anggota keluarga berhasil ditambahkan!');
    }

    /**
     * Lepas Anggota dari KK
     */
    public function removeAnggota($warga_id)
    {
        Warga::where('id', $warga_id)->update([
            'kartu_keluarga_id' => null,
            'status_hubungan'   => null,
        ]);

        return back()->with('success', 'Warga berhasil dikeluarkan dari KK!');
    }

    /**
     * Hapus Data Kartu Keluarga
     */
    public function destroy($id)
    {
        $kk = KartuKeluarga::findOrFail($id);
        
        // Lepas keterikatan anggota warga sebelum KK dihapus
        Warga::where('kartu_keluarga_id', $id)->update([
            'kartu_keluarga_id' => null,
            'status_hubungan'   => null,
        ]);

        $kk->delete();

        return redirect()->route('kartu-keluarga.index')
            ->with('success', 'Kartu Keluarga berhasil dihapus!');
    }
}