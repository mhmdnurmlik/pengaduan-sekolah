@extends('layouts.app')

@section('title', 'Detail Aspirasi')

@section('content')
<div class="container py-4">
    <!-- Navigation Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-secondary">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.list-aspirasi') }}" class="text-decoration-none text-secondary">Kelola Aspirasi</a></li>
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
                                <i class="fas fa-user me-1"></i> {{ $aspirasi->user->name ?? 'Unknown' }} | 
                                <i class="fas fa-calendar me-1"></i> {{ $aspirasi->tanggal->format('d F Y, H:i') }}
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <div class="mb-2">
                                @if($aspirasi->status == 'pending')
                                    <span class="badge bg-warning text-dark rounded-pill px-4 py-2 fs-6">
                                        <i class="fas fa-clock me-1"></i>PENDING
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
                            <a href="{{ route('admin.list-aspirasi') }}" class="btn btn-light btn-sm rounded-pill px-3">
                                <i class="fas fa-arrow-left me-1"></i>Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Column - Detail Info -->
        <div class="col-lg-8">
            <!-- Content Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-align-left text-primary me-2"></i>Isi Aspirasi
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="p-3 bg-light rounded-3">
                        <p class="mb-0 text-dark" style="line-height: 1.8; white-space: pre-wrap;">{{ $aspirasi->isi_aspirasi }}</p>
                    </div>
                </div>
            </div>

            <!-- Umpan Balik Section -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-reply text-info me-2"></i>Umpan Balik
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
                    <div class="text-center py-4 text-secondary">
                        <i class="fas fa-comment-slash fa-2x mb-2 opacity-25"></i>
                        <p class="mb-0">Belum ada umpan balik</p>
                    </div>
                    @endforelse

                    <!-- Form Umpan Balik -->
                    <hr class="my-4">
                    <form action="{{ route('admin.store-umpan-balik', $aspirasi->id_aspirasi) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-secondary fw-semibold">Tambah Umpan Balik</label>
                            <textarea name="isi_umpan_balik" class="form-control bg-light border-0" rows="3" placeholder="Tulis balasan Anda di sini..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="fas fa-paper-plane me-1"></i>Kirim Balasan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Column - Info & Actions -->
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
                            <small class="text-muted d-block mb-1">Kategori</small>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2">
                                <i class="fas fa-tag me-1"></i>{{ $aspirasi->kategori->nama_kategori ?? 'Umum' }}
                            </span>
                        </li>
                        <li class="mb-3 pb-3 border-bottom">
                            <small class="text-muted d-block mb-1">Pelapor</small>
                            <strong class="text-dark">{{ $aspirasi->user->name ?? 'Unknown' }}</strong><br>
                            <small class="text-muted">{{ $aspirasi->user->email ?? '-' }}</small>
                        </li>
                        <li class="mb-3 pb-3 border-bottom">
                            <small class="text-muted d-block mb-1">Tanggal Pengajuan</small>
                            <strong class="text-dark">{{ $aspirasi->tanggal->format('d F Y') }}</strong><br>
                            <small class="text-muted">{{ $aspirasi->tanggal->format('H:i') }} WIB</small>
                        </li>
                        <li>
                            <small class="text-muted d-block mb-1">Status Saat Ini</small>
                            @if($aspirasi->status == 'pending')
                                <span class="badge bg-warning text-dark rounded-pill">Menunggu</span>
                            @elseif($aspirasi->status == 'proses')
                                <span class="badge bg-info text-white rounded-pill">Sedang Diproses</span>
                            @elseif($aspirasi->status == 'selesai')
                                <span class="badge bg-success text-white rounded-pill">Selesai</span>
                            @elseif($aspirasi->status == 'ditolak')
                                <span class="badge bg-danger text-white rounded-pill">Ditolak</span>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Update Status Card -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-edit text-success me-2"></i>Update Status
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.update-status', $aspirasi->id_aspirasi) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-secondary fw-semibold">Ubah Status</label>
                            <select name="status" class="form-select bg-light border-0" required>
                                <option value="pending" {{ $aspirasi->status == 'pending' ? 'selected' : '' }}>🟡 Pending - Menunggu</option>
                                <option value="proses" {{ $aspirasi->status == 'proses' ? 'selected' : '' }}>🔵 Proses - Sedang Ditangani</option>
                                <option value="selesai" {{ $aspirasi->status == 'selesai' ? 'selected' : '' }}>🟢 Selesai - Sudah Direspons</option>
                                <option value="ditolak" {{ $aspirasi->status == 'ditolak' ? 'selected' : '' }}>🔴 Ditolak - Tidak Ditindaklanjuti</option>
                            </select>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success rounded-pill">
                                <i class="fas fa-save me-1"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Histori Status -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold mb-0 text-secondary">
                        <i class="fas fa-history text-secondary me-2"></i>Histori Perubahan Status
                    </h5>
                </div>
                <div class="card-body p-4">
                    @if($aspirasi->historiStatus->count() > 0)
                    <div class="timeline">
                        @foreach($aspirasi->historiStatus as $histori)
                        <div class="d-flex mb-3 pb-3 border-bottom border-light">
                            <div class="flex-shrink-0">
                                <div class="icon-box-sm bg-secondary bg-opacity-10 text-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fas fa-exchange-alt"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="fw-bold mb-1 text-dark">Status diubah menjadi <span class="text-primary">{{ ucfirst($histori->status) }}</span></h6>
                                <small class="text-muted">{{ $histori->tanggal_update->format('d F Y, H:i') }}</small>
                                @if($histori->keterangan)
                                <p class="mb-0 small text-secondary mt-1">{{ $histori->keterangan }}</p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-4 text-secondary">
                        <i class="fas fa-history fa-2x mb-2 opacity-25"></i>
                        <p class="mb-0">Belum ada histori perubahan</p>
                    </div>
                    @endif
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
    
    .timeline {
        position: relative;
    }
    
    .icon-box-sm {
        transition: transform 0.3s ease;
    }
    
    .timeline-item:hover .icon-box-sm {
        transform: scale(1.1);
    }
    
    .card {
        transition: transform 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
    }
    
    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        background-color: #fff !important;
    }
    
    .btn-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border: none;
    }
    
    pre {
        white-space: pre-wrap;
        word-wrap: break-word;
        font-family: inherit;
    }
</style>
@endsection