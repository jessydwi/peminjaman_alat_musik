@extends('layouts.peminjam')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="container-fluid px-md-5 py-5 fade-in">
    {{-- Alert Notification --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-3 fs-4"></i>
                <div>{{ session('success') }}</div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
                <div>{{ session('error') }}</div>
            </div>
        </div>
    @endif

    {{-- Header & Navigasi --}}
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('peminjam.riwayat') }}" class="text-decoration-none fw-semibold">Riwayat</a></li>
                    <li class="breadcrumb-item active text-dark">Detail Transaksi #{{ $peminjaman->id }}</li>
                </ol>
            </nav>
            <h1 class="display-5 fw-extrabold text-dark" style="letter-spacing: -2px;">Informasi Detail Peminjaman</h1>
        </div>
        <a href="{{ route('peminjam.riwayat') }}" class="btn btn-white border shadow-sm rounded-pill px-5 py-3 fw-bold transition-all">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
        </a>
    </div>

    <div class="row g-5">
        {{-- SISI KIRI: Detail Utama --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg rounded-5 overflow-hidden mb-5">
                <div class="card-header bg-white border-0 pt-5 px-5">
                    <h4 class="fw-bold mb-0 text-primary"><i class="bi bi-info-circle-fill me-2"></i>Data Instrumen</h4>
                </div>
                <div class="card-body p-5">
                    <div class="d-flex align-items-center mb-5 p-4 bg-light rounded-5 border-start border-primary border-5">
                        <div class="bg-primary text-white rounded-4 p-4 me-4 shadow-primary">
                            <i class="bi bi-speaker display-4"></i>
                        </div>
                        <div>
                            <h2 class="fw-extrabold mb-1 text-dark text-uppercase">{{ $peminjaman->alat->nama_alat ?? '-' }}</h2>
                            <p class="fs-4 text-muted mb-0">Total Peminjaman: <span class="fw-bold text-primary">{{ $peminjaman->jumlah }} Unit</span></p>
                        </div>
                    </div>

                    <h5 class="fw-bold text-muted text-uppercase mb-4" style="letter-spacing: 1px;">Identitas Serial Barang:</h5>
                    <div class="row g-3">
                        @if($peminjaman->items && $peminjaman->items->count())
                            @foreach($peminjaman->items as $item)
                                <div class="col-md-6">
                                    <div class="bg-white border-2 border rounded-4 px-4 py-4 shadow-sm d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-qr-code-scan me-3 text-primary fs-3"></i>
                                            <span class="fw-mono fs-5">{{ $item->kode_barang }}</span>
                                        </div>
                                        <span class="badge bg-{{ $item->status == 'tersedia' ? 'success' : 'info' }}-soft text-dark px-3 py-2">
                                            {{ strtoupper($item->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="col-12">
                                <div class="alert alert-warning border-0 p-4 rounded-4">
                                    <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
                                    <span class="fs-5">Data unit spesifik sedang diproses atau belum ditentukan oleh petugas.</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Komunikasi & Catatan --}}
            <div class="card border-0 shadow-lg rounded-5 overflow-hidden">
                <div class="card-header bg-white border-0 pt-5 px-5">
                    <h4 class="fw-bold mb-0 text-primary"><i class="bi bi-chat-left-text-fill me-2"></i>Komunikasi & Catatan</h4>
                </div>
                <div class="card-body p-5">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted text-uppercase d-block mb-3">Pesan Dari Anda:</label>
                            <div class="p-4 bg-light rounded-4 fs-5 border" style="min-height: 150px;">
                                <i class="bi bi-quote text-primary opacity-50 fs-2 d-block mb-2"></i>
                                <span class="fst-italic">"{{ $peminjaman->catatan ?? 'Tidak ada catatan tambahan.' }}"</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted text-uppercase d-block mb-3">Tanggapan Petugas:</label>
                            <div class="p-4 bg-primary-soft text-primary rounded-4 fs-5 border border-primary border-opacity-10" style="min-height: 150px;">
                                <i class="bi bi-reply-fill fs-2 d-block mb-2"></i>
                                <strong>{{ $peminjaman->catatan_petugas ?? 'Menunggu konfirmasi atau balasan dari petugas...' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SISI KANAN: Timeline & Status --}}
        <div class="col-lg-4">
            @php
                $statusColor = match($peminjaman->status) {
                    'dikembalikan' => 'success',
                    'dipinjam' => 'warning',
                    'ditolak', 'dibatalkan' => 'danger',
                    'menunggu_perpanjangan' => 'info',
                    'proses_kembali' => 'dark',
                    default => 'primary'
                };
            @endphp

            <div class="card border-0 shadow-lg rounded-5 bg-{{ $statusColor }} text-white mb-5">
                <div class="card-body p-5 text-center">
                    <p class="text-uppercase fw-bold opacity-75 fs-6 mb-3">Status Pinjaman</p>
                    <h1 class="fw-extrabold display-5 mb-0">{{ strtoupper(str_replace('_', ' ', $peminjaman->status)) }}</h1>
                    <hr class="my-4 bg-white opacity-25">
                    <div class="bg-white bg-opacity-20 rounded-4 py-3 px-2">
                        <i class="bi bi-patch-check-fill fs-4 me-2"></i>
                        <span class="fw-bold fs-5">ID Transaksi: #{{ $peminjaman->id }}</span>
                    </div>
                </div>
            </div>

            {{-- Timeline Waktu --}}
            <div class="card border-0 shadow-lg rounded-5 mb-5 overflow-hidden">
                <div class="card-body p-5">
                    <h4 class="fw-bold text-dark mb-5 border-bottom pb-3">Timeline Waktu</h4>
                    
                    <div class="d-flex mb-5">
                        <div class="flex-shrink-0">
                            <div class="bg-primary-soft rounded-circle p-3">
                                <i class="bi bi-calendar2-check-fill fs-3 text-primary"></i>
                            </div>
                        </div>
                        <div class="ms-4 border-start ps-4">
                            <small class="text-muted d-block text-uppercase fw-bold mb-1">Pengambilan Alat</small>
                            <h4 class="fw-extrabold text-dark mb-1">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d F Y') }}</h4>
                            <span class="badge bg-light text-dark fs-6">{{ $peminjaman->jam_pinjam ?? '08:00' }} WIB</span>
                        </div>
                    </div>

                    <div class="d-flex mb-2">
                        <div class="flex-shrink-0">
                            <div class="bg-danger-soft rounded-circle p-3">
                                <i class="bi bi-calendar2-x-fill fs-3 text-danger"></i>
                            </div>
                        </div>
                        <div class="ms-4 border-start ps-4">
                            <small class="text-muted d-block text-uppercase fw-bold mb-1">Batas Pengembalian</small>
                            <h4 class="fw-extrabold text-dark mb-1 {{ $peminjaman->tanggal_kembali_baru ? 'text-decoration-line-through opacity-30' : '' }}">
                                {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d F Y') }}
                            </h4>
                            <span class="badge bg-light text-dark fs-6">{{ $peminjaman->jam_kembali ?? '16:00' }} WIB</span>
                            
                            @if($peminjaman->tanggal_kembali_baru)
                                <div class="mt-4 p-4 bg-info-soft rounded-4 border-2 border-info border">
                                    <div class="d-flex align-items-center mb-2 text-info">
                                        <i class="bi bi-arrow-repeat fs-4 me-2"></i>
                                        <strong class="fs-5">Pengajuan Perpanjangan:</strong>
                                    </div>
                                    <h4 class="fw-extrabold text-info mb-1">{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali_baru)->format('d F Y') }}</h4>
                                    <span class="badge bg-info text-white fs-6 mb-2">{{ $peminjaman->jam_kembali_baru }} WIB</span>
                                    <p class="text-muted italic mb-0 fs-6 small">"{{ $peminjaman->alasan_perpanjang }}"</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- TOMBOL AKSI --}}
            <div class="d-grid gap-3">
                @if($peminjaman->status === 'dipinjam')
                    {{-- Tombol Kembalikan --}}
                    <form action="{{ route('peminjam.peminjaman.kembalikan', $peminjaman->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengembalikan barang sekarang?')">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-success w-100 rounded-pill py-4 fw-extrabold text-white shadow-lg transform-hover fs-5 mb-3">
                            <i class="bi bi-box-arrow-in-left me-2"></i>KEMBALIKAN BARANG
                        </button>
                    </form>

                    {{-- Tombol Perpanjangan --}}
                    <button type="button" class="btn btn-warning w-100 rounded-pill py-4 fw-extrabold text-white shadow-lg transform-hover fs-5" data-bs-toggle="modal" data-bs-target="#extendModal">
                        <i class="bi bi-hourglass-split me-2"></i>AJUKAN PERPANJANGAN
                    </button>
                @endif

                @if($peminjaman->status === 'menunggu')
                    <form action="{{ route('peminjam.peminjaman.batalkan', $peminjaman->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan peminjaman ini?')">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-danger w-100 rounded-pill py-4 fw-extrabold text-white shadow-lg transform-hover fs-5">
                            <i class="bi bi-x-circle me-2"></i>BATALKAN PEMINJAMAN
                        </button>
                    </form>
                @endif

                @if($peminjaman->status === 'proses_kembali')
                    <div class="alert alert-dark border-0 rounded-4 p-4 text-center">
                        <i class="bi bi-clock-history fs-2 d-block mb-2"></i>
                        <p class="fw-bold mb-0">PROSES PENGECEKAN</p>
                        <small>Silakan serahkan barang kepada petugas untuk diverifikasi.</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Modal Perpanjangan --}}
