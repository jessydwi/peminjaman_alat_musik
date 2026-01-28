@extends('layouts.petugas')

@section('content')
<div class="container-fluid py-4">
    {{-- Header Section --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('petugas.peminjaman.index') }}" class="text-decoration-none">Daftar Peminjaman</a></li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </nav>
            <h2 class="fw-bold text-dark"><i class="bi bi-receipt-cutoff text-primary me-2"></i>Detail Peminjaman #{{ $peminjaman->id }}</h2>
        </div>
        <div>
            <a href="{{ route('petugas.peminjaman.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    <div class="row g-4">
       {{-- Sidebar Info: Status & Aksi --}}
<div class="col-lg-4 order-lg-2">
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4 text-center">
            <h6 class="text-muted text-uppercase small fw-bold mb-3">Status Saat Ini</h6>
            @php
                $badgeStyles = match($peminjaman->status) {
                    'menunggu' => ['bg' => '#f0f1f2', 'color' => '#6c757d', 'icon' => 'hourglass-split'],
                    'dipinjam' => ['bg' => '#fff8e6', 'color' => '#d39e00', 'icon' => 'box-seam'],
                    'proses_kembali' => ['bg' => '#e7f5ff', 'color' => '#0d6efd', 'icon' => 'person-walking'],
                    'ditolak' => ['bg' => '#ffebeb', 'color' => '#dc3545', 'icon' => 'x-circle'],
                    'dikembalikan' => ['bg' => '#e8f7f0', 'color' => '#198754', 'icon' => 'check-all'],
                    'menunggu_perpanjangan' => ['bg' => '#e7f5ff', 'color' => '#0dcaf0', 'icon' => 'clock-history'],
                    default => ['bg' => '#f8f9fa', 'color' => '#212529', 'icon' => 'info-circle']
                };
            @endphp
            
            <div class="display-status mb-4" 
                style="--bg-status: {{ $badgeStyles['bg'] }}; --text-status: {{ $badgeStyles['color'] }};">
                <i class="bi bi-{{ $badgeStyles['icon'] }} fs-4 me-2"></i>
                <span class="fw-bold">{{ strtoupper(str_replace('_', ' ', $peminjaman->status)) }}</span>
            </div>

            <div class="d-grid gap-2">
                {{-- TAHAP 1: KONFIRMASI PINJAM --}}
                @if($peminjaman->status === 'menunggu')
                    <button class="btn btn-success btn-lg rounded-3 shadow-sm" onclick="openActionModal('approve')">
                        <i class="bi bi-check-circle me-2"></i>Konfirmasi Pinjam
                    </button>
                    <button class="btn btn-outline-danger border-0" onclick="openActionModal('reject')">
                        <i class="bi bi-x-circle me-2"></i>Tolak Peminjaman
                    </button>

                {{-- TAHAP 2: INSTRUKSI BALIK / JANJI TEMU --}}
                @elseif($peminjaman->status === 'dipinjam')
                    <button class="btn btn-primary btn-lg rounded-3 shadow-sm" onclick="openActionModal('return_instruction')">
                        <i class="bi bi-chat-left-text me-2"></i>Beri Instruksi Kembali
                    </button>

                {{-- TAHAP 3: VERIFIKASI OFFLINE (SAAT BARANG TIBA) --}}
                @elseif($peminjaman->status === 'proses_kembali')
                    <div class="alert alert-warning border-0 small py-2 mb-3">
                        <i class="bi bi-info-circle me-1"></i> Peminjam sedang diarahkan untuk datang secara offline.
                    </div>
                    <button class="btn btn-warning btn-lg rounded-3 shadow-sm mb-2" onclick="openActionModal('return_instruction')">
                        <i class="bi bi-calendar-event me-2"></i>Update Janji Temu
                    </button>
                    <button class="btn btn-success btn-lg rounded-3 shadow-sm" onclick="openActionModal('return_final')">
                        <i class="bi bi-box-seam me-2"></i>Cek Fisik & Selesai
                    </button>
                
                {{-- TAHAP PERPANJANGAN --}}
                @elseif($peminjaman->status === 'menunggu_perpanjangan')
                    <button class="btn btn-success btn-lg rounded-3 shadow-sm mb-2" onclick="openActionModal('extend_approve')">
                        <i class="bi bi-calendar-check me-2"></i>Setujui Perpanjangan
                    </button>
                    <button class="btn btn-outline-danger border-0" onclick="openActionModal('extend_reject')">
                        <i class="bi bi-calendar-x me-2"></i>Tolak Perpanjangan
                    </button>
                @endif

                {{-- --- BAGIAN TOMBOL CETAK (BARU) --- --}}
                <hr class="my-3 opacity-25">
                <h6 class="text-muted text-uppercase small fw-bold mb-2">Dokumen Cetak</h6>
                
                {{-- Cetak Bukti Peminjaman (Aktif jika status minimal 'dipinjam') --}}
                @if(in_array($peminjaman->status, ['dipinjam', 'proses_kembali', 'menunggu_perpanjangan', 'dikembalikan']))
                    <a href="{{ route('petugas.peminjaman.cetak-peminjaman', $peminjaman->id) }}" target="_blank" class="btn btn-outline-dark rounded-3">
                        <i class="bi bi-printer me-2"></i>Cetak Bukti Pinjam
                    </a>
                @endif

                {{-- Cetak Bukti Pengembalian (Hanya Aktif jika status 'dikembalikan') --}}
                @if($peminjaman->status === 'dikembalikan')
                    <a href="{{ route('petugas.peminjaman.cetak-pengembalian', $peminjaman->id) }}" target="_blank" class="btn btn-success rounded-3">
                        <i class="bi bi-file-earmark-check me-2"></i>Cetak Bukti Kembali
                    </a>
                @endif
                {{-- --------------------------------- --}}
            </div>
        </div>
    </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-sticky me-2"></i>Catatan Petugas (Instruksi)</h6>
                    <div class="p-3 bg-light rounded-3 min-vh-10 border-start border-primary border-4">
                        <p class="mb-0 text-muted small italic">{{ $peminjaman->catatan_petugas ?? 'Belum ada catatan atau instruksi pengembalian.' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="col-lg-8 order-lg-1">
            {{-- Bagian ini tetap sama seperti kode Anda sebelumnya untuk Informasi Utama, Detail Alat, Penjadwalan dan Denda --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-header bg-white border-0 py-3 px-4">
                    <h5 class="mb-0 fw-bold text-dark">Informasi Utama</h5>
                </div>
                <div class="card-body p-0">
                    <div class="row g-0">
                        <div class="col-md-6 border-end p-4">
                            <h6 class="text-primary small fw-bold text-uppercase mb-3">Data Peminjam</h6>
                            <div class="mb-3">
                                <label class="text-muted small d-block">Nama Lengkap</label>
                                <span class="fw-bold">{{ $peminjaman->nama_pemilik }}</span>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small d-block">Kontak</label>
                                <span class="d-block"><i class="bi bi-envelope me-1"></i> {{ $peminjaman->email_pemilik ?? '-' }}</span>
                                <span class="d-block"><i class="bi bi-telephone me-1"></i> {{ $peminjaman->telepon_pemilik ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 p-4 bg-light-subtle">
                            <h6 class="text-primary small fw-bold text-uppercase mb-3">Detail Alat</h6>
                            <div class="mb-3 text-center p-3 bg-white rounded-3 shadow-sm border">
                                <h4 class="fw-bold mb-0 text-primary">{{ $peminjaman->alat->nama_alat ?? '-' }}</h4>
                                <span class="badge bg-soft-primary text-primary mt-2">{{ $peminjaman->jumlah }} Unit</span>
                            </div>
                            <label class="text-muted small d-block mb-2">Kode Barang:</label>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($peminjaman->items as $item)
                                    <span class="badge bg-white border text-dark fw-medium px-3 py-2 shadow-xs">
                                        <i class="bi bi-tag-fill text-primary me-1"></i> {{ $item->kode_barang }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- ... (lanjutkan sisa row data penjadwalan/denda seperti kode asli Anda) --}}
        </div>
    </div>
</div>

{{-- MODAL AKSI (DYNAMIC) --}}
<div class="modal fade" id="actionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="actionModalLabel">Konfirmasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="modalActionForm" method="POST">
                @csrf
                <div id="modalMethodOverride"></div>
                <input type="hidden" name="action" id="modalActionInput">
                
                <div class="modal-body px-4">
                    <p id="modalMessageText" class="text-muted mb-3"></p>
                    
                    {{-- TAMPIL HANYA SAAT CEK FISIK FINAL --}}
                    <div id="pemeriksaanBarangSection" class="mb-3 d-none">
                        <label class="form-label small fw-bold text-dark">Kondisi Unit Fisik (Tatap Muka):</label>
                        <div class="bg-light p-3 rounded-3 border">
                            @foreach($peminjaman->items as $item)
                            <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
                                <span class="small fw-bold"><i class="bi bi-tag me-1"></i> {{ $item->kode_barang }}</span>
                                <select name="kondisi_item[{{ $item->id }}]" class="form-select form-select-sm w-auto border-0 bg-white">
                                    <option value="baik">Baik</option>
                                    <option value="rusak">Rusak</option>
                                    <option value="hilang">Hilang</option>
                                </select>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-3">
                        <label id="catatanLabel" for="catatan_petugas" class="form-label small fw-bold text-dark">Catatan Petugas</label>
                        <textarea class="form-control rounded-3" name="catatan_petugas" id="catatan_petugas" rows="3" placeholder="Masukkan instruksi janji temu atau kondisi barang..."></textarea>
                    </div>
                </div>
                
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="modalSubmitBtn" class="btn rounded-pill px-4 text-white">Proses</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openActionModal(action) {
        const modal = new bootstrap.Modal(document.getElementById('actionModal'));
        const form = document.getElementById('modalActionForm');
        const actionInput = document.getElementById('modalActionInput');
        const methodDiv = document.getElementById('modalMethodOverride');
        const titleText = document.getElementById('actionModalLabel');
        const messageText = document.getElementById('modalMessageText');
        const submitBtn = document.getElementById('modalSubmitBtn');
        const checkSection = document.getElementById('pemeriksaanBarangSection');
        const catatanLabel = document.getElementById('catatanLabel');

        // Reset default
        methodDiv.innerHTML = "";
        checkSection.classList.add('d-none');
        submitBtn.className = "btn rounded-pill px-4 ";
        
        let route = "{{ route('petugas.peminjaman.konfirmasi', $peminjaman->id) }}";

        // LOGIKA ALUR BARU: JANJI TEMU (INTRUKSI)
        if (action === 'return_instruction') {
            titleText.innerText = "Instruksi Pengembalian Offline";
            messageText.innerHTML = "Berikan catatan agar peminjam datang <strong>tatap muka</strong>. Contoh: 'Silakan ke Lab 1 jam 14:00'.";
            catatanLabel.innerText = "Isi Instruksi Janji Temu:";
            submitBtn.classList.add("btn-primary");
            submitBtn.innerText = "Kirim Instruksi";
            actionInput.value = "update_instruction"; // Pastikan controller menangani action ini
        } 
        
        // LOGIKA ALUR BARU: CEK FISIK (FINAL)
        else if (action === 'return_final') {
            titleText.innerText = "Pengecekan Fisik Selesai";
            messageText.innerText = "Pastikan peminjam sudah hadir secara offline dan barang sudah diperiksa.";
            catatanLabel.innerText = "Catatan Kondisi Akhir (Opsional):";
            checkSection.classList.remove('d-none');
            submitBtn.classList.add("btn-success");
            submitBtn.innerText = "Konfirmasi & Selesai";
            actionInput.value = "return"; 
        }

        // LOGIKA STANDAR LAINNYA
        else if(action === 'approve') {
            titleText.innerText = "Konfirmasi Peminjaman";
            messageText.innerText = "Setujui peminjaman ini? Barang akan dinyatakan resmi dipinjam.";
            submitBtn.classList.add("btn-success");
            submitBtn.innerText = "Setujui & Pinjamkan";
            actionInput.value = "approve";
        } 
        else if(action === 'reject') {
            titleText.innerText = "Tolak Peminjaman";
            messageText.innerText = "Apakah Anda yakin ingin menolak peminjaman ini?";
            submitBtn.classList.add("btn-danger");
            submitBtn.innerText = "Tolak Peminjaman";
            actionInput.value = "reject";
        }
        else if (action.includes('extend')) {
            // Logika perpanjangan sama seperti sebelumnya
            route = action === 'extend_approve' 
                    ? "{{ route('petugas.peminjaman.setujuiPerpanjangan', $peminjaman->id) }}"
                    : "{{ route('petugas.peminjaman.tolakPerpanjangan', $peminjaman->id) }}";
            titleText.innerText = action === 'extend_approve' ? "Setujui Perpanjangan" : "Tolak Perpanjangan";
            messageText.innerText = "Konfirmasi permintaan perpanjangan waktu.";
            submitBtn.classList.add(action === 'extend_approve' ? "btn-success" : "btn-danger");
            submitBtn.innerText = "Proses Perpanjangan";
            actionInput.value = action;
        }

        form.action = route;
        modal.show();
    }
</script>

<style>
    /* Styling tambahan untuk aspek scannability */
    .rounded-4 { border-radius: 1rem !important; }
    .display-status {
        padding: 1rem;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: var(--bg-status);
        color: var(--text-status);
    }
    .bg-soft-primary { background-color: #e7efff; }
    .italic { font-style: italic; }
</style>
@endsection