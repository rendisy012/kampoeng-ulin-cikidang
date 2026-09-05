<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('reservation_id'); // atau sesuaikan jika tabel reservasi bernama reservasi_villas
            $table->unsignedBigInteger('villa_id');
            $table->unsignedTinyInteger('rating'); // Menyimpan angka 1 sampai 5
            $table->text('comment'); // Menyimpan teks ulasan/komentar
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};