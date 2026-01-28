@extends('layouts.petugas')

@section('page-title', 'Katalog Instrumen Musik')

@section('content')
<div class="container-fluid fade-in">
    
    {{-- Header Section dengan Filter Pencarian --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 gap-3">
        <div>
            <p class="text-muted mb-0">
                @if($search)
                    Hasil pencarian untuk: <strong>"{{ $search }}"</strong> 
                    <a href="{{ route('petugas.alat.index') }}" class="text-decoration-none ms-2 small text-danger">Hapus Filter</a>
                @else
                    Pilih instrumen berkualitas untuk kebutuhan peminjaman.
                @endif
            </p>
        </div>
        
        <div class="d-flex gap-2">
            {{-- Form Pencarian --}}
            <form action="{{ route('petugas.alat.index') }}" method="GET" class="d-flex gap-2">
                <div class="input-group shadow-sm rounded-pill overflow-hidden" style="max-width: 300px;">
                    <span class="input-group-text border-0 bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-0" 
                        placeholder="Cari alat musik..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary border-0 px-3">Cari</button>
                </div>
            </form>

            <a href="{{ route('petugas.keranjang.index') }}" class="btn btn-dark rounded-pill px-4 position-relative shadow">
                <i class="bi bi-cart3 me-2"></i> Keranjang
            </a>
        </div>
    </div>
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 fade show d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-3 fs-4"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        @forelse ($alats as $alat)
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                <div class="card h-100 instrument-card border-0 shadow-sm rounded-4 overflow-hidden">
                    {{-- Image Container dengan Overlay Status --}}
                    <div class="position-relative overflow-hidden group">
                        <img src="{{ $alat->gambar ? asset('storage/' . $alat->gambar) : asset('images/no-image.png') }}"
                             class="card-img-top instrument-img" alt="{{ $alat->nama_alat }}">
                        
                        {{-- Badge Status Mengambang --}}
                        <div class="position-absolute top-0 start-0 m-3">
                            @if($alat->stok > 0)
                                <span class="badge bg-white text-success shadow-sm px-3 py-2 rounded-pill fw-bold" style="font-size: 0.7rem;">
                                    <i class="bi bi-check-circle-fill me-1"></i> TERSEDIA
                                </span>
                            @else
                                <span class="badge bg-white text-danger shadow-sm px-3 py-2 rounded-pill fw-bold" style="font-size: 0.7rem;">
                                    <i class="bi bi-x-circle-fill me-1"></i> HABIS
                                </span>
                            @endif
                        </div>

                        {{-- Hover Overlay Buttons --}}
                        <div class="instrument-overlay d-flex align-items-center justify-content-center">
                            <a href="{{ route('petugas.alat.show', $alat->id) }}" class="btn btn-light rounded-circle p-3 mx-1 shadow">
                                <i class="bi bi-eye-fill text-primary fs-5"></i>
                            </a>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="fw-bold mb-0 text-dark" style="letter-spacing: -0.5px;">{{ $alat->nama_alat }}</h5>
                            <span class="text-primary fw-bold" style="font-size: 0.9rem;">#{{ $loop->iteration }}</span>
                        </div>
                        
                        <p class="text-muted mb-4" style="font-size: 0.85rem; line-height: 1.6;">
                            {{ Str::limit($alat->deskripsi, 60) }}
                        </p>

                        <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                            <div class="d-flex flex-column">
                                <span class="text-muted small fw-semibold uppercase" style="letter-spacing: 1px; font-size: 0.65rem;">STOK READY</span>
                                <span class="fw-bold text-dark fs-5">{{ $alat->stok }} <small class="text-muted fw-normal" style="font-size: 0.75rem;">Unit</small></span>
                            </div>
                            <div class="text-end">
                                <span class="text-muted small fw-semibold d-block" style="font-size: 0.65rem;">KONDISI</span>
                                <span class="badge bg-primary-soft text-primary rounded-pill">{{ ucfirst($alat->status) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-white border-0 p-4 pt-0">
                        <form action="{{ route('petugas.alat.storeToCart', $alat->id) }}" method="POST">
                            @csrf
                            {{-- Gunakan ternary class untuk kontrol tampilan --}}
                            <button type="submit" 
                                    class="btn btn-primary w-100 rounded-pill py-2-5 fw-bold d-flex align-items-center justify-content-center gap-2 {{ $alat->stok <= 0 ? 'disabled opacity-50' : '' }}"
                                    {{ $alat->stok <= 0 ? 'disabled' : '' }}>
                                <i class="bi bi-plus-circle-fill"></i> Pinjam Alat
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="py-5 bg-white rounded-4 shadow-sm border">
                    <i class="bi bi-inbox text-muted display-1"></i>
                    <h4 class="mt-4 fw-bold text-dark">Alat Tidak Ditemukan</h4>
                    <p class="text-muted">Belum ada instrumen yang tersedia di katalog saat ini.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<style>
    /* Card Interaction */
    .instrument-card {
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        border: 1px solid #f1f5f9 !important;
    }

    .instrument-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02) !important;
    }

    /* Image Effect */
    .instrument-img {
        height: 220px;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .instrument-card:hover .instrument-img {
        transform: scale(1.1);
    }

    /* Overlay effect */
    .instrument-overlay {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.4);
        backdrop-filter: blur(2px);
        opacity: 0;
        transition: all 0.3s ease;
    }

    .instrument-card:hover .instrument-overlay {
        opacity: 1;
    }

    /* Button Styling */
    .py-2-5 {
        padding-top: 0.7rem;
        padding-bottom: 0.7rem;
    }

    .bg-primary-soft {
        background-color: rgba(99, 102, 241, 0.1);
    }

    /* Fade In Animation */
    .fade-in {
        animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection