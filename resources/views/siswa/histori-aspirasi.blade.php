@extends('layouts.app')

@section('title', 'Histori Aspirasi Saya')

@section('content')
<div class="container py-4">
    <!-- Header Section - Silver & Blue -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden position-relative mb-4">
                <div class="card-body p-4 position-relative" style="background: linear-gradient(135deg, #475569 0%, #64748b 50%, #94a3b8 100%);">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="fw-bold mb-2 text-white"><i class="fas fa-history me-2"></i>Histori Aspirasi Saya</h2>
                            <p class="mb-0 opacity-75 text-white">Lihat status dan perkembangan aspirasi yang telah Anda ajukan.</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="{{ route('siswa.dashboard') }}" class="btn btn-light btn-lg rounded-pill px-4 fw-bold shadow-sm">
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

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show animate-fade-in rounded-4 border-0" role="alert" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); color: #065f46;">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Content Card -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-list text-primary me-2"></i>Daftar Aspirasi
                    </h5>
                    @if($aspirasi->isNotEmpty())
                        <span class="badge bg-primary rounded-pill px-3 py-2">{{ $aspirasi->count() }} Aspirasi</span>
                    @endif
                </div>

                <div class="card-body p-0">
                    @if($aspirasi->isEmpty())
                        <!-- Empty State -->
                        <div class="text-center py-5 mb-0">
                            <div class="icon-box bg-secondary bg-opacity-10 text-secondary rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                <i class="fas fa-inbox fa-3x"></i>
                            </div>
                            <h5 class="text-secondary fw-bold">Belum Ada Aspirasi</h5>
                            <p class="text-muted mb-4">Anda belum mengajukan aspirasi apapun.</p>
                            <a href="{{ route('siswa.form-aspirasi') }}" class="btn btn-primary btn-lg rounded-pill px-4 shadow-sm" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border: none;">
                                <i class="fas fa-plus-circle me-2"></i>Ajukan Aspirasi Baru
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="fw-bold text-secondary ps-4" style="width: 60px;">No</th>
                                        <th class="fw-bold text-secondary">Tanggal</th>
                                        <th class="fw-bold text-secondary">Judul Aspirasi</th>
                                        <th class="fw-bold text-secondary">Kategori</th>
                                        <th class="fw-bold text-secondary text-center" style="width: 140px;">Status</th>
                                        <th class="fw-bold text-secondary text-center pe-4" style="width: 100px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($aspirasi as $item)
                                    <tr class="border-bottom" style="transition: background-color 0.2s;">
                                        <td class="ps-4 fw-semibold text-secondary">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="text-secondary">
                                                <i class="far fa-calendar-alt me-1 text-muted"></i>
                                                {{ $item->tanggal->format('d M Y') }}
                                            </div>
                                            <small class="text-muted">{{ $item->tanggal->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            <h6 class="mb-0 fw-bold text-dark">{{ Str::limit($item->judul, 50) }}</h6>
                                            <small class="text-muted">{{ Str::limit($item->isi_aspirasi, 40) }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2">
                                                <i class="fas fa-tag me-1 small"></i>{{ $item->kategori->nama_kategori ?? 'Umum' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @if($item->status == 'pending')
                                                <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2 border border-warning-subtle">
                                                    <i class="fas fa-clock me-1"></i>Pending
                                                </span>
                                            @elseif($item->status == 'proses')
                                                <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-2 border border-info-subtle">
                                                    <i class="fas fa-spinner me-1"></i>Proses
                                                </span>
                                            @elseif($item->status == 'selesai')
                                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 border border-success-subtle">
                                                    <i class="fas fa-check-circle me-1"></i>Selesai
                                                </span>
                                            @elseif($item->status == 'ditolak')
                                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2 border border-danger-subtle">
                                                    <i class="fas fa-times-circle me-1"></i>Ditolak
                                                </span>
                                            @else
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center pe-4">
                                            <a href="{{ route('siswa.detail-aspirasi', $item->id_aspirasi) }}" 
                                               class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold" 
                                               data-bs-toggle="tooltip" 
                                               title="Lihat Detail">
                                                <i class="fas fa-eye me-1"></i>Detail
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
                
                @if($aspirasi->isNotEmpty())
                <div class="card-footer bg-white border-top py-3 text-center">
                    <a href="{{ route('siswa.form-aspirasi') }}" class="btn btn-primary rounded-pill px-4 shadow-sm" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border: none;">
                        <i class="fas fa-plus-circle me-2"></i>Ajukan Aspirasi Baru
                    </a>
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
        transition: all 0.3s ease;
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
    
    .icon-box {
        transition: transform 0.3s ease;
    }
    
    .alert {
        border-left: 4px solid #10b981 !important;
    }
    
    .rounded-4 {
        border-radius: 1rem !important;
    }
    
    .form-text {
        font-size: 0.875rem;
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