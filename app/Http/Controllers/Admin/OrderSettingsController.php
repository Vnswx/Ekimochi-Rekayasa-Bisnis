<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderSettingsController extends Controller
{
    /**
     * Display order & delivery management page.
     */
    public function index(Request $request): View
    {
        $query = Order::with(['user', 'payment'])
            ->orderBy('created_at', 'desc');

        // Filter status pesanan
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter tipe pesanan / pengiriman
        if ($request->filled('order_type')) {
            $query->where('order_type', $request->order_type);
        }

        // Filter status pembayaran
        if ($request->filled('payment_status')) {
            $query->whereHas('payment', function ($q) use ($request) {
                $q->where('status', $request->payment_status);
            });
        }

        // Pencarian nomor pesanan / pelanggan
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        // Statistik
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', Order::STATUS_PENDING)->count();
        $processingOrders = Order::whereIn('status', [Order::STATUS_PROCESSING, Order::STATUS_SHIPPED])->count();
        $deliveryOrders = Order::where('order_type', 'delivery')->count();

        return view('admin.orderSettings.index', compact(
            'orders',
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'deliveryOrders'
        ));
    }

    /**
     * Update order status directly from the management page.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', array_keys(Order::orderStatusLabels())),
        ]);

        $oldStatus = $order->status;
        $order->update(['status' => $validated['status']]);

        return back()->with(
            'success',
            "Status pesanan {$order->order_number} diubah dari {$oldStatus} ke {$validated['status']}"
        );
    }

    /**
     * Perbarui kurir & nomor resi pengiriman. Mengisi resi otomatis
     * menyinkronkan status order menjadi 'shipped'.
     */
    public function updateTracking(Request $request, Order $order)
    {
        $validated = $request->validate([
            'tracking_number' => 'nullable|string|max:100',
            'courier_id' => 'nullable|exists:shipping_couriers,id',
        ]);

        $data = ['tracking_number' => $validated['tracking_number'] ?? null];

        if (! empty($validated['courier_id'])) {
            $data['courier_id'] = $validated['courier_id'];
        }

        if (! empty($validated['tracking_number']) && in_array($order->status, [Order::STATUS_PENDING, Order::STATUS_PROCESSING])) {
            $data['status'] = Order::STATUS_SHIPPED;
        }

        $order->update($data);

        return back()->with('success', "Nomor resi pesanan {$order->order_number} berhasil diperbarui.");
    }
}