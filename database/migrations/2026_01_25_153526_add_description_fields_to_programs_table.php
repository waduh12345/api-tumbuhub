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
        Schema::table('programs', function (Blueprint $table) {
            if (! Schema::hasColumn('programs', 'value_description')) {
                $table->text('value_description')->nullable()->after('value');
            }
            if (! Schema::hasColumn('programs', 'benefit_description')) {
                $table->text('benefit_description')->nullable()->after('benefit');
            }
            if (! Schema::hasColumn('programs', 'guide_description')) {
                $table->text('guide_description')->nullable()->after('benefit');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->dropColumn(['value_description', 'benefit_description', 'guide_description']);
        });
    }
};
