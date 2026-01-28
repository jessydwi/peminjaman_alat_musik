<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Hapus constraint lama
        DB::statement("ALTER TABLE alat_items DROP CONSTRAINT alat_items_status_check");

        // Tambah constraint baru dengan 'dipesan'
        DB::statement("ALTER TABLE alat_items ADD CONSTRAINT alat_items_status_check 
            CHECK (status IN ('tersedia','dipinjam','rusak','dipesan'))");
    }

    public function down(): void
    {
        // Rollback ke constraint lama
        DB::statement("ALTER TABLE alat_items DROP CONSTRAINT alat_items_status_check");

        DB::statement("ALTER TABLE alat_items ADD CONSTRAINT alat_items_status_check 
            CHECK (status IN ('tersedia','dipinjam','rusak'))");
    }
};
