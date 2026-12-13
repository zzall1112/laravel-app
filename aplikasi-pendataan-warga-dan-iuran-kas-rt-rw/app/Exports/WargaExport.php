<?php

namespace App\Exports;

use App\Models\Warga;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class WargaExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    /**
    * Ambil data dari database
    */
    public function collection()
    {
        return Warga::all();
    }

    /**
    * Header / Judul Kolom di Excel
    */
    public function headings(): array
    {
        return [
            'NIK',
            'Nama Lengkap',
            'Jenis Kelamin',
            'RT',
            'RW',
            'Alamat',
            'Status Pembayaran',
        ];
    }

    /**
    * Mapping baris data yang diexport
    */
    public function map($warga): array
    {
        return [
            "'" . $warga->nik, // Ditambah ' agar NIK 16 digit tidak terformat otomatis sebagai scientific number (misal 3.201E+15)
            $warga->nama_lengkap,
            $warga->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
            $warga->no_rt,
            $warga->no_rw,
            $warga->alamat,
            $warga->status_pembayaran,
        ];
    }
}