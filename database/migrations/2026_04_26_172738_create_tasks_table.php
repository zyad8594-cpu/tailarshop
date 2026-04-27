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
        Schema::create('tasks', function (Blueprint $table) {

            $table->id('task_id');
            $table->unsignedBigInteger('order_detail_id');
            $table->unsignedBigInteger('assigned_to')->nullable()->index();
            $table->enum('task_type', ['قص', 'خياطة', 'تطريز', 'تجهيز', 'مراجعة']);
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->enum('status', ['معلق', 'قيد التنفيذ', 'مكتمل', 'متأخر'])->default('معلق')->index();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->foreign('order_detail_id')->references('detail_id')->on('order_details')->cascadeOnDelete();
            $table->foreign('assigned_to')->references('user_id')->on('users');

    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
