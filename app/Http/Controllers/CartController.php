<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);
        $cart = $request->session()->get('cart', []);
        $quantity = ($cart[$product->productID] ?? 0) + $validated['quantity'];

        if ($product->stock < 1 || $quantity > $product->stock) {
            return back()->withErrors(['cart' => 'Jumlah yang dipilih melebihi stok tersedia.']);
        }

        $cart[$product->productID] = $quantity;
        $request->session()->put('cart', $cart);

        return redirect()->route('products.index')->with('cart_status', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        if ($validated['quantity'] > $product->stock) {
            return back()->withErrors(['cart' => 'Jumlah yang dipilih melebihi stok tersedia.']);
        }

        $cart = $request->session()->get('cart', []);
        $cart[$product->productID] = $validated['quantity'];
        $request->session()->put('cart', $cart);

        return back()->with('cart_status', 'Keranjang diperbarui.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->productID]);
        $request->session()->put('cart', $cart);

        return back()->with('cart_status', 'Produk dihapus dari keranjang.');
    }
}
