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
        Schema::table('company_purchased_tests', function (Blueprint $table) {
            $table->string('voucher_code')->nullable();
        });

        Schema::table('purchased_test_users', function (Blueprint $table) {
            $table->string('voucher_code')->nullable();
        });

        Schema::table('participant_purchased_tests', function (Blueprint $table) {
            $table->string('voucher_code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_purchased_tests', function (Blueprint $table) {
            $table->dropColumn('voucher_code');
        });

        Schema::table('purchased_test_users', function (Blueprint $table) {
            $table->dropColumn('voucher_code');
        });

        Schema::table('participant_purchased_tests', function (Blueprint $table) {
            $table->dropColumn('voucher_code');
        });
    }
};
