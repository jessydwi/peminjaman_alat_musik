<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KeranjangController extends Controller
{
    // Tampilkan daftar keranjang
    public function index()
    {
        $keranjang = Keranjang::with('alat')
            ->where('id_user', Auth::id())
            ->get();

        return view('petugas.keranjang.index', compact('keranjang'));
    }

    // Form checkout
    public function checkoutForm()
    {
        $keranjang = Keranjang::with('alat')
            ->where('id_user', Auth::id())
            ->get();

        if ($keranjang->isEmpty()) {
            return redirect()->route('petugas.keranjang.index')
                ->with('error', 'Keranjang kosong.');
        }

        return view('petugas.keranjang.checkout', compact('keranjang'));
    }

    // Proses checkout
    public function checkout(Request $request)
    {
        $request->validate([
            'nama_pemilik'     => 'required|string|max:255',
            'telepon_pemilik'       => 'required|string|max:20',
            'email_pemilik'             => 'required|email|max:255',
            'alamat'           => 'required|string|max:255',
            'tanggal_pinjam'   => 'required|date',
            'jam_pinjam'       => 'required',
            'tanggal_kembali'  => 'required|date|after_or_equal:tanggal_pinjam',
            'jam_kembali'      => 'nullable',
            'catatan'          => 'nullable|string|max:255',
        ]);

        $keranjang = Keranjang::with('alat')
            ->where('id_user', Auth::id())
            ->get();

        if ($keranjang->isEmpty()) {
            return back()->with('error', 'Keranjang kosong.');
        }

        $tglPinjam  = new \DateTime($request->tanggal_pinjam);
        $tglKembali = new \DateTime($request->tanggal_kembali);
        $lamaHari   = $tglKembali->diff($tglPinjam)->days + 1;

        DB::beginTransaction();
        try {
            foreach ($keranjang as $item) {
                $alat = $item->alat;

                if (!$alat || $alat->stok < $item->jumlah) {
                    throw new \Exception("Stok alat {$alat->nama_alat} tidak cukup.");
                }

                $biaya = $alat->harga * $item->jumlah * $lamaHari;

                Peminjaman::create([
                    'id_user'         => Auth::id(),
                    'id_alat'         => $alat->id,
                    'jumlah'          => $item->jumlah,
                    'tanggal_pinjam'  => $request->tanggal_pinjam,
                    'jam_pinjam'      => $request->jam_pinjam,
                    'tanggal_kembali' => $request->tanggal_kembali,
                    'jam_kembali'     => $request->jam_kembali,
                    'status'          => 'menunggu',
                    'biaya_pinjam'    => $biaya,
                    'catatan'         => $request->catatan,
                    'nama_pemilik'    => $request->nama_pemilik,
                    'no_telepon'      => $request->no_telepon,
                    'email'           => $request->email,
                    'alamat'          => $request->alamat,
                ]);
            }

            Keranjang::where('id_user', Auth::id())->delete();

            DB::commit();

            return redirect()
                ->route('petugas.peminjaman.index')
                ->with('success', 'Checkout berhasil. Menunggu konfirmasi petugas.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Checkout gagal: ' . $e->getMessage());
        }
    }

    // Update jumlah alat di keranjang
    public function update(Request $request, $id)
    {
        $item = Keranjang::findOrFail($id);

        if ($request->action === 'increase') {
            $item->jumlah += 1;
        } elseif ($request->action === 'decrease' && $item->jumlah > 1) {
            $item->jumlah -= 1;
        }

        $item->save();

        return redirect()->back()->with('success', 'Jumlah alat berhasil diperbarui.');
    }

    // Hapus item dari keranjang
    public function remove($id)
    {
        $item = Keranjang::where('id_user', Auth::id())
            ->where('id', $id)
            ->first();

        if ($item) {
            $item->delete();
            return back()->with('success', 'Item dihapus dari keranjang.');
        }

        return back()->with('error', 'Item tidak ditemukan.');
    }
}
