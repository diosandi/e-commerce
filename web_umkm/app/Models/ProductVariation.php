<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariation extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id',
        'warna',
        'foto',
        'stock',
        'reserved_stock',
        'discount'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function setWarnaAttribute($value)
    {
        $this->attributes['warna'] = ucwords(strtolower($value));
    }

    public function getDiscountedPrice()
    {
        $basePrice = $this->product->harga;
        if ($this->discount > 0) {
            return $basePrice - ($basePrice * $this->discount / 100);
        }
        return $basePrice;
    }

    /**
     * Get available stock (total stock - reserved stock)
     */
    public function getAvailableStockAttribute()
    {
        return max(0, $this->stock - ($this->reserved_stock ?? 0));
    }

    /**
     * Reserve stock for pending orders
     */
    public function reserveStock($quantity)
    {
        if ($this->available_stock >= $quantity) {
            $this->increment('reserved_stock', $quantity);
            return true;
        }
        return false;
    }

    /**
     * Release reserved stock
     */
    public function releaseStock($quantity)
    {
        $this->decrement('reserved_stock', min($quantity, $this->reserved_stock ?? 0));
    }

    /**
     * Confirm stock (move from reserved to sold)
     */
    public function confirmStock($quantity)
    {
        $reservedToConfirm = min($quantity, $this->reserved_stock ?? 0);
        $this->decrement('reserved_stock', $reservedToConfirm);
        $this->decrement('stock', $quantity);
    }
}
