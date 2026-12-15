@extends('layouts.app')

@section('title', 'Kebijakan Privasi - Ekimochi')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-b from-[#FBE8EE] to-[#FFF9FA] py-16 lg:py-24">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-3xl mx-auto">
      <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white shadow-sm border border-rose-100 mb-6">
        <i class="fa-solid fa-user-shield text-[#D26986]"></i>
        <span class="text-sm font-semibold text-gray-700">Perlindungan Data</span>
      </div>
      <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-[#2D2D2D] leading-tight mb-6">
        Kebijakan <span class="text-[#D26986]">Privasi</span>
      </h1>
      <p class="text-gray-600 text-lg leading-relaxed">
        Kami berkomitmen melindungi data pribadi Anda. Halaman ini menjelaskan data apa yang kami kumpulkan, bagaimana data digunakan, dan hak Anda sebagai pelanggan Ekimochi.
      </p>

      <div class="flex flex-wrap items-center justify-center gap-3 mt-8">
        <span class="inline-flex items-center gap-2 bg-white border border-rose-100 shadow-sm px-4 py-2 rounded-full text-xs font-semibold text-gray-700">
          <i class="fa-solid fa-calendar-check text-[#D26986]"></i>
          Terakhir diperbarui: Desember 2026
        </span>
        <span class="inline-flex items-center gap-2 bg-white border border-rose-100 shadow-sm px-4 py-2 rounded-full text-xs font-semibold text-gray-700">
          <i class="fa-solid fa-lock text-[#D26986]"></i>
          Data tidak dijual ke pihak ketiga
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
          <a href="#privasi-1" class="toc-link flex items-start gap-3 px-3 py-2 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-[#D26986] transition">
            <span class="w-5 text-xs font-bold text-[#D26986] mt-0.5">01</span><span>Data yang Kami Kumpulkan</span>
          </a>
          <a href="#privasi-2" class="toc-link flex items-start gap-3 px-3 py-2 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-[#D26986] transition">
            <span class="w-5 text-xs font-bold text-[#D26986] mt-0.5">02</span><span>Penggunaan Data</span>
          </a>
          <a href="#privasi-3" class="toc-link flex items-start gap-3 px-3 py-2 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-[#D26986] transition">
            <span class="w-5 text-xs font-bold text-[#D26986] mt-0.5">03</span><span>Penyimpanan & Keamanan</span>
          </a>
          <a href="#privasi-4" class="toc-link flex items-start gap-3 px-3 py-2 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-[#D26986] transition">
            <span class="w-5 text-xs font-bold text-[#D26986] mt-0.5">04</span><span>Cookie</span>
          </a>
          <a href="#privasi-5" class="toc-link flex items-start gap-3 px-3 py-2 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-[#D26986] transition">
            <span class="w-5 text-xs font-bold text-[#D26986] mt-0.5">05</span><span>Foto Bukti Retur</span>
          </a>
          <a href="#privasi-6" class="toc-link flex items-start gap-3 px-3 py-2 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-[#D26986] transition">
            <span class="w-5 text-xs font-bold text-[#D26986] mt-0.5">06</span><span>Hak Anda</span>
          </a>
          <a href="#privasi-7" class="toc-link flex items-start gap-3 px-3 py-2 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-[#D26986] transition">
            <span class="w-5 text-xs font-bold text-[#D26986] mt-0.5">07</span><span>Perubahan Kebijakan</span>
          </a>
        </nav>

        <div class="mt-6 pt-5 border-t border-rose-100">
          <p class="text-xs text-gray-500 mb-3">Ingin data Anda diperbarui?</p>
          <a href="{{ route('contact') }}"
             class="w-full inline-flex items-center justify-center gap-2 bg-[#D26986] hover:bg-[#BD5773] text-white text-xs font-bold py-3 rounded-full transition">
            <i class="fa-solid fa-envelope"></i>Hubungi Kami
          </a>
        </div>
      </div>
    </aside>

    <!-- Isi Kebijakan -->
    <div class="lg:col-span-8 space-y-6">

      <article id="privasi-1" class="scroll-mt-28 bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition p-6 sm:p-8">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] shrink-0">
            <i class="fa-solid fa-database"></i>
          </div>
          <div class="space-y-3">
            <h2 class="text-lg font-extrabold text-gray-900">1. Data yang Kami Kumpulkan</h2>
            <p class="text-sm text-gray-600 leading-relaxed">
              Kami mengumpulkan data yang Anda berikan secara langsung saat mendaftar atau memesan, antara lain nama, alamat email, nomor telepon, alamat pengiriman, serta data transaksi. Data pembayaran ditangani langsung oleh penyedia pembayaran (Midtrans) dan tidak pernah disimpan dalam bentuk lengkap di sistem kami.
            </p>
          </div>
        </div>
      </article>

      <article id="privasi-2" class="scroll-mt-28 bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition p-6 sm:p-8">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] shrink-0">
            <i class="fa-solid fa-bullseye"></i>
          </div>
          <div class="space-y-3">
            <h2 class="text-lg font-extrabold text-gray-900">2. Penggunaan Data</h2>
            <p class="text-sm text-gray-600 leading-relaxed">
              Data Anda digunakan untuk memproses pesanan, mengirim notifikasi status pesanan, menyampaikan informasi promo (jika Anda berlangganan), serta meningkatkan kualitas layanan. Kami tidak menjual data pribadi Anda kepada pihak ketiga mana pun.
            </p>
            <ul class="space-y-2 text-sm text-gray-600">
              <li class="flex items-start gap-2"><i class="fa-solid fa-check text-[#D26986] mt-1"></i><span>Memproses dan mengirimkan pesanan Anda.</span></li>
              <li class="flex items-start gap-2"><i class="fa-solid fa-check text-[#D26986] mt-1"></i><span>Mengirim notifikasi status pesanan dan informasi penting lainnya.</span></li>
              <li class="flex items-start gap-2"><i class="fa-solid fa-check text-[#D26986] mt-1"></i><span>Menyusun laporan penjualan internal dalam bentuk data agregat, bukan data pribadi.</span></li>
            </ul>
          </div>
        </div>
      </article>

      <article id="privasi-3" class="scroll-mt-28 bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition p-6 sm:p-8">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] shrink-0">
            <i class="fa-solid fa-lock"></i>
          </div>
          <div class="space-y-3">
            <h2 class="text-lg font-extrabold text-gray-900">3. Penyimpanan dan Keamanan</h2>
            <p class="text-sm text-gray-600 leading-relaxed">
              Data disimpan di server yang diamankan dan hanya dapat diakses oleh pihak yang berwenang. Kata sandi dienkripsi dengan metode hashing yang aman. Kami menerapkan proteksi standar industri untuk mencegah akses tidak sah.
            </p>
          </div>
        </div>
      </article>

      <article id="privasi-4" class="scroll-mt-28 bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition p-6 sm:p-8">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] shrink-0">
            <i class="fa-solid fa-cookie-bite"></i>
          </div>
          <div class="space-y-3">
            <h2 class="text-lg font-extrabold text-gray-900">4. Cookie</h2>
            <p class="text-sm text-gray-600 leading-relaxed">
              Situs kami menggunakan cookie sesi untuk menjaga login dan keranjang belanja agar pengalaman berbelanja Anda berjalan lancar. Anda dapat menonaktifkan cookie melalui pengaturan peramban, namun sebagian fitur mungkin tidak berfungsi optimal.
            </p>
          </div>
        </div>
      </article>

      <article id="privasi-5" class="scroll-mt-28 bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition p-6 sm:p-8">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] shrink-0">
            <i class="fa-solid fa-camera-retro"></i>
          </div>
          <div class="space-y-3">
            <h2 class="text-lg font-extrabold text-gray-900">5. Foto Bukti Retur</h2>
            <p class="text-sm text-gray-600 leading-relaxed">
              Foto yang Anda unggah saat mengajukan retur hanya dipakai untuk meninjau pengajuan tersebut. Foto tidak ditampilkan pada halaman publik dan tidak digunakan untuk tujuan pemasaran tanpa izin Anda.
            </p>
          </div>
        </div>
      </article>

      <article id="privasi-6" class="scroll-mt-28 bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition p-6 sm:p-8">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] shrink-0">
            <i class="fa-solid fa-user-check"></i>
          </div>
          <div class="space-y-3">
            <h2 class="text-lg font-extrabold text-gray-900">6. Hak Anda</h2>
            <p class="text-sm text-gray-600 leading-relaxed">
              Anda berhak mengakses, memperbaiki, atau menghapus data pribadi Anda, serta menarik persetujuan penggunaan data kapan saja. Sebagian data juga dapat Anda perbarui sendiri melalui halaman <a href="{{ route('profile.edit') }}" class="text-[#D26986] font-semibold hover:underline">Edit Profil</a>.
            </p>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#D26986] hover:underline">
              Ajukan permintaan data <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
          </div>
        </div>
      </article>

      <article id="privasi-7" class="scroll-mt-28 bg-white rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition p-6 sm:p-8">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] shrink-0">
            <i class="fa-solid fa-file-pen"></i>
          </div>
          <div class="space-y-3">
            <h2 class="text-lg font-extrabold text-gray-900">7. Perubahan Kebijakan</h2>
            <p class="text-sm text-gray-600 leading-relaxed">
              Kebijakan privasi ini dapat diperbarui sewaktu-waktu. Perubahan signifikan akan kami informasikan melalui situs atau kanal resmi lainnya.
            </p>
            <div class="flex items-start gap-3 bg-rose-50 border border-rose-100 rounded-2xl p-4">
              <i class="fa-solid fa-circle-info text-[#D26986] mt-0.5"></i>
              <p class="text-xs text-gray-600 leading-relaxed">
                Lihat juga <a href="{{ route('terms') }}" class="text-[#D26986] font-semibold hover:underline">Syarat &amp; Ketentuan</a> yang mengatur penggunaan layanan Ekimochi.
              </p>
            </div>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="bg-gradient-to-r from-[#D26986] to-[#BD5773] py-16">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Punya Pertanyaan tentang Data Anda?</h2>
    <p class="text-white/90 text-lg mb-8">Tim kami siap membantu menjelaskan bagaimana data Anda kami kelola.</p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 bg-white text-[#D26986] px-8 py-4 rounded-full font-bold text-lg shadow-xl hover:shadow-2xl hover:scale-105 transition-all">
        <i class="fa-solid fa-envelope"></i>
        <span>Hubungi Kami</span>
      </a>
      <a href="{{ route('terms') }}" class="inline-flex items-center justify-center gap-2 bg-white/10 backdrop-blur-sm text-white border-2 border-white px-8 py-4 rounded-full font-bold text-lg hover:bg-white hover:text-[#D26986] transition-all">
        <i class="fa-solid fa-file-shield"></i>
        <span>Syarat &amp; Ketentuan</span>
      </a>
    </div>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const links = document.querySelectorAll('.toc-link');
    const articles = document.querySelectorAll('article[id]');

    if (!links.length || !articles.length) return;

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
