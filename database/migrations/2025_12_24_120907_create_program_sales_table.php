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
        Schema::create('program_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\Program\Program::class)->constrained()->cascadeOnDelete();
            $table->string('email');
            $table->boolean('is_corporate')->default(false);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_sales');
    }
};
