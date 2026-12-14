<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Daftar wishlist user yang login.
     */
    public function index(): View
    {
        $wishlists = Wishlist::with(['product' => fn ($q) => $q->with('category')])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('wishlist.index', compact('wishlists'));
    }

    /**
     * Simpan produk ke wishlist.
     */
    public function store(Request $request, Product $product)
    {
        Wishlist::firstOrCreate([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Produk disimpan ke wishlist.');
    }

    /**
     * Hapus produk dari wishlist.
     */
    public function destroy(Request $request, Product $product)
    {
        Wishlist::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->delete();

        return back()->with('success', 'Produk dihapus dari wishlist.');
    }

    /**
     * Pindahkan produk dari wishlist ke keranjang, lalu hapus dari wishlist.
     */
    public function moveToCart(Request $request, Product $product)
    {
        $cart = session('cart', []);
        $cart[$product->id] = ($cart[$product->id] ?? 0) + 1;
        session(['cart' => $cart]);

        Wishlist::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->delete();

        return redirect()->route('cart.index')->with('success', "{$product->name} dipindahkan ke keranjang.");
    }
}
