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
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign(['company_purchased_test_id']);
            $table->dropColumn('company_purchased_test_id');
            $table->dropForeign(['purchased_test_user_id']);
            $table->dropColumn('purchased_test_user_id');
            $table->unsignedBigInteger('purchased_test_id')->nullable();
            $table->foreign('purchased_test_id')->references('id')->on('purchased_tests');
        });

        Schema::table('test_payments', function (Blueprint $table) {
            $table->dropForeign(['company_purchased_test_id']);
            $table->dropColumn('company_purchased_test_id');
            $table->dropForeign(['purchased_test_user_id']);
            $table->dropColumn('purchased_test_user_id');
            $table->unsignedBigInteger('purchased_test_id')->nullable();
            $table->foreign('purchased_test_id')->references('id')->on('purchased_tests');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->unsignedBigInteger('company_purchased_test_id')->nullable();
            $table->foreign('company_purchased_test_id')->references('id')->on('company_purchased_tests');
            $table->unsignedBigInteger('purchased_test_user_id')->nullable();
            $table->foreign('purchased_test_user_id')->references('id')->on('purchased_test_users');
        });

        Schema::table('test_payments', function (Blueprint $table) {
            $table->unsignedBigInteger('company_purchased_test_id')->nullable();
            $table->foreign('company_purchased_test_id')->references('id')->on('company_purchased_tests');
            $table->unsignedBigInteger('purchased_test_user_id')->nullable();
            $table->foreign('purchased_test_user_id')->references('id')->on('purchased_test_users');
        });
    }
};
