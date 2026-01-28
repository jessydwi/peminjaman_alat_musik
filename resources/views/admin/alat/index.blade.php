@extends('layouts.admin')

@section('title', 'Katalog Alat Musik - Melody Admin')

@section('content')
<div class="container-fluid py-4">
    {{-- Header Section --}}
    <div class="row align-items-end mb-4 g-3">
        <div class="col-lg-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item small"><a href="#" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item small active text-primary fw-bold" aria-current="page">Katalog Alat</li>
                </ol>
            </nav>
            <h2 class="fw-bold text-dark mb-1"><i class="bi bi-instrument-fill me-2 text-primary"></i>Katalog Instrumen</h2>
            <p class="text-muted mb-0 small">
                Menampilkan <span class="fw-bold text-dark">{{ $alats->total() }}</span> total instrumen 
                @if(request('search')) untuk pencarian <mark class="px-2">"{{ request('search') }}"</mark> @endif
            </p>
        </div>
        <div class="col-lg-6">
            <div class="d-flex flex-column flex-md-row justify-content-lg-end gap-3">
                {{-- Form Pencarian Terintegrasi --}}
                <form action="{{ route('admin.alat.index') }}" method="GET" class="flex-grow-1" style="max-width: 400px;">
                    <div class="input-group shadow-sm border-0">
                        <span class="input-group-text bg-white border-0 ps-3">
                            <i class="bi bi-search text-primary"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               class="form-control border-0 py-2 shadow-none" 
                               placeholder="Cari nama, kode, atau lokasi...">
                        @if(request('search'))
                            <a href="{{ route('admin.alat.index') }}" class="input-group-text bg-white border-0 pe-3 text-decoration-none">
                                <i class="bi bi-x-circle-fill text-muted"></i>
                            </a>
                        @endif
                    </div>
                </form>
                <a href="{{ route('admin.alat.create') }}" class="btn btn-primary rounded-3 px-4 shadow-sm fw-bold">
                    <i class="bi bi-plus-lg me-2"></i>Tambah Alat
                </a>
            </div>
        </div>
    </div>

    {{-- Alert Section --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center fade show" role="alert">
            <i class="bi bi-check-circle-fill me-3 fs-5"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Grid Katalog --}}
    <div class="row g-4">
        @forelse ($alats as $alat)
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden alat-card border-top border-4 {{ $alat->status === 'tersedia' ? 'border-success' : ($alat->status === 'dipinjam' ? 'border-warning' : 'border-danger') }}">
                    
                    {{-- Image & Badge Section --}}
                    <div class="position-relative card-img-wrapper bg-light">
                        <img src="{{ $alat->gambar ? asset('storage/' . $alat->gambar) : 'https://ui-avatars.com/api/?name='.urlencode($alat->nama_alat).'&background=f3f4f6&color=6366f1&size=512' }}" 
                             class="card-img-top" alt="{{ $alat->nama_alat }}">
                        
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge bg-white text-dark shadow-sm border rounded-pill px-3 py-2 fw-bold" style="font-size: 0.7rem;">
                                <i class="bi bi-hash text-primary me-1"></i>{{ $alat->prefix }}
                            </span>
                        </div>

                        {{-- Action Buttons on Hover --}}
                        <div class="card-action-overlay">
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.alat.show', $alat->id) }}" class="btn btn-white btn-icon shadow" title="Detail">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="{{ route('admin.alat.edit', $alat->id) }}" class="btn btn-white btn-icon shadow text-warning" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.alat.destroy', $alat->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-white btn-icon shadow text-danger" onclick="return confirm('Hapus data ini?')" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Body Section --}}
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-soft-primary text-primary px-2 py-1 rounded small">{{ $alat->kategori->nama_kategori ?? 'Tanpa Kategori' }}</span>
                                <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $alat->lokasi ?? '-' }}</small>
                            </div>
                            <h5 class="fw-bold text-dark text-truncate mb-0" title="{{ $alat->nama_alat }}">{{ $alat->nama_alat }}</h5>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <div class="p-2 bg-light rounded-3 text-center">
                                    <small class="d-block text-muted" style="font-size: 0.65rem;">TERSEDIA</small>
                                    <span class="fw-bold text-success">{{ $alat->stok_tersedia ?? $alat->stok }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 bg-light rounded-3 text-center">
                                    <small class="d-block text-muted" style="font-size: 0.65rem;">DIPINJAM</small>
                                    <span class="fw-bold text-warning">{{ $alat->stok_dipinjam ?? 0 }}</span>
                                </div>
                            </div>
                        </div>

                        <p class="text-muted small mb-0 line-clamp-2" style="min-height: 2.5rem;">
                            {{ $alat->deskripsi ?? 'Instrumen berkualitas untuk kebutuhan performa Anda.' }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="py-5 bg-white rounded-4 shadow-sm border-2 border-dashed">
                    <i class="bi bi-search display-1 text-light"></i>
                    <h4 class="fw-bold mt-4">Data Tidak Ditemukan</h4>
                    <p class="text-muted">Maaf, kami tidak dapat menemukan hasil untuk "{{ request('search') }}"</p>
                    <a href="{{ route('admin.alat.index') }}" class="btn btn-outline-primary rounded-pill px-4">Lihat Semua Alat</a>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination Section --}}
    <div class="mt-5 d-flex justify-content-center">
        {{ $alats->links() }}
    </div>
</div>

<style>
    /* Global Background */
    body { background-color: #f8fafc; }

    /* Card Styling */
    .alat-card { transition: all 0.3s ease; }
    .alat-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; }

    /* Image Wrapper */
    .card-img-wrapper { height: 220px; overflow: hidden; display: flex; align-items: center; justify-content: center; }
    .card-img-top { width: 100%; height: 100%; object-fit: contain; padding: 15px; transition: transform 0.5s ease; }
    .alat-card:hover .card-img-top { transform: scale(1.08); }

    /* Hover Actions */
    .card-action-overlay {
        position: absolute; top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0, 0, 0, 0.2);
        backdrop-filter: blur(2px);
        display: flex; align-items: center; justify-content: center;
        opacity: 0; transition: opacity 0.3s ease;
    }
    .alat-card:hover .card-action-overlay { opacity: 1; }

    /* Icon Buttons */
    .btn-white { background: white; border: none; }
    .btn-white:hover { background: #f8fafc; transform: scale(1.1); }
    .btn-icon { width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }

    /* Utility */
    .bg-soft-primary { background-color: #eef2ff; }
    .line-clamp-2 {
        display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2;
        line-clamp: 2; overflow: hidden;
    }
    
    /* Pagination Customization */
    .pagination { gap: 5px; }
    .page-item .page-link { border: none; border-radius: 8px; color: #64748b; font-weight: 600; }
    .page-item.active .page-link { 
        background-color: #6366f1; 
        color: white; 
        box-shadow: 0 4px 6px rgba(99, 102, 241, 0.2); /* Properti yang benar */
    }
    </style>
@endsection