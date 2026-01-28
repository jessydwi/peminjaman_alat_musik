@extends('layouts.admin')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold text-dark mb-1">Profil Pengguna</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-decoration-none">Daftar User</a></li>
                    <li class="breadcrumb-item active">Detail Profil</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.index') }}" class="btn btn-light rounded-pill px-4 border shadow-sm">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning rounded-pill px-4 shadow-sm text-white">
                <i class="bi bi-pencil-square me-2"></i>Edit Profil
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-4 h-100">
                <div class="card-body">
                    <div class="avatar-container mb-4 mx-auto">
                        <div class="avatar-large rounded-circle {{ $user->is_active ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary' }} d-flex align-items-center justify-content-center mx-auto shadow-sm">
                            <span class="display-4 fw-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        </div>
                        {{-- Dot Indikator Status di Foto --}}
                        <div class="status-indicator {{ $user->is_active ? 'bg-success' : 'bg-danger' }} border border-3 border-white rounded-circle shadow-sm" 
                             title="{{ $user->is_active ? 'Akun Aktif' : 'Akun Nonaktif' }}"></div>
                    </div>
                    
                    <h4 class="fw-bold text-dark mb-1">{{ $user->name }}</h4>
                    <p class="text-muted small mb-3">{{ '@' . $user->username }}</p>
                    
                    {{-- Badge Status Aktif/Tidak --}}
                    <div class="mb-3">
                        @if($user->is_active)
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">
                                <i class="bi bi-check-circle-fill me-1"></i> Akun Aktif
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-2">
                                <i class="bi bi-x-circle-fill me-1"></i> Nonaktif
                            </span>
                        @endif
                    </div>

                    @php
                        $roleBadge = match($user->role) {
                            'admin' => 'bg-danger-subtle text-danger border-danger-subtle',
                            'petugas' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                            'peminjam' => 'bg-success-subtle text-success border-success-subtle',
                            default => 'bg-light text-muted'
                        };
                    @endphp
                    <span class="badge border {{ $roleBadge }} rounded-pill px-4 py-2 mb-4">
                        <i class="bi bi-shield-check me-1"></i> {{ ucfirst($user->role) }}
                    </span>

                    <hr class="my-4 opacity-50">

                    <div class="row text-start small">
                        <div class="col-6 mb-3">
                            <span class="text-muted d-block">ID Pengguna</span>
                            <span class="fw-bold text-dark">#USR-0{{ $user->id }}</span>
                        </div>
                        <div class="col-6 mb-3">
                            <span class="text-muted d-block">Terdaftar Sejak</span>
                            <span class="fw-bold text-dark">{{ $user->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark">Detail Akun & Kontak</h5>
                    <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }} rounded-pill px-3">
                            {{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                        </button>
                    </form>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase ls-1">Alamat Email</label>
                            <div class="d-flex align-items-center p-3 bg-light rounded-3 border">
                                <i class="bi bi-envelope text-primary fs-4 me-3"></i>
                                <span class="text-dark fw-medium">{{ $user->email }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase ls-1">Username Sistem</label>
                            <div class="d-flex align-items-center p-3 bg-light rounded-3 border">
                                <i class="bi bi-person-badge text-primary fs-4 me-3"></i>
                                <span class="text-dark fw-medium">{{ $user->username }}</span>
                            </div>
                        </div>

                        @if ($user->role === 'peminjam')
                            <div class="col-12 mt-4">
                                <h6 class="fw-bold text-dark mb-3">Informasi Peminjam</h6>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-muted text-uppercase ls-1">Alamat Domisili</label>
                                <div class="d-flex align-items-start p-3 bg-light rounded-3 border">
                                    <i class="bi bi-geo-alt text-success fs-4 me-3"></i>
                                    <span class="text-dark fw-medium">{{ $user->peminjam->alamat ?? 'Alamat belum diatur' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted text-uppercase ls-1">Nomor Telepon</label>
                                <div class="d-flex align-items-center p-3 bg-light rounded-3 border">
                                    <i class="bi bi-telephone text-success fs-4 me-3"></i>
                                    <span class="text-dark fw-medium">{{ $user->peminjam->no_hp ?? 'No HP belum diatur' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted text-uppercase ls-1">Status WhatsApp</label>
                                <div class="d-flex align-items-center p-3 bg-light rounded-3 border {{ $user->peminjam && $user->peminjam->no_hp ? 'text-success' : 'text-muted' }}">
                                    <i class="bi bi-whatsapp fs-4 me-3"></i>
                                    <span class="fw-medium">{{ $user->peminjam && $user->peminjam->no_hp ? 'Siap Dihubungi' : 'Kontak Tidak Tersedia' }}</span>
                                </div>
                            </div>
                        @else
                            <div class="col-12 mt-4">
                                <div class="alert alert-info border-0 shadow-none rounded-3 mb-0">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Pengguna dengan role <strong>{{ ucfirst($user->role) }}</strong> tidak memiliki data tambahan alamat/telepon.
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="mt-5 p-3 rounded-3 bg-primary-subtle border border-primary-subtle">
                        <div class="d-flex align-items-center text-primary">
                            <i class="bi bi-clock-history me-2"></i>
                            <small class="fw-bold">Terakhir diperbarui pada: {{ $user->updated_at->diffForHumans() }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f8f9fa; }

    /* Avatar Styling */
    .avatar-container {
        position: relative;
        width: 120px;
    }
    .avatar-large {
        width: 120px;
        height: 120px;
        font-size: 2.5rem;
        transition: all 0.3s ease;
    }
    .status-indicator {
        position: absolute;
        bottom: 5px;
        right: 10px;
        width: 25px;
        height: 25px;
        z-index: 2;
    }

    /* Soft UI Badges */
    .bg-danger-subtle { background-color: #fff5f5 !important; color: #dc3545 !important; }
    .bg-success-subtle { background-color: #f0fff4 !important; color: #198754 !important; }
    .bg-warning-subtle { background-color: #fffbeb !important; color: #9a6e00 !important; }
    .ls-1 { letter-spacing: 0.5px; }

    .card { border-radius: 1.25rem; }
    .bg-light { background-color: #fcfcfc !important; }
    
    .breadcrumb-item + .breadcrumb-item::before { content: "•"; }
</style>
@endsection