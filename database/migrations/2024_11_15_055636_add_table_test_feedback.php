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
        Schema::create('test_feedback', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->unsignedBigInteger('purchased_test_user_id')->nullable();
            $table->foreign('purchased_test_user_id')->references('id')->on('purchased_test_users');
            $table->integer('test_instruction_rating')->nullable();
            $table->boolean('is_have_technical_problems')->default(false)->nullable();
            $table->jsonb('technical_problems')->nullable();
            $table->text('addition_technical_problems')->nullable();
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
        Schema::dropIfExists('test_feedback');
    }
};
