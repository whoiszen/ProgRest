<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('routines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_path_id')->nullable()->constrained('class_paths')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->integer('day_number')->nullable();
            $table->integer('time_limit_minutes')->default(60);
            $table->boolean('is_quick_session')->default(false);
            $table->timestamps();

            $table->index(['class_path_id', 'day_number']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('routines');
    }
};
