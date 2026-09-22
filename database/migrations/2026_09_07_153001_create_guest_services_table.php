<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guest_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('message');                  // Pesan / kendala dari tamu
            $table->text('admin_reply')->nullable();  // Balasan dari admin pusat
            $table->string('status')->default('pending'); // pending / resolved
            $table->timestamp('admin_replied_at')->nullable(); // Waktu admin membalas
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_services');
    }
};
