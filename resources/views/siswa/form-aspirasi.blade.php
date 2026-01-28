@extends('layouts.app')

@section('title', 'Form Pengajuan Aspirasi')

@section('content')
<div class="container py-4">
    <!-- Header Section - Silver & Blue -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                <div class="card-body p-4 position-relative" style="background: linear-gradient(135deg, #475569 0%, #64748b 50%, #94a3b8 100%);">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="fw-bold mb-2 text-white"><i class="fas fa-paper-plane me-2"></i>Form Pengajuan Aspirasi</h2>
                            <p class="mb-0 opacity-75 text-white">Sampaikan keluhan, saran, atau aspirasi Anda dengan jelas dan lengkap.</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="{{ route('siswa.dashboard') }}" class="btn btn-light btn-lg rounded-pill px-4 fw-bold shadow-sm">
                                <i class="fas fa-arrow-left me-2" style="color: #64748b;"></i>Kembali
                            </a>
                        </div>
                    </div>
                    <div class="position-absolute top-0 end-0 mt-n3 me-n3 opacity-25">
                        <i class="fas fa-paper-plane" style="font-size: 100px; color: #60a5fa;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 hover-lift">
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('siswa.aspirasi.store') }}" class="needs-validation" novalidate>
                        @csrf
                        
                        <!-- Kategori -->
                        <div class="mb-4">
                            <label for="id_kategori" class="form-label fw-bold text-secondary small text-uppercase ls-1">
                                <i class="fas fa-tags text-primary me-2"></i>Kategori Aspirasi
                            </label>
                            <div class="input-group has-validation">
                                <span class="input-group-text bg-light border-end-0 text-secondary">
                                    <i class="fas fa-folder"></i>
                                </span>
                                <select name="id_kategori" id="id_kategori" 
                                        class="form-select form-select-lg bg-light border-start-0 ps-0 @error('id_kategori') is-invalid @enderror" 
                                        required style="border-radius: 0 0.75rem 0.75rem 0;">
                                    <option value="" selected disabled>Pilih Kategori</option>
                                    @foreach($kategori as $item)
                                    <option value="{{ $item->id_kategori }}" {{ old('id_kategori') == $item->id_kategori ? 'selected' : '' }}>
                                        {{ $item->nama_kategori }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('id_kategori')
                                <div class="invalid-feedback d-block mt-2">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Judul -->
                        <div class="mb-4">
                            <label for="judul" class="form-label fw-bold text-secondary small text-uppercase ls-1">
                                <i class="fas fa-heading text-primary me-2"></i>Judul Aspirasi
                            </label>
                            <div class="input-group has-validation">
                                <span class="input-group-text bg-light border-end-0 text-secondary">
                                    <i class="fas fa-pen"></i>
                                </span>
                                <input type="text" name="judul" id="judul" 
                                       class="form-control form-control-lg bg-light border-start-0 ps-0 @error('judul') is-invalid @enderror" 
                                       value="{{ old('judul') }}" 
                                       placeholder="Masukkan judul yang jelas dan singkat"
                                       required maxlength="200"
                                       style="border-radius: 0 0.75rem 0.75rem 0;">
                            </div>
                            @error('judul')
                                <div class="invalid-feedback d-block mt-2">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                            <div class="form-text text-secondary mt-2">
                                <i class="fas fa-info-circle me-1"></i>Maksimal 200 karakter
                            </div>
                        </div>

                        <!-- Isi Aspirasi -->
                        <div class="mb-4">
                            <label for="isi_aspirasi" class="form-label fw-bold text-secondary small text-uppercase ls-1">
                                <i class="fas fa-align-left text-primary me-2"></i>Detail Aspirasi
                            </label>
                            <textarea name="isi_aspirasi" id="isi_aspirasi" 
                                      class="form-control bg-light border-0 @error('isi_aspirasi') is-invalid @enderror" 
                                      rows="6" 
                                      placeholder="Jelaskan aspirasi atau keluhan Anda secara detail..."
                                      required minlength="20" maxlength="1000"
                                      style="border-radius: 0.75rem; resize: none; padding: 1rem;">{{ old('isi_aspirasi') }}</textarea>
                            @error('isi_aspirasi')
                                <div class="invalid-feedback d-block mt-2">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                            <div class="d-flex justify-content-between mt-2">
                                <small class="text-secondary">
                                    <i class="fas fa-info-circle me-1"></i>Minimal 20 karakter
                                </small>
                                <small class="text-secondary" id="charCount">0 / 1000</small>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-3 mt-5">
                            <button type="submit" class="btn btn-primary btn-lg flex-fill rounded-3 fw-bold border-0 shadow-sm">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Aspirasi
                            </button>
                            <a href="{{ route('siswa.dashboard') }}" class="btn btn-light btn-lg rounded-3 fw-bold text-secondary border" style="border-color: #cbd5e1;">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tips Card - Silver Style -->
            <div class="card border-0 shadow-sm rounded-4 mt-4 bg-light">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-secondary mb-3">
                        <i class="fas fa-lightbulb text-warning me-2"></i>Tips Pengisian
                    </h6>
                    <ul class="list-unstyled mb-0 text-secondary small">
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Gunakan bahasa yang sopan dan jelas</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Sertakan detail lokasi atau waktu kejadian</li>
                        <li class="mb-0"><i class="fas fa-check-circle text-success me-2"></i>Pilih kategori yang sesuai untuk respons lebih cepat</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-left: 4px solid transparent;
    }
    
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
        border-left-color: #3b82f6;
    }
    
    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        background-color: #fff !important;
        border-color: #3b82f6;
    }
    
    .input-group:focus-within .input-group-text {
        background-color: #fff !important;
        border-color: #3b82f6;
    }
    
    .input-group:focus-within .form-control,
    .input-group:focus-within .form-select {
        background-color: #fff !important;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border: none;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(37, 99, 235, 0.3);
    }
    
    .btn-light {
        background: rgba(241, 245, 249, 0.9);
        border-color: #cbd5e1;
    }
    
    .btn-light:hover {
        background: #e2e8f0;
        border-color: #94a3b8;
    }
    
    .btn {
        transition: all 0.3s ease;
    }
    
    .rounded-4 {
        border-radius: 1rem !important;
    }
    
    .ls-1 {
        letter-spacing: 0.5px;
    }
    
    .form-select-lg, .form-control-lg {
        padding: 1rem 1.25rem;
        font-size: 1rem;
    }
    
    textarea.form-control {
        padding: 1rem;
    }
</style>

@push('scripts')
<script>
    // Character counter for textarea
    const textarea = document.getElementById('isi_aspirasi');
    const charCount = document.getElementById('charCount');
    
    textarea.addEventListener('input', function() {
        const length = this.value.length;
        charCount.textContent = length + ' / 1000';
        
        if (length < 20) {
            charCount.classList.remove('text-secondary');
            charCount.classList.add('text-danger');
        } else {
            charCount.classList.remove('text-danger');
            charCount.classList.add('text-secondary');
        }
    });
    
    // Trigger once on load
    textarea.dispatchEvent(new Event('input'));
    
    // Form validation animation
    (function () {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()
</script>
@endpush
@endsection