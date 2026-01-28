<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alat;
use App\Models\AlatItem;
use App\Models\Keranjang;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamAlatController extends Controller
{
    /**
     * Tampilkan daftar alat dengan stok sinkron real-time.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');

        $query = Alat::with(['items', 'kategori']);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_alat', 'LIKE', "%{$search}%")
                  ->orWhere('deskripsi', 'LIKE', "%{$search}%");
            });
        }

        if ($category) {
            $query->where('id_kategori', $category);
        }

        $alats = $query->latest()->get();

        // Sinkronisasi stok: Hitung hanya unit yang berstatus 'tersedia'
        foreach ($alats as $alat) {
            $alat->stok = $alat->items->where('status', 'tersedia')->count();
        }
        
        $categories = Kategori::all();

        return view('peminjam.alat.index', compact('alats', 'categories'));
    }

    /**
     * Tambahkan alat ke keranjang.
     * PERBAIKAN: Tidak mengubah status AlatItem menjadi 'dipesan' di sini.
     */
    public function storeToCart(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $userId = Auth::id();
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 1. Cek ketersediaan stok fisik yang benar-benar 'tersedia'
        $stokTersedia = AlatItem::where('alat_id', $id)
            ->where('status', 'tersedia')
            ->count();

        if ($stokTersedia < $request->jumlah) {
            return back()->with('error', 'Maaf, unit fisik yang siap pakai tidak mencukupi.');
        }

        try {
            // 2. Simpan ke tabel keranjang saja.
            // Gunakan updateOrCreate agar jika barang sama ditambah, jumlahnya terakumulasi
            $keranjang = Keranjang::where('id_user', $userId)
                ->where('id_alat', $id)
                ->first();

            if ($keranjang) {
                $keranjang->update([
                    'jumlah' => $keranjang->jumlah + $request->jumlah
                ]);
            } else {
                Keranjang::create([
                    'id_user' => $userId,
                    'id_alat' => $id,
                    'jumlah'  => $request->jumlah,
                ]);
            }

            return back()->with('success', "Barang berhasil masuk keranjang.");

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambahkan ke keranjang.');
        }
    }

    public function show($id)
    {
        $alat = Alat::with(['items', 'kategori'])->findOrFail($id);
        $alat->stok = $alat->items->where('status', 'tersedia')->count();

        return view('peminjam.alat.show', compact('alat'));
    }
}