<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Tombol "Pesan" (langsung 1 produk)
     */
    public function store(Request $request)
    {
        // jika belum login
        if (!auth()->check()) {
            return redirect('/login')
                ->with('error', 'Silakan login dulu untuk memesan.');
        }

        $validated = $request->validate([
            'product_id'     => ['required', 'integer', 'exists:products,id'],
            'quantity'       => ['nullable', 'integer', 'min:1'],
            'shipping_addr'  => ['nullable', 'string', 'max:255'],
        ]);

        $qty = $validated['quantity'] ?? 1;

        return DB::transaction(function () use ($validated, $qty) {

            // 🔒 Lock produk supaya stok aman
            $product = Product::where('id', $validated['product_id'])
                ->lockForUpdate()
                ->first();

            if (!$product) {
                return back()->with('error', 'Produk tidak ditemukan.');
            }

            if ($product->stock < $qty) {
                return back()->with('error', 'Stok tidak cukup.');
            }

            $subtotal = $product->price * $qty;

            // ✅ Buat order
            $order = Order::create([
                'user_id'        => auth()->id(),
                'total_amount'   => $subtotal,
                'status'         => 'Pending',
                'shipping_addr'  => $validated['shipping_addr'] ?? null,
            ]);

            // ✅ Buat order detail
            OrderDetail::create([
                'order_id'   => $order->id,
                'product_id' => $product->id,
                'quantity'   => $qty,
                'subtotal'   => $subtotal,
            ]);

            // ✅ Kurangi stok
            $product->decrement('stock', $qty);

            return redirect('/catalog')
                ->with('success', 'Pesanan berhasil dibuat!');
        });
    }

    /**
     * 🔹 DAFTAR PESANAN USER YANG SEDANG LOGIN
     */
    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders.my', compact('orders'));
    }

    /**
     * Form edit pesanan (HANYA jika status Pending)
     */
    public function edit(Order $order)
    {
        if ($order->status !== 'Pending') {
            abort(403, 'Pesanan tidak bisa diubah karena sudah diproses.');
        }

        if ($order->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        return view('user.orders.edit', compact('order'));
    }

    /**
     * Update pesanan (alamat) – HANYA jika status Pending
     */
    public function update(Request $request, Order $order)
    {
        if ($order->status !== 'Pending') {
            abort(403, 'Pesanan tidak bisa diubah karena sudah diproses.');
        }

        if ($order->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'shipping_addr' => ['required', 'string', 'max:255'],
        ]);

        $order->update([
            'shipping_addr' => $request->shipping_addr,
        ]);

        return redirect()
            ->route('orders.edit', $order->id)
            ->with('success', 'Alamat pengiriman berhasil diperbarui.');
    }
}
