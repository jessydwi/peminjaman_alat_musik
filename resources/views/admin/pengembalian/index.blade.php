@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item active fw-bold text-primary">Pengembalian Alat</li>
                </ol>
            </nav>
            <h2 class="fw-bold text-dark">Log Pengembalian</h2>
            <p class="text-secondary">Riwayat alat yang telah dikembalikan oleh peminjam.</p>
        </div>
        <div class="col-md-4 text-md-end d-flex align-items-center justify-content-md-end">
            <a href="{{ route('admin.pengembalian.create') }}" class="btn btn-primary shadow-sm rounded-pill px-4 py-2">
                <i class="bi bi-plus-lg me-2"></i>Tambah Data
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4 text-center">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-4 border-success">
                <small class="text-muted d-block text-uppercase fw-bold ls-1">Total Kembali</small>
                <h3 class="fw-bold mb-0">{{ $pengembalian->count() }}</h3>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.pengembalian.index') }}" method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="small fw-bold text-muted mb-1">CARI PEMINJAM / ALAT</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-0" 
                               placeholder="Ketik nama atau alat..." value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-1">DARI TANGGAL</label>
                    <input type="date" name="start_date" class="form-control bg-light border-0" 
                           value="{{ request('start_date') }}">
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-1">SAMPAI TANGGAL</label>
                    <input type="date" name="end_date" class="form-control bg-light border-0" 
                           value="{{ request('end_date') }}">
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill flex-grow-1">
                        <i class="bi bi-filter me-2"></i>Terapkan Filter
                    </button>
                    @if(request()->anyFilled(['search', 'start_date', 'end_date']))
                        <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-light rounded-pill px-3">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light border-bottom">
                        <tr>
                            <th class="ps-4 py-3 text-muted fw-bold small text-uppercase">ID</th>
                            <th class="py-3 text-muted fw-bold small text-uppercase">Nama Peminjam</th>
                            <th class="py-3 text-muted fw-bold small text-uppercase">Informasi Alat</th>
                            <th class="py-3 text-muted fw-bold small text-uppercase">Masa Pinjam</th>
                            <th class="py-3 text-muted fw-bold small text-uppercase text-center">Status</th>
                            <th class="pe-4 py-3 text-muted fw-bold small text-uppercase text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengembalian as $k)
                        <tr class="table-row-hover">
                            <td class="ps-4 fw-bold text-primary">#{{ str_pad($k->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-3">{{ substr($k->peminjaman->user->name ?? '?', 0, 1) }}</div>
                                    <div class="fw-semibold text-dark">{{ $k->peminjaman->user->name ?? '-' }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $k->peminjaman->alat->nama_alat ?? '-' }}</div>
                                <small class="text-muted">{{ $k->peminjaman->jumlah ?? 0 }} Unit</small>
                            </td>
                            <td>
                                <div class="small text-dark fw-medium">
                                    <i class="bi bi-calendar-check me-1 text-success"></i>
                                    {{ optional($k->peminjaman->tanggal_pinjam)->format('d M Y') }}
                                </div>
                                <div class="small text-muted italic">
                                    s/d {{ optional($k->peminjaman->tanggal_kembali)->format('d M Y') }}
                                </div>
                            </td>
                            <td class="text-center">
                                @php
                                    $status = $k->peminjaman->status ?? 'unknown';
                                    $badgeStyle = match($status) {
                                        'dikembalikan' => 'bg-success-subtle text-success border-success-subtle',
                                        'dipinjam' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                        'ditolak' => 'bg-danger-subtle text-danger border-danger-subtle',
                                        default => 'bg-secondary-subtle text-secondary'
                                    };
                                @endphp
                                <span class="badge border {{ $badgeStyle }} rounded-pill px-3 py-2 fw-bold">
                                    {{ strtoupper($status) }}
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="btn-group shadow-sm rounded-pill overflow-hidden bg-white border">
                                    <a href="{{ route('admin.pengembalian.show', $k->id) }}" class="btn btn-white btn-sm px-3 border-end" title="Lihat">
                                        <i class="bi bi-eye text-info"></i>
                                    </a>
                                    <a href="{{ route('admin.pengembalian.edit', $k->id) }}" class="btn btn-white btn-sm px-3 border-end" title="Edit">
                                        <i class="bi bi-pencil text-warning"></i>
                                    </a>
                                    <form action="{{ route('admin.pengembalian.destroy', $k->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-white btn-sm px-3" onclick="return confirm('Hapus permanen?')">
                                            <i class="bi bi-trash text-danger"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="mb-3 opacity-50" alt="Empty">
                                <h6 class="text-muted fw-bold">Belum Ada Data Pengembalian</h6>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .ls-1 { letter-spacing: 1px; }
    .italic { font-style: italic; }
    
    /* Soft Background for status */
    .bg-success-subtle { background-color: #e8f5e9 !important; }
    .bg-warning-subtle { background-color: #fffde7 !important; }
    .bg-danger-subtle { background-color: #ffebee !important; }
    
    /* Avatar style */
    .avatar-circle {
        width: 35px;
        height: 35px;
        background-color: #4e73df;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.9rem;
    }

    /* Modern Table Hover */
    .table-row-hover {
        transition: background-color 0.2s;
    }
    .table-row-hover:hover {
        background-color: #f8f9fc !important;
    }

    /* Button Group in Table */
    .btn-group .btn-white {
        background: white;
        border: none;
    }
    .btn-group .btn-white:hover {
        background: #f8f9fa;
    }

    .table th {
        font-size: 0.75rem;
        border-top: none;
    }

    .form-control:focus, .input-group-text:focus {
        box-shadow: none;
        background-color: #f0f2f5 !important;
    }
    
    .input-group-text {
        border-radius: 50rem 0 0 50rem !important;
    }
    
    input.form-control {
        border-radius: 0 50rem 50rem 0 !important;
    }

    input[type="date"].form-control {
        border-radius: 50rem !important;
    }
</style>
@endsection