@extends('layouts.admin')

@section('title', 'Manajemen Kategori & Prefix')

@section('content')
<div class="container-fluid py-4">
    {{-- Header Section --}}
    <div class="row align-items-center mb-5 g-3">
        <div class="col-lg-7">
            <h6 class="text-primary fw-bold text-uppercase mb-1" style="letter-spacing: 2px; font-size: 0.8rem;">Sistem Inventaris</h6>
            <h1 class="display-6 fw-bold text-dark mb-2">Konfigurasi Label</h1>
            <p class="text-muted mb-0">Atur pengelompokan instrumen dan standarisasi kode otomatis di satu tempat.</p>
        </div>
        <div class="col-lg-5 text-lg-end">
            <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary rounded-3 px-4 py-2 shadow-sm border-0">
                    <i class="bi bi-folder-plus me-2"></i>Kategori Baru
                </a>
                <a href="{{ route('admin.prefix.create') }}" class="btn btn-dark rounded-3 px-4 py-2 shadow-sm border-0">
                    <i class="bi bi-qr-code-scan me-2"></i>Prefix Baru
                </a>
            </div>
        </div>
    </div>

    {{-- Stats Overview (Mini Cards) --}}
    <div class="row mb-5 g-4">
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-soft-primary p-3 rounded-3 text-primary">
                        <i class="bi bi-tags-fill fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0 text-muted small">Total Kategori</h6>
                        <span class="fs-4 fw-bold text-dark">{{ $kategoris->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-soft-success p-3 rounded-3 text-success">
                        <i class="bi bi-upc-scan fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0 text-muted small">Prefix Aktif</h6>
                        <span class="fs-4 fw-bold text-dark">{{ $prefixes->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-soft-success border-0 rounded-4 shadow-sm d-flex align-items-center mb-4 fade show" role="alert">
            <i class="bi bi-check-circle-fill me-3 fs-5"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto shadow-none" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        {{-- Tabel Kategori --}}
        <div class="col-xl-7">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="card-header bg-white py-4 border-0 d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-grid-fill text-primary me-2"></i>Daftar Kategori</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light border-bottom">
                                <tr class="text-muted small text-uppercase fw-bold">
                                    <th class="py-3 px-4" width="80">#</th>
                                    <th class="py-3 px-4">Nama Kategori</th>
                                    <th class="py-3 px-4 text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kategoris as $index => $kategori)
                                    <tr>
                                        <td class="py-3 px-4 text-muted">{{ $index + 1 }}</td>
                                        <td class="py-3 px-4">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm-circle me-3 bg-soft-primary text-primary">
                                                    {{ substr($kategori->nama_kategori, 0, 1) }}
                                                </div>
                                                <span class="fw-semibold text-dark">{{ $kategori->nama_kategori }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4 text-end">
                                            <div class="dropdown">
                                                <button class="btn btn-light btn-sm rounded-3 px-2 shadow-none" data-bs-toggle="dropdown">
                                                    <i class="bi bi-three-dots-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3">
                                                    <li><a class="dropdown-item py-2" href="{{ route('admin.kategori.edit', $kategori->id) }}"><i class="bi bi-pencil me-2 text-warning"></i>Edit Data</a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <form action="{{ route('admin.kategori.destroy', $kategori->id) }}" method="POST">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="dropdown-item py-2 text-danger" onclick="return confirm('Hapus kategori?')">
                                                                <i class="bi bi-trash me-2"></i>Hapus Permanen
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-5">
                                            <img src="https://illustrations.popsy.co/gray/empty-folder.svg" alt="empty" style="width: 120px;" class="mb-3 opacity-50">
                                            <p class="text-muted">Belum ada kategori apapun.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Prefix --}}
        <div class="col-xl-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="card-header bg-white py-4 border-0">
                    <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-key-fill text-success me-2"></i>Prefix Standar</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light border-bottom">
                                <tr class="text-muted small text-uppercase fw-bold">
                                    <th class="py-3 px-4" width="60">#</th>
                                    <th class="py-3 px-4 text-center">Kode Prefix</th>
                                    <th class="py-3 px-4 text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($prefixes as $index => $prefix)
                                    <tr>
                                        <td class="py-3 px-4 text-muted small">{{ $index + 1 }}</td>
                                        <td class="py-3 px-4 text-center">
                                            <span class="badge bg-soft-success text-success border border-success border-opacity-25 px-3 py-2 rounded-pill fw-bold">
                                                {{ $prefix->prefix }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-end">
                                            <div class="d-flex justify-content-end gap-1">
                                                <a href="{{ route('admin.prefix.edit', $prefix->id) }}" class="btn btn-outline-warning btn-sm border-0 rounded-3">
                                                    <i class="bi bi-pencil-fill"></i>
                                                </a>
                                                <form action="{{ route('admin.prefix.destroy', $prefix->id) }}" method="POST" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm border-0 rounded-3" onclick="return confirm('Hapus prefix?')">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-5">
                                            <p class="text-muted">Prefix kosong.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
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

    /* Soft Color Utilities */
    .bg-soft-primary { background-color: #eff6ff !important; }
    .text-primary { color: #2563eb !important; }
    .bg-soft-success { background-color: #f0fdf4 !important; }
    .text-success { color: #16a34a !important; }
    .alert-soft-success { background-color: #f0fdf4; color: #166534; border: 1px solid #dcfce7; }

    /* Button Styling */
    .btn-primary { background-color: #2563eb; transition: all 0.2s ease; }
    .btn-primary:hover { background-color: #1d4ed8; transform: translateY(-2px); transform: translateY(-2px); 
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2); }
    
    /* Card Styling */
    .card { transition: all 0.3s ease; }
    .avatar-sm-circle {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.8rem;
    }

    /* Table Hover Effect */
    .table tbody tr { transition: background-color 0.2s; }
    .table tbody tr:hover { background-color: #f1f5f9; cursor: default; }

    /* Custom Dropdown */
    .dropdown-item { font-size: 0.9rem; transition: all 0.2s; }
    .dropdown-item:hover { background-color: #f8fafc; color: #2563eb; }

    /* Remove focus ring from buttons */
    .btn:focus { box-shadow: none !important; }
</style>
@endsection