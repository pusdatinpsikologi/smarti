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
        Schema::create('questions', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->unsignedBigInteger('literature_id')->nullable();
            $table
                ->foreign('literature_id')
                ->references('id')
                ->on('literatures');
            $table->unsignedBigInteger('question_category_id');
            $table
                ->foreign('question_category_id')
                ->references('id')
                ->on('questions');
            $table->string('name', length: 255);
            $table->text('description');
            $table->text('code')->unique();
            $table->enum('level', ['easy', 'medium', 'hard']);
            $table->text('attachment');
            $table->jsonb('choices');
            $table->softDeletes('deleted_at');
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
        Schema::dropIfExists('questions');
    }
};
