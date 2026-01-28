@extends('layouts.admin')

@section('title', 'Data Peminjaman Alat')

@section('content')
<div class="container-fluid py-4">
    {{-- Header Dashboard --}}
    <div class="row align-items-center mb-5 g-3">
        <div class="col-lg-7">
            <h6 class="text-primary fw-bold text-uppercase mb-1" style="letter-spacing: 2px; font-size: 0.8rem;">Manajemen Transaksi</h6>
            <h1 class="display-6 fw-bold text-dark mb-2">Riwayat Peminjaman</h1>
            <p class="text-muted mb-0">Monitor dan kelola seluruh aktivitas peminjaman instrumen dalam satu layar.</p>
        </div>
        <div class="col-lg-5 text-lg-end">
            <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary rounded-3 px-4 py-2 shadow-sm border-0">
                <i class="bi bi-plus-circle-fill me-2"></i>Tambah Peminjaman
            </a>
        </div>
    </div>

    {{-- Session Alert --}}
    @if(session('success'))
        <div class="alert alert-soft-success border-0 rounded-4 shadow-sm d-flex align-items-center mb-4 fade show" role="alert">
            <i class="bi bi-check-circle-fill me-3 fs-5"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto shadow-none" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Card Table --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white py-4 border-0 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="bi bi-journal-text text-primary me-2"></i>Daftar Aktivitas
            </h5>
            {{-- Search Bar --}}
            <div class="input-group input-group-sm w-auto shadow-sm border rounded-pill overflow-hidden">
                <span class="input-group-text bg-white border-0 ps-3"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchTable" class="form-control border-0 shadow-none px-2" placeholder="Cari data...">
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="mainTable">
                    <thead class="bg-light border-bottom">
                        <tr class="text-muted small text-uppercase fw-bold">
                            <th class="py-3 px-4">Peminjam & Alat</th>
                            <th class="py-3 px-4 text-center">Jumlah</th>
                            <th class="py-3 px-4">Alamat</th>
                            <th class="py-3 px-4">Periode Pinjam</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjaman as $p)
                            <tr>
                                <td class="py-3 px-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm-circle me-3 bg-soft-primary text-primary fw-bold">
                                            {{ strtoupper(substr($p->user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark mb-0">{{ $p->user->name }}</div>
                                            <small class="text-muted"><i class="bi bi-instrument me-1"></i>{{ $p->alat->nama_alat }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-center fw-semibold text-dark">{{ $p->jumlah }} Unit</td>
                                <td class="py-3 px-4 text-muted small" style="max-width: 150px;">
                                    {{ Str::limit($p->alamat ?? '-', 40) }}
                                </td>
                                <td class="py-3 px-4">
                                    <div class="small fw-bold text-dark">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</div>
                                    <div class="small text-muted fst-italic">Hingga: {{ $p->tanggal_kembali ? \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') : 'N/A' }}</div>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    @php
                                        $badgeClass = [
                                            'dipinjam' => 'bg-soft-success text-success border-success',
                                            'dikembalikan' => 'bg-soft-info text-info border-info',
                                            'pending' => 'bg-soft-warning text-warning border-warning'
                                        ][$p->status] ?? 'bg-soft-secondary text-secondary border-secondary';
                                    @endphp
                                    <span class="badge {{ $badgeClass }} border border-opacity-25 rounded-pill px-3 py-2 fw-semibold">
                                        {{ ucfirst($p->status) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm rounded-3 px-2 shadow-none" data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4">
                                            <li><a class="dropdown-item py-2" href="{{ route('admin.peminjaman.show', $p->id) }}"><i class="bi bi-eye me-2 text-info"></i>Detail</a></li>
                                            <li><a class="dropdown-item py-2" href="{{ route('admin.peminjaman.edit', $p->id) }}"><i class="bi bi-pencil me-2 text-warning"></i>Ubah Data</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('admin.peminjaman.destroy', $p->id) }}" method="POST">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="dropdown-item py-2 text-danger" onclick="return confirm('Hapus data peminjaman?')">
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
                                <td colspan="6" class="text-center py-5">
                                    <img src="https://illustrations.popsy.co/gray/empty-folder.svg" alt="empty" style="width: 120px;" class="mb-3 opacity-50">
                                    <p class="text-muted">Tidak ditemukan riwayat peminjaman.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- CSS --}}
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

    body {
        background-color: #f8fafc;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Soft Color Styles */
    .bg-soft-primary { background-color: #eff6ff !important; }
    .text-primary { color: #2563eb !important; }
    .bg-soft-success { background-color: #f0fdf4 !important; }
    .text-success { color: #16a34a !important; }
    .bg-soft-info { background-color: #f0f9ff !important; }
    .text-info { color: #0ea5e9 !important; }
    .bg-soft-warning { background-color: #fffbeb !important; }
    .text-warning { color: #d97706 !important; }
    .alert-soft-success { background-color: #f0fdf4; color: #166534; border: 1px solid #dcfce7; }

    /* Button & Input */
    .btn-primary { background-color: #2563eb; transition: all 0.3s ease; }
    .btn-primary:hover { background-color: #1d4ed8; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(37, 99, 235, 0.2); }
    
    /* Table Styling */
    .table tbody tr { transition: background-color 0.2s ease; }
    .table tbody tr:hover { background-color: #f1f5f9; cursor: default; }
    
    .avatar-sm-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
    }

    .badge { font-size: 0.75rem; letter-spacing: 0.3px; }

    /* Dropdown Styling */
    .dropdown-menu { min-width: 180px; padding: 0.5rem; }
    .dropdown-item { border-radius: 8px; font-size: 0.9rem; }
</style>

{{-- JS Search --}}
<script>
    document.getElementById('searchTable').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#mainTable tbody tr');
        rows.forEach(row => {
            let text = row.innerText.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
</script>
@endsection