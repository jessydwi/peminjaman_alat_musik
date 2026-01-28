<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class PeminjamDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Ambil data peminjaman milik user yang login
        // Pastikan nama kolom foreign key benar (id_user atau user_id)
        $peminjaman = Peminjaman::with('alat')
            ->where('id_user', $userId) 
            ->orderBy('created_at', 'desc')
            ->get();

        /**
         * RINGKASAN STATISTIK
         * Menggunakan koleksi ($peminjaman) agar tidak banyak query ke DB
         */
        $totalPeminjaman = $peminjaman->count();
        $dipinjam        = $peminjaman->where('status', 'dipinjam')->count();
        
        // Sesuaikan 'selesai' atau 'dikembalikan' sesuai database Anda
        $selesai         = $peminjaman->whereIn('status', ['selesai', 'dikembalikan'])->count();
        
        // Menambahkan perhitungan denda khusus user ini
        $totalDenda      = $peminjaman->sum('denda');

        return view('peminjam.dashboard', compact(
            'peminjaman',
            'totalPeminjaman',
            'dipinjam',
            'selesai',
            'totalDenda'
        ));
    }
}