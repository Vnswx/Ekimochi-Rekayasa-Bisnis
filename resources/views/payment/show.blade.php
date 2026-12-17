@extends('layouts.app')

@section('title', 'Pembayaran ' . $order->order_number . ' - Ekimochi')

@section('content')
@php
    // Kontrak dari PaymentController::show(): $methods (grup kanal + enabled_payments),
    // $activeMethod, plus flag sesi chosen_method / autopay / notice.
    $methods = $methods ?? [];
    $activeMethod = $activeMethod ?? null;
    $autoPay = (bool) session('autopay');
    $notice = session('notice');

    $status = $payment->status;
    $isPending = $status === 'pending';
    $isSettled = $status === 'settlement';
    $hasToken = !empty($payment->snap_token);
    $isExpired = $payment->isExpired();

    // QRIS langsung (Core API) hanya berlaku saat charge-nya masih menunggu.
    $hasQris = $isPending && !empty($payment->qr_code_url);

    $statusMeta = [
        'pending'    => ['label' => 'Menunggu Pembayaran', 'icon' => 'fa-clock',         'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
        'settlement' => ['label' => 'Pembayaran Berhasil', 'icon' => 'fa-circle-check',  'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
        'expire'     => ['label' => 'Kedaluwarsa',         'icon' => 'fa-hourglass-end', 'class' => 'bg-red-50 text-red-700 border-red-200'],
        'deny'       => ['label' => 'Pembayaran Ditolak',  'icon' => 'fa-circle-xmark',  'class' => 'bg-red-50 text-red-700 border-red-200'],
        'cancel'     => ['label' => 'Dibatalkan',          'icon' => 'fa-ban',           'class' => 'bg-red-50 text-red-700 border-red-200'],
    ][$status] ?? ['label' => ucfirst($status), 'icon' => 'fa-circle-info', 'class' => 'bg-gray-50 text-gray-700 border-gray-200'];

    $orderTypeLabels = [
        'dine_in'   => ['label' => 'Dine In',   'icon' => 'fa-utensils',     'note' => 'Makan di tempat'],
        'take_away' => ['label' => 'Take Away', 'icon' => 'fa-bag-shopping', 'note' => 'Ambil di outlet'],
        'delivery'  => ['label' => 'Delivery',  'icon' => 'fa-truck',        'note' => 'Diantar kurir'],
    ][$order->order_type] ?? ['label' => ucfirst((string) $order->order_type), 'icon' => 'fa-receipt', 'note' => ''];

    $activeLabel = $activeMethod && isset($methods[$activeMethod]) ? $methods[$activeMethod]['label'] : null;
@endphp

<div class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <!-- Breadcrumb -->
  <nav class="text-xs text-gray-500 mb-6">
    <a href="{{ route('home') }}" class="hover:text-[#D26986] transition">Beranda</a>
    <span class="mx-2">/</span>
    <a href="{{ route('cart.index') }}" class="hover:text-[#D26986] transition">Keranjang</a>
    <span class="mx-2">/</span>
    <a href="{{ route('checkout.index') }}" class="hover:text-[#D26986] transition">Checkout</a>
    <span class="mx-2">/</span>
    <span class="text-gray-900 font-semibold">Pembayaran</span>
  </nav>

  <!-- Header -->
  <div class="mb-8">
    <h1 class="text-3xl font-extrabold text-gray-900 flex items-center">
      <i class="fa-solid fa-credit-card text-[#D26986] mr-3"></i>
      Pembayaran
    </h1>
    <p class="text-sm text-gray-500 mt-1">
      Selesaikan pembayaran pesanan <span class="font-semibold text-gray-700">{{ $order->order_number }}</span>
    </p>
  </div>

  <!-- Alert Messages -->
  @if(session('success'))
  <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg" role="alert">
    <div class="flex items-center">
      <i class="fa-solid fa-circle-check text-xl mr-3"></i>
      <span class="font-medium">{{ session('success') }}</span>
    </div>
  </div>
  @endif

  @if($notice)
  <div class="mb-6 bg-amber-50 border-l-4 border-amber-500 text-amber-700 p-4 rounded-lg" role="alert">
    <div class="flex items-center">
      <i class="fa-solid fa-triangle-exclamation text-xl mr-3"></i>
      <span class="font-medium">{{ $notice }}</span>
    </div>
  </div>
  @endif

  @if(session('error'))
  <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg" role="alert">
    <div class="flex items-center">
      <i class="fa-solid fa-circle-exclamation text-xl mr-3"></i>
      <span class="font-medium">{{ session('error') }}</span>
    </div>
  </div>
  @endif

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Kolom utama -->
    <div class="lg:col-span-2 space-y-6">

      <!-- Status Pesanan -->
      <div class="bg-white rounded-2xl border border-rose-100 shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200">
          <i class="fa-solid fa-circle-info text-[#D26986] mr-2"></i>
          Status Pesanan
        </h2>

        <div class="flex flex-wrap items-center gap-3">
          <span class="inline-flex items-center px-4 py-2 rounded-full border text-sm font-bold {{ $statusMeta['class'] }}">
            <i class="fa-solid {{ $statusMeta['icon'] }} mr-2"></i>
            {{ $statusMeta['label'] }}
          </span>
          <span class="inline-flex items-center px-4 py-2 rounded-full border border-rose-100 bg-[#FBE8EE] text-[#BD5773] text-sm font-bold">
            <i class="fa-solid {{ $orderTypeLabels['icon'] }} mr-2"></i>
            {{ $orderTypeLabels['label'] }}
          </span>
          @if($isPending && $payment->expired_at)
          <span class="text-xs text-gray-500">
            <i class="fa-regular fa-clock mr-1"></i>
            {{ $hasQris ? 'QR berlaku sampai' : 'Selesaikan sebelum' }}
            {{ $payment->expired_at->format('d M Y, H:i') }} WIB
            (<span id="payment-countdown" class="font-semibold text-[#D26986]">--:--:--</span>)
          </span>
          @endif
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6 text-sm">
          <div>
            <dt class="text-xs text-gray-500">Nomor Pesanan</dt>
            <dd class="font-bold text-gray-900">{{ $order->order_number }}</dd>
          </div>
          <div>
            <dt class="text-xs text-gray-500">Tanggal Pesanan</dt>
            <dd class="font-semibold text-gray-800">{{ $order->created_at?->format('d M Y, H:i') }} WIB</dd>
          </div>
          <div>
            <dt class="text-xs text-gray-500">Nama Pemesan</dt>
            <dd class="font-semibold text-gray-800">{{ $order->customer_name }}</dd>
          </div>
          <div>
            <dt class="text-xs text-gray-500">Email</dt>
            <dd class="font-semibold text-gray-800 break-all">{{ $order->customer_email }}</dd>
          </div>
          @if($order->customer_phone)
          <div>
            <dt class="text-xs text-gray-500">No. HP / WhatsApp</dt>
            <dd class="font-semibold text-gray-800">{{ $order->customer_phone }}</dd>
          </div>
          @endif
          <div>
            <dt class="text-xs text-gray-500">Metode Pesanan</dt>
            <dd class="font-semibold text-gray-800">{{ $orderTypeLabels['label'] }} &mdash; {{ $orderTypeLabels['note'] }}</dd>
          </div>
          <div>
            <dt class="text-xs text-gray-500">Metode Pembayaran</dt>
            <dd class="font-semibold text-gray-800">{{ $activeLabel ?? 'Belum dipilih' }}</dd>
          </div>
        </dl>

        @if($payment->va_number)
        <div class="mt-6 bg-[#FBE8EE] border border-rose-100 rounded-xl p-4">
          <p class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">
            Nomor Virtual Account {{ strtoupper((string) $payment->bank_name) }}
          </p>
          <p class="text-2xl font-extrabold text-[#D26986] tracking-wider break-all">{{ $payment->va_number }}</p>
        </div>
        @endif
      </div>

      @if($isSettled)
      <!-- Pembayaran berhasil -->
      <div class="bg-white rounded-2xl border border-rose-100 shadow-sm p-6 sm:p-8 text-center">
        <div class="w-20 h-20 mx-auto rounded-full bg-emerald-50 flex items-center justify-center mb-4">
          <i class="fa-solid fa-circle-check text-emerald-500 text-4xl"></i>
        </div>
        <h2 class="text-xl font-extrabold text-gray-900 mb-2">Pembayaran Berhasil!</h2>
        <p class="text-sm text-gray-500 max-w-md mx-auto">
          Terima kasih, {{ $order->customer_name }}. Pesanan Anda sudah masuk antrean kami dan sedang diproses.
        </p>
        @if($order->estimated_ready_time)
        <p class="text-sm text-gray-600 mt-4">
          <i class="fa-solid fa-clock text-[#D26986] mr-1"></i>
          Estimasi siap: <span class="font-bold">{{ $order->estimated_ready_time->format('d M Y, H:i') }} WIB</span>
        </p>
        @endif
        <div class="flex flex-wrap justify-center gap-3 mt-6">
          <a href="{{ route('orders.show', $order) }}"
             class="inline-flex items-center bg-[#D26986] hover:bg-[#BD5773] text-white font-bold px-6 py-3 rounded-full transition shadow-md">
            <i class="fa-solid fa-receipt mr-2"></i>
            Lihat Detail Pesanan
          </a>
          <a href="{{ route('tracking.index') }}"
             class="inline-flex items-center border-2 border-[#D26986] text-[#D26986] hover:bg-[#FBE8EE] font-bold px-6 py-3 rounded-full transition">
            <i class="fa-solid fa-truck-fast mr-2"></i>
            Lacak Pesanan
          </a>
        </div>
      </div>

      @elseif($hasQris)
      <!-- QRIS: QR tampil langsung di halaman -->
      <div class="bg-white rounded-2xl border border-rose-100 shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200">
          <i class="fa-solid fa-qrcode text-[#D26986] mr-2"></i>
          Scan QRIS untuk Membayar
        </h2>

        <div class="flex flex-col items-center text-center">
          <div class="bg-[#FBE8EE] border-2 border-dashed border-[#D26986] rounded-2xl p-4 inline-block">
            <img src="{{ $payment->qr_code_url }}"
                 alt="QR code QRIS pesanan {{ $order->order_number }}"
                 class="w-64 h-64 object-contain bg-white rounded-xl">
          </div>

          <p class="mt-4 text-xs text-gray-500">
            <i class="fa-solid fa-arrows-rotate mr-1"></i>
            QR ini bisa dipindai berulang kali sampai pembayaran berhasil
          </p>

          <div class="mt-5 w-full max-w-sm bg-[#FBE8EE] rounded-xl p-4">
            <p class="text-xs font-semibold text-gray-600 uppercase tracking-wide">Total Tagihan</p>
            <p class="text-3xl font-extrabold text-[#D26986] mt-1">
              Rp {{ number_format($order->total_amount, 0, ',', '.') }}
            </p>
          </div>

          <ol class="mt-6 text-left text-sm text-gray-600 space-y-3">
            <li class="flex items-start">
              <span class="w-7 h-7 rounded-full bg-[#FBE8EE] text-[#D26986] font-bold flex items-center justify-center mr-3 flex-shrink-0">1</span>
              <span>Buka aplikasi e-wallet atau m-banking yang mendukung <strong class="text-gray-800">QRIS</strong> (GoPay, OVO, DANA, ShopeePay, LinkAja, BCA mobile, dll.).</span>
            </li>
            <li class="flex items-start">
              <span class="w-7 h-7 rounded-full bg-[#FBE8EE] text-[#D26986] font-bold flex items-center justify-center mr-3 flex-shrink-0">2</span>
              <span>Pilih menu <strong class="text-gray-800">Scan QR</strong> lalu arahkan kamera ke QR code di atas.</span>
            </li>
            <li class="flex items-start">
              <span class="w-7 h-7 rounded-full bg-[#FBE8EE] text-[#D26986] font-bold flex items-center justify-center mr-3 flex-shrink-0">3</span>
              <span>Periksa nominal <strong class="text-gray-800">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>, lalu konfirmasi pembayaran.</span>
            </li>
          </ol>

          <p class="mt-6 text-xs text-gray-500">
            <i class="fa-solid fa-circle-notch fa-spin text-[#D26986] mr-1"></i>
            Halaman ini otomatis diperbarui begitu pembayaran Anda terverifikasi.
          </p>

          <form method="POST" action="{{ route('payment.method', $payment) }}" class="mt-6">
            @csrf
            <input type="hidden" name="method" value="all">
            <button type="submit" class="text-sm font-semibold text-gray-500 hover:text-[#D26986] transition">
              <i class="fa-solid fa-repeat mr-1"></i>
              Ganti metode pembayaran
            </button>
          </form>
        </div>
      </div>

      @elseif($isPending)
      @if($isExpired)
      <!-- Sesi kedaluwarsa -->
      <div class="bg-white rounded-2xl border border-rose-100 shadow-sm p-6 sm:p-8 text-center">
        <div class="w-20 h-20 mx-auto rounded-full bg-amber-50 flex items-center justify-center mb-4">
          <i class="fa-solid fa-hourglass-end text-amber-500 text-4xl"></i>
        </div>
        <h2 class="text-xl font-extrabold text-gray-900 mb-2">Sesi Pembayaran Kedaluwarsa</h2>
        <p class="text-sm text-gray-500 max-w-md mx-auto">
          Silakan buat ulang sesi pembayaran untuk pesanan ini. Nomor pesanan, isi keranjang, dan total Anda tidak berubah.
        </p>
        <a href="{{ route('payment.create', $order) }}"
           class="inline-flex items-center bg-[#D26986] hover:bg-[#BD5773] text-white font-bold px-6 py-3 rounded-full transition shadow-md mt-6">
          <i class="fa-solid fa-rotate-right mr-2"></i>
          Buat Ulang Sesi Pembayaran
        </a>
      </div>
      @else
      <!-- Pilih metode pembayaran -->
      <div class="bg-white rounded-2xl border border-rose-100 shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-2 pb-3 border-b border-gray-200">
          <i class="fa-solid fa-wallet text-[#D26986] mr-2"></i>
          Pilih Metode Pembayaran
        </h2>
        <p class="text-sm text-gray-500 mb-6">Pilih salah satu metode di bawah ini, lalu selesaikan pembayaran Anda.</p>

        <div class="grid grid-cols-1 gap-4" id="payment-methods">
          @foreach($methods as $key => $method)
          @php $isActive = $activeMethod === $key; @endphp
          <form method="POST" action="{{ route('payment.method', $payment) }}" class="block">
            @csrf
            <input type="hidden" name="method" value="{{ $key }}">
            <div class="border-2 {{ $isActive ? 'border-[#D26986] bg-[#FBE8EE]' : 'border-gray-300' }} rounded-xl p-4 transition hover:border-[#D26986]">
              <div class="flex items-start">
                <div class="w-12 h-12 rounded-xl bg-[#FBE8EE] flex items-center justify-center mr-4 flex-shrink-0">
                  <i class="{{ $method['icon'] ?? 'fa-solid fa-credit-card' }} text-xl text-[#D26986]"></i>
                </div>
                <div class="flex-1 min-w-0">
                  <div class="flex flex-wrap items-center gap-2">
                    <h3 class="font-bold text-gray-900">{{ $method['label'] }}</h3>
                    @if(!empty($method['badge']))
                    <span class="px-2 py-0.5 bg-[#D26986] text-white text-[10px] font-bold rounded-full uppercase tracking-wide">{{ $method['badge'] }}</span>
                    @endif
                    @if($isActive)
                    <span class="px-2 py-0.5 border border-[#D26986] text-[#D26986] text-[10px] font-bold rounded-full uppercase tracking-wide">Dipilih</span>
                    @endif
                  </div>
                  @if(!empty($method['tagline']))
                  <p class="text-xs font-semibold text-[#BD5773] mt-1">{{ $method['tagline'] }}</p>
                  @endif
                  <p class="text-xs text-gray-500 mt-1 leading-relaxed">{{ $method['description'] ?? '' }}</p>
                  @if(!empty($method['note']))
                  <p class="text-[11px] text-gray-400 mt-2">
                    <i class="fa-solid fa-circle-info mr-1"></i>{{ $method['note'] }}
                  </p>
                  @endif
                </div>
                <button type="submit"
                        class="ml-3 flex-shrink-0 bg-[#D26986] hover:bg-[#BD5773] text-white text-xs font-bold px-4 py-2.5 rounded-full transition shadow-sm">
                  Pilih
                </button>
              </div>
            </div>
          </form>
          @endforeach

          <!-- Semua metode -->
          <form method="POST" action="{{ route('payment.method', $payment) }}" class="block">
            @csrf
            <input type="hidden" name="method" value="all">
            <div class="border-2 border-dashed border-gray-300 rounded-xl p-4 transition hover:border-[#D26986]">
              <div class="flex items-start">
                <div class="w-12 h-12 rounded-xl bg-rose-50 flex items-center justify-center mr-4 flex-shrink-0">
                  <i class="fa-solid fa-ellipsis text-xl text-[#D26986]"></i>
                </div>
                <div class="flex-1 min-w-0">
                  <h3 class="font-bold text-gray-900">Semua Metode Pembayaran</h3>
                  <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                    Lihat seluruh kanal pembayaran yang tersedia: kartu kredit/debit, gerai retail, dan lainnya di jendela Midtrans.
                  </p>
                </div>
                <button type="submit"
                        class="ml-3 flex-shrink-0 border-2 border-[#D26986] text-[#D26986] hover:bg-[#FBE8EE] text-xs font-bold px-4 py-2 rounded-full transition">
                  Lihat
                </button>
              </div>
            </div>
          </form>
        </div>

        @if($autoPay && $hasToken)
        <div class="mt-5 bg-[#FBE8EE] border border-rose-100 rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
          <p class="text-xs text-gray-600">
            <i class="fa-solid fa-window-restore text-[#D26986] mr-1"></i>
            Jendela pembayaran Midtrans seharusnya terbuka otomatis.
          </p>
          <button type="button" id="pay-button"
                  class="bg-[#D26986] hover:bg-[#BD5773] text-white text-xs font-bold px-5 py-2.5 rounded-full transition shadow-sm">
            <i class="fa-solid fa-lock mr-1"></i>
            Buka Jendela Pembayaran
          </button>
        </div>
        @endif
      </div>
      @endif

      @else
      <!-- Status lain (deny / cancel / expire) -->
      <div class="bg-white rounded-2xl border border-rose-100 shadow-sm p-6 sm:p-8 text-center">
        <div class="w-20 h-20 mx-auto rounded-full bg-red-50 flex items-center justify-center mb-4">
          <i class="fa-solid fa-circle-xmark text-red-500 text-4xl"></i>
        </div>
        <h2 class="text-xl font-extrabold text-gray-900 mb-2">Pembayaran Tidak Berhasil</h2>
        <p class="text-sm text-gray-500 max-w-md mx-auto">
          Status pembayaran pesanan ini: <strong class="text-gray-700">{{ $statusMeta['label'] }}</strong>.
          Hubungi kami lewat WhatsApp atau email jika Anda merasa sudah melakukan pembayaran.
        </p>
        <div class="flex flex-wrap justify-center gap-3 mt-6">
          <a href="{{ route('contact') }}"
             class="inline-flex items-center bg-[#D26986] hover:bg-[#BD5773] text-white font-bold px-6 py-3 rounded-full transition shadow-md">
            <i class="fa-solid fa-headset mr-2"></i>
            Hubungi Kami
          </a>
          <a href="{{ route('catalog.index') }}"
             class="inline-flex items-center border-2 border-[#D26986] text-[#D26986] hover:bg-[#FBE8EE] font-bold px-6 py-3 rounded-full transition">
            <i class="fa-solid fa-cookie-bite mr-2"></i>
            Pesan Lagi
          </a>
        </div>
      </div>
      @endif

      <!-- Cara pembayaran -->
      @if($isPending && !$isExpired)
      <div class="bg-white rounded-2xl border border-rose-100 shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200">
          <i class="fa-solid fa-list-check text-[#D26986] mr-2"></i>
          Cara Pembayaran
        </h2>
        <ol class="space-y-4 text-sm text-gray-600">
          <li class="flex items-start">
            <span class="w-7 h-7 rounded-full bg-[#FBE8EE] text-[#D26986] font-bold flex items-center justify-center mr-3 flex-shrink-0">1</span>
            <span>Pilih metode pembayaran pada kartu di atas. Untuk <strong class="text-gray-800">QRIS</strong>, QR code langsung tampil di halaman ini.</span>
          </li>
          <li class="flex items-start">
            <span class="w-7 h-7 rounded-full bg-[#FBE8EE] text-[#D26986] font-bold flex items-center justify-center mr-3 flex-shrink-0">2</span>
            <span>Untuk metode lain, jendela pembayaran Midtrans akan terbuka dan instruksi pembayaran tampil di sana.</span>
          </li>
          <li class="flex items-start">
            <span class="w-7 h-7 rounded-full bg-[#FBE8EE] text-[#D26986] font-bold flex items-center justify-center mr-3 flex-shrink-0">3</span>
            <span>Setelah pembayaran terverifikasi, status pesanan berubah otomatis dan kami langsung menyiapkan pesanan Anda.</span>
          </li>
        </ol>
      </div>
      @endif

    </div>

    <!-- Sidebar: Ringkasan Pesanan -->
    <div class="lg:col-span-1">
      <div class="bg-white rounded-2xl border border-rose-100 shadow-sm p-6 sticky top-24">
        <h2 class="text-lg font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200">
          <i class="fa-solid fa-receipt text-[#D26986] mr-2"></i>
          Ringkasan Pesanan
        </h2>

        <!-- Item pesanan -->
        <div class="space-y-4 mb-6 max-h-64 overflow-y-auto">
          @forelse($order->items as $item)
          <div class="flex items-start space-x-3 pb-4 border-b border-gray-100">
            <div class="flex-1 min-w-0">
              <p class="text-sm font-bold text-gray-900 truncate">{{ $item->product_name }}</p>
              <p class="text-xs text-gray-500 mt-1">
                {{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}
              </p>
            </div>
            <span class="text-sm font-bold text-[#D26986] whitespace-nowrap">
              Rp {{ number_format($item->subtotal, 0, ',', '.') }}
            </span>
          </div>
          @empty
          <p class="text-xs text-gray-400 text-center py-4">Tidak ada rincian item pada pesanan ini.</p>
          @endforelse
        </div>

        <!-- Rincian harga -->
        <div class="space-y-3 mb-6">
          <div class="flex items-center justify-between text-sm">
            <span class="text-gray-600">Subtotal Produk</span>
            <span class="font-semibold text-gray-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
          </div>

          @if(($order->discount_amount ?? 0) > 0)
          <div class="flex items-center justify-between text-sm">
            <span class="text-gray-600">
              Diskon Promo
              @if($order->promo_name)<span class="text-[#D26986] font-semibold">({{ $order->promo_name }})</span>@endif
            </span>
            <span class="font-semibold text-emerald-600">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
          </div>
          @endif

          <div class="flex items-center justify-between text-sm">
            <span class="text-gray-600">Biaya Pengiriman</span>
            @if(($order->shipping_cost ?? 0) > 0)
              <span class="font-semibold text-gray-900">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
            @else
              <span class="font-semibold text-green-600">Gratis</span>
            @endif
          </div>

          <div class="pt-3 border-t border-gray-200">
            <div class="flex items-center justify-between">
              <span class="text-base font-bold text-gray-900">Total Pembayaran</span>
              <span class="text-2xl font-extrabold text-[#D26986]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
          </div>
        </div>

        @if($isPending && $hasQris)
        <div class="bg-[#FBE8EE] rounded-xl p-4 text-center mb-3">
          <p class="text-xs text-gray-600">
            <i class="fa-solid fa-qrcode text-[#D26986] mr-1"></i>
            QRIS aktif &mdash; pindai QR di halaman ini
          </p>
        </div>
        @elseif($isPending && $isExpired)
        <a href="{{ route('payment.create', $order) }}"
           class="block w-full text-center bg-[#D26986] hover:bg-[#BD5773] text-white font-bold py-4 rounded-xl transition shadow-lg">
          <i class="fa-solid fa-rotate-right mr-2"></i>
          Buat Ulang Sesi Pembayaran
        </a>
        @elseif($isPending)
        <a href="#payment-methods"
           class="block w-full text-center bg-[#D26986] hover:bg-[#BD5773] text-white font-bold py-4 rounded-xl transition shadow-lg">
          <i class="fa-solid fa-wallet mr-2"></i>
          Pilih Metode Pembayaran
        </a>
        @endif

        <a href="{{ route('orders.show', $order) }}"
           class="block w-full text-center text-gray-600 hover:text-[#D26986] font-semibold py-3 text-sm transition mt-3">
          <i class="fa-solid fa-receipt mr-2"></i>
          Detail Pesanan
        </a>

        <div class="mt-6 pt-6 border-t border-gray-200">
          <div class="flex items-start space-x-2 text-xs text-gray-500">
            <i class="fa-solid fa-shield-halved text-green-600 mt-0.5"></i>
            <p>Transaksi diproses oleh Midtrans. Data pembayaran Anda dienkripsi dan tidak kami simpan.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@if($isPending && !$isExpired)
@if($hasToken)
<!-- Midtrans Snap.js: dipakai saat metode non-QRIS dipilih (jendela pembayaran Midtrans) -->
@if(config('midtrans.is_production'))
<script src="https://app.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
@else
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
@endif
@endif

<script>
(function () {
  'use strict';

  var snapToken = @json($payment->snap_token ?: '');
  var statusUrl = @json(route('payment.status', $payment));
  var reloadUrl = @json(route('payment.show', $payment));
  var autoPay = @json($autoPay && $hasToken);
  var payButton = document.getElementById('pay-button');

  function setBusy(busy) {
    if (!payButton) {
      return;
    }

    payButton.disabled = busy;
    payButton.classList.toggle('opacity-60', busy);
  }

  function openSnap() {
    if (!snapToken || typeof window.snap === 'undefined') {
      return;
    }

    // Kanal sudah difilter di server (PaymentController::startSnapPayment),
    // jadi tidak perlu filter lagi di sisi browser.
    setBusy(true);
    window.snap.pay(snapToken, {
      language: 'id',
      onSuccess: function () {
        window.location.href = reloadUrl;
      },
      onPending: function () {
        window.location.href = reloadUrl;
      },
      onError: function () {
        setBusy(false);
        window.location.reload();
      },
      onClose: function () {
        setBusy(false);
      }
    });
  }

  if (payButton) {
    payButton.addEventListener('click', openSnap);
  }

  if (autoPay) {
    openSnap();
  }

  // Hitung mundur masa berlaku sesi/QR pembayaran.
  var countdownEl = document.getElementById('payment-countdown');
  var expiredAt = @json($payment->expired_at ? $payment->expired_at->toIso8601String() : null);

  if (countdownEl && expiredAt) {
    var deadline = new Date(expiredAt).getTime();

    var tick = function () {
      var remaining = deadline - Date.now();

      if (remaining <= 0) {
        countdownEl.textContent = '00:00:00';
        return;
      }

      var totalSeconds = Math.floor(remaining / 1000);
      var hours = String(Math.floor(totalSeconds / 3600)).padStart(2, '0');
      var minutes = String(Math.floor((totalSeconds % 3600) / 60)).padStart(2, '0');
      var seconds = String(totalSeconds % 60).padStart(2, '0');

      countdownEl.textContent = hours + ':' + minutes + ':' + seconds;
    };

    tick();
    setInterval(tick, 1000);
  }

  // Cek status ke server tiap 5 detik; muat ulang halaman bila status berubah.
  setInterval(function () {
    fetch(statusUrl, { headers: { 'Accept': 'application/json' } })
      .then(function (response) { return response.json(); })
      .then(function (data) {
        if (data.status && data.status !== 'pending') {
          window.location.reload();
        }
      })
      .catch(function () { /* diamkan: percobaan berikutnya 5 detik lagi */ });
  }, 5000);
})();
</script>
@endif
@endsection
