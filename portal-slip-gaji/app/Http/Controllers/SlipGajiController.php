<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\SlipGaji;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SlipGajiController extends Controller
{
    // Menampilkan halaman Form Input Slip Gaji
    public function create()
    {
        $karyawans = Karyawan::all();
        
        // Generate 2 angka acak antara 1 - 10
        $num1 = rand(1, 10);
        $num2 = rand(1, 10);
        
        // Simpan jawaban perkalian di Session
        session(['captcha_answer' => $num1 * $num2]);

        return view('slip-gaji.create', compact('karyawans', 'num1', 'num2'));
    }

    // Refresh Captcha Perkalian via AJAX
    public function refreshCaptcha()
    {
        $num1 = rand(1, 10);
        $num2 = rand(1, 10);
        
        // Update jawaban di Session
        session(['captcha_answer' => $num1 * $num2]);

        return response()->json([
            'num1' => $num1,
            'num2' => $num2,
            'question' => "{$num1} × {$num2} = ?"
        ]);
    }

    // Menyimpan Slip Gaji
    public function store(Request $request)
    {
        // Validasi Captcha Perkalian
        if ((int)$request->captcha_input !== (int)session('captcha_answer')) {
            return back()->withInput()->withErrors(['captcha' => 'Jawaban Captcha tidak sesuai!']);
        }

        $request->validate([
            'karyawan_id' => 'required|exists:karyawans,id',
            'periode' => 'required|string',
            'gaji_pokok' => 'required|numeric',
            'lembur' => 'nullable|numeric',
            'potongan_pinjaman' => 'nullable|numeric',
            'potongan_lain' => 'nullable|numeric',
        ]);

        $gaji_pokok = $request->gaji_pokok ?? 0;
        $lembur = $request->lembur ?? 0;
        $pot_pinjaman = $request->potongan_pinjaman ?? 0;
        $pot_lain = $request->potongan_lain ?? 0;

        $gaji_bersih = ($gaji_pokok + $lembur) - ($pot_pinjaman + $pot_lain);

        // Simpan ke database (is_printed nilai awal 0)
        $slip = SlipGaji::create([
            'karyawan_id' => $request->karyawan_id,
            'periode' => $request->periode,
            'gaji_pokok' => $gaji_pokok,
            'lembur' => $lembur,
            'potongan_pinjaman' => $pot_pinjaman,
            'potongan_lain' => $pot_lain,
            'gaji_bersih' => $gaji_bersih,
            'status' => 'Terbayar',
            'is_printed' => 0,
        ]);

        // Mengirimkan ID slip yang baru disimpan via session agar tombol Cetak PDF aktif
        return redirect()->route('slip-gaji.create')
            ->with('success', 'Slip gaji berhasil disimpan!')
            ->with('last_slip_id', $slip->id);
    }

    // Menampilkan Detail Slip Gaji
    public function show($id)
    {
        $slip = SlipGaji::with('karyawan')->findOrFail($id);

        if (view()->exists('slip-gaji.show')) {
            return view('slip-gaji.show', compact('slip'));
        }

        return $this->cetakPdf($id);
    }

    // Fitur Cetak / Export PDF
    public function cetakPdf($id)
    {
        $slip = SlipGaji::with('karyawan')->findOrFail($id);

        // Tambah jumlah hitungan cetak +1
        $slip->increment('is_printed');

        $pdf = Pdf::loadView('slip-gaji.pdf', compact('slip'));
        return $pdf->download('Slip_Gaji_' . $slip->karyawan->nama . '.pdf');
    }

    // Menandai Status Cetak Browser via AJAX
    public function markAsPrinted($id)
    {
        $slip = SlipGaji::findOrFail($id);

        // Tambah jumlah hitungan cetak +1
        $slip->increment('is_printed');

        return response()->json([
            'status' => 'success',
            'message' => 'Status cetak berhasil diperbarui'
        ]);
    }
}