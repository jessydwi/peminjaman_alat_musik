<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
// use App\Models\Pengembalian; // Buka comment ini jika denda ada di tabel pengembalian
use Carbon\Carbon;

class PetugasDashboardController extends Controller
{
    public function index()
    {
        // 1. Statistik Dasar
        $totalPeminjaman = Peminjaman::count();
        $dipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $selesai  = Peminjaman::where('status', 'dikembalikan')->count();

        // 2. Peminjaman Terlambat
        $terlambat = Peminjaman::where('status', 'dipinjam')
            ->whereDate('tanggal_kembali', '<', Carbon::today())
            ->count();

        // 3. MENGHITUNG TOTAL PENDAPATAN DENDA
        // Asumsi 1: Denda ada di kolom 'denda' pada tabel peminjaman
        $totalDenda = Peminjaman::sum('denda');

        // Asumsi 2: Jika denda ada di tabel pengembalian, gunakan ini:
        // $totalDenda = \App\Models\Pengembalian::sum('denda');

        // 4. Data Peminjaman Terbaru
        $peminjamanTerbaru = Peminjaman::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // 5. Data Chart (Opsional: Mengambil data 7 hari terakhir agar grafik tidak dummy)
        // Anda bisa mengolah data chart di sini jika ingin dinamis

        return view('petugas.dashboard', compact(
            'totalPeminjaman',
            'dipinjam',
            'selesai',
            'terlambat',
            'totalDenda', // Kirim variabel denda ke view
            'peminjamanTerbaru'
        ));
    }
}