<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Villa extends Model
{
    use HasFactory;

    // TAMBAHKAN 'show_notice' dan 'notice_text' DI SINI
    protected $fillable = [
    'name',
    'slug',
    'capacity',
    'weekday_price',
    'weekend_price', 
    'description',
    'facilities',
    'show_notice',
    'notice_text',
    'image',
    'gallery',
];

    protected $casts = [
        'facilities' => 'array',
        'gallery' => 'array',
    ];
}