<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReturnRequest extends Model
{
    protected $table = 'returns';

    // Batas pengajuan: 24 jam setelah pesanan diterima (sesuai FAQ)
    public const WINDOW_HOURS = 24;

    protected $fillable = [
        'order_id', 'payment_id', 'user_id', 'type', 'reason', 'photo_path',
        'received_at', 'status', 'refund_amount', 'refund_status', 'admin_note',
        'stock_restored',
    ];

    protected $casts = [
        'received_at' => 'datetime',
        'refund_amount' => 'decimal:2',
        'stock_restored' => 'boolean',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isActive(): bool
    {
        return in_array($this->status, ['diajukan', 'disetujui'], true);
    }
}