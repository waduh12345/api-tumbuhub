<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedInteger('number')->default(1);
            $table->decimal('price_month', 12, 2)->default(0);
            $table->decimal('price_year', 12, 2)->default(0);
            $table->decimal('price_discount_month', 12, 2)->nullable();
            $table->decimal('price_discount_year', 12, 2)->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
