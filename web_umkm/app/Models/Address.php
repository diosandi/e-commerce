<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'user_id', 'nama_penerima', 'no_hp', 'alamat', 'city_name', 'city_id', 'province', 'subdistrict', 'postal_code', 'is_default'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}