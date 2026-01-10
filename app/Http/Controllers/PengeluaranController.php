<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $pengeluarans = Pengeluaran::query()
            ->when($q, function ($query) use ($q) {
                $query->where('kategori', 'like', "%$q%")
                      ->orWhere('deskripsi', 'like', "%$q%")
                      ->orWhere('jenis', 'like', "%$q%");
            })
            ->orderByDesc('tanggal')
            ->paginate(10)
            ->withQueryString();

        $total = Pengeluaran::query()
            ->when($q, function ($query) use ($q) {
                $query->where('kategori', 'like', "%$q%")
                      ->orWhere('deskripsi', 'like', "%$q%")
                      ->orWhere('jenis', 'like', "%$q%");
            })
            ->sum('jumlah');

        return view('pengeluarans.index', compact('pengeluarans', 'total', 'q'));
    }

    public function create()
    {
        return view('pengeluarans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', 'in:operasional,produksi'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'jumlah' => ['required', 'integer', 'min:0'],
            'metode_pembayaran' => ['nullable', 'string', 'max:50'],
            'bukti' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        if ($request->hasFile('bukti')) {
            $validated['bukti'] = $request->file('bukti')->store('bukti_pengeluaran', 'public');
        }

        Pengeluaran::create($validated);

        return redirect()->route('pengeluarans.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    public function show(Pengeluaran $pengeluaran)
    {
        return view('pengeluarans.show', compact('pengeluaran'));
    }

    public function edit(Pengeluaran $pengeluaran)
    {
        return view('pengeluarans.edit', compact('pengeluaran'));
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', 'in:operasional,produksi'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'jumlah' => ['required', 'integer', 'min:0'],
            'metode_pembayaran' => ['nullable', 'string', 'max:50'],
            'bukti' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        if ($request->hasFile('bukti')) {
            // hapus file lama jika ada
            if ($pengeluaran->bukti) {
                Storage::disk('public')->delete($pengeluaran->bukti);
            }
            $validated['bukti'] = $request->file('bukti')->store('bukti_pengeluaran', 'public');
        }

        $pengeluaran->update($validated);

        return redirect()->route('pengeluarans.index')
            ->with('success', 'Pengeluaran berhasil diupdate.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        if ($pengeluaran->bukti) {
            Storage::disk('public')->delete($pengeluaran->bukti);
        }

        $pengeluaran->delete();

        return redirect()->route('pengeluarans.index')
            ->with('success', 'Pengeluaran berhasil dihapus.');
    }
}
