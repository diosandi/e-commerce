<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_transaksi',
        'total_qty',
        'total_harga',
        'shipping_cost',
        'courier',
        'shipping_service',
        'nama_customer',
        'alamat',
        'no_hp',
        'destination_city',
        'status',
        'tracking_number',
        'shipped_at',
        'delivered_at',
        'processed_at',
        'bukti_bayar',
        'user_id',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function shippingAddress()
    {
        return $this->hasOne(ShippingAddress::class);
    }

    // Status badge color untuk tampilan
    public function getStatusBadgeClassAttribute()
    {
        switch ($this->status) {
            case 'completed': // pesanan sudah dibayar
                return 'info';
            case 'diproses': // pesanan sedang diproses oleh admin
                return 'primary';
            case 'dikirim': // pesanan sudah dikirim
            case 'siap_diambil': // pesanan siap diambil di toko
                return 'success';
            case 'sudah_tiba': // pesanan sudah diterima pelanggan
            case 'sudah_diambil': // pesanan sudah diambil pelanggan
                return 'success';
            case 'canceled': // pesanan dibatalkan
            case 'expired': // pesanan kadaluarsa
                return 'danger';
            default: // pending, belum dibayar
                return 'warning';
        }
    }

    // Status label untuk tampilan
    public function getStatusLabelAttribute()
    {
        switch ($this->status) {
            case 'completed':
                return 'Sudah Dibayar';
            case 'diproses':
                return 'Diproses';
            case 'dikirim':
                return 'Dikirim';
            case 'siap_diambil':
                return 'Siap Diambil';
            case 'sudah_tiba':
                return 'Sudah Tiba';
            case 'sudah_diambil':
                return 'Sudah Diambil';
            case 'canceled':
                return 'Dibatalkan';
            case 'expired':
                return 'Kadaluarsa';
            default: // pending
                return 'Pending';
        }
    }

    /**
     * Check if the order has been paid and verified
     */
    public function isPaid()
    {
        return $this->status === 'completed' && $this->payment && $this->payment->isVerified();
    }

    /**
     * Check if the order can be processed
     */
    public function canBeProcessed()
    {
        return $this->isPaid() && $this->status === 'completed';
    }

    /**
     * Check if the order can be shipped
     */
    public function canBeShipped()
    {
        return $this->status === 'diproses';
    }

    /**
     * Check if the order can be marked as delivered
     */
    public function canBeDelivered()
    {
        return $this->status === 'dikirim';
    }

    /**
     * Check if the order can be canceled
     */
    public function canBeCanceled()
    {
        return in_array($this->status, ['pending']) &&
               (!$this->payment || !$this->payment->isVerified());
    }

    /**
     * Check if the order is expired
     */
    public function isExpired()
    {
        return $this->status === 'expired';
    }

    /**
     * Check if the order can be retried
     */
    public function canBeRetried()
    {
        return in_array($this->status, ['pending', 'canceled', 'expired']);
    }

    /**
     * Get payment status badge class
     */
    public function getPaymentStatusBadgeClassAttribute()
    {
        if (!$this->payment) {
            return 'secondary';
        }
        
        return $this->payment->status_badge_class;
    }

    /**
     * Get payment status label
     */
    public function getPaymentStatusLabelAttribute()
    {
        if (!$this->payment) {
            return 'Belum Ada Pembayaran';
        }
        
        return $this->payment->status_label;
    }
}
