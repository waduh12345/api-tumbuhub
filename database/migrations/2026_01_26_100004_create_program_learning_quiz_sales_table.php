<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_learning_quiz_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_learning_id')->constrained('program_learnings')->cascadeOnDelete();
            $table->foreignId('sales_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('score')->default(0);
            $table->unsignedInteger('total_questions')->default(0);
            $table->boolean('passed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->json('answers')->nullable(); // [{quiz_id, selected_option}, ...]
            $table->timestamps();

            $table->unique(['program_learning_id', 'sales_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_learning_quiz_sales');
    }
};
