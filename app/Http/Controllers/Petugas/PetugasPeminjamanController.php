<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\AlatItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PetugasPeminjamanController extends Controller
{
    /**
     * Menampilkan daftar peminjaman dengan filter search, status, dan tanggal.
     */
    public function index(Request $request)
    {
        $query = Peminjaman::with(['alat', 'user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_pemilik', 'like', "%$search%")
                    ->orWhereHas('alat', function ($qAlat) use ($search) {
                        $qAlat->where('nama_alat', 'like', "%$search%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_pinjam', [$request->start_date, $request->end_date]);
        }

        $peminjaman = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('petugas.peminjaman.index', compact('peminjaman'));
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with(['alat', 'items', 'user', 'confirmedBy'])->findOrFail($id);
        return view('petugas.peminjaman.show', compact('peminjaman'));
    }

    /**
     * Menangani konfirmasi pinjam, tolak, instruksi kembali, dan pengembalian final.
     */
    public function konfirmasi(Request $request, $id)
    {
        $request->validate([
            'action'            => 'required|in:approve,reject,return,update_instruction',
            'catatan_petugas'   => 'nullable|string|max:255',
            'kondisi_item'      => 'nullable|array', 
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $peminjaman = Peminjaman::with(['alat', 'items'])->lockForUpdate()->findOrFail($id);

                // --- 1. LOGIKA APPROVE (SETUJUI PINJAM) ---
                if ($request->action === 'approve') {
                    if ($peminjaman->status !== 'menunggu') throw new \Exception('Hanya status menunggu yang bisa disetujui.');

                    $items = AlatItem::where('peminjaman_id', $peminjaman->id)->get();
                    if ($items->count() < $peminjaman->jumlah) {
                        throw new \Exception('Unit fisik belum dikaitkan dengan transaksi ini.');
                    }

                    // PERBAIKAN: Update status unit fisik
                    AlatItem::where('peminjaman_id', $peminjaman->id)->update(['status' => 'dipinjam']);
                    
                    // PERBAIKAN: Kurangi stok di tabel Alat agar sinkron dengan Katalog
                    $peminjaman->alat->decrement('stok', $peminjaman->jumlah);

                    $peminjaman->update([
                        'status'          => 'dipinjam',
                        'catatan_petugas' => $request->catatan_petugas,
                        'confirmed_by'    => Auth::id(),
                    ]);
                }

                // --- 2. LOGIKA REJECT (TOLAK) ---
                elseif ($request->action === 'reject') {
                    if ($peminjaman->status !== 'menunggu') throw new \Exception('Status sudah diproses sebelumnya.');

                    // Jika ditolak, unit dikembalikan ke 'tersedia' dan stok ditambah balik
                    AlatItem::where('peminjaman_id', $peminjaman->id)->update([
                        'status'        => 'tersedia',
                        'peminjaman_id' => null
                    ]);
                    
                    $peminjaman->alat->increment('stok', $peminjaman->jumlah);

                    $peminjaman->update([
                        'status'          => 'ditolak',
                        'catatan_petugas' => $request->catatan_petugas,
                        'confirmed_by'    => Auth::id(),
                    ]);
                }

                // --- 3. LOGIKA UPDATE INSTRUCTION (JANJI TEMU) ---
                elseif ($request->action === 'update_instruction') {
                    if (!in_array($peminjaman->status, ['dipinjam', 'proses_kembali'])) {
                        throw new \Exception('Alat harus dalam status dipinjam untuk proses kembali.');
                    }

                    $peminjaman->update([
                        'status'          => 'proses_kembali',
                        'catatan_petugas' => $request->catatan_petugas ?? 'Silakan datang ke kantor untuk pengembalian barang.',
                    ]);
                }

                // --- 4. LOGIKA RETURN (CEK FISIK FINAL) ---
                elseif ($request->action === 'return') {
                    if ($peminjaman->status !== 'proses_kembali') {
                        throw new \Exception('Harap berikan instruksi janji temu terlebih dahulu.');
                    }

                    if ($request->has('kondisi_item')) {
                        foreach ($request->kondisi_item as $itemId => $kondisi) {
                            AlatItem::where('id', $itemId)->update(['kondisi' => $kondisi]);
                        }
                    }

                    // PERBAIKAN: Lepaskan unit fisik & Tambahkan kembali stok di tabel Alat
                    AlatItem::where('peminjaman_id', $peminjaman->id)->update([
                        'status'        => 'tersedia',
                        'peminjaman_id' => null
                    ]);
                    
                    $peminjaman->alat->increment('stok', $peminjaman->jumlah);

                    $peminjaman->update([
                        'status'          => 'dikembalikan',
                        'status_denda'    => ($peminjaman->denda > 0) ? 'belum_bayar' : 'lunas',
                        'catatan_petugas' => $request->catatan_petugas,
                        'confirmed_by'    => Auth::id(),
                    ]);
                }
            });

            return redirect()->route('petugas.peminjaman.index')->with('success', 'Transaksi berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function setujuiPerpanjangan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'tanggal_kembali'      => $peminjaman->tanggal_kembali_baru,
            'jam_kembali'          => $peminjaman->jam_kembali_baru,
            'status'               => 'dipinjam',
            'tanggal_kembali_baru' => null,
            'jam_kembali_baru'     => null,
            'catatan_petugas'      => 'Perpanjangan disetujui oleh ' . Auth::user()->name
        ]);
        return redirect()->back()->with('success', 'Perpanjangan waktu berhasil disetujui.');
    }

    public function tolakPerpanjangan(Request $request, $id)
    {
        $request->validate(['catatan_petugas' => 'nullable|string|max:255']);
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'status'               => 'dipinjam', 
            'tanggal_kembali_baru' => null,
            'jam_kembali_baru'     => null,
            'catatan_petugas'      => $request->catatan_petugas ?? 'Permintaan perpanjangan ditolak oleh petugas.'
        ]);
        return redirect()->back()->with('success', 'Permintaan perpanjangan telah ditolak.');
    }

    public function cetakPeminjaman($id)
    {
        $peminjaman = \App\Models\Peminjaman::with(['alat', 'items', 'user'])->findOrFail($id);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('petugas.peminjaman.pdf_peminjaman', compact('peminjaman'))
                   ->setPaper('a4', 'portrait');
        return $pdf->stream('Bukti-Pinjam-' . $peminjaman->id . '.pdf');
    }

    public function cetakPengembalian($id)
    {
        $peminjaman = \App\Models\Peminjaman::with(['alat', 'items', 'user'])->findOrFail($id);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('petugas.peminjaman.pdf_pengembalian', compact('peminjaman'))
                    ->setPaper('a4', 'portrait');
        return $pdf->stream('Bukti-Kembali-' . $peminjaman->id . '.pdf');
    }
}