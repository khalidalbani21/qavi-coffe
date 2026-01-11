<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_product_variants', function (Blueprint $table) {
            $table->id('variant_id');
            $table->foreignId('product_id')->constrained('tb_product', 'product_id')->onDelete('cascade');
            $table->string('variant_name', 50);
            $table->integer('variant_price');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_product_variants');
    }
};