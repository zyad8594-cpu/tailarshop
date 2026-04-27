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
        Schema::create('fabrics', function (Blueprint $table) {

            $table->id('fabric_id');
            $table->string('fabric_name', 100);
            $table->string('color', 50)->nullable();
            $table->decimal('price_per_meter', 10, 2)->nullable();
            $table->decimal('stock_quantity', 10, 2)->default(0);
            $table->string('supplier', 100)->nullable();
            $table->decimal('reorder_level', 10, 2)->nullable();
            $table->timestamps();

    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fabrics');
    }
};
