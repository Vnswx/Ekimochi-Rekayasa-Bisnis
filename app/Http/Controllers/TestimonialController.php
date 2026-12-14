<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    /**
     * Daftar testimoni pelanggan (publik).
     */
    public function index(): View
    {
        $testimonials = Testimonial::with(['user', 'product'])
            ->latest()
            ->paginate(12);

        $avgRating = round((float) Testimonial::avg('rating') ?? 0, 1);
        $totalReviews = Testimonial::count();

        $purchasableProducts = auth()->check()
            ? Testimonial::purchasableProductsFor(auth()->id())
            : collect();

        return view('testimonials.index', compact(
            'testimonials',
            'avgRating',
            'totalReviews',
            'purchasableProducts'
        ));
    }

    /**
     * Simpan ulasan. Hanya pembeli yang sudah menerima produk ini yang boleh.
     * Mendukung dua bentuk: POST /products/{product}/testimoni (binding)
     * dan POST /testimonials dengan product_id di body.
     */
    public function store(Request $request, ?Product $product = null)
    {
        if (! $product) {
            $validated = $request->validate([
                'product_id' => 'required|exists:products,id',
            ]);
            $product = Product::findOrFail($validated['product_id']);
        }

        // Hanya pembeli yang punya pesanan completed berisi produk ini
        $bought = Order::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
            ->exists();

        abort_unless($bought, 403, 'Hanya pembeli yang sudah menerima produk ini yang bisa mengulas.');

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Testimonial::updateOrCreate(
            ['user_id' => auth()->id(), 'product_id' => $product->id],
            ['rating' => $validated['rating'], 'comment' => $validated['comment'] ?? null]
        );

        return back()->with('success', 'Ulasan berhasil disimpan. Terima kasih!');
    }
}
