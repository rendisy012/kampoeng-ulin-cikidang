<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RestoCategory;
use App\Models\RestoMenu;
use App\Models\PromoBanner;

class RestoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Banner Promo & Iklan
        PromoBanner::create([
            'title' => 'PROMO SPESIAL PAKET LIWETAN',
            'subtitle' => 'Diskon 20% untuk porsi 4 orang plus Es Teh Manis Gratis!',
            'image' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=1200&auto=format&fit=crop',
            'is_active' => true
        ]);

        PromoBanner::create([
            'title' => 'VARIAN BARU: Kopi Gula Aren Kampoeng',
            'subtitle' => 'Rasakan sensasi biji kopi lokal pilihan dipadu gula aren alami Cikidang.',
            'image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=1200&auto=format&fit=crop',
            'is_active' => true
        ]);

        // 2. Kategori
        $catMakanan = RestoCategory::create(['name' => 'Makanan Utama', 'slug' => 'makanan-utama']);
        $catMinuman = RestoCategory::create(['name' => 'Minuman', 'slug' => 'minuman']);
        $catCemilan = RestoCategory::create(['name' => 'Cemilan', 'slug' => 'cemilan']);

        // 3. Menu Makanan
        RestoMenu::create([
            'resto_category_id' => $catMakanan->id,
            'name' => 'Nasi Timbel Komplit Cikidang',
            'description' => 'Nasi timbel wangi, ayam goreng lengkuas, tahu, tempe, sambal terasi, dan lalapan segar.',
            'price' => 38000,
            'image' => 'https://images.unsplash.com/photo-1626777552726-4a6b54c97e46?w=500&auto=format&fit=crop',
            'is_available' => true,
            'is_new' => false,
            'is_promo' => false
        ]);

        RestoMenu::create([
            'resto_category_id' => $catMakanan->id,
            'name' => 'Gurame Bakar Madu (Varian Baru)',
            'description' => 'Ikan gurame segar dibakar dengan racikan bumbu rempah dan olesan madu murni.',
            'price' => 85000,
            'promo_price' => 72000,
            'image' => 'https://images.unsplash.com/photo-1534422298391-e4f8c172dddb?w=500&auto=format&fit=crop',
            'is_available' => true,
            'is_new' => true,
            'is_promo' => true
        ]);

        // 4. Menu Minuman
        RestoMenu::create([
            'resto_category_id' => $catMinuman->id,
            'name' => 'Es Kelapa Muda Jeruk',
            'description' => 'Kelapa muda segar dipadu perasan jeruk asli yang menyegarkan.',
            'price' => 18000,
            'image' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=500&auto=format&fit=crop',
            'is_available' => true,
            'is_new' => false,
            'is_promo' => false
        ]);

        RestoMenu::create([
            'resto_category_id' => $catMinuman->id,
            'name' => 'Kopi Tubruk Cikidang',
            'description' => 'Kopi hitam lokal Cikidang dengan aroma khas dan cita rasa mantap.',
            'price' => 15000,
            'image' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=500&auto=format&fit=crop',
            'is_available' => true,
            'is_new' => true,
            'is_promo' => false
        ]);
    }
}