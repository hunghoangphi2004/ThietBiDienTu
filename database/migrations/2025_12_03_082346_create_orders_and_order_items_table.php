<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cart_id');
            
            $table->string('fullname');
            $table->string('phone', 20);
            $table->text('address');
            
            $table->decimal('total_price', 15, 2)->default(0);
            
            $table->enum('status', ['pending', 'paid', 'failed'])->default('pending');
            
            $table->boolean('deleted')->default(false);
            
            $table->json('deletedBy')->nullable();
            
            $table->json('updatedBy')->nullable();
            
            $table->timestamp('deletedAt')->nullable();
            $table->timestamps();
            
            $table->foreign('cart_id')->references('id')->on('carts')->onDelete('restrict');
            $table->index(['cart_id', 'status', 'deleted']);
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('product_id');
            $table->integer('quantity');
            $table->decimal('price', 15, 2);
            $table->decimal('discountPercentage', 5, 2)->default(0); // Đúng tên như MongoDB
            $table->timestamps();
            
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};