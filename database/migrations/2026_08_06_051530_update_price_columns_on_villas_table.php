<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('villas', function (Blueprint $table) {
            // 1. Ubah nama kolom 'price' menjadi 'weekday_price'
            if (Schema::hasColumn('villas', 'price')) {
                $table->renameColumn('price', 'weekday_price');
            }

            // 2. Tambahkan kolom baru 'weekend_price' jika belum ada
            if (!Schema::hasColumn('villas', 'weekend_price')) {
                $table->decimal('weekend_price', 12, 2)->after('weekday_price')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('villas', function (Blueprint $table) {
            $table->renameColumn('weekday_price', 'price');
            $table->dropColumn('weekend_price');
        });
    }
};