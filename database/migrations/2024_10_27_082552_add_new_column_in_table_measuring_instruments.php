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
        Schema::table('measuring_instruments', function (Blueprint $table) {
            $table->enum('status', ['Draft', 'Completed'])->default('Completed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('measuring_instruments', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
