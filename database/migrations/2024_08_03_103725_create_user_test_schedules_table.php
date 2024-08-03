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
        Schema::create('user_test_schedules', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('purchased_test_id');
            $table
                ->foreign('purchased_test_id')
                ->references('id')
                ->on('purchased_tests');
            $table->string('voucher_code', length: 255);
            $table->timestamps('actual_start_date');
            $table->timestamps('actual_end_date');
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
        Schema::dropIfExists('user_test_schedules');
    }
};
