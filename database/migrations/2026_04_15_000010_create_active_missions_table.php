<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('active_missions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('routine_id')->constrained('routines')->cascadeOnDelete();
            $table->timestamp('started_at')->nullable();
            $table->string('phase')->default('start');
            $table->unsignedInteger('timer_seconds')->default(0);
            $table->unsignedInteger('current_ex_index')->default(0);
            $table->unsignedInteger('current_set')->default(1);
            $table->unsignedInteger('rest_seconds')->default(0);
            $table->boolean('rest_active')->default(false);
            $table->unsignedInteger('total_sets_completed')->default(0);
            $table->unsignedInteger('current_reps')->nullable();
            $table->decimal('current_weight', 8, 2)->nullable();
            $table->json('set_logs')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();

            $table->unique('user_id');
            $table->index(['user_id', 'routine_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('active_missions');
    }
};
