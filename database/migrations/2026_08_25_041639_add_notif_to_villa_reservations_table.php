<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::table('villa_reservations', function (Blueprint $table) {
        $table->tinyInteger('notif')->default(0)->after('status'); // Atau sesuaikan posisinya
    });
}

public function down(): void
{
    Schema::table('villa_reservations', function (Blueprint $table) {
        $table->dropColumn('notif');
    });
}
};
