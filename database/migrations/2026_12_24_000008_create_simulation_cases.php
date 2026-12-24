<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('simulation_cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->restrictOnDelete();
            $table->string('title');
            $table->text('complaint')->nullable();
            $table->text('initial_conditions')->nullable();
            $table->text('hidden_facts')->nullable();
            $table->json('required_evidence');
            $table->string('status')->default('draft');
            $table->unsignedInteger('revision')->default(1);
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->dateTime('reviewed_at')->nullable();
            $table->timestamps();
        });
        Schema::create('simulation_choices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('simulation_case_id')->constrained()->restrictOnDelete();
            $table->string('code', 64);
            $table->enum('kind', ['question', 'action', 'diagnosis']);
            $table->text('label');
            $table->text('outcome')->nullable();
            $table->text('hint')->nullable();
            $table->string('evidence_code', 64)->nullable();
            $table->boolean('is_correct')->default(false);
            $table->unsignedInteger('position');
            $table->unique(['simulation_case_id', 'code']);
            $table->unique(['simulation_case_id', 'position']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simulation_choices');
        Schema::dropIfExists('simulation_cases');

    }
};
