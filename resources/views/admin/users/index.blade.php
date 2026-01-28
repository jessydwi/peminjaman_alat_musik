@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold text-dark mb-1">Manajemen Pengguna</h2>
            <p class="text-muted mb-0 text-sm">
                Kelola hak akses dan verifikasi pendaftaran pengguna baru.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm d-flex align-items-center">
                <i class="bi bi-person-plus-fill me-2"></i>
                <span class="fw-semibold">Tambah Akun</span>
            </a>
        </div>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 d-flex align-items-center alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5 me-3"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Pencarian & Filter --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
        <div class="card-body p-3 bg-white">
            <form action="{{ route('admin.users.index') }}" method="GET">
                <div class="row g-3 align-items-center">
                    <div class="col-md-5">
                        <div class="input-group input-group-merge border rounded-pill px-3 py-1 bg-light">
                            <span class="input-group-text bg-transparent border-0 text-muted ps-0"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-transparent border-0 shadow-none text-sm" placeholder="Cari nama atau email...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <select name="status" class="form-select border rounded-pill px-3 py-2 bg-light text-sm shadow-none">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Konfirmasi (Pending)</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-md-auto">
                        <button type="submit" class="btn btn-dark rounded-pill px-4">Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted fw-bold text-uppercase small">Profil Pengguna</th>
                        <th class="py-3 text-muted fw-bold text-uppercase small">Role</th>
                        <th class="py-3 text-muted fw-bold text-uppercase small">Status Akun</th>
                        <th class="py-3 text-muted fw-bold text-uppercase small text-center">Aksi Konfirmasi/Status</th>
                        <th class="py-3 text-muted fw-bold text-uppercase small text-center text-nowrap pe-4">Kelola</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="ps-4 py-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-initial rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center shadow-sm">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div class="ms-3">
                                        <div class="fw-bold text-dark">{{ $user->name }}</div>
                                        <div class="text-muted small">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2 bg-light text-dark border">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>
                                @if($user->is_active)
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 border border-success-subtle">
                                        <i class="bi bi-patch-check-fill me-1"></i> Aktif
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2 border border-danger-subtle">
                                        <i class="bi bi-clock-history me-1"></i> Menunggu/Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                {{-- Tombol Aktivasi/Nonaktifkan --}}
                                <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST">
                                    @csrf
                                    @if(!$user->is_active)
                                        <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm">
                                            <i class="bi bi-check-lg me-1"></i> Konfirmasi Akun
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('Nonaktifkan akun ini?')">
                                            <i class="bi bi-slash-circle me-1"></i> Nonaktifkan
                                        </button>
                                    @endif
                                </form>
                            </td>
                            <td class="pe-4">
                            <div class="d-flex justify-content-center gap-2">
                                {{-- Tombol Detail --}}
                                <a href="{{ route('admin.users.show', $user) }}" 
                                class="btn btn-outline-primary btn-sm rounded-circle p-2" 
                                title="Lihat Detail Profil">
                                    <i class="bi bi-eye"></i>
                                </a>

                                {{-- Tombol Edit --}}
                                <a href="{{ route('admin.users.edit', $user) }}" 
                                class="btn btn-outline-warning btn-sm rounded-circle p-2" 
                                title="Edit Akun">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-outline-danger btn-sm rounded-circle p-2" 
                                            title="Hapus Permanen"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini secara permanen?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/gray/status-not-found.svg" style="width: 150px;" class="mb-3 opacity-50">
                                <h6 class="text-muted">Tidak ada pengguna ditemukan.</h6>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .avatar-initial { width: 45px; height: 45px; font-size: 1.1rem; border: 2px solid #fff; }
    .bg-success-subtle { background-color: #d1e7dd !important; }
    .bg-danger-subtle { background-color: #f8d7da !important; }
    .table tbody tr:hover { background-color: #f8f9fa; }
</style>
@endsection