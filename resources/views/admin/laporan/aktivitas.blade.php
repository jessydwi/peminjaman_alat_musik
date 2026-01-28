@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    {{-- HEADER SECTION --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Laporan Aktivitas Sistem</h2>
            <p class="text-muted mb-0 small">Pemantauan log login, logout, dan transaksi alat secara real-time.</p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-outline-dark rounded-pill px-4 shadow-sm">
                <i class="bi bi-printer me-2"></i>Cetak Laporan
            </button>
        </div>
    </div>

    {{-- TOP STATS & FILTER ROW --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <form method="GET" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-uppercase text-muted">Dari Tanggal</label>
                            <input type="date" name="start_date" class="form-control rounded-3" value="{{ $startDate ?? '' }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-uppercase text-muted">Sampai Tanggal</label>
                            <input type="date" name="end_date" class="form-control rounded-3" value="{{ $endDate ?? '' }}">
                        </div>
                        <div class="col-md-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary rounded-pill w-100 fw-bold shadow-sm">Filter</button>
                            <a href="{{ route('admin.laporan.aktivitas') }}" class="btn btn-light rounded-pill w-100 border fw-bold">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 bg-primary text-white h-100">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="text-white-50 fw-bold text-uppercase mb-1 small">Peminjaman</h6>
                        <h2 class="mb-0 fw-bold">{{ $peminjaman->count() }}</h2>
                        <small class="text-white-50">Total Transaksi</small>
                    </div>
                    <div class="fs-1 opacity-25"><i class="bi bi-graph-up-arrow"></i></div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 bg-danger text-white h-100">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="text-white-50 fw-bold text-uppercase mb-1 small">Total Denda</h6>
                        <h2 class="mb-0 fw-bold">Rp{{ number_format($pengembalian->sum('denda'), 0, ',', '.') }}</h2>
                        <small class="text-white-50">Periode Terpilih</small>
                    </div>
                    <div class="fs-1 opacity-25"><i class="bi bi-cash-stack"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- MAIN REPORT TABS --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-0 p-0">
            <ul class="nav nav-tabs nav-fill border-0 shadow-sm" id="reportTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active py-3 fw-bold border-0" data-bs-toggle="tab" href="#authLogs">
                        <i class="bi bi-shield-lock me-2"></i>Log Akses
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-3 fw-bold border-0" data-bs-toggle="tab" href="#activeLoans">
                        <i class="bi bi-clock-history me-2"></i>Peminjaman Aktif
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-3 fw-bold border-0" data-bs-toggle="tab" href="#transactionHistory">
                        <i class="bi bi-journal-check me-2"></i>Riwayat & Denda
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="tab-content p-4 bg-white">
            {{-- TAB: LOG AKSES --}}
            <div class="tab-pane fade show active" id="authLogs">
                <div class="row g-3">
                    <div class="col-md-4 border-end">
                        <h6 class="fw-bold text-success mb-3 small text-uppercase"><i class="bi bi-box-arrow-in-right me-2"></i>Login</h6>
                        <table class="table table-sm table-hover align-middle">
                            <tbody class="small">
                                @forelse($usersLogin as $u)
                                <tr>
                                    <td class="py-2 text-dark">{{ $u->user->name ?? '-' }}</td>
                                    <td class="text-end text-muted">{{ \Carbon\Carbon::parse($u->waktu)->format('d/m H:i') }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="2" class="text-center py-3 text-muted">Kosong</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-4 border-end">
                        <h6 class="fw-bold text-primary mb-3 small text-uppercase"><i class="bi bi-person-plus me-2"></i>Registrasi</h6>
                        <table class="table table-sm table-hover align-middle">
                            <tbody class="small">
                                @forelse($usersRegister as $u)
                                <tr>
                                    <td class="py-2 text-dark">{{ $u->user->name ?? '-' }} <span class="badge bg-primary-subtle text-primary ms-1" style="font-size: 10px">NEW</span></td>
                                    <td class="text-end text-muted">{{ \Carbon\Carbon::parse($u->waktu)->format('d/m H:i') }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="2" class="text-center py-3 text-muted">Kosong</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-bold text-danger mb-3 small text-uppercase"><i class="bi bi-box-arrow-right me-2"></i>Logout</h6>
                        <table class="table table-sm table-hover align-middle">
                            <tbody class="small">
                                @forelse($usersLogout as $u)
                                <tr>
                                    <td class="py-2 text-dark">{{ $u->user->name ?? '-' }}</td>
                                    <td class="text-end text-muted">{{ \Carbon\Carbon::parse($u->waktu)->format('d/m H:i') }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="2" class="text-center py-3 text-muted">Kosong</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- TAB: PEMINJAMAN AKTIF --}}
            <div class="tab-pane fade" id="activeLoans">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr class="small text-uppercase">
                                <th>Peminjam</th><th>Nama Alat</th><th class="text-center">Jumlah</th><th>Tgl Pinjam</th><th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjamanAktif as $p)
                            <tr>
                                <td class="fw-bold text-dark">{{ $p->user->name }}</td>
                                <td>{{ $p->alat->nama_alat }}</td>
                                <td class="text-center"><span class="badge bg-light text-dark border">{{ $p->jumlah }} Unit</span></td>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                                <td><span class="badge bg-warning text-dark rounded-pill px-3">Masih Dipinjam</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-5 text-muted small">Semua alat sudah dikembalikan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- TAB: RIWAYAT TRANSAKSI DENGAN LAPORAN DENDA --}}
            <div class="tab-pane fade" id="transactionHistory">
                <div class="row g-4">
                    {{-- Sisi Kiri: Tabel Riwayat --}}
                    <div class="col-lg-8">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-list-check me-2"></i>Detail Pengembalian</h6>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle border-start border-end">
                                <thead class="table-dark">
                                    <tr class="small text-uppercase">
                                        <th>User</th><th>Alat</th><th>Tgl Kembali</th><th>Denda</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pengembalian as $k)
                                    <tr>
                                        <td class="fw-medium text-dark">{{ $k->peminjaman->user->name }}</td>
                                        <td>{{ $k->peminjaman->alat->nama_alat }}</td>
                                        <td class="small">{{ \Carbon\Carbon::parse($k->tanggal_dikembalikan)->format('d M Y') }}</td>
                                        <td class="fw-bold text-danger">Rp{{ number_format($k->denda, 0, ',', '.') }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="4" class="text-center py-5 text-muted">Belum ada riwayat.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Sisi Kanan: Laporan Ringkasan Denda --}}
                    <div class="col-lg-4">
                        <div class="card border-0 bg-light rounded-4 shadow-sm">
                            <div class="card-body p-4">
                                <h6 class="fw-bold text-dark mb-4 small text-uppercase"><i class="bi bi-calculator me-2"></i>Ringkasan Finansial</h6>
                                
                                <div class="mb-4 text-center">
                                    <p class="text-muted small mb-1">Total Pendapatan Denda</p>
                                    <h3 class="fw-bold text-danger">Rp{{ number_format($pengembalian->sum('denda'), 0, ',', '.') }}</h3>
                                </div>

                                <hr class="my-3">

                                <div class="mb-3">
                                    <label class="small fw-bold text-muted d-block mb-2 text-uppercase">Kondisi Alat Kembali</label>
                                    @php
                                        $total = $pengembalian->count() ?: 1;
                                        $baikCount = $pengembalian->where('kondisi_barang', 'baik')->count();
                                        $rusakCount = $pengembalian->where('kondisi_barang', '!=', 'baik')->count();
                                        $persenBaik = ($baikCount / $total) * 100;
                                    @endphp
                                    <div class="progress mb-2" style="height: 10px; border-radius: 10px">
                                        <div class="progress-bar bg-success" style="width: {{ $persenBaik }}%"></div>
                                        <div class="progress-bar bg-danger" style="width: {{ 100 - $persenBaik }}%"></div>
                                    </div>
                                    <div class="d-flex justify-content-between small text-muted">
                                        <span>Baik: <strong>{{ $baikCount }}</strong></span>
                                        <span>Rusak/Hilang: <strong>{{ $rusakCount }}</strong></span>
                                    </div>
                                </div>

                                <div class="alert alert-warning border-0 small mb-0 mt-4">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                    Data berdasarkan filter tanggal yang aktif.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
    
    .nav-tabs .nav-link {
        color: #6c757d;
        background-color: #f8f9fa;
        border-bottom: 2px solid #eee !important;
        transition: all 0.2s ease-in-out;
    }
    
    .nav-tabs .nav-link.active {
        color: #0d6efd !important;
        background-color: #fff !important;
        border-bottom: 3px solid #0d6efd !important;
    }
    
    .table thead th { font-weight: 700; border-top: none; }
    .bg-success-subtle { background-color: #e6fcf5; }
    .bg-danger-subtle { background-color: #fff5f5; }
    
    @media print {
        .btn, .nav-tabs, .card-header, form, .alert { display: none !important; }
        .tab-pane { display: block !important; opacity: 1 !important; visibility: visible !important; }
        .card { box-shadow: none !important; border: 1px solid #ddd !important; }
        body { background-color: #fff; }
        .col-lg-8, .col-lg-4 { width: 100% !important; flex: 0 0 100% !important; max-width: 100% !important; }
    }
</style>
@endsection