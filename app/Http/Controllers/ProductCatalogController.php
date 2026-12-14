<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductCatalogController extends Controller
{
    /**
     * Display product catalog with search, filter, and sorting.
     */
    public function index(Request $request): View
    {
        $query = Product::with('category')->where('status', 'active');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by stock availability
        if ($request->filled('stock')) {
            if ($request->stock === 'available') {
                $query->where('stock', '>', 0);
            } elseif ($request->stock === 'out') {
                $query->where('stock', 0);
            }
        }

        // Sorting
        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            default: // latest
                $query->orderBy('created_at', 'desc');
                break;
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('products')->get();

        // Promo aktif (untuk tampilan diskon di katalog)
        $activePromos = Promo::active()->orderBy('created_at', 'desc')->get();
        $activePromo = $activePromos->first();

        return view('catalog.index', compact('products', 'categories', 'activePromos', 'activePromo'));
    }

    /**
     * Display product detail.
     */
    public function show(Product $product): View
    {
        // Only show active products
        if ($product->status !== 'active') {
            abort(404);
        }

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->limit(4)
            ->get();

        // Promo aktif (untuk tampilan diskon di halaman detail)
        $activePromo = Promo::active()->orderBy('created_at', 'desc')->first();

        // Data ulasan + status pembelian user untuk form testimoni
        $product->loadCount('testimonials')->loadAvg('testimonials', 'rating');
        $product->load(['testimonials.user']);
        $userHasReviewed = auth()->check()
            && $product->testimonials->contains('user_id', auth()->id());
        $userHasPurchased = auth()->check() && auth()->user()->hasPurchased($product->id);
        $inWishlist = auth()->check()
            && \App\Models\Wishlist::where('user_id', auth()->id())
                ->where('product_id', $product->id)
                ->exists();
        $canReview = auth()->check() && \App\Models\Order::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
            ->exists();

        return view('catalog.show', compact(
            'product',
            'relatedProducts',
            'activePromo',
            'userHasReviewed',
            'userHasPurchased',
            'inWishlist',
            'canReview'
        ));
    }
}
