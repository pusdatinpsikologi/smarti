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
        Schema::create('construction_repair_norms', function (
            Blueprint $table
        ) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->enum('gender', ['Laki-laki', 'Perempuan', 'Umum']);
            $table->integer('ap_raw');
            $table->integer('ap_percentile');
            $table->decimal('ap_std_error', 10, 4);
            $table->decimal('ap_standard_score', 10, 4);
            $table->decimal('ap_t_score');
            $table->enum('ap_category', ['Rendah', 'Sedang', 'Tinggi']);
            $table->integer('pc_raw');
            $table->integer('pc_percentile');
            $table->decimal('pc_std_error', 10, 4);
            $table->decimal('pc_standard_score', 10, 4);
            $table->decimal('pc_t_score');
            $table->enum('pc_category', ['Rendah', 'Sedang', 'Tinggi']);
            $table->integer('op_raw');
            $table->integer('op_percentile');
            $table->decimal('op_std_error', 10, 4);
            $table->decimal('op_standard_score', 10, 4);
            $table->decimal('op_t_score');
            $table->enum('op_category', ['Rendah', 'Sedang', 'Tinggi']);
            $table->timestamps();
            $table->string('created_by', length: 255)->default('SMARTI admin');
            $table->string('updated_by', length: 255)->default('SMARTI admin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('construction_repair_norms');
    }
};
