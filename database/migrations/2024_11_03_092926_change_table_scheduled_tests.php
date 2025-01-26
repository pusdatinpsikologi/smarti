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
        Schema::table('scheduled_tests', function (Blueprint $table) {
            $table->dropColumn('thumbnail');
            $table->dropColumn('description');
            $table->dropColumn('duration');
            $table->dropColumn('number_of_questions');
            $table->dropColumn('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('scheduled_tests', function (Blueprint $table) {
            $table->string('thumbnail')->nullable();
            $table->text('description')->nullable();
            $table->integer('duration')->default(0);
            $table->integer('number_of_questions')->default(0);
            $table->string('name')->nullable();
        });
    }
};
