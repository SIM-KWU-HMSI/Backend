@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold text-primary mb-3">
            <i class="bi bi-shop me-2"></i>Katalog Produk KWU HMSI
        </h1>
        <p class="lead text-muted">
            Temukan produk-produk kreatif hasil karya mahasiswa Sistem Informasi
        </p>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Filter & Search -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" class="form-control border-start-0" placeholder="Cari produk (nama, kategori, deskripsi)...">
                <button class="btn btn-primary" type="button">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex gap-2">
                <select class="form-select">
                    <option selected>Semua Kategori</option>
                    <option>Pakaian</option>
                    <option>Aksesoris</option>
                    <option>Tas</option>
                    <option>Minuman</option>
                </select>
                <select class="form-select" style="width: 150px;">
                    <option selected>Urutkan</option>
                    <option>Harga: Terendah</option>
                    <option>Harga: Tertinggi</option>
                    <option>Stok: Tersedia</option>
                    <option>Terbaru</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Product Grid -->
    <div class="row g-4">

        <!-- Product 1 -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card product-card h-100 border-0 shadow-sm">
                <div class="position-relative">
                    <div class="product-image" style="height: 200px; background: linear-gradient(135deg, #e2d9f3, #d0c4e9); display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-tshirt text-primary" style="font-size: 4rem;"></i>
                    </div>
                    <span class="position-absolute top-0 end-0 m-3 badge bg-success">
                        <i class="bi bi-check-circle me-1"></i>Stok: 45
                    </span>
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="badge bg-primary">Pakaian</span>
                    </div>
                </div>
                <div class="card-body">
                    <h5 class="card-title mb-2">Kaos HMSI Cotton Combed</h5>
                    <p class="card-text text-muted small mb-3">
                        Kaos premium dengan bahan katun combed 30s, sablon plastisol.
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="text-primary fw-bold mb-0">Rp 85.000</h4>
                            <small class="text-success">
                                <i class="bi bi-check-circle me-1"></i>Tersedia
                            </small>
                        </div>

                        <!-- ✅ PESAN (GET) -->
                        <a href="{{ route('cart.add', 1) }}" class="btn btn-primary">
                            <i class="bi bi-cart-plus me-2"></i>Pesan
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product 2 -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card product-card h-100 border-0 shadow-sm">
                <div class="position-relative">
                    <div class="product-image" style="height: 200px; background: linear-gradient(135deg, #fff3cd, #ffeaa7); display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-sticky text-warning" style="font-size: 4rem;"></i>
                    </div>
                    <span class="position-absolute top-0 end-0 m-3 badge bg-warning text-dark">
                        <i class="bi bi-exclamation-triangle me-1"></i>Stok: 5
                    </span>
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="badge bg-info">Aksesoris</span>
                    </div>
                </div>
                <div class="card-body">
                    <h5 class="card-title mb-2">Sticker Pack HMSI</h5>
                    <p class="card-text text-muted small mb-3">
                        Pack sticker vinyl waterproof, isi 10 desain unik HMSI.
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="text-primary fw-bold mb-0">Rp 15.000</h4>
                            <small class="text-warning">
                                <i class="bi bi-exclamation-triangle me-1"></i>Stok Menipis
                            </small>
                        </div>

                        <!-- ✅ PESAN (GET) -->
                        <a href="{{ route('cart.add', 2) }}" class="btn btn-primary">
                            <i class="bi bi-cart-plus me-2"></i>Pesan
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product 3 (Out of Stock) -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card product-card h-100 border-0 shadow-sm">
                <div class="position-relative">
                    <div class="product-image" style="height: 200px; background: linear-gradient(135deg, #f8d7da, #f5c6cb); display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-bag text-danger" style="font-size: 4rem;"></i>
                    </div>
                    <span class="position-absolute top-0 end-0 m-3 badge bg-danger">
                        <i class="bi bi-x-circle me-1"></i>Stok: 0
                    </span>
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="badge bg-success">Tas</span>
                    </div>
                </div>
                <div class="card-body">
                    <h5 class="card-title mb-2">Tote Bag HMSI</h5>
                    <p class="card-text text-muted small mb-3">
                        Tas kanvas premium dengan sablon digital, kapasitas besar.
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="text-primary fw-bold mb-0">Rp 55.000</h4>
                            <small class="text-danger">
                                <i class="bi bi-x-circle me-1"></i>Stok Habis
                            </small>
                        </div>
                        <button class="btn btn-secondary" disabled>
                            <i class="bi bi-slash-circle me-2"></i>Habis
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product 4 -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card product-card h-100 border-0 shadow-sm">
                <div class="position-relative">
                    <div class="product-image" style="height: 200px; background: linear-gradient(135deg, #d1ecf1, #bee5eb); display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-cup text-info" style="font-size: 4rem;"></i>
                    </div>
                    <span class="position-absolute top-0 end-0 m-3 badge bg-success">
                        <i class="bi bi-check-circle me-1"></i>Stok: 32
                    </span>
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="badge bg-warning">Minuman</span>
                    </div>
                </div>
                <div class="card-body">
                    <h5 class="card-title mb-2">Mug Keramik HMSI</h5>
                    <p class="card-text text-muted small mb-3">
                        Mug keramik dengan desain eksklusif HMSI, kapasitas 350ml.
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="text-primary fw-bold mb-0">Rp 35.000</h4>
                            <small class="text-success">
                                <i class="bi bi-check-circle me-1"></i>Tersedia
                            </small>
                        </div>

                        <!-- ✅ PESAN (GET) -->
                        <a href="{{ route('cart.add', 4) }}" class="btn btn-primary">
                            <i class="bi bi-cart-plus me-2"></i>Pesan
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product 5 -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card product-card h-100 border-0 shadow-sm">
                <div class="position-relative">
                    <div class="product-image" style="height: 200px; background: linear-gradient(135deg, #d4edda, #c3e6cb); display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-journal-text text-success" style="font-size: 4rem;"></i>
                    </div>
                    <span class="position-absolute top-0 end-0 m-3 badge bg-success">
                        <i class="bi bi-check-circle me-1"></i>Stok: 28
                    </span>
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="badge bg-danger">Promo</span>
                    </div>
                </div>
                <div class="card-body">
                    <h5 class="card-title mb-2">Notebook HMSI</h5>
                    <p class="card-text text-muted small mb-3">
                        Notebook premium 100 halaman dengan cover desain HMSI.
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="text-primary fw-bold mb-0">Rp 25.000</h4>
                            <small class="text-success">
                                <i class="bi bi-tag me-1"></i>Diskon 20%
                            </small>
                        </div>

                        <!-- ✅ PESAN (GET) -->
                        <a href="{{ route('cart.add', 5) }}" class="btn btn-primary">
                            <i class="bi bi-cart-plus me-2"></i>Pesan
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product 6 -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card product-card h-100 border-0 shadow-sm">
                <div class="position-relative">
                    <div class="product-image" style="height: 200px; background: linear-gradient(135deg, #e2e3e5, #d6d8db); display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-pen text-secondary" style="font-size: 4rem;"></i>
                    </div>
                    <span class="position-absolute top-0 end-0 m-3 badge bg-success">
                        <i class="bi bi-check-circle me-1"></i>Stok: 67
                    </span>
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="badge bg-info">Alat Tulis</span>
                    </div>
                </div>
                <div class="card-body">
                    <h5 class="card-title mb-2">Pulpen HMSI</h5>
                    <p class="card-text text-muted small mb-3">
                        Pulpen standar dengan logo HMSI, isi tinta hitam.
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="text-primary fw-bold mb-0">Rp 10.000</h4>
                            <small class="text-success">
                                <i class="bi bi-check-circle me-1"></i>Tersedia
                            </small>
                        </div>

                        <!-- ✅ PESAN (GET) -->
                        <a href="{{ route('cart.add', 6) }}" class="btn btn-primary">
                            <i class="bi bi-cart-plus me-2"></i>Pesan
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product 7 -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card product-card h-100 border-0 shadow-sm">
                <div class="position-relative">
                    <div class="product-image" style="height: 200px; background: linear-gradient(135deg, #cce5ff, #b8daff); display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-usb-drive text-primary" style="font-size: 4rem;"></i>
                    </div>
                    <span class="position-absolute top-0 end-0 m-3 badge bg-success">
                        <i class="bi bi-check-circle me-1"></i>Stok: 15
                    </span>
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="badge bg-purple">Baru</span>
                    </div>
                </div>
                <div class="card-body">
                    <h5 class="card-title mb-2">Flashdisk HMSI 32GB</h5>
                    <p class="card-text text-muted small mb-3">
                        Flashdisk custom dengan logo HMSI, garansi 1 tahun.
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="text-primary fw-bold mb-0">Rp 95.000</h4>
                            <small class="text-primary">
                                <i class="bi bi-star me-1"></i>Produk Baru
                            </small>
                        </div>

                        <!-- ✅ PESAN (GET) -->
                        <a href="{{ route('cart.add', 7) }}" class="btn btn-primary">
                            <i class="bi bi-cart-plus me-2"></i>Pesan
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product 8 -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card product-card h-100 border-0 shadow-sm">
                <div class="position-relative">
                    <div class="product-image" style="height: 200px; background: linear-gradient(135deg, #f8d7da, #f5c6cb); display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-mask text-danger" style="font-size: 4rem;"></i>
                    </div>
                    <span class="position-absolute top-0 end-0 m-3 badge bg-success">
                        <i class="bi bi-check-circle me-1"></i>Stok: 40
                    </span>
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="badge bg-dark">Kesehatan</span>
                    </div>
                </div>
                <div class="card-body">
                    <h5 class="card-title mb-2">Masker HMSI 3-ply</h5>
                    <p class="card-text text-muted small mb-3">
                        Masker medis dengan logo HMSI, paket isi 10 pcs.
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="text-primary fw-bold mb-0">Rp 30.000</h4>
                            <small class="text-success">
                                <i class="bi bi-check-circle me-1"></i>Tersedia
                            </small>
                        </div>

                        <!-- ✅ PESAN (GET) -->
                        <a href="{{ route('cart.add', 8) }}" class="btn btn-primary">
                            <i class="bi bi-cart-plus me-2"></i>Pesan
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Pagination -->
    <nav aria-label="Product pagination" class="mt-5">
        <ul class="pagination justify-content-center">
            <li class="page-item disabled">
                <a class="page-link" href="#" tabindex="-1">
                    <i class="bi bi-chevron-left"></i>
                </a>
            </li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item">
                <a class="page-link" href="#">
                    <i class="bi bi-chevron-right"></i>
                </a>
            </li>
        </ul>
    </nav>
