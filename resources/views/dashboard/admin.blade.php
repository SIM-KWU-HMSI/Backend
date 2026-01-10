@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-primary">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard Admin
            </h1>
            <p class="text-muted">Selamat datang, {{ session('user_name') }}! Pantau performa KWU HMSI</p>
        </div>
        <div class="text-end">
            <small class="text-muted">Update terakhir: {{ date('d M Y, H:i') }}</small>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Stats Overview -->
    <div class="row mb-4">
        <!-- Total Revenue -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Pendapatan</h6>
                            <h3 class="fw-bold mb-0 text-primary">Rp 8.450.000</h3>
                            <small class="text-success">
                                <i class="bi bi-arrow-up-right me-1"></i>12.5% vs bulan lalu
                            </small>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-cash-stack text-primary fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Pesanan</h6>
                            <h3 class="fw-bold mb-0 text-success">156</h3>
                            <small class="text-success">
                                <i class="bi bi-arrow-up-right me-1"></i>8.2% vs bulan lalu
                            </small>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-cart-check text-success fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Products -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Produk</h6>
                            <h3 class="fw-bold mb-0 text-info">24</h3>
                            <small class="text-success">
                                <i class="bi bi-plus-circle me-1"></i>3 produk baru
                            </small>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-box-seam text-info fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Out of Stock -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Stok Habis</h6>
                            <h3 class="fw-bold mb-0 text-danger">3</h3>
                            <small class="text-danger">
                                <i class="bi bi-exclamation-triangle me-1"></i>Perlu restock
                            </small>
                        </div>
                        <div class="bg-danger bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-x-circle text-danger fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Graphs -->
    <div class="row mb-4">
        <!-- Revenue Chart -->
        <div class="col-xl-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light border-0">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-graph-up me-2"></i>Trend Pendapatan 6 Bulan Terakhir
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Simple Bar Chart (placeholder) -->
                    <div style="height: 300px; display: flex; align-items: flex-end; gap: 20px; padding: 20px;">
                        <div style="flex: 1; display: flex; flex-direction: column; align-items: center;">
                            <div style="width: 40px; background: linear-gradient(to top, #6f42c1, #8a63d2); border-radius: 5px 5px 0 0;"
                                 style="height: 60%"></div>
                            <small class="mt-2">Jul</small>
                        </div>
                        <div style="flex: 1; display: flex; flex-direction: column; align-items: center;">
                            <div style="width: 40px; background: linear-gradient(to top, #6f42c1, #8a63d2); border-radius: 5px 5px 0 0;"
                                 style="height: 70%"></div>
                            <small class="mt-2">Agu</small>
                        </div>
                        <div style="flex: 1; display: flex; flex-direction: column; align-items: center;">
                            <div style="width: 40px; background: linear-gradient(to top, #6f42c1, #8a63d2); border-radius: 5px 5px 0 0;"
                                 style="height: 85%"></div>
                            <small class="mt-2">Sep</small>
                        </div>
                        <div style="flex: 1; display: flex; flex-direction: column; align-items: center;">
                            <div style="width: 40px; background: linear-gradient(to top, #6f42c1, #8a63d2); border-radius: 5px 5px 0 0;"
                                 style="height: 90%"></div>
                            <small class="mt-2">Okt</small>
                        </div>
                        <div style="flex: 1; display: flex; flex-direction: column; align-items: center;">
                            <div style="width: 40px; background: linear-gradient(to top, #6f42c1, #8a63d2); border-radius: 5px 5px 0 0;"
                                 style="height: 95%"></div>
                            <small class="mt-2">Nov</small>
                        </div>
                        <div style="flex: 1; display: flex; flex-direction: column; align-items: center;">
                            <div style="width: 40px; background: linear-gradient(to top, #6f42c1, #8a63d2); border-radius: 5px 5px 0 0;"
                                 style="height: 100%"></div>
                            <small class="mt-2">Des</small>
                        </div>
                    </div>
                    <div class="text-center text-muted small">
                        *Grafik menggunakan data dummy - akan terintegrasi dengan backend
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Categories -->
        <div class="col-xl-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light border-0">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-pie-chart me-2"></i>Distribusi Kategori Produk
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Simple Pie Chart (placeholder) -->
                    <div class="text-center my-4">
                        <div style="width: 150px; height: 150px; border-radius: 50%; background: conic-gradient(#6f42c1 0% 40%, #20c997 40% 65%, #ffc107 65% 85%, #0dcaf0 85% 100%); margin: 0 auto;"></div>
                    </div>
                    <div class="mt-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span><span class="badge bg-primary me-2">●</span> Pakaian</span>
                            <span class="fw-bold">40%</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><span class="badge bg-success me-2">●</span> Aksesoris</span>
                            <span class="fw-bold">25%</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><span class="badge bg-warning me-2">●</span> Tas</span>
                            <span class="fw-bold">20%</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span><span class="badge bg-info me-2">●</span> Lainnya</span>
                            <span class="fw-bold">15%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders & Low Stock -->
    <div class="row">
        <!-- Recent Orders -->
        <div class="col-xl-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-clock-history me-2"></i>Pesanan Terbaru
                    </h5>
                    <a href="/admin/orders" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 ps-4">ID Pesanan</th>
                                    <th class="border-0">Customer</th>
                                    <th class="border-0">Total</th>
                                    <th class="border-0">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                    <tr>
                                        <td class="ps-4">ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                                        <td>{{ $order->user->name ?? '-' }}</td>
                                        <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>

                                        {{-- ✅ Kolom Status sesuai permintaan kamu --}}
                                        <td>
                                            @if($order->status === 'Pending')
                                                <form action="{{ route('admin.orders.kirim', $order->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-primary">
                                                        Kirim
                                                    </button>
                                                </form>
                                            @else
                                                <span class="badge bg-success">{{ $order->status }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">Belum ada pesanan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Low Stock Products -->
        <div class="col-xl-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-exclamation-triangle me-2"></i>Produk Stok Menipis
                    </h5>
                    <a href="/admin/products" class="btn btn-sm btn-outline-primary">Kelola Stok</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 ps-4">Produk</th>
                                    <th class="border-0">Stok</th>
                                    <th class="border-0">Status</th>
                                    <th class="border-0">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded me-2" style="width: 40px; height: 40px; background: #f0f0f0;"></div>
                                            <span>Sticker Pack HMSI</span>
                                        </div>
                                    </td>
                                    <td><span class="fw-bold text-warning">5</span></td>
                                    <td><span class="badge bg-warning">Menipis</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-plus-circle"></i> Restock
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded me-2" style="width: 40px; height: 40px; background: #f0f0f0;"></div>
                                            <span>Flashdisk HMSI 32GB</span>
                                        </div>
                                    </td>
                                    <td><span class="fw-bold text-warning">8</span></td>
                                    <td><span class="badge bg-warning">Menipis</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-plus-circle"></i> Restock
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded me-2" style="width: 40px; height: 40px; background: #f0f0f0;"></div>
                                            <span>Tote Bag HMSI</span>
                                        </div>
                                    </td>
                                    <td><span class="fw-bold text-danger">0</span></td>
                                    <td><span class="badge bg-danger">Habis</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-arrow-clockwise"></i> Restock
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded me-2" style="width: 40px; height: 40px; background: #f0f0f0;"></div>
                                            <span>Notebook HMSI</span>
                                        </div>
                                    </td>
                                    <td><span class="fw-bold text-warning">12</span></td>
                                    <td><span class="badge bg-warning">Menipis</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-plus-circle"></i> Restock
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-lightning me-2"></i>Aksi Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="/admin/products" class="btn btn-outline-primary w-100 py-3">
                                <i class="bi bi-plus-circle display-6 d-block mb-2"></i>
                                Tambah Produk
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="/admin/expenses" class="btn btn-outline-success w-100 py-3">
                                <i class="bi bi-cash-coin display-6 d-block mb-2"></i>
                                Catat Biaya
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-outline-warning w-100 py-3" data-bs-toggle="modal" data-bs-target="#reportModal">
                                <i class="bi bi-file-earmark-pdf display-6 d-block mb-2"></i>
                                Generate Laporan
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="/catalog" class="btn btn-outline-info w-100 py-3">
                                <i class="bi bi-eye display-6 d-block mb-2"></i>
                                Lihat Katalog
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Generate Report -->
<div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="reportModalLabel">
                    <i class="bi bi-file-earmark-pdf me-2"></i>Generate Laporan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="reportType" class="form-label">Jenis Laporan</label>
                        <select class="form-select" id="reportType">
                            <option value="sales">Laporan Penjualan</option>
                            <option value="inventory">Laporan Stok</option>
                            <option value="expense">Laporan Biaya</option>
                            <option value="profit">Laporan Keuntungan</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="startDate" class="form-label">Dari Tanggal</label>
                            <input type="date" class="form-control" id="startDate" value="{{ date('Y-m-01') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="endDate" class="form-label">Sampai Tanggal</label>
                            <input type="date" class="form-control" id="endDate" value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="reportFormat" class="form-label">Format</label>
                        <select class="form-select" id="reportFormat">
                            <option value="pdf">PDF</option>
                            <option value="excel">Excel</option>
                            <option value="csv">CSV</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-download me-2"></i>Generate & Download
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .rounded-circle {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .badge {
        padding: 0.4rem 0.75rem;
        font-weight: 500;
    }

    .table th {
        font-weight: 600;
        font-size: 0.85rem;
    }

    .btn-outline-primary, .btn-outline-success, .btn-outline-warning, .btn-outline-info {
        transition: all 0.3s ease;
    }

    .btn-outline-primary:hover, .btn-outline-success:hover,
    .btn-outline-warning:hover, .btn-outline-info:hover {
        transform: translateY(-5px);
    }
</style>
@endsection
