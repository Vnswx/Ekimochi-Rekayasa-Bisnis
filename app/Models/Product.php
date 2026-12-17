<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'category_id',
        'description',
        'price',
        'stock',
        'unit',
        'image',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    /**
     * Sertakan image_url (accessor) saat model diserialisasi
     * (toArray/JSON), misalnya ke session paket custom.
     */
    protected $appends = ['image_url'];

    /**
     * Get the category that owns the product.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'images/')) {
            return asset($this->image);
        }

        return asset('storage/' . $this->image);
    }

    public function testimonials(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Testimonial::class);
    }

    public function wishlists(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Rata-rata rating produk (0 bila belum ada ulasan).
     * Memakai nilai eager-load (withAggregate) bila ada agar tidak N+1.
     */
    public function getAvgRatingAttribute(): float
    {
        if (array_key_exists('avg_rating', $this->attributes)) {
            return round((float) ($this->attributes['avg_rating'] ?? 0), 1);
        }

        return round((float) ($this->testimonials()->avg('rating') ?? 0), 1);
    }

    /**
     * Jumlah ulasan produk.
     */
    public function getRatingCountAttribute(): int
    {
        if (array_key_exists('rating_count', $this->attributes)) {
            return (int) ($this->attributes['rating_count'] ?? 0);
        }

        return $this->testimonials()->count();
    }
}
