@extends('layouts.app')

@section('title', 'Lacak Pesanan - Ekimochi')

@section('content')
<section class="py-12 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="text-center mb-10">
    <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-3">
      <i class="fa-solid fa-truck-fast text-[#D26986] mr-2"></i>Lacak <span class="text-[#D26986]">Pesanan</span>
    </h1>
    <p class="text-gray-600">Masukkan nomor pesanan (contoh: INV-20261212-001) untuk melihat status terbaru.</p>
  </div>

  <div class="bg-white rounded-3xl border border-rose-100 shadow-sm p-6 sm:p-10">
    <form method="POST" action="{{ route('tracking.search') }}" class="flex flex-col sm:flex-row gap-3">
      @csrf
      <input type="text" name="order_number" value="{{ old('order_number', $order_number ?? '') }}"
             placeholder="Nomor pesanan Anda..."
             required
             class="flex-1 px-4 py-3 rounded-xl border border-rose-200 focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm">
      <button type="submit" class="px-8 py-3 bg-[#D26986] hover:bg-[#BD5773] text-white text-sm font-bold rounded-xl transition whitespace-nowrap">
        <i class="fa-solid fa-magnifying-glass mr-2"></i>Lacak
      </button>
    </form>
    @error('order_number')<p class="text-xs text-red-500 mt-2">{{ $message }}</p>@enderror
  </div>

  @if(!empty($order_number) && $order)
  <div class="mt-8 bg-white rounded-3xl border border-rose-100 shadow-sm overflow-hidden">
    <div class="p-6 sm:p-8 border-b border-rose-100">
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
          <p class="text-xs text-gray-500">Nomor Pesanan</p>
          <p class="text-lg font-extrabold text-gray-900">{{ $order->order_number }}</p>
          <p class="text-xs text-gray-400 mt-1">Dibuat {{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>
        <span class="inline-flex items-center px-4 py-2 rounded-full text-xs font-bold
          @if($order->status === 'pending') bg-amber-100 text-amber-800
          @elseif($order->status === 'processing') bg-blue-100 text-blue-800
          @elseif($order->status === 'shipped') bg-indigo-100 text-indigo-800
          @elseif($order->status === 'completed') bg-green-100 text-green-800
          @else bg-red-100 text-red-800 @endif">
          <i class="fa-solid fa-circle mr-1.5"></i>{{ \App\Models\Order::statusLabel($order->status) }}
        </span>
      </div>
    </div>

    <!-- Riwayat status -->
    <div class="p-6 sm:p-8">
      <h2 class="text-sm font-bold text-gray-900 mb-4">Riwayat Pesanan</h2>
      <div class="space-y-0">
        @php
          $steps = [
            'pending' => ['Pesanan dibuat', 'Pesanan diterima, menunggu pembayaran.'],
            'processing' => ['Pembayaran diterima', 'Pesanan sedang disiapkan.'],
            'shipped' => ['Pesanan dikirim', 'Pesanan dalam perjalanan ke alamat Anda.'],
            'completed' => ['Pesanan selesai', 'Pesanan telah sampai dan selesai.'],
          ];
          $reached = ($order->status === 'cancelled') ? false : true;
        @endphp
        @foreach($steps as $stepStatus => $stepInfo)
        @php
          $active = $reached && array_search($order->status, array_keys($steps)) >= array_search($stepStatus, array_keys($steps));
          $current = $order->status === $stepStatus;
        @endphp
        <div class="flex gap-4">
          <div class="flex flex-col items-center">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm
              {{ $active ? 'bg-[#D26986] text-white' : 'bg-gray-200 text-gray-400' }}">
              <i class="fa-solid {{ $current ? 'fa-circle' : 'fa-check' }}"></i>
            </div>
            @if(!$loop->last)<div class="w-0.5 flex-1 {{ $active ? 'bg-[#D26986]' : 'bg-gray-200' }}"></div>@endif
          </div>
          <div class="pb-6">
            <p class="text-sm font-bold {{ $active ? 'text-gray-900' : 'text-gray-400' }}">{{ $stepInfo[0] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">{{ $stepInfo[1] }}</p>
          </div>
        </div>
        @endforeach
        @if($order->status === 'cancelled')
        <div class="flex gap-4">
          <div class="flex flex-col items-center">
            <div class="w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center text-sm"><i class="fa-solid fa-xmark"></i></div>
          </div>
          <div class="pb-6">
            <p class="text-sm font-bold text-red-600">Pesanan dibatalkan</p>
            <p class="text-xs text-gray-500 mt-0.5">Pembayaran dibatalkan atau kedaluwarsa.</p>
          </div>
        </div>
        @endif
      </div>
    </div>

    <!-- Ringkasan item (tanpa data pribadi lengkap) -->
    <div class="p-6 sm:p-8 border-t border-rose-100 bg-[#FFF9FA]">
      <h2 class="text-sm font-bold text-gray-900 mb-4">Ringkasan Pesanan</h2>
      <div class="space-y-2">
        @foreach($order->items as $item)
        <div class="flex items-center justify-between text-sm">
          <span class="text-gray-600">{{ $item->product_name }} <span class="text-gray-400">× {{ $item->quantity }}</span></span>
          <span class="font-semibold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
        </div>
        @endforeach
        <div class="flex items-center justify-between text-sm pt-3 border-t border-rose-100">
          <span class="text-gray-500">Ongkir ({{ $order->courier->name ?? 'Kurir' }})</span>
          <span class="text-gray-700">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
        </div>
        @if($order->tracking_number)
        <div class="flex items-center justify-between text-sm">
          <span class="text-gray-500">Nomor Resi</span>
          <span class="font-semibold text-indigo-600">{{ $order->tracking_number }}</span>
        </div>
        @endif
        <div class="flex items-center justify-between text-base pt-2">
          <span class="font-bold text-gray-900">Total</span>
          <span class="font-extrabold text-[#D26986]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
        </div>
      </div>
      @if($order->estimated_ready_time)
      <p class="text-xs text-gray-500 mt-4"><i class="fa-regular fa-clock mr-1"></i>Estimasi siap: {{ $order->estimated_ready_time->format('d M Y, H:i') }}</p>
      @endif
    </div>
  </div>
  @elseif(!empty($order_number) && !$order)
  <div class="mt-8 bg-white rounded-3xl border border-dashed border-rose-200 p-12 text-center">
    <p class="text-5xl mb-3">🔍</p>
    <p class="text-gray-600 font-semibold mb-1">Pesanan tidak ditemukan</p>
    <p class="text-sm text-gray-400">Periksa kembali nomor pesanan Anda.</p>
  </div>
  @endif
</section>
@endsection
