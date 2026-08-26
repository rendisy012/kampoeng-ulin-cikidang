<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('villa_reservations', function (Blueprint $table) {
        $table->integer('nights')->default(1)->after('check_out');
    });
}

public function down()
{
    Schema::table('villa_reservations', function (Blueprint $table) {
        $table->dropColumn('nights');
    });
}
};
