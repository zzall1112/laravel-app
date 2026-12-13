<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('organizer')->nullable();
            $table->string('category', 32);
            $table->string('level', 32);
            $table->string('award')->nullable();
            $table->date('achieved_at');
            $table->string('status', 24)->default('pending');
            $table->text('notes')->nullable();
            $table->text('review_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->string('certificate_path')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'category', 'level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
