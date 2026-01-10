@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold text-primary mb-3">
            <i class="bi bi-cart me-2"></i>Keranjang Belanja
        </h1>
        <p class="lead text-muted">
            Review pesanan Anda sebelum melakukan checkout
        </p>
    </div>

    <div class="row">
        <!-- Left Column: Cart Items -->
        <div class="col-lg-8 mb-4">
            <!-- Cart Header -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body bg-light">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="mb-0 fw-bold">
                                <i class="bi bi-basket me-2"></i>Item dalam Keranjang
                            </h5>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <span class="text-muted">3 produk</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cart Items -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <!-- Product 1 -->
                    <div class="row align-items-center border-bottom pb-3 mb-3">
                        <div class="col-md-2">
                            <div class="rounded" style="width: 80px; height: 80px; background: linear-gradient(135deg, #e2d9f3, #d0c4e9); display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-tshirt text-primary fs-4"></i>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h6 class="fw-bold mb-1">Kaos HMSI Cotton Combed</h6>
                            <small class="text-muted">Kategori: Pakaian</small>
                            <div class="mt-2">
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>Stok Tersedia
                                </span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="input-group input-group-sm" style="width: 120px;">
                                <button class="btn btn-outline-secondary" type="button">-</button>
                                <input type="text" class="form-control text-center" value="2">
                                <button class="btn btn-outline-secondary" type="button">+</button>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <h6 class="fw-bold text-primary mb-0">Rp 85.000</h6>
                            <small class="text-muted">per item</small>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex flex-column align-items-end">
                                <h5 class="fw-bold text-primary mb-0">Rp 170.000</h5>
                                <button class="btn btn-link text-danger btn-sm p-0 mt-1">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 2 -->
                    <div class="row align-items-center border-bottom pb-3 mb-3">
                        <div class="col-md-2">
                            <div class="rounded" style="width: 80px; height: 80px; background: linear-gradient(135deg, #d1ecf1, #bee5eb); display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-cup text-info fs-4"></i>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h6 class="fw-bold mb-1">Mug Keramik HMSI</h6>
                            <small class="text-muted">Kategori: Minuman</small>
                            <div class="mt-2">
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>Stok Tersedia
                                </span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="input-group input-group-sm" style="width: 120px;">
                                <button class="btn btn-outline-secondary" type="button">-</button>
                                <input type="text" class="form-control text-center" value="1">
                                <button class="btn btn-outline-secondary" type="button">+</button>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <h6 class="fw-bold text-primary mb-0">Rp 35.000</h6>
                            <small class="text-muted">per item</small>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex flex-column align-items-end">
                                <h5 class="fw-bold text-primary mb-0">Rp 35.000</h5>
                                <button class="btn btn-link text-danger btn-sm p-0 mt-1">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 3 -->
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            <div class="rounded" style="width: 80px; height: 80px; background: linear-gradient(135deg, #fff3cd, #ffeaa7); display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-sticky text-warning fs-4"></i>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h6 class="fw-bold mb-1">Sticker Pack HMSI</h6>
                            <small class="text-muted">Kategori: Aksesoris</small>
                            <div class="mt-2">
                                <span class="badge bg-warning text-dark">
                                    <i class="bi bi-exclamation-triangle me-1"></i>Stok Menipis
                                </span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="input-group input-group-sm" style="width: 120px;">
                                <button class="btn btn-outline-secondary" type="button">-</button>
                                <input type="text" class="form-control text-center" value="3">
                                <button class="btn btn-outline-secondary" type="button">+</button>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <h6 class="fw-bold text-primary mb-0">Rp 15.000</h6>
                            <small class="text-muted">per item</small>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex flex-column align-items-end">
                                <h5 class="fw-bold text-primary mb-0">Rp 45.000</h5>
                                <button class="btn btn-link text-danger btn-sm p-0 mt-1">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-between">
                <a href="/catalog" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left me-2"></i>Lanjut Belanja
                </a>
                <button type="button" class="btn btn-danger" id="clearCartBtn">
                    <i class="bi bi-trash me-2"></i>Kosongkan Keranjang
                </button>
            </div>
        </div>

        <!-- Right Column: Order Summary -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-receipt me-2"></i>Ringkasan Pesanan
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Order Details -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal (3 produk)</span>
                            <span class="fw-bold">Rp 250.000</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Diskon</span>
                            <span class="text-success fw-bold">- Rp 25.000</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Biaya Pengiriman</span>
                            <span class="fw-bold">Rp 15.000</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">PPN (10%)</span>
                            <span class="fw-bold">Rp 25.000</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0">Total Pembayaran</h5>
                            <h3 class="text-primary fw-bold mb-0">Rp 265.000</h3>
                        </div>
                    </div>

                    <!-- Promo Code -->
                    <div class="mb-4">
                        <label for="promoCode" class="form-label fw-bold">Kode Promo</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="promoCode" placeholder="Masukkan kode promo">
                            <button class="btn btn-outline-primary" type="button">Gunakan</button>
                        </div>
                        <small class="text-muted">Contoh: HMSI10, DISKON20</small>
                    </div>

                    <!-- Shipping Address -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0">
                                <i class="bi bi-truck me-2"></i>Alamat Pengiriman
                            </h6>
                            <button class="btn btn-link btn-sm p-0" data-bs-toggle="modal" data-bs-target="#addressModal">
                                <i class="bi bi-pencil"></i> Ubah
                            </button>
                        </div>
                        <div class="border rounded p-3 bg-light">
                            <p class="mb-1 fw-bold">John Doe</p>
                            <p class="mb-1 small">0812-3456-7890</p>
                            <p class="mb-0 small text-muted">
                                Jl. Telekomunikasi No.1, Sukapura, Dayeuhkolot, Bandung, Jawa Barat 40257
                            </p>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-credit-card me-2"></i>Metode Pembayaran
                        </h6>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="paymentMethod" id="cod" checked>
                            <label class="form-check-label w-100" for="cod">
                                <div class="d-flex justify-content-between">
                                    <span>Cash on Delivery (COD)</span>
                                    <span class="badge bg-success">Rekomendasi</span>
                                </div>
                                <small class="text-muted d-block">Bayar saat barang diterima</small>
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="paymentMethod" id="transfer">
                            <label class="form-check-label w-100" for="transfer">
                                <div class="d-flex justify-content-between">
                                    <span>Transfer Bank</span>
                                </div>
                                <small class="text-muted d-block">BCA, BNI, Mandiri, BRI</small>
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="paymentMethod" id="ewallet">
                            <label class="form-check-label w-100" for="ewallet">
                                <div class="d-flex justify-content-between">
                                    <span>E-Wallet</span>
                                </div>
                                <small class="text-muted d-block">GoPay, OVO, Dana, ShopeePay</small>
                            </label>
                        </div>
                    </div>

                    <!-- Checkout Button -->
                    <button type="button" class="btn btn-primary btn-lg w-100 py-3" data-bs-toggle="modal" data-bs-target="#checkoutModal">
                        <i class="bi bi-bag-check me-2"></i>Lanjutkan ke Pembayaran
                    </button>

                    <!-- Security Info -->
                    <div class="text-center mt-4">
                        <small class="text-muted">
                            <i class="bi bi-shield-check text-success me-1"></i>
                            Transaksi aman & terenkripsi
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Checkout Confirmation -->
<div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="checkoutModalLabel">
                    <i class="bi bi-bag-check me-2"></i>Konfirmasi Checkout
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Order Summary -->
                <div class="mb-4">
                    <h6 class="fw-bold mb-3">Ringkasan Pesanan:</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Kaos HMSI Cotton Combed</td>
                                    <td class="text-center">2</td>
                                    <td class="text-end">Rp 85.000</td>
                                    <td class="text-end">Rp 170.000</td>
                                </tr>
                                <tr>
                                    <td>Mug Keramik HMSI</td>
                                    <td class="text-center">1</td>
                                    <td class="text-end">Rp 35.000</td>
                                    <td class="text-end">Rp 35.000</td>
                                </tr>
                                <tr>
                                    <td>Sticker Pack HMSI</td>
                                    <td class="text-center">3</td>
                                    <td class="text-end">Rp 15.000</td>
                                    <td class="text-end">Rp 45.000</td>
                                </tr>
                                <tr class="table-light">
                                    <td colspan="3" class="fw-bold">Subtotal</td>
                                    <td class="text-end fw-bold">Rp 250.000</td>
                                </tr>
                                <tr>
                                    <td colspan="3">Diskon</td>
                                    <td class="text-end text-success">- Rp 25.000</td>
                                </tr>
                                <tr>
                                    <td colspan="3">Biaya Pengiriman</td>
                                    <td class="text-end">Rp 15.000</td>
                                </tr>
                                <tr>
                                    <td colspan="3">PPN (10%)</td>
                                    <td class="text-end">Rp 25.000</td>
                                </tr>
                                <tr class="table-primary">
                                    <td colspan="3" class="fw-bold">Total Pembayaran</td>
                                    <td class="text-end fw-bold">Rp 265.000</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Order Details -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6 class="fw-bold mb-2">Alamat Pengiriman:</h6>
                        <div class="border rounded p-3 small">
                            <p class="mb-1 fw-bold">John Doe</p>
                            <p class="mb-1">0812-3456-7890</p>
                            <p class="mb-0 text-muted">
                                Jl. Telekomunikasi No.1, Sukapura, Dayeuhkolot, Bandung, Jawa Barat 40257
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6 class="fw-bold mb-2">Metode Pembayaran:</h6>
                        <div class="border rounded p-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-cash-coin text-success fs-4 me-3"></i>
                                <div>
                                    <p class="fw-bold mb-0">Cash on Delivery (COD)</p>
                                    <small class="text-muted">Bayar saat barang diterima</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Estimated Delivery -->
                <div class="alert alert-info">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-info-circle fs-5 me-3"></i>
                        <div>
                            <p class="mb-1 fw-bold">Estimasi Pengiriman: 2-3 hari kerja</p>
                            <small class="mb-0">Pesanan akan diproses setelah pembayaran dikonfirmasi</small>
                        </div>
                    </div>
                </div>

                <!-- Terms & Conditions -->
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" id="termsCheck" required>
                    <label class="form-check-label small" for="termsCheck">
                        Saya menyetujui <a href="#" class="text-primary">Syarat & Ketentuan</a> dan
                        <a href="#" class="text-primary">Kebijakan Privasi</a> yang berlaku. Saya memahami bahwa
                        pesanan tidak dapat dibatalkan setelah pembayaran diproses.
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-2"></i>Batal
                </button>
                <button type="button" class="btn btn-primary" id="confirmCheckoutBtn">
                    <i class="bi bi-check-circle me-2"></i>Konfirmasi & Bayar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Address Selection -->
