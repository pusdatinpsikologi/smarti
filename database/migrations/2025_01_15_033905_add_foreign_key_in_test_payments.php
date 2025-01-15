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
            $table->unsignedBigInteger('company_test_package_id')->nullable();
            $table->foreign('company_test_package_id')->references('id')->on('company_test_packages');
            $table->unsignedBigInteger('package_test_user_id')->nullable();
            $table->foreign('package_test_user_id')->references('id')->on('package_test_users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_payments', function (Blueprint $table) {
            $table->dropForeign(['company_test_package_id']);
            $table->dropForeign(['package_test_user_id']);
            $table->dropColumn('company_test_package_id');
            $table->dropColumn('package_test_user_id');
        });
    }
};
