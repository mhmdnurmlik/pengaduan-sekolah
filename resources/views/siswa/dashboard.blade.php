@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="container py-4">
    <!-- Welcome Section - Silver & Blue -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                <div class="card-body p-4 position-relative" style="background: linear-gradient(135deg, #475569 0%, #64748b 50%, #94a3b8 100%);">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="fw-bold mb-2 text-white">Selamat Datang, {{ Auth::user()->name }}! 👋</h2>
                            <p class="mb-0 opacity-75 text-white">Sampaikan aspirasi atau keluhan Anda dengan mudah dan transparan.</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="{{ route('siswa.form-aspirasi') }}" class="btn btn-light btn-lg rounded-pill px-4 fw-bold shadow-sm">
                                <i class="fas fa-plus-circle me-2" style="color: #3b82f6;"></i>Ajukan Baru
                            </a>
                        </div>
                    </div>
                    <!-- Decorative Icon -->
                    <div class="position-absolute top-0 end-0 mt-n3 me-n3 opacity-25">
                        <i class="fas fa-comments" style="font-size: 120px; color: #60a5fa;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards - Silver Theme -->
    <div class="row g-4 mb-4">
        <!-- Total Aspirasi -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-3">
                                <i class="fas fa-inbox fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-secondary mb-1 small fw-semibold text-uppercase">Total Aspirasi</p>
                            <h3 class="fw-bold mb-0 text-primary">{{ $totalAspirasi }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="icon-box bg-warning bg-opacity-10 text-warning rounded-3">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-secondary mb-1 small fw-semibold text-uppercase">Menunggu</p>
                            <h3 class="fw-bold mb-0 text-warning">{{ $aspirasiPending }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Selesai -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="icon-box bg-success bg-opacity-10 text-success rounded-3">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-secondary mb-1 small fw-semibold text-uppercase">Selesai</p>
                            <h3 class="fw-bold mb-0 text-success">{{ $aspirasiSelesai }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Recent Activity - Silver Cards -->
    <div class="row g-4">
        <!-- Quick Actions -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-bolt text-primary me-2"></i>Aksi Cepat
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-grid gap-3">
                        <a href="{{ route('siswa.form-aspirasi') }}" class="btn btn-primary d-flex align-items-center justify-content-between p-3 rounded-3 border-0 shadow-sm">
                            <span class="fw-semibold"><i class="fas fa-pen me-2"></i>Buat Aspirasi Baru</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                        
                        <a href="{{ route('siswa.histori') }}" class="btn btn-light d-flex align-items-center justify-content-between p-3 rounded-3 border-2" style="border-color: #cbd5e1;">
                            <span class="fw-semibold text-secondary"><i class="fas fa-history me-2"></i>Lihat Histori</span>
                            <i class="fas fa-arrow-right text-secondary"></i>
                        </a>
                    </div>

                    <hr class="my-4" style="border-color: #e2e8f0;">

                    <div class="text-center">
                        <p class="text-muted small mb-2">Butuh bantuan?</p>
                        <a href="#" class="text-decoration-none fw-semibold" style="color: #3b82f6;">
                            <i class="fas fa-question-circle me-1"></i>Panduan Penggunaan
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Overview -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-chart-pie text-info me-2"></i>Ringkasan Status
                    </h5>
                    <a href="{{ route('siswa.histori') }}" class="btn btn-sm btn-light rounded-pill text-primary fw-semibold border" style="border-color: #cbd5e1;">Lihat Semua</a>
                </div>
                <div class="card-body p-4">
                    <div class="row text-center">
                        <div class="col-md-3 col-6 mb-4">
                            <div class="status-ring bg-secondary bg-opacity-10 text-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px;">
                                <i class="fas fa-folder-open fa-2x"></i>
                            </div>
                            <p class="mt-2 mb-0 fw-semibold text-secondary">Total</p>
                            <h4 class="fw-bold text-secondary">{{ $totalAspirasi }}</h4>
                        </div>
                        
                        <div class="col-md-3 col-6 mb-4">
                            <div class="status-ring bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px;">
                                <i class="fas fa-hourglass-half fa-2x"></i>
                            </div>
                            <p class="mt-2 mb-0 fw-semibold text-warning">Pending</p>
                            <h4 class="fw-bold">{{ $aspirasiPending }}</h4>
                        </div>
                        
                        <div class="col-md-3 col-6 mb-4">
                            <div class="status-ring bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px;">
                                <i class="fas fa-spinner fa-2x"></i>
                            </div>
                            <p class="mt-2 mb-0 fw-semibold text-info">Proses</p>
                            <h4 class="fw-bold">0</h4>
                        </div>
                        
                        <div class="col-md-3 col-6 mb-4">
                            <div class="status-ring bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px;">
                                <i class="fas fa-check-double fa-2x"></i>
                            </div>
                            <p class="mt-2 mb-0 fw-semibold text-success">Selesai</p>
                            <h4 class="fw-bold">{{ $aspirasiSelesai }}</h4>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mt-3">
                        <p class="small text-secondary mb-2">Progress Penyelesaian</p>
                        <div class="progress rounded-pill" style="height: 10px; background-color: #e2e8f0;">
                            @php
                                $percentage = $totalAspirasi > 0 ? ($aspirasiSelesai / $totalAspirasi) * 100 : 0;
                            @endphp
                            <div class="progress-bar bg-primary rounded-pill" role="progressbar" style="width: {{ $percentage }}%; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="small text-secondary mt-1 text-end">{{ round($percentage) }}% terselesaikan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .icon-box {
        width: 60px;
        height: 60px;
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
    
    /* Custom text colors to match silver theme */
    .text-secondary {
        color: #64748b !important;
    }
</style>

@push('scripts')
<script>
    // Simple animation for cards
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