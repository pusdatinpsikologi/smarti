<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length:15)->unique();
            $table->string('pic_name', length:255);
            $table->string("email", length: 255)->unique();
            $table->string("password", length: 255);
            $table->string("name", length: 255);
            $table->string("sector", length: 255);
            $table->string("occupation", length: 255);
            $table->string("npwp", length: 16)->unique()->nullable();
            $table->text("npwp_photo")->nullable();
            $table->text("address")->nullable();
            $table->string("province", length: 255)->nullable();
            $table->string("city", length: 255)->nullable();
            $table->string("postal_code", length: 5)->nullable();
            $table->string("phone_number", length: 20)->nullable();
            $table->string("status", length: 20)->default(false);
            $table->timestamps();
            $table->string('created_by', length:255)->nullable();
            $table->string('updated_by', length:255)->nullable();
            $table->softDeletes('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
