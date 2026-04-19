<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->string('external_id')->unique()->nullable();
            $table->string('name');
            $table->string('body_part')->nullable();
            $table->string('target_muscle')->nullable();
            $table->string('equipment')->nullable();
            $table->string('gif_url')->nullable();
            $table->json('instructions')->nullable();
            $table->string('category')->nullable();
            $table->timestamps();

            $table->index('body_part');
            $table->index('target_muscle');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercises');
    }
};
