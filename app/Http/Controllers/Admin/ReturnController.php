<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReturnRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $query = ReturnRequest::with(['order', 'user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $returns = $query->paginate(20)->withQueryString();

        return view('admin.returns.index', compact('returns'));
    }

    public function show(ReturnRequest $return)
    {
        $return->load(['order.items', 'user', 'payment']);

        return view('admin.returns.show', compact('return'));
    }

    public function update(Request $request, ReturnRequest $return)
    {
        $validated = $request->validate([
            'status' => 'required|in:diajukan,disetujui,ditolak,selesai',
            'refund_amount' => 'nullable|numeric|min:0',
            'refund_status' => 'required|in:none,pending,done',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $refund = (float) ($validated['refund_amount'] ?? 0);

        if ($validated['status'] === 'selesai' && $return->type === 'retur') {
            abort_if($refund <= 0, 422, 'Refund wajib diisi lebih dari 0 untuk retur.');
            abort_if(
                $refund > (float) $return->order->total_amount,
                422,
                'Refund tidak boleh melebihi total pesanan.'
            );
        }

        DB::transaction(function () use ($return, $validated, $refund) {
            // Lock agar klik ganda tidak menambah stok dua kali
            $locked = ReturnRequest::lockForUpdate()->find($return->id);

            $restockNow = $validated['status'] === 'selesai'
                && $locked->type === 'retur'
                && !$locked->stock_restored;

            if ($restockNow) {
                foreach ($locked->order->items as $item) {
                    if ($item->product_id) {
                        \App\Models\Product::where('id', $item->product_id)
                            ->increment('stock', $item->quantity);
                    }
                }
            }

            $locked->update([
                'status' => $validated['status'],
                'refund_amount' => $refund,
                'refund_status' => $validated['refund_status'],
                'admin_note' => $validated['admin_note'] ?? null,
                'stock_restored' => $locked->stock_restored || $restockNow,
            ]);
        });

        return redirect()->route('admin.returns.show', $return)
            ->with('success', 'Pengajuan diperbarui. Catatan: refund belum dikirim lewat Midtrans, hanya dicatat.');
    }
}
