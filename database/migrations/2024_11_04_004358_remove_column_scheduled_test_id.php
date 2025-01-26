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
            $table->dropColumn('scheduled_test_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchased_tests', function (Blueprint $table) {
            $table->integer('scheduled_test_id')->nullable();
        });
    }
};
