<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk menambahkan kolom.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar')->nullable()->after('email');
            $table->string('phone', 20)->nullable()->after('avatar');
            $table->string('position', 100)->nullable()->after('phone');
            $table->text('address')->nullable()->after('position');
            $table->boolean('email_notifications')->default(true)->after('address');
            $table->boolean('dark_mode')->default(false)->after('email_notifications');
            $table->boolean('is_active')->default(true)->after('dark_mode');
        });
    }

    /**
     * Membatalkan migrasi (Rollback).
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'avatar',
                'phone',
                'position',
                'address',
                'email_notifications',
                'dark_mode',
                'is_active',
            ]);
        });
    }
};