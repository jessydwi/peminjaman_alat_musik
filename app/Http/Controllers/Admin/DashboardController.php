<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian; // Tambahkan model ini
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Statistik angka dasar
        $totalAlat       = Alat::count();
        $totalPeminjaman = Peminjaman::where('status', 'dipinjam')->count();
        $totalPengguna   = User::count();
        
        // 2. MENGAMBIL TOTAL DENDA (Perbaikan Utama)
        // Mengambil sum denda dari tabel pengembalian
        $totalDenda = Pengembalian::sum('denda');

        // 3. Peminjaman terbaru dengan relasi pengembalian
        // Tambahkan 'pengembalian' agar data denda bisa diakses di View
        $recentLoans = Peminjaman::with(['user', 'alat', 'pengembalian'])
            ->orderByDesc('tanggal_pinjam')
            ->limit(5)
            ->get();

        // 4. Statistik peminjaman per bulan (PostgreSQL)
        $peminjamanPerBulan = Peminjaman::selectRaw(
                'EXTRACT(MONTH FROM tanggal_pinjam)::int as bulan, COUNT(*) as total'
            )
            ->whereYear('tanggal_pinjam', date('Y'))
            ->groupByRaw('EXTRACT(MONTH FROM tanggal_pinjam)')
            ->orderByRaw('EXTRACT(MONTH FROM tanggal_pinjam)')
            ->pluck('total', 'bulan')
            ->toArray();

        // 5. Statistik DENDA per bulan (Untuk Grafik Baru)
        $dendaPerBulan = Pengembalian::selectRaw(
                'EXTRACT(MONTH FROM tanggal_dikembalikan)::int as bulan, SUM(denda) as total'
            )
            ->whereYear('tanggal_dikembalikan', date('Y'))
            ->groupByRaw('EXTRACT(MONTH FROM tanggal_dikembalikan)')
            ->orderByRaw('EXTRACT(MONTH FROM tanggal_dikembalikan)')
            ->pluck('total', 'bulan')
            ->toArray();

        // 6. Distribusi status
        $statusDistribusi = Peminjaman::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('admin.dashboard', compact(
            'totalAlat',
            'totalPeminjaman',
            'totalPengguna',
            'totalDenda',         // Kirim ke view
            'recentLoans',
            'peminjamanPerBulan',
            'dendaPerBulan',       // Kirim ke view
            'statusDistribusi'
        ));
    }
}