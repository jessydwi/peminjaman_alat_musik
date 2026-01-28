@extends('layouts.admin')

@section('title', 'Edit Prefix: ' . $prefix->prefix)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            {{-- Breadcrumb & Kembali --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item small"><a href="{{ route('admin.kategori.index') }}" class="text-muted text-decoration-none">Konfigurasi</a></li>
                        <li class="breadcrumb-item small active text-success fw-bold" aria-current="page">Perbarui Prefix</li>
                    </ol>
                </nav>
                <a href="{{ route('admin.kategori.index') }}" class="btn btn-light btn-sm rounded-3 shadow-sm border text-muted px-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            {{-- Form Card --}}
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-body p-5">
                    <div class="text-center mb-5">
                        <div class="bg-soft-success text-success d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-pencil-square fs-2"></i>
                        </div>
                        <h3 class="fw-bold text-dark">Edit Prefix Kode</h3>
                        <p class="text-muted">Perbarui inisial kode untuk standarisasi nomor inventaris barang.</p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-soft-danger border-0 rounded-4 mb-4 small" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.prefix.update', $prefix->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="prefix" class="form-label small fw-bold text-uppercase text-muted" style="letter-spacing: 1px;">
                                Kode Prefix <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 ps-3">
                                    <i class="bi bi-upc-scan text-success"></i>
                                </span>
                                <input type="text" 
                                       class="form-control form-control-lg border-0 bg-light px-3 fw-bold @error('prefix') is-invalid @enderror" 
                                       id="prefixInput" 
                                       name="prefix" 
                                       placeholder="Misal: LT"
                                       value="{{ old('prefix', $prefix->prefix) }}" 
                                       maxlength="5"
                                       required 
                                       style="font-size: 1.1rem; text-transform: uppercase;">
                            </div>
                            <div class="form-text mt-2 small text-muted">Perubahan kode akan langsung tercermin pada label inventaris baru.</div>
                        </div>

                        {{-- Live Preview Section --}}
                        <div class="p-3 rounded-4 bg-light border border-dashed mb-4">
                            <small class="d-block text-muted mb-2 text-center text-uppercase fw-bold" style="font-size: 0.65rem;">Preview Format Kode</small>
                            <div class="text-center h4 mb-0 fw-bold text-dark">
                                <span id="previewText" class="text-success">{{ $prefix->prefix }}</span><span class="text-muted">-001</span>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-success btn-lg rounded-3 py-3 fw-bold shadow-sm">
                                <i class="bi bi-arrow-repeat me-2"></i> Perbarui Prefix
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Footer Info --}}
            <div class="text-center mt-4 text-muted small">
                Terakhir diperbarui: {{ $prefix->updated_at->format('d M Y, H:i') }}
            </div>
        </div>
    </div>
</div>

{{-- ================= STYLE ================= --}}
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

    body {
        background-color: #f8fafc;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Form Focus Styling */
    .form-control:focus {
        background-color: #fff !important;
        box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.1) !important;
        border-color: transparent !important;
    }

    .input-group-text {
        border-top-left-radius: 12px !important;
        border-bottom-left-radius: 12px !important;
    }

    .form-control {
        border-top-right-radius: 12px !important;
        border-bottom-right-radius: 12px !important;
    }

    /* Soft UI Utilities */
    .bg-soft-success { background-color: #f0fdf4 !important; }
    .text-success { color: #16a34a !important; }
    
    .alert-soft-danger {
        background-color: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fee2e2;
    }

    /* Button Styling */
    .btn-success {
        background-color: #16a34a;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-success:hover {
        background-color: #15803d;
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(22, 163, 74, 0.25) !important;
    }

    .card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
    }

    .border-dashed {
        border-style: dashed !important;
        border-width: 2px !important;
    }
</style>

<script>
    // Script untuk Live Preview Kode (Sama seperti Tambah)
    const prefixInput = document.getElementById('prefixInput');
    const previewText = document.getElementById('previewText');

    prefixInput.addEventListener('input', function() {
        let val = this.value.toUpperCase();
        this.value = val;
        previewText.innerText = val || '---';
    });
</script>
@endsection