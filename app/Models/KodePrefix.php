<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KodePrefix extends Model
{
    use HasFactory;

    protected $table = 'kode_prefix'; // nama tabel di database
    protected $fillable = [
        'prefix',
    ];

    /**
     * Relasi ke kategori
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
