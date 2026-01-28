@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <div class="card shadow border-0 rounded-4">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0 fw-bold">
                        <i class="bi {{ isset($peminjaman) ? 'bi-pencil-square' : 'bi-plus-circle' }} me-2"></i>
                        {{ isset($peminjaman) ? 'Perbarui Data Peminjaman' : 'Form Peminjaman Baru' }}
                    </h4>
                </div>
                
                <div class="card-body p-4">
                    {{-- Alert Messages --}}
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show mb-4" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <ul class="mb-0 small">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ isset($peminjaman) ? route('admin.peminjaman.update', $peminjaman->id) : route('admin.peminjaman.store') }}" method="POST">
                        @csrf
                        @if(isset($peminjaman)) @method('PUT') @endif

                        <div class="row">
                            {{-- Kolom Kiri: Informasi Peminjam --}}
                            <div class="col-md-6 border-end">
                                <h5 class="text-primary mb-3"><i class="bi bi-person-lines-fill me-2"></i>Data Peminjam</h5>
                                
                                <div class="mb-3">
                                    <label for="id_user" class="form-label small fw-bold">Akun User</label>
                                    <select name="id_user" id="id_user" class="form-select border-2" required>
                                        <option value="">-- Pilih User --</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" 
                                                data-nama="{{ $user->name }}"
                                                data-email="{{ $user->email }}"
                                                data-telepon="{{ $user->peminjam->no_hp ?? '' }}"
                                                data-alamat="{{ $user->peminjam->alamat ?? '' }}"
                                                {{ old('id_user', $peminjaman->id_user ?? '') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Nama Lengkap</label>
                                    <input type="text" name="nama_pemilik" id="nama_pemilik" class="form-control bg-light" value="{{ old('nama_pemilik', $peminjaman->nama_pemilik ?? '') }}" placeholder="Pilih user untuk isi otomatis...">
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">No. Telepon</label>
                                        <input type="text" name="telepon_pemilik" id="telepon_pemilik" class="form-control" value="{{ old('telepon_pemilik', $peminjaman->telepon_pemilik ?? '') }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Email</label>
                                        <input type="email" name="email_pemilik" id="email_pemilik" class="form-control" value="{{ old('email_pemilik', $peminjaman->email_pemilik ?? '') }}">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Alamat Pengiriman</label>
                                    <textarea name="alamat" id="alamat" class="form-control" rows="3">{{ old('alamat', $peminjaman->alamat ?? '') }}</textarea>
                                </div>
                            </div>

                            {{-- Kolom Kanan: Detail Alat & Waktu --}}
                            <div class="col-md-6 ps-md-4">
                                <h5 class="text-primary mb-3"><i class="bi bi-box-seam-fill me-2"></i>Item & Durasi</h5>
                                
                                <div class="mb-3">
                                    <label for="id_alat" class="form-label small fw-bold">Pilih Alat</label>
                                    <select name="id_alat" id="id_alat" class="form-select border-2" required>
                                        @foreach($alats as $alat)
                                            <option value="{{ $alat->id }}" {{ old('id_alat', $peminjaman->id_alat ?? '') == $alat->id ? 'selected' : '' }}>
                                                {{ $alat->nama_alat }} (Tersedia: {{ $alat->stok }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold">Jumlah</label>
                                        <input type="number" name="jumlah" id="jumlah" class="form-control fw-bold text-center border-primary" value="{{ old('jumlah', $peminjaman->jumlah ?? 1) }}" min="1" required>
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label small fw-bold text-muted">Durasi Pinjam</label>
                                        <input type="text" id="lama_pinjam_preview" class="form-control bg-light fw-bold" readonly>
                                    </div>
                                </div>

                                <div class="p-3 rounded-3 bg-light border mb-3">
                                    <div class="row g-2 mb-2">
                                        <div class="col-7">
                                            <label class="form-label small fw-bold mb-1">Tgl Pinjam</label>
                                            <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control form-control-sm" value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam ?? date('Y-m-d')) }}" required>
                                        </div>
                                        <div class="col-5">
                                            <label class="form-label small fw-bold mb-1">Jam</label>
                                            <input type="time" name="jam_pinjam" id="jam_pinjam" class="form-control form-control-sm" value="{{ old('jam_pinjam', $peminjaman->jam_pinjam ?? '08:00') }}" required>
                                        </div>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-7">
                                            <label class="form-label small fw-bold mb-1 text-danger">Tgl Kembali</label>
                                            <input type="date" name="tanggal_kembali" id="tanggal_kembali" class="form-control form-control-sm border-danger" value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali ?? '') }}">
                                        </div>
                                        <div class="col-5">
                                            <label class="form-label small fw-bold mb-1">Jam</label>
                                            <input type="time" name="jam_kembali" id="jam_kembali" class="form-control form-control-sm" value="{{ old('jam_kembali', $peminjaman->jam_kembali ?? '') }}" @if(!isset($peminjaman) || $peminjaman->status == 'dipinjam') disabled @endif>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Status Pesanan</label>
                                    <select name="status" id="status" class="form-select fw-bold {{ isset($peminjaman) && $peminjaman->status == 'dipinjam' ? 'text-primary' : 'text-success' }}" required>
                                        @foreach(['dipinjam', 'dikembalikan', 'ditolak'] as $status)
                                            <option value="{{ $status }}" {{ old('status', $peminjaman->status ?? 'dipinjam') == $status ? 'selected' : '' }}>
                                                {{ strtoupper($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="mb-4">
                            <label for="catatan" class="form-label small fw-bold"><i class="bi bi-pencil-fill me-1"></i>Catatan Admin</label>
                            <textarea name="catatan" id="catatan" class="form-control" rows="2" placeholder="Catatan mengenai jaminan atau kondisi alat...">{{ old('catatan', $peminjaman->catatan ?? '') }}</textarea>
                        </div>

                        {{-- Ringkasan Visual --}}
                        <div class="card border-0 bg-primary bg-opacity-10 rounded-3 mb-4" id="detail_pinjam" style="display:none;">
                            <div class="card-body py-2 px-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="small">
                                        <span class="text-muted">Total Unit:</span> <strong id="jumlah_alat">0</strong>
                                        <span class="mx-2 text-muted">|</span>
                                        <span class="text-muted">Durasi:</span> <strong id="lama_hari">0</strong>
                                    </div>
                                    <div class="badge bg-primary px-3 py-2">Sistem Inventaris Ready</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-light px-4 border">
                                <i class="bi bi-x-circle me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary px-5 shadow-sm">
                                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Simpan Data Peminjaman
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const userSelect    = document.getElementById('id_user');
        const namaInput     = document.getElementById('nama_pemilik');
        const emailInput    = document.getElementById('email_pemilik');
        const teleponInput  = document.getElementById('telepon_pemilik');
        const alamatInput   = document.getElementById('alamat');

        const jumlahInput   = document.getElementById('jumlah');
        const tglPinjam     = document.getElementById('tanggal_pinjam');
        const tglKembali    = document.getElementById('tanggal_kembali');
        const lamaHariSpan  = document.getElementById('lama_hari');
        const jumlahAlatSpan = document.getElementById('jumlah_alat');
        const lamaPreview   = document.getElementById('lama_pinjam_preview');
        const detailBox     = document.getElementById('detail_pinjam');

        // Logic Auto-fill User
        userSelect.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            if (selected.value) {
                namaInput.value = selected.getAttribute('data-nama');
                emailInput.value = selected.getAttribute('data-email');
                teleponInput.value = selected.getAttribute('data-telepon');
                alamatInput.value = selected.getAttribute('data-alamat');
            }
        });

        // Logic Durasi
        function hitungLama() {
            const jumlah = parseInt(jumlahInput.value) || 1;
            let totalHari = 1;

            if (tglPinjam.value && tglKembali.value) {
                const start = new Date(tglPinjam.value);
                const end   = new Date(tglKembali.value);
                const diff  = Math.floor((end - start) / (1000 * 60 * 60 * 24));
                if (diff >= 0) {
                    totalHari = diff + 1;
                }
            }

            lamaPreview.value = totalHari + " Hari";
            lamaHariSpan.textContent = totalHari + " Hari";
            jumlahAlatSpan.textContent = jumlah + " Unit";
            detailBox.style.display = 'block';
        }

        [jumlahInput, tglPinjam, tglKembali].forEach(el => el.addEventListener('input', hitungLama));
        hitungLama();
    });
</script>
@endsection