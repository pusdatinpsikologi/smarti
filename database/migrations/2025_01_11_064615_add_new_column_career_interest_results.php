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
        Schema::table('career_interest_test_results', function (Blueprint $table) {
            $table->unsignedBigInteger('participant_purchased_tests_id')->nullable();
            $table->foreign('participant_purchased_tests_id')->references('id')->on('participant_purchased_tests');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('career_interest_test_results', function (Blueprint $table) {
            $table->dropForeign(['participant_purchased_tests_id']);
            $table->dropColumn('participant_purchased_tests_id');
        });
    }
};
