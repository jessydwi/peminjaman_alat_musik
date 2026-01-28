<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AlatController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PrefixController;

// Petugas Controllers
use App\Http\Controllers\Petugas\PetugasDashboardController;
use App\Http\Controllers\Petugas\PetugasAlatController;
use App\Http\Controllers\Petugas\PetugasPeminjamanController;
use App\Http\Controllers\Petugas\PetugasPengembalianController;
use App\Http\Controllers\Petugas\PetugasLaporanController;
use App\Http\Controllers\Petugas\KeranjangController;

// Peminjam Controllers
use App\Http\Controllers\Peminjam\PeminjamDashboardController;
use App\Http\Controllers\Peminjam\PeminjamRiwayatController;
use App\Http\Controllers\Peminjam\PeminjamKeranjangController;
use App\Http\Controllers\Peminjam\PeminjamAlatController;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing.index');
});

/*
|--------------------------------------------------------------------------
| Rute Terproteksi (Harus Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // --- Profile User (Semua Role bisa akses) ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |----------------------------------------------------------------------
    | GRUP ADMIN (Role: admin)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('alat', AlatController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('peminjaman', PeminjamanController::class);
        Route::resource('pengembalian', PengembalianController::class);
        Route::resource('users', UserController::class);
        Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::resource('prefix', PrefixController::class)->only(['index','create','store', 'edit', 'update', 'destroy']);
        Route::get('/laporan/aktivitas', [LaporanController::class, 'aktivitas'])->name('laporan.aktivitas');
        Route::patch('/alat-item/{id}/update-status', [AlatController::class, 'updateItemStatus'])->name('alat-item.update-status');
    });

    /*
    |----------------------------------------------------------------------
    | GRUP PETUGAS (Role: petugas)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:petugas')->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/', [PetugasDashboardController::class, 'index'])->name('dashboard');
        Route::resource('alat', PetugasAlatController::class);
        
        // Keranjang & Checkout
        Route::get('keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
        Route::put('keranjang/{id}/update', [KeranjangController::class, 'update'])->name('keranjang.update');
        Route::post('keranjang/{id}/remove', [KeranjangController::class, 'remove'])->name('keranjang.remove');
        Route::get('keranjang/checkout', [KeranjangController::class, 'checkoutForm'])->name('keranjang.checkoutForm');
        Route::post('keranjang/checkout', [KeranjangController::class, 'checkout'])->name('keranjang.checkout');
        Route::post('alat/{id}/store-to-cart', [PetugasAlatController::class, 'storeToCart'])->name('alat.storeToCart');

        // Transaksi & Laporan
        Route::get('peminjaman', [PetugasPeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('peminjaman/{id}/detail', [PetugasPeminjamanController::class, 'show'])->name('peminjaman.show');
        Route::post('peminjaman/{id}/konfirmasi', [PetugasPeminjamanController::class, 'konfirmasi'])->name('peminjaman.konfirmasi');
        Route::get('pengembalian', [PetugasPengembalianController::class, 'index'])->name('pengembalian.index');
        Route::post('pengembalian/{id}/konfirmasi', [PetugasPengembalianController::class, 'konfirmasi'])->name('pengembalian.konfirmasi');
        
        Route::get('laporan', [PetugasLaporanController::class, 'index'])->name('laporan.index');   
        Route::get('laporan/cetak-pdf', [PetugasLaporanController::class, 'cetakPdf'])->name('laporan.pdf'); 
        Route::get('/laporan/peminjaman/pdf', [PetugasLaporanController::class, 'peminjamanPdf'])->name('laporan.peminjaman.pdf');
        Route::get('/laporan/pengembalian/pdf', [PetugasLaporanController::class, 'pengembalianPdf'])->name('laporan.pengembalian.pdf');
        Route::get('/laporan/export-excel', [PetugasLaporanController::class, 'exportExcel'])->name('laporan.export.excel');
        
        Route::post('/peminjaman/{id}/setujui-perpanjangan', [PetugasPeminjamanController::class, 'setujuiPerpanjangan'])->name('peminjaman.setujuiPerpanjangan'); 
        Route::post('/peminjaman/{id}/tolak-perpanjangan', [PetugasPeminjamanController::class, 'tolakPerpanjangan'])->name('peminjaman.tolakPerpanjangan');
        Route::get('/peminjaman/{id}/cetak-peminjaman', [PetugasPeminjamanController::class, 'cetakPeminjaman'])->name('peminjaman.cetak-peminjaman');
        Route::get('/peminjaman/{id}/cetak-pengembalian', [PetugasPeminjamanController::class, 'cetakPengembalian'])->name('peminjaman.cetak-pengembalian');

    });

    /*
    |----------------------------------------------------------------------
    | GRUP PEMINJAM (Role: peminjam)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:peminjam')->prefix('peminjam')->name('peminjam.')->group(function () {
        Route::get('/', [PeminjamDashboardController::class, 'index'])->name('dashboard');
        Route::get('alat', [PeminjamAlatController::class, 'index'])->name('alat.index');    
        Route::get('alat/{id}', [PeminjamAlatController::class, 'show'])->name('alat.show');
        Route::post('alat/{id}/store-to-cart', [PeminjamAlatController::class, 'storeToCart'])->name('alat.storeToCart');
        
        Route::get('riwayat', [PeminjamRiwayatController::class, 'index'])->name('riwayat');
        Route::get('/peminjaman/{id}', [PeminjamRiwayatController::class, 'show'])->name('peminjaman.show');
        Route::post('/peminjaman/{id}/ajukan-perpanjangan', [PeminjamRiwayatController::class, 'ajukanPerpanjangan'])->name('peminjaman.ajukanPerpanjangan');

        // Keranjang Peminjam
        Route::get('keranjang', [PeminjamKeranjangController::class, 'index'])->name('keranjang.index');
        Route::get('keranjang/checkout', [PeminjamKeranjangController::class, 'checkoutForm'])->name('keranjang.checkoutForm');
        Route::post('keranjang/checkout', [PeminjamKeranjangController::class, 'checkout'])->name('keranjang.checkout');
        Route::put('keranjang/{id}/update', [PeminjamKeranjangController::class, 'update'])->name('keranjang.update');
        Route::post('keranjang/{id}/remove', [PeminjamKeranjangController::class, 'remove'])->name('keranjang.remove');
        Route::put('/peminjam/peminjaman/{id}/batalkan', [PeminjamRiwayatController::class, 'batalkanPeminjaman'])->name('peminjaman.batalkan');
        Route::put('/peminjam/peminjaman/{id}/kembalikan', [PeminjamRiwayatController::class, 'kembalikanBarang'])->name('peminjaman.kembalikan');
        Route::get('/peminjaman/{id}/cetak-peminjaman', [PeminjamRiwayatController::class, 'cetakPeminjaman'])->name('peminjaman.cetak-peminjaman');
Route::get('/peminjaman/{id}/cetak-pengembalian', [PeminjamRiwayatController::class, 'cetakPengembalian'])->name('peminjaman.cetak-pengembalian');
    });

});

require __DIR__.'/auth.php';