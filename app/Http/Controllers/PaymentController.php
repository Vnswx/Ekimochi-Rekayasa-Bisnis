<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    /** Kunci grup metode pembayaran yang dipakai halaman pembayaran. */
    public const METHOD_QRIS = 'qris';
    public const METHOD_VA = 'va';
    public const METHOD_EWALLET = 'ewallet';
    public const METHOD_ALL = 'all';

    /** Masa berlaku QR QRIS (menit) yang diminta ke Midtrans. */
    private const QRIS_EXPIRY_MINUTES = 15;

    /**
     * Peta tipe kanal Midtrans (nilai balikan API & webhook) ke kunci grup
     * metode pembayaran yang ditampilkan halaman pembayaran.
     */
    private const TYPE_TO_METHOD = [
        'qris' => self::METHOD_QRIS,
        'qris_customer_present' => self::METHOD_QRIS,
        'bank_transfer' => self::METHOD_VA,
        'echannel' => self::METHOD_VA,
        'bca_va' => self::METHOD_VA,
        'bni_va' => self::METHOD_VA,
        'bri_va' => self::METHOD_VA,
        'permata_va' => self::METHOD_VA,
        'other_va' => self::METHOD_VA,
        'gopay' => self::METHOD_EWALLET,
        'shopeepay' => self::METHOD_EWALLET,
    ];

    public function __construct()
    {
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = (bool) config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = (bool) config('midtrans.is_sanitized');
        \Midtrans\Config::$is3ds = (bool) config('midtrans.is_3ds');
    }

    /**
     * Daftar pilihan metode pembayaran untuk halaman pembayaran.
     * `enabled_payments` adalah daftar kanal Midtrans per grup, dipakai untuk
     * membuat Snap token yang sudah difilter sesuai pilihan pelanggan.
     * Urutan array = urutan tampil di halaman.
     */
    public static function paymentMethods(): array
    {
        return [
            self::METHOD_QRIS => [
                'label' => 'QRIS',
                'tagline' => 'Scan sekali, langsung lunas',
                'description' => 'Bayar dari aplikasi apa pun yang berlogo QRIS: GoPay, OVO, DANA, ShopeePay, LinkAja, BCA mobile, dan m-banking lainnya.',
                'icon' => 'fa-solid fa-qrcode',
                'badge' => 'Instan',
                'note' => 'QR code tampil langsung di halaman ini',
                'enabled_payments' => ['qris'],
            ],
            self::METHOD_VA => [
                'label' => 'Transfer Bank (Virtual Account)',
                'tagline' => 'Nomor VA otomatis',
                'description' => 'Dapat nomor Virtual Account BCA, BNI, BRI, Permata, atau Mandiri untuk ditransfer dari m-banking/ATM.',
                'icon' => 'fa-solid fa-building-columns',
                'badge' => null,
                'note' => 'Selesaikan transfer sebelum batas waktu',
                'enabled_payments' => ['bca_va', 'bni_va', 'bri_va', 'permata_va', 'echannel', 'other_va'],
            ],
            self::METHOD_EWALLET => [
                'label' => 'E-Wallet',
                'tagline' => 'GoPay & ShopeePay',
                'description' => 'Bayar langsung dari saldo aplikasi GoPay atau ShopeePay tanpa perlu scan QR.',
                'icon' => 'fa-solid fa-wallet',
                'badge' => null,
                'note' => 'Jendela pembayaran Midtrans akan terbuka',
                'enabled_payments' => ['gopay', 'shopeepay'],
            ],
        ];
    }

    /**
     * Semua kanal yang kami tampilkan, dipakai untuk Snap token awal
     * (dibuat saat checkout sebelum pelanggan memilih metode).
     */
    private static function defaultEnabledPayments(): array
    {
        $enabled = [];

        foreach (self::paymentMethods() as $method) {
            $enabled = array_merge($enabled, $method['enabled_payments']);
        }

        return array_values(array_unique($enabled));
    }

    /**
     * Buat payment dan dapatkan Snap token
     */
    public function create(Request $request, Order $order)
    {
        if (! $this->canAccessOrder($order)) {
            abort(403, 'Unauthorized access to order');
        }

        if ($order->status === 'cancelled') {
            return redirect()->route('catalog.index')->with('error', 'Pesanan ini sudah dibatalkan.');
        }

        if ($order->payment && ($order->isPaid() || $order->payment->isPending())) {
            return redirect()->route('payment.show', $order->payment);
        }

        try {
            $transactionId = 'TRX-' . $order->order_number . '-' . time();

            $params = $this->snapParams($order, $transactionId, self::defaultEnabledPayments());

            $snapToken = \Midtrans\Snap::getSnapToken($params);

            $payment = Payment::create([
                'order_id' => $order->id,
                'transaction_id' => $transactionId,
                'payment_type' => 'pending',
                'amount' => $order->total_amount,
                'status' => 'pending',
                'snap_token' => $snapToken,
                'expired_at' => now()->addHours(24),
            ]);

            return redirect()->route('payment.show', $payment);

        } catch (\Throwable $e) {
            // Throwable, bukan Exception: kegagalan library Midtrans di level PHP
            // (mis. ekstensi curl tidak aktif -> Error "undefined function
            // Midtrans\curl_init()") bukan Exception, sehingga dulu lolos jadi 500.
            Log::error('Midtrans payment creation failed: ' . $e->getMessage());

            return back()->with('error', 'Gagal membuat pembayaran. ' . (config('app.debug') ? $e->getMessage() : 'Silakan coba lagi.'));
        }
    }

    /**
     * Tampilkan halaman payment
     */
    public function show(Payment $payment)
    {
        $order = $payment->order;

        if (! $this->canAccessOrder($order)) {
            abort(403);
        }

        $methods = self::paymentMethods();
        $activeMethod = $this->activeMethodKey($payment);

        return view('payment.show', compact('payment', 'order', 'methods', 'activeMethod'));
    }

    /**
     * Pelanggan memilih metode pembayaran.
     *
     * - QRIS  : langsung dibuatkan QR lewat Midtrans Core API sehingga QR bisa
     *           ditampilkan di halaman ini (tanpa popup).
     * - lainnya: Snap token dibuat ulang dan difilter ke kanal grup tersebut,
     *           lalu jendela pembayaran Midtrans dibuka otomatis.
     */
    public function chooseMethod(Request $request, Payment $payment)
    {
        $order = $payment->order;

        if (! $this->canAccessOrder($order)) {
            abort(403);
        }

        $validated = $request->validate([
            'method' => 'required|in:' . implode(',', array_merge(array_keys(self::paymentMethods()), [self::METHOD_ALL])),
        ], [], ['method' => 'metode pembayaran']);

        $method = $validated['method'];

        if (! $payment->isPending()) {
            return redirect()->route('payment.show', $payment)
                ->with('error', 'Pembayaran ini sudah tidak menunggu pembayaran.');
        }

        if ($method === self::METHOD_ALL) {
            return $this->startSnapPayment($payment, $order, null, 'Semua metode pembayaran');
        }

        if ($method === self::METHOD_QRIS) {
            $failure = $this->startQrisCharge($payment, $order);

            if ($failure === null) {
                return redirect()->route('payment.show', $payment)
                    ->with('success', 'QRIS siap. Pindai QR code berikut untuk menyelesaikan pembayaran.')
                    ->with('chosen_method', self::METHOD_QRIS);
            }

            // QRIS langsung tidak tersedia -> pelanggan tetap bisa bayar QRIS
            // lewat jendela Midtrans, jadi jangan matikan pilihannya.
            return $this->startSnapPayment($payment, $order, ['qris'], 'QRIS', $failure);
        }

        $config = self::paymentMethods()[$method];

        return $this->startSnapPayment($payment, $order, $config['enabled_payments'], $config['label']);
    }

    /**
     * Webhook dari Midtrans
     */
    public function notification(Request $request)
    {
        // Verifikasi signature Midtrans (SHA-512)
        $expected = hash('sha512',
            $request->input('order_id') .
            $request->input('status_code') .
            $request->input('gross_amount') .
            config('midtrans.server_key'));

        if (!hash_equals($expected, (string) $request->input('signature_key'))) {
            \Illuminate\Support\Facades\Log::warning('Midtrans signature tidak valid', [
                'order_id' => $request->input('order_id'),
            ]);
            return response()->json(['status' => 'invalid signature'], 403);
        }
        try {
            // order_id QRIS berbeda dari transaction_id kanal Snap, jadi cari di
            // kedua kolom (lihat Payment::midtransOrderId()).
            $midtransOrderId = (string) $request->input('order_id');
            $payment = Payment::where('transaction_id', $midtransOrderId)
                ->orWhere('midtrans_order_id', $midtransOrderId)
                ->firstOrFail();
            $this->syncFromMidtrans($payment);

            return response()->json(['status' => 'success']);
        } catch (\Throwable $e) {
            Log::error('Midtrans notification handler failed: ' . $e->getMessage());
            return response()->json(['status' => 'error'], 500);
        }
    }

    /**
     * Polling dari frontend (sekaligus fallback bila webhook belum masuk)
     */
    public function checkStatus(Payment $payment)
    {
        $order = $payment->order;

        if (! $this->canAccessOrder($order)) {
            abort(403);
        }

        if ($payment->isPending()) {
            try {
                $this->syncFromMidtrans($payment);
                $payment->refresh();
                $order->refresh();
            } catch (\Throwable $e) {
                Log::warning('Midtrans status sync skipped: ' . $e->getMessage());
            }
        }

        return response()->json([
            'status' => $payment->status,
            'order_status' => $order->status,
            'payment_type' => $payment->payment_type,
            'va_number' => $payment->va_number,
            'bank_name' => $payment->bank_name,
            'has_qris' => $payment->hasActiveQris(),
            'expired_at' => $payment->expired_at?->toIso8601String(),
            'paid_at' => $payment->paid_at?->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Bangun parameter Snap (item + customer + kanal yang diizinkan).
     */
    private function snapParams(Order $order, string $midtransOrderId, ?array $enabledPayments): array
    {
        $order->loadMissing('items');

        $itemDetails = [];
        foreach ($order->items as $item) {
            $itemDetails[] = [
                'id' => (string) ($item->product_id ?? 'CUSTOM-' . $item->id),
                'price' => (int) $item->price,
                'quantity' => $item->quantity,
                'name' => Str::limit($item->product_name, 50, ''),
            ];
        }

        if ($order->shipping_cost > 0) {
            $itemDetails[] = [
                'id' => 'SHIPPING',
                'price' => (int) $order->shipping_cost,
                'quantity' => 1,
                'name' => 'Biaya Pengiriman',
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id' => $midtransOrderId,
                'gross_amount' => (int) $order->total_amount,
            ],
            'item_details' => $itemDetails,
            'customer_details' => $this->customerDetails($order),
            'expiry' => ['unit' => 'hours', 'duration' => 24],
        ];

        if (! empty($enabledPayments)) {
            $params['enabled_payments'] = $enabledPayments;
        }

        return $params;
    }

    private function customerDetails(Order $order): array
    {
        return [
            'first_name' => Str::limit($order->customer_name, 100, ''),
            'email' => $order->customer_email,
            'phone' => Str::limit((string) $order->customer_phone, 19, ''),
            'shipping_address' => [
                'address' => Str::limit((string) $order->shipping_address, 200, ''),
            ],
        ];
    }

    /**
     * Otorisasi akses order/payment: pemilik akun, atau tamu pemegang token
     * session (dibuat saat checkout tanpa login).
     */
    private function canAccessOrder(Order $order): bool
    {
        return $order->accessibleBy(auth()->id(), session('guest_order_tokens', []));
    }

    /**
     * Buat Snap token baru dengan kanal yang sudah difilter.
     *
     * @param  string|null  $notice  pesan tambahan bila QRIS langsung gagal
     */
    private function startSnapPayment(Payment $payment, Order $order, ?array $enabledPayments, string $label, ?string $notice = null)
    {
        try {
            $snapToken = \Midtrans\Snap::getSnapToken(
                $this->snapParams($order, $payment->transaction_id, $enabledPayments)
            );

            $payment->update([
                'snap_token' => $snapToken,
                'payment_type' => $this->typeForGroup($enabledPayments),
                // Kembali ke kanal Snap: charge QRIS lama tidak dipakai lagi.
                'midtrans_order_id' => null,
                'qr_code_url' => null,
                'va_number' => null,
                'bank_name' => null,
                'expired_at' => now()->addHours(24),
            ]);

            $redirect = redirect()->route('payment.show', $payment)
                ->with('success', "Metode {$label} dipilih. Lanjutkan pembayaran pada jendela Midtrans.")
                ->with('chosen_method', $this->methodKeyFor($enabledPayments))
                ->with('autopay', true);

            if ($notice) {
                $redirect = $redirect->with('notice', $notice);
            }

            return $redirect;

        } catch (\Throwable $e) {
            Log::error('Midtrans snap token regeneration failed: ' . $e->getMessage());

            return back()->with('error', 'Gagal menyiapkan metode pembayaran. ' . (config('app.debug') ? $e->getMessage() : 'Silakan coba lagi.'));
        }
    }

    /**
     * Buat QR QRIS lewat Core API supaya bisa ditampilkan langsung di halaman.
     *
     * @return string|null  null bila berhasil, pesan kesalahan bila gagal
     */
    private function startQrisCharge(Payment $payment, Order $order): ?string
    {
        try {
            $order->loadMissing('items');

            $midtransOrderId = 'QRIS-' . $order->order_number . '-' . time();

            $charge = \Midtrans\CoreApi::charge([
                'payment_type' => 'qris',
                'transaction_details' => [
                    'order_id' => $midtransOrderId,
                    'gross_amount' => (int) round((float) $payment->amount),
                ],
                'qris' => ['acquirer' => 'gopay'],
                'customer_details' => $this->customerDetails($order),
                'expiry' => ['unit' => 'minutes', 'duration' => self::QRIS_EXPIRY_MINUTES],
            ]);

            $charge = is_array($charge) ? (object) $charge : $charge;

            $qrUrl = null;
            foreach ((array) ($charge->actions ?? []) as $action) {
                $action = (object) $action;
                if (($action->name ?? null) === 'generate-qr-code') {
                    $qrUrl = $action->url ?? null;
                    break;
                }
            }

            if (! $qrUrl) {
                throw new \Exception('URL QR code tidak ada pada respons Midtrans.');
            }

            $expiry = ! empty($charge->expiry_time)
                // expiry_time Midtrans memakai waktu Asia/Jakarta, app memakai UTC.
                ? Carbon::parse($charge->expiry_time, 'Asia/Jakarta')->utc()
                : now()->addMinutes(self::QRIS_EXPIRY_MINUTES);

            $payment->update([
                'payment_type' => self::METHOD_QRIS,
                'midtrans_order_id' => $midtransOrderId,
                'qr_code_url' => $qrUrl,
                'snap_token' => null,
                'va_number' => null,
                'bank_name' => null,
                'expired_at' => $expiry,
                'midtrans_response' => json_encode($charge),
            ]);

            return null;

        } catch (\Throwable $e) {
            Log::error('Midtrans QRIS charge failed: ' . $e->getMessage());

            return 'QRIS langsung gagal dibuat (' . $e->getMessage() . '). Silakan lanjutkan lewat jendela Midtrans.';
        }
    }

    /**
     * Ambil status terbaru langsung dari Midtrans lalu perbarui database.
     */
    private function syncFromMidtrans(Payment $payment): void
    {
        // Jangan menurunkan status yang sudah final
        if ($payment->status === 'settlement') {
            return;
        }

        $data = \Midtrans\Transaction::status($payment->midtransOrderId());
        $data = is_array($data) ? (object) $data : $data;

        $status = $data->transaction_status;
        $fraud = $data->fraud_status ?? null;
        $order = $payment->order;

        $payment->payment_type = $data->payment_type ?? $payment->payment_type;

        if ($status === 'settlement' || ($status === 'capture' && $fraud === 'accept')) {
            $payment->status = 'settlement';
            $payment->paid_at = now();

            // Pembayaran sukses: order pindah ke antrean proses (status yang dipakai admin)
            if ($order->status === 'pending') {
                $order->status = 'processing';
            }
        } elseif ($status === 'pending') {
            if (!empty($data->va_numbers)) {
                $payment->va_number = $data->va_numbers[0]->va_number ?? null;
                $payment->bank_name = $data->va_numbers[0]->bank ?? null;
            }
        } elseif (in_array($status, ['deny', 'cancel', 'expire'], true)) {
            $payment->status = $status;

            if ($order->status !== 'cancelled') {
                $order->status = 'cancelled';
                $this->restoreStock($order);
            }
        }

        // Gabungkan payload agar detail QR (qr_string, actions) tidak hilang
        // saat respons status menimpa midtrans_response.
        $previous = json_decode((string) $payment->midtrans_response, true);
        $payment->midtrans_response = json_encode(
            array_merge(is_array($previous) ? $previous : [], (array) $data)
        );

        $payment->save();
        $order->save();
    }

    /**
     * Kunci grup metode yang sedang aktif untuk halaman pembayaran.
     */
    private function activeMethodKey(Payment $payment): ?string
    {
        if ($payment->hasActiveQris()) {
            return self::METHOD_QRIS;
        }

        return self::methodKeyFor([$payment->payment_type]);
    }

    /**
     * Terjemahkan tipe kanal Midtrans (atau kunci grup) ke kunci grup metode
     * pembayaran yang dipakai halaman pembayaran.
     */
    private function methodKeyFor(?array $paymentTypes): ?string
    {
        foreach (array_filter(array_map('strval', $paymentTypes ?? [])) as $type) {
            $key = self::TYPE_TO_METHOD[$type] ?? null;

            if ($key !== null) {
                return $key;
            }
        }

        // Sudah dibayar dengan kanal di luar grup yang kami tampilkan.
        return null;
    }

    /**
     * payment_type yang disimpan saat grup dipilih dari halaman pembayaran.
     */
    private function typeForGroup(?array $enabledPayments): string
    {
        return match (true) {
            $enabledPayments === ['qris'] => self::METHOD_QRIS,
            $enabledPayments === self::paymentMethods()[self::METHOD_VA]['enabled_payments'] => 'bank_transfer',
            $enabledPayments === self::paymentMethods()[self::METHOD_EWALLET]['enabled_payments'] => self::METHOD_EWALLET,
            default => 'pending',
        };
    }

    private function restoreStock(Order $order): void
    {
        foreach ($order->items as $item) {
            if ($item->product_id) {
                Product::where('id', $item->product_id)->increment('stock', $item->quantity);
            }
        }
    }
}
