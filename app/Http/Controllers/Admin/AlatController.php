<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\AlatItem;
use App\Models\Kategori;
use App\Models\KodePrefix;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AlatController extends Controller
{
   public function index(Request $request)
    {
        // Mengambil keyword dari input search
        $search = $request->input('search');

        // Query dasar dengan Eager Loading untuk mencegah N+1 Problem
        $query = Alat::with(['kategori', 'items']);

        // Logika Pencarian
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_alat', 'like', "%{$search}%")
                ->orWhere('prefix', 'like', "%{$search}%")
                ->orWhere('lokasi', 'like', "%{$search}%")
                ->orWhereHas('kategori', function($cat) use ($search) {
                    $cat->where('nama_kategori', 'like', "%{$search}%");
                });
            });
        }

        // Menggunakan paginate agar tampilan tetap rapi jika data banyak
        // Gunakan get() jika Anda tetap ingin mengambil semua data sekaligus
        $alats = $query->latest()->paginate(12)->withQueryString();

        // Hitung statistik stok untuk setiap alat
        foreach ($alats as $alat) {
            // Optimasi: hitung dari koleksi yang sudah di-load, bukan query ulang ke DB
            $alat->stok_tersedia = $alat->items->where('status', 'tersedia')->count();
            $alat->stok_dipinjam = $alat->items->where('status', 'dipinjam')->count();
        }

        return view('admin.alat.index', compact('alats', 'search'));
    }

    public function show($id)
    {
        $alat = Alat::with(['kategori','items'])->findOrFail($id);
        $alat->stok_tersedia = $alat->items()->where('status','tersedia')->count();
        $alat->stok_dipinjam = $alat->items()->where('status','dipinjam')->count();

        return view('admin.alat.show', compact('alat'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        $prefixes  = KodePrefix::all();
        return view('admin.alat.create', compact('kategoris','prefixes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'prefix'      => 'required|string|max:10|exists:kode_prefix,prefix',
            'nama_alat'   => 'required|string|max:100',
            'deskripsi'   => 'nullable|string',
            'stok'        => 'required|integer|min:1',
            'status'      => 'nullable|string|max:20',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'lokasi'      => 'nullable|string|max:100',
            'id_kategori' => 'nullable|integer|exists:kategori,id',
        ]);

        DB::transaction(function () use ($request) {
            $gambarPath = null;
            if ($request->hasFile('gambar')) {
                $gambarPath = $request->file('gambar')->store('alat', 'public');
            }

            $alat = Alat::create([
                'prefix'      => $request->prefix,
                'nama_alat'   => $request->nama_alat,
                'deskripsi'   => $request->deskripsi,
                'stok'        => $request->stok,
                'status'      => $request->status ?? 'tersedia',
                'gambar'      => $gambarPath,
                'lokasi'      => $request->lokasi,
                'id_kategori' => $request->id_kategori,
            ]);

            // cari nomor terakhir untuk prefix ini
            $lastItem = AlatItem::where('kode_barang', 'like', $request->prefix.'%')
                ->orderByDesc('kode_barang')
                ->first();
            $lastNumber = $lastItem ? (int) substr($lastItem->kode_barang, strlen($request->prefix)) : 0;

            // generate kode unik per item
            for ($i = 1; $i <= $request->stok; $i++) {
                $nextNumber = $lastNumber + $i;
                $kode = $request->prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
                AlatItem::create([
                    'alat_id'     => $alat->id,
                    'kode_barang' => $kode,
                    'status'      => 'tersedia',
                ]);
            }
        });

        return redirect()->route('admin.alat.index')->with('success', 'Alat berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kategoris = Kategori::all();
        $prefixes  = KodePrefix::all();
        $alat = Alat::with('items')->findOrFail($id);
        return view('admin.alat.edit', compact('alat', 'kategoris','prefixes'));
    }

    public function update(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);

        $request->validate([
            'prefix'      => 'required|string|max:10|exists:kode_prefix,prefix',
            'nama_alat'   => 'required|string|max:100',
            'deskripsi'   => 'nullable|string',
            'stok'        => 'required|integer|min:1',
            'status'      => 'nullable|string|max:20',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'lokasi'      => 'nullable|string|max:100',
            'id_kategori' => 'nullable|integer|exists:kategori,id',
        ]);

        DB::transaction(function () use ($request, $alat) {
            $gambarPath = $alat->gambar;
            if ($request->hasFile('gambar')) {
                if ($alat->gambar) {
                    Storage::disk('public')->delete($alat->gambar);
                }
                $gambarPath = $request->file('gambar')->store('alat', 'public');
            }

            $alat->update([
                'prefix'      => $request->prefix,
                'nama_alat'   => $request->nama_alat,
                'deskripsi'   => $request->deskripsi,
                'stok'        => $request->stok,
                'status'      => $request->status ?? $alat->status,
                'lokasi'      => $request->lokasi,
                'id_kategori' => $request->id_kategori,
                'gambar'      => $gambarPath,
            ]);

            $currentCount = $alat->items()->count();
            $newCount = $request->stok;

            if ($newCount > $currentCount) {
                // tambah item baru
                $lastItem = AlatItem::where('kode_barang', 'like', $request->prefix.'%')
                    ->orderByDesc('kode_barang')
                    ->first();
                $lastNumber = $lastItem ? (int) substr($lastItem->kode_barang, strlen($request->prefix)) : 0;

                for ($i = 1; $i <= ($newCount - $currentCount); $i++) {
                    $nextNumber = $lastNumber + $i;
                    $kode = $request->prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
                    AlatItem::create([
                        'alat_id'     => $alat->id,
                        'kode_barang' => $kode,
                        'status'      => 'tersedia',
                    ]);
                }
            } elseif ($newCount < $currentCount) {
                // hapus item terakhir yang masih tersedia
                $toDelete = $alat->items()->where('status','tersedia')
                    ->orderByDesc('id')
                    ->take($currentCount - $newCount)
                    ->get();
                foreach ($toDelete as $item) {
                    $item->delete();
                }
            }
        });

        return redirect()->route('admin.alat.index')->with('success', 'Alat berhasil diupdate!');
    }

    public function destroy($id)
    {
        $alat = Alat::findOrFail($id);
        DB::transaction(function () use ($alat) {
            if ($alat->gambar) {
                Storage::disk('public')->delete($alat->gambar);
            }
            $alat->items()->delete();
            $alat->delete();
        });

        return redirect()->route('admin.alat.index')->with('success', 'Alat berhasil dihapus!');
    }
    public function updateItemStatus(Request $request, $id)
{
    // 1. Cari unit barangnya
    $item = \App\Models\AlatItem::findOrFail($id);
    $alatInduk = $item->alat; // Mengambil model Alat induk

    $statusLama = $item->status;
    $statusBaru = $request->status;

    // Jika status tidak berubah, langsung kembali saja
    if ($statusLama === $statusBaru) {
        return back();
    }

    // 2. Update status unit tersebut
    $item->update(['status' => $statusBaru]);

    // 3. Logika Sinkronisasi Stok (Hanya jika melibatkan perubahan ke/dari 'tersedia')
    
    // KASUS A: Barang diperbaiki (Rusak -> Tersedia)
    // Stok bertambah karena barang siap dipinjam lagi
    if ($statusLama !== 'tersedia' && $statusBaru === 'tersedia') {
        $alatInduk->increment('stok');
    } 
    
    // KASUS B: Barang baru rusak (Tersedia -> Rusak/Lainnya)
    // Stok berkurang karena barang ditarik dari peredaran
    elseif ($statusLama === 'tersedia' && $statusBaru !== 'tersedia') {
        // Pastikan stok tidak minus sebelum dikurangi
        if ($alatInduk->stok > 0) {
            $alatInduk->decrement('stok');
        }
    }

    return back()->with('success', "Status unit {$item->kode_barang} diperbarui. Stok saat ini: {$alatInduk->stok}");
}
}