</div>

<!-- Modal: Product Detail -->
<div class="modal fade" id="productDetailModal" tabindex="-1" aria-labelledby="productDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="productDetailModalLabel">
                    <i class="bi bi-info-circle me-2"></i>Detail Produk
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="product-detail-image" style="height: 300px; background: linear-gradient(135deg, #e2d9f3, #d0c4e9); display: flex; align-items: center; justify-content: center; border-radius: 10px;">
                            <i class="bi bi-tshirt text-primary" style="font-size: 6rem;"></i>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h3 class="fw-bold mb-3">Kaos HMSI Cotton Combed</h3>
                        <div class="mb-3">
                            <span class="badge bg-primary me-2">Pakaian</span>
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle me-1"></i>Stok: 45
                            </span>
                        </div>
                        <h2 class="text-primary fw-bold mb-4">Rp 85.000</h2>

                        <div class="mb-4">
                            <h5 class="fw-bold mb-2">Deskripsi Produk:</h5>
                            <p class="text-muted">
                                Kaos premium dengan bahan katun combed 30s yang nyaman dipakai.
                                Sablon plastisol dengan desain eksklusif HMSI yang tidak mudah luntur.
                                Tersedia dalam berbagai ukuran (S, M, L, XL).
                            </p>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-bold mb-2">Spesifikasi:</h5>
                            <ul class="list-unstyled text-muted">
                                <li class="mb-1">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Bahan: Katun Combed 30s
                                </li>
                                <li class="mb-1">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Sablon: Plastisol (tahan lama)
                                </li>
                                <li class="mb-1">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Ukuran: S, M, L, XL
                                </li>
                                <li>
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Warna: Hitam, Putih, Navy
                                </li>
                            </ul>
                        </div>

                        <div class="mb-4">
                            <label for="quantity" class="form-label fw-bold">Jumlah Pesanan:</label>
                            <div class="input-group" style="width: 150px;">
                                <button class="btn btn-outline-secondary" type="button" id="decreaseQty">-</button>
                                <input type="number" class="form-control text-center" id="quantity" value="1" min="1" max="45">
                                <button class="btn btn-outline-secondary" type="button" id="increaseQty">+</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-2"></i>Tutup
                </button>

                <!-- ✅ Modal: Tambah ke Keranjang (GET) -->
                <a href="{{ route('cart.add', 1) }}" class="btn btn-primary">
                    <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                </a>

                <!-- ✅ Modal: Beli Sekarang (sementara sama add ke cart) -->
                <a href="{{ route('cart.add', 1) }}" class="btn btn-success">
                    <i class="bi bi-bag-check me-2"></i>Beli Sekarang
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 15px;
        overflow: hidden;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(111, 66, 193, 0.15) !important;
    }

    .product-image {
        border-radius: 15px 15px 0 0;
    }

    .badge.bg-purple {
        background-color: #6f42c1 !important;
        color: white;
    }

    .btn-secondary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    #quantity {
        border-left: none;
        border-right: none;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const quantityInput = document.getElementById('quantity');
        const decreaseBtn = document.getElementById('decreaseQty');
        const increaseBtn = document.getElementById('increaseQty');

        if (decreaseBtn && increaseBtn && quantityInput) {
            decreaseBtn.addEventListener('click', function() {
                let currentValue = parseInt(quantityInput.value);
                if (currentValue > 1) quantityInput.value = currentValue - 1;
            });

            increaseBtn.addEventListener('click', function() {
                let currentValue = parseInt(quantityInput.value);
                const maxStock = parseInt(quantityInput.max);
                if (currentValue < maxStock) quantityInput.value = currentValue + 1;
            });
        }
    });
</script>
@endsection
