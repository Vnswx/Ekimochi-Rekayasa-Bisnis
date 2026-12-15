@extends('layouts.app')

@section('title', 'Syarat & Ketentuan - Ekimochi')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-b from-[#FBE8EE] to-[#FFF9FA] py-16 lg:py-24">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-3xl mx-auto">
      <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white shadow-sm border border-rose-100 mb-6">
        <i class="fa-solid fa-file-shield text-[#D26986]"></i>
        <span class="text-sm font-semibold text-gray-700">Pusat Informasi</span>
      </div>
      <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-[#2D2D2D] leading-tight mb-6">
        Syarat & <span class="text-[#D26986]">Ketentuan</span>
      </h1>
      <p class="text-gray-600 text-lg leading-relaxed">
        Mohon baca dengan saksama sebelum menggunakan layanan Ekimochi. Ketentuan ini mengatur penggunaan situs, pemesanan, pembayaran, hingga pengiriman produk kami.
      </p>

      <!-- Meta Info -->
      <div class="flex flex-wrap items-center justify-center gap-3 mt-8">
        <span class="inline-flex items-center gap-2 bg-white border border-rose-100 shadow-sm px-4 py-2 rounded-full text-xs font-semibold text-gray-700">
          <i class="fa-solid fa-calendar-check text-[#D26986]"></i>
          Terakhir diperbarui: Desember 2026
        </span>
        <span class="inline-flex items-center gap-2 bg-white border border-rose-100 shadow-sm px-4 py-2 rounded-full text-xs font-semibold text-gray-700">
          <i class="fa-solid fa-list-check text-[#D26986]"></i>
          9 Poin Ketentuan
        </span>
        <span class="inline-flex items-center gap-2 bg-white border border-rose-100 shadow-sm px-4 py-2 rounded-full text-xs font-semibold text-gray-700">
          <i class="fa-solid fa-shield-heart text-[#D26986]"></i>
          Berlaku untuk semua pesanan
        </span>
      </div>
    </div>
  </div>
</section>

<!-- Content -->
<section class="pb-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

    <!-- Daftar Isi -->
    <aside class="lg:col-span-4">
      <div class="lg:sticky lg:top-28 bg-white rounded-3xl border border-rose-100 shadow-sm p-6">
        <div class="flex items-center gap-3 pb-4 mb-4 border-b border-rose-100">
          <div class="w-10 h-10 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986]">
            <i class="fa-solid fa-compass"></i>
          </div>
          <div>
            <h2 class="text-sm font-extrabold text-gray-900">Daftar Isi</h2>
            <p class="text-[11px] text-gray-500">Lompat ke poin yang Anda cari</p>
          </div>
        </div>
        <nav class="space-y-1 text-sm">
          <a href="#poin-1" class="toc-link flex items-start gap-3 px-3 py-2 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-[#D26986] transition">
            <span class="toc-num w-5 text-xs font-bold text-[#D26986] mt-0.5">01</span><span>Penerimaan Ketentuan</span>
          </a>
          <a href="#poin-2" class="toc-link flex items-start gap-3 px-3 py-2 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-[#D26986] transition">
            <span class="toc-num w-5 text-xs font-bold text-[#D26986] mt-0.5">02</span><span>Pemesanan</span>
          </a>
          <a href="#poin-3" class="toc-link flex items-start gap-3 px-3 py-2 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-[#D26986] transition">
            <span class="toc-num w-5 text-xs font-bold text-[#D26986] mt-0.5">03</span><span>Harga dan Pembayaran</span>
          </a>
          <a href="#poin-4" class="toc-link flex items-start gap-3 px-3 py-2 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-[#D26986] transition">
            <span class="toc-num w-5 text-xs font-bold text-[#D26986] mt-0.5">04</span><span>Pengiriman</span>
          </a>
          <a href="#poin-5" class="toc-link flex items-start gap-3 px-3 py-2 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-[#D26986] transition">
            <span class="toc-num w-5 text-xs font-bold text-[#D26986] mt-0.5">05</span><span>Pengembalian & Penukaran</span>
          </a>
          <a href="#poin-6" class="toc-link flex items-start gap-3 px-3 py-2 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-[#D26986] transition">
            <span class="toc-num w-5 text-xs font-bold text-[#D26986] mt-0.5">06</span><span>Hak Kekayaan Intelektual</span>
          </a>
          <a href="#poin-7" class="toc-link flex items-start gap-3 px-3 py-2 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-[#D26986] transition">
            <span class="toc-num w-5 text-xs font-bold text-[#D26986] mt-0.5">07</span><span>Batasan Tanggung Jawab</span>
          </a>
          <a href="#poin-8" class="toc-link flex items-start gap-3 px-3 py-2 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-[#D26986] transition">
            <span class="toc-num w-5 text-xs font-bold text-[#D26986] mt-0.5">08</span><span>Perubahan Ketentuan</span>
          </a>
          <a href="#poin-9" class="toc-link flex items-start gap-3 px-3 py-2 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-[#D26986] transition">
            <span class="toc-num w-5 text-xs font-bold text-[#D26986] mt-0.5">09</span><span>Kontak</span>
          </a>
        </nav>

        <div class="mt-6 pt-5 border-t border-rose-100">
          <p class="text-xs text-gray-500 mb-3">Butuh bantuan cepat?</p>
          <div class="flex flex-col gap-2">
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('social_whatsapp', '6281234567890')) }}"
               target="_blank" rel="noopener"
               class="w-full inline-flex items-center justify-center gap-2 bg-[#D26986] hover:bg-[#BD5773] text-white text-xs font-bold py-3 rounded-full transition">
              <i class="fa-brands fa-whatsapp"></i>Chat WhatsApp
            </a>
            <a href="{{ route('contact') }}"
               class="w-full inline-flex items-center justify-center gap-2 bg-white border-2 border-[#D26986] text-[#D26986] hover:bg-rose-50 text-xs font-bold py-3 rounded-full transition">
              <i class="fa-solid fa-envelope"></i>Halaman Kontak
            </a>
          </div>
        </div>
      </div>
    </aside>

    <!-- Isi Ketentuan -->
    <div class="lg:col-span-8 space-y-6">

      <article id="poin-1" class="scroll-mt-28 bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition p-6 sm:p-8">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] shrink-0">
            <i class="fa-solid fa-handshake"></i>
          </div>
          <div class="space-y-3">
            <h2 class="text-lg font-extrabold text-gray-900">1. Penerimaan Ketentuan</h2>
            <p class="text-sm text-gray-600 leading-relaxed">
              Dengan mengakses atau memesan produk melalui situs Ekimochi, Anda menyatakan telah membaca, memahami, dan menyetujui seluruh syarat dan ketentuan ini. Jika Anda tidak menyetujui sebagian atau seluruhnya, mohon tidak menggunakan layanan kami.
            </p>
          </div>
        </div>
      </article>

      <article id="poin-2" class="scroll-mt-28 bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition p-6 sm:p-8">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] shrink-0">
            <i class="fa-solid fa-bag-shopping"></i>
          </div>
          <div class="space-y-3">
            <h2 class="text-lg font-extrabold text-gray-900">2. Pemesanan</h2>
            <p class="text-sm text-gray-600 leading-relaxed">
              Setiap pesanan yang dibuat melalui situs ini dianggap sah setelah proses pembayaran berhasil dikonfirmasi. Kami berhak menolak atau membatalkan pesanan apabila ditemukan indikasi penyalahgunaan, data yang tidak valid, atau stok yang tidak tersedia.
            </p>
            <ul class="space-y-2 text-sm text-gray-600">
              <li class="flex items-start gap-2"><i class="fa-solid fa-check text-[#D26986] mt-1"></i><span>Pastikan nama, nomor telepon, dan alamat pengiriman sudah benar sebelum menyelesaikan pesanan.</span></li>
              <li class="flex items-start gap-2"><i class="fa-solid fa-check text-[#D26986] mt-1"></i><span>Pesanan dengan tipe dine-in menggunakan QR code meja yang berlaku di outlet terkait.</span></li>
            </ul>
          </div>
        </div>
      </article>

      <article id="poin-3" class="scroll-mt-28 bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition p-6 sm:p-8">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] shrink-0">
            <i class="fa-solid fa-credit-card"></i>
          </div>
          <div class="space-y-3">
            <h2 class="text-lg font-extrabold text-gray-900">3. Harga dan Pembayaran</h2>
            <p class="text-sm text-gray-600 leading-relaxed">
              Harga yang tertera sudah termasuk pajak yang berlaku. Pembayaran dilakukan melalui kanal pembayaran yang tersedia (QRIS, Virtual Account, dan lainnya). Pesanan baru diproses setelah pembayaran dinyatakan lunas.
            </p>
            <div class="flex items-start gap-3 bg-rose-50 border border-rose-100 rounded-2xl p-4">
              <i class="fa-solid fa-circle-info text-[#D26986] mt-0.5"></i>
              <p class="text-xs text-gray-600 leading-relaxed">
                Seluruh transaksi pembayaran diproses oleh penyedia pembayaran pihak ketiga (Midtrans). Kami tidak menyimpan data kartu atau kredensial pembayaran Anda.
              </p>
            </div>
          </div>
        </div>
      </article>

      <article id="poin-4" class="scroll-mt-28 bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition p-6 sm:p-8">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] shrink-0">
            <i class="fa-solid fa-truck-fast"></i>
          </div>
          <div class="space-y-3">
            <h2 class="text-lg font-extrabold text-gray-900">4. Pengiriman</h2>
            <p class="text-sm text-gray-600 leading-relaxed">
              Waktu pengiriman bergantung pada lokasi tujuan dan metode pengiriman yang dipilih. Kerusakan produk selama pengiriman yang disebabkan oleh pihak ekspedisi akan kami bantu proses kompensasinya sesuai kebijakan yang berlaku.
            </p>
            <p class="text-sm text-gray-600 leading-relaxed">
              Pengiriman menggunakan rantai pendingin (cold chain) untuk menjaga kesegaran mochi. Nomor resi dan status pengiriman dapat dipantau pada halaman <a href="{{ route('tracking.index') }}" class="text-[#D26986] font-semibold hover:underline">Lacak Pesanan</a>.
            </p>
          </div>
        </div>
      </article>

      <article id="poin-5" class="scroll-mt-28 bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition p-6 sm:p-8">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] shrink-0">
            <i class="fa-solid fa-rotate-left"></i>
          </div>
          <div class="space-y-3">
            <h2 class="text-lg font-extrabold text-gray-900">5. Pengembalian dan Penukaran</h2>
            <p class="text-sm text-gray-600 leading-relaxed">
              Pengajuan pengembalian atau penukaran produk hanya dapat dilakukan dalam tenggat waktu yang dijelaskan pada halaman <a href="{{ route('faq') }}" class="text-[#D26986] font-semibold hover:underline">FAQ</a>, dengan menyertakan bukti yang sah. Produk yang sudah dikonsumsi tidak dapat dikembalikan.
            </p>
            <ul class="space-y-2 text-sm text-gray-600">
              <li class="flex items-start gap-2"><i class="fa-solid fa-check text-[#D26986] mt-1"></i><span>Retur berlaku untuk produk rusak atau cacat, diajukan maksimal 24 jam setelah produk diterima.</span></li>
              <li class="flex items-start gap-2"><i class="fa-solid fa-check text-[#D26986] mt-1"></i><span>Wajib menyertakan foto bukti kondisi produk saat pengajuan retur.</span></li>
              <li class="flex items-start gap-2"><i class="fa-solid fa-check text-[#D26986] mt-1"></i><span>Produk yang sudah dibuka atau dikonsumsi tidak dapat diretur, kecuali terbukti cacat produksi.</span></li>
            </ul>
          </div>
        </div>
      </article>

      <article id="poin-6" class="scroll-mt-28 bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition p-6 sm:p-8">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] shrink-0">
            <i class="fa-regular fa-copyright"></i>
          </div>
          <div class="space-y-3">
            <h2 class="text-lg font-extrabold text-gray-900">6. Hak Kekayaan Intelektual</h2>
            <p class="text-sm text-gray-600 leading-relaxed">
              Seluruh konten, nama, logo, foto produk, dan materi promosi Ekimochi dilindungi oleh hukum yang berlaku dan tidak boleh digunakan, disalin, atau diperbanyak tanpa izin tertulis dari kami.
            </p>
          </div>
        </div>
      </article>

      <article id="poin-7" class="scroll-mt-28 bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition p-6 sm:p-8">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] shrink-0">
            <i class="fa-solid fa-scale-balanced"></i>
          </div>
          <div class="space-y-3">
            <h2 class="text-lg font-extrabold text-gray-900">7. Batasan Tanggung Jawab</h2>
            <p class="text-sm text-gray-600 leading-relaxed">
              Ekimochi tidak bertanggung jawab atas kerugian tidak langsung akibat penggunaan layanan. Kami berupaya menampilkan informasi produk, harga, dan ketersediaan stok secara akurat, namun kekeliruan dapat terjadi dan akan kami perbaiki secepat mungkin.
            </p>
          </div>
        </div>
      </article>

      <article id="poin-8" class="scroll-mt-28 bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition p-6 sm:p-8">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] shrink-0">
            <i class="fa-solid fa-file-pen"></i>
          </div>
          <div class="space-y-3">
            <h2 class="text-lg font-extrabold text-gray-900">8. Perubahan Ketentuan</h2>
            <p class="text-sm text-gray-600 leading-relaxed">
              Ekimochi dapat memperbarui syarat dan ketentuan ini sewaktu-waktu. Perubahan akan berlaku segera setelah dipublikasikan di halaman ini. Penggunaan layanan setelah perubahan dianggap sebagai persetujuan terhadap ketentuan terbaru.
            </p>
          </div>
        </div>
      </article>

      <article id="poin-9" class="scroll-mt-28 bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition p-6 sm:p-8">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] shrink-0">
            <i class="fa-solid fa-headset"></i>
          </div>
          <div class="space-y-4">
            <h2 class="text-lg font-extrabold text-gray-900">9. Kontak</h2>
            <p class="text-sm text-gray-600 leading-relaxed">
              Pertanyaan terkait syarat dan ketentuan dapat dikirim melalui halaman kontak kami atau kanal berikut:
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <a href="mailto:{{ \App\Models\Setting::get('contact_email', 'halo@ekimochi.id') }}"
                 class="flex items-center gap-3 bg-rose-50 border border-rose-100 rounded-2xl p-4 hover:border-[#D26986] transition">
                <i class="fa-solid fa-envelope text-[#D26986]"></i>
                <div>
                  <p class="text-[11px] text-gray-500">Email</p>
                  <p class="text-xs font-semibold text-gray-800">{{ \App\Models\Setting::get('contact_email', 'halo@ekimochi.id') }}</p>
                </div>
              </a>
              <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('social_whatsapp', '6281234567890')) }}" target="_blank" rel="noopener"
                 class="flex items-center gap-3 bg-rose-50 border border-rose-100 rounded-2xl p-4 hover:border-[#D26986] transition">
                <i class="fa-brands fa-whatsapp text-[#D26986]"></i>
                <div>
                  <p class="text-[11px] text-gray-500">WhatsApp</p>
                  <p class="text-xs font-semibold text-gray-800">{{ \App\Models\Setting::get('contact_phone', '+62 812-3456-7890') }}</p>
                </div>
              </a>
            </div>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#D26986] hover:underline">
              Buka halaman kontak <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
          </div>
        </div>
      </article>

      <!-- Catatan -->
      <div class="bg-white rounded-3xl border border-dashed border-rose-200 p-6 text-center">
        <i class="fa-solid fa-heart text-[#D26986] text-xl mb-2"></i>
        <p class="text-xs text-gray-500 leading-relaxed">
          Dengan berbelanja di Ekimochi, Anda turut mendukung produk lokal yang dibuat fresh setiap hari. Terima kasih sudah mempercayai kami.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="bg-gradient-to-r from-[#D26986] to-[#BD5773] py-16">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Masih Ada yang Ingin Ditanyakan?</h2>
    <p class="text-white/90 text-lg mb-8">Tim Ekimochi siap membantu Anda setiap hari, 09.00 - 21.00 WIB.</p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 bg-white text-[#D26986] px-8 py-4 rounded-full font-bold text-lg shadow-xl hover:shadow-2xl hover:scale-105 transition-all">
        <i class="fa-solid fa-envelope"></i>
        <span>Hubungi Kami</span>
      </a>
      <a href="{{ route('faq') }}" class="inline-flex items-center justify-center gap-2 bg-white/10 backdrop-blur-sm text-white border-2 border-white px-8 py-4 rounded-full font-bold text-lg hover:bg-white hover:text-[#D26986] transition-all">
        <i class="fa-solid fa-circle-question"></i>
        <span>Baca FAQ</span>
      </a>
    </div>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const links = document.querySelectorAll('.toc-link');
    const articles = document.querySelectorAll('article[id]');

    if (!links.length || !articles.length) return;

    // Scrollspy: sorot daftar isi sesuai poin yang sedang dibaca
    const setActive = (id) => {
      links.forEach(link => {
        const active = link.getAttribute('href') === '#' + id;
        link.classList.toggle('bg-rose-50', active);
        link.classList.toggle('text-[#D26986]', active);
        link.classList.toggle('font-semibold', active);
      });
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) setActive(entry.target.id);
      });
    }, { rootMargin: '-30% 0px -60% 0px', threshold: 0 });

    articles.forEach(article => observer.observe(article));
  });
</script>
@endsection
