<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderReturn;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReturnController extends Controller
{
    /**
     * Daftar pengajuan retur.
     */
    public function index(Request $request): View
    {
        $query = OrderReturn::with(['user', 'order'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $returns = $query->paginate(15)->withQueryString();

        $pendingCount = OrderReturn::where('status', OrderReturn::STATUS_PENDING)->count();

        return view('admin.returns.index', compact('returns', 'pendingCount'));
    }

    /**
     * Detail pengajuan retur.
     */
    public function show(OrderReturn $return): View
    {
        $return->load(['user', 'order.items', 'order.payment']);

        return view('admin.returns.show', compact('return'));
    }

    /**
     * Setujui retur + eksekusi refund (dicatat di payments) lalu selesaikan.
     */
    public function approve(Request $request, OrderReturn $return)
    {
        $validated = $request->validate([
            'refund_amount' => 'required|numeric|min:0|max:' . $return->order->total_amount,
            'admin_note' => 'nullable|string|max:1000',
        ]);

        if ($return->status === OrderReturn::STATUS_COMPLETED) {
            return back()->with('error', 'Refund untuk retur ini sudah dieksekusi.');
        }

        // Catat refund sebagai payment record terpisah (status 'refund')
        $refundPayment = Payment::where('order_id', $return->order_id)
            ->where('payment_method', 'refund')
            ->where('status', 'refund')
            ->first();

        if (! $refundPayment) {
            Payment::create([
                'order_id' => $return->order_id,
                'payment_method' => 'refund',
                'transaction_id' => 'REF-' . $return->return_number,
                'payment_type' => 'refund',
                'amount' => $validated['refund_amount'],
                'status' => 'refund',
                'paid_at' => now(),
            ]);
        }

        $return->update([
            'status' => OrderReturn::STATUS_COMPLETED,
            'refund_amount' => $validated['refund_amount'],
            'admin_note' => $validated['admin_note'] ?? null,
            'refunded_at' => now(),
        ]);

        return redirect()
            ->route('admin.returns.index')
            ->with('success', "Retur {$return->return_number} disetujui dan refund Rp "
                . number_format($validated['refund_amount'], 0, ',', '.') . ' dicatat di pembayaran.');
    }

    /**
     * Tolak pengajuan retur.
     */
    public function reject(Request $request, OrderReturn $return)
    {
        $validated = $request->validate([
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $return->update([
            'status' => OrderReturn::STATUS_REJECTED,
            'admin_note' => $validated['admin_note'] ?? null,
        ]);

        return back()->with('success', "Retur {$return->return_number} ditolak.");
    }
}
