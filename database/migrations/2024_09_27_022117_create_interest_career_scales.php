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
        Schema::create('interest_career_scales', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table
                ->unsignedBigInteger('interest_career_dimension_id')
                ->nullable();
            $table
                ->foreign('interest_career_dimension_id')
                ->references('id')
                ->on('interest_career_dimensions');
            $table->text('code');
            $table->text('name');
            $table->text('definition');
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
        Schema::dropIfExists('interest_career_scales');
    }
};
