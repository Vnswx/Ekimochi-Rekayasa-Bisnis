<?php

namespace App\Http\Controllers;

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
     * Simpan ulasan. Hanya user yang pernah membeli produk tsb yang boleh.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|between:1,5',
            'review' => 'required|string|min:10|max:2000',
        ]);

        $user = auth()->user();

        // Hanya pembeli produk ini yang boleh mengulas
        if (! $user->hasPurchased($validated['product_id'])) {
            return back()->with('error', 'Anda hanya dapat mengulas produk yang pernah Anda beli.');
        }

        $exists = Testimonial::where('user_id', $user->id)
            ->where('product_id', $validated['product_id'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Anda sudah mengulas produk ini.');
        }

        Testimonial::create([
            'user_id' => $user->id,
            'product_id' => $validated['product_id'],
            'rating' => $validated['rating'],
            'review' => $validated['review'],
        ]);

        return back()->with('success', 'Terima kasih! Ulasan Anda telah dipublikasikan.');
    }
}
