<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    use HasFactory;

    // Nama tabel (karena bukan "alats")
    protected $table = 'alat';

    // Field yang boleh diisi (mass assignment)
    protected $fillable = [
        'nama_alat',
        'deskripsi',
        'stok',
        'harga',
        'status',
        'gambar',
        'lokasi',
        'id_kategori',
        'prefix',
        'kode_barang',
    ];


    /**
     * Relasi ke kategori
     * Satu alat dimiliki satu kategori
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function peminjaman() 
    { 
        return $this->hasMany(Peminjaman::class, 'id_alat');
    }
    public function items()
{
    return $this->hasMany(AlatItem::class, 'alat_id');
}

}
