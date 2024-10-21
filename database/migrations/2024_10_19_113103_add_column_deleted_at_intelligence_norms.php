<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('induction_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('intelligence_categories', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('intelligence_interpretations', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('perceptual_speed_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('quantitative_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('reading_comprehension_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('visualization_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('working_memory_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('induction_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });
        Schema::table('intelligence_categories', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });
        Schema::table('intelligence_interpretations', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });
        Schema::table('perceptual_speed_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });
        Schema::table('quantitative_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });
        Schema::table('reading_comprehension_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });
        Schema::table('visualization_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });
        Schema::table('working_memory_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });
    }
};
