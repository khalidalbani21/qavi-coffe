<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_reviews', function (Blueprint $table) {
            $table->id('review_id');
            $table->foreignId('product_id')->constrained('tb_product', 'product_id');
            $table->foreignId('user_id')->nullable();
            $table->string('user_name', 255);
            $table->integer('rating')->check('rating >= 1 AND rating <= 5');
            $table->text('review_text')->nullable();
            $table->timestamp('review_date')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_reviews');
    }
};