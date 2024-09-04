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
        Schema::create('composite_scores', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->enum('gender', ['Laki-laki', 'Perempuan', 'Umum']);
            $table->integer('ar_raw');
            $table->integer('ar_percentile');
            $table->decimal('ar_std_error', 10, 4);
            $table->decimal('ar_standard_score', 10, 4);
            $table->decimal('ar_t_score');
            $table->enum('ar_category', ['Rendah', 'Sedang', 'Tinggi']);

            $table->integer('bd_raw');
            $table->integer('bd_percentile');
            $table->decimal('bd_std_error', 10, 4);
            $table->decimal('bd_standard_score', 10, 4);
            $table->decimal('bd_t_score');
            $table->enum('bd_category', ['Rendah', 'Sedang', 'Tinggi']);

            $table->integer('bv_raw');
            $table->integer('bv_percentile');
            $table->decimal('bv_std_error', 10, 4);
            $table->decimal('bv_standard_score', 10, 4);
            $table->decimal('bv_t_score');
            $table->enum('bv_category', ['Rendah', 'Sedang', 'Tinggi']);

            $table->integer('by_raw');
            $table->integer('by_percentile');
            $table->decimal('by_std_error', 10, 4);
            $table->decimal('by_standard_score', 10, 4);
            $table->decimal('by_t_score');
            $table->enum('by_category', ['Rendah', 'Sedang', 'Tinggi']);

            $table->integer('cr_raw');
            $table->integer('cr_percentile');
            $table->decimal('cr_std_error', 10, 4);
            $table->decimal('cr_standard_score', 10, 4);
            $table->decimal('cr_t_score');
            $table->enum('cr_category', ['Rendah', 'Sedang', 'Tinggi']);

            $table->integer('dp_raw');
            $table->integer('dp_percentile');
            $table->decimal('dp_std_error', 10, 4);
            $table->decimal('dp_standard_score', 10, 4);
            $table->decimal('dp_t_score');
            $table->enum('dp_category', ['Rendah', 'Sedang', 'Tinggi']);

            $table->integer('fa_raw');
            $table->integer('fa_percentile');
            $table->decimal('fa_std_error', 10, 4);
            $table->decimal('fa_standard_score', 10, 4);
            $table->decimal('fa_t_score');
            $table->enum('fa_category', ['Rendah', 'Sedang', 'Tinggi']);

            $table->integer('hl_raw');
            $table->integer('hl_percentile');
            $table->decimal('hl_std_error', 10, 4);
            $table->decimal('hl_standard_score', 10, 4);
            $table->decimal('hl_t_score');
            $table->enum('hl_category', ['Rendah', 'Sedang', 'Tinggi']);

            $table->integer('if_raw');
            $table->integer('if_percentile');
            $table->decimal('if_std_error', 10, 4);
            $table->decimal('if_standard_score', 10, 4);
            $table->decimal('if_t_score');
            $table->enum('if_category', ['Rendah', 'Sedang', 'Tinggi']);

            $table->integer('mc_raw');
            $table->integer('mc_percentile');
            $table->decimal('mc_std_error', 10, 4);
            $table->decimal('mc_standard_score', 10, 4);
            $table->decimal('mc_t_score');
            $table->enum('mc_category', ['Rendah', 'Sedang', 'Tinggi']);

            $table->integer('mn_raw');
            $table->integer('mn_percentile');
            $table->decimal('mn_std_error', 10, 4);
            $table->decimal('mn_standard_score', 10, 4);
            $table->decimal('mn_t_score');
            $table->enum('mn_category', ['Rendah', 'Sedang', 'Tinggi']);

            $table->integer('mw_raw');
            $table->integer('mw_percentile');
            $table->decimal('mw_std_error', 10, 4);
            $table->decimal('mw_standard_score', 10, 4);
            $table->decimal('mw_t_score');
            $table->enum('mw_category', ['Rendah', 'Sedang', 'Tinggi']);

            $table->integer('no_raw');
            $table->integer('no_percentile');
            $table->decimal('no_std_error', 10, 4);
            $table->decimal('no_standard_score', 10, 4);
            $table->decimal('no_t_score');
            $table->enum('no_category', ['Rendah', 'Sedang', 'Tinggi']);

            $table->integer('ps_raw');
            $table->integer('ps_percentile');
            $table->decimal('ps_std_error', 10, 4);
            $table->decimal('ps_standard_score', 10, 4);
            $table->decimal('ps_t_score');
            $table->enum('ps_category', ['Rendah', 'Sedang', 'Tinggi']);

            $table->integer('qc_raw');
            $table->integer('qc_percentile');
            $table->decimal('qc_std_error', 10, 4);
            $table->decimal('qc_standard_score', 10, 4);
            $table->decimal('qc_t_score');
            $table->enum('qc_category', ['Rendah', 'Sedang', 'Tinggi']);

            $table->integer('sc_raw');
            $table->integer('sc_percentile');
            $table->decimal('sc_std_error', 10, 4);
            $table->decimal('sc_standard_score', 10, 4);
            $table->decimal('sc_t_score');
            $table->enum('sc_category', ['Rendah', 'Sedang', 'Tinggi']);

            $table->integer('sf_raw');
            $table->integer('sf_percentile');
            $table->decimal('sf_std_error', 10, 4);
            $table->decimal('sf_standard_score', 10, 4);
            $table->decimal('sf_t_score');
            $table->enum('sf_category', ['Rendah', 'Sedang', 'Tinggi']);

            $table->integer('ss_raw');
            $table->integer('ss_percentile');
            $table->decimal('ss_std_error', 10, 4);
            $table->decimal('ss_standard_score', 10, 4);
            $table->decimal('ss_t_score');
            $table->enum('ss_category', ['Rendah', 'Sedang', 'Tinggi']);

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
        Schema::dropIfExists('composite_score');
    }
};
