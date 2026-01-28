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
    Schema::table('peminjaman', function (Blueprint $table) {
        $table->time('jam_kembali_baru')->nullable()->after('jam_kembali');
        $table->text('alasan_perpanjang')->nullable()->after('jam_kembali_baru');
    });
}

public function down()
{
    Schema::table('peminjaman', function (Blueprint $table) {
        $table->dropColumn(['jam_kembali_baru','alasan_perpanjang']);
    });
}

};
