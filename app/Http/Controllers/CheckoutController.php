<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Outlet;
use App\Models\OutletTable;
use App\Models\Product;
use App\Models\ShippingCourier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = session('cart', []);
        $customPackages = session('cart_custom_packages', []);

        if (empty($cart) && empty($customPackages)) {
            return redirect()->route('catalog.index')
                ->with('error', 'Keranjang belanja kosong');
        }

        $cartItems = [];
        $subtotal = 0;
        $rawProductSubtotal = 0;

        // Pass 1: subtotal asli (sebelum diskon) produk reguler
        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);

            if ($product && $product->status === 'active') {
                $rawProductSubtotal += (float) $product->price * $quantity;
            }
        }

        $promoService = new \App\Services\PromoService();
        $promo = $promoService->activePromo();
        $promoApplied = $promoService->applies($promo, $rawProductSubtotal);

        // Process regular products
        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);

            if ($product && $product->status === 'active') {
                $unitPrice = $promoApplied && $promo
                    ? $promoService->unitPrice($promo, $product->price)
                    : (float) $product->price;
                $itemSubtotal = round($unitPrice * $quantity, 2);
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $itemSubtotal,
                ];
                $subtotal += $itemSubtotal;
            }
        }

        // Process custom packages
        foreach ($customPackages as $package) {
            $subtotal += $package['total_price'];
        }

        $discount = $promoApplied && $promo
            ? $promoService->discountFor($promo, $rawProductSubtotal)
            : 0;

        $promoNotice = null;
        if ($promo && !$promoApplied) {
            $promoNotice = "Promo {$promo->name} berlaku untuk min. belanja Rp "
                . number_format($promo->min_purchase, 0, ',', '.');
        }

        // Outlet untuk take away
        $outlets = Outlet::active()->orderBy('name')->get();

        // Meja aktif per outlet untuk dine in tanpa scan QR
        $tablesByOutlet = OutletTable::active()
            ->orderBy('table_number')
            ->get()
            ->groupBy('outlet_id');

        // Kurir aktif untuk pilihan ongkir dinamis (F3.5)
        $couriers = ShippingCourier::active()->orderBy('name')->get();
        
        // Check if coming from QR scan
        $qrToken = $request->query('qr');
        $selectedTable = null;
        $selectedOutlet = null;
        
        if ($qrToken) {
            $selectedTable = OutletTable::active()
                ->where('qr_token', $qrToken)
                ->with('outlet')
                ->first();

            if ($selectedTable) {
                $selectedOutlet = $selectedTable->outlet;
            }
        }

        // Metode awal yang dicentang: old input > ?type= > hasil scan QR > delivery
        $defaultOrderType = (string) old(
            'order_type',
            (string) $request->query('type', $selectedTable ? 'dine_in' : 'delivery')
        );

        if (! in_array($defaultOrderType, ['dine_in', 'take_away', 'delivery'], true)) {
            $defaultOrderType = 'delivery';
        }

        $shippingCost = 0; // Default untuk dine_in dan take_away
        $total = $subtotal + $shippingCost;
        $user = Auth::user();

        return view('checkout.index', compact(
            'cartItems', 
            'customPackages', 
            'subtotal', 
            'shippingCost', 
            'total', 
            'user',
            'outlets',
            'tablesByOutlet',
            'couriers',
            'selectedTable',
            'selectedOutlet',
            'defaultOrderType',
            'promo',
            'promoApplied',
            'discount',
            'promoNotice'
        ));
    }

    public function store(Request $request)
    {
        // Validasi dasar + aturan per metode pembelian
        $rules = [
            'order_type' => 'required|in:dine_in,take_away,delivery',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'notes' => 'nullable|string|max:1000',
            // Dine in: meja datang dari hasil scan QR (qr_token) atau dipilih
            // manual di halaman checkout (table_id). Salah satu wajib ada.
            'qr_token' => 'nullable|string|max:64',
            'table_id' => 'nullable|integer',
        ];

        // Conditional validation based on order_type
        if ($request->order_type === 'take_away') {
            $rules['outlet_id'] = ['required', Rule::exists('outlets', 'id')->where('is_active', true)];
        } elseif ($request->order_type === 'delivery') {
            $rules['courier_id'] = ['required', Rule::exists('shipping_couriers', 'id')->where('is_active', true)];
            $rules['shipping_address'] = 'required|string|max:500';
            $rules['latitude'] = 'nullable|numeric';
            $rules['longitude'] = 'nullable|numeric';
        }

        $validated = $request->validate($rules);

        // Meja dine in ditentukan sebelum transaksi dibuka supaya galatnya
        // tampil sebagai pesan validasi, bukan flash "Gagal membuat order".
        $dineInTable = $validated['order_type'] === 'dine_in'
            ? $this->resolveDineInTable($validated)
            : null;

        $cart = session('cart', []);
        $customPackages = session('cart_custom_packages', []);

        if (empty($cart) && empty($customPackages)) {
            return redirect()->route('catalog.index')
                ->with('error', 'Keranjang belanja kosong');
        }

        DB::beginTransaction();

        try {
            $subtotal = 0;
            $orderItems = [];
            $totalItemCount = 0;
            $rawProductSubtotal = 0;

            // Pass 1: subtotal asli (sebelum diskon) produk reguler
            foreach ($cart as $productId => $quantity) {
                $product = Product::findOrFail($productId);
                $rawProductSubtotal += (float) $product->price * $quantity;
            }

            $promoService = new \App\Services\PromoService();
            $promo = $promoService->activePromo();
            $promoApplied = $promoService->applies($promo, $rawProductSubtotal);

            // Process regular products
            foreach ($cart as $productId => $quantity) {
                $product = Product::findOrFail($productId);
                
                if ($product->stock < $quantity) {
                    throw new \Exception("Stok {$product->name} tidak mencukupi");
                }

                $unitPrice = $promoApplied && $promo
                    ? $promoService->unitPrice($promo, $product->price)
                    : (float) $product->price;
                $itemSubtotal = round($unitPrice * $quantity, 2);
                $subtotal += $itemSubtotal;
                $totalItemCount += $quantity;

                $orderItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => $unitPrice,
                    'subtotal' => $itemSubtotal,
                ];
            }

            // Process custom packages
            foreach ($customPackages as $package) {
                $subtotal += $package['total_price'];
                $totalItemCount += $package['total_items'];
                
                $orderItems[] = [
                    'product' => null,
                    'is_custom_package' => true,
                    'custom_package_data' => $package,
                    'quantity' => 1,
                    'price' => $package['total_price'],
                    'subtotal' => $package['total_price'],
                ];
            }

            $discountAmount = $promoApplied && $promo
                ? $promoService->discountFor($promo, $rawProductSubtotal)
                : 0;

            // Determine outlet, shipping cost, and delivery distance
            $outletId = null;
            $outletTableId = null;
            $courier = null;
            $shippingCost = 0;
            $deliveryDistance = null;
            $shippingAddress = null;

            if ($validated['order_type'] === 'dine_in') {
                // $dineInTable sudah divalidasi sebelum transaksi dibuka.
                $outletId = $dineInTable->outlet_id;
                $outletTableId = $dineInTable->id;
                $shippingCost = 0;
            } elseif ($validated['order_type'] === 'take_away') {
                $outletId = $validated['outlet_id'];
                $shippingCost = 0;
            } elseif ($validated['order_type'] === 'delivery') {
                $shippingAddress = $validated['shipping_address'];
                $courier = ShippingCourier::findOrFail($validated['courier_id']);

                // Find nearest outlet and calculate shipping cost
                if (isset($validated['latitude']) && isset($validated['longitude'])) {
                    $nearestOutlet = $this->findNearestOutlet($validated['latitude'], $validated['longitude']);
                    
                    if (!$nearestOutlet) {
                        throw new \Exception('Tidak ada outlet terdekat yang ditemukan');
                    }
                    
                    $deliveryDistance = $nearestOutlet->distanceTo($validated['latitude'], $validated['longitude']);
                    
                    if ($deliveryDistance > 15) {
                        throw new \Exception('Maaf, lokasi Anda terlalu jauh dari outlet kami (maksimal 15 km). Jarak: ' . number_format($deliveryDistance, 2) . ' km');
                    }
                    
                    // Ongkir dinamis: biaya dasar + tarif per km × jarak
                    $shippingCost = $courier->costFor($deliveryDistance);
                    $outletId = $nearestOutlet->id;
                } else {
                    // Fallback tanpa koordinat: asumsikan jarak 5 km dari outlet aktif pertama
                    $fallbackOutlet = Outlet::active()->first();

                    if (!$fallbackOutlet) {
                        throw new \Exception('Belum ada outlet aktif untuk memproses pengiriman.');
                    }

                    $deliveryDistance = 5;
                    $shippingCost = $courier->costFor($deliveryDistance);
                    $outletId = $fallbackOutlet->id;
                }
            }

            $totalAmount = $subtotal + $shippingCost;

            // Calculate estimated ready time
            $estimatedReadyTime = $this->calculateEstimatedReadyTime($validated['order_type'], $totalItemCount);

            // Order tamu (tanpa login): simpan token akses acak; token ditaruh
            // di session setelah commit supaya payment/order detail bisa dibuka.
            $guestAccessToken = null;
            if (! auth()->check()) {
                $guestAccessToken = \Illuminate\Support\Str::random(32);
            }

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'order_type' => $validated['order_type'],
                'outlet_id' => $outletId,
                'outlet_table_id' => $outletTableId,
                'courier_id' => $courier?->id,
                'tracking_number' => null,
                'user_id' => Auth::id(),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'shipping_address' => $shippingAddress,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'delivery_distance' => $deliveryDistance,
                'total_amount' => $totalAmount,
                'estimated_ready_time' => $estimatedReadyTime,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
                'promo_id' => $promoApplied && $promo ? $promo->id : null,
                'promo_name' => $promoApplied && $promo ? $promo->name : null,
                'discount_amount' => $discountAmount,
            ]);

            foreach ($orderItems as $item) {
                if (isset($item['is_custom_package']) && $item['is_custom_package']) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => null,
                        'product_name' => 'Paket Custom - ' . $item['custom_package_data']['box_name'],
                        'product_sku' => 'CUSTOM-PKG-' . $order->order_number,
                        'price' => $item['price'],
                        'quantity' => 1,
                        'subtotal' => $item['subtotal'],
                        'notes' => json_encode($item['custom_package_data']),
                    ]);
                } else {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product']->id,
                        'product_name' => $item['product']->name,
                        'product_sku' => $item['product']->sku,
                        'price' => $item['price'],
                        'quantity' => $item['quantity'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    $item['product']->decrement('stock', $item['quantity']);
                }
            }

            if ($guestAccessToken) {
                $order->update(['access_token' => $guestAccessToken]);
            }

            DB::commit();

            session()->forget('cart');
            session()->forget('cart_custom_packages');

            if ($guestAccessToken) {
                $guestTokens = session('guest_order_tokens', []);
                $guestTokens[$order->id] = $guestAccessToken;
                session(['guest_order_tokens' => $guestTokens]);
            }

            return redirect()->route('payment.create', $order)
                ->with('success', 'Order berhasil dibuat. Silakan lanjutkan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->withInput()
                ->with('error', 'Gagal membuat order: ' . $e->getMessage());
        }
    }

    /**
     * Tentukan meja dine in dari hasil scan QR (qr_token) atau pilihan manual
     * pelanggan (table_id). Salah satu wajib ada dan mejanya harus aktif.
     */
    private function resolveDineInTable(array $validated): OutletTable
    {
        $token = $validated['qr_token'] ?? null;
        $tableId = $validated['table_id'] ?? null;

        if ($token) {
            $table = OutletTable::active()->where('qr_token', $token)->first();

            if (!$table) {
                throw ValidationException::withMessages([
                    'qr_token' => 'QR code meja tidak valid atau sudah tidak aktif. Silakan pilih meja secara manual.',
                ]);
            }

            return $table;
        }

        if (!$tableId) {
            throw ValidationException::withMessages([
                'table_id' => 'Pilih outlet dan nomor meja, atau scan QR code yang ada di meja Anda.',
            ]);
        }

        $table = OutletTable::active()->find($tableId);

        if (!$table) {
            throw ValidationException::withMessages([
                'table_id' => 'Meja yang dipilih tidak tersedia. Silakan pilih meja lain.',
            ]);
        }

        return $table;
    }

    /**
     * Find nearest outlet based on coordinates
     */
    private function findNearestOutlet($lat, $lon)
    {
        $outlets = Outlet::active()->get();
        $nearestOutlet = null;
        $minDistance = PHP_FLOAT_MAX;

        foreach ($outlets as $outlet) {
            $distance = $outlet->distanceTo($lat, $lon);
            if ($distance !== null && $distance < $minDistance) {
                $minDistance = $distance;
                $nearestOutlet = $outlet;
            }
        }

        return $nearestOutlet;
    }

    /**
     * Calculate estimated ready time
     * Base time + 2 minutes per item
     */
    private function calculateEstimatedReadyTime($orderType, $itemCount)
    {
        $baseMinutes = [
            'dine_in' => 15,
            'take_away' => 20,
            'delivery' => 30,
        ];

        $base = $baseMinutes[$orderType] ?? 20;
        $additional = $itemCount * 2;
        $totalMinutes = $base + $additional;

        return now()->addMinutes($totalMinutes);
    }
}
