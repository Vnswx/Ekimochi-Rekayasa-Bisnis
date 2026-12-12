@extends('layouts.admin')

@section('title', 'Detail Retur - Ekimochi')

@section('content')
<div class="p-6 lg:p-8">
  <nav class="text-sm text-gray-500 mb-6">
    <a href="{{ route('admin.dashboard') }}" class="hover:text-[#D26986] transition">Beranda</a>
    <span class="mx-2">/</span>
    <a href="{{ route('admin.returns.index') }}" class="hover:text-[#D26986] transition">Retur</a>
    <span class="mx-2">/</span>
    <span class="text-gray-900 font-semibold">{{ $return->return_number }}</span>
  </nav>

  @if(session('success'))
  <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-lg text-sm text-green-700">{{ session('success') }}</div>
  @endif

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
      <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-lg font-bold text-gray-900">{{ $return->return_number }}</h2>
          <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold
            @if($return->status === 'pending') bg-amber-100 text-amber-800
            @elseif($return->status === 'approved') bg-blue-100 text-blue-800
            @elseif($return->status === 'completed') bg-green-100 text-green-800
            @else bg-red-100 text-red-800 @endif">
            {{ \App\Models\OrderReturn::statusLabels()[$return->status] ?? $return->status }}
          </span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
          <div><p class="text-xs text-gray-400">Pelanggan</p><p class="font-semibold text-gray-900">{{ $return->user->name }}</p><p class="text-gray-500">{{ $return->user->email }}</p></div>
          <div><p class="text-xs text-gray-400">Pesanan</p><p class="font-semibold text-gray-900">{{ $return->order->order_number }}</p><p class="text-gray-500">Total Rp {{ number_format($return->order->total_amount, 0, ',', '.') }}</p></div>
          <div><p class="text-xs text-gray-400">Alasan</p><p class="font-semibold text-gray-900">{{ ucfirst(str_replace('_', ' ', $return->reason)) }}</p></div>
          <div><p class="text-xs text-gray-400">Diajukan</p><p class="font-semibold text-gray-900">{{ $return->created_at->format('d M Y, H:i') }}</p></div>
        </div>
        @if($return->description)
        <div class="mt-4 p-4 bg-gray-50 rounded-xl">
          <p class="text-xs font-semibold text-gray-700 mb-1">Penjelasan Pelanggan</p>
          <p class="text-sm text-gray-600">{{ $return->description }}</p>
        </div>
        @endif
        @if($return->admin_note)
        <div class="mt-4 p-4 bg-blue-50 rounded-xl">
          <p class="text-xs font-semibold text-blue-700 mb-1">Catatan Admin</p>
          <p class="text-sm text-blue-800">{{ $return->admin_note }}</p>
        </div>
        @endif
      </div>

      <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <h3 class="text-sm font-bold text-gray-900 mb-4">Item Pesanan</h3>
        <div class="space-y-2">
          @foreach($return->order->items as $item)
          <div class="flex items-center justify-between text-sm">
            <span class="text-gray-700">{{ $item->product_name }} <span class="text-gray-400">× {{ $item->quantity }}</span></span>
            <span class="font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
          </div>
          @endforeach
        </div>
      </div>
    </div>

    <div class="space-y-6">
      @if($return->status === 'pending' || $return->status === 'approved')
      <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <h3 class="text-sm font-bold text-gray-900 mb-4">Proses Retur</h3>
        <form method="POST" action="{{ route('admin.returns.approve', $return) }}" class="space-y-4">
          @csrf
          @method('PUT')
          <div>
            <label class="block text-xs font-semibold text-gray-700 mb-2">Jumlah Refund (maks Rp {{ number_format($return->order->total_amount, 0, ',', '.') }})</label>
            <input type="number" name="refund_amount" step="0.01" min="0" max="{{ $return->order->total_amount }}"
                   value="{{ $return->refund_amount ?? $return->order->total_amount }}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-700 mb-2">Catatan Admin</label>
            <textarea name="admin_note" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm"></textarea>
          </div>
          <button type="submit" class="w-full px-4 py-3 bg-green-600 hover:bg-green-700 text-white text-sm font-bold rounded-xl transition">
            <i class="fa-solid fa-check mr-2"></i>Setujui & Refund
          </button>
        </form>
        <form method="POST" action="{{ route('admin.returns.reject', $return) }}" class="mt-3 space-y-3">
          @csrf
          @method('PUT')
          <textarea name="admin_note" rows="2" placeholder="Alasan penolakan..." class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm"></textarea>
          <button type="submit" class="w-full px-4 py-3 bg-red-100 hover:bg-red-200 text-red-700 text-sm font-bold rounded-xl transition">
            <i class="fa-solid fa-xmark mr-2"></i>Tolak Pengajuan
          </button>
        </form>
      </div>
      @endif

      <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <h3 class="text-sm font-bold text-gray-900 mb-4">Status Pembayaran Pesanan</h3>
        <p class="text-sm text-gray-600 mb-2">Metode: <span class="font-semibold">{{ $return->order->payment?->payment_type ?? '-' }}</span></p>
        <p class="text-sm text-gray-600">Status: <span class="font-semibold">{{ $return->order->payment?->status ?? '-' }}</span></p>
      </div>
    </div>
  </div>
</div>
@endsection
