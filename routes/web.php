<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\LaporanKeuanganController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\ProductionTransactionExportController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Models\Order;

/*
|--------------------------------------------------------------------------
| Halaman Umum
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Order (Pesanan Lama)
|--------------------------------------------------------------------------
*/
Route::post('/order', [OrderController::class, 'store'])->name('order.store');
Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])->name('orders.edit');
Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');

/*
|--------------------------------------------------------------------------
| Middleware Auth Session
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.session'])->group(function () {

    /*
    |----------------------------------------------------------------------
    | USER
    |----------------------------------------------------------------------
    */
    Route::get('/catalog', function () {
        return view('user.catalog.index');
    })->name('catalog');

    Route::get('/dashboard', function () {
        return view('dashboard.user');
    })->name('dashboard');

    /*
    |----------------------------------------------------------------------
    | 🛒 CART
    |----------------------------------------------------------------------
    */
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

    // ✅ FIX: Ini route yang bikin tombol Pesan jalan walau products masih kosong
    Route::get('/cart/add/{id}', function ($id) {

        $cart = session('cart', []);

        // kalau item belum ada, bikin dummy
        if (!isset($cart[$id])) {
            $cart[$id] = [
                'id' => (int)$id,
                'name' => 'Produk #' . $id,
                'price' => 10000, // harga dummy
                'qty' => 0,
            ];
        }

        // tambah qty
        $cart[$id]['qty'] = ($cart[$id]['qty'] ?? 0) + 1;

        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Produk masuk keranjang.');
    })->name('cart.add');

    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    /*
    |----------------------------------------------------------------------
    | CHECKOUT
    |----------------------------------------------------------------------
    */
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    /*
    |----------------------------------------------------------------------
    | ADMIN
    |----------------------------------------------------------------------
    */
    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', function () {
            if (session('user_role') !== 'admin') {
                return redirect('/dashboard');
            }

            $orders = Order::with('user')->latest()->take(5)->get();
            return view('dashboard.admin', compact('orders'));
        })->name('dashboard');

        Route::resource('products', ProductController::class);
        Route::resource('pengeluarans', PengeluaranController::class);

        Route::get('/laporan-keuangan', [LaporanKeuanganController::class, 'index'])->name('laporan-keuangan');

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
        Route::patch('/orders/{order}/kirim', [AdminOrderController::class, 'kirim'])->name('orders.kirim');

        Route::get('/production-transactions/export-excel', [ProductionTransactionExportController::class, 'excel'])->name('production-transactions.excel');
        Route::get('/production-transactions/export-pdf', [ProductionTransactionExportController::class, 'pdf'])->name('production-transactions.pdf');
    });
});
