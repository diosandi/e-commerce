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
    Schema::create('cart', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('id_user');
        $table->unsignedBigInteger('id_produk');
        $table->unsignedBigInteger('id_variation'); // Tambahkan kolom untuk varian
        $table->integer('qty');
        $table->bigInteger('harga');
        $table->timestamps();

        $table->foreign('id_produk')->references('id')->on('product')->onDelete('cascade');
        $table->foreign('id_user')->references('id')->on('user')->onDelete('cascade');
        $table->foreign('id_variation')->references('id')->on('product_variations')->onDelete('cascade'); // Relasi ke tabel product_variations
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart');
    }
};
