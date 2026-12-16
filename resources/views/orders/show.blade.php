@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<section class="max-w-2xl mx-auto px-4 py-12">
  <h1 class="text-2xl font-bold mb-4">Pesanan {{ $order->order_number }}</h1>

  @if(session('success'))
    <div class="bg-green-50 text-green-700 p-3 rounded-xl mb-4">{{ session('success') }}</div>
  @endif

  <div class="bg-white p-6 rounded-2xl border border-rose-100 space-y-2">
    <p><b>Status:</b> {{ \App\Models\Order::statusLabel($order->status) }}</p>
    <p><b>Total:</b> Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
    @foreach($order->items as $item)
      <p class="text-sm text-gray-600">{{ $item->quantity }}x {{ $item->product_name }}</p>
    @endforeach

    <div class="flex flex-wrap gap-3 pt-3">
      <a href="{{ route('tracking.index', ['order' => $order->order_number]) }}" class="inline-flex items-center bg-white border-2 border-[#D26986] text-[#D26986] hover:bg-rose-50 px-5 py-2 rounded-full text-sm font-semibold transition">
        <i class="fa-solid fa-truck-fast mr-2"></i>Lacak Pesanan
      </a>
      @auth
      <a href="{{ route('profile.show') }}" class="inline-flex items-center bg-white border border-rose-200 text-gray-600 hover:bg-rose-50 px-5 py-2 rounded-full text-sm font-semibold transition">
        <i class="fa-solid fa-arrow-left mr-2"></i>Riwayat Pesanan
      </a>
      @endauth
    </div>

    @if($order->status === 'completed' && !$hasReturn)
      @auth
      <a href="{{ route('orders.retur.create', $order) }}" class="inline-block mt-4 bg-[#D26986] text-white px-5 py-2 rounded-full font-semibold">Ajukan Retur / Tukar</a>
      @endauth
    @elseif($hasReturn)
      <p class="mt-4 text-sm text-gray-500">Pesanan ini sudah pernah diajukan retur/tukar.</p>
    @endif
  </div>
</section>
@endsection