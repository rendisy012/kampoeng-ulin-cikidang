<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('paket_aktivitas', function (Blueprint $table) {
            if (!Schema::hasColumn('paket_aktivitas', 'media')) {
                $table->text('media')->nullable()->after('gambar');
            }
        });
    }

    public function down()
    {
        Schema::table('paket_aktivitas', function (Blueprint $table) {
            if (Schema::hasColumn('paket_aktivitas', 'media')) {
                $table->dropColumn('media');
            }
        });
    }
};