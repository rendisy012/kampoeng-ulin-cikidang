<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('villa_reservations', function (Blueprint $table) {
            $table->string('ktp_image')->nullable()->after('total_price');
        });
    }

    public function down()
    {
        Schema::table('villa_reservations', function (Blueprint $table) {
            $table->dropColumn('ktp_image');
        });
    }
};