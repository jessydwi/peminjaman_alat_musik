<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Peminjaman;
use App\Models\AlatItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamKeranjangController extends Controller
{
    /**
     * Tampilkan daftar keranjang
     */
    public function index()
    {
        $keranjang = Keranjang::with(['alat.kategori', 'alat.items']) 
            ->where('id_user', Auth::id())
            ->get();

        return view('peminjam.keranjang.index', compact('keranjang'));
    }

    /**
     * Tampilkan Form Checkout (Menyelesaikan Error Undefined Method)
     */
    public function checkoutForm()
    {
        $keranjang = Keranjang::with('alat')
            ->where('id_user', Auth::id())
            ->get();

        if ($keranjang->isEmpty()) {
            return redirect()->route('peminjam.keranjang.index')
                ->with('error', 'Keranjang Anda masih kosong.');
        }

        return view('peminjam.keranjang.checkout', compact('keranjang'));
    }

    /**
     * Proses Simpan Checkout
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'nama_pemilik'    => 'required|string|max:255',
            'telepon_pemilik' => 'required|string|max:20',
            'email_pemilik'   => 'required|email|max:255',
            'alamat'          => 'required|string|max:255',
            'tanggal_pinjam'  => 'required|date',
            'jam_pinjam'      => 'required',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'jam_kembali'     => 'nullable',
            'catatan'         => 'nullable|string|max:255',
        ]);

        $keranjang = Keranjang::where('id_user', Auth::id())->get();

        if ($keranjang->isEmpty()) {
            return back()->with('error', 'Keranjang kosong.');
        }

        try {
            DB::transaction(function () use ($keranjang, $request) {
                foreach ($keranjang as $item) {
                    $peminjaman = Peminjaman::create([
                        'id_user'         => Auth::id(),
                        'id_alat'         => $item->id_alat,
                        'jumlah'          => $item->jumlah,
                        'tanggal_pinjam'  => $request->tanggal_pinjam,
                        'jam_pinjam'      => $request->jam_pinjam,
                        'tanggal_kembali' => $request->tanggal_kembali,
                        'jam_kembali'     => $request->jam_kembali,
                        'status'          => 'menunggu',
                        'biaya_pinjam'    => 0,
                        'nama_pemilik'    => $request->nama_pemilik,
                        'telepon_pemilik' => $request->telepon_pemilik,
                        'email_pemilik'   => $request->email_pemilik,
                        'alamat'          => $request->alamat,
                        'catatan'         => $request->catatan,
                    ]);

                    // Ambil unit yang sudah ditandai 'dipesan' (peminjaman_id masih NULL)
                    $units = AlatItem::where('alat_id', $item->id_alat)
                        ->where('status', 'dipesan')
                        ->whereNull('peminjaman_id')
                        ->limit($item->jumlah)
                        ->get();

                    // Fallback jika belum dipesan
                    if ($units->count() < $item->jumlah) {
                        $sisa = $item->jumlah - $units->count();
                        $unitTambahan = AlatItem::where('alat_id', $item->id_alat)
                            ->where('status', 'tersedia')
                            ->limit($sisa)
                            ->get();
                        $units = $units->concat($unitTambahan);
                    }

                    if ($units->count() < $item->jumlah) {
                        throw new \Exception("Stok fisik alat tidak mencukupi.");
                    }

                    // Ikat unit fisik ke transaksi agar kode barang stabil
                    foreach ($units as $unit) {
                        $unit->update([
                            'status'        => 'dipesan',
                            'peminjaman_id' => $peminjaman->id 
                        ]);
                    }
                }

                Keranjang::where('id_user', Auth::id())->delete();
            });

            return redirect()->route('peminjam.riwayat')->with('success', 'Checkout berhasil.');

        } catch (\Exception $e) {
            return back()->with('error', 'Checkout gagal: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $item = Keranjang::where('id_user', Auth::id())->findOrFail($id);

        if ($request->action === 'increase') {
            $unit = AlatItem::where('alat_id', $item->id_alat)->where('status', 'tersedia')->first();
            if (!$unit) return back()->with('error', 'Stok habis.');
            
            $unit->update(['status' => 'dipesan']);
            $item->increment('jumlah');

        } elseif ($request->action === 'decrease' && $item->jumlah > 1) {
            $unit = AlatItem::where('alat_id', $item->id_alat)
                ->where('status', 'dipesan')
                ->whereNull('peminjaman_id')
                ->first();
            
            if ($unit) $unit->update(['status' => 'tersedia']);
            $item->decrement('jumlah');
        }

        return redirect()->back();
    }

    public function remove($id)
    {
        DB::transaction(function () use ($id) {
            $item = Keranjang::where('id_user', Auth::id())->findOrFail($id);
            
            AlatItem::where('alat_id', $item->id_alat)
                ->where('status', 'dipesan')
                ->whereNull('peminjaman_id')
                ->limit($item->jumlah)
                ->update(['status' => 'tersedia']);

            $item->delete();
        });

        return back()->with('success', 'Item dihapus.');
    }
}