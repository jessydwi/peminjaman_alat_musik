@extends('layouts.petugas')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                <i class="bi bi-journal-check text-primary me-2"></i>Daftar Peminjaman
            </h2>
            <p class="text-muted small">Kelola dan pantau status peminjaman alat secara real-time.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form action="{{ route('petugas.peminjaman.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">CARI</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-0" placeholder="Nama atau Alat..." value="{{ request('search') }}">
                    </div>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted">STATUS</label>
                    <select name="status" class="form-select bg-light border-0">
                        <option value="">Semua Status</option>
                        <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        <option value="menunggu_perpanjangan" {{ request('status') == 'menunggu_perpanjangan' ? 'selected' : '' }}>Perpanjangan</option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted">DARI TANGGAL</label>
                    <input type="date" name="start_date" class="form-control bg-light border-0" value="{{ request('start_date') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted">SAMPAI TANGGAL</label>
                    <input type="date" name="end_date" class="form-control bg-light border-0" value="{{ request('end_date') }}">
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 flex-grow-1 shadow-sm">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    @if(request()->anyFilled(['search', 'status', 'start_date', 'end_date']))
                        <a href="{{ route('petugas.peminjaman.index') }}" class="btn btn-light rounded-pill px-3 shadow-sm border">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            @if($peminjaman->isEmpty())
                <div class="text-center py-5">
                    <img src="https://illustrations.popsy.co/gray/data-report.svg" alt="empty" style="width: 150px;" class="mb-3">
                    <p class="text-muted fw-medium">Belum ada data peminjaman saat ini.</p>
                </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light border-bottom">
                        <tr>
                            <th class="ps-4 py-3 text-muted fw-bold small uppercase">PEMINJAM & ALAT</th>
                            <th class="py-3 text-muted fw-bold small uppercase text-center">QTY</th>
                            <th class="py-3 text-muted fw-bold small uppercase">STATUS</th>
                            <th class="py-3 text-muted fw-bold small uppercase">WAKTU PINJAM</th>
                            <th class="py-3 text-muted fw-bold small uppercase">WAKTU KEMBALI</th>
                            <th class="py-3 text-muted fw-bold small uppercase text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($peminjaman as $item)
                        <tr class="table-row-hover">
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-soft-blue me-3">
                                        {{ substr($item->nama_pemilik, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark mb-0">{{ $item->nama_pemilik ?? '-' }}</div>
                                        <div class="text-primary small fw-medium">{{ $item->alat->nama_alat ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill bg-light text-dark border">{{ $item->jumlah }} Unit</span>
                            </td>
                            <td>
                                @php
                                    $statusClasses = [
                                        'menunggu' => 'status-secondary',
                                        'dipinjam' => 'status-warning',
                                        'ditolak' => 'status-danger',
                                        'dikembalikan' => 'status-success',
                                        'menunggu_perpanjangan' => 'status-info'
                                    ];
                                    $class = $statusClasses[$item->status] ?? 'status-secondary';
                                @endphp
                                <span class="badge-status {{ $class }}">
                                    {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                </span>
                                
                                @if($item->status === 'menunggu_perpanjangan')
                                    <div class="mt-1 small-text-info">
                                        <i class="bi bi-clock-history"></i> Req: {{ \Carbon\Carbon::parse($item->tanggal_kembali_baru)->format('d/m/y') }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark small">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</div>
                                <div class="text-muted extra-small">{{ \Carbon\Carbon::parse($item->jam_pinjam)->format('H:i') }} WIB</div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark small">{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}</div>
                                <div class="text-muted extra-small">{{ \Carbon\Carbon::parse($item->jam_kembali)->format('H:i') }} WIB</div>
                            </td>
                            <td class="pe-4 text-center">
                                <div class="btn-group shadow-sm border rounded-pill overflow-hidden">
                                    <a href="{{ route('petugas.peminjaman.show', $item->id) }}" class="btn btn-white btn-sm px-3 border-0" title="Detail">
                                        <i class="bi bi-eye text-primary"></i>
                                    </a>

                                    {{-- AKSI KHUSUS PERPANJANGAN --}}
                                    @if($item->status === 'menunggu_perpanjangan')
                                        <button type="button" class="btn btn-white btn-sm px-3 border-start" 
                                                data-bs-toggle="modal" data-bs-target="#approveExtendModal{{ $item->id }}" title="Setujui Perpanjangan">
                                            <i class="bi bi-calendar-check text-success"></i>
                                        </button>
                                        <button type="button" class="btn btn-white btn-sm px-3 border-start" 
                                                data-bs-toggle="modal" data-bs-target="#rejectExtendModal{{ $item->id }}" title="Tolak Perpanjangan">
                                            <i class="bi bi-calendar-x text-danger"></i>
                                        </button>
                                    @endif

                                    {{-- AKSI STATUS MENUNGGU PINJAM --}}
                                    @if($item->status === 'menunggu')
                                        <button type="button" class="btn btn-white btn-sm px-3 border-start" data-bs-toggle="modal" data-bs-target="#approveModal{{ $item->id }}">
                                            <i class="bi bi-check2-circle text-success"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        {{-- MODAL SETUJUI PERPANJANGAN --}}
                        <div class="modal fade" id="approveExtendModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <div class="modal-header border-0 pt-4 px-4">
                                        <h5 class="fw-bold">Setujui Perpanjangan?</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body px-4">
                                        Peminjam meminta perpanjangan hingga: <br>
                                        <span class="badge bg-info text-dark mt-2 p-2">
                                            <i class="bi bi-calendar-event me-1"></i> {{ \Carbon\Carbon::parse($item->tanggal_kembali_baru)->format('d F Y') }}
                                        </span>
                                        <p class="mt-3">Apakah Anda yakin ingin menyetujui jadwal baru ini?</p>
                                    </div>
                                    <div class="modal-footer border-0 pb-4 px-4">
                                        <form action="{{ route('petugas.peminjaman.setujuiPerpanjangan', $item->id) }}" method="POST" class="w-100">
                                            @csrf
                                            <button type="submit" class="btn btn-success w-100 rounded-pill py-2 fw-bold shadow-sm">Ya, Setujui Perpanjangan</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- MODAL TOLAK PERPANJANGAN --}}
                        <div class="modal fade" id="rejectExtendModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <div class="modal-header border-0 pt-4 px-4">
                                        <h5 class="fw-bold text-danger">Tolak Perpanjangan?</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('petugas.peminjaman.tolakPerpanjangan', $item->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-body px-4">
                                            <p>Berikan alasan penolakan agar peminjam mengetahui kendalanya:</p>
                                            <textarea name="alasan_tolak" class="form-control bg-light border-0" rows="3" placeholder="Contoh: Alat akan digunakan untuk kegiatan lain..." required></textarea>
                                        </div>
                                        <div class="modal-footer border-0 pb-4 px-4">
                                            <button type="submit" class="btn btn-danger w-100 rounded-pill py-2 fw-bold shadow-sm">Tolak Perpanjangan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    .rounded-4 { border-radius: 1rem !important; }
    .extra-small { font-size: 0.75rem; }
    .uppercase { text-transform: uppercase; letter-spacing: 0.5px; }
    .table-row-hover:hover { background-color: #f8fbff !important; }
    .badge-status { padding: 6px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 600; display: inline-block; }
    
    .status-secondary { background: #f0f1f2; color: #6c757d; }
    .status-warning { background: #fff8e6; color: #d39e00; }
    .status-danger { background: #ffebeb; color: #dc3545; }
    .status-success { background: #e8f7f0; color: #198754; }
    .status-info { background: #e7f5ff; color: #0dcaf0; }

    .btn-white { background: #fff; border: 1px solid #dee2e6; transition: all 0.2s; }
    .btn-white:hover { background: #f8f9fa; transform: translateY(-1px); }
    .avatar-soft-blue { width: 38px; height: 38px; background: #e7efff; color: #0d6efd; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-weight: bold; }
    .small-text-info { font-size: 0.7rem; color: #0dcaf0; font-weight: 600; }
    .form-label { letter-spacing: 0.5px; font-size: 0.65rem !important; }
    .form-control:focus, .form-select:focus {
        background-color: #fff !important;
        border: 1px solid #0d6efd !important;
        box-shadow: none;
    }
    .input-group-text { font-size: 0.8rem; }
</style>
@endsection