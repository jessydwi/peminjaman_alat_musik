@extends('layouts.peminjam')

@section('content')
<style>
    /* Styling Header & Search */
    .hero-section {
        background: white;
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
    }
    
    /* Card Styling */
    .alat-card {
        border: none;
        background: #ffffff;
        border-radius: 24px;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        position: relative;
    }
    
    .alat-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(99, 102, 241, 0.15) !important;
    }

    .img-container {
        position: relative;
        padding: 12px;
    }

    .card-img-top {
        border-radius: 20px;
        height: 200px;
        object-fit: cover;
    }

    /* Badge Glassmorphism */
    .badge-status {
        position: absolute;
        top: 25px;
        right: 25px;
        backdrop-filter: blur(8px);
        background: rgba(255, 255, 255, 0.8);
        color: var(--dark-navy);
        padding: 6px 14px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.7rem;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .price-tag {
        color: var(--primary);
        font-weight: 800;
        font-size: 1.1rem;
    }

    .btn-add-cart {
        background: var(--primary);
        border: none;
        border-radius: 14px;
        padding: 10px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-add-cart:hover {
        background: #4f46e5;
        box-shadow: 0 8px 15px rgba(99, 102, 241, 0.3);
    }

    .input-qty {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        text-align: center;
        width: 60px;
        font-weight: 600;
    }
    
    .category-pill {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #94a3b8;
        font-weight: 700;
    }
</style>

<div class="hero-section d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div>
        <h2 class="fw-bold mb-1"><i class="bi bi-stars text-warning me-2"></i>Eksplorasi Instrumen</h2>
        <p class="text-muted mb-0">Temukan alat musik terbaik untuk mendukung kreativitas Anda.</p>
    </div>
    <div class="d-flex gap-2">
        {{-- FORM PENCARIAN --}}
        <form action="{{ route('peminjam.alat.index') }}" method="GET" class="d-flex gap-2">
            <div class="input-group">
                <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control bg-light border-0" 
                       placeholder="Cari gitar, drum..." value="{{ request('search') }}">
                
                {{-- Tombol Cari (Opsional, atau bisa tekan Enter) --}}
                <button type="submit" class="btn btn-primary px-3 shadow-sm border-0">Cari</button>
            </div>
            
            {{-- Tombol Reset (Muncul hanya jika sedang mencari) --}}
            @if(request('search'))
                <a href="{{ route('peminjam.alat.index') }}" class="btn btn-light rounded-pill border shadow-sm">
                    <i class="bi bi-arrow-clockwise"></i>
                </a>
            @endif
        </form>
    </div>
</div>

{{-- ALERT --}}
@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-4 fade show">{{ session('success') }}</div>
@endif

<div class="row g-4">
    @forelse ($alats as $alat)
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm alat-card">
                <div class="img-container">
                    <img src="{{ $alat->gambar ? asset('storage/' . $alat->gambar) : 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?q=80&w=2070&auto=format&fit=crop' }}"
                         class="card-img-top" alt="{{ $alat->nama_alat }}">
                    
                    <div class="badge-status">
                        <i class="bi bi-circle-fill me-1 {{ $alat->status === 'tersedia' ? 'text-success' : 'text-danger' }}" style="font-size: 0.5rem;"></i>
                        {{ strtoupper($alat->status) }}
                    </div>
                </div>

                <div class="card-body px-4 pt-0">
                    <span class="category-pill">{{ $alat->kategori->nama_kategori ?? 'Instrumen' }}</span>
                    <h5 class="card-title fw-bold mb-2 text-dark">{{ $alat->nama_alat }}</h5>
                    <p class="text-muted small mb-3">{{ Str::limit($alat->deskripsi, 55) }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="price-tag">
                            <small class="text-muted fw-normal" style="font-size: 0.7rem;">Stok:</small> 
                            {{ $alat->stok }} <small class="fw-normal text-muted">unit</small>
                        </div>
                        <a href="{{ route('peminjam.alat.show', $alat->id) }}" class="btn btn-light btn-sm rounded-pill px-3 fw-bold">Detail</a>
                    </div>

                    <form action="{{ route('peminjam.alat.storeToCart', $alat->id) }}" method="POST">
                        @csrf
                        <div class="d-flex gap-2 align-items-center">
                            <input type="number" name="jumlah" class="form-control form-control-sm input-qty"
                                   value="1" min="1" max="{{ $alat->stok }}">
                            
                            <button type="submit" class="btn btn-add-cart btn-sm text-white flex-grow-1"
                                    @if($alat->stok <= 0) disabled @endif>
                                @if($alat->stok > 0)
                                    <i class="bi bi-plus-lg me-1"></i> Pinjam Alat
                                @else
                                    Habis
                                @endif
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <img src="https://illustrations.popsy.co/amber/musician.svg" alt="Empty" style="width: 250px;" class="mb-4">
            <h4 class="fw-bold">Belum ada alat musik</h4>
            <p class="text-muted">Maaf, saat ini koleksi instrumen kami sedang tidak tersedia.</p>
        </div>
    @endforelse
</div>
@endsection