<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    protected $table='cart';
    protected $guarded = ['id'];
    protected $fillable = ['id_user', 'id_produk', 'id_variation', 'qty', 'harga'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'id_produk');
    }

    public function variation()
    {
        return $this->belongsTo(ProductVariation::class, 'id_variation');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
