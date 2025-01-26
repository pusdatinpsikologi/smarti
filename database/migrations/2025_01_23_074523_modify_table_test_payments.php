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
        Schema::table('test_payments', function (Blueprint $table) {
            $table->dropForeign(['purchased_test_id']);
            $table->dropColumn('purchased_test_id');
            $table->dropForeign(['test_package_id']);
            $table->dropColumn('test_package_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_payments', function (Blueprint $table) {
            $table->unsignedBigInteger('purchased_test_id')->nullable();
            $table->foreign('purchased_test_id')->references('id')->on('purchased_tests');
            $table->unsignedBigInteger('test_package_id')->nullable();
            $table->foreign('test_package_id')->references('id')->on('test_packages');
        });
    }
};
