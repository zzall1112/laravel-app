<?php

namespace App\Exports;

use App\Models\IuranKas;
use App\Models\PengeluaranKas;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanKeuanganExport implements FromCollection, WithHeadings, WithMapping
{
    protected $tahun;
    protected $bulan;

    public function __construct($tahun, $bulan)
    {
        $this->tahun = $tahun;
        $this->bulan = $bulan;
    }

    public function collection()
    {
        $pemasukan = IuranKas::whereYear('tanggal_bayar', $this->tahun)
            ->whereMonth('tanggal_bayar', $this->bulan)
            ->selectRaw("
                tanggal_bayar as tanggal,
                'Pemasukan' as tipe,
                jenis_iuran as kategori,
                keterangan,
                jumlah
            ")
            ->get();

        $pengeluaran = PengeluaranKas::whereYear('tanggal', $this->tahun)
            ->whereMonth('tanggal', $this->bulan)
            ->selectRaw("
                tanggal as tanggal,
                'Pengeluaran' as tipe,
                kategori,
                deskripsi as keterangan,
                jumlah
            ")
            ->get();

        return $pemasukan
            ->concat($pengeluaran)
            ->sortBy('tanggal')
            ->values();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Tipe Transaksi',
            'Kategori',
            'Keterangan',
            'Jumlah (Rp)',
        ];
    }

    public function map($row): array
    {
        return [
            $row->tanggal,
            $row->tipe,
            $row->kategori,
            $row->keterangan ?? '-',
            number_format($row->jumlah, 0, ',', '.'),
        ];
    }
}