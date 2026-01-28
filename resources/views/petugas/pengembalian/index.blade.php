@extends('layouts.petugas')

@section('content')
<div class="container-fluid py-4">
    {{-- HEADER --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                <i class="bi bi-arrow-return-left text-primary me-2"></i>Data Pengembalian
            </h2>
            <p class="text-muted">Kelola dan konfirmasi pengembalian alat secara real-time.</p>
        </div>
        <div class="text-end">
            <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">
                {{ $peminjaman->count() }} Perlu Diproses
            </span>
        </div>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center animate__animated animate__fadeIn">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center animate__animated animate__shakeX">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        </div>
    @endif

    {{-- MAIN CONTENT --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            @if($peminjaman->isEmpty())
                <div class="text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" alt="empty" style="width: 120px;" class="mb-3 opacity-50">
                    <h5 class="text-muted">Tidak ada alat yang sedang dipinjam</h5>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 text-uppercase small fw-bold text-muted">Informasi Peminjam</th>
                                <th class="py-3 text-uppercase small fw-bold text-muted">Detail Alat</th>
                                <th class="py-3 text-uppercase small fw-bold text-muted text-center">Tgl Kembali</th>
                                <th class="py-3 text-uppercase small fw-bold text-muted">Verifikasi Pengembalian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjaman as $item)
                            @php
                                $isLate = \Carbon\Carbon::now()->startOfDay()->gt(\Carbon\Carbon::parse($item->tanggal_kembali)->startOfDay());
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm me-3 bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="bi bi-person-fill"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $item->user->name ?? 'User' }}</div>
                                            <small class="text-muted">ID: #{{ $item->id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $item->alat->nama_alat ?? '-' }}</div>
                                    <small class="text-primary fw-bold">{{ $item->jumlah }} Unit dipinjam</small>
                                </td>
                                <td class="text-center">
                                    <div class="small fw-bold {{ $isLate ? 'text-danger animate__animated animate__pulse animate__infinite' : '' }}">
                                        {{ \Carbon\Carbon::parse($item->tanggal_kembali)->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="small text-muted">{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('H:i') }} WIB</div>
                                </td>
                                <td class="pe-4 py-3" style="min-width: 450px;">
                                    <div class="p-3 border rounded-4 {{ $isLate ? 'border-danger-subtle bg-danger-subtle' : 'bg-light-subtle' }}" style="--bs-bg-opacity: .1;">
                                        
                                        <form action="{{ route('petugas.pengembalian.konfirmasi', $item->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            
                                            <label class="small fw-bold mb-2 text-muted text-uppercase">Kondisi Unit Barang:</label>
                                            
                                            <div class="unit-check-list mb-3">
                                                @foreach($item->items as $unit)
                                                <div class="d-flex align-items-center justify-content-between bg-white p-2 rounded-3 border shadow-sm mb-2">
                                                    <span class="small fw-bold"><i class="bi bi-qr-code-scan me-1"></i> {{ $unit->kode_barang }}</span>
                                                    <select name="kondisi_items[{{ $unit->id }}]" class="form-select form-select-sm w-auto border-0 bg-light kondisi-unit" data-parent="{{ $item->id }}" required>
                                                        <option value="baik">✅ Baik</option>
                                                        <option value="rusak">❌ Rusak</option>
                                                        <option value="hilang">⚠️ Hilang</option>
                                                    </select>
                                                </div>
                                                @endforeach
                                            </div>

                                            {{-- Field Denda & Bukti --}}
                                            <div id="extraField{{ $item->id }}" class="{{ $isLate ? '' : 'd-none' }} animate__animated animate__fadeIn border-top pt-3">
                                                <div class="row g-2 mb-2">
                                                    <div class="col-md-6">
                                                        <label class="small fw-bold text-muted">Jenis Denda:</label>
                                                        {{-- TAMBAHAN ID UNTUK JS --}}
                                                        <select name="jenis_denda" id="jenisDenda{{ $item->id }}" class="form-select form-select-sm shadow-sm select-jenis-denda">
                                                            <option value="tidak_ada">Tidak Ada</option>
                                                            <option value="keterlambatan" {{ $isLate ? 'selected' : '' }}>Keterlambatan</option>
                                                            <option value="rusak">Kerusakan</option>
                                                            <option value="hilang">Kehilangan</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="small fw-bold text-muted">Nominal Denda:</label>
                                                        <div class="input-group input-group-sm shadow-sm">
                                                            <span class="input-group-text">Rp</span>
                                                            <input type="number" name="denda" id="denda{{ $item->id }}" class="form-control" placeholder="0">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="mb-2">
                                                    <label class="small fw-bold text-muted">Foto Bukti Pengembalian/Kondisi:</label>
                                                    <input type="file" name="foto_bukti_kembali" id="foto{{ $item->id }}" class="form-control form-control-sm shadow-sm" accept="image/*">
                                                    <small class="text-danger" style="font-size: 0.7rem">*Wajib lampirkan foto jika ada masalah/telat.</small>
                                                </div>

                                                <div class="mb-2">
                                                    <label class="small fw-bold text-muted">Catatan Petugas:</label>
                                                    <textarea name="catatan_petugas" id="catatan{{ $item->id }}" class="form-control form-control-sm shadow-sm" rows="2" placeholder="Detail kondisi atau alasan denda..."></textarea>
                                                </div>
                                                
                                                <div class="form-check form-switch small mb-3">
                                                    <input class="form-check-input" type="checkbox" name="status_pembayaran" value="lunas" id="bayarDenda{{ $item->id }}">
                                                    <label class="form-check-label fw-bold text-success" for="bayarDenda{{ $item->id }}">Denda Telah Dibayar</label>
                                                </div>
                                            </div>

                                            <div class="form-check small mb-3">
                                                <input class="form-check-input" type="checkbox" id="sesuai{{ $item->id }}" required>
                                                <label class="form-check-label text-muted" for="sesuai{{ $item->id }}">Seluruh unit telah diterima & diperiksa</label>
                                            </div>

                                            <button type="submit" class="btn btn-sm {{ $isLate ? 'btn-danger' : 'btn-primary' }} w-100 rounded-3 py-2 fw-bold shadow-sm">
                                                <i class="bi bi-check-circle me-1"></i> SELESAIKAN PENGEMBALIAN
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function updateVisibility(parentId) {
        const extraField = document.getElementById('extraField' + parentId);
        if (!extraField) return;

        const form = extraField.closest('form');
        const selectsKondisi = form.querySelectorAll('.kondisi-unit');
        const selectJenisDenda = document.getElementById('jenisDenda' + parentId);
        const dendaInput = document.getElementById('denda' + parentId);
        const fotoInput = document.getElementById('foto' + parentId);
        const catatanInput = document.getElementById('catatan' + parentId);
        
        // Cek keterlambatan (dari warna text-danger)
        const row = form.closest('tr');
        const isLate = row.querySelector('.text-danger') !== null;
        
        let hasIssue = false;
        let issueType = '';
        
        selectsKondisi.forEach(select => {
            if (select.value === 'rusak' || select.value === 'hilang') {
                hasIssue = true;
                issueType = select.value;
            }
        });

        if (hasIssue || isLate) {
            extraField.classList.remove('d-none');
            
            if (selectJenisDenda) {
                // Prioritaskan status kerusakan barang di dropdown jenis denda
                if (hasIssue) {
                    selectJenisDenda.value = issueType;
                } else if (isLate) {
                    selectJenisDenda.value = 'keterlambatan';
                }
            }

            // Tambahkan validasi required saat field muncul
            if (dendaInput) dendaInput.setAttribute('required', 'required');
            if (fotoInput) fotoInput.setAttribute('required', 'required');
        } else {
            extraField.classList.add('d-none');
            if (selectJenisDenda) selectJenisDenda.value = 'tidak_ada';
            
            // Hapus validasi required agar form bisa disubmit
            if (dendaInput) {
                dendaInput.removeAttribute('required');
                dendaInput.value = '';
            }
            if (fotoInput) {
                fotoInput.removeAttribute('required');
                fotoInput.value = '';
            }
            if (catatanInput) catatanInput.value = '';
        }
    }

    // Inisialisasi event listener
    const conditionDropdowns = document.querySelectorAll('.kondisi-unit');
    
    // Grouping by parentId agar inisialisasi awal tidak berulang tak tentu
    const parentIds = new Set();

    conditionDropdowns.forEach(select => {
        const pId = select.getAttribute('data-parent');
        parentIds.add(pId);
        
        select.addEventListener('change', () => updateVisibility(pId));
    });

    // Jalankan pengecekan awal untuk semua baris
    parentIds.forEach(pId => updateVisibility(pId));
});
</script>
@endsection