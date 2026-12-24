<?php

use Database\Seeders\AchievementSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('reward_grants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('event_type', 48);
            $table->unsignedBigInteger('source_id');
            $table->unsignedInteger('xp');
            $table->unsignedInteger('coins');
            $table->dateTime('granted_at');
            $table->unique(['user_id', 'event_type', 'source_id']);
            $table->index(['user_id', 'granted_at']);
            $table->timestamps();
        });
        Schema::create('activity_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->date('activity_date');
            $table->unique(['user_id', 'activity_date']);
            $table->timestamps();
        });
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique();
            $table->string('name');
            $table->string('description');
            $table->timestamps();
        });
        Schema::create('user_achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('achievement_id')->constrained()->restrictOnDelete();
            $table->dateTime('earned_at');
            $table->unique(['user_id', 'achievement_id']);
            $table->timestamps();
        });
        (new AchievementSeeder)->run();
    }

    public function down(): void
    {
        Schema::dropIfExists('user_achievements');
        Schema::dropIfExists('achievements');
        Schema::dropIfExists('activity_days');
        Schema::dropIfExists('reward_grants');

    }
};
