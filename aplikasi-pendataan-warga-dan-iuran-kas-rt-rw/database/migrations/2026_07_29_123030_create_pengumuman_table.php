<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('konten'); // <--- Sudah diubah dari 'isi' ke 'konten'
            $table->string('kategori');
            $table->enum('status', ['Aktif', 'Draft', 'Diarsipkan'])->default('Aktif');
            $table->string('gambar')->nullable();
            $table->boolean('is_utama')->default(false); // <--- Penambahan untuk pengumuman utama
            $table->unsignedBigInteger('views')->default(0); // <--- Penambahan untuk total tayangan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
    }
};