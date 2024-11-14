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
        Schema::table('participant_purchased_tests', function (Blueprint $table) {
            $table
                ->enum('status', ['available on condition', 'available', 'expired', 'done'])
                ->default('available on condition')
                ->nullable();
            $table->timestamp('actual_start_date')->nullable();
            $table->timestamp('actual_end_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('participant_purchased_tests', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropColumn('actual_start_date');
            $table->dropColumn('actual_end_date');
        });
    }
};
