@extends('layouts.peminjam')

@section('content')
<div class="container-fluid px-md-5 py-5 fade-in">
    {{-- Header Section --}}
    <div class="row mb-5 justify-content-center">
        <div class="col-md-10 text-center">
            <h1 class="display-4 fw-extrabold text-dark mb-2" style="letter-spacing: -2px;">
                Finalisasi Pinjaman
            </h1>
            <p class="fs-4 text-muted">Lengkapi detail waktu pengambilan dan pengembalian instrumen musik Anda.</p>
        </div>
    </div>

    {{-- Tampilkan Error Validasi Jika Ada --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('peminjam.keranjang.checkout') }}" method="POST">
        @csrf
        <div class="row g-5 justify-content-center">
            {{-- Bagian Kiri: Formulir --}}
            <div class="col-xl-8 col-lg-7">
                {{-- Card Data Peminjam --}}
                <div class="card border-0 shadow-lg rounded-5 mb-5 overflow-hidden bg-white">
                    <div class="card-header bg-white border-0 pt-5 px-5">
                        <h3 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-person-check text-primary me-3"></i>Informasi Peminjam
                        </h3>
                        <hr class="mt-4 opacity-5">
                    </div>
                    <div class="card-body p-5 pt-2">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-muted mb-2">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 rounded-start-4 px-3"><i class="bi bi-person"></i></span>
                                    {{-- Hilangkan readonly jika ingin user bisa mengubah nama kontak darurat, 
                                         tapi tetap kirim value default --}}
                                    <input type="text" name="nama_pemilik" class="form-control bg-light border-0 rounded-end-4 py-3 fs-5" 
                                           value="{{ old('nama_pemilik', Auth::user()->name) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-muted mb-2">Nomor WhatsApp</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 rounded-start-4 px-3"><i class="bi bi-whatsapp"></i></span>
                                    <input type="text" name="telepon_pemilik" class="form-control bg-light border-0 rounded-end-4 py-3 fs-5" 
                                           value="{{ old('telepon_pemilik', Auth::user()->peminjam->no_hp ?? '') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-muted mb-2">Email Institusi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 rounded-start-4 px-3"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email_pemilik" class="form-control bg-light border-0 rounded-end-4 py-3 fs-5" 
                                           value="{{ old('email_pemilik', Auth::user()->email) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-muted mb-2">Domisili/Alamat</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 rounded-start-4 px-3"><i class="bi bi-geo-alt"></i></span>
                                    <input type="text" name="alamat" class="form-control bg-light border-0 rounded-end-4 py-3 fs-5" 
                                           value="{{ old('alamat', Auth::user()->peminjam->alamat ?? '') }}" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card Penjadwalan --}}
                <div class="card border-0 shadow-lg rounded-5 overflow-hidden bg-white mb-5">
                    <div class="card-header bg-white border-0 pt-5 px-5">
                        <h3 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-calendar-event text-primary me-3"></i>Jadwal Peminjaman
                        </h3>
                        <hr class="mt-4 opacity-5">
                    </div>
                    <div class="card-body p-5 pt-2">
                        <div class="row g-4">
                            {{-- Pick Up --}}
                            <div class="col-md-6">
                                <div class="p-5 rounded-5 bg-primary-soft border border-primary border-opacity-10 h-100">
                                    <h5 class="fw-bold text-primary mb-4"><i class="bi bi-box-arrow-in-down me-2"></i>Waktu Pengambilan</h5>
                                    <div class="mb-4">
                                        <label class="form-label small fw-bold text-uppercase">Tanggal</label>
                                        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control border-0 shadow-sm rounded-4 py-3 px-4 fs-5" 
                                               min="{{ date('Y-m-d') }}" value="{{ old('tanggal_pinjam') }}" required>
                                    </div>
                                    <div>
                                        <label class="form-label small fw-bold text-uppercase">Estimasi Jam</label>
                                        <input type="time" name="jam_pinjam" class="form-control border-0 shadow-sm rounded-4 py-3 px-4 fs-5" 
                                               value="{{ old('jam_pinjam') }}" required>
                                    </div>
                                </div>
                            </div>
                            {{-- Drop Off --}}
                            <div class="col-md-6">
                                <div class="p-5 rounded-5 bg-danger-soft border border-danger border-opacity-10 h-100">
                                    <h5 class="fw-bold text-danger mb-4"><i class="bi bi-box-arrow-up me-2"></i>Waktu Pengembalian</h5>
                                    <div class="mb-4">
                                        <label class="form-label small fw-bold text-uppercase">Tanggal</label>
                                        <input type="date" name="tanggal_kembali" id="tanggal_kembali" class="form-control border-0 shadow-sm rounded-4 py-3 px-4 fs-5" 
                                               min="{{ date('Y-m-d') }}" value="{{ old('tanggal_kembali') }}" required>
                                    </div>
                                    <div>
                                        <label class="form-label small fw-bold text-uppercase">Estimasi Jam</label>
                                        <input type="time" name="jam_kembali" class="form-control border-0 shadow-sm rounded-4 py-3 px-4 fs-5" 
                                               value="{{ old('jam_kembali') }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5">
                            <label class="form-label small fw-bold text-uppercase text-muted mb-3">Catatan Tambahan untuk Admin (Opsional)</label>
                            <textarea name="catatan" class="form-control border-0 bg-light rounded-5 p-4 fs-5" rows="4" placeholder="Tuliskan keperluan Anda atau pesan khusus lainnya...">{{ old('catatan') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bagian Kanan: Summary --}}
            <div class="col-xl-4 col-lg-5">
                <div class="card border-0 shadow-lg rounded-5 overflow-hidden sticky-top" style="top: 40px;">
                    <div class="card-body p-5">
                        <h3 class="fw-bold text-dark mb-4 border-bottom pb-3">Ringkasan Item</h3>
                        
                        <div class="item-list mb-5" style="max-height: 400px; overflow-y: auto;">
                            @foreach($keranjang as $item)
                                <div class="d-flex align-items-center mb-4 p-4 bg-light rounded-5 transition-all hover-shadow">
                                    <div class="flex-shrink-0">
                                        <img src="{{ $item->alat->gambar ? asset('storage/' . $item->alat->gambar) : asset('images/no-image.png') }}"
                                             class="rounded-4 shadow-sm" style="width: 70px; height: 70px; object-fit: contain; background: white; padding: 5px;">
                                    </div>
                                    <div class="flex-grow-1 ms-4">
                                        <h5 class="fw-bold mb-1 text-dark">{{ $item->alat->nama_alat }}</h5>
                                        <p class="text-muted mb-0 small">
                                            <span class="badge bg-white text-dark border rounded-pill px-3 py-1 mt-1">
                                                {{ $item->jumlah }} Unit
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                {{-- INPUT HIDDEN DIHAPUS karena Controller membaca langsung dari tabel Keranjang --}}
                            @endforeach
                        </div>

                        <div class="summary-details bg-primary bg-opacity-5 rounded-5 p-4 mb-5">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted fs-5">Total Instrumen</span>
                                <span class="fw-bold text-dark fs-5">{{ $keranjang->sum('jumlah') }} Unit</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted fs-5">Biaya Sewa</span>
                                <span class="text-success fw-extrabold fs-5">FREE</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill py-4 fw-extrabold shadow-lg transform-hover fs-5 mb-3">
                            Konfirmasi Pinjaman <i class="bi bi-shield-check ms-2"></i>
                        </button>
                        
                        <a href="{{ route('peminjam.keranjang.index') }}" class="btn btn-outline-light w-100 text-muted py-3 border-0 fw-bold">
                            <i class="bi bi-arrow-left me-2"></i> Edit Keranjang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- Script untuk validasi tanggal kembali tidak boleh kurang dari tanggal pinjam --}}


<style>
    /* ... (Style tetap sama seperti kode Anda sebelumnya) ... */
</style>
@endsection