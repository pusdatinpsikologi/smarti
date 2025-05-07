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
        Schema::table('subtests', function (Blueprint $table) {
            $table->unsignedBigInteger('norm_id')->nullable();
            $table->foreign('norm_id')->references('id')->on('norms');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subtests', function (Blueprint $table) {
            $table->dropForeign(['subtests_norm_id_foreign']);
            $table->dropColumn('norm_id');
        });
    }
};
