<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductionExpense; // sesuaikan nama model kamu
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    // READ: list pengeluaran
    public function index()
    {
        $expenses = ProductionExpense::latest()->paginate(10);
        return view('admin.expenses.index', compact('expenses'));
    }

    // CREATE: form tambah pengeluaran
    public function create()
    {
        return view('admin.expenses.create');
    }

    // STORE: simpan pengeluaran baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'      => ['required', 'date'],
            'kategori'     => ['required', 'string', 'max:100'], // operasional/produksi/dll
            'keterangan'   => ['nullable', 'string', 'max:255'],
            'jumlah'       => ['required', 'numeric', 'min:0'],
        ]);

        ProductionExpense::create($validated);

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    // EDIT: form edit pengeluaran
    public function edit(ProductionExpense $expense)
    {
        return view('admin.expenses.edit', compact('expense'));
    }

    // UPDATE: update data pengeluaran
    public function update(Request $request, ProductionExpense $expense)
    {
        $validated = $request->validate([
            'tanggal'      => ['required', 'date'],
            'kategori'     => ['required', 'string', 'max:100'],
            'keterangan'   => ['nullable', 'string', 'max:255'],
            'jumlah'       => ['required', 'numeric', 'min:0'],
        ]);

        $expense->update($validated);

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Pengeluaran berhasil diupdate.');
    }

    // DELETE: hapus pengeluaran
    public function destroy(ProductionExpense $expense)
    {
        $expense->delete();

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Pengeluaran berhasil dihapus.');
    }
}
