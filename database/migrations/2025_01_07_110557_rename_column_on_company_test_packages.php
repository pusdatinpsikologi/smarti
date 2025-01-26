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
        Schema::table('company_test_packages', function (Blueprint $table) {
            $table->renameColumn('test_package_id', 'package_test_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_test_packages', function (Blueprint $table) {
            $table->renameColumn('package_test_id', 'test_package_id');
        });
    }
};
