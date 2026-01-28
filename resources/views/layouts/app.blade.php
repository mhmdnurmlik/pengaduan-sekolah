<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Sistem Pengaduan Sekolah') | {{ config('app.name', 'Laravel') }}</title>
    
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    
    <style>
        :root {
            --primary-blue: #3b82f6;
            --primary-dark: #1e40af;
            --silver-light: #f1f5f9;
            --silver-medium: #cbd5e1;
            --silver-dark: #64748b;
            --text-dark: #334155;
            --text-light: #94a3b8;
        }
        
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            overflow-x: hidden;
            color: var(--text-dark);
        }
        
        /* Silver Navbar */
        .navbar {
            background: linear-gradient(135deg, #475569 0%, #64748b 50%, #94a3b8 100%) !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 0.8rem 0;
            border-bottom: 3px solid #3b82f6;
        }
        
        /* Logo & Brand Styling yang Lebih Menarik */
        .navbar-brand {
            font-weight: 800;
            font-size: 1.6rem;
            letter-spacing: -0.5px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
        }
        
        /* Container untuk ikon dengan efek */
        .brand-icon-wrapper {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 50%, #93c5fd 100%);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
            transform: rotate(-5deg);
            transition: all 0.3s ease;
        }
        
        .navbar-brand:hover .brand-icon-wrapper {
            transform: rotate(0deg) scale(1.1);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.6);
        }
        
        /* Ikon utama (megaphone) */
        .brand-icon-wrapper i {
            color: white;
            font-size: 1.4rem;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
            animation: pulse 2s infinite;
        }
        
        /* Ikon sekunder (school) yang muncul di belakang */
        .brand-icon-wrapper::after {
            content: '\f549'; /* fa-school */
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            bottom: -5px;
            right: -5px;
            font-size: 0.8rem;
            color: #fbbf24;
            background: #475569;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        /* Teks Brand dengan Gradient */
        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }
        
        .brand-title {
            background: linear-gradient(to right, #ffffff 0%, #bfdbfe 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 1.4rem;
            text-shadow: none;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }
        
        .brand-subtitle {
            font-size: 0.7rem;
            font-weight: 600;
            color: #cbd5e1;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: -2px;
        }
        
        /* Animasi Pulse untuk ikon */
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }
        
        /* Efek shine pada brand */
        .navbar-brand::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent 30%,
                rgba(255,255,255,0.1) 50%,
                transparent 70%
            );
            transform: rotate(45deg);
            animation: shine 3s infinite;
        }
        
        @keyframes shine {
            0% {
                transform: translateX(-100%) translateY(-100%) rotate(45deg);
            }
            100% {
                transform: translateX(100%) translateY(100%) rotate(45deg);
            }
        }
        
        .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 600;
            padding: 0.5rem 1rem !important;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            margin: 0 2px;
            position: relative;
        }
        
        .nav-link:hover, .nav-link.active {
            background-color: rgba(59, 130, 246, 0.2);
            color: #60a5fa !important;
            transform: translateY(-1px);
        }
        
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 20%;
            width: 60%;
            height: 2px;
            background: #60a5fa;
            border-radius: 2px;
        }
        
        /* User Dropdown */
        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-radius: 0.75rem;
            margin-top: 0.5rem;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .dropdown-item {
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            color: var(--silver-dark);
            transition: all 0.2s;
        }
        
        .dropdown-item:hover {
            background-color: #eff6ff;
            color: var(--primary-blue);
            padding-left: 1.75rem;
        }
        
        /* Main Content */
        main {
            min-height: calc(100vh - 160px);
            padding: 2rem 0;
        }
        
        /* Silver Cards with Blue Accent */
        .card {
            border: none;
            border-radius: 1rem;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-left-color: #3b82f6;
        }
        
        .card-header {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            border-bottom: 2px solid #cbd5e1;
            padding: 1.5rem;
            font-weight: 700;
            font-size: 1.1rem;
            color: #475569;
            border-radius: 1rem 1rem 0 0 !important;
        }
        
        /* Silver & Blue Buttons */
        .btn {
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            border-radius: 0.5rem;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border: none;
            box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.2);
        }
        
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 15px -3px rgba(59, 130, 246, 0.3);
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%);
            border: none;
            color: white;
        }
        
        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
        }
        
        .btn-light {
            background: rgba(241, 245, 249, 0.9);
            border: 1px solid #cbd5e1;
            color: #475569;
        }
        
        .btn-light:hover {
            background: #e2e8f0;
            border-color: #94a3b8;
        }
        
        /* Badge Status */
        .badge {
            padding: 0.5em 1em;
            font-weight: 600;
            border-radius: 9999px;
            font-size: 0.75rem;
        }
        
        /* Silver Footer */
        footer {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            border-top: 3px solid #3b82f6;
            padding: 2rem 0;
            margin-top: 3rem;
            color: #64748b;
        }
        
        /* Footer Logo Styling */
        .footer-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 1.3rem;
            font-weight: 800;
            color: #475569;
            margin-bottom: 0.5rem;
        }
        
        .footer-icon {
            width: 35px;
            height: 35px;
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            transform: rotate(-5deg);
        }
        
        /* Responsive Sidebar untuk Mobile */
        @media (max-width: 768px) {
            .navbar-collapse {
                background: rgba(71, 85, 105, 0.95);
                padding: 1rem;
                border-radius: 1rem;
                margin-top: 1rem;
                backdrop-filter: blur(10px);
            }
            
            .brand-title {
                font-size: 1.2rem;
            }
            
            .brand-subtitle {
                font-size: 0.6rem;
            }
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        
        /* Alert Custom with Silver theme */
        .alert {
            border: none;
            border-radius: 0.75rem;
            font-weight: 600;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
        
        .alert-info {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            color: #1e40af;
            border-left: 4px solid #3b82f6;
        }
        
        /* Form Controls Silver Theme */
        .form-control, .form-select {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 0.5rem;
        }
        
        .form-control:focus, .form-select:focus {
            background-color: #fff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        /* Table Styling */
        .table {
            border-radius: 0.75rem;
            overflow: hidden;
        }
        
        .table thead th {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            color: #475569;
            font-weight: 700;
            border-bottom: 2px solid #cbd5e1;
        }
    </style>
</head>
<body>
    <div id="app">
        <!-- Navigation - Silver & Blue Theme -->
        <nav class="navbar navbar-expand-md navbar-dark fixed-top">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <div class="brand-icon-wrapper">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <div class="brand-text">
                        <span class="brand-title">Pengaduan Sekolah</span>
                        <span class="brand-subtitle">Suara Anda Penting</span>
                    </div>
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarContent">
                    <!-- Left Side - Navigation based on Role -->
                    <ul class="navbar-nav me-auto">
                        @auth
                            @if(Auth::user()->role === 'admin')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
                                       href="{{ route('admin.dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.list-aspirasi*') ? 'active' : '' }}" 
                                       href="{{ route('admin.list-aspirasi') }}">
                                        <i class="fas fa-inbox me-1"></i> Kelola Aspirasi
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.kategori*') ? 'active' : '' }}" 
                                       href="{{ route('admin.kategori.index') }}">
                                        <i class="fas fa-tags me-1"></i> Kategori
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.laporan') ? 'active' : '' }}" 
                                       href="{{ route('admin.laporan') }}">
                                        <i class="fas fa-chart-bar me-1"></i> Laporan
                                    </a>
                                </li>
                            @elseif(Auth::user()->role === 'siswa')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}" 
                                       href="{{ route('siswa.dashboard') }}">
                                        <i class="fas fa-home me-1"></i> Dashboard
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('siswa.form-aspirasi') ? 'active' : '' }}" 
                                       href="{{ route('siswa.form-aspirasi') }}">
                                        <i class="fas fa-paper-plane me-1"></i> Ajukan Aspirasi
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('siswa.histori') ? 'active' : '' }}" 
                                       href="{{ route('siswa.histori') }}">
                                        <i class="fas fa-history me-1"></i> Histori
                                    </a>
                                </li>
                            @endif
                        @endauth
                    </ul>

                    <!-- Right Side - Authentication -->
                    <ul class="navbar-nav ms-auto">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">
                                        <i class="fas fa-sign-in-alt me-1"></i> Login
                                    </a>
                                </li>
                            @endif
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">
                                        <i class="fas fa-user-plus me-1"></i> Register
                                    </a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" 
                                   data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-user-circle me-1"></i>
                                    {{ Auth::user()->name }}
                                    <span class="badge bg-primary ms-1" style="font-size: 0.7rem;">
                                        {{ ucfirst(Auth::user()->role) }}
                                    </span>
                                </a>

                                <div class="dropdown-menu dropdown-menu-end">
                                    <div class="dropdown-header text-center text-muted">
                                        <small class="text-uppercase" style="letter-spacing: 1px;">Logged in as</small><br>
                                        <strong class="text-primary">{{ Auth::user()->email }}</strong>
                                    </div>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Main Content with Padding for Fixed Navbar -->
        <main style="margin-top: 80px;">
            <div class="container">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show animate-fade-in" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show animate-fade-in" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('info'))
                    <div class="alert alert-info alert-dismissible fade show animate-fade-in" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        {{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Page Content -->
                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        <footer class="text-center">
            <div class="container">
                <div class="footer-brand">
                    <span class="footer-icon">
                        <i class="fas fa-bullhorn"></i>
                    </span>
                    <span>Pengaduan Sekolah</span>
                </div>
                <p class="small mb-2 text-muted">
                    Platform pengaduan dan aspirasi terintegrasi untuk kemajuan sekolah
                </p>
                <p class="small mb-0 text-muted">
                    &copy; {{ date('Y') }} All rights reserved. | 
                    <span class="text-primary">SilverBlue Edition</span>
                </p>
            </div>
        </footer>
    </div>

    <!-- Custom Scripts -->
    <script>
        // Auto hide alert after 5 seconds
        setTimeout(function() {
            let alerts = document.querySelectorAll('.alert-dismissible');
            alerts.forEach(function(alert) {
                let bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
    @stack('scripts')
</body>
</html>