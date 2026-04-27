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
        Schema::create('order_details', function (Blueprint $table) {

            $table->id('detail_id');
            $table->unsignedBigInteger('order_id')->index();
            $table->unsignedBigInteger('garment_type_id');
            $table->unsignedBigInteger('fabric_id')->nullable();
            $table->unsignedBigInteger('measurement_id')->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 10, 2)->nullable();
            $table->decimal('total_price', 10, 2)->nullable();
            $table->text('special_requests')->nullable();
            $table->boolean('has_embroidery')->default(false);
            $table->string('embroidery_text', 200)->nullable();
            $table->string('status', 20)->default('قيد العمل');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->foreign('order_id')->references('order_id')->on('orders')->cascadeOnDelete();
            $table->foreign('garment_type_id')->references('type_id')->on('garment_types');
            $table->foreign('fabric_id')->references('fabric_id')->on('fabrics');
            $table->foreign('measurement_id')->references('measurement_id')->on('measurements');

    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
