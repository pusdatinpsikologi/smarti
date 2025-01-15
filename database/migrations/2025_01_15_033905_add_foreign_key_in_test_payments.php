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
            $table->unsignedBigInteger('test_package_id')->nullable();
            $table->foreign('test_package_id')->references('id')->on('test_packages');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_payments', function (Blueprint $table) {
            $table->dropForeign(['test_package_id']);
            $table->dropColumn('test_package_id');
        });
    }
};
