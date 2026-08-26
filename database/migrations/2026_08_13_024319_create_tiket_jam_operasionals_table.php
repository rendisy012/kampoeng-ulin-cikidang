<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tiket_jam_operasionals', function (Blueprint $table) {
            $table->id();
            $table->string('judul_tiket')->default('Tiket Masuk Umum');
            $table->string('sub_judul')->default('Akses Surga Pegunungan');
            $table->decimal('harga_tiket', 10, 0)->default(15000);
            $table->string('label_gratis')->default('Gratis untuk Tamu Villa');
            $table->string('jam_buka')->default('07.00');
            $table->string('jam_tutup')->default('18.00');
            $table->string('keterangan_hari')->default('Setiap hari termasuk hari libur');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('tiket_jam_operasionals');
    }
};