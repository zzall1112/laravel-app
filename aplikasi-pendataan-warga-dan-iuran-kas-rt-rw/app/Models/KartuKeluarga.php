<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KartuKeluarga extends Model
{
    use HasFactory;

    protected $table = 'kartu_keluarga';

    protected $fillable = [
        'nomor_kk',
        'nama_kepala_keluarga',
        'alamat',
        'rt',
        'rw',
        'kode_pos',
    ];

    /**
     * Relasi ke Data Warga (Satu KK memiliki banyak Anggota Warga)
     */
    public function anggota()
    {
        return $this->hasMany(Warga::class, 'kartu_keluarga_id');
    }
}