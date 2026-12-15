<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'transaction_id',
        'midtrans_order_id',
        'payment_type',
        'amount',
        'status',
        'snap_token',
        'redirect_url',
        'payment_url',
        'midtrans_response',
        'va_number',
        'bank_name',
        'qr_code_url',
        'paid_at',
        'expired_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'expired_at' => 'datetime',
    ];

    /**
     * Label metode pembayaran untuk ditampilkan ke pelanggan.
     * Kanal Snap mengisi payment_type dengan tipe asli Midtrans
     * (bank_transfer, gopay, shopeepay, credit_card, ...), sementara
     * halaman pembayaran memakai kunci grup: qris, bank_transfer, ewallet.
     */
    public static function methodLabels(): array
    {
        return [
            'qris' => 'QRIS',
            'bank_transfer' => 'Transfer Bank (Virtual Account)',
            'ewallet' => 'E-Wallet',
            'gopay' => 'GoPay',
            'shopeepay' => 'ShopeePay',
            'credit_card' => 'Kartu Kredit / Debit',
            'echannel' => 'Mandiri Bill Payment',
            'cstore' => 'Gerai Retail',
            'akulaku' => 'Akulaku',
            'pending' => 'Belum dipilih',
        ];
    }

    public function methodLabel(): string
    {
        $type = (string) $this->payment_type;

        return self::methodLabels()[$type]
            ?? ($type !== '' && $type !== '0' ? ucwords(str_replace('_', ' ', $type)) : 'Belum dipilih');
    }

    /**
     * order_id yang harus dipakai saat memanggil/mengecek Midtrans untuk
     * charge yang sedang aktif (QRIS memakai nomornya sendiri).
     */
    public function midtransOrderId(): string
    {
        return (string) ($this->midtrans_order_id ?: $this->transaction_id);
    }

    /**
     * Payload QRIS (EMVCo) hasil charge Core API, disimpan di midtrans_response.
     */
    public function qrString(): ?string
    {
        $payload = json_decode((string) $this->midtrans_response, true);

        return is_array($payload) ? ($payload['qr_string'] ?? null) : null;
    }

    /**
     * QRIS sudah dibuat dan masih menunggu pembayaran.
     */
    public function hasActiveQris(): bool
    {
        return $this->status === 'pending' && filled($this->qr_code_url);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function isSuccess(): bool
    {
        return $this->status === 'settlement';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isExpired(): bool
    {
        return $this->status === 'expire' ||
               ($this->expired_at && $this->expired_at->isPast());
    }
}
