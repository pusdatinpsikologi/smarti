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
        Schema::create('question_categories', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->text('instruction_description');
            $table->text('instruction_attachment')->nullable();
            $table->enum('type', [
                'multiple_choice_text',
                'multiple_choice_image',
                'fill_in_the_blank',
                'most_least',
                'likert_scale',
            ]);
            $table->timestamps();
            $table->string('created_by', length: 255);
            $table->string('updated_by', length: 255);
            $table->softDeletes('deleted_at');
        });

        Schema::create('questions', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->unsignedBigInteger('question_category_id');
            $table
                ->foreign('question_category_id')
                ->references('id')
                ->on('question_categories');
            $table->text('description');
            $table->text('attachment')->nullable();
            $table->jsonb('choice');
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
        Schema::dropIfExists('question_categories');
        Schema::dropIfExists('questions');
    }
};
