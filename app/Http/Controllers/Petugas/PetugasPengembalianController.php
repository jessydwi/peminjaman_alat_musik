<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\AlatItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PetugasPengembalianController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['alat', 'user', 'items'])
            ->whereIn('status', ['dipinjam', 'proses_kembali'])
            ->orderBy('tanggal_kembali', 'asc')
            ->get();

        return view('petugas.pengembalian.index', compact('peminjaman'));
    }

    public function konfirmasi(Request $request, $id)
    {
        // 1. Validasi Input yang Lebih Ketat
        $request->validate([
            'kondisi_items'         => 'required|array',
            'kondisi_items.*'       => 'required|in:baik,rusak,hilang',
            'jenis_denda'           => 'required_with:denda|in:tidak_ada,keterlambatan,rusak,hilang',
            'denda'                 => 'nullable|numeric|min:0',
            'foto_bukti_kembali'    => 'required_if:jenis_denda,rusak,hilang|image|mimes:jpeg,png,jpg|max:2048',
            'catatan_petugas'       => 'nullable|string|max:1000',
            'status_pembayaran'     => 'nullable|in:lunas',
        ]);

        DB::beginTransaction();

        try {
            // Gunakan lockForUpdate untuk mencegah race condition (peminjaman dikonfirmasi 2x)
            $peminjaman = Peminjaman::with(['alat', 'items'])->lockForUpdate()->findOrFail($id);

            // Cek jika sudah pernah dikembalikan (keamanan tambahan)
            if ($peminjaman->status === 'dikembalikan') {
                throw new \Exception("Transaksi ini sudah dikonfirmasi sebelumnya.");
            }

            $hariIni = Carbon::now('Asia/Jakarta');

            // 2. Proses Foto Bukti
            $pathFoto = null;
            if ($request->hasFile('foto_bukti_kembali')) {
                $file = $request->file('foto_bukti_kembali');
                $namaFile = 'kembali_' . $id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $pathFoto = $file->storeAs('pengembalian', $namaFile, 'public');
            }

            // 3. Update Status Item Fisik (AlatItem)
            $jumlahBaik = 0;
            $adaMasalah = false;
            
            // Ambil ID item yang sah milik peminjaman ini saja
            $validItemIds = $peminjaman->items->pluck('id')->toArray();

            foreach ($request->kondisi_items as $itemId => $kondisi) {
                // Keamanan: Pastikan item yang dikirim benar milik peminjaman ini
                if (!in_array($itemId, $validItemIds)) continue;

                $itemFisik = AlatItem::find($itemId);
                if ($itemFisik) {
                    $statusBaru = ($kondisi === 'baik') ? 'tersedia' : $kondisi;
                    
                    if ($kondisi === 'baik') $jumlahBaik++;
                    if ($kondisi !== 'baik') $adaMasalah = true;

                    $itemFisik->update([
                        'status' => $statusBaru,
                        'peminjaman_id' => null // Lepaskan kaitan peminjaman
                    ]);
                }
            }

            // 4. Hitung Logika Denda
            $nominalDenda = $request->filled('denda') ? (int) $request->denda : 0;
            $statusPembayaran = ($nominalDenda > 0) 
                ? ($request->has('status_pembayaran') ? 'lunas' : 'belum_lunas') 
                : 'tidak_ada';

            // 5. Buat Record Pengembalian
            Pengembalian::create([
                'id_peminjaman'        => $peminjaman->id,
                'tanggal_dikembalikan' => $hariIni,
                'kondisi_barang'       => $adaMasalah ? 'rusak/hilang' : 'baik',
                'jenis_denda'          => $request->jenis_denda ?? 'tidak_ada',
                'denda'                => $nominalDenda,
                'status_pembayaran'    => $statusPembayaran,
                'catatan'              => $request->catatan_petugas,
                'foto_bukti_kembali'   => $pathFoto,
                'confirmed_by'         => Auth::id(),
            ]);

            // 6. Update Status Peminjaman Utama
            $peminjaman->update([
                'status' => 'dikembalikan',
            ]);

            // 7. Update Stok Alat Induk (Hanya bertambah jika ada yang kembali BAIK)
            if ($peminjaman->alat && $jumlahBaik > 0) {
                $peminjaman->alat->increment('stok', $jumlahBaik);
                
                // Pastikan status alat induk sinkron
                if ($peminjaman->alat->stok > 0 && $peminjaman->alat->status === 'tidak_tersedia') {
                    $peminjaman->alat->update(['status' => 'tersedia']);
                }
            }

            DB::commit();

            return redirect()->route('petugas.pengembalian.index')
                ->with('success', "Konfirmasi Berhasil! #$id selesai. $jumlahBaik unit kembali ke stok.");

        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($pathFoto) {
                Storage::disk('public')->delete($pathFoto);
            }
            
            return back()->withInput()->with('error', 'Gagal konfirmasi: ' . $e->getMessage());
        }
    }
}