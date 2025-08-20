<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class transaksi extends Model
{
    use HasFactory;
    protected $table='transaksi';
    protected $guarded = ['id'];
    protected $fillable = ['kode_transaksi', 'total_qty','total_harga', 'nama_customer', 'alamat', 'no_hp', 'metode_pembayaran'];
}
