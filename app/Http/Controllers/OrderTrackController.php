<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderTrackController extends Controller
{
    /**
     * Form lacak pesanan publik (tanpa login, tanpa data pribadi lengkap).
     */
    public function index(Request $request): View
    {
        // Dukung ?order=INV-... dari tombol "Lacak" di profil/detail pesanan:
        // langsung cari & tampilkan hasilnya.
        $order = null;
        $orderNumber = trim((string) $request->query('order', ''));

        if ($orderNumber !== '') {
            $order = Order::with(['items', 'payment', 'courier'])
                ->where('order_number', $orderNumber)
                ->first();
        }

        return view('tracking.index', [
            'order' => $order,
            'order_number' => $orderNumber,
        ]);
    }

    /**
     * Cari pesanan berdasarkan nomor pesanan.
     */
    public function search(Request $request): View
    {
        $validated = $request->validate([
            'order_number' => 'required|string|max:50',
        ]);

        $order = Order::with(['items', 'payment', 'courier'])
            ->where('order_number', trim($validated['order_number']))
            ->first();

        return view('tracking.index', [
            'order' => $order,
            'order_number' => $validated['order_number'],
        ]);
    }
}
