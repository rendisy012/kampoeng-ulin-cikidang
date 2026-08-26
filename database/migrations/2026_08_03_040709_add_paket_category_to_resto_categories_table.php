<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Menggunakan updateOrInsert agar aman dari error duplikasi entri
        DB::table('resto_categories')->updateOrInsert(
            ['slug' => 'paket'], // Kunci pencarian unik
            [
                'name' => 'Paket',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Menghapus data kategori 'Paket' jika migration di-rollback
        DB::table('resto_categories')->where('slug', 'paket')->delete();
    }
};