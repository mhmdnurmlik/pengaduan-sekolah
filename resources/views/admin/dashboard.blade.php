@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container py-4">
    <!-- Welcome Section - Silver & Blue -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                <div class="card-body p-4 position-relative" style="background: linear-gradient(135deg, #475569 0%, #64748b 50%, #94a3b8 100%);">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="fw-bold mb-2 text-white">Dashboard Admin 👋</h2>
                            <p class="mb-0 opacity-75 text-white">Selamat datang kembali, {{ Auth::user()->name }}. Kelola aspirasi dan monitor perkembangan sistem.</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <span class="badge bg-primary px-3 py-2 rounded-pill fs-6">
                                <i class="fas fa-user-shield me-1"></i> Administrator
                            </span>
                        </div>
                    </div>
                    <!-- Decorative Icon -->
                    <div class="position-absolute top-0 end-0 mt-n3 me-n3 opacity-25">
                        <i class="fas fa-chart-line" style="font-size: 120px; color: #60a5fa;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards - 4 Columns -->
    <div class="row g-4 mb-4">
        <!-- Total Aspirasi -->
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-3">
                                <i class="fas fa-inbox fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3 text-end">
                            <p class="text-secondary mb-1 small fw-semibold text-uppercase">Total Aspirasi</p>
                            <h3 class="fw-bold mb-0 text-primary">{{ $totalAspirasi }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending -->
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="icon-box bg-warning bg-opacity-10 text-warning rounded-3">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3 text-end">
                            <p class="text-secondary mb-1 small fw-semibold text-uppercase">Pending</p>
                            <h3 class="fw-bold mb-0 text-warning">{{ $aspirasiPending }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Proses -->
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="icon-box bg-info bg-opacity-10 text-info rounded-3">
                                <i class="fas fa-spinner fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3 text-end">
                            <p class="text-secondary mb-1 small fw-semibold text-uppercase">Diproses</p>
                            <h3 class="fw-bold mb-0 text-info">{{ $aspirasiProses }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Selesai -->
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="icon-box bg-success bg-opacity-10 text-success rounded-3">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3 text-end">
                            <p class="text-secondary mb-1 small fw-semibold text-uppercase">Selesai</p>
                            <h3 class="fw-bold mb-0 text-success">{{ $aspirasiSelesai }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Management -->
    <div class="row g-4">
        <!-- Quick Actions -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-bolt text-primary me-2"></i>Menu Cepat
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-grid gap-3">
                        <a href="{{ route('admin.list-aspirasi') }}" class="btn btn-primary d-flex align-items-center justify-content-between p-3 rounded-3 border-0 shadow-sm">
                            <span class="fw-semibold"><i class="fas fa-list-alt me-2"></i>Kelola Aspirasi</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                        
                        <a href="{{ route('admin.kategori.index') }}" class="btn btn-light d-flex align-items-center justify-content-between p-3 rounded-3 border">
                            <span class="fw-semibold text-secondary"><i class="fas fa-tags me-2"></i>Kelola Kategori</span>
                            <i class="fas fa-arrow-right text-secondary"></i>
                        </a>
                        
                        <a href="{{ route('admin.laporan') }}" class="btn btn-light d-flex align-items-center justify-content-between p-3 rounded-3 border">
                            <span class="fw-semibold text-secondary"><i class="fas fa-chart-bar me-2"></i>Lihat Laporan</span>
                            <i class="fas fa-arrow-right text-secondary"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Overview -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-chart-pie text-info me-2"></i>Ringkasan Sistem
                    </h5>
                    <span class="badge bg-success rounded-pill">Online</span>
                </div>
                <div class="card-body p-4">
                    <div class="row text-center mb-4">
                        <div class="col-md-3 col-6 mb-3">
                            <div class="status-ring bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 70px; height: 70px;">
                                <i class="fas fa-users fa-lg"></i>
                            </div>
                            <p class="mt-2 mb-0 fw-semibold text-secondary small">Total Users</p>
                            <h5 class="fw-bold text-primary">-</h5>
                        </div>
                        
                        <div class="col-md-3 col-6 mb-3">
                            <div class="status-ring bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 70px; height: 70px;">
                                <i class="fas fa-exclamation-triangle fa-lg"></i>
                            </div>
                            <p class="mt-2 mb-0 fw-semibold text-secondary small">Need Action</p>
                            <h5 class="fw-bold text-warning">{{ $aspirasiPending }}</h5>
                        </div>
                        
                        <div class="col-md-3 col-6 mb-3">
                            <div class="status-ring bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 70px; height: 70px;">
                                <i class="fas fa-tasks fa-lg"></i>
                            </div>
                            <p class="mt-2 mb-0 fw-semibold text-secondary small">In Progress</p>
                            <h5 class="fw-bold text-info">{{ $aspirasiProses }}</h5>
                        </div>
                        
                        <div class="col-md-3 col-6 mb-3">
                            <div class="status-ring bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 70px; height: 70px;">
                                <i class="fas fa-check-double fa-lg"></i>
                            </div>
                            <p class="mt-2 mb-0 fw-semibold text-secondary small">Resolved</p>
                            <h5 class="fw-bold text-success">{{ $aspirasiSelesai }}</h5>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mt-2">
                        <div class="d-flex justify-content-between mb-2">
                            <small class="text-secondary fw-semibold">Progress Penyelesaian</small>
                            <small class="text-primary fw-bold">
                                @php
                                    $percentage = $totalAspirasi > 0 ? ($aspirasiSelesai / $totalAspirasi) * 100 : 0;
                                @endphp
                                {{ round($percentage) }}%
                            </small>
                        </div>
                        <div class="progress rounded-pill" style="height: 8px; background-color: #e2e8f0;">
                            <div class="progress-bar rounded-pill" role="progressbar" 
                                 style="width: {{ $percentage }}%; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);" 
                                 aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .icon-box {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s ease;
        background-color: rgba(59, 130, 246, 0.1);
    }
    
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-left: 4px solid transparent !important;
    }
    
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
        border-left-color: #3b82f6 !important;
    }
    
    .hover-lift:hover .icon-box {
        transform: scale(1.1);
        background-color: rgba(59, 130, 246, 0.2);
    }
    
    .status-ring {
        transition: transform 0.3s ease;
        background-color: rgba(241, 245, 249, 0.5);
    }
    
    .status-ring:hover {
        transform: scale(1.1);
    }
    
    .btn {
        transition: all 0.3s ease;
    }
    
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .rounded-4 {
        border-radius: 1rem !important;
    }
    
    .card-header {
        background: transparent;
        border-bottom: 2px solid #f1f5f9;
        padding: 1.5rem;
        font-weight: 700;
        font-size: 1.1rem;
        color: #475569;
    }
</style>

@push('scripts')
<script>
    // Animation on load
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.hover-lift, .card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'all 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>
@endpush
@endsection