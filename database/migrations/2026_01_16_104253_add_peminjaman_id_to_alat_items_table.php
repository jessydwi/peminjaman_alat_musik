<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('alat_items', function (Blueprint $table) {
            $table->unsignedBigInteger('peminjaman_id')->nullable()->after('alat_id');
            $table->foreign('peminjaman_id')
                  ->references('id')->on('peminjaman')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('alat_items', function (Blueprint $table) {
            $table->dropForeign(['peminjaman_id']);
            $table->dropColumn('peminjaman_id');
        });
    }
};
