@extends('layouts.admin')

@section('title', 'Dashboard - Melody Admin')

@section('content')
<div class="page-header mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h6 class="text-uppercase text-muted fw-bold mb-1" style="letter-spacing: 1px; font-size: 0.75rem;">Ringkasan Sistem</h6>
            <h1 class="fw-bold text-dark mb-2">
                Selamat Datang, <span class="text-primary">{{ Auth::user()->name }}</span>!
            </h1>
            <p class="text-secondary mb-0">
                Inilah statistik terkini dari inventaris dan pendapatan denda alat musik Anda.
            </p>
        </div>
        <div class="col-md-4 d-none d-md-flex justify-content-end">
            <div class="bg-white p-3 rounded-4 shadow-sm border d-flex align-items-center gap-3">
                <div class="icon-box bg-light-primary text-primary p-2 rounded-3">
                    <i class="bi bi-calendar3 fs-4"></i>
                </div>
                <div>
                    <small class="text-muted d-block">Tanggal Hari Ini</small>
                    <span class="fw-bold">{{ date('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="admin-content">

    {{-- ================= STAT CARD ================= --}}
    <div class="row g-4 mb-4">
        {{-- Card Total Alat --}}
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden stat-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="stat-icon-circle bg-soft-indigo text-indigo">
                            <i class="bi bi-wrench"></i>
                        </div>
                        <span class="badge bg-soft-success text-success rounded-pill">+{{ $totalAlatBaru ?? 0 }} Baru</span>
                    </div>
                    <h6 class="text-muted fw-medium mb-1">Total Inventaris</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($totalAlat ?? 0) }} <small class="fs-6 fw-normal text-muted">Unit</small></h2>
                </div>
                <div class="progress rounded-0" style="height: 4px;">
                    <div class="progress-bar bg-indigo" style="width: 100%"></div>
                </div>
            </div>
        </div>

        {{-- Card Peminjaman --}}
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden stat-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="stat-icon-circle bg-soft-purple text-purple">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>
                        <span class="text-muted small">Aktif</span>
                    </div>
                    <h6 class="text-muted fw-medium mb-1">Peminjaman Aktif</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($totalPeminjaman ?? 0) }} <small class="fs-6 fw-normal text-muted">Trx</small></h2>
                </div>
                <div class="progress rounded-0" style="height: 4px;">
                    <div class="progress-bar bg-purple" style="width: 100%"></div>
                </div>
            </div>
        </div>

        {{-- Card Total Denda (TAMBAHAN BARU) --}}
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden stat-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="stat-icon-circle bg-soft-danger text-danger">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <span class="badge bg-soft-danger text-danger rounded-pill">Total Denda</span>
                    </div>
                    <h6 class="text-muted fw-medium mb-1">Pendapatan Denda</h6>
                    <h2 class="fw-bold mb-0"><small class="fs-6 fw-bold">Rp</small> {{ number_format($totalDenda ?? 0, 0, ',', '.') }}</h2>
                </div>
                <div class="progress rounded-0" style="height: 4px;">
                    <div class="progress-bar bg-danger" style="width: 100%"></div>
                </div>
            </div>
        </div>

        {{-- Card Pengguna --}}
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden stat-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="stat-icon-circle bg-soft-blue text-blue">
                            <i class="bi bi-people"></i>
                        </div>
                        <i class="bi bi-three-dots text-muted"></i>
                    </div>
                    <h6 class="text-muted fw-medium mb-1">Total Pengguna</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($totalPengguna ?? 0) }} <small class="fs-6 fw-normal text-muted">Akun</small></h2>
                </div>
                <div class="progress rounded-0" style="height: 4px;">
                    <div class="progress-bar bg-blue" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        {{-- ================= TABLE ================= --}}
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-bold text-dark">Aktivitas Transaksi Terbaru</h5>
                    <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-sm btn-light text-primary fw-semibold rounded-3 px-3">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="py-3 px-4 text-muted small fw-bold">PENGGUNA</th>
                                    <th class="py-3 px-4 text-muted small fw-bold">ALAT MUSIK</th>
                                    <th class="py-3 px-4 text-muted small fw-bold text-center">DENDA</th>
                                    <th class="py-3 px-4 text-muted small fw-bold">STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentLoans ?? [] as $loan)
                                    <tr class="border-bottom-0">
                                        <td class="py-3 px-4">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="avatar-sm-table bg-soft-indigo text-indigo">
                                                    {{ strtoupper(substr($loan->user->name, 0, 1)) }}
                                                </div>
                                                <span class="fw-semibold">{{ $loan->user->name }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4 text-secondary">{{ $loan->alat->nama_alat }}</td>
                                        <td class="py-3 px-4 text-center">
                                            @if($loan->denda > 0)
                                                <span class="text-danger fw-bold">Rp {{ number_format($loan->denda, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4">
                                            @if($loan->status === 'dipinjam')
                                                <span class="badge bg-soft-warning text-warning px-3 py-2 rounded-pill">Dipinjam</span>
                                            @elseif($loan->status === 'dikembalikan')
                                                <span class="badge bg-soft-success text-success px-3 py-2 rounded-pill">Selesai</span>
                                            @else
                                                <span class="badge bg-soft-secondary text-secondary px-3 py-2 rounded-pill">{{ ucfirst($loan->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted small">Belum ada aktivitas transaksi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= DISTRIBUSI STATUS ================= --}}
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold text-dark">Kondisi Barang</h5>
                </div>
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    <div style="height: 250px; width: 100%;">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= GRAFIK DUAL (TREN PINJAM & DENDA) ================= --}}
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-header bg-white border-0 py-4 d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0 fw-bold text-dark">Analisis Pertumbuhan Peminjaman & Denda</h5>
                <small class="text-muted">Perbandingan volume transaksi dengan nominal denda yang masuk</small>
            </div>
        </div>
        <div class="card-body">
            <div style="height: 350px;">
                <canvas id="dualChart"></canvas>
            </div>
        </div>
    </div>

</div>

{{-- Data JSON --}}
<script type="application/json" id="peminjaman-data">{!! json_encode($peminjamanPerBulan ?? []) !!}</script>
<script type="application/json" id="denda-data">{!! json_encode($dendaPerBulan ?? []) !!}</script> {{-- DATA DENDA BARU --}}
<script type="application/json" id="status-data">{!! json_encode($statusDistribusi ?? []) !!}</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pData = JSON.parse(document.getElementById('peminjaman-data').textContent);
    const dData = JSON.parse(document.getElementById('denda-data').textContent);
    const sData = JSON.parse(document.getElementById('status-data').textContent);

    const labels = Object.keys(pData);

    // DUAL CHART (PINJAM & DENDA)
    new Chart(document.getElementById('dualChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Jumlah Peminjaman',
                    data: Object.values(pData),
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    fill: true,
                    tension: 0.4,
                    yAxisID: 'y',
                },
                {
                    label: 'Total Denda (Rp)',
                    data: Object.values(dData),
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    fill: false,
                    borderDash: [5, 5],
                    tension: 0.4,
                    yAxisID: 'y1',
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: { legend: { position: 'top', align: 'end' } },
            scales: {
                y: { 
                    type: 'linear', display: true, position: 'left',
                    title: { display: true, text: 'Jumlah Transaksi' },
                    grid: { borderDash: [5, 5] } 
                },
                y1: {
                    type: 'linear', display: true, position: 'right',
                    title: { display: true, text: 'Rupiah (Denda)' },
                    grid: { drawOnChartArea: false }, // Jangan timpa garis grid kiri
                }
            }
        }
    });

    // DONUT CHART
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(sData),
            datasets: [{
                data: Object.values(sData),
                backgroundColor: ['#6366f1', '#f59e0b', '#10b981', '#ef4444'],
                borderWidth: 0,
                hoverOffset: 15
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
            }
        }
    });
});
</script>

