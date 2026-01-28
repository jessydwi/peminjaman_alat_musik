@extends('layouts.petugas')

@section('content')
<div class="container-fluid py-4">
    {{-- HEADER & STATS --}}
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h2 class="fw-bold text-dark mb-1"><i class="bi bi-file-earmark-bar-graph text-primary me-2"></i>Laporan Sitem</h2>
            <p class="text-muted">Pantau aktivitas peminjaman dan pengembalian alat secara menyeluruh.</p>
        </div>
        <div class="col-md-6">
            <div class="row g-2">
                <div class="col-6">
                    <div class="card border-0 shadow-sm bg-primary text-white rounded-4">
                        <div class="card-body p-3">
                            <small class="opacity-75 d-block">Total Peminjaman</small>
                            <h4 class="mb-0 fw-bold">{{ $peminjaman->count() }} <small class="fs-6 fw-normal">Data</small></h4>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm bg-success text-white rounded-4">
                        <div class="card-body p-3">
                            <small class="opacity-75 d-block">Total Selesai</small>
                            <h4 class="mb-0 fw-bold">{{ $pengembalian->count() }} <small class="fs-6 fw-normal">Data</small></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER SECTION --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form action="{{ route('petugas.laporan.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">CARI DATA</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-0" placeholder="Peminjam / Alat..." value="{{ request('search') }}">
                    </div>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted">DARI TANGGAL</label>
                    <input type="date" name="start_date" class="form-control form-control-sm bg-light border-0" value="{{ request('start_date') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted">SAMPAI TANGGAL</label>
                    <input type="date" name="end_date" class="form-control form-control-sm bg-light border-0" value="{{ request('end_date') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted">STATUS (PINJAM)</label>
                    <select name="status" class="form-select form-select-sm bg-light border-0">
                        <option value="">Semua</option>
                        <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm rounded-3 px-3 w-100 shadow-sm">
                        <i class="bi bi-funnel me-1"></i> Terapkan Filter
                    </button>
                    @if(request()->anyFilled(['search', 'start_date', 'end_date', 'status']))
                        <a href="{{ route('petugas.laporan.index') }}" class="btn btn-light btn-sm rounded-3 px-3 border shadow-sm" title="Reset">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- NAV TABS --}}
    <ul class="nav nav-pills mb-4 bg-white p-2 rounded-4 shadow-sm d-inline-flex" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-3 px-4" id="pills-pinjam-tab" data-bs-toggle="pill" data-bs-target="#pills-pinjam" type="button" role="tab">
                <i class="bi bi-journal-arrow-down me-2"></i>Peminjaman
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-3 px-4" id="pills-kembali-tab" data-bs-toggle="pill" data-bs-target="#pills-kembali" type="button" role="tab">
                <i class="bi bi-journal-check me-2"></i>Pengembalian
            </button>
        </li>
    </ul>

    {{-- TAB CONTENT --}}
    <div class="tab-content" id="pills-tabContent">
        
        {{-- PANEL PEMINJAMAN --}}
        <div class="tab-pane fade show active" id="pills-pinjam" role="tabpanel">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">Riwayat Peminjaman</h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('petugas.laporan.peminjaman.pdf', request()->query()) }}" class="btn btn-danger btn-sm rounded-3 px-3 shadow-sm">
                            <i class="bi bi-file-pdf me-1"></i> PDF
                        </a>
                        <a href="{{ route('petugas.laporan.export.excel', array_merge(request()->query(), ['type' => 'peminjaman'])) }}" class="btn btn-success btn-sm rounded-3 px-3 shadow-sm">
                            <i class="bi bi-file-earmark-excel me-1"></i> Excel
                        </a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">No.</th>
                                <th>Peminjam</th>
                                <th>Detail Alat</th>
                                <th>Kode Barang</th>
                                <th class="text-center">Tgl Pinjam</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjaman as $row)
                            <tr>
                                <td class="ps-4 text-muted small">{{ $loop->iteration }}</td>
                                <td class="fw-bold">{{ $row->nama_pemilik }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $row->alat->nama_alat ?? '-' }}</div>
                                    <small class="text-primary">{{ $row->jumlah }} Unit</small>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @forelse($row->items as $item)
                                            <span class="badge bg-light text-dark border shadow-xs" style="font-size: 0.7rem;">{{ $item->kode_barang }}</span>
                                        @empty
                                            <span class="text-muted small italic">N/A</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="text-center small">{{ $row->tanggal_pinjam ? \Carbon\Carbon::parse($row->tanggal_pinjam)->translatedFormat('d M Y') : '-' }}</td>
                                <td class="text-center">
                                    <span class="badge rounded-pill px-3 py-2 
                                        {{ $row->status == 'dipinjam' ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary' }}">
                                        {{ strtoupper($row->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada data peminjaman</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- PANEL PENGEMBALIAN --}}
        <div class="tab-pane fade" id="pills-kembali" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">Riwayat Pengembalian</h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('petugas.laporan.pengembalian.pdf', request()->query()) }}" class="btn btn-danger btn-sm rounded-3 px-3 shadow-sm">
                            <i class="bi bi-file-pdf me-1"></i> PDF
                        </a>
                        <a href="{{ route('petugas.laporan.export.excel', array_merge(request()->query(), ['type' => 'pengembalian'])) }}" class="btn btn-success btn-sm rounded-3 px-3 shadow-sm">
                            <i class="bi bi-file-earmark-excel me-1"></i> Excel
                        </a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">No.</th>
                                <th>Peminjam</th>
                                <th>Alat & Kondisi</th>
                                <th class="text-center">Tgl Pinjam/Kembali</th>
                                <th class="text-center">Denda</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pengembalian as $row)
                            @php $p = $row->peminjaman; @endphp
                            <tr>
                                <td class="ps-4 text-muted small">{{ $loop->iteration }}</td>
                                <td class="fw-bold">{{ $p->nama_pemilik ?? '-' }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $p->alat->nama_alat ?? '-' }}</div>
                                    <span class="badge {{ $row->kondisi_barang == 'baik' ? 'bg-success' : 'bg-danger' }} p-1 px-2" style="font-size: 0.7rem;">
                                        Kondisi: {{ ucfirst($row->kondisi_barang) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="small fw-bold">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/y') }}</div>
                                    <div class="small text-success">{{ \Carbon\Carbon::parse($row->tanggal_dikembalikan)->format('d/m/y H:i') }}</div>
                                </td>
                                <td class="text-center">
                                    @if($row->denda > 0)
                                        <span class="text-danger fw-bold">Rp{{ number_format($row->denda, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="small"><i class="bi bi-person-check me-1"></i>{{ $row->confirmedBy->name ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada data pengembalian</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    /* Custom UI */
    .rounded-4 { border-radius: 1rem !important; }
    .shadow-xs { box-shadow: 0 .125rem .25rem rgba(0,0,0,.04) !important; }
    
    /* Navigation Style */
    .nav-pills .nav-link { color: #6c757d; font-weight: 500; transition: 0.3s; }
    .nav-pills .nav-link.active { background-color: #0d6efd; color: white; box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2); }
    
    /* Table Styling */
    .table thead th { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: none; }
    .bg-primary-subtle { background-color: #e7f1ff !important; }
    .bg-secondary-subtle { background-color: #f8f9fa !important; }
    .bg-success-subtle { background-color: #e8f7f0 !important; }
    
    .table-hover tbody tr:hover { background-color: #fbfcfe; transform: scale(1.002); transition: 0.2s; }
    
    .italic { font-style: italic; }

    .form-control-sm, .form-select-sm {
        height: 38px;
        font-size: 0.85rem;
    }
    .input-group-text {
        border-right: none;
    }
    .form-label {
        margin-bottom: 0.3rem;
    }
</style>
@endsection