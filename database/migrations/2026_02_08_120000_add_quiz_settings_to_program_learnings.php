<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('program_learnings', function (Blueprint $table) {
            $table->unsignedInteger('quiz_time_limit_minutes')->nullable()->after('status');
            $table->unsignedTinyInteger('quiz_minimum_score_percent')->nullable()->after('quiz_time_limit_minutes');
        });
    }

    public function down(): void
    {
        Schema::table('program_learnings', function (Blueprint $table) {
            $table->dropColumn(['quiz_time_limit_minutes', 'quiz_minimum_score_percent']);
        });
    }
};
