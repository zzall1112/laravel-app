<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IuranKas extends Model
{
    use HasFactory;

    // Nama tabel di database (opsional jika nama tabel 'iuran_kas')
    protected $table = 'iuran_kas';

    // Kolom yang diizinkan untuk diisi secara massal (Mass Assignment)
    protected $fillable = [
        'warga_id',
        'kartu_keluarga_id',
        'jenis_iuran',
        'jumlah',
        'tanggal_bayar',
        'periode_bulan',
        'periode_tahun',
        'status',
        'keterangan',
    ];

    /**
     * Relasi ke Model Warga (Many to One)
     */
    public function warga()
    {
        return $this->belongsTo(Warga::class, 'warga_id');
    }

    /**
     * Relasi ke Model KartuKeluarga (Many to One)
     */
    public function kartuKeluarga()
    {
        return $this->belongsTo(KartuKeluarga::class, 'kartu_keluarga_id');
    }
}