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
    Schema::table('pengembalian', function (Blueprint $table) {
        $table->unsignedBigInteger('confirmed_by')->nullable()->after('catatan');
        $table->foreign('confirmed_by')->references('id')->on('users')->onDelete('set null');
    });
}

public function down()
{
    Schema::table('pengembalian', function (Blueprint $table) {
        $table->dropForeign(['confirmed_by']);
        $table->dropColumn('confirmed_by');
    });
}

};
