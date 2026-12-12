@extends('layouts.app')

@section('title', 'Syarat & Ketentuan - Ekimochi')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-b from-[#FBE8EE] to-[#FFF9FA] py-14 lg:py-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-3xl mx-auto">
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#2D2D2D] leading-tight mb-4">
        Syarat & <span class="text-[#D26986]">Ketentuan</span>
      </h1>
      <p class="text-gray-600 leading-relaxed">
        Terakhir diperbarui: Desember 2026. Mohon baca dengan saksama sebelum menggunakan layanan Ekimochi.
      </p>
    </div>
  </div>
</section>

<section class="py-14 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="bg-white rounded-3xl border border-rose-100 shadow-sm p-6 sm:p-10 space-y-8 text-sm text-gray-600 leading-relaxed">
    <div>
      <h2 class="text-xl font-bold text-gray-900 mb-3">1. Penerimaan Ketentuan</h2>
      <p>Dengan mengakses atau memesan produk melalui situs Ekimochi, Anda menyatakan telah membaca, memahami, dan menyetujui seluruh syarat dan ketentuan ini. Jika Anda tidak menyetujui sebagian atau seluruhnya, mohon tidak menggunakan layanan kami.</p>
    </div>
    <div>
      <h2 class="text-xl font-bold text-gray-900 mb-3">2. Pemesanan</h2>
      <p>Setiap pesanan yang dibuat melalui situs ini dianggap sah setelah proses pembayaran berhasil dikonfirmasi. Kami berhak menolak atau membatalkan pesanan apabila ditemukan indikasi penyalahgunaan, data yang tidak valid, atau stok yang tidak tersedia.</p>
    </div>
    <div>
      <h2 class="text-xl font-bold text-gray-900 mb-3">3. Harga dan Pembayaran</h2>
      <p>Harga yang tertera sudah termasuk pajak yang berlaku. Pembayaran dilakukan melalui kanal pembayaran yang tersedia (QRIS, Virtual Account, dan lainnya). Pesanan baru diproses setelah pembayaran dinyatakan lunas.</p>
    </div>
    <div>
      <h2 class="text-xl font-bold text-gray-900 mb-3">4. Pengiriman</h2>
      <p>Waktu pengiriman bergantung pada lokasi tujuan dan metode pengiriman yang dipilih. Kerusakan produk selama pengiriman yang disebabkan oleh pihak ekspedisi akan kami bantu proses kompensasinya sesuai kebijakan yang berlaku.</p>
    </div>
    <div>
      <h2 class="text-xl font-bold text-gray-900 mb-3">5. Kebijakan Pengembalian</h2>
      <p>Pengajuan pengembalian atau penukaran produk hanya dapat dilakukan dalam tenggat waktu yang dijelaskan pada halaman FAQ, dengan menyertakan bukti yang sah. Produk yang sudah dikonsumsi tidak dapat dikembalikan.</p>
    </div>
    <div>
      <h2 class="text-xl font-bold text-gray-900 mb-3">6. Perubahan Ketentuan</h2>
      <p>Ekimochi dapat memperbarui syarat dan ketentuan ini sewaktu-waktu. Perubahan akan berlaku segera setelah dipublikasikan di halaman ini. Penggunaan layanan setelah perubahan dianggap sebagai persetujuan terhadap ketentuan terbaru.</p>
    </div>
    <div>
      <h2 class="text-xl font-bold text-gray-900 mb-3">7. Kontak</h2>
      <p>Pertanyaan terkait syarat dan ketentuan dapat dikirim melalui <a href="{{ route('contact') }}" class="text-[#D26986] font-semibold hover:underline">halaman kontak kami</a>.</p>
    </div>
  </div>
</section>
@endsection
