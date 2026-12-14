<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingCourier;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShippingCourierController extends Controller
{
    /**
     * Kelola kurir & tarif ongkir.
     */
    public function index(): View
    {
        $couriers = ShippingCourier::orderByDesc('is_active')->orderBy('name')->get();

        return view('admin.couriers.index', compact('couriers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'base_fee' => 'required|numeric|min:0',
            'per_km' => 'required|numeric|min:0',
        ]);

        ShippingCourier::create($validated + ['is_active' => true]);

        return back()->with('success', 'Kurir berhasil ditambahkan.');
    }

    public function update(Request $request, ShippingCourier $courier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'base_fee' => 'required|numeric|min:0',
            'per_km' => 'required|numeric|min:0',
        ]);

        $courier->update($validated);

        return back()->with('success', 'Kurir berhasil diperbarui.');
    }

    public function destroy(ShippingCourier $courier)
    {
        $courier->delete();

        return back()->with('success', 'Kurir dihapus.');
    }

    public function toggle(ShippingCourier $courier)
    {
        $courier->update(['is_active' => ! $courier->is_active]);

        return back()->with('success', $courier->is_active ? 'Kurir diaktifkan.' : 'Kurir dinonaktifkan.');
    }
}
