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
        Schema::table('invoices', function (Blueprint $table) {
            $table->timestampTz('active_date')->change();
            $table->timestampTz('due_date')->change();
            $table->timestampTz('expired_at')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->timestamp('active_date')->change();
            $table->timestamp('due_date')->change();
            $table->timestamp('expired_at')->change();
        });
    }
};
