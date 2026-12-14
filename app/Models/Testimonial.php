<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'rating',
        'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Produk yang pernah dibeli user (order lunas) dan belum diulas.
     */
    public static function purchasableProductsFor(int $userId): \Illuminate\Support\Collection
    {
        return Product::where('status', 'active')
            ->whereIn('id', function ($q) use ($userId) {
                $q->select('order_items.product_id')
                    ->from('order_items')
                    ->join('orders', 'orders.id', '=', 'order_items.order_id')
                    ->join('payments', 'payments.order_id', '=', 'orders.id')
                    ->where('orders.user_id', $userId)
                    ->where('order_items.product_id', '<>', null)
                    ->where('orders.status', '<>', Order::STATUS_CANCELLED)
                    ->where('payments.status', 'settlement');
            })
            ->whereDoesntHave('testimonials', fn ($q) => $q->where('user_id', $userId))
            ->with('category')
            ->get();
    }
}
