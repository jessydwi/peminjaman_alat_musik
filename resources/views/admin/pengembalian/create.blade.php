@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.pengembalian.index') }}" class="text-decoration-none">Pengembalian</a></li>
                    <li class="breadcrumb-item active">Tambah Data</li>
                </ol>
            </nav>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-4 bg-success d-none d-md-flex align-items-center justify-content-center text-white p-5">
                        <div class="text-center">
                            <div class="display-1 mb-3">
                                <i class="bi bi-box-arrow-in-left"></i>
                            </div>
                            <h3 class="fw-bold">Input Pengembalian</h3>
                            <p class="opacity-75">Pastikan kondisi alat diperiksa kembali sebelum disimpan.</p>
                        </div>
                    </div>

                    <div class="col-md-8 bg-white p-4 p-md-5">
                        <div class="mb-4">
                            <h4 class="fw-bold text-dark">Formulir Pengembalian</h4>
                            <p class="text-muted small">Lengkapi detail di bawah untuk memproses pengembalian alat.</p>
                        </div>

                        <form action="{{ route('admin.pengembalian.store') }}" method="POST" id="formPengembalian">
                            @csrf

                            <div class="row g-3">
                                {{-- Pilih Peminjaman --}}
                                <div class="col-12 mb-3">
                                    <label for="id_peminjaman" class="form-label small fw-bold text-uppercase ls-1">Data Peminjaman</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
                                        <select name="id_peminjaman" id="id_peminjaman" class="form-select border-start-0 bg-light-focus" required>
                                            <option value="" disabled selected>Cari ID atau Nama Peminjam...</option>
                                            @foreach($peminjaman as $p)
                                                <option value="{{ $p->id }}" data-batas="{{ $p->tanggal_kembali }}">
                                                    #{{ $p->id }} - {{ $p->user->name }} ({{ $p->alat->nama_alat }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div id="info_batas" class="form-text mt-2 d-none">
                                        <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-3">
                                            Batas Kembali: <span id="text_batas"></span>
                                        </span>
                                    </div>
                                </div>

                                {{-- Tanggal & Jam (Side by Side) --}}
                                <div class="col-md-6 mb-3">
                                    <label for="tanggal_pengembalian" class="form-label small fw-bold text-uppercase ls-1">Tanggal Kembali</label>
                                    <input type="date" name="tanggal_pengembalian" id="tanggal_pengembalian" 
                                           class="form-control bg-light-focus" value="{{ now()->toDateString() }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="jam_pengembalian" class="form-label small fw-bold text-uppercase ls-1">Jam Kembali</label>
                                    <input type="time" name="jam_pengembalian" id="jam_pengembalian" 
                                           class="form-control bg-light-focus" value="{{ now()->format('H:i') }}" required>
                                </div>

                                {{-- Denda --}}
                                <div class="col-12 mb-4">
                                    <div class="p-3 rounded-4 bg-light border">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <label class="form-label small fw-bold text-uppercase ls-1 mb-0 text-muted">Estimasi Denda</label>
                                            <i class="bi bi-info-circle text-muted" data-bs-toggle="tooltip" title="Denda dihitung Rp 5.000/hari jika telat"></i>
                                        </div>
                                        <input type="hidden" name="denda" id="denda_hidden" value="0">
                                        <h3 class="fw-bold text-success mb-0" id="denda_display">Rp 0</h3>
                                        <small class="text-muted" id="late_info">Tepat waktu</small>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4 opacity-25">

                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('admin.pengembalian.index') }}" class="text-decoration-none text-muted fw-bold small text-uppercase">
                                    <i class="bi bi-arrow-left me-1"></i>Batal
                                </a>
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow">
                                    Simpan Data <i class="bi bi-send-fill ms-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .ls-1 { letter-spacing: 0.5px; }
    .bg-light-focus:focus { background-color: #fff !important; border-color: #198754; box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.1); }
    .rounded-4 { border-radius: 1rem !important; }
    .input-group-text { border-radius: 0.5rem 0 0 0.5rem; }
    .form-select, .form-control { border-radius: 0.5rem; padding: 0.6rem 1rem; }
    .shadow { box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important; }
    
    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectPeminjaman = document.getElementById('id_peminjaman');
    const tglKembali = document.getElementById('tanggal_pengembalian');
    const dendaHidden = document.getElementById('denda_hidden');
    const dendaDisplay = document.getElementById('denda_display');
    const infoBatas = document.getElementById('info_batas');
    const textBatas = document.getElementById('text_batas');
    const lateInfo = document.getElementById('late_info');

    function hitungDenda() {
        const selected = selectPeminjaman.options[selectPeminjaman.selectedIndex];
        if (!selected || selected.value === "") return;

        const batasStr = selected.getAttribute('data-batas');
        if (!batasStr) return;

        // Tampilkan info batas
        infoBatas.classList.remove('d-none');
        textBatas.innerText = new Date(batasStr).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });

        const dueDate = new Date(batasStr);
        dueDate.setHours(0,0,0,0);
        
        const returnDate = new Date(tglKembali.value);
        returnDate.setHours(0,0,0,0);

        let denda = 0;
        if (returnDate > dueDate) {
            const diffTime = Math.abs(returnDate - dueDate);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 
            
            denda = diffDays * 5000;
            dendaDisplay.innerText = "Rp " + denda.toLocaleString('id-ID');
            dendaDisplay.classList.replace('text-success', 'text-danger');
            lateInfo.innerText = "Terlambat " + diffDays + " hari";
            lateInfo.classList.replace('text-muted', 'text-danger');
        } else {
            dendaDisplay.innerText = "Rp 0";
            dendaDisplay.classList.replace('text-danger', 'text-success');
            lateInfo.innerText = "Tepat waktu";
            lateInfo.classList.replace('text-danger', 'text-muted');
        }

        dendaHidden.value = denda;
    }

    selectPeminjaman.addEventListener('change', hitungDenda);
    tglKembali.addEventListener('change', hitungDenda);
});
</script>
@endsection