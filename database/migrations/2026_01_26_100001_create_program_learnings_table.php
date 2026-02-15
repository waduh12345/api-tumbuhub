<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_learnings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->foreignId('program_learning_category_id')->constrained('program_learning_categories')->cascadeOnDelete();
            $table->unsignedInteger('nomor')->default(1);
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file_pdf')->nullable();
            $table->string('link_youtube')->nullable();
            $table->string('file_video')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_learnings');
    }
};
