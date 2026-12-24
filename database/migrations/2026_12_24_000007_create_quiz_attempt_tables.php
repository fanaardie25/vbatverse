<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('quiz_id')->constrained()->restrictOnDelete();
            $table->json('snapshot');
            $table->dateTime('started_at');
            $table->dateTime('submitted_at')->nullable();
            $table->unsignedInteger('correct_count')->nullable();
            $table->unsignedInteger('question_count');
            $table->boolean('passed')->nullable();
            $table->index(['user_id', 'quiz_id', 'submitted_at']);
            $table->index(['user_id', 'submitted_at']);
            $table->timestamps();
        });
        Schema::create('quiz_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_attempt_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('question_key');
            $table->unsignedBigInteger('option_key');
            $table->boolean('is_correct');
            $table->unique(['quiz_attempt_id', 'question_key']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_answers');
        Schema::dropIfExists('quiz_attempts');

    }
};
