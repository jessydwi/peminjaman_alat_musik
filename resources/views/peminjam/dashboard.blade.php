@extends('layouts.peminjam')

@section('content')
<style>
    .welcome-banner {
        background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        border-radius: 24px;
        padding: 40px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 30px;
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
    }
    .welcome-banner h2 { font-weight: 800; }
    .welcome-banner .btn-banner {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        border-radius: 12px;
        padding: 10px 20px;
        transition: 0.3s;
    }
    .welcome-banner .btn-banner:hover { background: white; color: #6366f1; }
    
    .stat-card {
        border: none;
        border-radius: 20px;
        transition: transform 0.3s;
        box-shadow: 0 5px 15px rgba(0,0,0,0.02);
    }
    .stat-card:hover { transform: translateY(-5px); }
    
    .icon-box {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    
    /* Warna Subtitle Custom */
    .bg-danger-subtle { background-color: rgba(220, 53, 69, 0.1) !important; }
    .text-danger { color: #dc3545 !important; }

    .profile-info-label { color: #94a3b8; font-size: 0.85rem; font-weight: 600; margin-bottom: 0; }
    .profile-info-value { font-weight: 700; color: #1e293b; }
</style>

<div class="container-fluid py-2">
    {{-- WELCOME BANNER --}}
    <div class="welcome-banner d-flex align-items-center justify-content-between">
        <div style="position: relative; z-index: 2;">
            <span class="badge bg-white text-primary mb-2 px-3 py-2 rounded-pill fw-bold">Selamat Datang di MelodyMember</span>
            <h2>Halo, {{ Auth::user()->name }}! 👋</h2>
            <p class="opacity-75 mb-4">Siap untuk membuat harmoni hari ini? <br>Kelola peminjaman alat musik Anda dengan lebih mudah dan cepat.</p>
            <div class="d-flex gap-2">
                <a href="{{ route('peminjam.alat.index') }}" class="btn btn-banner">
                    <i class="bi bi-search me-2"></i> Cari Alat Musik
                </a>
                <a href="{{ route('peminjam.riwayat') }}" class="btn btn-banner">
                    <i class="bi bi-clock-history me-2"></i> Riwayat Anda
                </a>
            </div>
        </div>
        <div class="d-none d-lg-block">
            <i class="bi bi-music-player text-white opacity-25" style="font-size: 10rem;"></i>
        </div>
    </div>

    {{-- STATS SECTION --}}
    <div class="row g-4 mb-5">
        {{-- Card: Sedang Dipinjam --}}
        <div class="col-md-3">
            <div class="card stat-card p-3 border-start border-4 border-warning">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-box bg-warning-subtle text-warning">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">{{ $peminjaman->where('status', 'dipinjam')->count() }}</h4>
                        <small class="text-muted">Alat Dipinjam</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card: Total Selesai --}}
        <div class="col-md-3">
            <div class="card stat-card p-3 border-start border-4 border-primary">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-box bg-primary-subtle text-primary">
                        <i class="bi bi-check2-all"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">{{ $peminjaman->where('status', 'dikembalikan')->count() }}</h4>
                        <small class="text-muted">Total Selesai</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card: Total Biaya --}}
        <div class="col-md-3">
            <div class="card stat-card p-3 border-start border-4 border-success">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-box bg-success-subtle text-success">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">Rp {{ number_format($peminjaman->sum('biaya_pinjam'), 0, ',', '.') }}</h4>
                        <small class="text-muted">Total Biaya</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card Baru: Total Denda --}}
        <div class="col-md-3">
            <div class="card stat-card p-3 border-start border-4 border-danger">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-box bg-danger-subtle text-danger">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">Rp {{ number_format($peminjaman->sum('denda'), 0, ',', '.') }}</h4>
                        <small class="text-muted">Tunggakan Denda</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- PROFIL CARD --}}
        <div class="col-lg-4">
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden h-100">
                <div class="card-body p-4 text-center">
                    <div class="bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2rem; font-weight: 800;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <h5 class="fw-bold mb-1">{{ Auth::user()->name }}</h5>
                    <p class="text-muted mb-4 small">@ {{ Auth::user()->username }}</p>
                    
                    <hr class="opacity-50">
                    
                    <div class="text-start mt-4">
                        <div class="mb-3">
                            <p class="profile-info-label">Email</p>
                            <p class="profile-info-value">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="mb-3">
                            <p class="profile-info-label">Nomor WhatsApp</p>
                            <p class="profile-info-value">{{ Auth::user()->peminjam->no_hp ?? '-' }}</p>
                        </div>
                        <div class="mb-3">
                            <p class="profile-info-label">Alamat</p>
                            <p class="profile-info-value">{{ Auth::user()->peminjam->alamat ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- AKTIVITAS TERAKHIR --}}
        <div class="col-lg-8">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 p-4 d-flex align-items-center justify-content-between">
                    <h5 class="fw-bold mb-0">Aktivitas Peminjaman Terakhir</h5>
                    <a href="{{ route('peminjam.riwayat') }}" class="btn btn-sm btn-light text-primary fw-bold px-3 rounded-pill">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr style="font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">
                                    <th class="ps-4">Alat Musik</th>
                                    <th>Durasi</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Biaya & Denda</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($peminjaman->take(5) as $item)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="p-2 bg-light rounded-3 text-primary">
                                                <i class="bi bi-music-note-beamed"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $item->alat->nama_alat ?? '-' }}</div>
                                                <small class="text-muted">{{ $item->jumlah }} Unit</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-size: 0.85rem;">
                                            <i class="bi bi-calendar-check me-1 text-primary"></i> 
                                            {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/M') }} - 
                                            {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/M') }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($item->status === 'dikembalikan')
                                            <span class="badge bg-primary-subtle text-primary px-3 rounded-pill">Selesai</span>
                                        @elseif($item->status === 'dipinjam')
                                            <span class="badge bg-warning-subtle text-warning px-3 rounded-pill">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary px-3 rounded-pill">{{ strtoupper($item->status) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="fw-bold text-dark">Rp{{ number_format($item->biaya_pinjam, 0, ',', '.') }}</div>
                                        @if($item->denda > 0)
                                            <small class="text-danger fw-semibold">+ Denda: Rp{{ number_format($item->denda, 0, ',', '.') }}</small>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <img src="https://illustrations.popsy.co/amber/no-messages.svg" alt="Empty" style="width: 150px;">
                                        <p class="mt-3 text-muted fw-500">Belum ada aktivitas musik yang tercatat.</p>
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
@endsection