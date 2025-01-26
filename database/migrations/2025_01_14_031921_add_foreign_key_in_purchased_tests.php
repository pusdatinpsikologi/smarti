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
        Schema::table('purchased_tests', function (Blueprint $table) {
            $table->unsignedBigInteger('package_test_id')->nullable();
            $table->foreign('package_test_id')->references('id')->on('test_packages');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchased_tests', function (Blueprint $table) {
            $table->dropForeign(['package_test_id']);
            $table->dropColumn('package_test_id');
        });
    }
};
