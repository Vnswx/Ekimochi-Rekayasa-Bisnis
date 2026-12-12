@extends('layouts.app')

@section('title', 'Pengajuan Retur - Ekimochi')

@section('content')
<section class="py-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
  <nav class="text-xs text-gray-500 mb-6">
    <a href="{{ route('home') }}" class="hover:text-[#D26986] transition">Beranda</a>
    <span class="mx-2">/</span>
    <span class="text-gray-900 font-semibold">Retur & Pengembalian</span>
  </nav>

  <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-2">
    <i class="fa-solid fa-rotate-left text-[#D26986] mr-2"></i>Retur & Pengembalian
  </h1>
  <p class="text-sm text-gray-500 mb-8">Ajukan pengembalian untuk pesanan yang sudah selesai, maksimal 24 jam setelah diterima (sesuai FAQ).</p>

  @if(session('success'))
  <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-lg text-sm text-green-700">{{ session('success') }}</div>
  @endif
  @if(session('error'))
  <div class="mb-6 bg-red-50 border-l-4 border-red-400 p-4 rounded-lg text-sm text-red-700">{{ session('error') }}</div>
  @endif

  <!-- Form ajukan retur -->
  <div class="bg-white rounded-3xl border border-rose-100 shadow-sm p-6 sm:p-8 mb-10">
    <h2 class="text-lg font-bold text-gray-900 mb-4">Ajukan Retur</h2>
    @if($eligibleOrders->isNotEmpty())
    <form method="POST" action="{{ route('returns.store') }}" class="space-y-4">
      @csrf
      <div>
        <label class="block text-xs font-semibold text-gray-700 mb-2">Pilih Pesanan (selesai, dalam 24 jam)</label>
        <select name="order_id" required class="w-full px-4 py-3 rounded-xl border border-rose-200 focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm bg-white">
          @foreach($eligibleOrders as $order)
          <option value="{{ $order->id }}">{{ $order->order_number }} — Rp {{ number_format($order->total_amount, 0, ',', '.') }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-700 mb-2">Alasan Retur</label>
        <select name="reason" required class="w-full px-4 py-3 rounded-xl border border-rose-200 focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm bg-white">
          <option value="rusak">Produk rusak saat diterima</option>
          <option value="cacat">Produk cacat produksi</option>
          <option value="salah">Produk tidak sesuai pesanan</option>
          <option value="tidak_sesuai">Tidak sesuai deskripsi</option>
          <option value="lainnya">Lainnya</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-700 mb-2">Penjelasan (opsional)</label>
        <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl border border-rose-200 focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm" placeholder="Sertakan detail keluhan..."></textarea>
      </div>
      <button type="submit" class="px-6 py-3 bg-[#D26986] hover:bg-[#BD5773] text-white text-sm font-bold rounded-full transition">
        <i class="fa-solid fa-paper-plane mr-2"></i>Ajukan Retur
      </button>
    </form>
    @else
    <div class="bg-gray-50 rounded-xl p-6 text-center">
      <p class="text-sm text-gray-500">Tidak ada pesanan yang bisa diretur saat ini.</p>
      <p class="text-xs text-gray-400 mt-1">Retur hanya bisa diajukan untuk pesanan berstatus Selesai dalam 24 jam terakhir.</p>
    </div>
    @endif
  </div>

  <!-- Riwayat pengajuan -->
  <h2 class="text-lg font-bold text-gray-900 mb-4">Riwayat Pengajuan</h2>
  @forelse($returns as $return)
  <div class="bg-white rounded-2xl border border-rose-100 shadow-sm p-5 mb-4 flex flex-wrap items-center justify-between gap-4">
    <div>
      <p class="text-sm font-bold text-gray-900">{{ $return->return_number }}</p>
      <p class="text-xs text-gray-500 mt-0.5">{{ $return->order->order_number }} • {{ $return->created_at->format('d M Y, H:i') }}</p>
      <p class="text-xs text-gray-600 mt-1">{{ ucfirst(str_replace('_', ' ', $return->reason)) }}</p>
      @if($return->refund_amount)
      <p class="text-xs text-[#D26986] font-semibold mt-1">Refund: Rp {{ number_format($return->refund_amount, 0, ',', '.') }}</p>
      @endif
    </div>
    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold
      @if($return->status === 'pending') bg-amber-100 text-amber-800
      @elseif($return->status === 'approved') bg-blue-100 text-blue-800
      @elseif($return->status === 'completed') bg-green-100 text-green-800
      @else bg-red-100 text-red-800 @endif">
      {{ \App\Models\OrderReturn::statusLabels()[$return->status] ?? $return->status }}
    </span>
    @if($return->admin_note)
    <p class="w-full text-xs text-gray-500 mt-2"><strong>Catatan admin:</strong> {{ $return->admin_note }}</p>
    @endif
  </div>
  @empty
  <div class="bg-white rounded-2xl border border-dashed border-rose-200 p-10 text-center">
    <p class="text-sm text-gray-500">Belum ada pengajuan retur.</p>
  </div>
  @endforelse
</section>
@endsection
