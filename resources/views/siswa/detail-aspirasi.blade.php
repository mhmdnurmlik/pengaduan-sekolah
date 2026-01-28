@extends('layouts.app')

@section('title', 'Detail Aspirasi')

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('siswa.dashboard') }}" class="text-decoration-none text-secondary">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('siswa.histori') }}" class="text-decoration-none text-secondary">Histori</a></li>
            <li class="breadcrumb-item active fw-bold text-primary" aria-current="page">Detail #{{ $aspirasi->id_aspirasi }}</li>
        </ol>
    </nav>

    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                <div class="card-body p-4 position-relative" style="background: linear-gradient(135deg, #475569 0%, #64748b 50%, #94a3b8 100%);">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <span class="badge bg-white text-secondary mb-2 rounded-pill px-3">
                                <i class="fas fa-hashtag me-1"></i>{{ $aspirasi->id_aspirasi }}
                            </span>
                            <h2 class="fw-bold mb-2 text-white">{{ $aspirasi->judul }}</h2>
                            <p class="mb-0 opacity-75 text-white">
                                <i class="fas fa-calendar me-1"></i> {{ $aspirasi->tanggal->format('d F Y, H:i') }} | 
                                <i class="fas fa-tag me-1"></i> {{ $aspirasi->kategori->nama_kategori ?? 'Umum' }}
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            @if($aspirasi->status == 'pending')
                                <span class="badge bg-warning text-dark rounded-pill px-4 py-2 fs-6">
                                    <i class="fas fa-clock me-1"></i>MENUNGGU
                                </span>
                            @elseif($aspirasi->status == 'proses')
                                <span class="badge bg-info text-white rounded-pill px-4 py-2 fs-6">
                                    <i class="fas fa-spinner me-1"></i>DIPROSES
                                </span>
                            @elseif($aspirasi->status == 'selesai')
                                <span class="badge bg-success text-white rounded-pill px-4 py-2 fs-6">
                                    <i class="fas fa-check-circle me-1"></i>SELESAI
                                </span>
                            @elseif($aspirasi->status == 'ditolak')
                                <span class="badge bg-danger text-white rounded-pill px-4 py-2 fs-6">
                                    <i class="fas fa-times-circle me-1"></i>DITOLAK
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Column - Detail Aspirasi -->
        <div class="col-lg-8">
            <!-- Isi Aspirasi -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-align-left text-primary me-2"></i>Isi Aspirasi
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="p-4 bg-light rounded-3">
                        <p class="mb-0 text-dark" style="line-height: 1.8; white-space: pre-wrap;">{{ $aspirasi->isi_aspirasi }}</p>
                    </div>
                </div>
            </div>

            <!-- Umpan Balik Admin -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-reply text-info me-2"></i>Tanggapan Admin
                    </h5>
                </div>
                <div class="card-body p-4">
                    @forelse($aspirasi->umpanBalik as $fb)
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                <i class="fas fa-user-shield"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="card bg-light border-0 rounded-3">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="fw-bold mb-0 text-primary">{{ $fb->admin->name ?? 'Admin' }}</h6>
                                        <small class="text-muted">{{ $fb->tanggal_balas->format('d M Y, H:i') }}</small>
                                    </div>
                                    <p class="mb-0 text-dark">{{ $fb->isi_umpan_balik }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5 text-secondary">
                        <i class="fas fa-comments fa-3x mb-3 opacity-25"></i>
                        <p class="mb-0">Belum ada tanggapan dari admin.</p>
                        <small class="text-muted">Silakan tunggu admin merespons aspirasi Anda.</small>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Column - Info & Status -->
        <div class="col-lg-4">
            <!-- Info Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-info-circle text-primary me-2"></i>Informasi
                    </h5>
                </div>
                <div class="card-body p-4">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 pb-3 border-bottom">
                            <small class="text-muted d-block mb-1">Nomor Aspirasi</small>
                            <strong class="text-dark fs-5">#{{ $aspirasi->id_aspirasi }}</strong>
                        </li>
                        <li class="mb-3 pb-3 border-bottom">
                            <small class="text-muted d-block mb-1">Kategori</small>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2">
                                <i class="fas fa-tag me-1"></i>{{ $aspirasi->kategori->nama_kategori ?? 'Umum' }}
                            </span>
                        </li>
                        <li class="mb-3 pb-3 border-bottom">
                            <small class="text-muted d-block mb-1">Tanggal Pengajuan</small>
                            <strong class="text-dark">{{ $aspirasi->tanggal->format('d F Y') }}</strong><br>
                            <small class="text-muted">{{ $aspirasi->tanggal->format('H:i') }} WIB</small>
                        </li>
                        <li>
                            <small class="text-muted d-block mb-1">Status Saat Ini</small>
                            @if($aspirasi->status == 'pending')
                                <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Menunggu Respon</span>
                            @elseif($aspirasi->status == 'proses')
                                <span class="badge bg-info text-white rounded-pill px-3 py-2">Sedang Diproses</span>
                            @elseif($aspirasi->status == 'selesai')
                                <span class="badge bg-success text-white rounded-pill px-3 py-2">Selesai</span>
                            @elseif($aspirasi->status == 'ditolak')
                                <span class="badge bg-danger text-white rounded-pill px-3 py-2">Ditolak</span>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Timeline Status -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-history text-secondary me-2"></i>Histori Status
                    </h5>
                </div>
                <div class="card-body p-4">
                    @if($aspirasi->historiStatus->count() > 0)
                    <div class="timeline">
                        @foreach($aspirasi->historiStatus as $histori)
                        <div class="d-flex mb-3 pb-3 border-bottom border-light">
                            <div class="flex-shrink-0">
                                <div class="icon-box-sm bg-secondary bg-opacity-10 text-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fas fa-exchange-alt small"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="fw-bold mb-1 text-dark">Status: <span class="text-primary">{{ ucfirst($histori->status) }}</span></h6>
                                <small class="text-muted">{{ $histori->tanggal_update->format('d F Y, H:i') }}</small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-4 text-secondary">
                        <i class="fas fa-history fa-2x mb-2 opacity-25"></i>
                        <p class="mb-0 small">Belum ada histori perubahan</p>
                    </div>
                    @endif
                    
                    <div class="mt-3 pt-3 border-top">
                        <a href="{{ route('siswa.histori') }}" class="btn btn-light w-100 rounded-pill fw-semibold text-secondary border">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Histori
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .breadcrumb {
        background: transparent;
        padding: 0;
    }
    
    .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
        color: #94a3b8;
        font-weight: bold;
    }
    
    .icon-box {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .card {
        border-radius: 1rem !important;
    }
    
    .icon-box-sm {
        transition: transform 0.3s ease;
    }
    
    .timeline-item:hover .icon-box-sm {
        transform: scale(1.1);
    }
</style>
@endsection