@extends('layouts.admin')

@section('title', 'Detail ' . $alat->nama_alat)

@section('content')
<div class="container-fluid py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.alat.index') }}" class="text-decoration-none text-muted">Daftar Alat</a></li>
            <li class="breadcrumb-item active fw-bold text-primary" aria-current="page">Detail Instrumen</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-dark mb-1">{{ $alat->nama_alat }}</h1>
            <p class="text-muted"><i class="bi bi-tag-fill me-2"></i>SKU Prefix: <span class="badge bg-light text-primary border">{{ $alat->prefix }}</span></p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.alat.index') }}" class="btn btn-white shadow-sm border px-4 rounded-3">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
            <a href="{{ route('admin.alat.edit', $alat->id) }}" class="btn btn-warning px-4 rounded-3 shadow-sm">
                <i class="bi bi-pencil-square me-2"></i>Edit Data
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden p-3 bg-white">
                <div class="main-image-wrapper rounded-4 bg-light">
                    <img src="{{ $alat->gambar ? asset('storage/'.$alat->gambar) : 'https://ui-avatars.com/api/?name='.urlencode($alat->nama_alat).'&background=f3e8ff&color=6b46c1&size=512' }}" 
                         class="img-fluid main-alat-image" 
                         alt="{{ $alat->nama_alat }}">
                </div>
                
                <div class="card-body px-2 mt-3">
                    <h6 class="fw-bold text-dark mb-3">Deskripsi Produk</h6>
                    <p class="text-muted leading-relaxed">
                        {{ $alat->deskripsi ?? 'Pemilik belum menambahkan deskripsi untuk instrumen ini.' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-xl-7">
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3 text-center h-100">
                        <small class="text-muted d-block mb-1">Status Utama</small>
                        <span class="badge rounded-pill fs-6 
                            {{ $alat->status == 'tersedia' ? 'bg-soft-success text-success' : ($alat->status == 'dipinjam' ? 'bg-soft-warning text-warning' : 'bg-soft-danger text-danger') }}">
                            <i class="bi bi-circle-fill me-2 small"></i>{{ ucfirst($alat->status) }}
                        </span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3 text-center h-100">
                        <small class="text-muted d-block mb-1">Total Unit</small>
                        <span class="fs-5 fw-bold text-dark">{{ $alat->stok }} <small class="fw-normal">Pcs</small></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3 text-center h-100">
                        <small class="text-muted d-block mb-1">Kategori</small>
                        <span class="fs-6 fw-bold text-primary">{{ $alat->kategori->nama_kategori ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-info-circle me-2 text-primary"></i>Informasi Teknis</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <tbody>
                            <tr>
                                <td class="ps-4 py-3 text-muted" width="30%">Lokasi Fisik</td>
                                <td class="py-3 fw-semibold"><i class="bi bi-geo-alt me-2 text-danger"></i>{{ $alat->lokasi ?? 'Belum Diatur' }}</td>
                            </tr>
                            <tr>
                                <td class="ps-4 py-3 text-muted">Dibuat Pada</td>
                                <td class="py-3">{{ $alat->created_at->format('d M Y, H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-upc me-2 text-primary"></i>Daftar Kode Unik Barang</h5>
                    <span class="badge bg-primary rounded-pill">{{ $alat->items->count() }} Item</span>
                </div>
                <div class="card-body p-4">
                    <div class="row row-cols-2 row-cols-md-3 g-2">
                        @forelse($alat->items as $item)
                            <div class="col">
                                <div class="item-code-card p-2 border rounded-3 text-center">
                                    <code class="d-block fw-bold text-dark mb-1" style="font-size: 0.9rem;">{{ $item->kode_barang }}</code>
                                    <span class="badge {{ $item->status == 'tersedia' ? 'bg-success' : 'bg-secondary' }}" style="font-size: 0.65rem;">
                                        {{ strtoupper($item->status) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-3">
                                <span class="text-muted small">Tidak ada item terdeteksi.</span>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f8fafc; }
    
    /* Image Display */
    .main-image-wrapper {
        height: 350px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        transition: 0.3s;
    }
    .main-alat-image {
        max-height: 100%;
        object-fit: contain;
        filter: drop-shadow(0 10px 15px rgba(0,0,0,0.1));
    }
    .main-image-wrapper:hover {
        background-color: #f1f5f9;
    }

    /* Soft Badges */
    .bg-soft-success { background-color: #ecfdf5; color: #10b981; }
    .bg-soft-warning { background-color: #fffbeb; color: #f59e0b; }
    .bg-soft-danger { background-color: #fef2f2; color: #ef4444; }

    /* Item Code Styles */
    .item-code-card {
        background-color: #ffffff;
        transition: all 0.2s;
        border-color: #e2e8f0 !important;
    }
    .item-code-card:hover {
        border-color: #6b46c1 !important;
        background-color: #faf5ff;
        transform: translateY(-2px);
    }

    /* Typography */
    .leading-relaxed { line-height: 1.6; }
    
    .btn-white {
        background: white;
        color: #64748b;
    }
    .btn-white:hover {
        background: #f8fafc;
        color: #334155;
    }
</style>
@endsection