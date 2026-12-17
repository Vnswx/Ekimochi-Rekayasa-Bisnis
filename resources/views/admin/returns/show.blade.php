@extends('layouts.admin')

@section('title', 'Detail Retur - Admin')

@section('content')
<div class="p-6 max-w-3xl">
  <a href="{{ route('admin.returns.index') }}" class="text-[#D26986]">&larr; Kembali</a>
  <h1 class="text-xl sm:text-2xl font-bold my-4">Pengajuan {{ ucfirst($return->type) }} — {{ $return->order->order_number }}</h1>

  @if(session('success'))
    <div class="bg-green-50 text-green-700 p-3 rounded-xl mb-4">{{ session('success') }}</div>
  @endif

  <div class="bg-white p-6 rounded-2xl border space-y-2 mb-6">
    <p><b>Pelanggan:</b> {{ $return->user->name }}</p>
    <p><b>Alasan:</b> {{ $return->reason }}</p>
    @if($return->photo_path)
      <p><b>Foto bukti:</b></p>
      <img src="{{ asset('storage/'.$return->photo_path) }}" alt="Bukti" class="w-full max-w-xs h-auto rounded-xl">
    @endif
    <p><b>Total pesanan:</b> Rp {{ number_format($return->order->total_amount, 0, ',', '.') }}</p>
  </div>

  <form method="POST" action="{{ route('admin.returns.update', $return) }}" class="bg-white p-6 rounded-2xl border space-y-4">
    @csrf
    @method('PATCH')
    <div>
      <label class="block font-semibold mb-1">Status</label>
      <select name="status" class="border rounded-lg p-2 w-full">
        @foreach(['diajukan','disetujui','ditolak','selesai'] as $s)
          <option value="{{ $s }}" {{ $return->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="block font-semibold mb-1">Nilai refund (Rp)</label>
      <input type="number" step="0.01" min="0" name="refund_amount" value="{{ $return->refund_amount }}" class="border rounded-lg p-2 w-full">
    </div>
    <div>
      <label class="block font-semibold mb-1">Status refund</label>
      <select name="refund_status" class="border rounded-lg p-2 w-full">
        @foreach(['none','pending','done'] as $s)
          <option value="{{ $s }}" {{ $return->refund_status === $s ? 'selected' : '' }}>{{ $s }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="block font-semibold mb-1">Catatan admin</label>
      <textarea name="admin_note" rows="3" class="border rounded-lg p-2 w-full">{{ $return->admin_note }}</textarea>
    </div>
    <p class="text-xs text-gray-500">Refund ini hanya dicatat. Pengembalian dana nyata lewat Midtrans belum dikerjakan.</p>
    <button type="submit" class="bg-[#D26986] text-white px-6 py-2 rounded-full font-semibold">Simpan</button>
  </form>
</div>
@endsection
