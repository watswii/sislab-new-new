<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SISLAB</title>

    <!-- Script Cegah Flicker: Mengeset tema sebelum halaman selesai dibaca -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('sislab_theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>

    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        
        .sidebar { 
            min-height: 100vh; 
            width: 250px; 
            position: fixed; 
            top: 0; 
            left: 0; 
            z-index: 1000; 
            overflow-y: auto;
            background-color: var(--bs-body-bg);
            border-right: 1px solid var(--bs-border-color);
        }
        
        .main-content { 
            margin-left: 250px; 
            min-height: 100vh;
        }
        
        .logo-container { 
            padding: 10px 5px; 
        }

        .sidebar-heading {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: var(--bs-secondary-color);
            text-transform: uppercase;
            padding: 0 0.5rem;
            margin-top: 1.25rem;
            margin-bottom: 0.4rem;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            padding: 0.55rem 0.8rem;
            color: var(--bs-body-color);
            font-weight: 500;
            font-size: 0.875rem;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.15s ease-in-out;
            margin-bottom: 2px;
        }

        .nav-link-custom i {
            font-size: 1.1rem;
            margin-right: 0.75rem;
            width: 20px;
            text-align: center;
        }

        .nav-link-custom:hover {
            color: #4f46e5;
            background-color: rgba(99, 102, 241, 0.12);
        }

        .nav-link-custom.active {
            color: #ffffff !important;
            background-color: #5570f1 !important;
            box-shadow: 0 4px 10px rgba(85, 112, 241, 0.3);
        }

        .dropdown-toggle.hide-arrow::after {
            display: none !important;
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar d-flex flex-column justify-content-between p-3">
        <div>
            <!-- Header Logo -->
            <div class="logo-container mb-2 text-center">
                <div class="d-flex justify-content-center align-items-center gap-2">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo App" class="img-fluid" style="max-height: 95px;"> 
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="nav flex-column">
                <!-- HOME (Semua Role) -->
                <div class="sidebar-heading">HOME</div>
                <a href="{{ route('dashboard') }}" class="nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-pie-chart-fill"></i> Dashboard
                </a>

                <!-- DATA UTAMA (Khusus Super Admin) -->
                @if(auth()->check() && auth()->user()->role === 'super_admin')
                    <div class="sidebar-heading">DATA UTAMA</div>
                    <a href="{{ route('kategori.index') }}" class="nav-link-custom {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                        <i class="bi bi-folder"></i> Kategori
                    </a>
                    <a href="{{ route('barang.index') }}" class="nav-link-custom {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam"></i> Barang
                    </a>
                    <a href="{{ route('ruangan.index') }}" class="nav-link-custom {{ request()->routeIs('ruangan.*') ? 'active' : '' }}">
                        <i class="bi bi-house"></i> Ruangan
                    </a>
                @endif

                <!-- PEMINJAMAN (Super Admin & Admin) -->
                <div class="sidebar-heading">PEMINJAMAN</div>
                <a href="{{ route('peminjaman.index') }}" class="nav-link-custom {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                    <i class="bi bi-box-arrow-up-right"></i> Peminjaman Barang
                </a>
                <a href="{{ route('peminjaman-ruangan.index') }}" class="nav-link-custom {{ request()->routeIs('peminjaman-ruangan.*') ? 'active' : '' }}">
                    <i class="bi bi-house-add"></i> Peminjaman Ruangan
                </a>

                <!-- PENGEMBALIAN (Super Admin & Admin) -->
                <div class="sidebar-heading">PENGEMBALIAN</div>
                <a href="{{ route('pengembalian-barang.index') }}" class="nav-link-custom {{ request()->routeIs('pengembalian-barang.*') ? 'active' : '' }}">
                   <i class="bi bi-box-arrow-in-down-left"></i> Pengembalian Barang
                </a>
                <a href="{{ route('pengembalian-ruangan.index') }}" class="nav-link-custom {{ request()->routeIs('pengembalian-ruangan.*') ? 'active' : '' }}">
                    <i class="bi bi-house-check"></i> Pengembalian Ruangan
                </a>

                <!-- MAINTENANCE & PENGATURAN AKUN (Khusus Super Admin) -->
                @if(auth()->check() && auth()->user()->role === 'super_admin')
                    <div class="sidebar-heading">MAINTENANCE RUANGAN</div>
                    <a href="{{ route('maintenance-ruangan.index') }}" class="nav-link-custom {{ request()->routeIs('maintenance-ruangan.*') ? 'active' : '' }}">
                        <i class="bi bi-hammer"></i> Maintenance Ruangan
                    </a>

                    <div class="sidebar-heading">PENGATURAN AKUN</div>
                    <a href="{{ route('users.index') }}" class="nav-link-custom {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> Kelola Akun
                    </a>
                @endif
            </nav>
        </div>

        <div class="border-top border-secondary-subtle pt-3 mt-3">
            <small class="text-body-secondary d-block text-center">&copy; {{ date('Y') }} Admin Panel</small>
        </div>
    </div>

    <!-- MAIN WRAPPER -->
    <div class="main-content bg-body-tertiary">
        <!-- Navbar Top -->
        <nav class="navbar navbar-expand bg-body border-bottom px-4 py-2">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                
                <!-- Judul Aplikasi (Kiri Navbar) -->
                <div>
                    <h5 class="fw-bold mb-0 text-body">SISLAB</h5>
                    <small class="text-body-secondary" style="font-size: 0.8rem;">Aplikasi peminjaman ruang & barang PTIPD</small>
                </div>

                <!-- Aksi Kanan Navbar -->
                <div class="d-flex align-items-center">
                    <!-- Toggle Dark/Light Mode -->
                    <button class="btn btn-link text-body me-3 p-0 border-0 shadow-none" id="darkModeToggle" type="button" title="Ganti Mode">
                        <i class="bi bi-moon fs-5" id="themeIcon"></i>
                    </button>

                    <!-- User Profile Dropdown -->
                    <div class="dropdown">
                        <a href="{{ route('profile') }}" class="d-flex align-items-center text-decoration-none dropdown-toggle hide-arrow" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle fs-2 text-secondary"></i>
                        </a>

                        <!-- Dropdown Menu -->
                        <div class="dropdown-menu dropdown-menu-end shadow border-0 p-3 rounded-3 mt-2" aria-labelledby="dropdownUser" style="width: 280px;">
                            <h6 class="fw-bold mb-1 text-body">{{ auth()->user()->name ?? 'User Profile' }}</h6>
                            <span class="badge {{ auth()->user()->role === 'super_admin' ? 'bg-danger' : 'bg-primary' }} mb-3">
                                {{ auth()->user()->role === 'super_admin' ? 'Super Admin' : 'Admin' }}
                            </span>
                            
                            <a class="dropdown-item d-flex align-items-center rounded-2 py-2 px-2 mb-3" href="{{ route('profile') }}">
                                <i class="bi bi-person text-primary me-3 fs-5"></i>
                                <div>
                                    <div class="fw-semibold small text-body">Profile Saya</div>
                                    <div class="text-body-secondary" style="font-size: 11px;">Account Settings</div>
                                </div>
                            </a>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary w-100 rounded-pill py-2 fw-semibold small">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </nav>

        <!-- CONTENT -->
        <div class="p-4">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('darkModeToggle');
        const themeIcon = document.getElementById('themeIcon');
        const htmlElement = document.documentElement;

        // Membaca tema dari localStorage kunci 'sislab_theme'
        const currentTheme = localStorage.getItem('sislab_theme') || 'light';
        htmlElement.setAttribute('data-bs-theme', currentTheme);
        updateIcon(currentTheme);

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function () {
                let activeTheme = htmlElement.getAttribute('data-bs-theme');
                let newTheme = activeTheme === 'dark' ? 'light' : 'dark';

                htmlElement.setAttribute('data-bs-theme', newTheme);
                localStorage.setItem('sislab_theme', newTheme);
                updateIcon(newTheme);
            });
        }

        function updateIcon(theme) {
            if (themeIcon) {
                if (theme === 'dark') {
                    themeIcon.className = 'bi bi-sun-fill fs-5 text-warning';
                } else {
                    themeIcon.className = 'bi bi-moon-stars-fill fs-5 text-body';
                }
            }
        }
    });
    </script>
</body>
</html>