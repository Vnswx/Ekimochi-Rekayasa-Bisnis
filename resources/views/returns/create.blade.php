@extends('layouts.app')

@section('title', 'Ajukan Retur / Tukar')

@section('content')
<section class="max-w-2xl mx-auto px-4 py-12">
  <h1 class="text-2xl font-bold mb-2">Ajukan Retur / Tukar</h1>
  <p class="text-gray-600 mb-6">Pesanan {{ $order->order_number }}. Retur hanya untuk produk rusak/cacat, diajukan maksimal 24 jam setelah diterima, dengan foto bukti.</p>

  @if($errors->any())
    <div class="bg-red-50 text-red-700 p-4 rounded-xl mb-6">
      <ul class="list-disc ml-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <form method="POST" action="{{ route('orders.retur.store', $order) }}" enctype="multipart/form-data" class="space-y-5 bg-white p-6 rounded-2xl border border-rose-100">
    @csrf
    <div>
      <label class="block font-semibold mb-2">Jenis pengajuan</label>
      <label class="mr-6"><input type="radio" name="type" value="retur" {{ old('type', 'retur') === 'retur' ? 'checked' : '' }}> Retur (produk rusak/cacat)</label>
      <label><input type="radio" name="type" value="tukar" {{ old('type') === 'tukar' ? 'checked' : '' }}> Tukar (kesalahan pengiriman)</label>
    </div>
    <div>
      <label class="block font-semibold mb-2" for="reason">Alasan (minimal 10 karakter)</label>
      <textarea id="reason" name="reason" rows="4" class="w-full border rounded-xl p-3" required>{{ old('reason') }}</textarea>
    </div>
    <div>
      <label class="block font-semibold mb-2" for="photo">Foto bukti produk</label>
      <input id="photo" type="file" name="photo" accept="image/*" required>
    </div>
    <button type="submit" class="bg-[#D26986] hover:bg-[#BD5773] text-white px-6 py-3 rounded-full font-semibold">Kirim Pengajuan</button>
  </form>
</section>
@endsection