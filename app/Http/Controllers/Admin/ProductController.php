<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $products = Product::query()
            ->when($q, function ($query) use ($q) {
                $query->where('name', 'like', "%$q%")
                      ->orWhere('category', 'like', "%$q%")
                      ->orWhere('description', 'like', "%$q%");
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('products', 'q'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'category' => ['nullable','string','max:255'],
            'description' => ['nullable','string'],
            'price' => ['required','integer','min:0'],
            'stock' => ['required','integer','min:0'],
            'image_url' => ['nullable','string','max:255'],
            'is_promo' => ['nullable','boolean'],
        ]);

        // ✅ SET BOOLEAN (FINAL & BENAR)
        $validated['is_promo'] = $request->boolean('is_promo');

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'category' => ['nullable','string','max:255'],
            'description' => ['nullable','string'],
            'price' => ['required','integer','min:0'],
            'stock' => ['required','integer','min:0'],
            'image_url' => ['nullable','string','max:255'],
            'is_promo' => ['nullable','boolean'],
        ]);

        // ✅ SET BOOLEAN (FINAL & BENAR)
        $validated['is_promo'] = $request->boolean('is_promo');

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diupdate.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    // Optional
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }
}
