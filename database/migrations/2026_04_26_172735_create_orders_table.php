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
        Schema::create('orders', function (Blueprint $table) {

            $table->id('order_id');
            $table->string('order_number', 20)->unique();
            $table->unsignedBigInteger('customer_id');
            $table->date('order_date')->useCurrent()->index();
            $table->date('delivery_date')->nullable();
            $table->date('actual_delivery_date')->nullable();
            $table->enum('status', ['قيد الانتظار', 'تم القياس', 'قص', 'خياطة', 'تجهيز', 'جاهز', 'مسلم', 'ملغي'])->default('قيد الانتظار')->index();
            $table->decimal('total_amount', 10, 2)->nullable();
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            
            $table->foreign('customer_id')->references('customer_id')->on('customers');
            $table->foreign('created_by')->references('user_id')->on('users');

    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
