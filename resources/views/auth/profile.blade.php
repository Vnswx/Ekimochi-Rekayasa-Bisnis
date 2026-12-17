@extends('layouts.app')

@section('title', 'Profile - Ekimochi')

@section('content')
<div class="container max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
  @if(session('success'))
  <div class="mb-6 p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm flex items-center gap-3">
    <i class="fa-solid fa-circle-check text-xl"></i>
    <span>{{ session('success') }}</span>
  </div>
  @endif

  <!-- Profile Card -->
  <div class="bg-white rounded-3xl shadow-lg border border-rose-100 overflow-hidden">
    <!-- Profile Header -->
    <div class="bg-gradient-to-r from-[#D26986] to-[#BD5773] p-4 sm:p-8 text-white">
      <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 sm:gap-6">
        @if($user->profile_photo)
          <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="w-20 h-20 sm:w-24 sm:h-24 rounded-full object-cover border-4 border-white/30 shadow-lg">
        @else
          <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-white/20 flex items-center justify-center text-3xl sm:text-4xl font-bold border-4 border-white/30">
            {{ $user->initial }}
          </div>
        @endif
        <div class="text-center sm:text-left">
          <h1 class="text-2xl sm:text-3xl font-bold">{{ $user->name }}</h1>
          {{-- <p class="text-white/90 mt-1">@{{ $user->username }}</p> --}}
          <span class="inline-block mt-2 px-3 py-1 bg-white/20 rounded-full text-xs font-semibold uppercase">
            {{ $user->role }}
          </span>
        </div>
      </div>
    </div>

    <!-- Profile Body -->
    <div class="p-4 sm:p-8">
      <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-4 sm:mb-6 pb-3 border-b-2 border-rose-100">Informasi Akun</h2>
      
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 mb-6 sm:mb-8">
        <div>
          <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Username</label>
          <p class="text-base font-medium text-gray-900">{{ $user->username }}</p>
        </div>
        
        <div>
          <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Email</label>
          <p class="text-base font-medium text-gray-900 break-all">{{ $user->email ?? 'Belum diisi' }}</p>
        </div>
        
        <div>
          <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Role</label>
          <p class="text-base font-medium text-gray-900">{{ ucfirst($user->role) }}</p>
        </div>
        
        <div>
          <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Bergabung Sejak</label>
          <p class="text-base font-medium text-gray-900">{{ $user->created_at->format('d M Y') }}</p>
        </div>
      </div>

      <a href="{{ route('profile.edit') }}" class="inline-flex items-center justify-center w-full sm:w-auto gap-2 bg-[#D26986] hover:bg-[#BD5773] text-white px-6 py-3 rounded-full font-semibold text-sm shadow-md transition transform active:scale-95">
        <i class="fa-solid fa-pen-to-square"></i>
        <span>Edit Profile</span>
      </a>

      <!-- Menu Pengaturan Akun -->
      <div class="mt-8 pt-6 border-t-2 border-rose-100">
        <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-4">Pengaturan Akun</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
          <a href="{{ route('notification.index') }}" class="group flex items-start gap-4 p-4 rounded-2xl bg-rose-50 border border-rose-100 hover:border-[#D26986] hover:shadow-md transition">
            <span class="w-11 h-11 rounded-xl bg-white text-[#D26986] flex items-center justify-center shrink-0 shadow-sm">
              <i class="fa-solid fa-bell"></i>
            </span>
            <span class="flex-1 min-w-0">
              <span class="block text-sm font-bold text-gray-900">Preferensi Notifikasi</span>
              <span class="block text-xs text-gray-600 mt-1 leading-relaxed">Atur notifikasi promo, status pesanan, dan channel pengiriman.</span>
            </span>
            <i class="fa-solid fa-chevron-right text-xs text-gray-400 mt-2 group-hover:text-[#D26986] transition"></i>
          </a>

          <a href="{{ route('profile.edit') }}" class="group flex items-start gap-4 p-4 rounded-2xl bg-white border border-rose-100 hover:border-[#D26986] hover:shadow-md transition">
            <span class="w-11 h-11 rounded-xl bg-rose-50 text-[#D26986] flex items-center justify-center shrink-0">
              <i class="fa-solid fa-pen-to-square"></i>
            </span>
            <span class="flex-1 min-w-0">
              <span class="block text-sm font-bold text-gray-900">Edit Profile</span>
              <span class="block text-xs text-gray-600 mt-1 leading-relaxed">Perbarui nama, email, password, dan foto profil.</span>
            </span>
            <i class="fa-solid fa-chevron-right text-xs text-gray-400 mt-2 group-hover:text-[#D26986] transition"></i>
          </a>
        </div>
      </div>


      <!-- Riwayat Pesanan -->
      <div class="mt-8 bg-white rounded-3xl shadow-lg border border-rose-100 overflow-hidden">
        <div class="p-4 sm:p-6 border-b-2 border-rose-100 flex flex-wrap items-center justify-between gap-3">
          <h2 class="text-lg sm:text-xl font-bold text-gray-900">
            <i class="fa-solid fa-receipt text-[#D26986] mr-2"></i>Riwayat Pesanan
          </h2>
          <a href="{{ route('tracking.index') }}" class="text-xs font-bold text-[#D26986] hover:underline">
            <i class="fa-solid fa-truck-fast mr-1"></i>Lacak Pesanan Lain
          </a>
        </div>

        @if($orders->isEmpty())
        <div class="p-10 text-center">
          <div class="w-16 h-16 mx-auto rounded-full bg-rose-50 flex items-center justify-center mb-3">
            <i class="fa-solid fa-box-open text-2xl text-[#D26986]"></i>
          </div>
          <p class="text-sm font-semibold text-gray-800">Belum ada pesanan</p>
          <p class="text-xs text-gray-500 mt-1 mb-4">Yuk mulai belanja mochi favoritmu!</p>
          <a href="{{ route('catalog.index') }}" class="inline-block bg-[#D26986] hover:bg-[#BD5773] text-white text-xs font-bold px-5 py-2.5 rounded-full transition">Lihat Katalog</a>
        </div>
        @else
        <div class="divide-y divide-rose-100">
          @foreach($orders as $order)
          <div class="p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3 hover:bg-rose-50/40 transition">
            <div class="min-w-0">
              <a href="{{ route('orders.show', $order) }}" class="font-bold text-sm text-gray-900 hover:text-[#D26986] transition">{{ $order->order_number }}</a>
              <p class="text-xs text-gray-500 mt-0.5">
                {{ $order->created_at->format('d M Y, H:i') }} WIB
                @if($order->items_count) &middot; {{ $order->items_count }} item @endif
              </p>
            </div>
            <div class="flex items-center gap-3">
              <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold
                @if($order->status === 'pending') bg-amber-100 text-amber-800
                @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                @elseif($order->status === 'shipped') bg-indigo-100 text-indigo-800
                @elseif($order->status === 'completed') bg-green-100 text-green-800
                @else bg-red-100 text-red-800 @endif">
                <i class="fa-solid fa-circle mr-1"></i>{{ \App\Models\Order::statusLabel($order->status) }}
              </span>
              <span class="text-sm font-extrabold text-[#D26986]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
              <a href="{{ route('tracking.index', ['order' => $order->order_number]) }}" title="Lacak pesanan" class="w-9 h-9 rounded-full bg-white border border-rose-200 text-[#D26986] hover:bg-rose-50 flex items-center justify-center transition">
                <i class="fa-solid fa-truck-fast text-xs"></i>
              </a>
              <a href="{{ route('orders.show', $order) }}" title="Detail pesanan" class="w-9 h-9 rounded-full bg-[#D26986] hover:bg-[#BD5773] text-white flex items-center justify-center transition">
                <i class="fa-solid fa-eye text-xs"></i>
              </a>
            </div>
          </div>
          @endforeach
        </div>
        <div class="p-4 border-t border-rose-100">
          {{ $orders->links('pagination::tailwind') }}
        </div>
        @endif
      </div>

      @if(!$user->email)
      <div class="mt-6 p-4 bg-amber-50 border-l-4 border-amber-400 rounded-lg">
        <p class="text-sm font-semibold text-amber-800">Email belum diisi</p>
        <p class="text-xs text-amber-700 mt-1">Tambahkan email untuk menggunakan fitur reset password</p>
      </div>
      @endif

      <!-- Stats -->
      <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-2 sm:gap-4">
        <div class="bg-rose-50 p-3 sm:p-4 rounded-2xl text-center border border-rose-100">
          <p class="text-xl sm:text-2xl font-bold text-[#D26986]">{{ $user->created_at->diffInDays(now()) }}</p>
          <p class="text-xs text-gray-600 mt-1">Hari Bergabung</p>
        </div>
        <div class="bg-rose-50 p-3 sm:p-4 rounded-2xl text-center border border-rose-100">
          <p class="text-xl sm:text-2xl font-bold text-[#D26986]">{{ $user->profile_photo ? '✓' : '○' }}</p>
          <p class="text-xs text-gray-600 mt-1">Foto Profile</p>
        </div>
        <div class="bg-rose-50 p-3 sm:p-4 rounded-2xl text-center border border-rose-100">
          <p class="text-xl sm:text-2xl font-bold text-[#D26986]">{{ $user->email ? '✓' : '○' }}</p>
          <p class="text-xs text-gray-600 mt-1">Email Verified</p>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
