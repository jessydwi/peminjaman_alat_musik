@extends('layouts.peminjam')

@section('content')
<div class="container-fluid px-md-5 py-5 fade-in">
    {{-- Header Section --}}
    <div class="row mb-5 align-items-center px-md-4">
        <div class="col-md-8">
            <h1 class="display-4 fw-extrabold text-dark mb-2" style="letter-spacing: -2px;">
                <i class="bi bi-cart3 text-primary me-3"></i>Keranjang Pinjaman
            </h1>
            <p class="fs-4 text-muted mb-0">Tinjau kembali daftar instrumen pilihanmu sebelum diproses.</p>
        </div>
        <div class="col-md-4 text-md-end mt-4 mt-md-0">
            <a href="{{ route('peminjam.alat.index') }}" class="btn btn-lg btn-outline-primary rounded-pill px-5 py-3 fw-bold shadow-sm transition-all">
                <i class="bi bi-plus-circle me-2"></i>Tambah Alat Lainnya
            </a>
        </div>
    </div>

    <div class="row g-5 justify-content-center">
        {{-- Keranjang List --}}
        <div class="col-xl-9 col-lg-8">
            @if($keranjang->isEmpty())
                <div class="card border-0 shadow-sm rounded-5 p-5 text-center bg-white">
                    <div class="py-5">
                        <img src="https://illustrations.popsy.co/amber/shopping-cart.svg" alt="Empty Cart" style="width: 350px;" class="mb-4">
                        <h1 class="fw-bold mt-3">Wah, keranjangmu kosong!</h1>
                        <p class="fs-4 text-muted px-md-5">Sepertinya kamu belum memilih instrumen musik apapun.</p>
                        <a href="{{ route('peminjam.alat.index') }}" class="btn btn-primary btn-lg rounded-pill px-5 py-3 mt-4 fw-bold shadow">
                            Mulai Cari Alat Musik
                        </a>
                    </div>
                </div>
            @else
                <div class="d-flex flex-column gap-5">
                    @foreach($keranjang as $item)
                        <div class="card border-0 shadow-lg rounded-5 overflow-hidden cart-item-card bg-white p-2">
                            <div class="card-body p-0">
                                <div class="row g-0 align-items-center">
                                    {{-- Image --}}
                                    <div class="col-md-4 p-5 bg-light d-flex align-items-center justify-content-center" style="min-height: 280px;">
                                        <div class="image-wrapper shadow-sm rounded-5 bg-white p-4 w-100 h-100 d-flex align-items-center justify-content-center">
                                            <img src="{{ $item->alat->gambar ? asset('storage/' . $item->alat->gambar) : asset('images/no-image.png') }}"
                                                 alt="{{ $item->alat->nama_alat }}"
                                                 class="img-fluid rounded-4" 
                                                 style="max-height: 200px; width: auto; object-fit: contain;">
                                        </div>
                                    </div>
                                    
                                    {{-- Info --}}
                                    <div class="col-md-5 p-5">
                                        <div class="mb-4">
                                            <span class="badge bg-primary-soft text-primary px-4 py-2 rounded-pill fw-bold fs-6 text-uppercase">
                                                <i class="bi bi-music-note-beamed me-2"></i> {{ $item->alat->kategori->nama_kategori ?? 'Instrumen' }}
                                            </span>
                                        </div>
                                        <h1 class="fw-extrabold text-dark mb-3 display-6">{{ $item->alat->nama_alat }}</h1>
                                        <div class="d-flex flex-wrap gap-3">
                                            {{-- Stok dinamis dari relasi alat --}}
                                            <span class="badge bg-light text-dark border fs-6 fw-medium px-4 py-3 rounded-pill">
                                                <i class="bi bi-box-seam me-2 text-primary"></i>
                                                Tersedia: {{ $item->alat->items->where('status', 'tersedia')->count() }} Unit
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Controls --}}
                                    <div class="col-md-3 p-5 border-start-md border-light text-center">
                                        <label class="small fw-bold text-muted text-uppercase mb-3 d-block">Jumlah Pinjam</label>
                                        
                                        <div class="d-flex align-items-center justify-content-center bg-light rounded-pill p-2 border mb-4 shadow-inner mx-auto" style="max-width: 200px;">
                                            <form action="{{ route('peminjam.keranjang.update', $item->id) }}" method="POST" class="d-flex align-items-center w-100 justify-content-between">
                                                @csrf
                                                @method('PUT')
                                                {{-- Button Decrease --}}
                                                <button type="submit" name="action" value="decrease" class="btn btn-white shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;" {{ $item->jumlah <= 1 ? 'disabled' : '' }}>
                                                    <i class="bi bi-dash-lg fs-4"></i>
                                                </button>
                                                
                                                <span class="fw-black text-dark fs-3">{{ $item->jumlah }}</span>
                                                
                                                {{-- Button Increase --}}
                                                <button type="submit" name="action" value="increase" class="btn btn-white shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                    <i class="bi bi-plus-lg fs-4"></i>
                                                </button>
                                            </form>
                                        </div>

                                        {{-- Remove Item --}}
                                        <form action="{{ route('peminjam.keranjang.remove', $item->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-link text-danger text-decoration-none fw-bold fs-6 py-2 px-4 rounded-pill transition-all hover-danger" onclick="return confirm('Hapus instrumen ini?')">
                                                <i class="bi bi-trash3 me-2"></i>Hapus Item
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Summary Panel --}}
        @if(!$keranjang->isEmpty())
        <div class="col-xl-3 col-lg-4">
            <div class="card border-0 shadow-lg rounded-5 sticky-top overflow-hidden" style="top: 40px;">
                <div class="card-body p-5 text-white d-flex flex-column justify-content-between" style="background: linear-gradient(165deg, #6366f1 0%, #4338ca 100%); min-height: 450px;">
                    <div>
                        <h2 class="fw-bold mb-5 border-bottom border-white border-opacity-25 pb-3">Ringkasan</h2>
                        
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fs-5 opacity-80">Total Unit</span>
                            <span class="display-6 fw-bold">{{ $keranjang->sum('jumlah') }}</span>
                        </div>
                        
                        <div class="mb-5 p-4 bg-white bg-opacity-10 rounded-4 border border-white border-opacity-10">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fs-5 opacity-80">Biaya Pinjam</span>
                                <span class="badge bg-success px-4 py-2 rounded-pill fs-6 fw-bold">GRATIS</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-auto">
                        <div class="d-flex gap-3 mb-5 p-3 rounded-4 bg-dark bg-opacity-10 text-start">
                            <i class="bi bi-shield-check fs-2 text-warning"></i>
                            <p class="small mb-0 opacity-90 lh-base">Unit fisik akan secara otomatis dialokasikan saat Anda menekan tombol checkout di tahap berikutnya.</p>
                        </div>

                        <a href="{{ route('peminjam.keranjang.checkoutForm') }}" class="btn btn-white btn-lg w-100 rounded-pill py-4 fw-extrabold text-primary shadow-lg transform-hover fs-5">
                            Lanjut Checkout <i class="bi bi-arrow-right-short fs-3 ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #f1f5f9;
    }

    /* Utilitas Lebar & Panjang */
    .container-fluid { max-width: 1600px; }
    .fw-extrabold { font-weight: 800; }
    .fw-black { font-weight: 900; }

    .cart-item-card {
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        border: 1px solid rgba(0,0,0,0.05) !important;
    }

    .cart-item-card:hover {
        transform: scale(1.01);
        box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.12) !important;
    }

    .image-wrapper {
        transition: all 0.5s ease;
    }

    .cart-item-card:hover .image-wrapper {
        transform: scale(1.05);
    }

    .btn-white {
        background: white;
        color: #4f46e5;
        border: none;
    }

    .btn-white:hover {
        background: #f8fafc;
        color: #4338ca;
        transform: translateY(-3px);
    }

    .hover-danger:hover {
        background-color: #fff1f2;
        color: #e11d48 !important;
    }

    .bg-primary-soft { background-color: #eef2ff; }

    .shadow-inner {
        box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.05);
    }

    .transition-all { transition: all 0.3s ease; }

    @media (min-width: 768px) {
        .border-start-md {
            border-left: 2px solid #f1f5f9 !important;
        }
    }

    .fade-in {
        animation: fadeIn 0.8s cubic-bezier(0.39, 0.575, 0.565, 1) both;
    }

    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection