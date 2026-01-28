@extends('layouts.petugas')

@section('page-title', 'Spesifikasi Instrumen')

@section('content')
<div class="container-fluid fade-in">
    
    {{-- Breadcrumb & Back Action --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('petugas.alat.index') }}" class="text-decoration-none text-muted">Katalog</a></li>
            <li class="breadcrumb-item active fw-bold text-primary" aria-current="page">Detail {{ $alat->nama_alat }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        {{-- Kolom Kiri: Galeri Gambar --}}
        <div class="col-xl-5 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden sticky-top" style="top: 100px;">
                <div class="position-relative">
                    <div class="main-image-wrapper p-4 bg-white d-flex align-items-center justify-content-center">
                        @if($alat->gambar)
                            <img src="{{ asset('storage/'.$alat->gambar) }}" class="img-fluid main-alat-img" alt="{{ $alat->nama_alat }}">
                        @else
                            <img src="{{ asset('images/no-image.png') }}" class="img-fluid main-alat-img opacity-50" alt="No Image">
                        @endif
                    </div>
                    {{-- Floating Status Badge --}}
                    <div class="position-absolute top-0 end-0 m-4">
                        <span class="badge {{ $alat->status == 'tersedia' ? 'bg-success' : 'bg-warning text-dark' }} px-4 py-2 rounded-pill shadow-sm fw-bold">
                            <i class="bi bi-dot fs-4 align-middle"></i> {{ strtoupper($alat->status) }}
                        </span>
                    </div>
                </div>
                <div class="card-footer bg-light border-0 p-4 text-center">
                    <small class="text-muted d-block mb-2">Terakhir diperbarui pada</small>
                    <span class="fw-semibold text-dark">{{ $alat->updated_at->format('d M Y, H:i') }}</span>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Detail Informasi --}}
        <div class="col-xl-7 col-lg-6">
            <div class="detail-content ps-md-3">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-primary-soft text-primary px-3">{{ $alat->kategori->nama_kategori ?? 'Uncategorized' }}</span>
                    <span class="text-muted small">ID Asset: #{{ str_pad($alat->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>
                
                <h1 class="display-5 fw-bold text-dark mb-3" style="letter-spacing: -1px;">{{ $alat->nama_alat }}</h1>
                
                <div class="d-flex align-items-center gap-4 mb-4">
                    <div class="price-tag d-flex align-items-center gap-2">
                        <i class="bi bi-boxes fs-3 text-primary"></i>
                        <div>
                            <span class="d-block text-muted small fw-bold">STOK TERSEDIA</span>
                            <h4 class="mb-0 fw-bold">{{ $alat->stok }} <small class="text-muted fw-normal fs-6">Unit</small></h4>
                        </div>
                    </div>
                    <div class="vr mx-2"></div>
                    <div class="price-tag d-flex align-items-center gap-2">
                        <i class="bi bi-geo-alt fs-3 text-danger"></i>
                        <div>
                            <span class="d-block text-muted small fw-bold">LOKASI PENYIMPANAN</span>
                            <h4 class="mb-0 fw-bold">{{ $alat->lokasi ?? 'Storage 1' }}</h4>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3 text-dark">Deskripsi Instrumen</h6>
                        <p class="text-muted lh-lg mb-0">
                            {{ $alat->deskripsi ?? 'Instrumen musik profesional ini dirawat secara berkala untuk menjaga kualitas output audio terbaik bagi para pengguna.' }}
                        </p>
                    </div>
                </div>

                {{-- Tracking Data Section --}}
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="p-3 bg-white rounded-4 shadow-sm border border-light">
                            <div class="d-flex align-items-center gap-3">
                                <div class="icon-square bg-primary-soft text-primary">
                                    <i class="bi bi-upc-scan"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Asset Prefix</small>
                                    <span class="fw-bold">{{ $alat->prefix ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- List Item Identifiers --}}
                <h6 class="fw-bold mb-3 text-dark">Identifikasi Kode Barang (Serial Number)</h6>
                <div class="card border-0 shadow-sm rounded-4 mb-5">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr style="font-size: 0.75rem;">
                                        <th class="border-0 px-4 py-3 text-muted">KODE BARANG</th>
                                        <th class="border-0 py-3 text-muted">KONDISI</th>
                                        <th class="border-0 py-3 text-muted text-end px-4">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($alat->items as $item)
                                    <tr>
                                        <td class="px-4 py-3 fw-bold text-dark">{{ $item->kode_barang }}</td>
                                        <td><span class="text-muted">Good Condition</span></td>
                                        <td class="text-end px-4">
                                            <span class="badge rounded-pill {{ $item->status == 'tersedia' ? 'bg-success-soft text-success' : 'bg-danger-soft text-danger' }} px-3 py-2">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted small italic">Tidak ada rincian item terdaftar</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- CTA Buttons --}}
                <div class="d-flex gap-3 mt-auto">
                    <form action="{{ route('petugas.alat.storeToCart', $alat->id) }}" method="POST" class="flex-grow-1">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill py-3 fw-bold shadow-lg d-flex align-items-center justify-content-center gap-3">
                            <i class="bi bi-cart-plus-fill fs-4"></i> Tambahkan ke Keranjang Pinjam
                        </button>
                    </form>
                    <a href="{{ route('petugas.alat.index') }}" class="btn btn-light btn-lg rounded-pill px-4 border shadow-sm">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-primary-soft { background-color: rgba(99, 102, 241, 0.1); }
    .bg-success-soft { background-color: rgba(34, 197, 94, 0.1); }
    .bg-danger-soft { background-color: rgba(239, 68, 68, 0.1); }

    .main-image-wrapper {
        height: 450px;
        transition: 0.3s;
    }
    
    .main-alat-img {
        max-height: 100%;
        object-fit: contain;
        filter: drop-shadow(0 10px 15px rgba(0,0,0,0.1));
    }

    .icon-square {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 1.25rem;
    }

    .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
        font-size: 1.5rem;
        line-height: 0.7;
        vertical-align: middle;
    }

    .detail-content h1 {
        line-height: 1.1;
    }

    .price-tag h4 {
        letter-spacing: -0.5px;
    }

    .btn-lg {
        font-size: 1rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .btn-primary:hover {
        transform: scale(1.02);
        box-shadow: 0 15px 30px rgba(99, 102, 241, 0.4) !important;
    }

    .sticky-top {
        z-index: 10;
    }

    @media (max-width: 991px) {
        .main-image-wrapper { height: 300px; }
        .sticky-top { position: relative !important; top: 0 !important; }
    }
</style>
@endsection