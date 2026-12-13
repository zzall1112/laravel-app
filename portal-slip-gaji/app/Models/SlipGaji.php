<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SlipGaji extends Model
{
    use HasFactory;

    // Menentukan nama tabel di database secara eksplisit
    protected $table = 'slip_gaji';

    // Mengizinkan semua kolom diisi (mass assignment)
    protected $guarded = [];

    // Memastikan is_printed dibaca sebagai integer
    protected $casts = [
        'is_printed' => 'integer',
    ];

    /**
     * Relasi Kebalikan ke Model Karyawan (Belongs To)
     */
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id');
    }
}