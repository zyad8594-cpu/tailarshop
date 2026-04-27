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
        Schema::create('fabric_transactions', function (Blueprint $table) {

            $table->id('transaction_id');
            $table->unsignedBigInteger('fabric_id')->index();
            $table->unsignedBigInteger('order_detail_id')->nullable();
            $table->enum('transaction_type', ['شراء', 'استهلاك', 'مرتجع'])->index();
            $table->decimal('quantity', 10, 2);
            $table->dateTime('transaction_date')->useCurrent();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->foreign('fabric_id')->references('fabric_id')->on('fabrics');
            $table->foreign('order_detail_id')->references('detail_id')->on('order_details')->nullOnDelete();

    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fabric_transactions');
    }
};
