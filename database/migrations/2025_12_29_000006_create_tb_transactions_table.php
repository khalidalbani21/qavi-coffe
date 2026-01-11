<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_transactions', function (Blueprint $table) {
            $table->id('transaction_id');
            $table->string('order_code', 50)->default('');
            $table->string('status', 20)->default('pending');
            $table->string('payment_method', 20)->nullable();
            $table->text('payment_payload')->nullable();
            $table->foreignId('product_id')->constrained('tb_product', 'product_id');
            $table->string('variant_name', 50);
            $table->string('customer_name', 100);
            $table->integer('quantity');
            $table->decimal('total_price', 10, 2);
            $table->dateTime('transaction_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_transactions');
    }
};