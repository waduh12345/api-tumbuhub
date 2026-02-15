<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_learning_quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_learning_id')->constrained('program_learnings')->cascadeOnDelete();
            $table->unsignedInteger('nomor')->default(1);
            $table->text('question');
            $table->string('option_a')->nullable();
            $table->string('option_b')->nullable();
            $table->string('option_c')->nullable();
            $table->string('option_d')->nullable();
            $table->string('correct_option', 1); // A, B, C, D
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_learning_quizzes');
    }
};
