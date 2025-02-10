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
        Schema::table('purchased_test_users', function (Blueprint $table) {
            $table->dropColumn('voucher_status');
            $table->enum('voucher_status', ['active', 'redeemed', 'sent', 'expired'])->default('active')->nullable();
        });

        Schema::table('participant_purchased_tests', function (Blueprint $table) {
            $table->dropColumn('voucher_status');
            $table->enum('voucher_status', ['active', 'redeemed', 'sent', 'expired'])->default('active')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchased_test_users', function (Blueprint $table) {
            $table->dropColumn('voucher_status');
        });

        Schema::table('participant_purchased_tests', function (Blueprint $table) {
            $table->dropColumn('voucher_status');
        });
    }
};
