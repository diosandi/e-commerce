<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'payment_type',
        'bank_name',
        'payment_transaction_id',
        'transaction_time',
        'snap_token',
        'gross_amount',
        'payment_status',
        'status_code',
        'status_message',
        'payment_gateway',
        'midtrans_order_id',
        'fraud_status',
        'midtrans_response',
        'midtrans_paid_at',
        'verified_at',
        'verified_by'
    ];

    protected $casts = [
        'midtrans_paid_at' => 'datetime',
        'verified_at' => 'datetime',
        'gross_amount' => 'decimal:2',
        'midtrans_response' => 'array'
    ];

    /**
     * Get the order associated with the payment.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }





    /**
     * Check if the payment has been verified.
     */
    public function isVerified()
    {
        return in_array($this->payment_status, ['success', 'settlement', 'capture']);
    }



    /**
     * Check if this is a Midtrans payment.
     */
    public function isMidtransPayment()
    {
        return $this->payment_gateway === 'midtrans';
    }



    /**
     * Check if payment is pending (waiting for payment).
     */
    public function isPending()
    {
        return $this->payment_status === 'pending';
    }

    /**
     * Check if payment is successful.
     */
    public function isSuccessful()
    {
        return in_array($this->payment_status, ['success', 'settlement', 'capture']);
    }

    /**
     * Check if payment failed or was cancelled.
     */
    public function isFailed()
    {
        return in_array($this->payment_status, ['deny', 'expire', 'failure']);
    }



    /**
     * Get the badge class based on payment status.
     */
    public function getStatusBadgeClassAttribute()
    {
        switch ($this->payment_status) {
            case 'success':
            case 'settlement':
            case 'capture':
                return 'success';
            case 'pending':
                return 'warning';
            case 'deny':
            case 'denied':
            case 'expire':
            case 'failure':
                return 'danger';
            default:
                return 'secondary';
        }
    }

    /**
     * Get the human-readable status label.
     */
    public function getStatusLabelAttribute()
    {
        switch ($this->payment_status) {
            case 'success':
            case 'settlement':
            case 'capture':
                return 'Berhasil';
            case 'pending':
                return 'Menunggu Pembayaran';
            case 'deny':
            case 'denied':
                return 'Ditolak';
            case 'expire':
                return 'Kadaluarsa';
            case 'failure':
                return 'Gagal';
            default:
                return ucfirst($this->payment_status);
        }
    }

    /**
     * Calculate total amount with discounts
     */
    public function calculateTotalWithDiscounts()
    {
        if (!$this->order || !$this->order->items) {
            return $this->gross_amount;
        }

        $total = 0;
        foreach ($this->order->items as $item) {
            $harga = $item->product->harga;
            $diskon = $item->variation->discount ?? 0;
            $hargaSetelahDiskon = $diskon > 0 ? $harga - ($harga * $diskon / 100) : $harga;
            $total += $hargaSetelahDiskon * $item->qty;
        }

        return $total;
    }

    /**
     * Create a Midtrans payment record
     */
    public static function createMidtransPayment($order, $snapToken, $grossAmount)
    {
        return self::create([
            'order_id' => $order->id,
            'payment_gateway' => 'midtrans',
            'snap_token' => $snapToken,
            'gross_amount' => $grossAmount,
            'payment_status' => 'pending',
            'midtrans_order_id' => $order->kode_transaksi,
        ]);
    }

    /**
     * Update payment from Midtrans notification
     */
    public function updateFromMidtransNotification($notification)
    {
        // Handle both object and array format
        $data = is_array($notification) ? (object) $notification : $notification;

        // Extract bank name from payment type
        $bankName = $this->extractBankNameFromPaymentType($data->payment_type ?? null, $data);

        $this->update([
            'payment_transaction_id' => $data->transaction_id ?? null,
            'payment_type' => $data->payment_type ?? null,
            'bank_name' => $bankName,
            'payment_status' => $data->transaction_status ?? 'pending',
            'transaction_time' => $data->transaction_time ?? null,
            'status_code' => $data->status_code ?? null,
            'status_message' => $data->status_message ?? null,
            'fraud_status' => $data->fraud_status ?? null,
            'midtrans_response' => (array) $data,
            'midtrans_paid_at' => in_array($data->transaction_status ?? 'pending', ['capture', 'settlement'])
                ? now() : null,
        ]);
    }

    /**
     * Extract bank name from payment type and Midtrans data
     */
    private function extractBankNameFromPaymentType($paymentType, $data)
    {
        if (!$paymentType) {
            return null;
        }

        // Map payment types to bank names
        $paymentTypeToBankMap = [
            // Virtual Account / Bank Transfer
            'echannel' => 'Mandiri',        // Mandiri VA
            'bca_va' => 'BCA',              // BCA VA
            'cimb_va' => 'CIMB',            // CIMB VA
            'danamon_va' => 'Danamon',      // Danamon VA
            'permata' => 'Permata',         // Permata VA
            'bni_va' => 'BNI',              // BNI VA
            'bri_va' => 'BRI',              // BRI VA
            'other_va' => 'Virtual Account', // Other VA

            // E-Wallet
            'gopay' => 'GoPay',             // GoPay
            'shopeepay' => 'ShopeePay',     // ShopeePay
            'dana' => 'Dana',               // Dana
            'linkaja' => 'LinkAja',         // LinkAja
            'ovo' => 'OVO',                 // OVO

            // QRIS
            'qris' => 'QRIS',               // QRIS

            // Convenience Store
            'cstore' => 'Indomaret',        // Convenience Store (default to Indomaret)

            // Credit Card
            'credit_card' => 'Credit Card', // Credit Card

            // Others
            'akulaku' => 'Akulaku',         // Akulaku
            'bank_transfer' => 'Bank Transfer', // Generic bank transfer
        ];

        return $paymentTypeToBankMap[$paymentType] ?? ucfirst(str_replace('_', ' ', $paymentType));
    }

    /**
     * Get payment gateway display name
     */
    public function getPaymentGatewayDisplayAttribute()
    {
        switch ($this->payment_gateway) {
            case 'midtrans':
                return 'Midtrans';
            case 'manual':
                return 'Transfer Manual';
            default:
                return ucfirst($this->payment_gateway);
        }
    }

    /**
     * Scope for Midtrans payments
     */
    public function scopeMidtrans($query)
    {
        return $query->where('payment_gateway', 'midtrans');
    }

    /**
     * Scope for manual payments
     */
    public function scopeManual($query)
    {
        return $query->where('payment_gateway', 'manual');
    }
}