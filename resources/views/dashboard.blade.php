@extends('layouts.app')

@section('content')
<style>
    /* Styling Card Banner Welcome */
    .welcome-card {
        border: none;
        border-radius: 16px;
        position: relative;
        background: var(--bs-body-bg);
        overflow: hidden;
    }
    .welcome-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #6366f1 0%, #a855f7 50%, #ec4899 100%);
    }

    /* Styling Stat Cards */
    .stat-card {
        border: none;
        border-radius: 16px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        background: var(--bs-body-bg);
    }
    .stat-card:hover {
        transform: translateY(-3px);
    }
    .stat-icon {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    /* Skema Warna Ikon */
    .bg-icon-teal { background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }
    .bg-icon-cyan { background: linear-gradient(135deg, #06b6d4, #0891b2); box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3); }
    .bg-icon-orange { background: linear-gradient(135deg, #f97316, #ea580c); box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3); }
    .bg-icon-indigo { background: linear-gradient(135deg, #4f46e5, #4338ca); box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3); }
    .bg-icon-emerald { background: linear-gradient(135deg, #10b981, #047857); box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }
    .bg-icon-amber { background: linear-gradient(135deg, #f59e0b, #d97706); box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3); }
    .bg-icon-pink { background: linear-gradient(135deg, #ec4899, #db2777); box-shadow: 0 4px 12px rgba(236, 72, 153, 0.3); }

    .stat-title {
        font-size: 0.725rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #6c757d;
        text-transform: uppercase;
    }
    .stat-value {
        font-size: 1.8rem;
        font-weight: 800;
        line-height: 1;
    }
</style>

<div class="container-fluid px-0">

    <!-- 1. Header / Welcome Banner -->
    <div class="card welcome-card shadow-sm p-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h3 class="fw-bold text-body mb-1">Dashboard Admin</h3>
                <p class="text-muted m-0 small">Selamat datang kembali! Berikut ringkasan sistem Anda</p>
            </div>
            <div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 fw-semibold">
                    <i class="bi bi-calendar3 me-2"></i>{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                </span>
            </div>
        </div>
    </div>

    <!-- 2. Master Data (Baris 1: 3 Card) -->
    <div class="row g-3 mb-3">
        <!-- Total Kategori -->
        <div class="col-12 col-md-4">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-icon-teal">
                        <i class="bi bi-tag-fill"></i>
                    </div>
                    <div>
                        <div class="stat-title">Total Kategori</div>
                        <div class="stat-value text-body mt-1">{{ $totalKategori ?? 2 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Barang -->
        <div class="col-12 col-md-4">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-icon-cyan">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                    <div>
                        <div class="stat-title">Total Barang</div>
                        <div class="stat-value text-body mt-1">{{ $totalBarang ?? 1 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Ruangan -->
        <div class="col-12 col-md-4">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-icon-orange">
                        <i class="bi bi-house-door-fill"></i>
                    </div>
                    <div>
                        <div class="stat-title">Total Ruangan</div>
                        <div class="stat-value text-body mt-1">{{ $totalRuangan ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Transaksi & Pengembalian (Baris 2: 4 Card) -->
    <div class="row g-3">
        <!-- Peminjaman Ruangan -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-icon-indigo">
                        <i class="bi bi-door-open-fill"></i>
                    </div>
                    <div>
                        <div class="stat-title">Peminjaman Ruangan</div>
                        <div class="stat-value text-body mt-1">{{ $peminjamanRuangan ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Peminjaman Barang -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-icon-emerald">
                        <i class="bi bi-box-arrow-up-right"></i>
                    </div>
                    <div>
                        <div class="stat-title">Peminjaman Barang</div>
                        <div class="stat-value text-body mt-1">{{ $peminjamanBarang ?? 2 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pengembalian Ruangan -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-icon-amber">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <div class="stat-title">Pengembalian Ruangan</div>
                        <div class="stat-value text-body mt-1">{{ $pengembalianRuangan ?? 1 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pengembalian Barang -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-icon-pink">
                        <i class="bi bi-activity"></i>
                    </div>
                    <div>
                        <div class="stat-title">Pengembalian Barang</div>
                        <div class="stat-value text-body mt-1">{{ $pengembalianBarang ?? 1 }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection