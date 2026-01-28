<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function aktivitas(Request $request)
    {
        $startDate = $request->start_date;
        $endDate   = $request->end_date;

        // Inisialisasi Query dengan Eager Loading
        $queryLogs         = LogAktivitas::with('user');
        $queryPeminjaman   = Peminjaman::with(['user','alat']);
        $queryPengembalian = Pengembalian::with(['peminjaman.user','peminjaman.alat']);

        // Filter Tanggal
        if ($startDate && $endDate) {
            try {
                $start = Carbon::parse($startDate)->startOfDay();
                $end   = Carbon::parse($endDate)->endOfDay();

                $queryLogs->whereBetween('waktu', [$start, $end]);
                $queryPeminjaman->whereBetween('tanggal_pinjam', [$start, $end]);
                $queryPengembalian->whereBetween('tanggal_dikembalikan', [$start, $end]);
            } catch (\Exception $e) {
                // Tanggal tidak valid, filter diabaikan
            }
        }

        /**
         * PERBAIKAN LOG AKSES
         * Menggunakan kolom 'aktivitas' sesuai struktur DB PostgreSQL Anda
         * Menggunakan 'ilike' agar 'Login' atau 'login' tetap terbaca
         */
        // Di dalam LaporanController.php bagian aktivitas()

        $usersLogin = LogAktivitas::with('user')
            ->where('aktivitas', 'ilike', '%login%') // Gunakan % di awal dan akhir
            ->orderByDesc('waktu')
            ->get();

        $usersLogout = LogAktivitas::with('user')
            ->where('aktivitas', 'ilike', '%logout%')
            ->orderByDesc('waktu')
            ->get();

        $usersRegister = LogAktivitas::where('aktivitas', 'User Registrasi Baru')
            ->with('user')
            ->latest('waktu')
            ->take(10)
            ->get();

        // Data Transaksi Lainnya
        $peminjaman    = $queryPeminjaman->orderByDesc('tanggal_pinjam')->get();
        $pengembalian  = $queryPengembalian->orderByDesc('tanggal_dikembalikan')->get();

        // Peminjaman Aktif (Status saat ini)
        $peminjamanAktif = Peminjaman::with(['user','alat'])
            ->where('status', 'dipinjam')
            ->orderByDesc('tanggal_pinjam')
            ->get();

        return view('admin.laporan.aktivitas', compact(
            'usersLogin',
            'usersLogout',
            'usersRegister',
            'peminjamanAktif',
            'peminjaman',
            'pengembalian',
            'startDate',
            'endDate'
        ));
    }
}