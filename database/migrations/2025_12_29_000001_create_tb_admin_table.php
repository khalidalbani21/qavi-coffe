<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_admin', function (Blueprint $table) {
            $table->id('admin_id');
            $table->string('admin_name', 25);
            $table->string('username', 25)->unique();
            $table->string('password', 60);
            $table->string('admin_telp', 20);
            $table->string('admin_email', 50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_admin');
    }
};