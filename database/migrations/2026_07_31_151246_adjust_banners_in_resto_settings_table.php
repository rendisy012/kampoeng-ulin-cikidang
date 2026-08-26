<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resto_settings', function (Blueprint $table) {
            // Daftar kolom lama yang ingin dihapus
            $columns = [
                'banner1_tag', 'banner1_title', 'banner1_desc', 'banner1_badge', 'banner1_image',
                'banner2_tag', 'banner2_title', 'banner2_desc', 'banner2_badge', 'banner2_image'
            ];

            // Hanya hapus jika kolom tersebut benar-benar masih ada di database
            foreach ($columns as $column) {
                if (Schema::hasColumn('resto_settings', $column)) {
                    $table->dropColumn($column);
                }
            }

            // Tambahkan kolom banners jika belum ada
            if (!Schema::hasColumn('resto_settings', 'banners')) {
                $table->json('banners')->nullable()->after('hero_image');
            }
        });
    }

    public function down(): void
    {
        Schema::table('resto_settings', function (Blueprint $table) {
            if (Schema::hasColumn('resto_settings', 'banners')) {
                $table->dropColumn('banners');
            }
        });
    }
};