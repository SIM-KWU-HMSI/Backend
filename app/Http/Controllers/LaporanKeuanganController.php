<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductionExpense;
use Illuminate\Support\Facades\DB;

class LaporanKeuanganController extends Controller
{
    public function index()
    {
        // Pendapatan Kotor = SUM(total_amount) dari orders
        $pendapatanKotor = Order::where('status', '!=', 'Cancelled')
            ->sum('total_amount');

        // Pengeluaran = SUM(amount) dari production_expenses
        $totalPengeluaran = ProductionExpense::sum('amount');

        // Laba Bersih
        $labaBersih = $pendapatanKotor - $totalPengeluaran;

        return view('admin.laporan_keuangan.index', compact(
            'pendapatanKotor',
            'totalPengeluaran',
            'labaBersih'
        ));
    }
}
