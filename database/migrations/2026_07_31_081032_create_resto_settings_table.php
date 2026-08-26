<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resto_settings', function (Blueprint $table) {
            $table->id();
            
            // Section 1: Hero Header
            $table->string('hero_title')->default('Hidangan Lezat Menanti Anda');
            $table->text('hero_description')->nullable();
            $table->string('hero_image')->nullable();

            // Section 2: Banner Promo 1
            $table->string('banner1_tag')->default('MOST POPULAR');
            $table->string('banner1_title')->default('Spesial Bestseller Bulan Ini!');
            $table->text('banner1_desc')->nullable();
            $table->string('banner1_badge')->default('Favorit Pengunjung');
            $table->string('banner1_image')->nullable();

            // Section 3: Banner Promo 2
            $table->string('banner2_tag')->default('SPESIAL PROMO');
            $table->string('banner2_title')->default('Paket Berkah Kuliner Keluarga');
            $table->text('banner2_desc')->nullable();
            $table->string('banner2_badge')->default('Promo Spesial');
            $table->string('banner2_image')->nullable();

            // Section 4: Spotlight bawah (Sajikan Spesial)
            $table->string('spotlight_tag')->default('Sajikan Spesial');
            $table->string('spotlight_title')->default('Cemilan Khas & Minuman Segar Alam');
            $table->text('spotlight_description')->nullable();
            $table->string('spotlight_image')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resto_settings');
    }
};