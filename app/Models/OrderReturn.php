<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderReturn extends Model
{
    use HasFactory;

    protected $table = 'returns';

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'return_number',
        'order_id',
        'user_id',
        'reason',
        'description',
        'status',
        'refund_amount',
        'admin_note',
        'refunded_at',
    ];

    protected $casts = [
        'refund_amount' => 'decimal:2',
        'refunded_at' => 'datetime',
    ];

    public static function statusLabels(): array
    {
        return [
            self::STATUS_PENDING => 'Menunggu',
            self::STATUS_APPROVED => 'Disetujui',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_COMPLETED => 'Refund Selesai',
        ];
    }

    public static function generateReturnNumber(): string
    {
        return 'RET-' . date('Ymd') . '-' . str_pad((string) (self::whereDate('created_at', today())->count() + 1), 3, '0', STR_PAD_LEFT);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Jendela retur: order selesai dan masih dalam 24 jam sejak selesai
     * (sesuai FAQ: produk rusak/cacat, full refund dengan bukti dalam 24 jam).
     */
    public static function isWithinReturnWindow(Order $order): bool
    {
        if ($order->status !== Order::STATUS_DONE) {
            return false;
        }

        $doneAt = $order->updated_at ?? $order->created_at;

        return $doneAt->gte(now()->subHours(24));
    }
}
