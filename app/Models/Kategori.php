<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    // Nama tabel (karena bukan "kategoris")
    protected $table = 'kategori';

    // Field yang boleh diisi
    protected $fillable = [
        'nama_kategori',
    ];

    /**
     * Relasi:
     * Satu kategori memiliki banyak alat
     */
    public function alat()
    {
        return $this->hasMany(Alat::class, 'id_kategori');
    }

    public function kodePrefix() 
    {
         return $this->hasOne(KodePrefix::class, 'kategori_id'); 
         }
}
