<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('norm_details', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->unsignedBigInteger('norm_id')->nullable();
            $table->foreign('norm_id')->references('id')->on('norms');
            $table->integer('age')->nullable();
            $table->string('gender')->nullable();
            $table->decimal('raw_score')->nullable();
            $table->decimal('final_score')->nullable();
            $table->decimal('minimum_score')->nullable();
            $table->decimal('maximum_score')->nullable();
            $table->string('category')->nullable();
            $table->text('interpretation')->nullable();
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
        Schema::dropIfExists('norm_details');
    }
};
