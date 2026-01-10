<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $cart = session('cart', []);
        if (count($cart) === 0) {
            return back()->with('error', 'Keranjang kosong.');
        }

        // Fokus fitur pesan dulu: clear cart
        session()->forget('cart');

        return redirect()->route('catalog')->with('success', 'Checkout berhasil.');
    }
}
