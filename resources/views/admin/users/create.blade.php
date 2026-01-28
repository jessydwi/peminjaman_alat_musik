@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <h2 class="fw-bold text-dark mb-1">Tambah User Baru</h2>
            <p class="text-muted">Lengkapi formulir di bawah untuk mendaftarkan akun baru ke sistem.</p>
        </div>
        <div class="col-md-5 text-md-end">
            <a href="{{ route('admin.users.index') }}" class="btn btn-light rounded-pill px-4 shadow-sm border">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4" role="alert">
            <div class="d-flex">
                <i class="bi bi-exclamation-circle-fill fs-4 me-3"></i>
                <div>
                    <span class="fw-bold">Mohon periksa kembali:</span>
                    <ul class="mb-0 mt-1 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <div class="row g-0">
                        <div class="col-md-4 bg-primary d-none d-md-flex align-items-center justify-content-center text-white p-5 bg-gradient-auth">
                            <div class="text-center">
                                <i class="bi bi-person-badge display-1 mb-4"></i>
                                <h4 class="fw-bold">User Management</h4>
                                <p class="small opacity-75">Pastikan data yang dimasukkan valid dan sesuai dengan peran masing-masing pengguna.</p>
                            </div>
                        </div>

                        <div class="col-md-8 p-4 p-lg-5 bg-white">
                            <form method="POST" action="{{ route('admin.users.store') }}" class="needs-validation" novalidate>
                                @csrf
                                
                                <h5 class="fw-bold text-dark mb-4 d-flex align-items-center">
                                    <span class="bg-primary-subtle text-primary rounded-circle p-2 me-3 d-inline-flex">
                                        <i class="bi bi-info-circle fs-6"></i>
                                    </span>
                                    Informasi Akun
                                </h5>

                                <div class="row g-3">
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label small fw-bold text-muted uppercase-label">Nama Lengkap</label>
                                        <div class="input-group custom-input-group">
                                            <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-person"></i></span>
                                            <input type="text" name="name" class="form-control border-start-0 ps-0" placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small fw-bold text-muted uppercase-label">Username</label>
                                        <div class="input-group custom-input-group text-lowercase">
                                            <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-at"></i></span>
                                            <input type="text" name="username" class="form-control border-start-0 ps-0" placeholder="username_baru" value="{{ old('username') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small fw-bold text-muted uppercase-label">Email</label>
                                        <div class="input-group custom-input-group">
                                            <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-envelope"></i></span>
                                            <input type="email" name="email" class="form-control border-start-0 ps-0" placeholder="nama@email.com" value="{{ old('email') }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label class="form-label small fw-bold text-muted uppercase-label">Hak Akses (Role)</label>
                                        <div class="input-group custom-input-group">
                                            <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-shield-lock"></i></span>
                                            <select name="role" id="role" class="form-select border-start-0 ps-0" required>
                                                <option value="" selected disabled>Pilih Role...</option>
                                                <option value="admin">Administrator</option>
                                                <option value="petugas">Petugas Lapangan</option>
                                                <option value="peminjam">Peminjam / User</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small fw-bold text-muted uppercase-label">Password</label>
                                        <div class="input-group custom-input-group">
                                            <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-key"></i></span>
                                            <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="Minimal 8 karakter" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small fw-bold text-muted uppercase-label">Konfirmasi Password</label>
                                        <div class="input-group custom-input-group">
                                            <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-key-fill"></i></span>
                                            <input type="password" name="password_confirmation" class="form-control border-start-0 ps-0" placeholder="Ulangi password" required>
                                        </div>
                                    </div>
                                </div>

                                <div id="peminjam-field" class="mt-4 animate__animated animate__fadeIn" style="display: none;">
                                    <hr class="my-4 opacity-25">
                                    <h5 class="fw-bold text-dark mb-4 d-flex align-items-center">
                                        <span class="bg-success-subtle text-success rounded-circle p-2 me-3 d-inline-flex">
                                            <i class="bi bi-geo-alt fs-6"></i>
                                        </span>
                                        Data Tambahan Peminjam
                                    </h5>
                                    <div class="row g-3">
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label small fw-bold text-muted uppercase-label">Alamat Lengkap</label>
                                            <textarea name="alamat" id="alamat" class="form-control rounded-3" rows="2" placeholder="Jl. Nama Jalan No. 123...">{{ old('alamat') }}</textarea>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label small fw-bold text-muted uppercase-label">Nomor WhatsApp</label>
                                            <div class="input-group custom-input-group">
                                                <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-whatsapp"></i></span>
                                                <input type="text" name="no_hp" id="no_hp" class="form-control border-start-0 ps-0" placeholder="0812xxxx" value="{{ old('no_hp') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-5 d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm py-3">
                                        <i class="bi bi-cloud-arrow-up-fill me-2"></i>Daftarkan Pengguna
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f4f7f6; }
    
    /* Custom Sidebar Visual */
    .bg-gradient-auth {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        position: relative;
    }

    /* Label Styling */
    .uppercase-label {
        letter-spacing: 0.5px;
        text-transform: uppercase;
        font-size: 0.75rem;
        margin-bottom: 0.5rem;
        display: block;
    }

    /* Input Styling */
    .custom-input-group {
        background-color: #f8f9fa;
        border-radius: 10px;
        transition: all 0.2s;
        border: 1px solid #dee2e6;
    }
    
    .custom-input-group:focus-within {
        background-color: #fff;
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
    }

    .custom-input-group .form-control, 
    .custom-input-group .form-select,
    .custom-input-group .input-group-text {
        border: none;
        background: transparent;
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
    }

    .form-control:focus, .form-select:focus {
        box-shadow: none;
    }

    /* Animation */
    .animate__fadeIn {
        animation-duration: 0.5s;
    }

    @media (max-width: 768px) {
        .col-md-8 { padding: 2rem !important; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const roleSelect = document.getElementById('role');
    const peminjamField = document.getElementById('peminjam-field');
    const alamat = document.getElementById('alamat');
    const noHp = document.getElementById('no_hp');

    function toggleFields() {
        if (roleSelect.value === 'peminjam') {
            peminjamField.style.display = 'block';
            alamat.required = true;
            noHp.required = true;
        } else {
            peminjamField.style.display = 'none';
            alamat.required = false;
            noHp.required = false;
        }
    }

    roleSelect.addEventListener('change', toggleFields);
    toggleFields(); // Init on load
});
</script>
@endsection