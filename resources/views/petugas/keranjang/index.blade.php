@extends('layouts.petugas')

@section('page-title', 'Konfirmasi Peminjaman')

@section('content')
{{-- Gunakan px-md-5 untuk memperlebar area kerja --}}
<div class="container-fluid px-md-5 py-4 fade-in">
    
    <div class="row g-5">
        {{-- Sisi Kiri: Daftar Item Keranjang (Diperluas) --}}
        <div class="col-xl-8 col-lg-7">
            <div class="card border-0 shadow-lg rounded-5 overflow-hidden">
                <div class="card-header bg-white py-5 px-5 border-bottom-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="fw-extrabold mb-1 text-dark">Keranjang Pinjaman</h3>
                            <p class="text-muted mb-0">Kelola daftar instrumen sebelum diproses</p>
                        </div>
                        <span class="badge bg-primary-soft text-primary px-4 py-3 rounded-pill fs-6 fw-bold">
                            {{ $keranjang->count() }} Jenis Alat Terpilih
                        </span>
                    </div>
                </div>

                <div class="card-body p-0">
                    @if(session('success'))
                        <div class="mx-5 mb-4 alert alert-success border-0 rounded-4 shadow-sm py-3 px-4">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if($keranjang->isEmpty())
                        <div class="text-center py-5 my-5">
                            <img src="https://cdn-icons-png.flaticon.com/512/11329/11329061.png" width="150" class="opacity-25 mb-4">
                            <h4 class="text-muted fw-bold">Keranjang petugas masih kosong</h4>
                            <p class="text-muted mb-4">Silakan pilih instrumen dari katalog terlebih dahulu.</p>
                            <a href="{{ route('petugas.alat.index') }}" class="btn btn-primary rounded-pill btn-lg px-5 shadow">Eksplorasi Katalog</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="bg-light text-muted">
                                    <tr style="font-size: 0.85rem; letter-spacing: 1.5px;">
                                        <th class="border-0 px-5 py-4">DETAIL INSTRUMEN</th>
                                        <th class="border-0 py-4 text-center">JUMLAH UNIT</th>
                                        <th class="border-0 py-4 text-end px-5">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($keranjang as $item)
                                    <tr class="cart-row border-bottom border-light">
                                        <td class="px-5 py-4">
                                            <div class="d-flex align-items-center gap-4">
                                                <div class="cart-img-wrapper shadow-sm rounded-4">
                                                    <img src="{{ $item->alat->gambar ? asset('storage/' . $item->alat->gambar) : asset('images/no-image.png') }}"
                                                         alt="{{ $item->alat->nama_alat }}">
                                                </div>
                                                <div>
                                                    <h5 class="fw-bold mb-1 text-dark">{{ $item->alat->nama_alat }}</h5>
                                                    <span class="badge bg-light text-muted border px-3 py-1 rounded-pill">
                                                        {{ $item->alat->kategori->nama_kategori ?? 'Instrumen' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4">
                                            <div class="qty-container mx-auto">
                                                <form action="{{ route('petugas.keranjang.update', $item->id) }}" method="POST" class="d-flex align-items-center justify-content-between w-100">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" name="action" value="decrease" class="qty-btn" {{ $item->jumlah <= 1 ? 'disabled' : '' }}>
                                                        <i class="bi bi-dash-lg"></i>
                                                    </button>
                                                    <input type="text" name="jumlah" value="{{ $item->jumlah }}" class="qty-input fs-5" readonly>
                                                    <button type="submit" name="action" value="increase" class="qty-btn">
                                                        <i class="bi bi-plus-lg"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                        <td class="py-4 text-end px-5">
                                            <form action="{{ route('petugas.keranjang.remove', $item->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-danger border-0 rounded-circle p-3 hover-shadow" 
                                                        onclick="return confirm('Hapus item ini dari keranjang?')">
                                                    <i class="bi bi-trash3-fill fs-5"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{-- Tambahan ruang di bawah tabel agar terlihat lebih panjang --}}
                        <div class="py-4 bg-light text-center border-top">
                            <small class="text-muted fw-semibold"><i class="bi bi-shield-check me-1"></i> Data inventaris tersinkronasi secara real-time</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sisi Kanan: Summary Checkout (Diperpanjang) --}}
        <div class="col-xl-4 col-lg-5">
            <div class="card border-0 shadow-lg rounded-5 p-5 sticky-top" style="top: 30px;">
                <h4 class="fw-extrabold text-dark mb-5 d-flex align-items-center">
                    Ringkasan Peminjaman
                </h4>
                
                <div class="summary-details mb-5">
                    <div class="d-flex justify-content-between mb-4">
                        <span class="text-muted fs-5">Total Kuantitas</span>
                        <span class="fw-bold text-dark fs-5">{{ $keranjang->sum('jumlah') }} Unit</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="text-muted fs-5">Variasi Alat</span>
                        <span class="fw-bold text-dark fs-5">{{ $keranjang->count() }} Model</span>
                    </div>
                </div>

                <div class="divider mb-5"></div>

                <div class="alert bg-primary-soft text-primary border-0 rounded-4 p-4 mb-5 fs-6">
                    <div class="d-flex gap-3">
                        <i class="bi bi-info-circle-fill fs-4"></i>
                        <span>Pastikan ketersediaan stok fisik di gudang telah divalidasi sebelum melakukan konfirmasi akhir.</span>
                    </div>
                </div>

                <div class="d-grid gap-3">
                    <a href="{{ route('petugas.keranjang.checkoutForm') }}" 
                       class="btn btn-primary btn-lg rounded-pill py-4 fw-black fs-5 shadow-lg d-flex align-items-center justify-content-center gap-3 {{ $keranjang->isEmpty() ? 'disabled' : '' }}">
                        Konfirmasi Data <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="{{ route('petugas.alat.index') }}" class="btn btn-link text-muted fw-bold py-2 text-decoration-none mt-2">
                        <i class="bi bi-plus-circle me-2"></i> Tambah Instrumen Lain
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #f8fafc;
    }

    .fw-extrabold { font-weight: 800; }
    .fw-black { font-weight: 800; }

    .bg-primary-soft { background-color: rgba(79, 70, 229, 0.1); }

    /* Perlebar Wrapper Gambar */
    .cart-img-wrapper {
        width: 100px;
        height: 100px;
        padding: 10px;
        background: #fff;
        border: 1px solid #f1f5f9;
    }
    .cart-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    /* Modern & Larger Quantity Input */
    .qty-container {
        width: 140px;
        background: #f1f5f9;
        border-radius: 50px;
        padding: 8px;
    }
    .qty-btn {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        border: none;
        background: #fff;
        color: #4f46e5;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        transition: 0.2s;
    }
    .qty-btn:hover:not([disabled]) {
        background: #4f46e5;
        color: white;
        transform: scale(1.1);
    }
    .qty-input {
        width: 45px;
        border: none;
        background: transparent;
        text-align: center;
        font-weight: 800;
        color: #1e293b;
    }

    .divider {
        height: 1px;
        background: linear-gradient(to right, transparent, #e2e8f0, transparent);
    }

    /* Hover Shadow Button Trash */
    .hover-shadow:hover {
        background-color: #fee2e2 !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        transform: rotate(5deg);
    }

    .btn-primary {
        background: #4f46e5;
        border: none;
        transition: all 0.3s ease;
    }
    .btn-primary:hover:not(.disabled) {
        background: #4338ca;
        transform: translateY(-3px);
        box-shadow: 0 20px 25px -5px rgba(79, 70, 229, 0.4) !important;
    }

    .sticky-top { z-index: 10; }

    @media (max-width: 991px) {
        .sticky-top { position: relative !important; top: 0 !important; }
    }
</style>
@endsection