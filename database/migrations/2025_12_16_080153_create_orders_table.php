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
            $table->id();
            $table->foreignId("customer_id")->constrained()->cascadeOnDelete();
            $table->enum('order_type', ['dine_in', 'takeaway']);
            $table->foreignId('table_id')->nullable()->constrained()->cascadeOnDelete();
            $table->enum('status', ['wait', 'process', 'completed', 'done'])->default('wait');
            $table->enum('payment_method', ['cash', 'midtrans']);
            $table->decimal('total_amount', 10, 2);
            $table->timestamps();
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
