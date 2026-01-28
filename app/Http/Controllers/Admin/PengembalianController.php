<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        // 1. Inisialisasi Query dengan Eager Loading
        $query = Pengembalian::with(['peminjaman.user', 'peminjaman.alat']);

        // 2. Filter Pencarian (Nama Peminjam atau Nama Alat)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('peminjaman.user', function($userQuery) use ($search) {
                    $userQuery->where('name', 'like', '%' . $search . '%');
                })
                ->orWhereHas('peminjaman.alat', function($alatQuery) use ($search) {
                    $alatQuery->where('nama_alat', 'like', '%' . $search . '%');
                })
                ->orWhere('id', 'like', '%' . $search . '%');
            });
        }

        // 3. Filter Rentang Tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereDate('tanggal_dikembalikan', '>=', $request->start_date)
                  ->whereDate('tanggal_dikembalikan', '<=', $request->end_date);
        }

        // 4. Eksekusi Query
        $pengembalian = $query->latest()->get();

        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    public function create()
    {
        $peminjaman = Peminjaman::with(['user', 'alat'])
            ->where('status', 'dipinjam')
            ->get();

        return view('admin.pengembalian.create', compact('peminjaman'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_peminjaman'        => 'required|exists:peminjaman,id',
            'tanggal_pengembalian' => 'required|date',
            'kondisi_barang'       => 'nullable|string|max:255',
            'jenis_denda'          => 'nullable|string|max:50',
            'catatan_petugas'      => 'nullable|string',
            'status_pembayaran'    => 'nullable|string|in:lunas,belum_dibayar', // Validasi status denda
        ]);

        $peminjaman = Peminjaman::findOrFail($request->id_peminjaman);

        try {
            DB::transaction(function () use ($request, $peminjaman) {
                $jenisDenda = $request->jenis_denda === 'Tidak Ada' ? 'tidak_ada' : $request->jenis_denda;

                // Hitung denda keterlambatan
                $denda = 0;
                $tarif = 10000;
                if ($peminjaman->tanggal_kembali) {
                    $dueDate = Carbon::parse($peminjaman->tanggal_kembali);
                    $returnDate = Carbon::parse($request->tanggal_pengembalian);
                    if ($returnDate->gt($dueDate)) {
                        $telat = $returnDate->diffInDays($dueDate);
                        $denda = $telat * $tarif;
                    }
                }

                // Update Stok Alat & Status (Kembali Tersedia)
                $alat = $peminjaman->alat;
                if ($alat) {
                    $alat->increment('jumlah', $peminjaman->jumlah);
                    // Update status alat jika perlu
                }

                // Simpan ke tabel Pengembalian
                Pengembalian::create([
                    'id_peminjaman'        => $peminjaman->id,
                    'tanggal_dikembalikan' => $request->tanggal_pengembalian,
                    'kondisi_barang'       => $request->kondisi_barang,
                    'jenis_denda'          => $jenisDenda,
                    'denda'                => $denda,
                    'status_pembayaran'    => $request->status_pembayaran ?? ($denda > 0 ? 'belum_dibayar' : 'lunas'),
                    'catatan'              => $request->catatan_petugas,
                ]);

                // Update tabel Peminjaman
                $peminjaman->update([
                    'status'          => 'dikembalikan',
                    'tanggal_kembali' => $request->tanggal_pengembalian,
                    'jam_kembali'     => now()->format('H:i'),
                    'kondisi_barang'  => $request->kondisi_barang,
                    'jenis_denda'     => $jenisDenda,
                    'denda'           => $denda,
                    'catatan_petugas' => $request->catatan_petugas,
                ]);
            });

            return redirect()->route('admin.pengembalian.index')->with('success', 'Pengembalian berhasil diproses.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $pengembalian = Pengembalian::with(['peminjaman.user', 'peminjaman.alat'])->findOrFail($id);
        return view('admin.pengembalian.show', compact('pengembalian'));
    }

    public function edit($id)
    {
        $pengembalian = Pengembalian::with(['peminjaman.user', 'peminjaman.alat'])->findOrFail($id);
        return view('admin.pengembalian.edit', compact('pengembalian'));
    }

    public function update(Request $request, $id)
    {
        $pengembalian = Pengembalian::findOrFail($id);

        $request->validate([
            'tanggal_pengembalian' => 'required|date',
            'kondisi_barang'       => 'nullable|string|max:255',
            'jenis_denda'          => 'nullable|string|max:50',
            'catatan_petugas'      => 'nullable|string',
            'status_pembayaran'    => 'nullable|string|in:lunas,belum_dibayar',
        ]);

        try {
            DB::transaction(function () use ($request, $pengembalian) {
                $peminjaman = $pengembalian->peminjaman;
                $jenisDenda = $request->jenis_denda === 'Tidak Ada' ? 'tidak_ada' : $request->jenis_denda;

                $denda = 0;
                $tarif = 10000;
                // Pastikan menggunakan tanggal kembali asli dari data peminjaman untuk hitung denda
                $dueDate = Carbon::parse($peminjaman->getOriginal('tanggal_kembali')); 
                $returnDate = Carbon::parse($request->tanggal_pengembalian);
                
                if ($returnDate->gt($dueDate)) {
                    $telat = $returnDate->diffInDays($dueDate);
                    $denda = $telat * $tarif;
                }

                $pengembalian->update([
                    'tanggal_dikembalikan' => $request->tanggal_pengembalian,
                    'kondisi_barang'       => $request->kondisi_barang,
                    'jenis_denda'          => $jenisDenda,
                    'denda'                => $denda,
                    'status_pembayaran'    => $request->status_pembayaran ?? ($denda > 0 ? 'belum_dibayar' : 'lunas'),
                    'catatan'              => $request->catatan_petugas,
                ]);

                $peminjaman->update([
                    'tanggal_kembali' => $request->tanggal_pengembalian,
                    'kondisi_barang'  => $request->kondisi_barang,
                    'jenis_denda'     => $jenisDenda,
                    'denda'           => $denda,
                    'catatan_petugas' => $request->catatan_petugas,
                ]);
            });

            return redirect()->route('admin.pengembalian.index')->with('success', 'Data pengembalian berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        
        // Opsional: Jika data dihapus, apakah stok harus dikurangi kembali? 
        // Biasanya data Log tidak merubah stok saat dihapus untuk keamanan audit.
        
        $pengembalian->delete();
        return redirect()->route('admin.pengembalian.index')->with('success', 'Data berhasil dihapus.');
    }
}