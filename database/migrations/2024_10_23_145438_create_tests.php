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
        Schema::create('tests', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->unsignedBigInteger('test_category_id')->nullable();
            $table->foreign('test_category_id')->references('id')->on('test_categories');
            $table->string('name');
            $table->text('description');
            $table->enum('status', ['draft', 'activated', 'deactivated'])->default('draft');
            $table->enum('type', ['online', 'offline'])->default('online');
            $table->integer('duration')->default(0);
            $table->integer('total_score')->default(0);
            $table->text('thumbnail')->nullable();
            $table->boolean('is_use_camera')->default(false);
            $table->boolean('is_use_automatic_assessment')->default(false);
            $table->boolean('is_show_test_result')->default(false);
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
        Schema::dropIfExists('tests');
    }
};
