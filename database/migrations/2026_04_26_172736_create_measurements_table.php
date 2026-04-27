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
        Schema::create('measurements', function (Blueprint $table) {

            $table->id('measurement_id');
            $table->unsignedBigInteger('customer_id')->index();
            $table->unsignedBigInteger('garment_type_id');
            $table->date('measurement_date')->useCurrent();
            $table->decimal('chest', 5, 1)->nullable();
            $table->decimal('waist', 5, 1)->nullable();
            $table->decimal('hips', 5, 1)->nullable();
            $table->decimal('shoulder_width', 5, 1)->nullable();
            $table->decimal('arm_length', 5, 1)->nullable();
            $table->decimal('total_length', 5, 1)->nullable();
            $table->decimal('neck', 5, 1)->nullable();
            $table->decimal('sleeve_opening', 5, 1)->nullable();
            $table->json('custom_measurements')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->foreign('customer_id')->references('customer_id')->on('customers')->cascadeOnDelete();
            $table->foreign('garment_type_id')->references('type_id')->on('garment_types');

    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('measurements');
    }
};
