@extends('layouts.admin')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-decoration-none">Users</a></li>
                    <li class="breadcrumb-item active fw-bold text-dark">Edit Profil: {{ $user->name }}</li>
                </ol>
            </nav>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary-subtle p-2 rounded-3 me-3 text-primary">
                            <i class="fas fa-user-edit fs-4"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold text-dark">Perbarui Profil</h4>
                            <small class="text-muted">Modifikasi informasi akun, status, dan hak akses pengguna</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('admin.users.update', $user) }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            {{-- SEKSI 1: IDENTITAS --}}
                            <div class="col-12 border-start border-primary border-4 ps-3 mb-2">
                                <h5 class="fw-bold mb-0">Identitas Dasar</h5>
                            </div>

                            <div class="col-md-12">
                                <label for="name" class="form-label small fw-bold text-muted text-uppercase">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-id-card"></i></span>
                                    <input type="text" class="form-control border-start-0 ps-0 bg-light-focus @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                </div>
                                @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="username" class="form-label small fw-bold text-muted text-uppercase">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-at"></i></span>
                                    <input type="text" class="form-control border-start-0 ps-0 bg-light-focus text-lowercase @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username', $user->username) }}" required>
                                </div>
                                @error('username') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label small fw-bold text-muted text-uppercase">Alamat Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control border-start-0 ps-0 bg-light-focus @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                </div>
                                @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            {{-- SEKSI 2: KEAMANAN & STATUS --}}
                            <div class="col-12 border-start border-warning border-4 ps-3 mt-5 mb-2">
                                <h5 class="fw-bold mb-0 text-dark">Akses & Status Akun</h5>
                            </div>

                            <div class="col-md-6">
                                <label for="role" class="form-label small fw-bold text-muted text-uppercase">Level Hak Akses</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-user-shield"></i></span>
                                    <select name="role" id="role" class="form-select border-start-0 ps-0 bg-light-focus shadow-none" required>
                                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
                                        <option value="petugas" {{ old('role', $user->role) == 'petugas' ? 'selected' : '' }}>Petugas Sistem</option>
                                        <option value="peminjam" {{ old('role', $user->role) == 'peminjam' ? 'selected' : '' }}>Peminjam / User</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="is_active" class="form-label small fw-bold text-muted text-uppercase">Status Akun</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-toggle-on"></i></span>
                                    <select name="is_active" id="is_active" class="form-select border-start-0 ps-0 bg-light-focus shadow-none {{ $user->is_active ? 'text-success' : 'text-danger' }} fw-bold" required>
                                        <option value="1" {{ old('is_active', $user->is_active) == 1 ? 'selected' : '' }}>● AKTIF (Dapat Login)</option>
                                        <option value="0" {{ old('is_active', $user->is_active) == 0 ? 'selected' : '' }}>● NONAKTIF (Akses Ditutup)</option>
                                    </select>
                                </div>
                            </div>

                            {{-- PERBAIKAN: PASSWORD & KONFIRMASI --}}
                            <div class="col-md-6">
                                <label for="password" class="form-label small fw-bold text-muted text-uppercase">Ganti Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control border-start-0 ps-0 bg-light-focus shadow-none @error('password') is-invalid @enderror" id="password" name="password" placeholder="Kosongkan jika tidak diubah">
                                </div>
                                <div class="form-text small">Min. 8 karakter jika ingin diubah.</div>
                                @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label small fw-bold text-muted text-uppercase">Konfirmasi Password Baru</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-check-double"></i></span>
                                    <input type="password" class="form-control border-start-0 ps-0 bg-light-focus shadow-none" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru">
                                </div>
                            </div>

                            {{-- SEKSI 3: DATA TAMBAHAN PEMINJAM --}}
                            <div id="peminjam-field" class="col-12 {{ old('role', $user->role) === 'peminjam' ? '' : 'd-none' }}">
                                <div class="p-4 rounded-4 bg-light border border-2 border-dashed">
                                    <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-address-book me-2"></i>Informasi Kontak Peminjam</h6>
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label small fw-bold text-muted">Alamat Tinggal Lengkap</label>
                                            <textarea name="alamat" class="form-control shadow-none bg-white" rows="2">{{ old('alamat', $user->peminjam->alamat ?? '') }}</textarea>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold text-muted">Nomor WhatsApp</label>
                                            <input type="text" class="form-control shadow-none bg-white" name="no_hp" value="{{ old('no_hp', $user->peminjam->no_hp ?? '') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mt-5">
                                <div class="d-flex flex-column flex-md-row gap-3">
                                    <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm order-md-2">
                                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                                    </button>
                                    <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-lg rounded-pill px-5 border order-md-1">
                                        Batal
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* CSS tetap sama dengan kode Anda, ditambahkan sedikit untuk error handling */
    .is-invalid { border-color: #dc3545 !important; }
    body { background-color: #f8f9fa; }
    .card { border-radius: 1.25rem; }
    .bg-primary-subtle { background-color: #e7f1ff; }
    .bg-light-focus:focus {
        background-color: #fff;
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
    }
    .border-dashed { border-style: dashed !important; }
    #is_active option[value="1"] { color: #198754; font-weight: bold; }
    #is_active option[value="0"] { color: #dc3545; font-weight: bold; }
</style>

<script>
    /* Script JS Anda sudah benar, tidak perlu diubah */
    document.addEventListener('DOMContentLoaded', function () {
        const roleSelect = document.getElementById('role');
        const statusSelect = document.getElementById('is_active');
        const peminjamField = document.getElementById('peminjam-field');

        roleSelect.addEventListener('change', function () {
            if (this.value === 'peminjam') {
                peminjamField.classList.remove('d-none');
            } else {
                peminjamField.classList.add('d-none');
            }
        });

        statusSelect.addEventListener('change', function() {
            if(this.value == "1") {
                this.classList.remove('text-danger');
                this.classList.add('text-success');
            } else {
                this.classList.remove('text-success');
                this.classList.add('text-danger');
            }
        });
    });
</script>
@endsection