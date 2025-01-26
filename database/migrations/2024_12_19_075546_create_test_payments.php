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
        Schema::create('test_payments', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->unsignedBigInteger('invoice_id')->nullable();
            $table->foreign('invoice_id')->references('id')->on('invoices');
            $table->unsignedBigInteger('purchased_test_user_id')->nullable();
            $table->foreign('purchased_test_user_id')->references('id')->on('purchased_test_users');
            $table->timestamp('transaction_date')->nullable();
            $table->text('transaction_id')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('virtual_account_number')->nullable();
            $table->decimal('amount', 30, 20)->nullable();
            $table->timestamp('payment_date')->nullable();
            $table->timestamps();
            $table->string('created_by', length: 255)->nullable();
            $table->string('updated_by', length: 255)->nullable();
            $table->softDeletes('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_payments');
    }
};
