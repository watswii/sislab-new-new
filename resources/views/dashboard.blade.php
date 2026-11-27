@extends('layouts.app')

@section('content')
<style>
    /* Styling Card Banner Welcome (Support Light & Dark Mode) */
    .welcome-card {
        border: 1px solid var(--bs-border-color);
        border-radius: 16px;
        position: relative;
        background-color: var(--bs-body-bg);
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

    /* Styling Stat Cards (Support Light & Dark Mode) */
    .stat-card {
        border: 1px solid var(--bs-border-color);
        border-radius: 16px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        background-color: var(--bs-body-bg);
    }
    .stat-card:hover {
        transform: translateY(-3px);
    }
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.4rem;
        flex-shrink: 0;
    }

    /* Skema Warna Ikon */
    .bg-icon-teal { background: linear-gradient(135deg, #10b981, #059669); }
    .bg-icon-cyan { background: linear-gradient(135deg, #06b6d4, #0891b2); }
    .bg-icon-orange { background: linear-gradient(135deg, #f97316, #ea580c); }
    .bg-icon-indigo { background: linear-gradient(135deg, #4f46e5, #4338ca); }
    .bg-icon-emerald { background: linear-gradient(135deg, #10b981, #047857); }
    .bg-icon-amber { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .bg-icon-pink { background: linear-gradient(135deg, #ec4899, #db2777); }
    .bg-icon-red { background: linear-gradient(135deg, #ef4444, #dc2626); }

    .stat-title {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: var(--bs-secondary-color);
        text-transform: uppercase;
    }
    .stat-value {
        font-size: 1.75rem;
        font-weight: 800;
        line-height: 1;
        color: var(--bs-body-color);
    }
</style>

<div class="container-fluid px-0">

    <!-- 1. Header / Welcome Banner -->
    <div class="card welcome-card shadow-sm p-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h3 class="fw-bold text-body mb-1">Dashboard Admin</h3>
                <p class="text-body-secondary m-0 small">Selamat datang kembali! Ringkasan Sistem Laboratorium & Inventaris</p>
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
                        <div class="stat-value mt-1">{{ $totalKategori }}</div>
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
                        <div class="stat-value mt-1">{{ $totalBarang }}</div>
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
                        <div class="stat-value mt-1">{{ $totalRuangan }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Transaksi & Perawatan (Baris 2: 5 Card) -->
    <div class="row g-3 mb-4">
        <!-- Peminjaman Ruangan -->
        <div class="col-12 col-sm-6 col-xl">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-icon-indigo">
                        <i class="bi bi-door-open-fill"></i>
                    </div>
                    <div>
                        <div class="stat-title">Peminjaman Ruangan</div>
                        <div class="stat-value mt-1">{{ $peminjamanRuangan }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Peminjaman Barang -->
        <div class="col-12 col-sm-6 col-xl">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-icon-emerald">
                        <i class="bi bi-box-arrow-up-right"></i>
                    </div>
                    <div>
                        <div class="stat-title">Peminjaman Barang</div>
                        <div class="stat-value mt-1">{{ $peminjamanBarang }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pengembalian Ruangan -->
        <div class="col-12 col-sm-6 col-xl">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-icon-amber">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <div class="stat-title">Pengembalian Ruangan</div>
                        <div class="stat-value mt-1">{{ $pengembalianRuangan }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pengembalian Barang -->
        <div class="col-12 col-sm-6 col-xl">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-icon-pink">
                        <i class="bi bi-activity"></i>
                    </div>
                    <div>
                        <div class="stat-title">Pengembalian Barang</div>
                        <div class="stat-value mt-1">{{ $pengembalianBarang }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Maintenance Ruangan -->
        <div class="col-12 col-sm-6 col-xl">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-icon-red">
                        <i class="bi bi-tools"></i>
                    </div>
                    <div>
                        <div class="stat-title">Maintenance Ruangan</div>
                        <div class="stat-value mt-1">{{ $maintenanceRuangan }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection