<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_registration_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_registration_id')->constrained('package_registrations')->cascadeOnDelete();
            $table->unsignedInteger('limit_users')->default(0);
            $table->unsignedInteger('limit_campaigns')->default(0);
            $table->unsignedInteger('used_users')->default(0);
            $table->unsignedInteger('used_campaigns')->default(0);
            $table->string('action')->nullable(); // e.g. user_added, campaign_added, manual, snapshot
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_registration_logs');
    }
};
