<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengumuman', function (Blueprint $table) {
            if (!Schema::hasColumn('pengumuman', 'views')) {
                $table->unsignedBigInteger('views')->default(0)->after('status');
            }
            if (!Schema::hasColumn('pengumuman', 'is_utama')) {
                $table->boolean('is_utama')->default(false)->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengumuman', function (Blueprint $table) {
            $table->dropColumn(['views', 'is_utama']);
        });
    }
};