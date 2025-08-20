<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $table='Product';
    protected $guarded = ['id'];
    protected $fillable = ['nama_produk', 'harga', 
    'kategori','model','deskripsi','berat'];

    public function variations()
    {
        return $this->hasMany(ProductVariation::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'product_id');
    }

    public function setNamaProdukAttribute($value)
    {
        $this->attributes['nama_produk'] = ucwords(strtolower($value));
    }

    public function setModelAttribute($value)
    {
        $this->attributes['model'] = ucwords(strtolower($value));
    }

    public function setKategoriAttribute($value)
    {
        $this->attributes['kategori'] = ucwords(strtolower($value));
    }

    // Method untuk menghitung rata-rata rating
    public function getAverageRatingAttribute()
    {
        if ($this->reviews()->count() > 0) {
            return round($this->reviews()->avg('rating'), 1);
        }
        return 0;
    }

    // Method untuk mendapatkan jumlah review
    public function getReviewCountAttribute()
    {
        return $this->reviews()->count();
    }

    // Method untuk menampilkan bintang rating
    public function getRatingStarsAttribute()
    {
        $rating = $this->average_rating;
        $html = '';
        
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $rating) {
                $html .= '<span class="mdi mdi-star text-warning"></span>';
            } elseif ($i - 0.5 <= $rating) {
                $html .= '<span class="mdi mdi-star-half text-warning"></span>';
            } else {
                $html .= '<span class="mdi mdi-star-outline text-warning"></span>';
            }
        }
        
        return $html;
    }
}
