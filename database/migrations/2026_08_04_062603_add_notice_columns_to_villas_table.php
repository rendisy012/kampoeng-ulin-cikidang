<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('villas', function (Blueprint $table) {
        $table->boolean('show_notice')->default(false); // Untuk mengaktifkan/menonaktifkan
        $table->text('notice_text')->nullable();        // Untuk isi kata-kata pengumuman
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('villas', function (Blueprint $table) {
            //
        });
    }
};
