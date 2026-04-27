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
        Schema::create('garment_types', function (Blueprint $table) {

            $table->id('type_id');
            $table->string('type_name', 50);
            $table->decimal('base_price', 10, 2)->nullable();
            $table->integer('estimated_days')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('garment_types');
    }
};
