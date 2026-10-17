<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('beritas', function (Blueprint $table) {
            // Cek dulu agar tidak error jika kolomnya sudah terlanjur ada
            if (!Schema::hasColumn('beritas', 'media')) {
                $table->text('media')->nullable()->after('gambar');
            }
        });
    }

    public function down()
    {
        Schema::table('beritas', function (Blueprint $table) {
            // Cek dulu sebelum dihapus saat rollback
            if (Schema::hasColumn('beritas', 'media')) {
                $table->dropColumn('media');
            }
        });
    }
};