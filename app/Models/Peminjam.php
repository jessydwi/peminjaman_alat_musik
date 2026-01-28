<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjam extends Model
{
    use HasFactory;

    // Nama tabel (WAJIB karena bukan plural default Laravel)
    protected $table = 'peminjam';

    // Kolom yang boleh diisi (mass assignment)
    protected $fillable = [
        'user_id',
        'alamat',
        'no_hp',
    ];

    /**
     * Relasi ke User
     * 1 Peminjam dimiliki oleh 1 User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
