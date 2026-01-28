@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    {{-- Header Section --}}
    <div class="d-md-flex align-items-center justify-content-between mb-4 mt-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('admin.peminjaman.index') }}" class="text-decoration-none">Peminjaman</a></li>
                    <li class="breadcrumb-item active">Detail Transaksi</li>
                </ol>
            </nav>
            <h2 class="h3 mb-0 text-gray-800 fw-bold">ID Transaksi: #{{ str_pad($peminjaman->id, 5, '0', STR_PAD_LEFT) }}</h2>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-outline-secondary border-2 rounded-pill px-4 me-2">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
            <a href="{{ route('admin.peminjaman.edit', $peminjaman->id) }}" class="btn btn-primary shadow-sm rounded-pill px-4">
                <i class="bi bi-pencil-square me-2"></i>Edit Data
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        {{-- Kolom Utama: Detail --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                            <i class="bi bi-person-badge-fill text-primary fs-5"></i>
                        </div>
                        <h5 class="mb-0 fw-bold">Informasi Peminjam & Alat</h5>
                    </div>
                </div>
                <div class="card-body bg-white p-4 pt-0">
                    <div class="row g-4 mt-1">
                        <div class="col-md-6">
                            <div class="p-3 rounded-4 border border-light bg-light bg-opacity-50 h-100">
                                <label class="text-uppercase small fw-bold text-muted mb-2 d-block ls-1">Data Akun & Kontak</label>
                                <table class="table table-borderless table-sm mb-0">
                                    <tr>
                                        <td class="text-muted" style="width: 100px;">Username</td>
                                        <td class="fw-semibold">: {{ $peminjaman->user->name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Nama Asli</td>
                                        <td>: {{ $peminjaman->nama_pemilik ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Telepon</td>
                                        <td>: <span class="badge bg-white text-dark border shadow-xs fw-normal px-2">{{ $peminjaman->telepon_pemilik ?? '-' }}</span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Email</td>
                                        <td>: <span class="text-primary text-decoration-underline">{{ $peminjaman->email_pemilik ?? '-' }}</span></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-4 border border-light bg-light bg-opacity-50 h-100">
                                <label class="text-uppercase small fw-bold text-muted mb-2 d-block ls-1">Item yang Dipinjam</label>
                                <div class="d-flex align-items-center mb-2">
                                    <div class="bg-white p-2 rounded shadow-sm me-3 border">
                                        <i class="bi bi-box-seam-fill text-warning fs-3"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark">{{ $peminjaman->alat->nama_alat }}</h6>
                                        <small class="text-muted">Jumlah: {{ $peminjaman->jumlah }} Unit</small>
                                    </div>
                                </div>
                                <hr class="my-2 opacity-25">
                                <div class="mb-0">
                                    <label class="text-muted small d-block mb-1">Alamat Pengiriman:</label>
                                    <p class="small mb-0 text-dark fw-medium leading-relaxed">{{ $peminjaman->alamat ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-clock-history me-2"></i>Timeline Peminjaman</h6>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="card border-0 bg-light rounded-4 p-3 border-start border-4 border-primary">
                                    <small class="text-muted d-block">Check-In (Mulai)</small>
                                    <span class="fw-bold fs-5 text-dark">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d F Y') }}</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="card border-0 bg-light rounded-4 p-3 border-start border-4 border-danger">
                                    <small class="text-muted d-block">Check-Out (Target Kembali)</small>
                                    <span class="fw-bold fs-5 text-dark">{{ $peminjaman->tanggal_kembali ? \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d F Y') : '-' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 p-3 bg-yellow-soft rounded-4 border-dashed border-2">
                        <h6 class="fw-bold mb-1 text-dark small text-uppercase"><i class="bi bi-sticky-fill me-2"></i>Catatan Internal</h6>
                        <p class="mb-0 italic text-secondary fs-7">{{ $peminjaman->catatan ?? 'Tidak ada catatan tambahan untuk transaksi ini.' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Samping: Status & Ringkasan --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-4">Status Pesanan</h5>
                    <div class="text-center mb-4">
                        @php
                            $statusMap = [
                                'pending' => ['bg' => 'bg-warning text-dark', 'icon' => 'bi-hourglass-split'],
                                'approved' => ['bg' => 'bg-success text-white', 'icon' => 'bi-check2-circle'],
                                'returned' => ['bg' => 'bg-info text-white', 'icon' => 'bi-arrow-left-right'],
                                'rejected' => ['bg' => 'bg-danger text-white', 'icon' => 'bi-x-circle']
                            ];
                            $currentStatus = $statusMap[$peminjaman->status] ?? ['bg' => 'bg-secondary', 'icon' => 'bi-info-circle'];
                        @endphp
                        
                        <div class="display-6 mb-2">
                            <i class="bi {{ $currentStatus['icon'] }} {{ $peminjaman->status == 'pending' ? 'text-warning' : ($peminjaman->status == 'approved' ? 'text-success' : 'text-info') }}"></i>
                        </div>
                        <span class="badge rounded-pill {{ $currentStatus['bg'] }} px-4 py-2 fs-6 shadow-sm">
                            {{ strtoupper($peminjaman->status) }}
                        </span>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Lama Durasi</span>
                        @php
                            $lamaHari = 1;
                            if ($peminjaman->tanggal_pinjam && $peminjaman->tanggal_kembali) {
                                $start = \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->startOfDay();
                                $end = \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->startOfDay();
                                $lamaHari = max($start->diffInDays($end) + 1, 1);
                            }
                        @endphp
                        <span class="fw-bold text-dark">{{ $lamaHari }} Hari</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="text-muted">Total Unit</span>
                        <span class="fw-bold text-dark">{{ $peminjaman->jumlah }} Unit</span>
                    </div>

                    <div class="d-flex justify-content-between mb-4">
                        <span class="text-muted small">Dikonfirmasi Oleh</span>
                        <span class="fw-bold text-primary small">
                            <i class="bi bi-person-check-fill me-1"></i>
                            {{ $peminjaman->confirmedBy->name ?? 'Belum Ada' }}
                        </span>
                    </div>

                    <div class="d-grid">
                        <form action="{{ route('admin.peminjaman.destroy', $peminjaman->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100 border-0 rounded-pill" onclick="return confirm('Hapus data peminjaman ini secara permanen?')">
                                <i class="bi bi-trash-fill me-2"></i>Hapus Peminjaman
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Info Tambahan Card --}}
            <div class="card border-0 bg-dark text-white rounded-4 shadow-sm overflow-hidden">
                <div class="card-body p-4 position-relative">
                    <i class="bi bi-shield-check position-absolute end-0 bottom-0 mb-n2 me-n2 opacity-25" style="font-size: 5rem;"></i>
                    <h6 class="fw-bold mb-3">Sistem Verifikasi</h6>
                    <p class="small opacity-75 mb-0">Pastikan alat diperiksa saat kembali. Cek kesesuaian serial number dan kondisi fisik sebelum mengubah status menjadi <strong>Returned</strong>.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .ls-1 { letter-spacing: 0.5px; }
    .fs-7 { font-size: 0.875rem; }
    .bg-yellow-soft { background-color: #fffdf0; border: 1px dashed #ffeeba; }
    /* Perbaikan di bawah ini: gunakan box-shadow, bukan shadow */
    .shadow-xs { box-shadow: 0 .125rem .25rem rgba(0,0,0,.04)!important; }
    .breadcrumb-item + .breadcrumb-item::before { content: "›"; font-size: 1.2rem; line-height: 1; vertical-align: middle; }
    .rounded-4 { border-radius: 1rem !important; }
</style>
@endsection