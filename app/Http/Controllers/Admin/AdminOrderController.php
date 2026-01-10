<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    /**
     * Admin lihat semua pesanan masuk
     */
    public function index()
    {
        $orders = Order::with(['user', 'orderDetails.product'])
            ->latest()
            ->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Admin update status pesanan (manual pilih status)
     */
    public function updateStatus(Request $request, Order $order)
    {
        // proteksi: hanya admin
        if (session('user_role') !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'status' => ['required', 'in:Pending,Diproses,Dikirim,Selesai,Dibatalkan'],
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    /**
     * ✅ Admin ubah status Pending -> Dikirim (klik tombol "Kirim")
     */
    public function kirim(Order $order)
    {
        // proteksi: hanya admin
        if (session('user_role') !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        // hanya boleh kirim kalau status masih Pending
        if ($order->status !== 'Pending') {
            return back()->with('error', 'Pesanan hanya bisa dikirim jika status masih Pending.');
        }

        $order->update([
            'status' => 'Dikirim'
        ]);

        return back()->with('success', 'Pesanan berhasil diubah menjadi Dikirim.');
    }
}
