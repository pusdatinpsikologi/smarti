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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->unsignedBigInteger('company_id');
            $table->foreign('company_id')->references('id')->on('companies');
            $table->unsignedBigInteger('purchased_test_id');
            $table
                ->foreign('purchased_test_id')
                ->references('id')
                ->on('purchased_tests');
            $table->string('code', length: 255);
            $table->string('description', length: 255);
            $table->int('quantity');
            $table
                ->enum('status', ['reedeemed', 'not_reedemed'])
                ->default('not_reedemed');
            $table->timestamps();
            $table->string('created_by', length: 255);
            $table->string('updated_by', length: 255);
            $table->softDeletes('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
