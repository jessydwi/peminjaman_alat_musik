@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1">
                            <li class="breadcrumb-item"><a href="{{ route('admin.pengembalian.index') }}" class="text-decoration-none">Pengembalian</a></li>
                            <li class="breadcrumb-item active">Perbarui Data</li>
                        </ol>
                    </nav>
                    <h3 class="fw-bold text-dark mb-0">Edit Transaksi #{{ $pengembalian->id }}</h3>
                </div>
                <div class="text-end">
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-2">
                        <i class="bi bi-pencil-fill me-1"></i> Mode Penyuntingan
                    </span>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <form action="{{ route('admin.pengembalian.update', $pengembalian->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body p-4 p-md-5">
                        <div class="row g-4">
                            <div class="col-12">
                                <div class="bg-light rounded-4 p-4 border-start border-4 border-warning">
                                    <label class="small fw-bold text-uppercase text-muted mb-3 d-block ls-1">Informasi Referensi</label>
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <small class="text-muted d-block">ID Peminjaman</small>
                                            <span class="fw-bold text-dark">#{{ $pengembalian->peminjaman->id }}</span>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <small class="text-muted d-block">Peminjam / Alat</small>
                                            <span class="fw-bold text-dark">{{ $pengembalian->peminjaman->user->name }} — {{ $pengembalian->peminjaman->alat->nama_alat }}</span>
                                        </div>
                                    </div>
                                    <input type="hidden" name="id_peminjaman" value="{{ $pengembalian->peminjaman->id }}">
                                </div>
                            </div>

                            <div class="col-md-6 mt-4">
                                <label for="tanggal_pengembalian" class="form-label small fw-bold text-uppercase ls-1">Tanggal Dikembalikan</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-calendar-event text-warning"></i></span>
                                    <input type="date" name="tanggal_pengembalian" id="tanggal_pengembalian" 
                                           class="form-control border-start-0 bg-light-focus" 
                                           value="{{ old('tanggal_pengembalian', \Carbon\Carbon::parse($pengembalian->tanggal_dikembalikan)->toDateString()) }}" required>
                                </div>
                            </div>

                            <div class="col-md-6 mt-4">
                                <label for="jam_pengembalian" class="form-label small fw-bold text-uppercase ls-1">Waktu/Jam</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-clock text-warning"></i></span>
                                    <input type="time" name="jam_pengembalian" id="jam_pengembalian" 
                                           class="form-control border-start-0 bg-light-focus" 
                                           value="{{ old('jam_pengembalian', \Carbon\Carbon::parse($pengembalian->tanggal_dikembalikan)->format('H:i')) }}" required>
                                </div>
                            </div>

                            <div class="col-md-6 mt-4">
                                <label for="kondisi_barang" class="form-label small fw-bold text-uppercase ls-1">Kondisi Saat Kembali</label>
                                <input type="text" name="kondisi_barang" id="kondisi_barang" 
                                       class="form-control bg-light-focus" 
                                       placeholder="Contoh: Baik, Lecet Ringan, dsb"
                                       value="{{ old('kondisi_barang', $pengembalian->kondisi_barang) }}">
                            </div>

                            <div class="col-md-6 mt-4">
                                <label for="jenis_denda" class="form-label small fw-bold text-uppercase ls-1">Kategori Denda</label>
                                <select name="jenis_denda" id="jenis_denda" class="form-select bg-light-focus">
                                    <option value="Tidak Ada" {{ $pengembalian->jenis_denda == 'Tidak Ada' ? 'selected' : '' }}>Tidak Ada</option>
                                    <option value="Keterlambatan" {{ $pengembalian->jenis_denda == 'Keterlambatan' ? 'selected' : '' }}>Keterlambatan</option>
                                    <option value="Kerusakan" {{ $pengembalian->jenis_denda == 'Kerusakan' ? 'selected' : '' }}>Kerusakan</option>
                                    <option value="Lainnya" {{ $pengembalian->jenis_denda == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>

                            <div class="col-12 mt-4">
                                <label for="denda" class="form-label small fw-bold text-uppercase ls-1">Nominal Denda (Rp)</label>
                                <div class="input-group mb-2">
                                    <span class="input-group-text bg-light fw-bold text-muted">IDR</span>
                                    <input type="number" name="denda" id="denda" 
                                           class="form-control form-control-lg fw-bold text-danger bg-light-focus" 
                                           value="{{ old('denda', $pengembalian->denda) }}" min="0">
                                </div>
                                <small class="text-muted italic"><i class="bi bi-info-circle me-1"></i>Kosongkan atau isi 0 jika tidak ada denda.</small>
                            </div>

                            <div class="col-12 mt-4">
                                <label for="catatan" class="form-label small fw-bold text-uppercase ls-1">Catatan Pemeriksaan</label>
                                <textarea name="catatan" id="catatan" rows="4" class="form-control bg-light-focus" 
                                          placeholder="Tuliskan keterangan tambahan jika diperlukan...">{{ old('catatan', $pengembalian->catatan) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-light border-0 p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-link text-decoration-none text-muted fw-bold">
                                <i class="bi bi-x-circle me-1"></i> Batalkan Perubahan
                            </a>
                            <button type="submit" class="btn btn-warning btn-lg px-5 rounded-pill shadow-sm fw-bold">
                                <i class="bi bi-check2-circle me-2"></i> Simpan Pembaruan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .ls-1 { letter-spacing: 0.8px; }
    .bg-light-focus:focus { 
        background-color: #fff !important; 
        border-color: #ffc107; 
        box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.15); 
    }
    .rounded-4 { border-radius: 1.25rem !important; }
    .italic { font-style: italic; font-size: 0.85rem; }
    .form-control, .form-select, .input-group-text { border-radius: 0.6rem; padding: 0.75rem 1rem; }
    .bg-warning-subtle { background-color: #fffcf0 !important; }
    
    /* Remove arrows from number input */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
</style>
@endsection