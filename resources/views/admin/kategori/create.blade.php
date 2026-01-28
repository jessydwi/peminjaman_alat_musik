@extends('layouts.admin')

@section('title', 'Tambah Kategori Baru')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            {{-- Breadcrumb & Kembali --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item small"><a href="{{ route('admin.kategori.index') }}" class="text-muted text-decoration-none">Kategori</a></li>
                        <li class="breadcrumb-item small active text-primary fw-bold" aria-current="page">Tambah Baru</li>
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
                        <div class="bg-soft-primary text-primary d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-folder-plus fs-2"></i>
                        </div>
                        <h3 class="fw-bold text-dark">Tambah Kategori</h3>
                        <p class="text-muted">Buat klasifikasi baru untuk mengelompokkan alat musik Anda.</p>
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

                    <form action="{{ route('admin.kategori.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="nama_kategori" class="form-label small fw-bold text-uppercase text-muted" style="letter-spacing: 1px;">
                                Nama Kategori <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 ps-3">
                                    <i class="bi bi-tag text-muted"></i>
                                </span>
                                <input type="text" 
                                       class="form-control form-control-lg border-0 bg-light px-3 @error('nama_kategori') is-invalid @enderror" 
                                       id="nama_kategori" 
                                       name="nama_kategori" 
                                       placeholder="Contoh: Alat Musik Tiup"
                                       value="{{ old('nama_kategori') }}" 
                                       required 
                                       style="font-size: 1rem;">
                            </div>
                            <div class="form-text mt-2 small text-muted">Pastikan nama kategori bersifat unik dan deskriptif.</div>
                        </div>

                        <div class="d-grid mt-5">
                            <button type="submit" class="btn btn-primary btn-lg rounded-3 py-3 fw-bold shadow">
                                <i class="bi bi-check-circle-fill me-2"></i> Simpan Kategori
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Footer Info --}}
            <div class="text-center mt-4 text-muted small">
                ID Kategori akan dibuat secara otomatis oleh sistem.
            </div>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

    body {
        background-color: #f8fafc;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Input Styling */
    .form-control:focus {
        background-color: #fff !important;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1) !important;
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
    .bg-soft-primary { background-color: #eff6ff !important; }
    .text-primary { color: #2563eb !important; }
    
    .alert-soft-danger {
        background-color: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fee2e2;
    }

    /* Button Hover */
    .btn-primary {
        background-color: #2563eb;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #1d4ed8;
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(37, 99, 235, 0.3) !important;
    }

    .card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
    }
</style>
@endsection