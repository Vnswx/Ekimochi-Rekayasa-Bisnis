<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ReturnRequest;
use Illuminate\Http\Request;

class ReturnController extends Controller
{
    public function create(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);
        $this->guardEligible($order);

        return view('returns.create', compact('order'));
    }

    public function store(Request $request, Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);
        $this->guardEligible($order);

        $validated = $request->validate([
            'type' => 'required|in:retur,tukar',
            'reason' => 'required|string|min:10|max:1000',
            'photo' => 'required|image|max:4096',
        ]);

        $path = $request->file('photo')->store('returns', 'public');

        ReturnRequest::create([
            'order_id' => $order->id,
            'payment_id' => $order->payment?->id,
            'user_id' => $order->user_id,
            'type' => $validated['type'],
            'reason' => $validated['reason'],
            'photo_path' => $path,
            'status' => 'diajukan',
            'refund_status' => 'none',
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pengajuan retur/tukar berhasil dikirim. Tim kami akan meninjau.');
    }

    /**
     * Pesanan harus completed, belum punya pengajuan aktif,
     * dan masih dalam batas 24 jam sejak diterima.
     */
    private function guardEligible(Order $order): void
    {
        abort_unless($order->status === 'completed', 403, 'Pesanan belum selesai.');

        // Satu pesanan hanya boleh satu pengajuan, apa pun statusnya
        abort_if(
            ReturnRequest::where('order_id', $order->id)->exists(),
            403,
            'Pesanan ini sudah pernah diajukan retur/tukar.'
        );

        $receivedAt = $order->received_at ?? $order->updated_at;
        abort_if(
            now()->gt($receivedAt->copy()->addHours(ReturnRequest::WINDOW_HOURS)),
            403,
            'Batas pengajuan retur sudah lewat (24 jam setelah diterima).'
        );
    }
}