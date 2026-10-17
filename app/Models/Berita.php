<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model {
    use HasFactory;

    protected $guarded = ['id'];

    // Menambahkan casts agar data JSON pada kolom media otomatis diubah menjadi array PHP
    protected $casts = [
        'media' => 'array',
    ];
}