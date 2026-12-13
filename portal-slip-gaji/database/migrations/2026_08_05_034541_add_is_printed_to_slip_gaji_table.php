<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('slip_gaji', function (Blueprint $table) {
            // Mengubah tipe kolom is_printed menjadi integer dengan default 0
            $table->integer('is_printed')->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('slip_gaji', function (Blueprint $table) {
            // Mengembalikan ke boolean jika di-rollback
            $table->boolean('is_printed')->default(false)->change();
        });
    }
};