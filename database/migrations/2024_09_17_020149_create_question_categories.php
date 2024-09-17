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
            $table->string('instruction_title', length: 255);
            $table->text('instruction_description');
            $table->text('instruction_attachment')->nullable();
            $table->text('sample_question_description');
            $table->text('sample_question_attachment')->nullable();
            $table->enum('type', [
                'multiple choice with text',
                'multiple choice with image',
                'fill in the blank',
                'most-least',
                'likert scale',
            ]);
            $table->timestamps();
            $table->string('created_by', length: 255)->default('SMARTI admin');
            $table->string('updated_by', length: 255)->default('SMARTI admin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_categories');
    }
};
