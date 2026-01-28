<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlatItem extends Model
{
    protected $table = 'alat_items';

    protected $fillable = ['alat_id','kode_barang','peminjaman_id','status'];

    public function alat()
    {
        return $this->belongsTo(Alat::class, 'alat_id');
    }

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }
}
