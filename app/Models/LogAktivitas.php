<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    use HasFactory;

    protected $table = 'log_aktivitas';
    
    // Matikan timestamps jika tabel Anda tidak punya created_at & updated_at
    public $timestamps = false; 

    protected $fillable = [
        'id_user',
        'aktivitas',
        'waktu'
    ];

    // Pastikan casting waktu agar Carbon bisa membacanya dengan benar
    protected $casts = [
        'waktu' => 'datetime',
    ];

    public function user()
    {
        // Relasi sudah benar menggunakan 'id_user' sebagai foreign key
        return $this->belongsTo(User::class, 'id_user');
    }
}