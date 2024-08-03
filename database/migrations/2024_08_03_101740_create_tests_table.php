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
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users');
            $table->string('name', length: 255);
            $table->string('description', length: 255);
            $table->enum('status', ['published', 'draft'])->default('draft');
            $table->decimal('price', 30, 20);
            $table->timestamps();
            $table->string('created_by', length: 255);
            $table->string('updated_by', length: 255);
        });

        Schema::create('purchased_tests', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->unsignedBigInteger('test_id');
            $table->foreign('test_id')->references('id')->on('tests');
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('company_id')->nullable();
            $table->foreign('company_id')->references('id')->on('companies');
            $table->integer('quantity');
            $table->timestamps('start_date');
            $table->timestamps('end_date');
            $table
                ->enum('user_type', ['personal', 'company', 'practitioner'])
                ->default('personal');
            $table->timestamps();
            $table->string('created_by', length: 255);
            $table->string('updated_by', length: 255);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tests');
        Schema::dropIfExists('purchased_tests');
    }
};
