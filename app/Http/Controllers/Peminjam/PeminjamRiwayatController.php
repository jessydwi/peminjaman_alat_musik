<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\AlatItem; // Tambahkan ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PeminjamRiwayatController extends Controller
{
    /**
     * Tampilkan daftar riwayat peminjaman milik user yang login.
     */
    public function index()
    {
        $peminjaman = Peminjaman::with(['alat', 'confirmedBy'])
            ->where('id_user', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('peminjam.riwayat.index', compact('peminjaman'));
    }

    /**
     * Tampilkan detail peminjaman tertentu.
     */
    public function show($id)
    {
        $peminjaman = Peminjaman::with(['alat', 'items', 'confirmedBy'])->findOrFail($id);

        if ($peminjaman->id_user !== Auth::id()) {
            abort(403, 'Anda tidak berhak melihat detail peminjaman ini.');
        }

        return view('peminjam.riwayat.show', compact('peminjaman'));
    }

    /**
     * Proses Pengembalian Barang (Ubah status ke proses_kembali)
     */
    public function kembalikanBarang($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->id_user !== Auth::id()) {
            abort(403);
        }

        if ($peminjaman->status !== 'dipinjam') {
            return redirect()->back()->with('error', 'Status barang tidak dapat dikembalikan.');
        }

        try {
            $peminjaman->update([
                'status' => 'proses_kembali'
            ]);

            return redirect()->back()->with('success', 'Permintaan pengembalian dikirim. Silakan serahkan barang ke petugas.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses pengembalian.');
        }
    }

    /**
     * Ajukan perpanjangan tanggal & jam pinjam.
     */
    public function ajukanPerpanjangan(Request $request, $id)
    {
        $request->validate([
            'tanggal_kembali_baru' => 'required|date|after_or_equal:today',
            'jam_kembali_baru'     => 'required',
            'alasan_perpanjang'    => 'required|string|max:255',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->id_user !== Auth::id()) {
            abort(403);
        }

        if ($peminjaman->status !== 'dipinjam') {
            return redirect()->back()->with('error', 'Hanya barang dengan status DIPINJAM yang bisa diperpanjang.');
        }

        try {
            $peminjaman->update([
                'tanggal_kembali_baru' => $request->tanggal_kembali_baru,
                'jam_kembali_baru'     => $request->jam_kembali_baru,
                'alasan_perpanjang'    => $request->alasan_perpanjang,
                'status'               => 'menunggu_perpanjangan',
            ]);

            return redirect()->route('peminjam.peminjaman.show', $id)
                ->with('success', 'Pengajuan perpanjangan berhasil dikirim.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengajukan perpanjangan.');
        }
    }

    /**
     * Batalkan Peminjaman (SINKRONISASI STOK & UNIT FISIK)
     */
    public function batalkanPeminjaman($id)
    {
        $peminjaman = Peminjaman::with('alat')->findOrFail($id);

        if ($peminjaman->id_user !== Auth::id()) {
            abort(403);
        }

        if ($peminjaman->status !== 'menunggu') {
            return redirect()->back()->with('error', 'Peminjaman sudah diproses admin dan tidak bisa dibatalkan.');
        }

        try {
            DB::transaction(function () use ($peminjaman) {
                // 1. Kembalikan status unit fisik ke 'tersedia' dan lepas peminjaman_id
                AlatItem::where('peminjaman_id', $peminjaman->id)->update([
                    'status'        => 'tersedia',
                    'peminjaman_id' => null
                ]);

                // 2. Tambah kembali stok di tabel induk Alat
                $peminjaman->alat->increment('stok', $peminjaman->jumlah);

                // 3. Update status peminjaman
                $peminjaman->update([
                    'status'          => 'ditolak', 
                    'catatan_petugas' => 'Dibatalkan secara mandiri oleh peminjam.'
                ]);
            });

            return redirect()->route('peminjam.riwayat')->with('success', 'Peminjaman berhasil dibatalkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membatalkan peminjaman.');
        }
    }

    public function cetakPeminjaman($id)
    {
        $peminjaman = Peminjaman::with(['alat', 'user', 'confirmedBy', 'items'])->findOrFail($id);
        
        if ((int)$peminjaman->id_user !== (int)Auth::id()) {
            abort(403, 'Unauthorized Action.');
        }

        $pdf = Pdf::loadView('peminjam.riwayat.peminjaman_pdf', compact('peminjaman'));
        return $pdf->stream('Bukti_Peminjaman_' . $id . '.pdf');
    }

    public function cetakPengembalian($id)
    {
        $peminjaman = Peminjaman::with(['alat', 'user', 'confirmedBy', 'items'])->findOrFail($id);

        if ((int)$peminjaman->id_user !== (int)Auth::id()) {
            abort(403, 'Unauthorized Action.');
        }

        $pdf = Pdf::loadView('peminjam.riwayat.pengembalian_pdf', compact('peminjaman'));
        return $pdf->stream('Bukti_Pengembalian_' . $id . '.pdf');
    }
}