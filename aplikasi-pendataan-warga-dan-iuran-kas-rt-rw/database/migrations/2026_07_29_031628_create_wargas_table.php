<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wargas', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel kartu_keluarga
            $table->foreignId('kartu_keluarga_id')
                  ->nullable()
                  ->constrained('kartu_keluarga')
                  ->onDelete('cascade');

            // Status hubungan dalam Kartu Keluarga (Istri, Anak, dll)
            $table->string('status_hubungan')->nullable();

            $table->string('nik', 16)->unique();
            $table->string('nama_lengkap');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('no_rt', 3);
            $table->string('no_rw', 3);
            $table->text('alamat');
            $table->enum('status_pembayaran', ['Lunas', 'Belum Lunas'])->default('Belum Lunas');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wargas');
    }
};