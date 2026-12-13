<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        // 1. Daftar Opsi Jabatan Terstandar
        $jabatans = [
            'Software Engineer',
            'HR Specialist',
            'Marketing Lead',
            'Finance Admin',
        ];

        // 2. Query Data dari Database
        $query = Karyawan::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        if ($request->filled('jabatan')) {
            $query->where('jabatan', $request->jabatan);
        }

        // Mengubah urutan agar data baru selalu berada di bawah (lama ke baru)
        $karyawans = $query->oldest()->get();

        // 3. Data Fallback / Dummy (jika database masih kosong)
        if ($karyawans->isEmpty() && !$request->filled('search') && !$request->filled('jabatan')) {
            $dummyData = collect([
                (object)[
                    'id' => 1,
                    'nik' => '1029384',
                    'nama' => 'Ahmad Budi',
                    'jabatan' => 'Software Engineer',
                    'email' => 'ahmad.budi@email.com',
                    'status' => 'Aktif'
                ],
                (object)[
                    'id' => 2,
                    'nik' => '1029385',
                    'nama' => 'Siti Aminah',
                    'jabatan' => 'HR Specialist',
                    'email' => 'siti.aminah@email.com',
                    'status' => 'Aktif'
                ],
                (object)[
                    'id' => 3,
                    'nik' => '1029386',
                    'nama' => 'Dian Sastro',
                    'jabatan' => 'Marketing Lead',
                    'email' => 'dian.sastro@email.com',
                    'status' => 'Cuti'
                ],
                (object)[
                    'id' => 4,
                    'nik' => '1234567890123456',
                    'nama' => 'bbs',
                    'jabatan' => 'Finance Admin',
                    'email' => 'rizalagungnugraha156@gmail.com',
                    'status' => 'Aktif'
                ],
            ]);

            // Terapkan filter pada data dummy jika diakses pertama kali
            if ($request->filled('search')) {
                $search = strtolower($request->search);
                $dummyData = $dummyData->filter(function ($item) use ($search) {
                    return str_contains(strtolower($item->nama), $search) || str_contains($item->nik, $search);
                });
            }

            if ($request->filled('jabatan')) {
                $dummyData = $dummyData->where('jabatan', $request->jabatan);
            }

            $karyawans = $dummyData;
        }

        return view('karyawan.index', compact('karyawans', 'jabatans'));
    }

    // Menampilkan form tambah karyawan
    public function create()
    {
        $jabatans = [
            'Software Engineer',
            'HR Specialist',
            'Marketing Lead',
            'Finance Admin',
        ];

        return view('karyawan.create', compact('jabatans'));
    }

    // Menyimpan data karyawan baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:karyawans,nik',
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'email' => 'required|email|unique:karyawans,email',
            'status' => 'required|in:Aktif,Cuti,Nonaktif',
        ]);

        Karyawan::create([
            'nik' => $request->nik,
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'email' => $request->email,
            'status' => $request->status,
        ]);

        return redirect()->route('karyawan.index')->with('success', 'Data Karyawan berhasil ditambahkan!');
    }

    // Menampilkan form edit karyawan
    public function edit($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        
        $jabatans = [
            'Software Engineer',
            'HR Specialist',
            'Marketing Lead',
            'Finance Admin',
        ];

        return view('karyawan.edit', compact('karyawan', 'jabatans'));
    }

    // Memperbarui data karyawan di database
    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        $request->validate([
            'nik' => 'required|unique:karyawans,nik,' . $id,
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'email' => 'required|email|unique:karyawans,email,' . $id,
            'status' => 'required|in:Aktif,Cuti,Nonaktif',
        ]);

        $karyawan->update([
            'nik' => $request->nik,
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'email' => $request->email,
            'status' => $request->status,
        ]);

        return redirect()->route('karyawan.index')->with('success', 'Data Karyawan berhasil diperbarui!');
    }

    // Menghapus data karyawan
    public function destroy($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $karyawan->delete();

        return redirect()->route('karyawan.index')->with('success', 'Data Karyawan berhasil dihapus!');
    }
}