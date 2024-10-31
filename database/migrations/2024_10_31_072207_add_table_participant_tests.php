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
        Schema::create('participant_tests', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('birthdate')->nullable();
            $table->string('birthplace', length: 255)->nullable();
            $table->enum('gender', ['pria', 'wanita'])->nullable();
            $table->text('address')->nullable();
            $table->string('province', length: 255)->nullable();
            $table->string('city', length: 255)->nullable();
            $table->string('education', length: 255)->nullable();
            $table->string('major', length: 255)->nullable();
            $table->string('phone_number', length: 20)->nullable();
            $table->timestamps();
            $table->string('created_by', length: 255)->nullable();
            $table->string('updated_by', length: 255)->nullable();
            $table->softDeletes('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participant_tests');
    }
};
