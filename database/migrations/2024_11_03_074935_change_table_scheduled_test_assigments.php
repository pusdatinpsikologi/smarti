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
        Schema::rename('scheduled_test_assigments', 'scheduled_test_assignments');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('scheduled_test_assignments', 'scheduled_test_assigments');
    }
};
