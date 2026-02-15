<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('package_registrations', function (Blueprint $table) {
            $table->unsignedInteger('used_users')->default(0)->after('status');
            $table->unsignedInteger('used_campaigns')->default(0)->after('used_users');
        });
    }

    public function down(): void
    {
        Schema::table('package_registrations', function (Blueprint $table) {
            $table->dropColumn(['used_users', 'used_campaigns']);
        });
    }
};
