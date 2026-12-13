<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('iuran_kas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warga_id')->nullable()->constrained('wargas')->onDelete('cascade');
            $table->bigInteger('jumlah')->default(0); // atau $table->decimal('jumlah', 12, 2);
            $table->date('tanggal_bayar')->nullable();
            $table->string('status')->default('Belum Lunas'); // Lunas / Belum Lunas
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iuran_kas');
    }
};
