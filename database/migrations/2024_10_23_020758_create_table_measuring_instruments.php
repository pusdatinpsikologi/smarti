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
        Schema::create('measuring_instruments', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->unsignedBigInteger('question_category_id')->nullable();
            $table->foreign('question_category_id')->references('id')->on('question_categories');
            $table->text('code');
            $table->text('name');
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
        Schema::dropIfExists('measuring_instruments');
    }
};
