<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Warga;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User Login
        User::create([
            'name'     => 'Pengurus RT/RW',
            'email'    => 'admin@civicpay.com',
            'password' => Hash::make('password123'),
        ]);

        // Sample Data Warga
        Warga::create([
            'nik'               => '3201123456780001',
            'nama_lengkap'      => 'Ahmad Subagja',
            'jenis_kelamin'     => 'L',
            'no_rt'             => '001',
            'no_rw'             => '005',
            'alamat'            => 'Jl. Mawar No. 12',
            'status_pembayaran' => 'Lunas',
        ]);
    }
}