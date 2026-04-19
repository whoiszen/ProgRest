<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_set_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workout_session_id')->constrained('workout_sessions')->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained('exercises')->cascadeOnDelete();
            $table->integer('set_number');
            $table->integer('reps_completed')->default(0);
            $table->decimal('weight_kg', 6, 2)->nullable();
            $table->boolean('skipped')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index('workout_session_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_set_logs');
    }
};
