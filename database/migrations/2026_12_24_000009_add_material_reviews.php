<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['lessons', 'quizzes'] as $name) {
            Schema::table($name, function (Blueprint $table) use ($name) {
                if ($name === 'lessons') {
                    $table->unsignedInteger('revision')->default(1);
                }
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->restrictOnDelete();
                $table->dateTime('reviewed_at')->nullable();
            });
        }

    }

    public function down(): void
    {

        foreach (['quizzes', 'lessons'] as $name) {
            Schema::table($name, function (Blueprint $table) use ($name) {
                $table->dropConstrainedForeignId('reviewed_by');
                $table->dropColumn('reviewed_at');
                if ($name === 'lessons') {
                    $table->dropColumn('revision');
                }
            });
        }
    }
};
