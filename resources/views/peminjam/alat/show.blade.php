@extends('layouts.peminjam')

@section('content')
{{-- Gunakan container-fluid dengan padding horizontal ekstra agar layout lebih lebar --}}
<div class="container-fluid px-md-5 py-5 fade-in">
    
    {{-- Breadcrumb Modern - Dibuat lebih lebar --}}
    <nav aria-label="breadcrumb" class="mb-5 px-md-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('peminjam.alat.index') }}" class="text-decoration-none text-muted">Katalog Instrumen</a></li>
            <li class="breadcrumb-item active fw-bold text-primary" aria-current="page">Detail Spesifikasi {{ $alat->nama_alat }}</li>
        </ol>
    </nav>

    <div class="row g-5 justify-content-center">
        {{-- Kolom Kiri: Visual Instrumen - Area Diperlebar --}}
        <div class="col-xl-6 col-lg-6">
            <div class="card border-0 shadow-lg rounded-5 overflow-hidden sticky-top" style="top: 40px;">
                <div class="position-relative">
                    {{-- Tinggi Wrapper ditingkatkan dari 400px ke 550px agar lebih panjang ke bawah --}}
                    <div class="main-image-wrapper p-5 bg-white d-flex align-items-center justify-content-center" style="height: 550px;">
                        @if($alat->gambar)
                            <img src="{{ asset('storage/'.$alat->gambar) }}" class="img-fluid main-alat-img" alt="{{ $alat->nama_alat }}">
                        @else
                            <img src="{{ asset('images/no-image.png') }}" class="img-fluid main-alat-img opacity-50" alt="No Image">
                        @endif
                    </div>
                    
                    {{-- Status Badge Melayang --}}
                    <div class="position-absolute top-0 end-0 m-4">
                        <span class="badge {{ $alat->status == 'tersedia' ? 'bg-success' : 'bg-warning text-dark' }} px-5 py-3 rounded-pill shadow-lg fw-extrabold border-0 fs-6">
                             {{ strtoupper($alat->status) }}
                        </span>
                    </div>
                </div>
                {{-- Footer Visual diperbesar --}}
                <div class="card-footer bg-light border-0 p-5 text-center">
                    <div class="d-flex justify-content-center gap-5">
                        <div class="text-center">
                            <i class="bi bi-shield-check text-primary display-6 d-block mb-2"></i>
                            <span class="fw-bold text-dark d-block">Kualitas Terjamin</span>
                            <small class="text-muted">Lulus inspeksi standar studio</small>
                        </div>
                        <div class="vr opacity-25"></div>
                        <div class="text-center">
                            <i class="bi bi-stars text-primary display-6 d-block mb-2"></i>
                            <span class="fw-bold text-dark d-block">Kondisi Prima</span>
                            <small class="text-muted">Siap menunjang performa</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Detail & Aksi - Diperlebar --}}
        <div class="col-xl-6 col-lg-6">
            <div class="detail-content ps-xl-5">
                <div class="mb-4">
                    <span class="badge bg-primary-soft text-primary px-4 py-2 rounded-pill fw-bold fs-6 mb-3">
                        <i class="bi bi-music-note-list me-2"></i>{{ strtoupper($alat->kategori->nama_kategori ?? 'INSTRUMEN') }}
                    </span>
                    <h1 class="display-3 fw-black text-dark mb-3" style="letter-spacing: -3px; line-height: 0.9;">{{ $alat->nama_alat }}</h1>
                </div>

                {{-- Stats Cards - Diperbesar dimensinya --}}
                <div class="row g-4 mb-5">
                    <div class="col-sm-6">
                        <div class="p-4 bg-white rounded-5 shadow-sm border-0 d-flex align-items-center gap-4 transition-all hover-up">
                            <div class="icon-box-large bg-primary-soft text-primary">
                                <i class="bi bi-archive-fill"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block fw-bold text-uppercase" style="letter-spacing: 1px;">Stok Ready</small>
                                <span class="fw-black fs-2">{{ $alat->stok }}</span> <small class="text-muted fw-bold">Unit</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-4 bg-white rounded-5 shadow-sm border-0 d-flex align-items-center gap-4 transition-all hover-up">
                            <div class="icon-box-large bg-danger-soft text-danger">
                                <i class="bi bi-geo-fill"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block fw-bold text-uppercase" style="letter-spacing: 1px;">Lokasi Studio</small>
                                <span class="fw-black fs-3">{{ $alat->lokasi ?? 'Studio A' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Deskripsi Card - Lebih Panjang --}}
                <div class="card border-0 shadow-sm rounded-5 mb-5 bg-white overflow-hidden">
                    <div class="card-body p-5">
                        <h4 class="fw-bold mb-4 text-dark d-flex align-items-center">
                            <i class="bi bi-text-left me-3 text-primary"></i>Spesifikasi Lengkap
                        </h4>
                        <p class="text-muted lh-lg fs-5 mb-0">
                            {{ $alat->deskripsi ?? 'Instrumen musik profesional ini merupakan koleksi premium kami yang dirawat secara berkala oleh teknisi ahli. Memiliki output suara yang jernih dan kualitas hardware yang sangat stabil untuk kebutuhan rekaman maupun latihan intensif.' }}
                        </p>
                    </div>
                </div>

                {{-- Panel Aturan - Gradasi lebih lebar --}}
                <div class="p-5 rounded-5 mb-5 border-0 shadow-lg position-relative overflow-hidden" style="background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%); color: white;">
                    <div class="row align-items-center position-relative" style="z-index: 2;">
                        <div class="col-md-9">
                            <h3 class="fw-bold mb-2">Peminjaman Tanpa Biaya</h3>
                            <p class="fs-5 mb-0 opacity-90">Nikmati akses fasilitas studio secara gratis dengan syarat menjaga kebersihan dan keamanan alat.</p>
                        </div>
                        <div class="col-md-3 text-end d-none d-md-block">
                            <i class="bi bi-check-all display-1 opacity-25"></i>
                        </div>
                    </div>
                    {{-- Dekorasi Abstract --}}
                    <div class="position-absolute translate-middle-y" style="right: -50px; top: 50%; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                </div>

                {{-- CTA Form - Diperlebar tombolnya --}}
                <div class="action-panel p-2 bg-white rounded-pill shadow-sm mb-5">
                    <form action="{{ route('peminjam.alat.storeToCart', $alat->id) }}" method="POST">
                        @csrf
                        <div class="row g-2 align-items-center">
                            <div class="col-md-4">
                                <div class="d-flex align-items-center justify-content-center px-4">
                                    <label class="fw-black text-muted me-3">JUMLAH</label>
                                    <input type="number" name="jumlah" class="form-control border-0 fw-black text-primary fs-4 text-center" value="1" min="1" max="{{ $alat->stok }}" style="width: 80px;">
                                </div>
                            </div>
                            <div class="col-md-8 text-end">
                                <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill py-4 fw-black fs-5 shadow-lg d-flex align-items-center justify-content-center gap-3" @if($alat->stok <= 0) disabled @endif>
                                    <i class="bi bi-cart-plus-fill fs-3"></i> AJUKAN PEMINJAMAN SEKARANG
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="text-center pb-5">
                    <a href="{{ route('peminjam.alat.index') }}" class="text-decoration-none text-muted fs-6 fw-bold hover-link transition-all">
                        <i class="bi bi-arrow-left-circle me-2"></i> Kembali ke Katalog Instrumen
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

    .fw-black { font-weight: 800; }
    .bg-primary-soft { background-color: #eef2ff; }
    .bg-danger-soft { background-color: #fff1f2; }
    
    .container-fluid { max-width: 1600px; }

    .main-image-wrapper {
        transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    
    .main-alat-img {
        max-height: 90%;
        object-fit: contain;
        filter: drop-shadow(0 20px 40px rgba(0,0,0,0.15));
        transition: transform 0.5s ease;
    }

    .card:hover .main-alat-img {
        transform: scale(1.05) rotate(-2deg);
    }

    .icon-box-large {
        width: 70px;
        height: 70px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
    }

    .hover-up:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.05) !important;
    }

    .btn-primary {
        background: #4f46e5;
        border: none;
    }

    .btn-primary:hover:not(:disabled) {
        background: #3730a3;
        transform: scale(1.02);
        box-shadow: 0 15px 35px rgba(79, 70, 229, 0.4) !important;
    }

    .transition-all { transition: all 0.3s ease; }

    .sticky-top { z-index: 10; }

    @media (max-width: 991px) {
        .main-image-wrapper { height: 350px !important; }
        .sticky-top { position: relative !important; top: 0 !important; }
        .display-3 { font-size: 2.5rem; }
    }
</style>
@endsection