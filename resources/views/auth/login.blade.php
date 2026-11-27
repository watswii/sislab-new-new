<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - Sislab</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --bg-left: linear-gradient(135deg, #eef4ff 0%, #dce8ff 100%);
            --circle-1: #4D7EFA;
            --circle-2: #a4c4ff;
            --text-title: #212529;
            --text-subtitle: #6c757d;
            --pill-bg: rgba(255, 255, 255, 0.75);
            --pill-border: rgba(77, 126, 250, 0.2);
            --pill-text: #2b4c9b;
            --bg-right: #ffffff;
            --input-bg: #eef3fc;
            --input-text: #212529;
            --input-border: transparent;
        }

        [data-bs-theme="dark"] {
            --bg-left: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            --circle-1: #1d4ed8;
            --circle-2: #3b82f6;
            --text-title: #f8fafc;
            --text-subtitle: #94a3b8;
            --pill-bg: rgba(30, 41, 59, 0.7);
            --pill-border: rgba(255, 255, 255, 0.1);
            --pill-text: #93c5fd;
            --bg-right: #0f172a;
            --input-bg: #1e293b;
            --input-text: #f8fafc;
            --input-border: rgba(255, 255, 255, 0.1);
        }

        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Bagian Kiri */
        .left-section {
            background: var(--bg-left);
            min-height: 100vh;
            padding: 45px;
            position: relative;
            overflow: hidden;
            transition: background 0.3s ease;
        }

        .circle-bg {
            position: absolute;
            border-radius: 50%;
            filter: blur(50px);
            opacity: 0.5;
            animation: floatGlow 7s ease-in-out infinite alternate;
        }
        .circle-1 {
            width: 300px;
            height: 300px;
            background: var(--circle-1);
            top: -50px;
            left: -50px;
        }
        .circle-2 {
            width: 350px;
            height: 350px;
            background: var(--circle-2);
            bottom: -60px;
            right: -50px;
            animation-delay: -3.5s;
        }

        @keyframes floatGlow {
            0% { transform: translateY(0) scale(1); }
            100% { transform: translateY(-20px) scale(1.05); }
        }

        .hero-icon-wrapper {
            position: relative;
            z-index: 2;
            max-width: 460px;
            margin: auto;
        }

        .main-icon-badge {
            width: 130px;
            height: 130px;
            background: linear-gradient(135deg, #4D7EFA 0%, #2563eb 100%);
            border-radius: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            box-shadow: 0 15px 35px rgba(77, 126, 250, 0.35);
            animation: floatIcon 4s ease-in-out infinite;
        }

        .main-icon-badge i {
            font-size: 4rem;
            color: #ffffff;
        }

        @keyframes floatIcon {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-12px) rotate(2deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        .feature-pills {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .pill-item {
            background: var(--pill-bg);
            backdrop-filter: blur(8px);
            border: 1px solid var(--pill-border);
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--pill-text);
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .text-hero-title { color: var(--text-title); }
        .text-hero-subtitle { color: var(--text-subtitle); }

        /* Bagian Kanan */
        .right-section {
            background-color: var(--bg-right);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transition: background-color 0.3s ease;
        }
        .login-box {
            width: 100%;
            max-width: 380px;
            padding: 20px;
        }
        .form-control {
            background-color: var(--input-bg);
            border: 1px solid var(--input-border);
            color: var(--input-text);
            height: 48px;
            border-radius: 8px;
            padding-left: 15px;
            font-size: 14px;
            transition: all 0.2s ease;
        }
        .form-control:focus {
            background-color: var(--input-bg);
            color: var(--input-text);
            border-color: #4D7EFA;
            box-shadow: 0 0 0 4px rgba(77, 126, 250, 0.15);
        }
        .btn-primary-custom {
            background-color: #4D7EFA;
            border: none;
            height: 48px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            width: 100%;
            box-shadow: 0 4px 12px rgba(77, 126, 250, 0.3);
        }
        .btn-primary-custom:hover {
            background-color: #3b6cd9;
        }

        /* Tombol Switch Mode Gelap / Terang */
        .theme-toggle-btn {
            position: absolute;
            top: 25px;
            right: 25px;
            background: var(--input-bg);
            border: 1px solid var(--pill-border);
            color: var(--text-title);
            border-radius: 50px;
            padding: 8px 16px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            z-index: 10;
        }
        .theme-toggle-btn:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Kolom Kiri -->
        <div class="col-lg-7 d-none d-lg-flex flex-column justify-content-between left-section">
            <div class="circle-bg circle-1"></div>
            <div class="circle-bg circle-2"></div>

            <!-- Logo -->
            <div style="position: relative; z-index: 2;">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 75px; object-fit: contain;" onerror="this.src='https://via.placeholder.com/180x45?text=Sislab+Logo'">
            </div>
            
            <!-- Hero Icon -->
            <div class="hero-icon-wrapper text-center">
                <div class="main-icon-badge">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
                <h2 class="fw-bold text-hero-title mb-2">Sistem Informasi Laboratorium</h2>
                <p class="text-hero-subtitle small px-3">Pengelolaan data barang inventaris dan peminjaman ruang laboratorium PTIPD secara terpusat.</p>

                <div class="feature-pills">
                    <div class="pill-item">
                        <i class="bi bi-door-open-fill text-primary"></i> Peminjaman Ruang
                    </div>
                    <div class="pill-item">
                        <i class="bi bi-archive-fill text-primary"></i> Manajemen Barang
                    </div>
                    <div class="pill-item">
                        <i class="bi bi-shield-check text-primary"></i> Autentikasi Admin
                    </div>
                </div>
            </div>

            <div style="position: relative; z-index: 2;" class="text-hero-subtitle small">
                © {{ date('Y') }} PTIPD - All Rights Reserved.
            </div>
        </div>

        <!-- Kolom Kanan -->
        <div class="col-lg-5 right-section">
            <!-- Tombol Toggle Mode Terang/Gelap -->
            <button type="button" class="theme-toggle-btn" id="themeToggle">
                <i class="bi bi-moon-stars-fill text-primary" id="themeIcon"></i>
                <span id="themeText">Mode Gelap</span>
            </button>

            <div class="login-box">
                <h3 class="fw-bold text-hero-title mb-1">Panel Admin Sislab</h3>
                <p class="text-hero-subtitle small mb-4">Masuk untuk mengelola ruang & barang PTIPD</p>

                @if(session('error'))
                    <div class="alert alert-danger py-2 fs-6 mb-3">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-hero-subtitle small fw-semibold">Email Admin</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="admin@ptipd.com" value="{{ old('email') }}" required autofocus>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-hero-subtitle small fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-primary-custom text-white">Sign In Admin</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const themeToggleBtn = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    const themeText = document.getElementById('themeText');

    // Cek tema tersimpan di localStorage
    const savedTheme = localStorage.getItem('sislab_theme') || 'light';
    setTheme(savedTheme);

    themeToggleBtn.addEventListener('click', () => {
        const currentTheme = document.documentElement.getAttribute('data-bs-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        setTheme(newTheme);
    });

    function setTheme(theme) {
        document.documentElement.setAttribute('data-bs-theme', theme);
        localStorage.setItem('sislab_theme', theme);

        if (theme === 'dark') {
            themeIcon.className = 'bi bi-sun-fill text-warning';
            themeText.innerText = 'Mode Terang';
        } else {
            themeIcon.className = 'bi bi-moon-stars-fill text-primary';
            themeText.innerText = 'Mode Gelap';
        }
    }
</script>

</body>
</html>