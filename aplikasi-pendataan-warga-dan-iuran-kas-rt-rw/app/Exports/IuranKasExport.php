<?php

namespace App\Exports;

use App\Models\IuranKas; // Sesuaikan dengan nama model kamu
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class IuranKasExport implements FromCollection, WithHeadings
{
    /**
     * Direct query data dari database
     */
    public function collection()
    {
        // Ambil kolom tertentu saja agar rapi di Excel
        return IuranKas::select('nama_warga', 'jumlah', 'tanggal_bayar', 'status')->get();
    }

    /**
     * Menambahkan Judul Header Kolom di Excel
     */
    public function headings(): array
    {
        return [
            'Nama Warga',
            'Jumlah (Rp)',
            'Tanggal Bayar',
            'Status',
        ];
    }
}
