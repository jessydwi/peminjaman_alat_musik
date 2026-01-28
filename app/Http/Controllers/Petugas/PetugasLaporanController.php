<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Exports\LaporanExport; // Nanti kita buat class ini
use Maatwebsite\Excel\Facades\Excel;

class PetugasLaporanController extends Controller
{
    /**
     * Tampilkan laporan di web
     */

public function index(Request $request)
{
    // 1. Ambil input dari filter di Blade
    $search = $request->input('search');
    $startDate = $request->input('start_date');
    $endDate = $request->input('end_date');
    $status = $request->input('status');

    // 2. Query untuk Peminjaman
    $peminjamanQuery = Peminjaman::with(['alat', 'user', 'items']);

    // 3. Query untuk Pengembalian
    $pengembalianQuery = Pengembalian::with([
        'peminjaman.alat',
        'peminjaman.items',
        'peminjaman.user',
        'confirmedBy'
    ]);

    // --- LOGIKA FILTER PEMINJAMAN ---
    if ($search) {
        $peminjamanQuery->where(function($q) use ($search) {
            $q->where('nama_pemilik', 'like', "%$search%")
              ->orWhereHas('alat', fn($query) => $query->where('nama_alat', 'like', "%$search%"));
        });
    }

    if ($startDate && $endDate) {
        $peminjamanQuery->whereBetween('tanggal_pinjam', [$startDate, $endDate]);
    }

    if ($status) {
        $peminjamanQuery->where('status', $status);
    }

    // --- LOGIKA FILTER PENGEMBALIAN ---
    if ($search) {
        $pengembalianQuery->whereHas('peminjaman', function($q) use ($search) {
            $q->where('nama_pemilik', 'like', "%$search%")
              ->orWhereHas('alat', fn($query) => $query->where('nama_alat', 'like', "%$search%"));
        });
    }

    if ($startDate && $endDate) {
        // Filter pengembalian berdasarkan tanggal transaksi pengembaliannya
        $pengembalianQuery->whereBetween('tanggal_dikembalikan', [$startDate, $endDate]);
    }

    // 4. Eksekusi Query
    $peminjaman = $peminjamanQuery->orderByDesc('id')->get();
    $pengembalian = $pengembalianQuery->orderByDesc('id')->get();

    // 5. Kirim ke View
    return view('petugas.laporan.index', compact('peminjaman', 'pengembalian'));
}

    /**
     * Cetak laporan peminjaman ke PDF
     */
    public function peminjamanPdf()
    {
        $peminjaman = Peminjaman::with(['alat', 'user', 'items'])
            ->orderByDesc('id')
            ->get();

        $pdf = Pdf::loadView('petugas.laporan.peminjaman_pdf', compact('peminjaman'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-peminjaman.pdf');
    }

    /**
     * Cetak laporan pengembalian ke PDF
     */
    public function pengembalianPdf()
    {
        $pengembalian = Pengembalian::with([
                'peminjaman.alat',
                'peminjaman.items',
                'peminjaman.user',
                'confirmedBy'
            ])
            ->orderByDesc('id')
            ->get();

        $pdf = Pdf::loadView('petugas.laporan.pengembalian_pdf', compact('pengembalian'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-pengembalian.pdf');
    }
    public function exportExcel(Request $request)
{
    $filters = [
        'search'     => $request->search,
        'start_date' => $request->start_date,
        'end_date'   => $request->end_date,
        'status'     => $request->status,
        'type'       => $request->type // 'peminjaman' atau 'pengembalian'
    ];

    $fileName = 'Laporan_' . $request->type . '_' . now()->format('Y-m-d') . '.xlsx';

    return Excel::download(new LaporanExport($filters), $fileName);
}
}
