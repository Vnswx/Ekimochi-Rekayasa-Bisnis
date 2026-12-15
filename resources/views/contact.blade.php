@extends('layouts.app')

@section('title', 'Kontak Kami - Ekimochi')

@section('content')
@php
  $waNumber   = preg_replace('/[^0-9]/', '', \App\Models\Setting::get('social_whatsapp', '6281234567890'));
  $contactEmail = \App\Models\Setting::get('contact_email', 'halo@ekimochi.id');
  $contactPhone = \App\Models\Setting::get('contact_phone', '+62 812-3456-7890');
  $contactAddress = \App\Models\Setting::get('contact_address', 'Senayan City Lt. LG, Jakarta Selatan');
  $instagram = \App\Models\Setting::get('social_instagram', 'https://instagram.com');
  $tiktok = \App\Models\Setting::get('social_tiktok', 'https://tiktok.com');
@endphp

<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-b from-[#FBE8EE] to-[#FFF9FA] py-16 lg:py-24">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-3xl mx-auto">
      <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white shadow-sm border border-rose-100 mb-6">
        <i class="fa-solid fa-headset text-[#D26986]"></i>
        <span class="text-sm font-semibold text-gray-700">Layanan Pelanggan</span>
      </div>
      <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-[#2D2D2D] leading-tight mb-6">
        Kontak <span class="text-[#D26986]">Kami</span>
      </h1>
      <p class="text-gray-600 text-lg leading-relaxed">
        Tim Ekimochi siap membantu Anda setiap hari. Hubungi kami untuk pertanyaan produk, pesanan, kerja sama, atau katering acara.
      </p>

      <div class="flex flex-wrap items-center justify-center gap-3 mt-8">
        <span class="inline-flex items-center gap-2 bg-white border border-rose-100 shadow-sm px-4 py-2 rounded-full text-xs font-semibold text-gray-700">
          <i class="fa-solid fa-clock text-[#D26986]"></i>
          Setiap hari, 09.00 - 21.00 WIB
        </span>
        <span class="inline-flex items-center gap-2 bg-white border border-rose-100 shadow-sm px-4 py-2 rounded-full text-xs font-semibold text-gray-700">
          <i class="fa-solid fa-bolt text-[#D26986]"></i>
          Respon cepat via WhatsApp
        </span>
        <span class="inline-flex items-center gap-2 bg-white border border-rose-100 shadow-sm px-4 py-2 rounded-full text-xs font-semibold text-gray-700">
          <i class="fa-solid fa-store text-[#D26986]"></i>
          {{ isset($outlets) ? $outlets->count() : 0 }} Outlet Aktif
        </span>
      </div>
    </div>
  </div>
</section>

<!-- Alert Messages -->
@if(session('success'))
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">
  <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg" role="alert">
    <div class="flex items-center">
      <i class="fa-solid fa-circle-check text-xl mr-3"></i>
      <span class="font-medium">{{ session('success') }}</span>
    </div>
  </div>
</section>
@endif

<!-- Kanal Kontak -->
<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="text-center max-w-2xl mx-auto mb-12">
    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900">Pilih Kanal Favorit Anda</h2>
    <p class="text-gray-600 text-sm mt-2">Semua kanal resmi Ekimochi, langsung terhubung ke tim kami</p>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- WhatsApp -->
    <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener"
       class="group bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition p-6 text-center">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-[#D26986] to-[#BD5773] text-white flex items-center justify-center text-xl mb-4 shadow-sm">
        <i class="fa-brands fa-whatsapp"></i>
      </div>
      <span class="inline-block bg-rose-50 text-[#D26986] px-3 py-1 rounded-full text-[10px] font-bold mb-2">PALING CEPAT</span>
      <h3 class="font-extrabold text-gray-900 mb-1 group-hover:text-[#D26986] transition">WhatsApp</h3>
      <p class="text-sm text-gray-600">{{ $contactPhone }}</p>
      <p class="text-xs text-gray-400 mt-1">Setiap hari, 09.00 - 21.00 WIB</p>
      <span class="inline-flex items-center gap-2 text-xs font-bold text-[#D26986] mt-4">
        Chat sekarang <i class="fa-solid fa-arrow-right"></i>
      </span>
    </a>

    <!-- Email -->
    <a href="mailto:{{ $contactEmail }}"
       class="group bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition p-6 text-center">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-rose-100 text-[#D26986] flex items-center justify-center text-xl mb-4">
        <i class="fa-solid fa-envelope"></i>
      </div>
      <span class="inline-block bg-rose-50 text-[#D26986] px-3 py-1 rounded-full text-[10px] font-bold mb-2">RESMI</span>
      <h3 class="font-extrabold text-gray-900 mb-1 group-hover:text-[#D26986] transition">Email</h3>
      <p class="text-sm text-gray-600 break-all">{{ $contactEmail }}</p>
      <p class="text-xs text-gray-400 mt-1">Balasan dalam 1x24 jam kerja</p>
      <span class="inline-flex items-center gap-2 text-xs font-bold text-[#D26986] mt-4">
        Kirim email <i class="fa-solid fa-arrow-right"></i>
      </span>
    </a>

    <!-- Telepon -->
    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}"
       class="group bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition p-6 text-center">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-rose-100 text-[#D26986] flex items-center justify-center text-xl mb-4">
        <i class="fa-solid fa-phone"></i>
      </div>
      <span class="inline-block bg-rose-50 text-[#D26986] px-3 py-1 rounded-full text-[10px] font-bold mb-2">TELEPON</span>
      <h3 class="font-extrabold text-gray-900 mb-1 group-hover:text-[#D26986] transition">Telepon</h3>
      <p class="text-sm text-gray-600">{{ $contactPhone }}</p>
      <p class="text-xs text-gray-400 mt-1">Untuk pesanan dalam jumlah besar</p>
      <span class="inline-flex items-center gap-2 text-xs font-bold text-[#D26986] mt-4">
        Hubungi <i class="fa-solid fa-arrow-right"></i>
      </span>
    </a>

    <!-- Outlet -->
    <a href="{{ route('outlets.index') }}"
       class="group bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition p-6 text-center">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-rose-100 text-[#D26986] flex items-center justify-center text-xl mb-4">
        <i class="fa-solid fa-location-dot"></i>
      </div>
      <span class="inline-block bg-rose-50 text-[#D26986] px-3 py-1 rounded-full text-[10px] font-bold mb-2">DATANG LANGSUNG</span>
      <h3 class="font-extrabold text-gray-900 mb-1 group-hover:text-[#D26986] transition">Outlet Kami</h3>
      <p class="text-sm text-gray-600">{{ $contactAddress }}</p>
      <p class="text-xs text-gray-400 mt-1">Lihat semua outlet &amp; jam buka</p>
      <span class="inline-flex items-center gap-2 text-xs font-bold text-[#D26986] mt-4">
        Lihat outlet <i class="fa-solid fa-arrow-right"></i>
      </span>
    </a>
  </div>
</section>

<!-- Form & Info -->
<section class="pb-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">

    <!-- Form -->
    <div class="lg:col-span-3 bg-white rounded-3xl border border-rose-100 shadow-sm p-6 sm:p-10">
      <div class="flex items-center gap-3 mb-8">
        <div class="w-11 h-11 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986]">
          <i class="fa-solid fa-paper-plane"></i>
        </div>
        <div>
          <h2 class="text-lg font-extrabold text-gray-900">Kirim Pesan</h2>
          <p class="text-xs text-gray-500">Isi formulir, lalu pilih kirim via WhatsApp atau email</p>
        </div>
      </div>

      <form id="contact-form" class="grid grid-cols-1 md:grid-cols-2 gap-6" onsubmit="return sendContactMessage(event);">
        @csrf
        <div>
          <label for="contact-name" class="block text-xs font-semibold text-gray-700 mb-2">Nama Lengkap <span class="text-[#D26986]">*</span></label>
          <div class="relative">
            <i class="fa-solid fa-user absolute left-4 top-1/2 -translate-y-1/2 text-rose-300 text-sm"></i>
            <input id="contact-name" name="name" type="text" value="{{ old('name', Auth::user()->name ?? '') }}" required
                   placeholder="Nama Anda"
                   class="w-full pl-10 pr-4 py-3 rounded-xl border border-rose-200 focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm">
          </div>
        </div>
        <div>
          <label for="contact-email" class="block text-xs font-semibold text-gray-700 mb-2">Email <span class="text-[#D26986]">*</span></label>
          <div class="relative">
            <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-rose-300 text-sm"></i>
            <input id="contact-email" name="email" type="email" value="{{ old('email', Auth::user()->email ?? '') }}" required
                   placeholder="nama@email.com"
                   class="w-full pl-10 pr-4 py-3 rounded-xl border border-rose-200 focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm">
          </div>
        </div>
        <div class="md:col-span-2">
          <label for="contact-phone" class="block text-xs font-semibold text-gray-700 mb-2">Nomor Telepon / WhatsApp</label>
          <div class="relative">
            <i class="fa-brands fa-whatsapp absolute left-4 top-1/2 -translate-y-1/2 text-rose-300 text-sm"></i>
            <input id="contact-phone" name="phone" type="text" value="{{ old('phone') }}"
                   placeholder="08xxxxxxxxxx"
                   class="w-full pl-10 pr-4 py-3 rounded-xl border border-rose-200 focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm">
          </div>
        </div>
        <div class="md:col-span-2">
          <label for="contact-subject" class="block text-xs font-semibold text-gray-700 mb-2">Topik</label>
          <div class="relative">
            <i class="fa-solid fa-tag absolute left-4 top-1/2 -translate-y-1/2 text-rose-300 text-sm"></i>
            <select id="contact-subject" name="subject"
                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-rose-200 focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm bg-white">
              <option value="Pertanyaan Produk">Pertanyaan Produk</option>
              <option value="Status Pesanan">Status Pesanan</option>
              <option value="Katering & Acara">Katering &amp; Acara</option>
              <option value="Kerja Sama / Reseller">Kerja Sama / Reseller</option>
              <option value="Lainnya">Lainnya</option>
            </select>
          </div>
        </div>
        <div class="md:col-span-2">
          <label for="contact-message" class="block text-xs font-semibold text-gray-700 mb-2">Pesan <span class="text-[#D26986]">*</span></label>
          <textarea id="contact-message" name="message" rows="5" required
                    placeholder="Tuliskan pertanyaan atau kebutuhan Anda..."
                    class="w-full px-4 py-3 rounded-xl border border-rose-200 focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm"></textarea>
        </div>

        <div class="md:col-span-2 flex flex-col sm:flex-row gap-3">
          <button type="submit"
                  class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-[#D26986] hover:bg-[#BD5773] text-white text-sm font-bold rounded-full transition transform active:scale-95">
            <i class="fa-brands fa-whatsapp"></i>Kirim via WhatsApp
          </button>
          <button type="button" onclick="sendContactMessage(event, 'email')"
                  class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white border-2 border-[#D26986] text-[#D26986] hover:bg-rose-50 text-sm font-bold rounded-full transition">
            <i class="fa-solid fa-envelope"></i>Kirim via Email
          </button>
        </div>

        <p class="md:col-span-2 text-[11px] text-gray-400 leading-relaxed">
          <i class="fa-solid fa-circle-info text-[#D26986]"></i>
          Pesan akan dibuka melalui aplikasi WhatsApp atau email di perangkat Anda. Untuk pesanan yang sudah ada, mohon cantumkan nomor pesanan (contoh: INV-20261212-001).
        </p>
      </form>
    </div>

    <!-- Info -->
    <div class="lg:col-span-2 space-y-6">
      <div class="bg-white rounded-3xl border border-rose-100 shadow-sm p-6 sm:p-8">
        <h3 class="text-sm font-extrabold text-gray-900 mb-5">Informasi Outlet Utama</h3>
        <ul class="space-y-4 text-sm text-gray-600">
          <li class="flex items-start gap-3">
            <i class="fa-solid fa-location-dot text-[#D26986] mt-1"></i>
            <span>{{ $contactAddress }}</span>
          </li>
          <li class="flex items-start gap-3">
            <i class="fa-solid fa-clock text-[#D26986] mt-1"></i>
            <span>Setiap hari: <span class="font-semibold text-gray-800">10.00 - 21.00 WIB</span></span>
          </li>
          <li class="flex items-start gap-3">
            <i class="fa-solid fa-phone text-[#D26986] mt-1"></i>
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}" class="hover:text-[#D26986] transition">{{ $contactPhone }}</a>
          </li>
          <li class="flex items-start gap-3">
            <i class="fa-solid fa-envelope text-[#D26986] mt-1"></i>
            <a href="mailto:{{ $contactEmail }}" class="hover:text-[#D26986] transition break-all">{{ $contactEmail }}</a>
          </li>
        </ul>

        <div class="mt-6 pt-5 border-t border-rose-100">
          <p class="text-xs font-semibold text-gray-700 mb-3">Ikuti kami</p>
          <div class="flex gap-3">
            <a href="{{ $instagram }}" target="_blank" rel="noopener" title="Instagram"
               class="w-10 h-10 rounded-full bg-rose-50 flex items-center justify-center text-gray-500 hover:bg-[#D26986] hover:text-white transition">
              <i class="fa-brands fa-instagram"></i>
            </a>
            <a href="{{ $tiktok }}" target="_blank" rel="noopener" title="TikTok"
               class="w-10 h-10 rounded-full bg-rose-50 flex items-center justify-center text-gray-500 hover:bg-[#D26986] hover:text-white transition">
              <i class="fa-brands fa-tiktok"></i>
            </a>
            <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener" title="WhatsApp"
               class="w-10 h-10 rounded-full bg-rose-50 flex items-center justify-center text-gray-500 hover:bg-[#D26986] hover:text-white transition">
              <i class="fa-brands fa-whatsapp"></i>
            </a>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-3xl border border-rose-100 shadow-sm p-6 sm:p-8">
        <h3 class="text-sm font-extrabold text-gray-900 mb-5">Bantuan Cepat</h3>
        <div class="space-y-3">
          <a href="{{ route('faq') }}" class="flex items-center gap-3 p-4 bg-rose-50 rounded-2xl hover:bg-rose-100 transition">
            <div class="w-10 h-10 rounded-full bg-white text-[#D26986] flex items-center justify-center">
              <i class="fa-solid fa-circle-question"></i>
            </div>
            <div>
              <p class="text-xs font-bold text-gray-900">Pertanyaan Umum (FAQ)</p>
              <p class="text-[11px] text-gray-500">Pengiriman, pembayaran, penyimpanan mochi</p>
            </div>
          </a>
          <a href="{{ route('tracking.index') }}" class="flex items-center gap-3 p-4 bg-rose-50 rounded-2xl hover:bg-rose-100 transition">
            <div class="w-10 h-10 rounded-full bg-white text-[#D26986] flex items-center justify-center">
              <i class="fa-solid fa-truck-fast"></i>
            </div>
            <div>
              <p class="text-xs font-bold text-gray-900">Lacak Pesanan</p>
              <p class="text-[11px] text-gray-500">Cek status pesanan dengan nomor invoice</p>
            </div>
          </a>
          <a href="{{ route('outlets.index') }}" class="flex items-center gap-3 p-4 bg-rose-50 rounded-2xl hover:bg-rose-100 transition">
            <div class="w-10 h-10 rounded-full bg-white text-[#D26986] flex items-center justify-center">
              <i class="fa-solid fa-store"></i>
            </div>
            <div>
              <p class="text-xs font-bold text-gray-900">Daftar Outlet</p>
              <p class="text-[11px] text-gray-500">Alamat, rute, dan QR code dine-in</p>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Outlet Preview -->
@if(isset($outlets) && $outlets->count())
<section class="pb-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="text-center max-w-2xl mx-auto mb-12">
    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900">Kunjungi Outlet Kami</h2>
    <p class="text-gray-600 text-sm mt-2">Nikmati mochi langsung di tempat atau takeaway</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @foreach($outlets as $outlet)
    <div class="bg-white rounded-3xl border border-rose-100 shadow-md overflow-hidden hover:shadow-xl transition group">
      <div class="relative h-40 bg-gradient-to-br from-[#FBE8EE] to-rose-100 overflow-hidden">
        @if($outlet->image_url)
        <img src="{{ $outlet->image_url }}" alt="Outlet {{ $outlet->name }}" loading="lazy"
             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        @else
        <div class="w-full h-full flex items-center justify-center">
          <i class="fa-solid fa-store text-4xl text-[#D26986]/40"></i>
        </div>
        @endif
        <span class="absolute top-4 left-4 bg-white text-[#D26986] px-3 py-1 rounded-full text-[11px] font-bold shadow-md">
          <i class="fa-solid fa-location-dot mr-1"></i>{{ $outlet->city }}
        </span>
      </div>
      <div class="p-6 space-y-3">
        <h3 class="text-lg font-extrabold text-gray-900 group-hover:text-[#D26986] transition">{{ $outlet->name }}</h3>
        <div class="flex items-start gap-3 text-sm text-gray-600">
          <i class="fa-solid fa-map-marker-alt text-[#D26986] mt-1 shrink-0"></i>
          <p class="leading-relaxed">{{ $outlet->address }}{{ $outlet->city ? ', ' . $outlet->city : '' }}</p>
        </div>
        @if($outlet->phone)
        <div class="flex items-center gap-3 text-sm text-gray-600">
          <i class="fa-solid fa-phone text-[#D26986]"></i>
          <a href="tel:{{ $outlet->phone }}" class="hover:text-[#D26986] transition">{{ $outlet->phone }}</a>
        </div>
        @endif
        <div class="grid grid-cols-2 gap-3 pt-3">
          @if($outlet->latitude && $outlet->longitude)
          <a href="https://www.google.com/maps/dir/?api=1&destination={{ $outlet->latitude }},{{ $outlet->longitude }}"
             target="_blank" rel="noopener"
             class="flex items-center justify-center gap-2 bg-white border-2 border-[#D26986] text-[#D26986] hover:bg-rose-50 font-bold py-2.5 rounded-full transition text-xs">
            <i class="fa-solid fa-directions"></i>Rute
          </a>
          @else
          <span class="flex items-center justify-center gap-2 bg-gray-100 text-gray-400 font-bold py-2.5 rounded-full text-xs">
            <i class="fa-solid fa-directions"></i>Rute
          </span>
          @endif
          <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $outlet->phone ?: $waNumber) }}?text={{ urlencode('Halo Ekimochi, saya ingin bertanya tentang outlet ' . $outlet->name) }}"
             target="_blank" rel="noopener"
             class="flex items-center justify-center gap-2 bg-[#D26986] hover:bg-[#BD5773] text-white font-bold py-2.5 rounded-full transition text-xs">
            <i class="fa-brands fa-whatsapp"></i>Tanya
          </a>
        </div>
      </div>
    </div>
    @endforeach
  </div>

  <div class="text-center mt-10">
    <a href="{{ route('outlets.index') }}"
       class="inline-flex items-center gap-2 bg-white border-2 border-[#D26986] text-[#D26986] hover:bg-rose-50 px-8 py-4 rounded-full font-bold transition">
      <i class="fa-solid fa-store"></i>Lihat Semua Outlet
    </a>
  </div>
</section>
@endif

<!-- CTA Section -->
<section class="bg-gradient-to-r from-[#D26986] to-[#BD5773] py-16">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Butuh Bantuan Cepat?</h2>
    <p class="text-white/90 text-lg mb-8">Chat tim kami di WhatsApp, atau cek jawaban instan di halaman FAQ.</p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener"
         class="inline-flex items-center justify-center gap-2 bg-white text-[#D26986] px-8 py-4 rounded-full font-bold text-lg shadow-xl hover:shadow-2xl hover:scale-105 transition-all">
        <i class="fa-brands fa-whatsapp text-xl"></i>
        <span>Chat via WhatsApp</span>
      </a>
      <a href="{{ route('faq') }}"
         class="inline-flex items-center justify-center gap-2 bg-white/10 backdrop-blur-sm text-white border-2 border-white px-8 py-4 rounded-full font-bold text-lg hover:bg-white hover:text-[#D26986] transition-all">
        <i class="fa-solid fa-circle-question"></i>
        <span>Baca FAQ</span>
      </a>
    </div>
  </div>
</section>

<script>
  // Susun pesan dari formulir lalu buka WhatsApp (default) atau aplikasi email.
  function sendContactMessage(event, channel) {
    if (event) event.preventDefault();

    const form = document.getElementById('contact-form');
    if (!form.checkValidity()) {
      form.reportValidity();
      return false;
    }

    const name = document.getElementById('contact-name').value.trim();
    const email = document.getElementById('contact-email').value.trim();
    const phone = document.getElementById('contact-phone').value.trim();
    const subject = document.getElementById('contact-subject').value;
    const message = document.getElementById('contact-message').value.trim();

    if (channel === 'email') {
      const body = `Nama: ${name}\nEmail: ${email}\nTelepon: ${phone || '-'}\n\n${message}`;
      window.location.href = `mailto:{{ $contactEmail }}?subject=${encodeURIComponent('[' + subject + '] ' + name)}&body=${encodeURIComponent(body)}`;
      return false;
    }

    const text = `Halo Ekimochi!\n\nNama: ${name}\nEmail: ${email}\nTelepon: ${phone || '-'}\nTopik: ${subject}\n\n${message}`;
    window.open(`https://wa.me/{{ $waNumber }}?text=${encodeURIComponent(text)}`, '_blank');
    return false;
  }
</script>
@endsection
