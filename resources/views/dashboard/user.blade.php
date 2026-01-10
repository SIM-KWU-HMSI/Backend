@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
<div class="container py-5">
    <!-- Welcome Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h1 class="display-5 fw-bold text-primary mb-3">
                        <i class="bi bi-house-door me-3"></i>Halo, {{ session('user_name') }}! 👋
                    </h1>
                    <p class="lead mb-0">
                        Selamat datang di SIM Kewirausahaan HMSI. Mulai jelajahi produk-produk kreatif kami!
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-cart-check text-primary display-4 mb-3"></i>
                    <h3 class="fw-bold mb-2">5</h3>
                    <p class="text-muted mb-0">Total Pesanan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-box-seam text-success display-4 mb-3"></i>
                    <h3 class="fw-bold mb-2">12</h3>
                    <p class="text-muted mb-0">Produk Dibeli</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-clock-history text-warning display-4 mb-3"></i>
                    <h3 class="fw-bold mb-2">2</h3>
                    <p class="text-muted mb-0">Dalam Proses</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-wallet2 text-info display-4 mb-3"></i>
                    <h3 class="fw-bold mb-2">Rp 850.000</h3>
                    <p class="text-muted mb-0">Total Belanja</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-md-8 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-clock-history me-2"></i>Riwayat Pesanan Terbaru
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">ORD-00124 - Kaos HMSI (2x)</h6>
                                <small class="text-success">Selesai</small>
                            </div>
                            <p class="mb-1">Total: Rp 170.000 | 05 Des 2024</p>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">ORD-00123 - Mug HMSI</h6>
                                <small class="text-warning">Diproses</small>
                            </div>
                            <p class="mb-1">Total: Rp 35.000 | 03 Des 2024</p>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">ORD-00122 - Sticker Pack (3x)</h6>
                                <small class="text-primary">Dikirim</small>
                            </div>
                            <p class="mb-1">Total: Rp 45.000 | 01 Des 2024</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-lightning me-2"></i>Aksi Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="/catalog" class="btn btn-primary btn-lg">
                            <i class="bi bi-shop me-2"></i>Belanja Sekarang
                        </a>
                        <a href="/cart" class="btn btn-outline-primary btn-lg">
                            <i class="bi bi-cart me-2"></i>Lihat Keranjang
                        </a>
                        <a href="#" class="btn btn-outline-success btn-lg">
                            <i class="bi bi-person-circle me-2"></i>Profil Saya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Promo Banner -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0" style="background: linear-gradient(135deg, #6f42c1, #8a63d2);">
                <div class="card-body text-white text-center p-4">
                    <h3 class="fw-bold mb-3">
                        <i class="bi bi-tag me-2"></i>Promo Spesial Bulan Ini!
                    </h3>
                    <p class="mb-4">Dapatkan diskon 20% untuk pembelian pertama dengan kode: <strong>WELCOME20</strong></p>
                    <a href="/catalog" class="btn btn-light btn-lg">
                        <i class="bi bi-arrow-right me-2"></i>Lihat Promo
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
