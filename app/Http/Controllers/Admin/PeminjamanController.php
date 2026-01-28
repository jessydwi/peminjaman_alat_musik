<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Alat;
use App\Models\AlatItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil keyword dari input 'search'
        $search = $request->get('search');

        $peminjaman = Peminjaman::with(['user', 'alat'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    // Cari berdasarkan nama user (relasi)
                    $q->whereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%');
                    })
                    // Atau cari berdasarkan nama alat (relasi)
                    ->orWhereHas('alat', function ($alatQuery) use ($search) {
                        $alatQuery->where('nama_alat', 'like', '%' . $search . '%');
                    })
                    // Atau cari berdasarkan kolom lain di tabel peminjaman
                    ->orWhere('status', 'like', '%' . $search . '%')
                    ->orWhere('alamat', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10); // Menggunakan pagination agar lebih profesional

        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $users = User::all();
        $alats = Alat::all();
        return view('admin.peminjaman.create', compact('users','alats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_user'        => 'required|exists:users,id',
            'id_alat'        => 'required|exists:alat,id',
            'jumlah'         => 'required|integer|min:1',
            'alamat'         => 'nullable|string|max:255',
            'catatan'        => 'nullable|string|max:255',
            'tanggal_pinjam' => 'required|date',
            'jam_pinjam'     => 'required',
            'tanggal_kembali'=> 'nullable|date|after_or_equal:tanggal_pinjam',
            'jam_kembali'    => 'nullable',
            'status'         => 'required|in:dipinjam,dikembalikan,ditolak',
            'telepon_pemilik'=> 'nullable|string|max:20',
            'email_pemilik'  => 'nullable|email|max:100',
            'nama_pemilik'   => 'nullable|string|max:100',
        ]);

        DB::transaction(function () use ($request) {
            $data = $request->all();
            $data['biaya_pinjam'] = 0;
            $data['jam_kembali']  = null;

            $peminjaman = Peminjaman::create($data);

            // jika langsung dipinjam
            if ($peminjaman->status === 'dipinjam') {
                $alat = Alat::findOrFail($peminjaman->id_alat);

                $items = AlatItem::where('alat_id', $alat->id)
                    ->where('status', 'tersedia')
                    ->limit($peminjaman->jumlah)
                    ->get();

                if ($items->count() < $peminjaman->jumlah) {
                    throw new \Exception('Stok item tidak mencukupi.');
                }

                foreach ($items as $item) {
                    $item->update([
                        'status'         => 'dipinjam',
                        'peminjaman_id'  => $peminjaman->id,
                    ]);
                }

                $alat->decrement('stok', $peminjaman->jumlah);
            }
        });

        return redirect()->route('admin.peminjaman.index')
            ->with('success','Peminjaman berhasil ditambahkan!');
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with(['user','alat'])->findOrFail($id);
        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $users = User::all();
        $alats = Alat::all();
        return view('admin.peminjaman.edit', compact('peminjaman','users','alats'));
    }

    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $request->validate([
            'id_user'        => 'required|exists:users,id',
            'id_alat'        => 'required|exists:alat,id',
            'jumlah'         => 'required|integer|min:1',
            'alamat'         => 'nullable|string|max:255',
            'catatan'        => 'nullable|string|max:255',
            'tanggal_pinjam' => 'required|date',
            'jam_pinjam'     => 'required',
            'tanggal_kembali'=> 'nullable|date|after_or_equal:tanggal_pinjam',
            'jam_kembali'    => 'nullable',
            'status'         => 'required|in:dipinjam,dikembalikan,ditolak',
            'telepon_pemilik'=> 'nullable|string|max:20',
            'email_pemilik'  => 'nullable|email|max:100',
            'nama_pemilik'   => 'nullable|string|max:100',
        ]);

        DB::transaction(function () use ($request, $peminjaman) {
            $data = $request->all();
            $data['biaya_pinjam'] = 0;

            if ($request->status === 'dikembalikan') {
                $data['jam_kembali'] = $request->jam_kembali ?? now()->format('H:i');

                // kembalikan item
                $items = AlatItem::where('peminjaman_id', $peminjaman->id)->get();
                foreach ($items as $item) {
                    $item->update([
                        'status'         => 'tersedia',
                        'peminjaman_id'  => null,
                    ]);
                }

                $alat = Alat::findOrFail($peminjaman->id_alat);
                $alat->increment('stok', $peminjaman->jumlah);
            } elseif ($request->status === 'dipinjam' && $peminjaman->status !== 'dipinjam') {
                $alat = Alat::findOrFail($request->id_alat);

                $items = AlatItem::where('alat_id', $alat->id)
                    ->where('status', 'tersedia')
                    ->limit($request->jumlah)
                    ->get();

                if ($items->count() < $request->jumlah) {
                    throw new \Exception('Stok item tidak mencukupi.');
                }

                foreach ($items as $item) {
                    $item->update([
                        'status'         => 'dipinjam',
                        'peminjaman_id'  => $peminjaman->id,
                    ]);
                }

                $alat->decrement('stok', $request->jumlah);
                $data['jam_kembali'] = null;
            } else {
                $data['jam_kembali'] = null;
            }

            $peminjaman->update($data);
        });

        return redirect()->route('admin.peminjaman.index')
            ->with('success','Peminjaman berhasil diupdate!');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        DB::transaction(function () use ($peminjaman) {
            // kembalikan item jika masih dipinjam
            $items = AlatItem::where('peminjaman_id', $peminjaman->id)->get();
            foreach ($items as $item) {
                $item->update([
                    'status'         => 'tersedia',
                    'peminjaman_id'  => null,
                ]);
            }

            $alat = Alat::find($peminjaman->id_alat);
            if ($alat && $peminjaman->status === 'dipinjam') {
                $alat->increment('stok', $peminjaman->jumlah);
            }

            if (method_exists($peminjaman, 'pengembalian')) {
                $peminjaman->pengembalian()->delete();
            }

            $peminjaman->delete();
        });

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus');
    }
}
