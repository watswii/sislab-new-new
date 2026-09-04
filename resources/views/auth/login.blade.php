<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sislab</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .left-section {
            background-color: #f0f4fd;
            min-height: 100vh;
            padding: 40px;
            position: relative;
        }
        .right-section {
            background-color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-box {
            width: 100%;
            max-width: 380px;
            padding: 20px;
        }
        .form-control {
            background-color: #eef3fc;
            border: none;
            height: 48px;
            border-radius: 8px;
            padding-left: 15px;
            font-size: 14px;
        }
        .form-control:focus {
            background-color: #e8f0fe;
            box-shadow: none;
            border: 1px solid #4D7EFA;
        }
        .btn-primary-custom {
            background-color: #4D7EFA;
            border: none;
            height: 48px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            width: 100%;
        }
        .btn-primary-custom:hover {
            background-color: #3b6cd9;
        }
        .illustration-img {
            max-width: 420px;
            width: 100%;
            height: auto;
        }
        .logo-img {
            height: 95px;
            object-fit: contain;
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Kolom Kiri: Logo + Ilustrasi -->
        <div class="col-lg-7 d-none d-lg-flex flex-column justify-content-between left-section">
            <div>
                <!-- Gambar Logo Gabungan -->
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo-img" onerror="this.src='https://via.placeholder.com/180x45?text=Logo'">
            </div>
            
            <div class="text-center my-auto">
                <!-- Gambar Ilustrasi -->
                <img src="https://img.freepik.com/free-vector/multitasking-concept-illustration_114360-6780.jpg" alt="Ilustrasi Sislab" class="illustration-img">
            </div>

            <div></div> <!-- Spacer -->
        </div>

        <!-- Kolom Kanan: Form Login -->
        <div class="col-lg-5 right-section">
            <div class="login-box">
                <h3 class="fw-bold text-dark mb-1">Selamat Datang Di Sislab</h3>
                <p class="text-muted small mb-4">Aplikasi peminjaman ruang & barang PTIPD</p>

                @if(session('error'))
                    <div class="alert alert-danger py-2 fs-6 mb-3">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="admin@ptipd" value="{{ old('email') }}" required autofocus>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-secondary small fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="password" required>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-primary-custom text-white mb-4">Sign In</button>

                   <div class="text-center">
                   <small class="text-muted">Tidak Punya Akun? <a href="{{ route('register') }}" class="text-decoration-none text-primary fw-semibold">Buat Akun</a></small>
                   </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>