<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderReturn;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReturnRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Halaman pengajuan retur dari akun pelanggan.
     */
    public function index(): View
    {
        $returns = OrderReturn::with('order')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        // Order selesai yang masih dalam jendela retur 24 jam
        $eligibleOrders = Order::with('payment')
            ->where('user_id', auth()->id())
            ->where('status', Order::STATUS_DONE)
            ->whereHas('payment', fn ($q) => $q->where('status', 'settlement'))
            ->get()
            ->filter(fn (Order $order) => OrderReturn::isWithinReturnWindow($order))
            ->values();

        return view('returns.index', compact('returns', 'eligibleOrders'));
    }

    /**
     * Ajukan retur untuk order yang memenuhi syarat.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'reason' => 'required|in:rusak,cacat,salah,tidak_sesuai,lainnya',
            'description' => 'nullable|string|max:2000',
        ]);

        $order = Order::where('user_id', auth()->id())->findOrFail($validated['order_id']);

        // Aturan: hanya order selesai dalam 24 jam terakhir yang bisa diretur
        if (! OrderReturn::isWithinReturnWindow($order)) {
            return back()->with('error', 'Retur hanya dapat diajukan dalam 24 jam setelah pesanan selesai diterima.');
        }

        $already = OrderReturn::where('order_id', $order->id)
            ->whereIn('status', [OrderReturn::STATUS_PENDING, OrderReturn::STATUS_APPROVED, OrderReturn::STATUS_COMPLETED])
            ->exists();

        if ($already) {
            return back()->with('error', 'Retur untuk pesanan ini sudah diajukan.');
        }

        OrderReturn::create([
            'return_number' => OrderReturn::generateReturnNumber(),
            'order_id' => $order->id,
            'user_id' => auth()->id(),
            'reason' => $validated['reason'],
            'description' => $validated['description'] ?? null,
            'status' => OrderReturn::STATUS_PENDING,
            'refund_amount' => $order->total_amount,
        ]);

        return back()->with('success', 'Pengajuan retur berhasil dikirim. Admin akan memprosesnya.');
    }
}
