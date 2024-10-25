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
        Schema::create('scheduled_test_assigments', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->unsignedBigInteger('test_id')->nullable();
            $table->foreign('test_id')->references('id')->on('tests');
            $table->unsignedBigInteger('scheduled_test_id')->nullable();
            $table->foreign('scheduled_test_id')->references('id')->on('scheduled_tests');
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
        Schema::dropIfExists('scheduled_test_assigments');
    }
};
