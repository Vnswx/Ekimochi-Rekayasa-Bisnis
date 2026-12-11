<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function store(Request $request, Product $product)
    {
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