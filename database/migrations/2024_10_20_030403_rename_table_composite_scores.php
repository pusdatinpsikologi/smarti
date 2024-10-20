<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::rename('composite_scores', 'composite_score_ar');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('composite_score_ar', 'composite_scores');
    }
};