<style>
    /* Tambahan warna merah untuk denda */
    .bg-soft-danger { background: #fef2f2; }
    .text-danger { color: #ef4444; }
    .bg-danger { background: #ef4444; }

    /* UI Elements */
    .bg-soft-indigo { background: #eef2ff; }
    .text-indigo { color: #6366f1; }
    .bg-indigo { background: #6366f1; }
    .bg-soft-purple { background: #f5f3ff; }
    .text-purple { color: #8b5cf6; }
    .bg-purple { background: #8b5cf6; }
    .bg-soft-blue { background: #eff6ff; }
    .text-blue { color: #3b82f6; }
    .bg-blue { background: #3b82f6; }
    .bg-soft-success { background: #ecfdf5; }
    .text-success { color: #10b981; }
    .bg-soft-warning { background: #fffbeb; }
    .text-warning { color: #f59e0b; }
    .stat-card { transition: transform 0.2s; cursor: default; }
    .stat-card:hover { transform: translateY(-5px); }
    .stat-icon-circle { width: 48px; height: 48px; border-radius: 12px; display: grid; place-items: center; font-size: 1.5rem; }
    .avatar-sm-table { width: 32px; height: 32px; border-radius: 8px; display: grid; place-items: center; font-size: 0.8rem; font-weight: bold; }
</style>
@endsection