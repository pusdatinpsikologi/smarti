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
        Schema::table('norms', function (Blueprint $table) {
            $table->string('type')->nullable();
            $table->integer('year')->nullable();
            $table->integer('number_of_questions')->nullable();
            $table->string('norm_indicator')->nullable();
            $table->integer('minimum_age')->nullable();
            $table->integer('maximum_age')->nullable();
            $table->unsignedBigInteger('test_category_id')->nullable();
            $table->foreign('test_category_id')->references('id')->on('test_categories');
            $table->unsignedBigInteger('test_component_id')->nullable();
            $table->foreign('test_component_id')->references('id')->on('test_components');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('norms', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('year');
            $table->dropColumn('number_of_questions');
            $table->dropColumn('norm_indicator');
            $table->dropColumn('minimum_age');
            $table->dropColumn('maximum_age');
            $table->dropForeign(['test_category_id']);
            $table->dropColumn('test_category_id');
            $table->dropForeign(['test_component_id']);
            $table->dropColumn('test_component_id');
        });
    }
};
