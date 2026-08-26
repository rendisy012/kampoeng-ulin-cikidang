<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resto_menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resto_category_id')->constrained('resto_categories')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->string('image')->nullable();
            $table->boolean('is_available')->default(true);
            $table->boolean('is_new')->default(false); // Label Varian Baru
            $table->boolean('is_promo')->default(false); // Label Promo Spesial
            $table->decimal('promo_price', 12, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resto_menus');
    }
};