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
        Schema::create('measuring_instrument_subtests', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->unsignedBigInteger('measuring_instrument_id')->nullable();
            $table->foreign('measuring_instrument_id')->references('id')->on('measuring_instruments');
            $table->unsignedBigInteger('subtest_id')->nullable();
            $table->foreign('subtest_id')->references('id')->on('subtests');
            $table->timestamps();
            $table->string('created_by', length: 255)->default('psychologyuiteams@mail.com');
            $table->string('updated_by', length: 255)->nullable();
            $table->softDeletes('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('measuring_instrument_subtests');
    }
};
