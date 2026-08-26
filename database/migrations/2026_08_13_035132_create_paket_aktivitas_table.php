<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('paket_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_aktivitas');
            $table->text('deskripsi')->nullable();
            $table->string('gambar');
            $table->string('badge')->nullable(); // Contoh: "Populer"
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('paket_aktivitas');
    }
};
