<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_product', function (Blueprint $table) {
            $table->id('product_id');
            $table->foreignId('category_id')->constrained('tb_category', 'category_id');
            $table->string('product_name', 50);
            $table->integer('product_price');
            $table->text('product_description');
            $table->string('product_image', 50);
            $table->boolean('product_status')->default(true);
            $table->decimal('average_rating', 2, 1)->default(0.0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_product');
    }
};