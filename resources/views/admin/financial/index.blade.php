@extends('layouts.admin')

@section('title', 'Laporan Keuangan - Ekimochi')

@section('content')
<div class="p-6 lg:p-8">
  <nav class="text-sm text-gray-500 mb-6">
    <a href="{{ route('admin.dashboard') }}" class="hover:text-[#D26986] transition">Beranda</a>
    <span class="mx-2">/</span>
    <span class="text-gray-900 font-semibold">Laporan Keuangan</span>
  </nav>

  <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
    <div>
      <h1 class="text-2xl font-extrabold text-gray-900">Laporan Laba / Rugi</h1>
      <p class="text-sm text-gray-500 mt-1">Pendapatan order lunas (Midtrans) − refund RMA − pengeluaran.</p>
    </div>
    <form method="GET" class="flex flex-wrap items-center gap-3">
      <input type="date" name="from" value="{{ $from->toDateString() }}" class="px-3 py-2 border border-gray-300 rounded-xl text-sm">
      <span class="text-gray-400">s.d.</span>
      <input type="date" name="to" value="{{ $to->toDateString() }}" class="px-3 py-2 border border-gray-300 rounded-xl text-sm">
      <button type="submit" class="px-4 py-2 bg-[#D26986] hover:bg-[#BD5773] text-white text-sm font-semibold rounded-xl transition">Terapkan</button>
    </form>
  </div>

  @if(session('success'))
  <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-lg text-sm text-green-700">{{ session('success') }}</div>
  @endif

  <!-- Ringkasan -->
  <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
      <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Pendapatan</p>
      <p class="text-3xl font-extrabold text-green-600 mt-1">Rp {{ number_format($revenue, 0, ',', '.') }}</p>
      <p class="text-xs text-gray-500 mt-1">{{ $orderCount }} pesanan lunas</p>
    </div>
    <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
      <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Refund RMA</p>
      <p class="text-3xl font-extrabold text-red-500 mt-1">- Rp {{ number_format($refunds, 0, ',', '.') }}</p>
      <p class="text-xs text-gray-500 mt-1">Pengembalian dana tereksekusi</p>
    </div>
    <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
      <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Pengeluaran</p>
      <p class="text-3xl font-extrabold text-orange-500 mt-1">- Rp {{ number_format($expenses, 0, ',', '.') }}</p>
      <p class="text-xs text-gray-500 mt-1">{{ $expenseList->count() }} transaksi</p>
    </div>
    <div class="bg-white rounded-2xl p-6 border-2 {{ $netProfit >= 0 ? 'border-green-200' : 'border-red-200' }} shadow-sm">
      <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Laba Bersih</p>
      <p class="text-3xl font-extrabold {{ $netProfit >= 0 ? 'text-green-700' : 'text-red-600' }} mt-1">Rp {{ number_format($netProfit, 0, ',', '.') }}</p>
      <p class="text-xs text-gray-500 mt-1">Pendapatan − Refund − Pengeluaran</p>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Pengeluaran by kategori -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
      <h2 class="text-sm font-bold text-gray-900 mb-4">Pengeluaran per Kategori</h2>
      @if($expenseByCategory->isNotEmpty())
      <div class="space-y-3">
        @foreach($expenseByCategory as $category => $total)
        <div class="flex items-center justify-between text-sm">
          <span class="text-gray-600">{{ $category }}</span>
          <span class="font-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>
        @endforeach
      </div>
      @else
      <p class="text-sm text-gray-400">Belum ada pengeluaran di periode ini.</p>
      @endif
    </div>

    <!-- Form tambah pengeluaran -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
      <h2 class="text-sm font-bold text-gray-900 mb-4">Catat Pengeluaran</h2>
      <form method="POST" action="{{ route('admin.financial.expenses.store') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-700 mb-2">Kategori</label>
            <select name="category" required class="w-full px-3 py-2.5 border border-gray-300 rounded-xl text-sm bg-white">
              @foreach(\App\Models\Expense::CATEGORIES as $category)
              <option value="{{ $category }}">{{ $category }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-700 mb-2">Jumlah</label>
            <input type="number" name="amount" step="0.01" min="0" required class="w-full px-3 py-2.5 border border-gray-300 rounded-xl text-sm">
          </div>
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-2">Deskripsi</label>
          <input type="text" name="description" class="w-full px-3 py-2.5 border border-gray-300 rounded-xl text-sm">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-2">Tanggal</label>
          <input type="date" name="expense_date" value="{{ $to->toDateString() }}" required class="w-full px-3 py-2.5 border border-gray-300 rounded-xl text-sm">
        </div>
        <button type="submit" class="w-full px-4 py-3 bg-[#D26986] hover:bg-[#BD5773] text-white text-sm font-bold rounded-xl transition">
          <i class="fa-solid fa-plus mr-2"></i>Simpan Pengeluaran
        </button>
      </form>
    </div>
  </div>

  <!-- Detail pengeluaran -->
  <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-x-auto mb-8">
    <div class="px-6 py-4 border-b border-gray-100">
      <h2 class="text-sm font-bold text-gray-900">Daftar Pengeluaran</h2>
    </div>
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
          <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kategori</th>
          <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Deskripsi</th>
          <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Jumlah</th>
          <th class="px-6 py-3"></th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        @forelse($expenseList as $expense)
        <tr class="hover:bg-gray-50">
          <td class="px-6 py-3 text-sm text-gray-600">{{ $expense->expense_date->format('d M Y') }}</td>
          <td class="px-6 py-3 text-sm font-semibold text-gray-800">{{ $expense->category }}</td>
          <td class="px-6 py-3 text-sm text-gray-500">{{ $expense->description ?? '-' }}</td>
          <td class="px-6 py-3 text-sm font-semibold text-right">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
          <td class="px-6 py-3 text-right">
            <form method="POST" action="{{ route('admin.financial.expenses.destroy', $expense) }}" onsubmit="return confirm('Hapus pengeluaran ini?')">
              @csrf
              @method('DELETE')
              <button class="text-red-500 hover:text-red-700"><i class="fa-solid fa-trash"></i></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="px-6 py-10 text-center text-sm text-gray-400">Tidak ada pengeluaran di periode ini.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <!-- Order lunas periode -->
  <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-x-auto">
    <div class="px-6 py-4 border-b border-gray-100">
      <h2 class="text-sm font-bold text-gray-900">Order Lunas (Pendapatan)</h2>
    </div>
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No. Pesanan</th>
          <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Pelanggan</th>
          <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Dibayar</th>
          <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Jumlah</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        @forelse($paidOrders as $order)
        <tr class="hover:bg-gray-50">
          <td class="px-6 py-3 text-sm font-semibold text-gray-900">{{ $order->order_number }}</td>
          <td class="px-6 py-3 text-sm text-gray-600">{{ $order->user->name }}</td>
          <td class="px-6 py-3 text-sm text-gray-500">{{ $order->payment->paid_at?->format('d M Y H:i') }}</td>
          <td class="px-6 py-3 text-sm font-semibold text-right text-green-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
        </tr>
        @empty
        <tr><td colspan="4" class="px-6 py-10 text-center text-sm text-gray-400">Tidak ada order lunas di periode ini.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