<div class="modal fade" id="addressModal" tabindex="-1" aria-labelledby="addressModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addressModalLabel">
                    <i class="bi bi-geo-alt me-2"></i>Pilih Alamat Pengiriman
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Address 1 -->
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="address" id="address1" checked>
                    <label class="form-check-label w-100" for="address1">
                        <div class="border rounded p-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="fw-bold mb-1">Alamat Rumah</p>
                                    <p class="small mb-1 text-muted">
                                        Jl. Telekomunikasi No.1, Sukapura, Dayeuhkolot, Bandung, Jawa Barat 40257
                                    </p>
                                    <p class="small mb-0">0812-3456-7890</p>
                                </div>
                                <span class="badge bg-primary">Utama</span>
                            </div>
                        </div>
                    </label>
                </div>

                <!-- Address 2 -->
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="address" id="address2">
                    <label class="form-check-label w-100" for="address2">
                        <div class="border rounded p-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="fw-bold mb-1">Alamat Kos</p>
                                    <p class="small mb-1 text-muted">
                                        Jl. Sukapura No.45, RT 02/RW 05, Dayeuhkolot, Bandung, Jawa Barat 40257
                                    </p>
                                    <p class="small mb-0">0813-9876-5432</p>
                                </div>
                            </div>
                        </div>
                    </label>
                </div>

                <!-- Add New Address Button -->
                <button type="button" class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#newAddressModal">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Alamat Baru
                </button>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Simpan Alamat</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: New Address -->
