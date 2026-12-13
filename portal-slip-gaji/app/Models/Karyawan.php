<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nik',
        'nama',
        'jabatan',
        'email',
        'status',
    ];

    // Relasi ke Slip Gaji (jika ada)
    public function slipGajis()
    {
        return $this->hasMany(SlipGaji::class);
    }
}