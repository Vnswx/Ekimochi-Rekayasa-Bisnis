@extends('layouts.app')

@section('title', 'Kontak Kami - Ekimochi')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-b from-[#FBE8EE] to-[#FFF9FA] py-14 lg:py-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-3xl mx-auto">
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#2D2D2D] leading-tight mb-4">
        Kontak <span class="text-[#D26986]">Kami</span>
      </h1>
      <p class="text-gray-600 leading-relaxed">
        Tim Ekimochi siap membantu Anda — pertanyaan, kerja sama, atau sekadar sapaan manis.
      </p>
    </div>
  </div>
</section>

<section class="py-14 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="bg-white rounded-3xl border border-rose-100 shadow-sm p-8 text-center">
      <div class="w-14 h-14 mx-auto rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] mb-4">
        <i class="fa-solid fa-envelope text-xl"></i>
      </div>
      <h3 class="font-bold text-gray-900 mb-1">Email</h3>
      <p class="text-sm text-gray-500">halo@ekimochi.id</p>
      <p class="text-xs text-gray-400 mt-1">Balasan dalam 1x24 jam kerja</p>
    </div>
    <div class="bg-white rounded-3xl border border-rose-100 shadow-sm p-8 text-center">
      <div class="w-14 h-14 mx-auto rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] mb-4">
        <i class="fa-brands fa-whatsapp text-xl"></i>
      </div>
      <h3 class="font-bold text-gray-900 mb-1">WhatsApp</h3>
      <p class="text-sm text-gray-500">+62 812-3456-7890</p>
      <p class="text-xs text-gray-400 mt-1">Setiap hari, 09.00 - 21.00 WIB</p>
    </div>
    <div class="bg-white rounded-3xl border border-rose-100 shadow-sm p-8 text-center">
      <div class="w-14 h-14 mx-auto rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] mb-4">
        <i class="fa-solid fa-location-dot text-xl"></i>
      </div>
      <h3 class="font-bold text-gray-900 mb-1">Outlet Kami</h3>
      <p class="text-sm text-gray-500">Senayan City Lt. LG, Jakarta Selatan</p>
      <p class="text-xs text-gray-400 mt-1">Lihat <a href="{{ route('outlets.index') }}" class="text-[#D26986] font-semibold hover:underline">semua outlet</a></p>
    </div>
  </div>

  <div class="mt-10 bg-white rounded-3xl border border-rose-100 shadow-sm p-6 sm:p-10">
    <h2 class="text-xl font-bold text-gray-900 mb-6">Kirim Pesan</h2>
    <form class="grid grid-cols-1 md:grid-cols-2 gap-6">
      @csrf
      <div>
        <label class="block text-xs font-semibold text-gray-700 mb-2">Nama Lengkap</label>
        <input type="text" required class="w-full px-4 py-3 rounded-xl border border-rose-200 focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm">
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-700 mb-2">Email</label>
        <input type="email" required class="w-full px-4 py-3 rounded-xl border border-rose-200 focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm">
      </div>
      <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-gray-700 mb-2">Pesan</label>
        <textarea rows="5" required class="w-full px-4 py-3 rounded-xl border border-rose-200 focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm"></textarea>
      </div>
      <div class="md:col-span-2">
        <button type="submit" class="px-6 py-3 bg-[#D26986] hover:bg-[#BD5773] text-white text-sm font-bold rounded-full transition" onclick="event.preventDefault(); alert('Terima kasih! Pesan Anda akan segera kami balas.');">
          Kirim Pesan
        </button>
      </div>
    </form>
  </div>
</section>
@endsection
