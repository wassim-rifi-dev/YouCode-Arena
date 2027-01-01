<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('characters', function (Blueprint $table) {
            $table->string('id', 1)->primary();
            $table->string('name');
            $table->unsignedInteger('power');
            $table->unsignedInteger('health');
            $table->unsignedInteger('defense');
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('discord_id')->unique();
            $table->string('name');
            $table->string('avatar')->nullable();
            $table->string('locale', 2)->default('fr');
            $table->unsignedInteger('points')->default(0);
            $table->unsignedInteger('earned_points')->default(0);
            $table->unsignedInteger('wins')->default(0);
            $table->unsignedInteger('streak')->default(0);
            $table->boolean('is_admin')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('user_characters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('character_id', 1);
            $table->foreign('character_id')->references('id')->on('characters');
            $table->unsignedInteger('power');
            $table->unsignedInteger('health');
            $table->unsignedInteger('defense');
            $table->unsignedInteger('level')->default(1);
            $table->unsignedInteger('xp')->default(0);
            $table->unsignedInteger('free_points')->default(0);
            $table->unsignedInteger('armor')->default(0);
            $table->unsignedInteger('potion')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_characters');
        Schema::dropIfExists('users');
        Schema::dropIfExists('characters');
    }
};
