<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengembalian extends Model
{
    use HasFactory;

    protected $table = 'pengembalian';

    protected $fillable = [
        'id_peminjaman',
        'tanggal_dikembalikan',
        'kondisi_barang',
        'jenis_denda',
        'denda',
        'status_pembayaran',
        'catatan',
        'confirmed_by',
        'foto_bukti_kembali',
        'catatan_petugas',
        'catatan_peminjam',
    ];

    protected $casts = [
        'tanggal_dikembalikan' => 'datetime',
        'denda' => 'integer',
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman');
    }

    public function confirmedBy() { return $this->belongsTo(User::class, 'confirmed_by'); }
}
