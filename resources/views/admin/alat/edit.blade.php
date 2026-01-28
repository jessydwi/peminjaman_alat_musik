@extends('layouts.admin')

@section('title', 'Edit Instrumen - ' . $alat->nama_alat)

@section('content')
<div class="container-fluid py-4">
    {{-- Header & Navigasi Cepat --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('admin.alat.index') }}" class="text-decoration-none">Katalog Alat</a></li>
                    <li class="breadcrumb-item active">Edit Data</li>
                </ol>
            </nav>
            <h2 class="fw-bold text-dark mb-0">Perbarui Instrumen</h2>
        </div>
        <a href="{{ route('admin.alat.index') }}" class="btn btn-light border shadow-sm rounded-3">
            <i class="bi bi-arrow-left me-2"></i>Batal & Kembali
        </a>
    </div>

    {{-- Alert Feedback --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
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

    <form action="{{ route('admin.alat.update', $alat->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row g-4">
            {{-- Kolom Kiri: Informasi Utama --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="mb-0 fw-bold text-primary">Informasi Dasar</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">PREFIX <span class="text-danger">*</span></label>
                                <select class="form-select border-2" name="prefix" required>
                                    @foreach($prefixes as $prefix)
                                        <option value="{{ $prefix->prefix }}" {{ old('prefix', $alat->prefix) == $prefix->prefix ? 'selected' : '' }}>
                                            {{ $prefix->prefix }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-bold small">NAMA ALAT MUSIK <span class="text-danger">*</span></label>
                                <input type="text" class="form-control border-2" name="nama_alat" 
                                       value="{{ old('nama_alat', $alat->nama_alat) }}" placeholder="Contoh: Yamaha Grand Piano G-3" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small">KATEGORI</label>
                                <select class="form-select border-2" name="id_kategori">
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" {{ old('id_kategori', $alat->id_kategori) == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">LOKASI PENYIMPANAN</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-2 border-end-0"><i class="bi bi-geo-alt"></i></span>
                                    <input type="text" class="form-control border-2 border-start-0" name="lokasi" 
                                           value="{{ old('lokasi', $alat->lokasi) }}" placeholder="Contoh: Studio Utama">
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small">DESKRIPSI INSTRUMEN</label>
                                <textarea class="form-control border-2" name="deskripsi" rows="5" 
                                          placeholder="Tuliskan spesifikasi atau kondisi detail alat...">{{ old('deskripsi', $alat->deskripsi) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Status Item Fisik (Unit Individu) --}}
                <div class="card border-0 shadow-sm rounded-4 mt-4 bg-light border-dashed">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3"><i class="bi bi-upc-scan me-2"></i>Status Unit (Klik untuk Ubah Kondisi)</h6>
                        <div class="d-flex flex-wrap gap-3">
                            @forelse($alat->items as $item)
                                <div class="btn-group">
                                    <button type="button" class="btn btn-white btn-sm border shadow-sm rounded-pill dropdown-toggle px-3 py-2" data-bs-toggle="dropdown">
                                        @if($item->status == 'tersedia')
                                            <i class="bi bi-circle-fill text-success small me-1"></i>
                                        @elseif($item->status == 'rusak')
                                            <i class="bi bi-circle-fill text-danger small me-1"></i>
                                        @else
                                            <i class="bi bi-circle-fill text-warning small me-1"></i>
                                        @endif
                                        <span class="fw-bold">{{ $item->kode_barang }}</span>
                                    </button>
                                    <ul class="dropdown-menu shadow border-0 rounded-3">
                                        <li><h6 class="dropdown-header small text-muted">Update Status Unit:</h6></li>
                                        <li>
                                            {{-- Gunakan atribut data-id agar editor tidak error --}}
                                            <button type="button" class="dropdown-item small btn-update-status" 
                                                    data-id="{{ $item->id }}" 
                                                    data-status="tersedia">
                                                🟢 Set Tersedia
                                            </button>
                                        </li>
                                        <li>
                                            <button type="button" class="dropdown-item small btn-update-status" 
                                                    data-id="{{ $item->id }}" 
                                                    data-status="rusak">
                                                🔴 Set Rusak
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            @empty
                                <span class="text-muted italic small">Belum ada item yang dibuat.</span>
                            @endforelse
                        </div>
                        <small class="text-muted mt-3 d-block italic">
                            * Mengubah unit menjadi "Tersedia" akan otomatis menambah stok alat ini.
                        </small>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Media & Status Global --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label fw-bold small">STATUS GLOBAL</label>
                            <select class="form-select border-2" name="status">
                                <option value="tersedia" {{ old('status', $alat->status) == 'tersedia' ? 'selected' : '' }}>🟢 Tersedia</option>
                                <option value="dipinjam" {{ old('status', $alat->status) == 'dipinjam' ? 'selected' : '' }}>🟡 Dipinjam</option>
                                <option value="rusak" {{ old('status', $alat->status) == 'rusak' ? 'selected' : '' }}>🔴 Rusak</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label fw-bold small">TOTAL STOK UNIT</label>
                            <div class="input-group input-group-lg">
                                <input type="number" class="form-control border-2" name="stok" 
                                       value="{{ old('stok', $alat->stok) }}" min="0" required>
                                <span class="input-group-text bg-light border-2 border-start-0 small">Unit</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="mb-0 fw-bold text-primary">Media</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="current-image-preview text-center mb-3 p-3 border rounded-4 bg-light">
                            <img id="previewImg" src="{{ $alat->gambar ? asset('storage/'.$alat->gambar) : 'https://ui-avatars.com/api/?name=No+Image' }}" 
                                 alt="Preview" class="img-fluid rounded-3" style="max-height: 200px; object-fit: contain;">
                        </div>
                        <label class="form-label fw-bold small">GANTI FOTO</label>
                        <input type="file" class="form-control border-2" name="gambar" id="gambarInput" accept="image/*">
                        <div class="form-text small mt-2">Format: JPG, PNG. Max: 2MB.</div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary w-100 btn-lg rounded-4 shadow py-3">
                        <i class="bi bi-check-circle me-2"></i>Simpan Perubahan
                    </button>
                    <p class="text-center text-muted small mt-3">Terakhir diperbarui: <br> {{ $alat->updated_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- Hidden Form untuk Update Status Unit via JavaScript --}}
<form id="statusUpdateForm" method="POST" style="display:none;">
    @csrf
    @method('PATCH')
    <input type="hidden" name="status" id="statusInput">
</form>

<style>
    body { background-color: #f8fafc; }
    .form-control, .form-select { padding: 0.75rem 1rem; transition: all 0.2s; }
    .form-control:focus, .form-select:focus { border-color: #6366f1; box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1); }
    .border-2 { border-width: 2px !important; }
    .btn-primary { background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); border: none; }
    .btn-primary:hover { background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%); transform: translateY(-2px); }
    .border-dashed { border: 2px dashed #e2e8f0 !important; }
</style>

<script>
    // 1. Preview Gambar (Tetap sama)
    document.getElementById('gambarInput').onchange = function (evt) {
        const [file] = this.files;
        if (file) {
            document.getElementById('previewImg').src = URL.createObjectURL(file);
        }
    }

    // 2. Update Status Unit (Cara yang lebih bersih untuk menghindari error VS Code)
   document.querySelectorAll('.btn-update-status').forEach(button => {
        button.addEventListener('click', function() {
            const itemId = this.getAttribute('data-id');
            const status = this.getAttribute('data-status');
            
            const form = document.getElementById('statusUpdateForm');
            const input = document.getElementById('statusInput');
            
            // Gunakan helper route() Laravel dengan name 'admin.alat-item.update-status'
            // Kita gunakan placeholder ':id' untuk diganti dengan ID asli via JavaScript
            let urlTemplate = "{{ route('admin.alat-item.update-status', ':id') }}";
            form.action = urlTemplate.replace(':id', itemId);
            
            input.value = status;
            
            if(confirm(`Apakah Anda yakin ingin mengubah status unit ini menjadi ${status}?`)) {
                form.submit();
            }
        });
    });
</script>
@endsection