<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('iuran_kas', function (Blueprint $table) {
            // Menambahkan kolom jenis_iuran setelah warga_id
            $table->string('jenis_iuran', 100)->default('Iuran Bulanan')->after('warga_id');
        });
    }

    public function down(): void
    {
        Schema::table('iuran_kas', function (Blueprint $table) {
            $table->dropColumn('jenis_iuran');
        });
    }
};