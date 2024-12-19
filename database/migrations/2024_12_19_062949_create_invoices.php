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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('app_id', length: 15)->unique();
            $table->text('transaction_number')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamp('due_date')->nullable();
            $table->timestamp('active_date')->nullable();
            $table->decimal('amount', 30, 20)->nullable();
            $table->text('description')->nullable();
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
        Schema::dropIfExists('invoices');
    }
};
