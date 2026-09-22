<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VillaReservation extends Model
{
    use HasFactory;

    protected $table = 'villa_reservations'; // Sesuaikan jika nama tabel Anda berbeda

    protected $fillable = [
        'user_id',
        'villa_id',
        'check_in',
        'check_out',
        'nights',
        'total_price',
        'ktp_image',
        'status',
        'pembatalan',
        'notif', 
        'addons', 
        'booking_code', // <-- Wajib ditambahkan di sini agar tidak NULL
    ];

    protected $casts = [
        'addons' => 'array', // Otomatis mengubah format JSON database menjadi array PHP dan sebaliknya
    ];

    // Relasi ke Villa (jika ada)
    public function villa()
    {
        return $this->belongsTo(Villa::class);
    }

    // Relasi ke User (jika ada)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}