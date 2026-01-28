@extends('layouts.petugas')

@section('page-title', 'Dashboard Overview')

@section('content')
<div class="container-fluid fade-in">

    {{-- Statistik Row --}}
    <div class="row g-4 mb-5">
        {{-- Card: Total Pinjam --}}
        <div class="col-md">
            <div class="stat-card p-4 bg-white rounded-4 shadow-sm border-0 d-flex align-items-center">
                <div class="icon-box bg-primary-soft text-primary me-3">
                    <i class="bi bi-clipboard2-data fs-4"></i>
                </div>
                <div>
                    <small class="text-muted fw-semibold d-block">Total Pinjam</small>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalPeminjaman }}</h3>
                </div>
            </div>
        </div>

        {{-- Card: Sedang Dipinjam --}}
        <div class="col-md">
            <div class="stat-card p-4 bg-white rounded-4 shadow-sm border-0 d-flex align-items-center border-start border-warning border-4">
                <div class="icon-box bg-warning-soft text-warning me-3">
                    <i class="bi bi-hourglass-split fs-4"></i>
                </div>
                <div>
                    <small class="text-muted fw-semibold d-block">Sedang Dipinjam</small>
                    <h3 class="fw-bold mb-0 text-dark">{{ $dipinjam }}</h3>
                </div>
            </div>
        </div>

        {{-- Card: Selesai --}}
        <div class="col-md">
            <div class="stat-card p-4 bg-white rounded-4 shadow-sm border-0 d-flex align-items-center border-start border-success border-4">
                <div class="icon-box bg-success-soft text-success me-3">
                    <i class="bi bi-check2-all fs-4"></i>
                </div>
                <div>
                    <small class="text-muted fw-semibold d-block">Selesai</small>
                    <h3 class="fw-bold mb-0 text-dark">{{ $selesai }}</h3>
                </div>
            </div>
        </div>

        {{-- Card: Terlambat --}}
        <div class="col-md">
            <div class="stat-card p-4 bg-white rounded-4 shadow-sm border-0 d-flex align-items-center border-start border-danger border-4">
                <div class="icon-box bg-danger-soft text-danger me-3">
                    <i class="bi bi-exclamation-octagon fs-4"></i>
                </div>
                <div>
                    <small class="text-muted fw-semibold d-block">Terlambat</small>
                    <h3 class="fw-bold mb-0 text-dark">{{ $terlambat ?? 0 }}</h3>
                </div>
            </div>
        </div>

        {{-- CARD BARU: PENDAPATAN DENDA --}}
        <div class="col-md">
            <div class="stat-card p-4 bg-white rounded-4 shadow-sm border-0 d-flex align-items-center border-start border-info border-4">
                <div class="icon-box bg-info-soft text-info me-3">
                    <i class="bi bi-cash-stack fs-4"></i>
                </div>
                <div>
                    <small class="text-muted fw-semibold d-block">Total Denda</small>
                    <h3 class="fw-bold mb-0 text-dark">Rp{{ number_format($totalDenda ?? 0, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik Aktivitas & Aksi Cepat --}}
    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="card border-0 rounded-4 shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0"><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Tren Peminjaman</h5>
                    <span class="badge bg-light text-primary rounded-pill px-3">7 Hari Terakhir</span>
                </div>
                <canvas id="loanChart" style="max-height: 300px;"></canvas>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 rounded-4 shadow-sm p-4 h-100 bg-dark text-white overflow-hidden position-relative">
                <div class="position-relative z-index-1">
                    <h5 class="fw-bold mb-4">Aksi Cepat</h5>
                    <div class="d-grid gap-3">
                        <a href="{{ route('petugas.peminjaman.index') }}" class="btn btn-primary rounded-3 py-3 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-plus-lg"></i> Peminjaman Baru
                        </a>
                        <a href="{{ route('petugas.pengembalian.index') }}" class="btn btn-outline-light rounded-3 py-3 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-arrow-return-left"></i> Proses Kembali
                        </a>
                        <a href="{{ route('petugas.laporan.index') }}" class="btn btn-light rounded-3 py-3 d-flex align-items-center justify-content-center gap-2 text-dark fw-bold">
                            <i class="bi bi-file-earmark-pdf"></i> Cetak Laporan
                        </a>
                    </div>
                </div>
                <i class="bi bi-lightning-charge-fill position-absolute text-white-50 opacity-25" style="font-size: 150px; bottom: -40px; right: -20px;"></i>
            </div>
        </div>
    </div>

    {{-- Tabel Terbaru --}}
    <div class="card border-0 rounded-4 shadow-sm overflow-hidden">
        <div class="card-header bg-white border-0 p-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold m-0 text-dark">Peminjaman Terbaru</h5>
                <a href="{{ route('petugas.peminjaman.index') }}" class="btn btn-sm btn-light rounded-pill px-3">Lihat Semua</a>
            </div>
        </div>
        <div class="table-responsive px-4 pb-4">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted" style="font-size: 0.85rem;">
                        <th class="border-0 px-3">NO</th>
                        <th class="border-0">PEMINJAM</th>
                        <th class="border-0">TANGGAL PINJAM</th>
                        <th class="border-0 text-center">STATUS</th>
                        <th class="border-0 text-end">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamanTerbaru as $item)
                    <tr class="table-row">
                        <td class="px-3 fw-bold text-muted">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-small">{{ strtoupper(substr($item->user->name, 0, 1)) }}</div>
                                <span class="fw-semibold">{{ $item->user->name }}</span>
                            </div>
                        </td>
                        <td>
                            <i class="bi bi-calendar3 me-2 text-muted"></i>
                            {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}
                        </td>
                        <td class="text-center">
                            @if($item->status == 'dipinjam')
                                <span class="badge bg-warning-soft text-warning px-3 py-2 rounded-pill">Dipinjam</span>
                            @else
                                <span class="badge bg-success-soft text-success px-3 py-2 rounded-pill">Selesai</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="#" class="btn btn-sm btn-light rounded-circle shadow-sm">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Belum ada data peminjaman</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- SCRIPT & STYLES --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('loanChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Jumlah Peminjaman',
                data: [12, 19, 15, 25, 22, 10, 5], 
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#6366f1',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { display: false } },
                x: { grid: { display: false } }
            }
        }
    });
</script>

<style>
    .bg-primary-soft { background: rgba(99, 102, 241, 0.1); }
    .bg-warning-soft { background: rgba(255, 193, 7, 0.1); }
    .bg-success-soft { background: rgba(25, 135, 84, 0.1); }
    .bg-danger-soft { background: rgba(220, 53, 69, 0.1); }
    .bg-info-soft { background: rgba(13, 202, 240, 0.1); } /* Warna baru untuk Denda */

    .icon-box {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stat-card {
        transition: 0.3s;
        border: 1px solid #f1f5f9;
        min-height: 100px;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }

    .avatar-small {
        width: 35px;
        height: 35px;
        background: #f1f5f9;
        color: #6366f1;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-weight: 700;
        font-size: 12px;
    }

    .table-row {
        transition: 0.2s;
        border-bottom: 1px solid #f8fafc;
    }

    .table-row:hover {
        background-color: #f8fafc;
    }

    .z-index-1 { z-index: 1; }
</style>
@endsection