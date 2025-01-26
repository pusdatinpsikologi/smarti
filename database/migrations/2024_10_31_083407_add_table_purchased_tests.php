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
        Schema::create('purchased_tests', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('app_id', length: 15)->unique();
            $table->unsignedBigInteger('voucher_id')->nullable();
            $table->foreign('voucher_id')->references('id')->on('vouchers');
            $table->unsignedBigInteger('parent_id')->nullable()->index();
            $table->foreign('parent_id')->references('id')->on('purchased_tests');
            $table->enum('voucher_status', ['active', 'not reedemed', 'reedemed', 'expired'])->default('active');
            $table->string('name');
            $table->string('code');
            $table->text('description');
            $table->enum('type', ['online', 'offline']);
            $table->integer('duration');
            $table->integer('total_score');
            $table->decimal('total_price', 30, 20);
            $table->text('thumbnail');
            $table->boolean('is_use_camera');
            $table->boolean('is_use_automatic_assessment');
            $table->boolean('is_show_test_result');
            $table->integer('quantity')->default(1);
            $table->timestamp('start_date');
            $table->timestamp('end_date');
            $table->string('shift');
            $table->string('category_name');
            $table->integer('scheduled_test_id'); // reference
            $table->jsonb('subtests');
            $table
                ->enum('status', ['available on condition', 'available', 'expired'])
                ->default('available on condition');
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
        Schema::dropIfExists('purchased_tests');
    }
};
