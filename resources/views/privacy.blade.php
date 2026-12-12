@extends('layouts.app')

@section('title', 'Kebijakan Privasi - Ekimochi')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-b from-[#FBE8EE] to-[#FFF9FA] py-14 lg:py-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-3xl mx-auto">
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#2D2D2D] leading-tight mb-4">
        Kebijakan <span class="text-[#D26986]">Privasi</span>
      </h1>
      <p class="text-gray-600 leading-relaxed">
        Terakhir diperbarui: Desember 2026. Kami berkomitmen melindungi data pribadi Anda.
      </p>
    </div>
  </div>
</section>

<section class="py-14 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="bg-white rounded-3xl border border-rose-100 shadow-sm p-6 sm:p-10 space-y-8 text-sm text-gray-600 leading-relaxed">
    <div>
      <h2 class="text-xl font-bold text-gray-900 mb-3">1. Data yang Kami Kumpulkan</h2>
      <p>Kami mengumpulkan data yang Anda berikan secara langsung saat mendaftar atau memesan, antara lain nama, alamat email, nomor telepon, alamat pengiriman, serta data transaksi. Data pembayaran ditangani langsung oleh penyedia pembayaran (Midtrans) dan tidak pernah disimpan dalam bentuk lengkap di sistem kami.</p>
    </div>
    <div>
      <h2 class="text-xl font-bold text-gray-900 mb-3">2. Penggunaan Data</h2>
      <p>Data Anda digunakan untuk memproses pesanan, mengirim notifikasi status pesanan, menyampaikan informasi promo (jika Anda berlangganan), serta meningkatkan kualitas layanan. Kami tidak menjual data pribadi Anda kepada pihak ketiga mana pun.</p>
    </div>
    <div>
      <h2 class="text-xl font-bold text-gray-900 mb-3">3. Penyimpanan dan Keamanan</h2>
      <p>Data disimpan di server yang diamankan dan hanya dapat diakses oleh pihak yang berwenang. Kata sandi dienkripsi dengan metode hashing yang aman. Kami menerapkan proteksi standar industri untuk mencegah akses tidak sah.</p>
    </div>
    <div>
      <h2 class="text-xl font-bold text-gray-900 mb-3">4. Cookie</h2>
      <p>Situs kami menggunakan cookie untuk menjaga sesi login dan keranjang belanja agar pengalaman berbelanja Anda berjalan lancar. Anda dapat menonaktifkan cookie melalui pengaturan peramban, namun sebagian fitur mungkin tidak berfungsi optimal.</p>
    </div>
    <div>
      <h2 class="text-xl font-bold text-gray-900 mb-3">5. Hak Anda</h2>
      <p>Anda berhak mengakses, memperbaiki, atau menghapus data pribadi Anda, serta menarik persetujuan penggunaan data kapan saja. Hubungi kami melalui <a href="{{ route('contact') }}" class="text-[#D26986] font-semibold hover:underline">halaman kontak</a> untuk menjalankan hak tersebut.</p>
    </div>
    <div>
      <h2 class="text-xl font-bold text-gray-900 mb-3">6. Perubahan Kebijakan</h2>
      <p>Kebijakan privasi ini dapat diperbarui sewaktu-waktu. Perubahan signifikan akan kami informasikan melalui situs atau kanal resmi lainnya.</p>
    </div>
  </div>
</section>
@endsection
