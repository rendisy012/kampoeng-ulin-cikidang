<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reservation_id',
        'villa_id',
        'rating',
        'comment',
        'photos',
        'videos',
    ];

    /**
     * Casting kolom photos dan videos agar otomatis menjadi array saat diakses
     * dan tersimpan sebagai JSON di database.
     */
    protected $casts = [
        'photos' => 'array',
        'videos' => 'array',
        'rating' => 'integer',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Villa (opsional jika dibutuhkan)
    public function villa()
    {
        return $this->belongsTo(Villa::class);
    }
}