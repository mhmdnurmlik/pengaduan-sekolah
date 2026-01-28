@extends('layouts.app')

@section('title', 'Laporan Statistik')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section - Silver & Blue -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                <div class="card-body p-4 position-relative" style="background: linear-gradient(135deg, #475569 0%, #64748b 50%, #94a3b8 100%);">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="fw-bold mb-2 text-white"><i class="fas fa-chart-bar me-2"></i>Laporan Statistik</h2>
                            <p class="mb-0 opacity-75 text-white">Analisis data dan statistik aspirasi masuk.</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-lg rounded-pill px-4 fw-bold shadow-sm">
                                <i class="fas fa-arrow-left me-2" style="color: #64748b;"></i>Kembali
                            </a>
                            <button class="btn btn-primary btn-lg rounded-pill px-4 fw-bold shadow-sm ms-2" onclick="window.print()">
                                <i class="fas fa-print me-2"></i>Cetak
                            </button>
                        </div>
                    </div>
                    <div class="position-absolute top-0 end-0 mt-n3 me-n3 opacity-25">
                        <i class="fas fa-chart-pie" style="font-size: 120px; color: #60a5fa;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Periode -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <form method="GET" action="{{ route('admin.laporan') }}">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label text-secondary fw-semibold small text-uppercase">Tanggal Mulai</label>
                                <input type="date" name="start_date" class="form-control bg-light border-0" value="{{ request('start_date') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-secondary fw-semibold small text-uppercase">Tanggal Selesai</label>
                                <input type="date" name="end_date" class="form-control bg-light border-0" value="{{ request('end_date') }}">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100 rounded-3 fw-semibold">
                                    <i class="fas fa-filter me-1"></i>Tampilkan
                                </button>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <span class="text-secondary small">Periode: <strong class="text-primary">{{ request('start_date') ?? 'Semua' }}</strong> s/d <strong class="text-primary">{{ request('end_date') ?? 'Semua' }}</strong></span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Total -->
        <div class="col-md-2 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift text-center">
                <div class="card-body p-4">
                    <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-inbox fa-2x"></i>
                    </div>
                    <h3 class="fw-bold mb-1 text-primary">{{ $stats['total'] ?? 0 }}</h3>
                    <p class="text-secondary mb-0 small fw-semibold text-uppercase">Total</p>
                </div>
            </div>
        </div>

        <!-- Pending -->
        <div class="col-md-2 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift text-center">
                <div class="card-body p-4">
                    <div class="icon-box bg-warning bg-opacity-10 text-warning rounded-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                    <h3 class="fw-bold mb-1 text-warning">{{ $stats['pending'] ?? 0 }}</h3>
                    <p class="text-secondary mb-0 small fw-semibold text-uppercase">Pending</p>
                </div>
            </div>
        </div>

        <!-- Proses -->
        <div class="col-md-2 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift text-center">
                <div class="card-body p-4">
                    <div class="icon-box bg-info bg-opacity-10 text-info rounded-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-spinner fa-2x"></i>
                    </div>
                    <h3 class="fw-bold mb-1 text-info">{{ $stats['proses'] ?? 0 }}</h3>
                    <p class="text-secondary mb-0 small fw-semibold text-uppercase">Proses</p>
                </div>
            </div>
        </div>

        <!-- Selesai -->
        <div class="col-md-2 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift text-center">
                <div class="card-body p-4">
                    <div class="icon-box bg-success bg-opacity-10 text-success rounded-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                    <h3 class="fw-bold mb-1 text-success">{{ $stats['selesai'] ?? 0 }}</h3>
                    <p class="text-secondary mb-0 small fw-semibold text-uppercase">Selesai</p>
                </div>
            </div>
        </div>

        <!-- Ditolak -->
        <div class="col-md-2 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift text-center">
                <div class="card-body p-4">
                    <div class="icon-box bg-danger bg-opacity-10 text-danger rounded-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-times-circle fa-2x"></i>
                    </div>
                    <h3 class="fw-bold mb-1 text-danger">{{ $stats['ditolak'] ?? 0 }}</h3>
                    <p class="text-secondary mb-0 small fw-semibold text-uppercase">Ditolak</p>
                </div>
            </div>
        </div>

        <!-- Persentase Selesai -->
        <div class="col-md-2 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift text-center">
                <div class="card-body p-4">
                    <div class="icon-box bg-secondary bg-opacity-10 text-secondary rounded-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-percentage fa-2x"></i>
                    </div>
                    @php
                        $percentage = ($stats['total'] ?? 0) > 0 ? round(($stats['selesai'] / $stats['total']) * 100) : 0;
                    @endphp
                    <h3 class="fw-bold mb-1 text-secondary">{{ $percentage }}%</h3>
                    <p class="text-secondary mb-0 small fw-semibold text-uppercase">Selesai</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Overview -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-tasks text-primary me-2"></i>Progress Penyelesaian
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="progress rounded-pill mb-3" style="height: 25px; background-color: #e2e8f0;">
                        @php
                            $pendingPct = ($stats['total'] ?? 0) > 0 ? ($stats['pending'] / $stats['total']) * 100 : 0;
                            $prosesPct = ($stats['total'] ?? 0) > 0 ? ($stats['proses'] / $stats['total']) * 100 : 0;
                            $selesaiPct = ($stats['total'] ?? 0) > 0 ? ($stats['selesai'] / $stats['total']) * 100 : 0;
                            $ditolakPct = ($stats['total'] ?? 0) > 0 ? ($stats['ditolak'] / $stats['total']) * 100 : 0;
                        @endphp
                        <div class="progress-bar bg-warning rounded-start" role="progressbar" style="width: {{ $pendingPct }}%" title="Pending: {{ $stats['pending'] }}"></div>
                        <div class="progress-bar bg-info" role="progressbar" style="width: {{ $prosesPct }}%" title="Proses: {{ $stats['proses'] }}"></div>
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $selesaiPct }}%" title="Selesai: {{ $stats['selesai'] }}"></div>
                        <div class="progress-bar bg-danger rounded-end" role="progressbar" style="width: {{ $ditolakPct }}%" title="Ditolak: {{ $stats['ditolak'] }}"></div>
                    </div>
                    <div class="row text-center">
                        <div class="col">
                            <span class="badge bg-warning rounded-pill me-1">&nbsp;</span>
                            <small class="text-secondary">Pending ({{ round($pendingPct) }}%)</small>
                        </div>
                        <div class="col">
                            <span class="badge bg-info rounded-pill me-1">&nbsp;</span>
                            <small class="text-secondary">Proses ({{ round($prosesPct) }}%)</small>
                        </div>
                        <div class="col">
                            <span class="badge bg-success rounded-pill me-1">&nbsp;</span>
                            <small class="text-secondary">Selesai ({{ round($selesaiPct) }}%)</small>
                        </div>
                        <div class="col">
                            <span class="badge bg-danger rounded-pill me-1">&nbsp;</span>
                            <small class="text-secondary">Ditolak ({{ round($ditolakPct) }}%)</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Tables Row -->
    <div class="row g-4">
        <!-- Kategori Stats -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-tags text-info me-2"></i>Statistik per Kategori
                    </h5>
                </div>
                <div class="card-body p-4">
                    @if(isset($kategoriStats) && $kategoriStats->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="fw-bold text-secondary">Kategori</th>
                                    <th class="fw-bold text-secondary text-center">Jumlah</th>
                                    <th class="fw-bold text-secondary text-end">Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kategoriStats as $id => $count)
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">
                                            <i class="fas fa-tag me-1"></i>{{ $kategoriList[$id]->nama_kategori ?? 'Kategori '.$id }}
                                        </span>
                                    </td>
                                    <td class="text-center fw-bold">{{ $count }}</td>
                                    <td class="text-end">
                                        @php $catPct = ($stats['total'] ?? 0) > 0 ? round(($count / $stats['total']) * 100) : 0; @endphp
                                        <div class="d-flex align-items-center justify-content-end">
                                            <div class="progress flex-grow-1 me-2" style="height: 6px; width: 100px; background-color: #e2e8f0;">
                                                <div class="progress-bar bg-primary rounded-pill" style="width: {{ $catPct }}%"></div>
                                            </div>
                                            <span class="small text-secondary">{{ $catPct }}%</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5 text-secondary">
                        <i class="fas fa-chart-pie fa-3x mb-3 opacity-25"></i>
                        <p>Data kategori tidak tersedia</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Summary -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-history text-success me-2"></i>Ringkasan Cepat
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block mb-1">Efisiensi Penanganan</small>
                                <h4 class="fw-bold text-success mb-0">{{ $percentage }}%</h4>
                                <small class="text-success"><i class="fas fa-arrow-up me-1"></i>Aspirasi terselesaikan</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block mb-1">Perlu Perhatian</small>
                                <h4 class="fw-bold text-warning mb-0">{{ ($stats['pending'] ?? 0) + ($stats['proses'] ?? 0) }}</h4>
                                <small class="text-warning"><i class="fas fa-exclamation-triangle me-1"></i>Belum selesai</small>
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <div class="p-3 bg-primary bg-opacity-10 rounded-3 border border-primary border-opacity-25">
                                <h6 class="fw-bold text-primary mb-2"><i class="fas fa-lightbulb me-2"></i>Kesimpulan</h6>
                                <p class="mb-0 text-dark small">
                                    Dari total <strong>{{ $stats['total'] ?? 0 }}</strong> aspirasi, 
                                    <strong class="text-success">{{ $stats['selesai'] ?? 0 }}</strong> telah berhasil diselesaikan. 
                                    Terdapat <strong class="text-warning">{{ $stats['pending'] ?? 0 }}</strong> aspirasi yang masih menunggu penanganan.
                                </p>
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
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s ease;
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
    }
    
    .progress-bar {
        transition: width 1s ease-in-out;
    }
    
    .form-control:focus {
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        background-color: #fff !important;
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
    
    @media print {
        .btn, form, .progress { display: none !important; }
        .card { border: 1px solid #ddd !important; }
    }
</style>

@push('scripts')
<script>
    // Animation on load
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.hover-lift');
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