@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-11 col-xl-9">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1">
                            <li class="breadcrumb-item"><a href="{{ route('admin.pengembalian.index') }}" class="text-decoration-none text-muted">Pengembalian</a></li>
                            <li class="breadcrumb-item active fw-medium">Laporan Detail</li>
                        </ol>
                    </nav>
                    <h3 class="fw-bold text-dark mb-0">Transaksi #{{ str_pad($pengembalian->id, 4, '0', STR_PAD_LEFT) }}</h3>
                </div>
                <div class="d-flex gap-2">
                    <button onclick="window.print()" class="btn btn-white border shadow-sm rounded-pill px-3">
                        <i class="bi bi-printer me-2"></i>Cetak
                    </button>
                    <a href="{{ route('admin.pengembalian.edit', $pengembalian->id) }}" class="btn btn-warning rounded-pill px-4 shadow-sm fw-bold">
                        <i class="bi bi-pencil-square me-2"></i>Edit Data
                    </a>
                    <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-dark rounded-pill px-4 shadow-sm">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                @php
                    $status = $pengembalian->peminjaman->status ?? 'unknown';
                    $paymentStatus = $pengembalian->status_pembayaran ?? 'belum_dibayar'; // Pastikan kolom ini ada di DB

                    $themeColor = match($status) {
                        'dikembalikan' => ['bg' => 'bg-success', 'light' => 'bg-success-subtle', 'text' => 'text-success'],
                        'dipinjam' => ['bg' => 'bg-warning', 'light' => 'bg-warning-subtle', 'text' => 'text-warning'],
                        default => ['bg' => 'bg-secondary', 'light' => 'bg-light', 'text' => 'text-muted']
                    };

                    // Logika warna untuk status pembayaran
                    $payBadge = match($paymentStatus) {
                        'lunas' => 'bg-success',
                        'proses' => 'bg-info',
                        default => 'bg-danger'
                    };
                @endphp
                
                <div class="{{ $themeColor['light'] }} px-4 py-3 border-bottom border-light d-flex justify-content-between align-items-center">
                    <span class="fw-bold {{ $themeColor['text'] }} text-uppercase ls-1 small">
                        <i class="bi bi-info-circle-fill me-2"></i>Status Transaksi: {{ $status }}
                    </span>
                    <span class="text-muted small italic">Terakhir diupdate: {{ $pengembalian->updated_at->diffForHumans() }}</span>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="row g-5">
                        
                        <div class="col-md-5">
                            <div class="section-label mb-4">
                                <span class="bg-primary text-white">01</span>
                                <h6 class="d-inline ms-2 fw-bold text-uppercase ls-1">Informasi Waktu</h6>
                            </div>

                            <div class="ms-2">
                                <div class="timeline-container">
                                    <div class="timeline-item position-relative ps-4 pb-4 border-start">
                                        <div class="t-dot bg-primary"></div>
                                        <small class="text-muted d-block uppercase-label">Penyerahan Alat</small>
                                        <span class="fw-bold text-dark">{{ \Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_pinjam)->format('d M Y') }}</span>
                                        <span class="badge bg-light text-primary border border-primary-subtle ms-2">{{ $pengembalian->peminjaman->jam_pinjam }}</span>
                                    </div>

                                    <div class="timeline-item position-relative ps-4 pb-4 border-start">
                                        <div class="t-dot bg-danger"></div>
                                        <small class="text-muted d-block uppercase-label">Deadline Kembali</small>
                                        <span class="fw-bold text-dark">{{ \Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_kembali)->format('d M Y') }}</span>
                                    </div>

                                    <div class="timeline-item position-relative ps-4">
                                        <div class="t-dot bg-success shadow-pulse"></div>
                                        <small class="text-muted d-block uppercase-label">Diterima Petugas</small>
                                        <span class="fw-bold text-success fs-5">{{ \Carbon\Carbon::parse($pengembalian->tanggal_dikembalikan)->format('d M Y, H:i') }}</span>
                                    </div>
                                </div>

                                <div class="mt-5 p-3 rounded-4 bg-light border border-dashed d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="avatar-lg bg-white shadow-sm rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-person text-primary fs-3"></i>
                                        </div>
                                    </div>
                                    <div class="ms-3">
                                        <small class="text-muted d-block">Peminjam</small>
                                        <h6 class="fw-bold mb-0">{{ $pengembalian->peminjaman->user->name }}</h6>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="avatar-md bg-white shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                            <i class="bi bi-shield-check text-success fs-4"></i>
                                        </div>
                                    </div>
                                    <div class="ms-3">
                                        <small class="text-muted d-block text-uppercase ls-1" style="font-size: 0.65rem;">Dikonfirmasi Oleh</small>
                                        <h6 class="fw-bold mb-0 text-success">
                                            {{ $pengembalian->peminjaman->confirmedBy->name ?? 'Belum Ada' }}
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-7">
                            <div class="section-label mb-4">
                                <span class="bg-primary text-white">02</span>
                                <h6 class="d-inline ms-2 fw-bold text-uppercase ls-1">Rincian Alat & Denda</h6>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-12">
                                    <div class="p-3 rounded-4 bg-white border shadow-xs">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <div class="icon-box bg-blue-light rounded-3">
                                                    <i class="bi bi-tools text-primary"></i>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <small class="text-muted d-block">Nama Perangkat</small>
                                                <span class="fw-bold fs-5">{{ $pengembalian->peminjaman->alat->nama_alat }}</span>
                                            </div>
                                            <div class="col-auto text-end">
                                                <small class="text-muted d-block">Qty</small>
                                                <span class="fw-bold">{{ $pengembalian->peminjaman->jumlah }} Unit</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <div class="p-3 rounded-4 border {{ $pengembalian->kondisi_barang == 'baik' ? 'bg-success-light' : 'bg-warning-light' }}">
                                        <small class="text-muted d-block">Kondisi Fisik Saat Kembali</small>
                                        <span class="fw-bold"><i class="bi bi-check-circle-fill me-1"></i>{{ ucfirst($pengembalian->kondisi_barang) }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-dark rounded-4 p-4 text-white shadow-lg position-relative overflow-hidden mb-4">
                                <div class="position-absolute end-0 bottom-0 opacity-10 me-n3 mb-n3">
                                    <i class="bi bi-cash-stack display-1"></i>
                                </div>
                                <div class="row align-items-center">
                                    <div class="col">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <h6 class="text-white-50 small text-uppercase ls-2 mb-0">Total Denda</h6>
                                            <span class="badge {{ $payBadge }} rounded-pill" style="font-size: 0.6rem;">
                                                {{ strtoupper(str_replace('_', ' ', $paymentStatus)) }}
                                            </span>
                                        </div>
                                        <h2 class="fw-bold mb-0">Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}</h2>
                                    </div>
                                    <div class="col-auto border-start border-secondary ps-4">
                                        <small class="text-white-50 d-block">Kategori Pelanggaran</small>
                                        <span class="badge bg-danger text-uppercase">{{ ucfirst(str_replace('_',' ', $pengembalian->jenis_denda)) }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label class="small fw-bold text-muted text-uppercase ls-1 mb-2">Catatan Pemilik</label>
                                    <div class="p-3 bg-light rounded-3 border-start border-3 border-primary small italic">
                                        {{ $pengembalian->peminjaman->catatan ?? 'Tidak ada catatan.' }}
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="small fw-bold text-muted text-uppercase ls-1 mb-2">Catatan Petugas</label>
                                    <div class="p-3 bg-light rounded-3 border-start border-3 border-warning small italic">
                                        {{ $pengembalian->catatan ?? 'Tidak ada catatan petugas.' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-footer bg-white py-3 px-4 border-top-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center text-muted small">
                            <i class="bi bi-cpu me-2"></i>
                            <span>Sistem Validasi Otomatis</span>
                        </div>
                        <div class="text-muted small">
                            ID Referensi: <span class="font-monospace text-dark">{{ strtoupper(uniqid()) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    
    body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
    .ls-1 { letter-spacing: 0.5px; }
    .ls-2 { letter-spacing: 1.5px; }
    .shadow-xs { box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
    .italic { font-style: italic; }
    .label-custom {
    color: red;
    text-transform: uppercase; /* Ini adalah standar CSS */}
    
    /* Section Numbers */
    .section-label span {
        width: 24px;
        height: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: bold;
    }

    /* Timeline Custom */
    .t-dot {
        position: absolute;
        left: -6.5px;
        top: 4px;
        width: 11px;
        height: 11px;
        border-radius: 50%;
        border: 2px solid #fff;
        z-index: 2;
    }
    .shadow-pulse { animation: pulse 2s infinite; }
    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(25, 135, 84, 0.4); }
        70% { box-shadow: 0 0 0 10px rgba(25, 135, 84, 0); }
        100% { box-shadow: 0 0 0 0 rgba(25, 135, 84, 0); }
    }

    /* Utilities */
    .bg-blue-light { background-color: #e7f1ff; }
    .bg-success-light { background-color: #ecfdf5; color: #065f46; border: 1px solid #d1fae5; }
    .bg-warning-light { background-color: #fffbeb; color: #92400e; border: 1px solid #fef3c7; }
    .icon-box { width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; }
    .avatar-lg { width: 56px; height: 56px; }

    /* Print Optimization */
    @media print {
        .btn, .breadcrumb, .card-footer { display: none !important; }
        .card { box-shadow: none !important; border: 1px solid #eee !important; }
        body { background: white !important; }
    }
</style>
@endsection