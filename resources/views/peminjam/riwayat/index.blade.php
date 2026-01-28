@extends('layouts.peminjam')

@section('title', 'Riwayat Peminjaman')

@section('content')
<div class="container-fluid py-5 px-lg-5 fade-in">
    {{-- Modern Hero Header --}}
    <div class="row mb-5 align-items-center">
        <div class="col-lg-7">
            <h6 class="text-primary fw-bold text-uppercase tracking-widest mb-2 small">Activity Log</h6>
            <h1 class="display-5 fw-black text-dark mb-1" style="letter-spacing: -1.5px;">Riwayat Pinjam</h1>
            <p class="text-muted fs-6 mb-0">Kelola dan pantau seluruh histori peminjaman instrumen Anda.</p>
        </div>
        <div class="col-lg-5 text-lg-end mt-4 mt-lg-0">
            <div class="stats-group bg-white p-2 rounded-4 shadow-sm border d-inline-flex">
                <div class="stat-card px-4 border-end">
                    <span class="d-block text-muted x-small fw-bold text-uppercase">Total</span>
                    <span class="h4 fw-black mb-0">{{ $peminjaman->count() }}</span>
                </div>
                <div class="stat-card px-4">
                    <span class="d-block text-muted x-small fw-bold text-uppercase">Aktif</span>
                    <span class="h4 fw-black text-primary mb-0">{{ $peminjaman->where('status', 'dipinjam')->count() }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Alert Section --}}
    @if(session('success'))
    <div class="alert alert-modern-success border-0 rounded-4 shadow-sm p-3 mb-4 d-flex align-items-center">
        <div class="alert-icon me-3"><i class="bi bi-check2-all"></i></div>
        <div class="fw-semibold">{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Table Card --}}
    <div class="main-card shadow-soft rounded-5 bg-white border-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="bg-light-subtle">
                    <tr>
                        <th class="ps-5 py-4 text-muted small fw-bold text-uppercase tracking-wider border-0">Alat & Catatan</th>
                        <th class="py-4 text-muted small fw-bold text-uppercase tracking-wider border-0 text-center">Qty</th>
                        <th class="py-4 text-muted small fw-bold text-uppercase tracking-wider border-0">Periode</th>
                        <th class="py-4 text-muted small fw-bold text-uppercase tracking-wider border-0 text-center">Status</th>
                        <th class="py-4 text-muted small fw-bold text-uppercase tracking-wider border-0 text-end pe-5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-0">
                    @forelse($peminjaman as $item)
                        <tr class="table-row transition-all">
                            <td class="ps-5 py-4">
                                <div class="d-flex align-items-center">
                                    <div class="instrumen-icon-box status-{{ $item->status }} me-3">
                                        <i class="bi bi-box-seam-fill"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark fs-6">{{ $item->alat->nama_alat ?? 'Instrument' }}</div>
                                        <div class="text-muted small opacity-75">{{ Str::limit($item->catatan ?? 'Tidak ada catatan', 30) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center py-4">
                                <span class="qty-label">{{ $item->jumlah }}</span>
                            </td>
                            <td class="py-4">
                                <div class="timeline-stack">
                                    <div class="time-point start">
                                        <span class="time-text">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</span>
                                    </div>
                                    <div class="time-point end mt-1">
                                        <span class="time-text">{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center py-4">
                                <span class="status-badge-modern status-{{ $item->status }}">
                                    @php
                                        $icon = match($item->status) {
                                            'dikembalikan' => 'bi-patch-check-fill',
                                            'dipinjam' => 'bi-clock-fill',
                                            'ditolak' => 'bi-x-octagon-fill',
                                            'menunggu_perpanjangan' => 'bi-hourglass-split',
                                            default => 'bi-dash-circle-fill'
                                        };
                                    @endphp
                                    <i class="bi {{ $icon }} me-2"></i>{{ strtoupper(str_replace('_', ' ', $item->status)) }}
                                </span>
                            </td>
                            <td class="text-end pe-5 py-4">
                                <div class="d-flex justify-content-end gap-2">
                                    {{-- Tombol Detail --}}
                                    <a href="{{ route('peminjam.peminjaman.show', $item->id) }}" class="action-btn-modern" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    {{-- Logika Cetak Berdasarkan Status --}}
                                    @if($item->status === 'dikembalikan')
                                        {{-- Tombol Cetak Bukti Pengembalian (Warna Hijau) --}}
                                        <a href="{{ route('peminjam.peminjaman.cetak-pengembalian', $item->id) }}" 
                                           class="action-btn-modern btn-print-success" 
                                           title="Cetak Bukti Pengembalian" 
                                           target="_blank">
                                            <i class="bi bi-file-earmark-check-fill"></i>
                                        </a>
                                    @elseif(in_array($item->status, ['dipinjam', 'menunggu_perpanjangan']))
                                        {{-- Tombol Cetak Bukti Peminjaman (Warna Biru) --}}
                                        <a href="{{ route('peminjam.peminjaman.cetak-peminjaman', $item->id) }}" 
                                           class="action-btn-modern btn-print-primary" 
                                           title="Cetak Bukti Peminjaman" 
                                           target="_blank">
                                            <i class="bi bi-file-earmark-pdf-fill"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/amber/empty-folder.svg" alt="Empty" style="width: 150px;" class="mb-3 opacity-50">
                                <p class="text-muted fw-bold">Belum ada riwayat peminjaman.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
    
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
    .fw-black { font-weight: 800; }
    .tracking-widest { letter-spacing: 0.15em; }
    .x-small { font-size: 10px; }
    
    .main-card { border: 1px solid #f1f5f9 !important; box-shadow: 0 15px 35px -5px rgba(0,0,0,0.03); }
    .table-row { border-bottom: 1px solid #f1f5f9; cursor: default; }
    .table-row:hover { background-color: #fbfcfe; transform: scale(1.002); }
    .transition-all { transition: all 0.3s ease; }
    
    .instrumen-icon-box { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; }
    
    .status-badge-modern { padding: 8px 16px; border-radius: 100px; font-size: 10px; font-weight: 800; display: inline-flex; align-items: center; letter-spacing: 0.5px; }
    .status-dikembalikan { background-color: #ecfdf5; color: #10b981; }
    .status-dipinjam { background-color: #fffbeb; color: #f59e0b; }
    .status-ditolak { background-color: #fef2f2; color: #ef4444; }
    .status-menunggu_perpanjangan { background-color: #eff6ff; color: #3b82f6; }
    
    .timeline-stack { position: relative; padding-left: 12px; border-left: 2px solid #f1f5f9; }
    .time-point { font-size: 0.85rem; font-weight: 600; color: #64748b; }
    .time-point.start { color: #1e293b; font-weight: 700; }
    
    /* Action Buttons Base */
    .action-btn-modern { width: 36px; height: 36px; border-radius: 10px; background: white; border: 1px solid #e2e8f0; color: #64748b; display: flex; align-items: center; justify-content: center; transition: 0.2s; text-decoration: none; }
    .action-btn-modern:hover { background: #4361ee; color: white; border-color: #4361ee; transform: translateY(-3px); }
    
    /* Specific Button Styles */
    .btn-print-primary { color: #4361ee; border-color: #4361ee; }
    .btn-print-primary:hover { background: #4361ee !important; color: white !important; }
    
    .btn-print-success { color: #10b981; border-color: #10b981; }
    .btn-print-success:hover { background: #10b981 !important; color: white !important; }
    
    .qty-label { background: #f1f5f9; color: #1e293b; font-weight: 800; padding: 6px 14px; border-radius: 10px; }
    .alert-modern-success { background: #10b981; color: white; }
    .alert-icon { font-size: 1.5rem; }
    
    .fade-in { animation: fadeInUp 0.8s ease-out; }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection