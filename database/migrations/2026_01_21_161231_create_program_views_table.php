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
        Schema::create('program_views', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(App\Models\Program\Program::class)->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('views')->default(0);
            $table->string('ip');
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_views');
    }
};
