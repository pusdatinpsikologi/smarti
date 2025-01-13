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
        Schema::table('invoices', function (Blueprint $table) {
            $table->enum('type', ['online', 'offline'])->default('online');
            $table->string('payment_method')->nullable();
            $table->string('virtual_account')->nullable();
            $table->text('bill_id')->nullable();
            $table->string('batch_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('payment_method');
            $table->dropColumn('virtual_account');
            $table->dropColumn('bill_id');
            $table->dropColumn('batch_id');
        });
    }
};
