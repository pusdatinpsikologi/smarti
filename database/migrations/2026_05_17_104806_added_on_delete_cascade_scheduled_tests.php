<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'project_scheduled_test_assignments',
            'scheduled_package_tests',
            'scheduled_purchased_tests',
            'scheduled_test_users',
        ];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table_blueprint) {
                $table_blueprint->dropForeign(['scheduled_test_id']);
                $table_blueprint->foreign('scheduled_test_id')
                    ->references('id')
                    ->on('scheduled_tests')
                    ->onDelete('cascade');
            });
        }

        // Handle yang typo sendiri
        Schema::table('scheduled_test_assignments', function (Blueprint $table) {
            $table->dropForeign('scheduled_test_assigments_scheduled_test_id_foreign');
            $table->foreign('scheduled_test_id')
                ->references('id')
                ->on('scheduled_tests')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'project_scheduled_test_assignments',
            'scheduled_package_tests',
            'scheduled_purchased_tests',
            'scheduled_test_users',
        ];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table_blueprint) {
                $table_blueprint->dropForeign(['scheduled_test_id']);
                $table_blueprint->foreign('scheduled_test_id')
                    ->references('id')
                    ->on('scheduled_tests')
                    ->onDelete('restrict');
            });
        }

        // Handle yang typo sendiri
        Schema::table('scheduled_test_assignments', function (Blueprint $table) {
            $table->dropForeign('scheduled_test_assignments_scheduled_test_id_foreign');
            $table->foreign('scheduled_test_id')
                ->references('id')
                ->on('scheduled_tests')
                ->onDelete('restrict');
        });
    }
};
