<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $stock = (int) ($product->stock ?? 0);
        if ($stock <= 0) {
            return back()->with('error', 'Stok habis.');
        }

        $cart = session('cart', []);
        $currentQty = $cart[$id]['qty'] ?? 0;
        $newQty = $currentQty + 1;

        if ($newQty > $stock) {
            return back()->with('error', 'Qty melebihi stok.');
        }

        $cart[$id] = [
            'id' => $product->id,
            'name' => $product->name ?? $product->nama_produk ?? 'Produk',
            'price' => (int) ($product->price ?? $product->harga ?? 0),
            'qty' => $newQty,
        ];

        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Produk masuk keranjang.');
    }

    public function update(Request $request, $id)
    {
        $cart = session('cart', []);
        if (!isset($cart[$id])) return back();

        $qty = max(1, (int) $request->input('qty', 1));

        $product = Product::findOrFail($id);
        $stock = (int) ($product->stock ?? 0);

        if ($qty > $stock) {
            return back()->with('error', 'Qty melebihi stok.');
        }

        $cart[$id]['qty'] = $qty;
        session(['cart' => $cart]);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(Request $request, $id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Item dihapus.');
    }
}
