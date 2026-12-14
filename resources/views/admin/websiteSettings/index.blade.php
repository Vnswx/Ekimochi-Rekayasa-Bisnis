@extends('layouts.admin')

@section('title', 'Pengaturan Website - Ekimochi')

@section('content')
<div class="p-6 lg:p-8">
  <nav class="text-sm text-gray-500 mb-6">
    <a href="{{ route('admin.dashboard') }}" class="hover:text-[#D26986] transition">Beranda</a>
    <span class="mx-2">/</span>
    <span class="text-gray-900 font-semibold">Pengaturan Website</span>
  </nav>

  <div class="flex items-start justify-between mb-6">
    <div>
      <h1 class="text-2xl font-extrabold text-gray-900">Pengaturan Website</h1>
      <p class="text-sm text-gray-500 mt-1">Logo, favicon, nama toko, dan informasi kontak yang dipakai di seluruh halaman.</p>
    </div>
  </div>

  @if(session('success'))
  <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-lg text-sm text-green-700">{{ session('success') }}</div>
  @endif

  <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 lg:p-8">
      <h2 class="text-lg font-bold text-gray-900 mb-6">Identitas Toko</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-2">Nama Toko</label>
          <input type="text" name="store_name" value="{{ old('store_name', $settings['store_name'] ?? '') }}" required
                 class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm">
          @error('store_name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-2">Tagline</label>
          <input type="text" name="store_tagline" value="{{ old('store_tagline', $settings['store_tagline'] ?? '') }}"
                 class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm">
          @error('store_tagline')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-2">Logo (PNG/JPG/SVG, maks 2MB)</label>
          <input type="file" name="logo" accept="image/*"
                 class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm bg-white">
          @error('logo')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
          @if($settings['logo_path'])
          <div class="mt-3 flex items-center gap-3">
            <img src="{{ asset('storage/' . $settings['logo_path']) }}" alt="Logo" class="h-12 object-contain">
            <span class="text-xs text-gray-400">Logo saat ini</span>
          </div>
          @endif
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-2">Favicon (PNG/ICO, maks 1MB)</label>
          <input type="file" name="favicon" accept="image/*"
                 class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm bg-white">
          @error('favicon')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
          @if($settings['favicon_path'])
          <div class="mt-3 flex items-center gap-3">
            <img src="{{ asset('storage/' . $settings['favicon_path']) }}" alt="Favicon" class="h-8 w-8 object-contain">
            <span class="text-xs text-gray-400">Favicon saat ini</span>
          </div>
          @endif
        </div>
      </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 lg:p-8">
      <h2 class="text-lg font-bold text-gray-900 mb-6">Informasi Kontak</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-2">Email</label>
          <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                 class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm">
          @error('contact_email')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-2">Telepon / WhatsApp</label>
          <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}"
                 class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm">
          @error('contact_phone')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="md:col-span-2">
          <label class="block text-xs font-semibold text-gray-700 mb-2">Alamat</label>
          <input type="text" name="contact_address" value="{{ old('contact_address', $settings['contact_address'] ?? '') }}"
                 class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm">
          @error('contact_address')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-2">Instagram (URL)</label>
          <input type="url" name="social_instagram" value="{{ old('social_instagram', $settings['social_instagram'] ?? '') }}"
                 class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm">
          @error('social_instagram')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-2">TikTok (URL)</label>
          <input type="url" name="social_tiktok" value="{{ old('social_tiktok', $settings['social_tiktok'] ?? '') }}"
                 class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm">
          @error('social_tiktok')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-2">WhatsApp (nomor, format 628xxxx)</label>
          <input type="text" name="social_whatsapp" value="{{ old('social_whatsapp', $settings['social_whatsapp'] ?? '') }}"
                 class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm">
          @error('social_whatsapp')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>
      </div>
    </div>

    <div class="flex justify-end">
      <button type="submit" class="px-8 py-3 bg-[#D26986] hover:bg-[#BD5773] text-white font-bold rounded-xl transition">
        <i class="fa-solid fa-floppy-disk mr-2"></i>Simpan Pengaturan
      </button>
    </div>
  </form>
</div>
@endsection
