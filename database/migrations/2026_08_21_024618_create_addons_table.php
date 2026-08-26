<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('addons', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Contoh: Orgen Tunggal atau Bundling Rafting 5Km
        $table->string('slug'); // Contoh: orgen_tunggal
        $table->decimal('price', 12, 2); // Harga paket
        $table->string('unit')->nullable(); // Satuan (misal: /Orang, /ekor, /Kg)
        $table->text('description')->nullable(); // Deskripsi atau rincian item (ceklist benefit)
        $table->string('badge')->nullable(); // Label badge (misal: ✨ Bundling 5Km)
        $table->string('gradient_color')->nullable(); // Warna gradient CSS card
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addons');
    }
};
