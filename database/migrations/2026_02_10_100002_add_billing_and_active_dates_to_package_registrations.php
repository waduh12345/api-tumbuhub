<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('package_registrations', function (Blueprint $table) {
            $table->string('billing_period', 20)->default('monthly')->after('status'); // monthly | yearly
            $table->date('active_from')->nullable()->after('billing_period');
            $table->date('active_until')->nullable()->after('active_from');
        });
    }

    public function down(): void
    {
        Schema::table('package_registrations', function (Blueprint $table) {
            $table->dropColumn(['billing_period', 'active_from', 'active_until']);
        });
    }
};
