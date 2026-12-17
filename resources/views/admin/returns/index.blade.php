@extends('layouts.admin')

@section('title', 'Retur & Tukar - Admin')

@section('content')
<div class="p-6">
  <h1 class="text-2xl font-bold mb-6">Retur & Tukar</h1>

  <form method="GET" class="mb-4">
    <select name="status" class="border rounded-lg p-2 w-full sm:w-auto" onchange="this.form.submit()">
      <option value="">Semua status</option>
      @foreach(['diajukan','disetujui','ditolak','selesai'] as $s)
        <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
      @endforeach
    </select>
  </form>

  <div class="bg-white rounded-2xl border overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-[#FBE8EE]">
        <tr>
          <th class="p-3 text-left">Pesanan</th>
          <th class="p-3 text-left">Pelanggan</th>
          <th class="p-3 text-left">Jenis</th>
          <th class="p-3 text-left">Status</th>
          <th class="p-3 text-left">Diajukan</th>
          <th class="p-3"></th>
        </tr>
      </thead>
      <tbody>
        @forelse($returns as $r)
          <tr class="border-t">
            <td class="p-3">{{ $r->order->order_number }}</td>
            <td class="p-3">{{ $r->user->name }}</td>
            <td class="p-3">{{ ucfirst($r->type) }}</td>
            <td class="p-3">{{ ucfirst($r->status) }}</td>
            <td class="p-3">{{ $r->created_at->format('d M Y H:i') }}</td>
            <td class="p-3"><a href="{{ route('admin.returns.show', $r) }}" class="text-[#D26986] font-semibold">Detail</a></td>
          </tr>
        @empty
          <tr><td colspan="6" class="p-6 text-center text-gray-500">Belum ada pengajuan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $returns->links() }}</div>
</div>
@endsection
