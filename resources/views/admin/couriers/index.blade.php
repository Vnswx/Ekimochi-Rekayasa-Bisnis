@extends('layouts.admin')

@section('title', 'Kurir & Ongkir - Ekimochi')

@section('content')
<div class="p-6 lg:p-8">
  <nav class="text-sm text-gray-500 mb-6">
    <a href="{{ route('admin.dashboard') }}" class="hover:text-[#D26986] transition">Beranda</a>
    <span class="mx-2">/</span>
    <span class="text-gray-900 font-semibold">Kurir & Tarif Ongkir</span>
  </nav>

  <h1 class="text-2xl font-extrabold text-gray-900 mb-2">Kurir & Tarif Ongkir</h1>
  <p class="text-sm text-gray-500 mb-8">Ongkir dihitung otomatis: biaya dasar + tarif per km × jarak pengiriman.</p>

  @if(session('success'))
  <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-lg text-sm text-green-700">{{ session('success') }}</div>
  @endif

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kurir</th>
            <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Biaya Dasar</th>
            <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Per Km</th>
            <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @foreach($couriers as $courier)
          <tr class="hover:bg-gray-50">
            <td class="px-6 py-4">
              <p class="text-sm font-bold text-gray-900">{{ $courier->name }}</p>
              <p class="text-xs text-gray-400">Contoh 5 km: Rp {{ number_format($courier->costFor(5), 0, ',', '.') }}</p>
            </td>
            <td class="px-6 py-4 text-sm text-right">Rp {{ number_format($courier->base_fee, 0, ',', '.') }}</td>
            <td class="px-6 py-4 text-sm text-right">Rp {{ number_format($courier->per_km, 0, ',', '.') }}</td>
            <td class="px-6 py-4 text-center">
              <form method="POST" action="{{ route('admin.couriers.toggle', $courier) }}">
                @csrf
                <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $courier->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                  {{ $courier->is_active ? 'Aktif' : 'Nonaktif' }}
                </button>
              </form>
            </td>
            <td class="px-6 py-4 text-right">
              <div class="flex justify-end gap-2">
                <form method="POST" action="{{ route('admin.couriers.destroy', $courier) }}" onsubmit="return confirm('Hapus kurir ini?')">
                  @csrf
                  @method('DELETE')
                  <button class="text-red-500 hover:text-red-700"><i class="fa-solid fa-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 h-fit">
      <h2 class="text-sm font-bold text-gray-900 mb-4">Tambah Kurir</h2>
      <form method="POST" action="{{ route('admin.couriers.store') }}" class="space-y-4">
        @csrf
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-2">Nama Kurir</label>
          <input type="text" name="name" required placeholder="mis. JNE Reguler" class="w-full px-3 py-2.5 border border-gray-300 rounded-xl text-sm">
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-700 mb-2">Biaya Dasar (Rp)</label>
            <input type="number" name="base_fee" step="0.01" min="0" required class="w-full px-3 py-2.5 border border-gray-300 rounded-xl text-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-700 mb-2">Per Km (Rp)</label>
            <input type="number" name="per_km" step="0.01" min="0" required class="w-full px-3 py-2.5 border border-gray-300 rounded-xl text-sm">
          </div>
        </div>
        <button type="submit" class="w-full px-4 py-3 bg-[#D26986] hover:bg-[#BD5773] text-white text-sm font-bold rounded-xl transition">
          <i class="fa-solid fa-plus mr-2"></i>Tambahkan
        </button>
      </form>
    </div>
  </div>
</div>
@endsection
