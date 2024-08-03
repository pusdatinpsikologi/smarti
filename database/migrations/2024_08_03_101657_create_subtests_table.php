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
            $table->unsignedBigInteger('test_id');
            $table->foreign('test_id')->references('id')->on('tests');
            $table->unsignedBigInteger('question_category_id');
            $table
                ->foreign('question_category_id')
                ->references('id')
                ->on('question_categories');
            $table->string('title', length: 255);
            $table->text('description');
            $table->integer('number_of_questions');
            $table->boolean('is_have_time_limit')->default(false);
            $table->integer('duration');
            $table->boolean('is_back_to_previous_question')->default(false);
            $table->boolean('is_use_camera')->default(false);
            $table->integer('score_maximum');
            $table->integer('number_of_answer_options')->nullable();
            $table->integer('norms_per_question')->nullable();
            $table->integer('maximum_likert_scale')->nullable();
            $table->integer('number_of_segments_per_question')->nullable();
            $table->timestamps();
            $table->string('created_by', length: 255);
            $table->string('updated_by', length: 255);
            $table->softDeletes('deleted_at');
        });

        Schema::create('subtest_results', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('subtest_id');
            $table->foreign('subtest_id')->references('id')->on('subtests');
            $table->integer('score');
            $table->timestamps('taken_at');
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
        Schema::dropIfExists('subtests');
        Schema::dropIfExists('subtest_results');
    }
};
