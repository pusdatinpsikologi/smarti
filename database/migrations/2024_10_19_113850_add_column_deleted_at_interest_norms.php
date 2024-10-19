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
        Schema::table('artistic_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('basic_service_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('business_detail_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('business_system_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('composite_scores', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('construction_repair_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('data_processing_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('financial_analysis_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('helping_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('influence_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('interest_career_dimensions', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('interest_career_scales', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('managing_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('manual_work_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('mechanical_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('nature_outdoor_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('personal_service_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('quality_control_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('science_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('social_facilitating_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });

        Schema::table('social_science_norms', function (Blueprint $table) {
            $table->softDeletes('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('artistic_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('basic_service_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('business_detail_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('business_system_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('composite_scores', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('construction_repair_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('data_processing_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('financial_analysis_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('helping_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('influence_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('interest_career_dimensions', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('interest_career_scales', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('managing_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('manual_work_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('mechanical_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('nature_outdoor_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('personal_service_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('quality_control_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('science_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('social_facilitating_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });

        Schema::table('social_science_norms', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });
    }
};
