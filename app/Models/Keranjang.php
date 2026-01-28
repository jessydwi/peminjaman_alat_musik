<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Keranjang extends Model
{
    use HasFactory;

    protected $table = 'keranjang';
    protected $fillable = ['id_alat', 'jumlah', 'id_user'];

    public function alat()
    {
        return $this->belongsTo(Alat::class, 'id_alat');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
