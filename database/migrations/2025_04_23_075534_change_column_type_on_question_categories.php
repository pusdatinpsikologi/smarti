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
        Schema::table('question_categories', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->string('type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('question_categories', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->enum('type', ['Pilihan Ganda', 'Pilihan Ganda Bacaan', 'Essay', 'Most-Least', 'Skala Likert'])->nullable();
        });
    }
};
