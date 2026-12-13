<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('slip_gaji', function (Blueprint $table) {
            $table->id();
            // UBAH 'karyawan' MENJADI 'karyawans' DI BAWAH INI:
            $table->foreignId('karyawan_id')->constrained('karyawans')->onDelete('cascade');
            $table->string('periode');
            $table->bigInteger('gaji_pokok');
            $table->bigInteger('lembur')->default(0);
            $table->bigInteger('potongan_pinjaman')->default(0);
            $table->bigInteger('potongan_lain')->default(0);
            $table->bigInteger('gaji_bersih');
            $table->string('status')->default('Terbayar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('slip_gaji');
    }
};