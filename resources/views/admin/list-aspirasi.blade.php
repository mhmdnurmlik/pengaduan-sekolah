@extends('layouts.app')

@section('title', 'Kelola Aspirasi')

@section('content')
<div class="container py-4">
    <!-- Header Section - Silver & Blue -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden position-relative mb-4">
                <div class="card-body p-4 position-relative" style="background: linear-gradient(135deg, #475569 0%, #64748b 50%, #94a3b8 100%);">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="fw-bold mb-2 text-white"><i class="fas fa-inbox me-2"></i>Kelola Aspirasi</h2>
                            <p class="mb-0 opacity-75 text-white">Monitor dan kelola semua aspirasi yang masuk dari siswa.</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-lg rounded-pill px-4 fw-bold shadow-sm">
                                <i class="fas fa-arrow-left me-2" style="color: #64748b;"></i>Kembali
                            </a>
                        </div>
                    </div>
                    <div class="position-absolute top-0 end-0 mt-n3 me-n3 opacity-25">
                        <i class="fas fa-clipboard-list" style="font-size: 100px; color: #60a5fa;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <form method="GET" action="{{ route('admin.list-aspirasi') }}">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label text-secondary fw-semibold small text-uppercase">Cari Judul</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-secondary">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" name="search" class="form-control border-start-0 bg-light" placeholder="Cari aspirasi..." value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label text-secondary fw-semibold small text-uppercase">Kategori</label>
                                <select name="kategori" class="form-select bg-light">
                                    <option value="">Semua Kategori</option>
                                    @foreach($kategoriList ?? [] as $kat)
                                    <option value="{{ $kat->id_kategori }}" {{ request('kategori') == $kat->id_kategori ? 'selected' : '' }}>
                                        {{ $kat->nama_kategori }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label text-secondary fw-semibold small text-uppercase">Status</label>
                                <select name="status" class="form-select bg-light">
                                    <option value="">Semua Status</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="proses" {{ request('status') == 'proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100 rounded-3 fw-semibold">
                                    <i class="fas fa-filter me-1"></i>Filter
                                </button>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <span class="text-secondary small">Total: <strong class="text-primary fs-5">{{ $aspirasi->total() }}</strong> aspirasi</span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-list text-primary me-2"></i>Data Aspirasi
                    </h5>
                    <div class="dropdown">
                        <button class="btn btn-light btn-sm rounded-pill dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-download me-1"></i> Export
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-3">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-file-excel text-success me-2"></i>Excel</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-file-pdf text-danger me-2"></i>PDF</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="fw-bold text-secondary ps-4" style="width: 80px;">ID</th>
                                    <th class="fw-bold text-secondary">Judul Aspirasi</th>
                                    <th class="fw-bold text-secondary" style="width: 150px;">Kategori</th>
                                    <th class="fw-bold text-secondary text-center" style="width: 120px;">Status</th>
                                    <th class="fw-bold text-secondary" style="width: 150px;">Tanggal</th>
                                    <th class="fw-bold text-secondary text-center" style="width: 100px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($aspirasi as $item)
                                <tr class="border-bottom" style="transition: background-color 0.2s;">
                                    <td class="ps-4 fw-semibold text-secondary">#{{ $item->id_aspirasi }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <div class="icon-box-sm bg-primary bg-opacity-10 text-primary rounded-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                    <i class="fas fa-comment-alt"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-0 fw-bold text-dark">{{ Str::limit($item->judul, 50) }}</h6>
                                                <small class="text-muted">{{ Str::limit($item->isi_aspirasi ?? '', 60) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2">
                                            <i class="fas fa-tag me-1 small"></i>{{ $item->kategori->nama_kategori ?? 'Umum' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if($item->status == 'pending')
                                            <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2">
                                                <i class="fas fa-clock me-1"></i>Pending
                                            </span>
                                        @elseif($item->status == 'proses')
                                            <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-2">
                                                <i class="fas fa-spinner me-1"></i>Proses
                                            </span>
                                        @elseif($item->status == 'selesai')
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                                <i class="fas fa-check-circle me-1"></i>Selesai
                                            </span>
                                        @elseif($item->status == 'ditolak')
                                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2">
                                                <i class="fas fa-times-circle me-1"></i>Ditolak
                                            </span>
                                        @else
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2">
                                                {{ $item->status }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="text-secondary">
                                            <i class="far fa-calendar-alt me-1 text-muted"></i>
                                            {{ $item->tanggal->format('d M Y') }}
                                        </div>
                                        <small class="text-muted">{{ $item->tanggal->format('H:i') }}</small>
                                    </td>
                                    <td class="text-center pe-4">
                                        <a href="{{ route('admin.detail-aspirasi', $item->id_aspirasi) }}" 
                                           class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold shadow-sm" 
                                           data-bs-toggle="tooltip" 
                                           title="Lihat Detail">
                                            <i class="fas fa-eye me-1"></i>Detail
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-secondary">
                                        <div class="py-4">
                                            <i class="fas fa-inbox fa-3x mb-3 text-muted opacity-25"></i>
                                            <h5>Tidak ada data aspirasi</h5>
                                            <p class="small text-muted mb-0">Belum ada aspirasi yang masuk saat ini.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($aspirasi->hasPages())
                <div class="card-footer bg-white border-top py-3">
                    <div class="d-flex justify-content-center mb-0">
                        {{ $aspirasi->links('pagination::bootstrap-5') }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .table tbody tr:hover {
        background-color: #f8fafc !important;
        transform: scale(1.002);
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        z-index: 1;
        position: relative;
    }
    
    .badge {
        font-weight: 600;
        font-size: 0.85rem;
        border: 1px solid transparent;
    }
    
    .badge.bg-warning.bg-opacity-10 {
        border-color: rgba(245, 158, 11, 0.3);
    }
    
    .badge.bg-info.bg-opacity-10 {
        border-color: rgba(59, 130, 246, 0.3);
    }
    
    .badge.bg-success.bg-opacity-10 {
        border-color: rgba(16, 185, 129, 0.3);
    }
    
    .badge.bg-danger.bg-opacity-10 {
        border-color: rgba(239, 68, 68, 0.3);
    }
    
    .btn-primary.btn-sm {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-primary.btn-sm:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(37, 99, 235, 0.3);
    }
    
    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        border-color: #3b82f6;
    }
    
    .input-group-text {
        background-color: #f1f5f9 !important;
        border-color: #e2e8f0;
    }
    
    /* Pagination Styling */
    .pagination {
        margin-bottom: 0;
    }
    
    .page-link {
        border: none;
        color: #64748b;
        font-weight: 600;
        padding: 0.5rem 1rem;
        margin: 0 2px;
        border-radius: 0.5rem;
    }
    
    .page-link:hover {
        background-color: #e2e8f0;
        color: #3b82f6;
    }
    
    .page-item.active .page-link {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border-color: #3b82f6;
    }
    
    .rounded-4 {
        border-radius: 1rem !important;
    }
</style>

@push('scripts')
<script>
    // Enable Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
    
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