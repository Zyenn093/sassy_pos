<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_ratings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('user_id');
            $table->tinyInteger('stars')->unsigned(); // 1-5
            $table->timestamps();
            $table->unique(['product_id', 'user_id']); // one rating per user per product
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_ratings');
    }
};
