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
        $tables = [
            'invoice_purchased_tests',
            'participant_purchased_tests',
            'payment_purchased_tests',
            'purchased_test_users',
            'purchased_test_vouchers',
            'scheduled_purchased_tests',
            'package_purchased_tests',
        ];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table_blueprint) use ($table) {
                $table_blueprint->dropForeign(['purchased_test_id']);
                $table_blueprint->foreign('purchased_test_id')
                    ->references('id')
                    ->on('purchased_tests')
                    ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'invoice_purchased_tests',
            'participant_purchased_tests',
            'payment_purchased_tests',
            'purchased_test_users',
            'purchased_test_vouchers',
            'scheduled_purchased_tests',
            'package_purchased_tests',
        ];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table_blueprint) use ($table) {
                $table_blueprint->dropForeign(['purchased_test_id']);
                $table_blueprint->foreign('purchased_test_id')
                    ->references('id')
                    ->on('purchased_tests')
                    ->onDelete('restrict');
            });
        }
    }
};
