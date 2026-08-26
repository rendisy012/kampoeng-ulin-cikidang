<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class RestoMenu extends Model
{
    use HasFactory;

    protected $fillable = [
        'resto_category_id',
        'name',
        'description',
        'ingredients', // Column untuk menyimpan bahan utama (array/JSON)
        'price', 
        'image', 
        'is_available', 
        'is_new', 
        'is_promo', 
        'promo_price'
    ];

    /**
     * Tipe data casting otomatis dari Laravel
     */
    protected $casts = [
        'ingredients'  => 'array',   // Mengonversi data JSON di DB otomatis ke Array PHP
        'is_available' => 'boolean',
        'is_new'       => 'boolean',
        'is_promo'     => 'boolean',
        'price'        => 'float',
        'promo_price'  => 'float',
    ];

    /**
     * Relasi ke RestoCategory
     */
    public function category()
    {
        return $this->belongsTo(RestoCategory::class, 'resto_category_id');
    }

    /**
     * Helper URL Gambar
     */
    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500';
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return asset('storage/' . $this->image);
    }

    /**
     * Helper Format Rupiah
     */
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getFormattedPromoPriceAttribute()
    {
        return $this->promo_price ? 'Rp ' . number_format($this->promo_price, 0, ',', '.') : null;
    }
}