@if($peminjaman->status === 'dipinjam')
<div class="modal fade" id="extendModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
            <div class="row g-0">
                <div class="col-md-5 bg-warning d-flex flex-column align-items-center justify-content-center p-5 text-white text-center">
                    <i class="bi bi-calendar-event display-1 mb-4"></i>
                    <h3 class="fw-extrabold text-uppercase">Ubah Jadwal</h3>
                    <p class="opacity-75">Tentukan jadwal pengembalian baru Anda.</p>
                </div>
                <div class="col-md-7">
                    <form action="{{ route('peminjam.peminjaman.ajukanPerpanjangan', $peminjaman->id) }}" method="POST">
                        @csrf
                        <div class="modal-header border-0 pt-4 px-4">
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-5 pt-0">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Tanggal Pengembalian Baru</label>
                                <input type="date" name="tanggal_kembali_baru" class="form-control form-control-lg border-0 bg-light rounded-4 py-3 fw-bold" 
                                    value="{{ $peminjaman->tanggal_kembali }}" 
                                    min="{{ date('Y-m-d') }}" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Jam Pengembalian Baru</label>
                                <input type="time" name="jam_kembali_baru" class="form-control form-control-lg border-0 bg-light rounded-4 py-3 fw-bold" 
                                    value="{{ $peminjaman->jam_kembali }}" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted small text-uppercase">Alasan Perpanjangan</label>
                                <textarea name="alasan_perpanjang" class="form-control border-0 bg-light rounded-4 p-3" rows="3" placeholder="Contoh: Praktikum belum selesai..." required></textarea>
                            </div>

                            <button type="submit" class="btn btn-warning w-100 rounded-pill py-3 fw-extrabold text-white shadow">KIRIM PENGAJUAN</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f1f5f9; }
    .fw-extrabold { font-weight: 800; }
    .container-fluid { max-width: 1600px; }
    .shadow-primary { box-shadow: 0 10px 30px rgba(13, 110, 253, 0.3); }
    .bg-primary-soft { background-color: rgba(13, 110, 253, 0.08); color: #0d6efd; }
    .bg-info-soft { background-color: rgba(13, 202, 240, 0.1); color: #0dcaf0; }
    .bg-success-soft { background-color: rgba(25, 135, 84, 0.1); }
    .bg-danger-soft { background-color: rgba(220, 53, 69, 0.1); }
    .fw-mono { font-family: 'Courier New', Courier, monospace; letter-spacing: 1px; }
    .transition-all { transition: all 0.3s ease; }
    .btn-white { background-color: #fff; }
    .btn-white:hover { background-color: #f8fafc; transform: translateX(-5px); }
    .transform-hover:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1) !important; }
    .italic { font-style: italic; }
    .fade-in { animation: fadeIn 0.8s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection