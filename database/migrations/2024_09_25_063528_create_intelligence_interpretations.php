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
        Schema::create('intelligence_interpretations', function (
            Blueprint $table
        ) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->string('subtest_name', length: 255);
            $table->text('description');
            $table->text('low_score_interpretation');
            $table->text('high_score_interpretation');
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
        Schema::dropIfExists('intelligence_interpretations');
    }
};
