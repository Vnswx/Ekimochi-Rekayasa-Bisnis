<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinanceController extends Controller
{
    /**
     * Laporan laba/rugi per periode.
     * Pendapatan = payment settlement (Midtrans) dalam periode,
     * dikurangi refund RMA yang sudah dieksekusi, dikurangi pengeluaran.
     */
    public function index(Request $request): View
    {
        $from = $request->filled('from') ? Carbon::parse($request->from) : Carbon::today()->startOfMonth();
        $to = $request->filled('to') ? Carbon::parse($request->to)->endOfDay() : Carbon::today()->endOfDay();

        // Pendapatan: semua payment settlement dalam periode
        $revenue = (float) Payment::where('status', 'settlement')
            ->where('paid_at', '>=', $from->startOfDay())
            ->where('paid_at', '<=', $to)
            ->sum('amount');

        $orderCount = Order::whereHas('payment', function ($q) use ($from, $to) {
            $q->where('status', 'settlement')
                ->where('paid_at', '>=', $from->startOfDay())
                ->where('paid_at', '<=', $to);
        })->count();

        // Refund RMA yang sudah dieksekusi dalam periode
        $refunds = (float) OrderReturn::where('status', OrderReturn::STATUS_COMPLETED)
            ->whereNotNull('refunded_at')
            ->where('refunded_at', '>=', $from->startOfDay())
            ->where('refunded_at', '<=', $to)
            ->sum('refund_amount');

        // Pengeluaran dalam periode
        $expenses = (float) Expense::where('expense_date', '>=', $from->toDateString())
            ->where('expense_date', '<=', $to->toDateString())
            ->sum('amount');

        $netProfit = $revenue - $refunds - $expenses;

        // Daftar pengeluaran (untuk CRUD inline) + total per kategori
        $expenseList = Expense::where('expense_date', '>=', $from->toDateString())
            ->where('expense_date', '<=', $to->toDateString())
            ->orderByDesc('expense_date')
            ->get();

        $expenseByCategory = Expense::where('expense_date', '>=', $from->toDateString())
            ->where('expense_date', '<=', $to->toDateString())
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        // Order lunas periode ini (untuk detail pendapatan)
        $paidOrders = Order::with(['payment', 'user'])
            ->whereHas('payment', function ($q) use ($from, $to) {
                $q->where('status', 'settlement')
                    ->where('paid_at', '>=', $from->startOfDay())
                    ->where('paid_at', '<=', $to);
            })
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        return view('admin.financial.index', compact(
            'revenue',
            'orderCount',
            'refunds',
            'expenses',
            'netProfit',
            'expenseList',
            'expenseByCategory',
            'paidOrders',
            'from',
            'to'
        ));
    }

    /**
     * Tambah pengeluaran.
     */
    public function storeExpense(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|in:' . implode(',', Expense::CATEGORIES),
            'description' => 'nullable|string|max:500',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
        ]);

        Expense::create($validated);

        return back()->with('success', 'Pengeluaran berhasil dicatat.');
    }

    /**
     * Hapus pengeluaran.
     */
    public function destroyExpense(Expense $expense)
    {
        $expense->delete();

        return back()->with('success', 'Pengeluaran dihapus.');
    }
}
