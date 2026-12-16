<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'order_type',
        'outlet_id',
        'outlet_table_id',
        'courier_id',
        'tracking_number',
        'user_id',
        'access_token',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'subtotal',
        'shipping_cost',
        'delivery_distance',
        'total_amount',
        'estimated_ready_time',
        'status',
        'notes',
        'promo_id',
        'promo_name',
        'discount_amount',
        'received_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'delivery_distance' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'estimated_ready_time' => 'datetime',
        'received_at' => 'datetime',
    ];

    // Status resmi pesanan (selaras dengan PaymentController & tampilan):
    // pending -> processing -> completed, plus shipped (kurir) dan cancelled.
    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_SHIPPED = 'shipped';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public static function orderStatusLabels(): array
    {
        return [
            self::STATUS_PENDING => 'Menunggu Pembayaran',
            self::STATUS_PROCESSING => 'Dibayar',
            self::STATUS_SHIPPED => 'Dikirim',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
        ];
    }

    public static function statusLabel(string $status): string
    {
        return self::orderStatusLabels()[$status] ?? ucfirst($status);
    }

    public static function generateOrderNumber(): string
    {
        $date = date('Ymd');
        $lastOrder = self::whereDate('created_at', today())->latest()->first();
        $number = $lastOrder ? (int) substr($lastOrder->order_number, -3) + 1 : 1;
        
        return 'INV-' . $date . '-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Otorisasi akses order untuk pemilik akun maupun tamu:
     * - order punya user  -> hanya pemiliknya (user_id cocok dengan yang login).
     * - order tamu (user_id null) -> token session harus cocok dengan
     *   access_token (dibuat saat checkout tanpa login).
     */
    public function accessibleBy(?int $userId, array $guestTokens): bool
    {
        if ($this->user_id !== null) {
            return $userId !== null && $this->user_id === $userId;
        }

        $token = $guestTokens[$this->id] ?? null;

        return is_string($token)
            && is_string($this->access_token)
            && hash_equals($this->access_token, $token);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }

    public function outletTable(): BelongsTo
    {
        return $this->belongsTo(OutletTable::class);
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(ShippingCourier::class);
    }

    public function returns(): HasMany
    {
        return $this->hasMany(ReturnRequest::class);
    }

    public function isPaid(): bool
    {
        return $this->payment && $this->payment->status === 'settlement';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isDineIn(): bool
    {
        return $this->order_type === 'dine_in';
    }

    public function isTakeAway(): bool
    {
        return $this->order_type === 'take_away';
    }

    public function isDelivery(): bool
    {
        return $this->order_type === 'delivery';
    }
}
