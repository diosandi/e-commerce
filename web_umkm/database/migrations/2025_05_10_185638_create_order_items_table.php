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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id'); // Foreign key ke tabel orders
            $table->unsignedBigInteger('product_id'); // Foreign key ke tabel produk
            $table->unsignedBigInteger('variation_id')->nullable(); // Foreign key ke tabel variasi produk
            $table->integer('qty'); // Jumlah item
            $table->bigInteger('harga'); // Harga per item
            $table->integer('discount')->default(0); // Diskon dalam persen
            $table->bigInteger('subtotal'); // Subtotal (qty * harga setelah diskon)
            $table->timestamps();

            // Foreign key dengan cascade
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('product')->onDelete('cascade');
            $table->foreign('variation_id')->references('id')->on('product_variations')->onDelete('cascade');

            // Tambahkan indeks
            $table->index('order_id');
            $table->index('product_id');
            $table->index('variation_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
