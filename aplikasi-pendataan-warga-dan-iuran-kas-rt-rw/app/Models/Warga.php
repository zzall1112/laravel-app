<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warga extends Model
{
    use HasFactory;

    protected $fillable = [
        'nik',
        'nama_lengkap',
        'jenis_kelamin',
        'no_rt',
        'no_rw',
        'alamat',
        'status_pembayaran',
        'kartu_keluarga_id', // <-- Ditambahkan untuk relasi ke Kartu Keluarga
        'status_hubungan',   // <-- Ditambahkan untuk menyimpan status (Istri, Anak, dll)
    ];

    /**
     * Relasi ke Model KartuKeluarga (Setiap warga terhubung ke 1 KK)
     */
    public function kartuKeluarga()
    {
        return $this->belongsTo(KartuKeluarga::class, 'kartu_keluarga_id');
    }
}