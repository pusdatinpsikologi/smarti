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
            $table->timestampTz('transaction_date')->change();
            $table->timestampTz('payment_date')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_payments', function (Blueprint $table) {
            $table->timestamp('transaction_date')->change();
            $table->timestamp('payment_date')->change();
        });
    }
};
