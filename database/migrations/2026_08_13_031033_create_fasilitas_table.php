<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_fasilitas');
            $table->text('deskripsi')->nullable();
            $table->string('gambar');
            $table->string('kategori')->default('standar'); // Bisa untuk menandai 'unggulan' atau grid besar/kecil
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('fasilitas');
    }
};