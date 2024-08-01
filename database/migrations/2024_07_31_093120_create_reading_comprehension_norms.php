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
        Schema::create('reading_comprehension_norms', function (
            Blueprint $table
        ) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->integer('age');
            $table->integer('raw');
            $table->decimal('measure');
            $table->decimal('std_error');
            $table->decimal('percentile');
            $table->decimal('standard_scores', 30, 20);
            $table->decimal('scores', 30, 20);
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
        Schema::dropIfExists('reading_comprehension_norms');
    }
};
