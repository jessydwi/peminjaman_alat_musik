<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'id_user',
        'id_alat',
        'jumlah',

        // data pemilik
        'nama_pemilik',
        'telepon_pemilik',
        'email_pemilik',
        'alamat',

        // waktu
        'tanggal_pinjam',
        'tanggal_kembali',
        'jam_pinjam',
        'jam_kembali',

        // status & biaya
        'status',
        'biaya_pinjam',

        // pengembalian
        'kondisi_barang',
        'jenis_denda',
        'status_denda',
        'nominal_denda',
        'denda',
        'catatan',
        'catatan_petugas',
        'confirmed_by',
        'jam_kembali_baru', 
        'alasan_perpanjang',
        'tanggal_kembali_baru',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
        // gunakan string atau datetime sesuai kebutuhan
        'jam_pinjam' => 'string',
        'jam_kembali' => 'string',
        'jam_kembali_baru' => 'string',
        'denda' => 'integer',
        'nominal_denda' => 'integer',
        'biaya_pinjam' => 'integer',
    ];

    // ================= RELATION =================

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function alat()
    {
        return $this->belongsTo(Alat::class, 'id_alat');
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'id_peminjaman');
    }

    public function items()
    {
        return $this->hasMany(AlatItem::class, 'peminjaman_id', 'id');
    }

    public function confirmedBy()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}
