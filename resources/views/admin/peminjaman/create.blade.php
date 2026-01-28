@extends('layouts.admin')

@section('title', isset($peminjaman) ? 'Perbarui Peminjaman' : 'Input Peminjaman Baru')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            {{-- Header & Navigasi --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-1">
                        <i class="bi {{ isset($peminjaman) ? 'bi-pencil-square' : 'bi-plus-circle-dotted' }} text-primary me-2"></i>
                        {{ isset($peminjaman) ? 'Edit Transaksi' : 'Peminjaman Baru' }}
                    </h2>
                    <p class="text-muted small mb-0">Pastikan data peminjam dan inventaris sudah sesuai sebelum disimpan.</p>
                </div>
                <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-light rounded-3 shadow-sm border px-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="{{ isset($peminjaman) ? route('admin.peminjaman.update', $peminjaman->id) : route('admin.peminjaman.store') }}" method="POST">
                @csrf
                @if(isset($peminjaman)) @method('PUT') @endif

                <div class="row g-4">
                    {{-- SISI KIRI: Data Peminjam --}}
                    <div class="col-md-7">
                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-4 d-flex align-items-center">
                                    <span class="badge bg-soft-primary text-primary me-2 px-2 py-1">01</span>
                                    Informasi Peminjam
                                </h5>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Cari Akun User</label>
                                    <div class="input-group border rounded-3 overflow-hidden bg-light">
                                        <span class="input-group-text border-0 bg-transparent ps-3"><i class="bi bi-search text-primary"></i></span>
                                        <select name="id_user" id="id_user" class="form-select border-0 bg-transparent py-2 shadow-none" required>
                                            <option value="">-- Pilih User Terdaftar --</option>
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}" 
                                                    data-nama="{{ $user->name }}"
                                                    data-email="{{ $user->email }}"
                                                    data-telepon="{{ $user->peminjam->no_hp ?? '' }}"
                                                    data-alamat="{{ $user->peminjam->alamat ?? '' }}"
                                                    {{ old('id_user', $peminjaman->id_user ?? '') == $user->id ? 'selected' : '' }}>
                                                    {{ $user->name }} ({{ $user->email }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label small fw-bold text-muted">Nama Lengkap (Otomatis)</label>
                                        <input type="text" name="nama_pemilik" id="nama_pemilik" class="form-control border-0 bg-light rounded-3 py-2" value="{{ old('nama_pemilik', $peminjaman->nama_pemilik ?? '') }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-muted">Telepon</label>
                                        <input type="text" name="telepon_pemilik" id="telepon_pemilik" class="form-control border-0 bg-light rounded-3 py-2" value="{{ old('telepon_pemilik', $peminjaman->telepon_pemilik ?? '') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-muted">Email</label>
                                        <input type="email" name="email_pemilik" id="email_pemilik" class="form-control border-0 bg-light rounded-3 py-2" value="{{ old('email_pemilik', $peminjaman->email_pemilik ?? '') }}">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label small fw-bold text-muted">Alamat Domisili</label>
                                        <textarea name="alamat" id="alamat" class="form-control border-0 bg-light rounded-3" rows="2">{{ old('alamat', $peminjaman->alamat ?? '') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-4 d-flex align-items-center">
                                    <span class="badge bg-soft-primary text-primary me-2 px-2 py-1">02</span>
                                    Logistik & Catatan
                                </h5>
                                <div class="mb-0">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Catatan Tambahan</label>
                                    <textarea name="catatan" id="catatan" class="form-control border-0 bg-light rounded-3" rows="4" placeholder="Kondisi alat saat keluar, jaminan, dll...">{{ old('catatan', $peminjaman->catatan ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- SISI KANAN: Alat & Waktu --}}
                    <div class="col-md-5">
                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-body p-4 text-white rounded-4" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);">
                                <h5 class="fw-bold mb-4 d-flex align-items-center text-white">
                                    <i class="bi bi-instrument me-2"></i> Detail Instrumen
                                </h5>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold opacity-75">Nama Alat</label>
                                    <select name="id_alat" id="id_alat" class="form-select border-0 bg-white bg-opacity-10 text-white shadow-none rounded-3 py-2" required>
                                        @foreach($alats as $alat)
                                            <option value="{{ $alat->id }}" class="text-dark" {{ old('id_alat', $peminjaman->id_alat ?? '') == $alat->id ? 'selected' : '' }}>
                                                {{ $alat->nama_alat }} (Stok: {{ $alat->stok }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label small fw-bold opacity-75">Jumlah Pinjam</label>
                                    <input type="number" name="jumlah" id="jumlah" class="form-control border-0 bg-white bg-opacity-10 text-white shadow-none rounded-3 py-2" value="{{ old('jumlah', $peminjaman->jumlah ?? 1) }}" min="1" required>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-4 d-flex align-items-center">
                                    <span class="badge bg-soft-primary text-primary me-2 px-2 py-1">03</span>
                                    Jadwal Waktu
                                </h5>
                                
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <div class="p-3 bg-light rounded-3 border-start border-primary border-4 mb-2">
                                            <label class="form-label small fw-bold text-primary mb-1">Tanggal Keluar</label>
                                            <input type="date" name="tanggal_pinjam" class="form-control form-control-sm border-0 bg-transparent p-0 fw-bold" value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam ?? '') }}" required>
                                            <input type="time" name="jam_pinjam" class="form-control form-control-sm border-0 bg-transparent p-0 text-muted" value="{{ old('jam_pinjam', $peminjaman->jam_pinjam ?? '') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="p-3 bg-light rounded-3 border-start border-info border-4 mb-3">
                                            <label class="form-label small fw-bold text-info mb-1">Estimasi Kembali</label>
                                            <input type="date" name="tanggal_kembali" class="form-control form-control-sm border-0 bg-transparent p-0 fw-bold" value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali ?? '') }}">
                                            <input type="time" name="jam_kembali" class="form-control form-control-sm border-0 bg-transparent p-0 text-muted" value="{{ old('jam_kembali', $peminjaman->jam_kembali ?? '') }}" @if(!isset($peminjaman) || $peminjaman->status == 'dipinjam') disabled @endif>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-muted">Status Transaksi</label>
                                    <select name="status" id="status" class="form-select border-0 bg-light rounded-3 py-2 shadow-none fw-bold" required>
                                        @foreach(['dipinjam', 'dikembalikan', 'ditolak'] as $status)
                                            <option value="{{ $status }}" {{ old('status', $peminjaman->status ?? 'dipinjam') == $status ? 'selected' : '' }}>
                                                {{ strtoupper($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-lg rounded-3 py-3 shadow">
                                        <i class="bi bi-save-fill me-2"></i> {{ isset($peminjaman) ? 'Simpan Perubahan' : 'Finalisasi Peminjaman' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    body { background-color: #f8fafc; }
    .bg-soft-primary { background-color: #eff6ff; }
    .form-control:focus, .form-select:focus {
        background-color: #ffffff !important;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1) !important;
        border-color: #2563eb !important;
    }
    .form-select.text-white option { color: #212529; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const userSelect = document.getElementById('id_user');
    const namaInput = document.getElementById('nama_pemilik');
    const emailInput = document.getElementById('email_pemilik');
    const teleponInput = document.getElementById('telepon_pemilik');
    const alamatInput = document.getElementById('alamat');

    userSelect.addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        if (selected.value !== "") {
            namaInput.value = selected.getAttribute('data-nama') || '';
            emailInput.value = selected.getAttribute('data-email') || '';
            teleponInput.value = selected.getAttribute('data-telepon') || '';
            alamatInput.value = selected.getAttribute('data-alamat') || '';
        }
    });
});
</script>
@endsection