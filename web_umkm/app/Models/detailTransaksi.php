<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class detailTransaksi extends Model
{
    use HasFactory;
    protected $table='detail_transaksi';
    protected $guarded = ['id'];
    protected $fillable = ['id_transaksi', 'id_produk','qty','harga'];

    public function transaksi(){
        return $this->hasOne(transaksi::class, 'id_transaksi', 'id');
    }

    public function product(){
        return $this->hasOne(Product::class, 'id_produk', 'id');
    }
}