<div class="modal fade" id="newAddressModal" tabindex="-1" aria-labelledby="newAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="newAddressModalLabel">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Alamat Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="addressLabel" class="form-label">Label Alamat</label>
                        <input type="text" class="form-control" id="addressLabel" placeholder="Contoh: Rumah, Kos, Kantor">
                    </div>
                    <div class="mb-3">
                        <label for="recipientName" class="form-label">Nama Penerima</label>
                        <input type="text" class="form-control" id="recipientName" value="John Doe">
                    </div>
                    <div class="mb-3">
                        <label for="phoneNumber" class="form-label">Nomor Telepon</label>
                        <input type="tel" class="form-control" id="phoneNumber" value="0812-3456-7890">
                    </div>
                    <div class="mb-3">
                        <label for="fullAddress" class="form-label">Alamat Lengkap</label>
                        <textarea class="form-control" id="fullAddress" rows="3" placeholder="Jl/Nama jalan, RT/RW, Kelurahan, Kecamatan, Kota, Kode Pos"></textarea>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="setAsPrimary">
                        <label class="form-check-label" for="setAsPrimary">
                            Jadikan sebagai alamat utama
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Alamat</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .sticky-top {
        position: sticky;
        z-index: 10;
    }

    .input-group-sm {
        width: 120px;
    }

    .form-check-input:checked {
        background-color: #6f42c1;
        border-color: #6f42c1;
    }

    .border {
        border-color: #dee2e6 !important;
    }

    .table th {
        font-weight: 600;
        font-size: 0.85rem;
    }

    .table td {
        vertical-align: middle;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Clear cart confirmation
        const clearCartBtn = document.getElementById('clearCartBtn');
        if (clearCartBtn) {
            clearCartBtn.addEventListener('click', function() {
                if (confirm('Apakah Anda yakin ingin mengosongkan keranjang belanja?')) {
                    alert('Keranjang belanja berhasil dikosongkan!');
                    // Here you would typically make an AJAX call to clear the cart
                }
            });
        }

        // Confirm checkout
        const confirmCheckoutBtn = document.getElementById('confirmCheckoutBtn');
        if (confirmCheckoutBtn) {
            confirmCheckoutBtn.addEventListener('click', function() {
                const termsCheck = document.getElementById('termsCheck');
                if (!termsCheck.checked) {
                    alert('Harap setujui Syarat & Ketentuan sebelum melanjutkan.');
                    return;
                }

                // Simulate successful checkout
                alert('Pembayaran berhasil! Pesanan Anda sedang diproses.');
                // Here you would typically submit the order
            });
        }

        // Quantity controls in cart
        const quantityInputs = document.querySelectorAll('.input-group-sm input');
        quantityInputs.forEach(input => {
            const parent = input.parentElement;
            const minusBtn = parent.querySelector('button:first-child');
            const plusBtn = parent.querySelector('button:last-child');

            minusBtn.addEventListener('click', function() {
                let currentValue = parseInt(input.value);
                if (currentValue > 1) {
                    input.value = currentValue - 1;
                    updateCartTotal();
                }
            });

            plusBtn.addEventListener('click', function() {
                let currentValue = parseInt(input.value);
                // In real app, you would check stock availability
                input.value = currentValue + 1;
                updateCartTotal();
            });
        });

        // Update cart total (simplified)
        function updateCartTotal() {
            // In a real app, this would calculate based on actual prices and quantities
            console.log('Updating cart total...');
        }
    });
</script>
@endsection
