@extends('layouts.petugas')

@section('page-title', 'Finalisasi Peminjaman')

@section('content')
{{-- Gunakan px-md-5 untuk memperlebar area --}}
<div class="container-fluid px-md-5 py-4 fade-in">
    <div class="row justify-content-center">
        <div class="col-xl-11">
            
            <form action="{{ route('petugas.keranjang.checkout') }}" method="POST">
                @csrf

                <div class="row g-5">
                    {{-- Sisi Kiri: Form Detail (Lebih Lebar) --}}
                    <div class="col-lg-8">
                        {{-- Card Data Peminjam --}}
                        <div class="card border-0 shadow-lg rounded-5 mb-5 overflow-hidden">
                            <div class="card-body p-5">
                                <h4 class="fw-bold text-dark mb-5 d-flex align-items-center">
                                    <span class="step-badge me-3">1</span> Informasi Identitas Peminjam
                                </h4>
                                
                                <div class="row g-4">
                                    <div class="col-md-12">
                                        <label class="form-label small fw-black text-muted mb-2 text-uppercase">Nama Lengkap Sesuai Identitas</label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text border-0 bg-light px-4"><i class="bi bi-person-badge text-primary"></i></span>
                                            <input type="text" name="nama_pemilik" class="form-control border-0 bg-light py-3" placeholder="Masukkan nama lengkap peminjam..." required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small fw-black text-muted mb-2 text-uppercase">Nomor WhatsApp Aktif</label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text border-0 bg-light px-4"><i class="bi bi-whatsapp text-success"></i></span>
                                            <input type="text" name="telepon_pemilik" class="form-control border-0 bg-light py-3" placeholder="Contoh: 08123456789" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small fw-black text-muted mb-2 text-uppercase">Alamat Email</label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text border-0 bg-light px-4"><i class="bi bi-envelope-at text-danger"></i></span>
                                            <input type="email" name="email_pemilik" class="form-control border-0 bg-light py-3" placeholder="nama@email.com" required>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="form-label small fw-black text-muted mb-2 text-uppercase">Alamat Lengkap Domisili</label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text border-0 bg-light px-4"><i class="bi bi-geo-alt-fill text-primary"></i></span>
                                            <input type="text" name="alamat" class="form-control border-0 bg-light py-3" placeholder="Jalan, No. Rumah, RT/RW, Kecamatan..." required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Card Jadwal --}}
                        <div class="card border-0 shadow-lg rounded-5 mb-5 overflow-hidden">
                            <div class="card-body p-5">
                                <h4 class="fw-bold text-dark mb-5 d-flex align-items-center">
                                    <span class="step-badge me-3">2</span> Penjadwalan Peminjaman
                                </h4>
                                
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="p-4 rounded-4 bg-light">
                                            <label class="form-label small fw-black text-primary mb-3 text-uppercase">Waktu Pengambilan</label>
                                            <div class="row g-2">
                                                <div class="col-7"><input type="date" name="tanggal_pinjam" class="form-control border-white py-3 shadow-sm" required></div>
                                                <div class="col-5"><input type="time" name="jam_pinjam" class="form-control border-white py-3 shadow-sm" required></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-4 rounded-4 bg-danger-soft">
                                            <label class="form-label small fw-black text-danger mb-3 text-uppercase">Target Pengembalian</label>
                                            <div class="row g-2">
                                                <div class="col-7"><input type="date" name="tanggal_kembali" class="form-control border-white py-3 shadow-sm" required></div>
                                                <div class="col-5"><input type="time" name="jam_kembali" class="form-control border-white py-3 shadow-sm"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-4">
                                        <label class="form-label small fw-black text-muted mb-2 text-uppercase">Catatan & Keperluan Penggunaan</label>
                                        <textarea name="catatan" class="form-control border-0 bg-light p-4" rows="4" placeholder="Jelaskan secara detail tujuan penggunaan instrumen ini..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Sisi Kanan: Summary (Panjang & Sticky) --}}
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-lg rounded-5 overflow-hidden sticky-top" style="top: 2rem;">
                            <div class="card-header bg-dark py-5 text-center">
                                <h6 class="text-white-50 mb-2 small text-uppercase fw-bold letter-spacing-2">Summary Konfirmasi</h6>
                                <h3 class="text-white mb-0 fw-extrabold">Checkout</h3>
                            </div>
                            <div class="card-body p-5">
                                <div class="mb-4">
                                    <p class="text-muted small fw-bold text-uppercase mb-3">Daftar Pinjaman:</p>
                                    <ul class="list-group list-group-flush mb-5">
                                        @foreach($keranjang as $item)
                                        <li class="list-group-item d-flex justify-content-between align-items-start px-0 bg-transparent border-light py-3">
                                            <div class="me-auto">
                                                <div class="fw-bold text-dark fs-5">{{ $item->alat->nama_alat }}</div>
                                                <small class="text-muted d-block mt-1">ID: #{{ $item->alat->id }} | {{ $item->alat->kategori->nama_kategori ?? 'Unit' }}</small>
                                            </div>
                                            <span class="badge bg-primary-soft text-primary rounded-pill px-3 py-2 fs-6">{{ $item->jumlah }} Unit</span>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="alert bg-warning-soft border-0 rounded-4 p-4 mb-5">
                                    <div class="d-flex gap-3">
                                        <div class="icon-circle bg-warning text-white shadow-sm">
                                            <i class="bi bi-shield-lock-fill"></i>
                                        </div>
                                        <div>
                                            <p class="small text-dark fw-bold mb-0">Verifikasi Petugas</p>
                                            <p class="small text-muted mb-0">Pastikan data sesuai dengan kartu identitas peminjam.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-grid gap-3">
                                    <button type="submit" class="btn btn-primary btn-lg rounded-pill py-4 fw-black fs-5 shadow-primary d-flex align-items-center justify-content-center gap-3">
                                        Proses Peminjaman <i class="bi bi-check2-all fs-4"></i>
                                    </button>
                                    <a href="{{ route('petugas.keranjang.index') }}" class="btn btn-link text-muted fw-bold py-2 text-decoration-none text-center">
                                        <i class="bi bi-chevron-left me-1"></i> Edit Keranjang
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #f8fafc;
    }

    .fw-black { font-weight: 800; }
    .fw-extrabold { font-weight: 800; }
    .letter-spacing-2 { letter-spacing: 2px; }

    .bg-danger-soft { background-color: rgba(239, 68, 68, 0.08); }
    .bg-warning-soft { background-color: rgba(245, 158, 11, 0.1); }
    .bg-primary-soft { background-color: rgba(79, 70, 229, 0.1); }

    .step-badge {
        width: 45px;
        height: 45px;
        background: #4f46e5;
        color: white;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.2rem;
        box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4);
    }

    .form-control {
        border-radius: 15px !important;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        background: #fff !important;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15) !important;
        transform: translateY(-2px);
    }

    .icon-circle {
        width: 45px;
        height: 45px;
        min-width: 45px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
    }

    .shadow-primary {
        box-shadow: 0 20px 25px -5px rgba(79, 70, 229, 0.4) !important;
    }

    .btn-primary {
        background: #4f46e5;
        border: none;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .btn-primary:hover {
        background: #4338ca;
        transform: translateY(-5px);
    }

    .list-group-item {
        border-bottom-style: dashed !important;
    }

    .fade-in {
        animation: slideUp 0.8s cubic-bezier(0.215, 0.61, 0.355, 1) forwards;
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection