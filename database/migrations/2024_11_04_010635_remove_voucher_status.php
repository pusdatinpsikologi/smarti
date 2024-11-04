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
            $table->dropColumn('voucher_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchased_tests', function (Blueprint $table) {
            $table->enum('voucher_status', ['active', 'redeemed', 'not_redeemed', 'expired'])->default('active');
        });
    }
};
