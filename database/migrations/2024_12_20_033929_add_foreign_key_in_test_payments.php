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
        Schema::table('test_payments', function (Blueprint $table) {
            $table->unsignedBigInteger('company_purchased_test_id')->nullable();
            $table->foreign('company_purchased_test_id')->references('id')->on('company_purchased_tests');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_payments', function (Blueprint $table) {
            $table->dropForeign(['company_purchased_test_id']);
            $table->dropColumn('company_purchased_test_id');
        });
    }
};
