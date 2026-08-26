<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestoSetting extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'banners' => 'array',
    ];
}