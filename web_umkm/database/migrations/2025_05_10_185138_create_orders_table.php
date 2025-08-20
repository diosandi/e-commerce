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
            $table->string('kode_transaksi', 50)->unique(); // Kode transaksi unik
            $table->integer('total_qty'); // Total jumlah item
            $table->bigInteger('total_harga'); // Total harga termasuk ongkir
            $table->bigInteger('shipping_cost'); // Ongkos kirim
            $table->string('courier', 20)->nullable(); // Nama kurir (nullable karena pickup tidak perlu kurir)
            $table->string('nama_customer', 100); // Nama pelanggan
            $table->text('alamat')->nullable(); // Alamat pengiriman (nullable untuk pickup)
            $table->string('no_hp', 15); // Nomor telepon pelanggan
            $table->enum('status', [
                'pending', 
                'completed', 
                'diproses', 
                'dikirim', 
                'sudah_tiba', 
                'siap_diambil', 
                'sudah_diambil', 
                'canceled'
            ])->default('pending'); // Status transaksi
            $table->string('destination_city', 255)->nullable(); // untuk gabungan id, nama kota, provinsi, kecamatan, kode pos (nullable untuk pickup)
            $table->string('shipping_service', 100)->nullable(); // Layanan pengiriman (REG, YES, EZ, Pickup, dll)
            $table->timestamp('ready_for_pickup_at')->nullable(); // Waktu pesanan siap diambil
            $table->timestamp('picked_up_at')->nullable(); // Waktu pesanan diambil
            $table->string('pickup_code', 10)->nullable(); // Kode pengambilan (opsional, jika diperlukan)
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
