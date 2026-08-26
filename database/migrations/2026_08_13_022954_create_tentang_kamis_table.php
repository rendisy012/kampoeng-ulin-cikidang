<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tentang_kamis', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('gambar_utama')->nullable();
            $table->string('gambar_suasana')->nullable();
            $table->string('gambar_fasilitas')->nullable();
            $table->string('poin1_judul')->default('Zona Terpadu');
            $table->text('poin1_desc')->nullable();
            $table->string('poin2_judul')->default('Akses Mudah');
            $table->text('poin2_desc')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('tentang_kamis');
    }
};