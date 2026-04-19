<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weekly_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('week_start');
            $table->date('week_end');
            $table->integer('total_sessions')->default(0);
            $table->integer('total_xp_earned')->default(0);
            $table->integer('total_sets')->default(0);
            $table->integer('total_calories')->default(0);
            $table->integer('avg_session_duration_seconds')->default(0);
            $table->string('pdf_path')->nullable();
            $table->string('qr_code_path')->nullable();
            $table->timestamp('emailed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'week_start']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weekly_reports');
    }
};
