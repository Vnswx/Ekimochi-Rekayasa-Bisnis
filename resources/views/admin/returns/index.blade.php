@extends('layouts.admin')

@section('title', 'Manajemen Retur - Ekimochi')

@section('content')
<div class="p-6 lg:p-8">
  <nav class="text-sm text-gray-500 mb-6">
    <a href="{{ route('admin.dashboard') }}" class="hover:text-[#D26986] transition">Beranda</a>
    <span class="mx-2">/</span>
    <span class="text-gray-900 font-semibold">Retur & Pengembalian (RMA)</span>
  </nav>

  <div class="flex items-center justify-between mb-6">
    <div>
      <h1 class="text-2xl font-extrabold text-gray-900">Manajemen Retur</h1>
      <p class="text-sm text-gray-500 mt-1">{{ $pendingCount }} pengajuan menunggu proses.</p>
    </div>
  </div>

  @if(session('success'))
  <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-lg text-sm text-green-700">{{ session('success') }}</div>
  @endif
  @if(session('error'))
  <div class="mb-6 bg-red-50 border-l-4 border-red-400 p-4 rounded-lg text-sm text-red-700">{{ session('error') }}</div>
  @endif

  <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nomor Retur</th>
          <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Pelanggan</th>
          <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Pesanan</th>
          <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Alasan</th>
          <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
          <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
          <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        @forelse($returns as $return)
        <tr class="hover:bg-gray-50">
          <td class="px-6 py-4 text-sm font-bold text-gray-900">{{ $return->return_number }}</td>
          <td class="px-6 py-4 text-sm text-gray-700">{{ $return->user->name }}</td>
          <td class="px-6 py-4 text-sm text-gray-600">{{ $return->order->order_number }}</td>
          <td class="px-6 py-4 text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $return->reason)) }}</td>
          <td class="px-6 py-4">
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
              @if($return->status === 'pending') bg-amber-100 text-amber-800
              @elseif($return->status === 'approved') bg-blue-100 text-blue-800
              @elseif($return->status === 'completed') bg-green-100 text-green-800
              @else bg-red-100 text-red-800 @endif">
              {{ \App\Models\OrderReturn::statusLabels()[$return->status] ?? $return->status }}
            </span>
          </td>
          <td class="px-6 py-4 text-sm text-gray-500">{{ $return->created_at->format('d M Y') }}</td>
          <td class="px-6 py-4 text-right">
            <a href="{{ route('admin.returns.show', $return) }}" class="inline-flex items-center px-3 py-1.5 bg-[#D26986] hover:bg-[#BD5773] text-white text-xs font-semibold rounded-lg transition">
              <i class="fa-solid fa-eye mr-1"></i>Detail
            </a>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-400">Belum ada pengajuan retur.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-6">
    {{ $returns->links() }}
  </div>
</div>
@endsection
