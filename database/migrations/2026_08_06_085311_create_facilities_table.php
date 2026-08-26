<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('facilities', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Nama fasilitas (Contoh: Pantry Lengkap)
        $table->string('badge'); // Label atas (Contoh: Area Dapur Bersama)
        $table->text('description')->nullable(); // Deskripsi singkat
        $table->string('image'); // Path foto fasilitas
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};
