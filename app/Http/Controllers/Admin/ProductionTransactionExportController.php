<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ProductionTransactionsExport;
use App\Http\Controllers\Controller;
use App\Models\ProductionExpense;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ProductionTransactionExportController extends Controller
{
    // Export Excel
    public function excel()
    {
        if (session('user_role') !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        return Excel::download(new ProductionTransactionsExport, 'transaksi-produksi.xlsx');
    }

    // Export PDF
    public function pdf()
    {
        if (session('user_role') !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $data = ProductionExpense::latest()->get();

        $pdf = Pdf::loadView('admin.production_transactions.pdf', [
            'data' => $data
        ])->setPaper('A4', 'portrait');

        return $pdf->download('transaksi-produksi.pdf');
    }
}
