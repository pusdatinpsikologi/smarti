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
        Schema::create('career_interest_test_results', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->unsignedBigInteger('purchased_test_user_id')->nullable();
            $table->foreign('purchased_test_user_id')->references('id')->on('purchased_test_users');
            $table->string('name')->nullable();
            $table->string('age')->nullable();
            $table->string('gender')->nullable();
            $table->string('education')->nullable();
            $table->jsonb('normative_profile')->nullable();
            $table->jsonb('ipsative_profile')->nullable();
            $table->jsonb('dimension_profile')->nullable();
            $table->string('validity_of_answer')->nullable();
            $table->string('consistencty_of_answer')->nullable();
            $table->enum('status', ['not_published', 'published', 'live'])->default('not_published');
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
        Schema::dropIfExists('career_interest_test_results');
    }
};
