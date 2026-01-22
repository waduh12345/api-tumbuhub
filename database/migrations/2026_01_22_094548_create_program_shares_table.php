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
        Schema::create('program_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(App\Models\Program\Program::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(App\Models\User::class, 'shared_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('shared_to');
            $table->unsignedBigInteger('share_count')->default(0);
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
        Schema::dropIfExists('program_shares');
    }
};
