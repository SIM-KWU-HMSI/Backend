@extends('layouts.app')

@section('title', 'Biaya Produksi')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-primary">
                <i class="bi bi-cash-stack me-2"></i>Biaya Produksi
            </h1>
            <p class="text-muted">Catat dan kelola pengeluaran biaya produksi</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
            <i class="bi bi-plus-circle me-2"></i>Tambah Biaya
        </button>
    </div>

    <!-- Stats & Filter -->
    <div class="row mb-4">
        <div class="col-md-9">
            <div class="row">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-0">Total Bulan Ini</h6>
                                    <h3 class="fw-bold mb-0 text-primary">Rp 2.450.000</h3>
                                </div>
                                <div class="bg-primary bg-opacity-10 p-3 rounded">
                                    <i class="bi bi-cash-coin text-primary fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-0">Rata-rata/Hari</h6>
                                    <h3 class="fw-bold mb-0 text-info">Rp 81.667</h3>
                                </div>
                                <div class="bg-info bg-opacity-10 p-3 rounded">
                                    <i class="bi bi-calendar-day text-info fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-0">Transaksi</h6>
                                    <h3 class="fw-bold mb-0 text-success">42</h3>
                                </div>
                                <div class="bg-success bg-opacity-10 p-3 rounded">
                                    <i class="bi bi-receipt text-success fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-0">Kategori</h6>
                                    <h3 class="fw-bold mb-0 text-warning">8</h3>
                                </div>
                                <div class="bg-warning bg-opacity-10 p-3 rounded">
                                    <i class="bi bi-tags text-warning fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <label for="monthFilter" class="form-label small text-muted mb-2">Filter Bulan</label>
                    <select class="form-select" id="monthFilter">
                        <option selected>Desember 2024</option>
                        <option>November 2024</option>
                        <option>Oktober 2024</option>
                        <option>September 2024</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Expense Table -->
    <div class="card border-0 shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 ps-4">Tanggal</th>
                            <th class="border-0">Kategori</th>
                            <th class="border-0">Deskripsi</th>
                            <th class="border-0">Jumlah</th>
                            <th class="border-0">Dicatat Oleh</th>
                            <th class="border-0 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Expense 1 -->
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex flex-column">
                                    <span class="fw-bold">05 Des 2024</span>
                                    <small class="text-muted">09:30 AM</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">
                                    Bahan Baku
                                </span>
                            </td>
                            <td>
                                <div>
                                    <h6 class="mb-1">Pembelian kain katun untuk kaos</h6>
                                    <small class="text-muted">Supplier: Toko Kain Surabaya</small>
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold text-danger">Rp 750.000</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <span>Admin 1</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editExpenseModal">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-download"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Expense 2 -->
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex flex-column">
                                    <span class="fw-bold">03 Des 2024</span>
                                    <small class="text-muted">14:15 PM</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                    Operasional
                                </span>
                            </td>
                            <td>
                                <div>
                                    <h6 class="mb-1">Biaya printing sticker batch 3</h6>
                                    <small class="text-muted">Cetak 500 pcs @Rp 2.000</small>
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold text-danger">Rp 1.000.000</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <span>Admin 2</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-download"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Expense 3 -->
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex flex-column">
                                    <span class="fw-bold">01 Des 2024</span>
                                    <small class="text-muted">11:00 AM</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">
                                    Packaging
                                </span>
                            </td>
                            <td>
                                <div>
                                    <h6 class="mb-1">Pembelian plastic wrap & kardus</h6>
                                    <small class="text-muted">Untuk packaging produk</small>
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold text-danger">Rp 350.000</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <span>Admin 1</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-download"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Expense 4 -->
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex flex-column">
                                    <span class="fw-bold">28 Nov 2024</span>
                                    <small class="text-muted">16:45 PM</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                    Lainnya
                                </span>
                            </td>
                            <td>
                                <div>
                                    <h6 class="mb-1">Biaya transport pengiriman bahan</h6>
                                    <small class="text-muted">GoSend & GrabExpress</small>
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold text-danger">Rp 350.000</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <span>Admin 2</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-download"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Table Footer -->
            <div class="card-footer bg-light border-0 d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Menampilkan 4 transaksi terbaru
                </div>
                <div>
                    <button type="button" class="btn btn-outline-primary me-2">
                        <i class="bi bi-download me-2"></i>Export Excel
                    </button>
                    <button type="button" class="btn btn-outline-success">
                        <i class="bi bi-file-pdf me-2"></i>Export PDF
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Tambah Biaya -->
<div class="modal fade" id="addExpenseModal" tabindex="-1" aria-labelledby="addExpenseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addExpenseModalLabel">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Biaya Produksi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="expenseDate" class="form-label required-field">Tanggal Pengeluaran</label>
                            <input type="date" class="form-control" id="expenseDate" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="expenseCategory" class="form-label required-field">Kategori Biaya</label>
                            <select class="form-select" id="expenseCategory" required>
                                <option value="">Pilih Kategori</option>
                                <option value="bahan_baku">Bahan Baku</option>
                                <option value="operasional">Operasional</option>
                                <option value="packaging">Packaging</option>
                                <option value="transport">Transport</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="expenseDescription" class="form-label required-field">Deskripsi Pengeluaran</label>
                            <input type="text" class="form-control" id="expenseDescription" placeholder="Contoh: Pembelian kain katun untuk kaos batch 4" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="expenseAmount" class="form-label required-field">Jumlah (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="expenseAmount" placeholder="750000" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="expenseSupplier" class="form-label">Supplier/Penyedia</label>
                            <input type="text" class="form-control" id="expenseSupplier" placeholder="Nama supplier (opsional)">
                        </div>
                        <div class="col-12 mb-3">
                            <label for="expenseNotes" class="form-label">Catatan Tambahan</label>
                            <textarea class="form-control" id="expenseNotes" rows="2" placeholder="Catatan atau keterangan tambahan..."></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="expenseReceipt" class="form-label">Bukti Pengeluaran</label>
                            <input type="file" class="form-control" id="expenseReceipt" accept=".pdf,.jpg,.png">
                            <small class="text-muted">Upload bukti pembayaran (foto struk, invoice, dll)</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Simpan Biaya
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Biaya -->
<div class="modal fade" id="editExpenseModal" tabindex="-1" aria-labelledby="editExpenseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editExpenseModalLabel">
                    <i class="bi bi-pencil me-2"></i>Edit Biaya Produksi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="editExpenseDate" class="form-label required-field">Tanggal Pengeluaran</label>
                            <input type="date" class="form-control" id="editExpenseDate" value="2024-12-05" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editExpenseCategory" class="form-label required-field">Kategori Biaya</label>
                            <select class="form-select" id="editExpenseCategory" required>
                                <option value="bahan_baku" selected>Bahan Baku</option>
                                <option value="operasional">Operasional</option>
                                <option value="packaging">Packaging</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="editExpenseDescription" class="form-label required-field">Deskripsi Pengeluaran</label>
                            <input type="text" class="form-control" id="editExpenseDescription" value="Pembelian kain katun untuk kaos" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editExpenseAmount" class="form-label required-field">Jumlah (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="editExpenseAmount" value="750000" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Update Biaya
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .badge {
        padding: 0.35rem 0.75rem;
        font-weight: 500;
    }

    .table th {
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
    }

    .rounded-circle {
        font-size: 0.9rem;
    }
</style>
@endsection
