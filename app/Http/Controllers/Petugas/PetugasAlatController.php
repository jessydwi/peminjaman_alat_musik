<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alat;
use App\Models\Keranjang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PetugasAlatController extends Controller
{
    /**
     * Tampilkan daftar alat dengan stok sinkron real-time.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Menggunakan with('items') agar bisa menghitung unit fisik dari tabel AlatItem
        $alats = Alat::with('items')->when($search, function ($query, $search) {
            return $query->where('nama_alat', 'like', "%{$search}%")
                         ->orWhere('deskripsi', 'like', "%{$search}%");
        })->get();

        // SINKRONISASI: Paksa nilai stok di katalog mengikuti hitungan unit fisik 'tersedia'
        foreach ($alats as $alat) {
            $alat->stok = $alat->items->where('status', 'tersedia')->count();
        }

        return view('petugas.alat.index', compact('alats', 'search'));
    }

    /**
     * Tampilkan detail alat dengan hitungan stok yang akurat.
     */
    public function show($id)
    {
        // Pastikan detail juga menghitung stok berdasarkan unit fisik yang tersedia
        $alat = Alat::with('items')->findOrFail($id);
        $alat->stok = $alat->items->where('status', 'tersedia')->count();

        return view('petugas.alat.show', compact('alat'));
    }

    /**
     * Tambahkan alat ke keranjang dengan validasi stok fisik.
     */
    public function storeToCart(Request $request, $id)
    {
        // Ambil data alat beserta items-nya
        $alat = Alat::with('items')->findOrFail($id);

        // Hitung stok tersedia secara riil
        $stokTersedia = $alat->items->where('status', 'tersedia')->count();

        $jumlah = (int) $request->input('jumlah', 1);
        if ($jumlah < 1) {
            return redirect()->back()->with('error', 'Jumlah harus minimal 1.');
        }

        // Validasi menggunakan stok riil hasil hitungan unit fisik
        if ($stokTersedia < $jumlah) {
            return redirect()->back()->with('error', "Stok alat tidak mencukupi. Tersedia: $stokTersedia unit.");
        }

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        DB::transaction(function () use ($user, $alat, $jumlah) {
            $existing = Keranjang::where('id_user', $user->id)
                ->where('id_alat', $alat->id)
                ->first();

            if ($existing) {
                $existing->jumlah += $jumlah;
                $existing->save();
            } else {
                Keranjang::create([
                    'id_user' => $user->id,
                    'id_alat' => $alat->id,
                    'jumlah'  => $jumlah,
                ]);
            }
            // Catatan: Stok fisik baru benar-benar dipotong di PetugasPeminjamanController saat 'Approve'
        });

        return redirect()->back()->with('success', 'Alat berhasil ditambahkan ke keranjang.');
    }
}