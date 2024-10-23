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
        Schema::create('subtests', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->unsignedBigInteger('test_component_id')->nullable();
            $table->foreign('test_component_id')->references('id')->on('test_components');
            $table->string('title');
            $table->integer('number_of_questions')->nullable();
            $table->integer('duration')->nullable();
            $table->integer('score_maximum')->nullable();
            $table->boolean('is_have_time_limit')->nullable();
            $table->boolean('is_back_to_previous_question')->nullable();
            $table->boolean('is_random_questions')->nullable();
            $table->boolean('is_random_answers')->nullable();
            $table->integer('number_of_easy_questions')->nullable();
            $table->integer('number_of_medium_questions')->nullable();
            $table->integer('number_of_hard_questions')->nullable();
            $table->integer('number_of_points');
            $table->timestamps();
            $table->string('created_by', length: 255)->default('psychologyuiteams@mail.com');
            $table->string('updated_by', length: 255)->nullable();
            $table->softDeletes('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subtests');
    }
};
