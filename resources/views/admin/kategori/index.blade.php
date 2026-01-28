@extends('layouts.app')

@section('title', 'Manajemen Kategori')

@section('content')
<div class="container py-4">
    <!-- Header Section - Silver & Blue -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden position-relative mb-4">
                <div class="card-body p-4 position-relative" style="background: linear-gradient(135deg, #475569 0%, #64748b 50%, #94a3b8 100%);">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="fw-bold mb-2 text-white"><i class="fas fa-tags me-2"></i>Manajemen Kategori</h2>
                            <p class="mb-0 opacity-75 text-white">Kelola kategori aspirasi untuk mengelompokkan laporan dengan lebih terstruktur.</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-lg rounded-pill px-4 fw-bold shadow-sm">
                                <i class="fas fa-arrow-left me-2" style="color: #64748b;"></i>Kembali
                            </a>
                        </div>
                    </div>
                    <div class="position-absolute top-0 end-0 mt-n3 me-n3 opacity-25">
                        <i class="fas fa-folder-open" style="font-size: 100px; color: #60a5fa;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Tambah Kategori -->
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-plus-circle text-success me-2"></i>Tambah Kategori Baru
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.kategori.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nama_kategori" class="form-label text-secondary fw-semibold small text-uppercase">
                                <i class="fas fa-tag text-primary me-2"></i>Nama Kategori
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-secondary">
                                    <i class="fas fa-tag"></i>
                                </span>
                                <input type="text" name="nama_kategori" id="nama_kategori" 
                                       class="form-control bg-light border-start-0 ps-0" 
                                       placeholder="Masukkan nama kategori" required>
                            </div>
                            @error('nama_kategori')
                                <div class="invalid-feedback d-block mt-2">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label for="keterangan" class="form-label text-secondary fw-semibold small text-uppercase">
                                <i class="fas fa-align-left text-primary me-2"></i>Keterangan
                            </label>
                            <textarea name="keterangan" id="keterangan" rows="3" 
                                      class="form-control bg-light border-0" 
                                      placeholder="Deskripsikan kategori ini (opsional)"></textarea>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success rounded-3 fw-bold py-2">
                                <i class="fas fa-save me-2"></i>Simpan Kategori
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Card -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-light">
                <div class="card-body p-4 d-flex flex-column justify-content-center">
                    <div class="text-center">
                        <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-info-circle fa-2x"></i>
                        </div>
                        <h5 class="fw-bold text-secondary mb-2">Petunjuk</h5>
                        <p class="text-muted mb-3">Kategori membantu mengelompokkan aspirasi berdasarkan jenis atau lokasi masalah. Pastikan nama kategori singkat dan jelas.</p>
                        <div class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2 me-2">
                            <i class="fas fa-check me-1"></i>Contoh: Sarana & Prasarana
                        </div>
                        <div class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2 mt-2">
                            <i class="fas fa-check me-1"></i>Contoh: Kurikulum & Kegiatan
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Kategori -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-list text-primary me-2"></i>Daftar Kategori
                    </h5>
                    <span class="badge bg-primary rounded-pill px-3 py-2">{{ $kategori->count() }} Kategori</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="fw-bold text-secondary ps-4" style="width: 60px;">No</th>
                                    <th class="fw-bold text-secondary">Nama Kategori</th>
                                    <th class="fw-bold text-secondary">Keterangan</th>
                                    <th class="fw-bold text-secondary text-center" style="width: 150px;">Jumlah Aspirasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kategori as $item)
                                <tr class="border-bottom" style="transition: background-color 0.2s;">
                                    <td class="ps-4 fw-semibold text-secondary">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="icon-box-sm bg-primary bg-opacity-10 text-primary rounded-2 d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                                <i class="fas fa-tag small"></i>
                                            </div>
                                            <span class="fw-bold text-dark">{{ $item->nama_kategori }}</span>
                                        </div>
                                    </td>
                                    <td class="text-secondary">{{ $item->keterangan ?? '-' }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2">
                                            <i class="fas fa-inbox me-1"></i>{{ $item->aspirasi_count ?? 0 }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-secondary">
                                        <div class="py-4">
                                            <i class="fas fa-inbox fa-3x mb-3 text-muted opacity-25"></i>
                                            <h5>Belum ada kategori</h5>
                                            <p class="small text-muted mb-0">Silakan tambah kategori baru menggunakan form di atas.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .input-group-text {
        background-color: #f1f5f9 !important;
        border-color: #e2e8f0;
    }
    
    .form-control:focus {
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        background-color: #fff !important;
    }
    
    .table tbody tr:hover {
        background-color: #f8fafc !important;
    }
    
    .btn-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
    }
    
    .icon-box-sm {
        transition: transform 0.3s ease;
    }
    
    tr:hover .icon-box-sm {
        transform: scale(1.1);
    }
    
    .badge {
        font-weight: 600;
    }
    
    .rounded-4 {
        border-radius: 1rem !important;
    }
</style>

@push('scripts')
<script>
    // Animation on load
    document.addEventListener('DOMContentLoaded', function() {
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach((row, index) => {
            row.style.opacity = '0';
            row.style.transform = 'translateY(10px)';
            setTimeout(() => {
                row.style.transition = 'all 0.3s ease';
                row.style.opacity = '1';
                row.style.transform = 'translateY(0)';
            }, index * 50);
        });
    });
</script>
@endpush
@endsection