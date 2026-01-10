@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="container py-5">
    <!-- Hero Section -->
    <div class="hero-section text-center">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">
                    <i class="bi bi-shop-window me-3"></i>SIM Kewirausahaan HMSI
                </h1>
                <p class="lead mb-4">
                    Platform digital untuk mengelola produk, transaksi, dan keuangan UKM mahasiswa Sistem Informasi Telkom University Surabaya.
                </p>
                <div class="d-grid gap-2 d-md-flex justify-content-center">
                    @if(!session('user_role'))
                        <a href="/register" class="btn btn-light btn-lg px-4 me-2">
                            <i class="bi bi-person-plus me-2"></i>Mulai Bergabung
                        </a>
                        <a href="/login" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login
                        </a>
                    @else
                        @if(session('user_role') === 'admin')
                            <a href="/admin/dashboard" class="btn btn-light btn-lg px-4 me-2">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard Admin
                            </a>
                        @else
                            <a href="/dashboard" class="btn btn-light btn-lg px-4 me-2">
                                <i class="bi bi-house-door me-2"></i>Dashboard User
                            </a>
                        @endif
                        <a href="/catalog" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-shop me-2"></i>Lihat Katalog
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="row mb-5">
        <div class="col-12 text-center mb-5">
            <h2 class="fw-bold text-primary">
                <i class="bi bi-stars me-2"></i>Fitur Unggulan Sistem
            </h2>
            <p class="text-muted">Semua yang Anda butuhkan dalam satu platform terintegrasi</p>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card h-100 border-0 shadow-sm sdg-card">
                <div class="card-body text-center p-4">
                    <div class="feature-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h5 class="card-title text-primary">Manajemen Produk</h5>
                    <p class="card-text small text-muted">
                        Kelola katalog produk, stok barang, dan update informasi produk secara real-time.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card h-100 border-0 shadow-sm sdg-card">
                <div class="card-body text-center p-4">
                    <div class="feature-icon">
                        <i class="bi bi-cart-check"></i>
                    </div>
                    <h5 class="card-title text-primary">Transaksi Digital</h5>
                    <p class="card-text small text-muted">
                        Proses pemesanan online yang aman dan mudah dengan riwayat transaksi lengkap.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card h-100 border-0 shadow-sm sdg-card">
                <div class="card-body text-center p-4">
                    <div class="feature-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h5 class="card-title text-primary">Laporan Keuangan</h5>
                    <p class="card-text small text-muted">
                        Laporan pemasukan, pengeluaran, dan profit otomatis dengan visualisasi grafik.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card h-100 border-0 shadow-sm sdg-card">
                <div class="card-body text-center p-4">
                    <div class="feature-icon">
                        <i class="bi bi-chat-dots"></i>
                    </div>
                    <h5 class="card-title text-primary">Support 24/7</h5>
                    <p class="card-text small text-muted">
                        Dukungan customer service melalui WhatsApp, Instagram, dan email.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- SDGs Section -->
    <div class="row mt-5">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold text-primary">
                <i class="bi bi-globe-americas me-2"></i>Kontribusi untuk SDGs
            </h2>
            <p class="text-muted">Mendukung tujuan pembangunan berkelanjutan</p>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow h-100" style="border-left: 5px solid #20c997 !important;">
                <div class="card-body p-4">
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-teal p-3 text-white">
                                <i class="bi bi-book" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="fw-bold" style="color: #20c997;">SDG 4: Pendidikan Berkualitas</h5>
                            <p class="mb-0">
                                Sistem ini menjadi media pembelajaran langsung bagi mahasiswa dalam mengelola usaha berbasis digital dan meningkatkan literasi teknologi.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow h-100" style="border-left: 5px solid #6f42c1 !important;">
                <div class="card-body p-4">
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-purple p-3 text-white">
                                <i class="bi bi-briefcase" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="fw-bold text-primary">SDG 8: Pekerjaan Layak & Pertumbuhan Ekonomi</h5>
                            <p class="mb-0">
                                Mendorong mahasiswa berwirausaha sejak dini, memperkuat ekonomi kreatif kampus, dan menciptakan lapangan kerja digital.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-purple {
        background-color: #6f42c1 !important;
    }
    .bg-teal {
        background-color: #20c997 !important;
    }
    .rounded-circle {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endsection
