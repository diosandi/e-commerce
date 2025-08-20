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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('payment_transaction_id')->nullable(); // ID transaksi dari payment gateway
            $table->string('payment_type')->nullable(); // Jenis pembayaran (bank_transfer, virtual_account, credit_card, dll)
            $table->string('payment_method')->nullable(); // Metode pembayaran (bca, bni, bri, dll)
            $table->string('payment_status')->default('pending'); // Status pembayaran (pending, success, failed, expired)
            $table->string('transaction_time')->nullable(); // Waktu transaksi dari payment gateway
            $table->decimal('gross_amount', 12, 2)->default(0); // Jumlah pembayaran
            $table->string('status_code')->nullable(); // Kode status dari payment gateway
            $table->string('status_message')->nullable(); // Pesan status dari payment gateway
            $table->string('snap_token')->nullable(); // Token pembayaran dari Midtrans
            $table->string('bukti_bayar')->nullable(); // Path file bukti pembayaran
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
}; 