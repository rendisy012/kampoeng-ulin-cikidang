<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketAktivitas extends Model {
    use HasFactory;

    protected $table = 'paket_aktivitas';
    
    protected $guarded = ['id'];

    protected $casts = [
        'media' => 'array',
    ];
}