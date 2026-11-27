@extends('layouts.app')

@section('content')
<style>
    .profile-header-card {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        background: var(--bs-body-bg);
    }
    .profile-banner {
        height: 140px;
        background: linear-gradient(135deg, #4D7EFA 0%, #3b6cd9 100%);
        position: relative;
    }
    .profile-avatar-wrapper {
        margin-top: -50px;
        position: relative;
        z-index: 2;
    }
    .profile-avatar {
        width: 90px;
        height: 90px;
        background-color: #eef3fc;
        border: 4px solid var(--bs-body-bg);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .info-card {
        border: none;
        border-radius: 16px;
        background: var(--bs-body-bg);
    }
    .item-box {
        border: 1px solid var(--bs-border-color-translucent);
        border-radius: 12px;
        padding: 14px 18px;
        background: var(--bs-body-bg);
        transition: all 0.2s ease;
    }

    .icon-square {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .bg-icon-blue { background: linear-gradient(135deg, #3b82f6, #2563eb); }
    .bg-icon-teal { background: linear-gradient(135deg, #10b981, #059669); }
    .bg-icon-purple { background: linear-gradient(135deg, #a855f7, #9333ea); }
    .bg-icon-orange { background: linear-gradient(135deg, #f97316, #ea580c); }

    .bg-icon-red { background: linear-gradient(135deg, #ef4444, #dc2626); }
    .bg-icon-indigo { background: linear-gradient(135deg, #6366f1, #4f46e5); }
    .bg-icon-amber { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .bg-icon-emerald { background: linear-gradient(135deg, #10b981, #047857); }

    .box-label {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #6c757d;
        text-transform: uppercase;
    }
</style>

<div class="container-fluid px-0">

    <!-- Header Banner Profile -->
    <div class="card profile-header-card shadow-sm mb-4">
        <div class="profile-banner"></div>
        <div class="card-body text-center pb-4">
            <div class="profile-avatar-wrapper">
                <div class="profile-avatar">
                    <i class="bi bi-person-gear text-primary fs-2"></i>
                </div>
            </div>
            <h4 class="fw-bold text-body mt-3 mb-1">{{ Auth::user()->name ?? 'Administrator' }}</h4>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 fw-semibold">
                <i class="bi bi-shield-lock me-1"></i>{{ str_replace('_', ' ', strtoupper(Auth::user()->role ?? 'ADMIN')) }}
            </span>
        </div>
    </div>

    <!-- Informasi & Statistik Admin -->
    <div class="row g-4">
        <!-- Kolom Kiri: Ringkasan Sistem -->
        <div class="col-12 col-lg-6">
            <div class="card info-card shadow-sm p-4 h-100">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-bar-chart-line text-primary fs-5 me-2"></i>
                    <h6 class="fw-bold text-body m-0">Ringkasan Sistem</h6>
                </div>

                <div class="d-flex flex-column gap-3">
                    <div class="item-box d-flex align-items-center gap-3">
                        <div class="icon-square bg-icon-blue">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div>
                            <div class="box-label">Total Admin / Petugas</div>
                            <div class="fw-bold fs-5 text-body">{{ $totalPengguna ?? 1 }}</div>
                        </div>
                    </div>

                    <div class="item-box d-flex align-items-center gap-3">
                        <div class="icon-square bg-icon-teal">
                            <i class="bi bi-building"></i>
                        </div>
                        <div>
                            <div class="box-label">Total Ruangan</div>
                            <div class="fw-bold fs-5 text-body">{{ $totalRuangan ?? 0 }}</div>
                        </div>
                    </div>

                    <div class="item-box d-flex align-items-center gap-3">
                        <div class="icon-square bg-icon-purple">
                            <i class="bi bi-box-seam-fill"></i>
                        </div>
                        <div>
                            <div class="box-label">Total Barang</div>
                            <div class="fw-bold fs-5 text-body">{{ $totalBarang ?? 0 }}</div>
                        </div>
                    </div>

                    <div class="item-box d-flex align-items-center gap-3">
                        <div class="icon-square bg-icon-orange">
                            <i class="bi bi-journal-text"></i>
                        </div>
                        <div>
                            <div class="box-label">Total Transaksi Peminjaman</div>
                            <div class="fw-bold fs-5 text-body">{{ $totalTransaksi ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Detail Akun Admin -->
        <div class="col-12 col-lg-6">
            <div class="card info-card shadow-sm p-4 h-100">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-person-badge text-primary fs-5 me-2"></i>
                    <h6 class="fw-bold text-body m-0">Detail Akun Admin</h6>
                </div>

                <div class="d-flex flex-column gap-3">
                    <div class="item-box d-flex align-items-center gap-3">
                        <div class="icon-square bg-icon-red">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <div>
                            <div class="box-label">Email Admin</div>
                            <div class="fw-semibold text-body">{{ Auth::user()->email ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="item-box d-flex align-items-center gap-3">
                        <div class="icon-square bg-icon-indigo">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div>
                            <div class="box-label">No. Telepon / WhatsApp</div>
                            <div class="fw-semibold text-body">{{ Auth::user()->no_hp ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="item-box d-flex align-items-center gap-3">
                        <div class="icon-square bg-icon-amber">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>
                        <div>
                            <div class="box-label">Akun Dibuat Pada</div>
                            <div class="fw-semibold text-body">
                                {{ Auth::user()->created_at ? Auth::user()->created_at->translatedFormat('d F Y') : '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="item-box d-flex align-items-center gap-3">
                        <div class="icon-square bg-icon-emerald">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div>
                            <div class="box-label">Sesi Aktif</div>
                            <div class="fw-semibold text-body">Sedang Login</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection