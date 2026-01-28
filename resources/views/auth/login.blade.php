@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <!-- Left Side - Illustration (Hidden on mobile) -->
        <div class="col-lg-6 d-none d-lg-block">
            <div class="text-center me-5">
                <div class="mb-4">
                    <i class="fas fa-school" style="font-size: 120px; color: #2563eb; opacity: 0.8;"></i>
                </div>
                <h1 class="display-4 fw-bold text-primary mb-3">Selamat Datang</h1>
                <p class="lead text-secondary mb-4">
                    Sistem Pengaduan Sekolah Digital.<br>
                    Sampaikan aspirasi Anda dengan mudah, cepat, dan transparan.
                </p>
                <div class="d-flex justify-content-center gap-3 mt-4">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                        <i class="fas fa-shield-alt me-1"></i> Aman
                    </span>
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                        <i class="fas fa-bolt me-1"></i> Cepat
                    </span>
                    <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill">
                        <i class="fas fa-check-circle me-1"></i> Transparan
                    </span>
                </div>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="col-md-8 col-lg-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.95);">
                <!-- Card Header with Gradient -->
                <div class="card-header border-0 text-center py-4" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);">
                    <h3 class="mb-0 text-white fw-bold">
                        <i class="fas fa-user-circle me-2"></i>Masuk Akun
                    </h3>
                    <p class="text-white-50 mb-0 small mt-2">Silakan login untuk melanjutkan</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
                        @csrf

                        <!-- Email Input -->
                        <div class="mb-4 position-relative">
                            <label for="email" class="form-label fw-semibold text-secondary small text-uppercase ls-1">
                                Alamat Email
                            </label>
                            <div class="input-group has-validation">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-envelope text-primary"></i>
                                </span>
                                <input id="email" 
                                       type="email" 
                                       class="form-control form-control-lg bg-light border-start-0 ps-0 @error('email') is-invalid @enderror" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       required 
                                       autocomplete="email" 
                                       autofocus
                                       placeholder="nama@email.com"
                                       style="border-radius: 0 0.5rem 0.5rem 0;">
                                
                                @error('email')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Password Input -->
                        <div class="mb-4 position-relative">
                            <label for="password" class="form-label fw-semibold text-secondary small text-uppercase ls-1">
                                Kata Sandi
                            </label>
                            <div class="input-group has-validation">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-lock text-primary"></i>
                                </span>
                                <input id="password" 
                                       type="password" 
                                       class="form-control form-control-lg bg-light border-start-0 border-end-0 ps-0 @error('password') is-invalid @enderror" 
                                       name="password" 
                                       required 
                                       autocomplete="current-password"
                                       placeholder="••••••••">
                                <button type="button" class="input-group-text bg-light border-start-0" onclick="togglePassword()" style="cursor: pointer;">
                                    <i class="fas fa-eye text-secondary" id="toggleIcon"></i>
                                </button>
                                
                                @error('password')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Remember Me -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-secondary" for="remember">
                                    Ingat Saya
                                </label>
                            </div>
                            
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-decoration-none text-primary fw-semibold small">
                                    Lupa Password?
                                </a>
                            @endif
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg py-3 rounded-3 fw-bold" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); border: none;">
                                <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Sistem
                            </button>
                        </div>

                        <!-- Register Link -->
                        @if (Route::has('register'))
                            <div class="text-center mt-4 pt-3 border-top">
                                <p class="text-secondary mb-0">
                                    Belum punya akun? 
                                    <a href="{{ route('register') }}" class="text-decoration-none fw-bold text-primary">
                                        Daftar Sekarang
                                    </a>
                                </p>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
            
            <!-- Back to Home -->
            <div class="text-center mt-3">
                <a href="{{ url('/') }}" class="text-decoration-none text-secondary small">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Toggle Password Visibility
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Form Validation Animation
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

<style>
    /* Custom Styles for Login Page */
    .min-vh-100 {
        min-height: calc(100vh - 200px) !important;
    }
    
    .form-control-lg {
        font-size: 1rem;
        padding: 0.75rem 1rem;
    }
    
    .input-group-text {
        padding-left: 1.2rem;
        padding-right: 1.2rem;
        border-radius: 0.5rem 0 0 0.5rem;
    }
    
    .form-control:focus {
        box-shadow: none;
        border-color: #2563eb;
        background-color: #fff !important;
    }
    
    .input-group:focus-within .input-group-text {
        background-color: #fff !important;
        border-color: #2563eb;
    }
    
    .input-group:focus-within .form-control {
        background-color: #fff !important;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(37, 99, 235, 0.3);
    }
    
    .ls-1 {
        letter-spacing: 0.5px;
    }
    
    /* Floating Animation for Left Side */
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
        100% { transform: translateY(0px); }
    }
    
    .fa-school {
        animation: float 6s ease-in-out infinite;
        filter: drop-shadow(0 10px 20px rgba(37, 99, 235, 0.2));
    }
    
    /* Card Hover Effect */
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15) !important;
    }
    
    /* Input Focus Animation */
    .input-group {
        transition: transform 0.2s ease;
    }
    
    .input-group:focus-within {
        transform: scale(1.02);
    }
</style>
@endsection