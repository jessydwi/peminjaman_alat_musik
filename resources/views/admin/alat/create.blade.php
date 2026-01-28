@extends('layouts.admin')

@section('title', 'Tambah Alat Musik - Melody Admin')

@section('content')
<div class="page-header mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="{{ route('admin.alat.index') }}" class="text-decoration-none">Daftar Alat</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah Baru</li>
                </ol>
            </nav>
            <h1 class="fw-bold text-dark mb-1">
                <i class="bi bi-plus-circle text-primary me-2"></i>Registrasi Alat Musik
            </h1>
            <p class="text-muted mb-0">Lengkapi detail instrumen untuk ditambahkan ke inventaris studio.</p>
        </div>
        <div class="col-md-4 text-end d-none d-md-block">
            <a href="{{ route('admin.alat.index') }}" class="btn btn-white shadow-sm rounded-3 border px-4">
                <i class="bi bi-arrow-left me-2"></i>Batal
            </a>
        </div>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-soft-danger border-0 shadow-sm rounded-4 mb-4" role="alert">
        <div class="d-flex">
            <i class="bi bi-exclamation-circle-fill fs-4 me-3"></i>
            <div>
                <strong class="d-block mb-1">Mohon periksa kembali:</strong>
                <ul class="mb-0 small">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

<form action="{{ route('admin.alat.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
    @csrf
    <div class="row g-4">
        {{-- Kiri: Informasi Utama --}}
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-info-circle me-2 text-primary"></i>Informasi Dasar</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Prefix <span class="text-danger">*</span></label>
                            <select class="form-select custom-input" id="prefix" name="prefix" required>
                                <option value="">Pilih Prefix</option>
                                @foreach($prefixes as $prefix)
                                    <option value="{{ $prefix->prefix }}">{{ $prefix->prefix }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Alat Musik <span class="text-danger">*</span></label>
                            <input type="text" class="form-control custom-input" name="nama_alat" placeholder="Contoh: Fender Stratocaster 2023" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select class="form-select custom-input" name="id_kategori">
                                <option value="">Pilih Kategori</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Lokasi Penyimpanan</label>
                            <input type="text" class="form-control custom-input" name="lokasi" placeholder="Contoh: Rak A-01">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi Singkat</label>
                            <textarea class="form-control custom-input" name="deskripsi" rows="3" placeholder="Jelaskan kondisi atau spesifikasi khusus..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-upc me-2 text-primary"></i>Auto-Generated Kode</h5>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted small mb-3">Kode unik akan dibuat secara otomatis berdasarkan prefix dan jumlah stok.</p>
                    <div id="kodePreview" class="d-flex flex-wrap gap-2">
                        <span class="text-muted italic small">Pilih prefix dan isi stok untuk melihat preview...</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kanan: Media & Status --}}
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-image me-2 text-primary"></i>Media</h5>
                </div>
                <div class="card-body p-4">
                    <div class="upload-zone rounded-4 text-center p-4 border-dashed mb-3" id="drop-zone">
                        <i class="bi bi-cloud-arrow-up display-4 text-primary"></i>
                        <p class="small text-muted mt-2">Klik atau tarik gambar ke sini</p>
                        <input type="file" name="gambar" id="gambar" class="d-none" accept="image/*">
                        <button type="button" class="btn btn-sm btn-soft-primary px-3 rounded-pill" onclick="document.getElementById('gambar').click()">Pilih File</button>
                    </div>
                    <div id="image-preview" class="d-none">
                        <img src="" class="img-fluid rounded-3 mb-2 shadow-sm border">
                        <p class="small text-muted mb-0" id="file-name"></p>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-stack me-2 text-primary"></i>Inventaris</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah Stok <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-hash"></i></span>
                            <input type="number" class="form-control custom-input border-start-0" id="stok" name="stok" min="1" placeholder="0" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label fw-semibold">Status Awal</label>
                        <select class="form-select custom-input" name="status">
                            <option value="tersedia">Tersedia</option>
                            <option value="dipinjam">Dipinjam</option>
                            <option value="rusak">Rusak</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-primary btn-lg rounded-3 py-3 shadow-sm">
                    <i class="bi bi-check-circle me-2"></i>Simpan Instrumen
                </button>
                <a href="{{ route('admin.alat.index') }}" class="btn btn-light btn-lg rounded-3 py-3 border d-md-none">Kembali</a>
            </div>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const prefixSelect = document.getElementById('prefix');
    const stokInput = document.getElementById('stok');
    const kodePreview = document.getElementById('kodePreview');
    const fileInput = document.getElementById('gambar');
    const imagePreview = document.getElementById('image-preview');
    const previewImg = imagePreview.querySelector('img');

    // Generate Kode Preview Modern
    function generatePreview() {
        const prefix = prefixSelect.value;
        const stok = parseInt(stokInput.value) || 0;
        if (prefix && stok > 0) {
            let html = '';
            const limit = Math.min(stok, 5); // Tampilkan maks 5 untuk kerapian
            for (let i = 1; i <= stok; i++) {
                if(i <= 5) {
                    const kode = prefix + String(i).padStart(4, '0');
                    html += `<span class="badge bg-soft-primary text-primary border border-primary-subtle px-3 py-2 rounded-3">${kode}</span>`;
                }
            }
            if(stok > 5) html += `<span class="text-muted small align-self-center">... + ${stok - 5} lainnya</span>`;
            kodePreview.innerHTML = html;
        } else {
            kodePreview.innerHTML = '<span class="text-muted italic small">Pilih prefix dan isi stok...</span>';
        }
    }

    prefixSelect.addEventListener('change', generatePreview);
    stokInput.addEventListener('input', generatePreview);

    // Image Preview Handlers
    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            imagePreview.classList.remove('d-none');
            document.getElementById('drop-zone').classList.add('d-none');
            document.getElementById('file-name').textContent = file.name;
            reader.onload = function(e) {
                previewImg.setAttribute('src', e.target.result);
            }
            reader.readAsDataURL(file);
        }
    });
});
</script>

<style>
    /* Global Background */
    body { background-color: #f8fafc; }

    /* Custom Input Style */
    .custom-input {
        border: 1px solid #e2e8f0;
        padding: 0.75rem 1rem;
        border-radius: 10px;
        transition: all 0.2s ease;
    }
    .custom-input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    /* Upload Zone */
    .upload-zone {
        border: 2px dashed #e2e8f0;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .upload-zone:hover {
        border-color: #6366f1;
        background: rgba(99, 102, 241, 0.02);
    }

    /* Soft Colors */
    .btn-soft-primary {
        background-color: #eef2ff;
        color: #6366f1;
        border: none;
    }
    .btn-soft-primary:hover { background-color: #e0e7ff; }

    .bg-soft-primary { background-color: #eff6ff; }
    .alert-soft-danger {
        background-color: #fef2f2;
        color: #991b1b;
        border-left: 4px solid #ef4444;
    }

    .border-dashed { border-style: dashed !important; }
    
    /* Breadcrumb */
    .breadcrumb-item, .breadcrumb-item a {
        font-size: 0.85rem;
        color: #64748b;
    }

    /* Card Header */
    .card-header { letter-spacing: -0.2px; }
</style>
@endsection