<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ekimochi - Sensasi Mochi Lembut, Kenyal, & Meleleh</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              pink: '#FBE8EE',
              darkpink: '#D26986',
              hoverpink: '#BD5773',
              accent: '#F48FB1',
              light: '#FFF5F8',
              textdark: '#2D2D2D'
            }
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
          }
        }
      }
    }
  </script>
  <style>
    /* Custom scrollbar & smoothness */
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #FFF9FA;
      color: #2D2D2D;
    }

    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: #FBE8EE;
    }

    ::-webkit-scrollbar-thumb {
      background: #D26986;
      border-radius: 4px;
    }
  </style>
</head>

<body class="bg-[#FFF9FA] text-[#2D2D2D] antialiased">

  <!-- Navbar -->
  <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-rose-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
      <!-- Logo -->
      <div class="flex items-center space-x-8">
        <a href="{{ route('home') }}" class="flex items-center space-x-2">
          <img src="{{ \App\Models\Setting::get('logo_path') ? asset('storage/' . \App\Models\Setting::get('logo_path')) : asset('images/homepage/logo perusahaan.png') }}" alt="{{ \App\Models\Setting::get('store_name', 'Ekimochi') }}" class="w-[120px] sm:w-[200px]">
        </a>
        <!-- Navbar Utama Tanpa Dropdown -->
        <nav class="hidden md:block bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-rose-100 shadow-sm">
          <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
              <!-- Navlist Navigasi -->
              <div class="md:flex items-center space-x-1 text-sm font-medium text-gray-600">
                 <a href="/" class="nav-link px-3 py-2 rounded-lg hover:text-white hover:bg-[#D26986] transition">Beranda</a>
                <a href="{{ route('catalog.index') }}" class="nav-link px-3 py-2 rounded-lg hover:text-white hover:bg-[#D26986] transition">Katalog</a>
                <a href="{{ route('packages.index') }}" class="nav-link px-3 py-2 rounded-lg hover:text-white hover:bg-[#D26986] transition">Paket Box</a>
                <a href="{{ route('about') }}" class="nav-link px-3 py-2 rounded-lg hover:text-white hover:bg-[#D26986] transition">Tentang Kami</a>
                <a href="{{ route('outlets.index') }}" class="nav-link px-3 py-2 rounded-lg hover:text-white hover:bg-[#D26986] transition">Outlet</a>
                <a href="{{ route('blog') }}" class="nav-link px-3 py-2 rounded-lg hover:text-white hover:bg-[#D26986] transition">Blog</a>
                <a href="{{ route('faq') }}" class="nav-link px-3 py-2 rounded-lg hover:text-white hover:bg-[#D26986] transition">FAQ</a>
              </div>
            </div>
          </div>
        </nav>
      </div>

      <!-- Right Actions -->
      <div class="flex items-center space-x-2 sm:space-x-4">
        <!-- Search Button -->
        <button onclick="openSearchModal()" class="p-2 text-gray-600 hover:text-[#D26986] transition rounded-full hover:bg-rose-50">
          <i class="fa-solid fa-magnifying-glass text-lg"></i>
        </button>
        <!-- Cart Button with Badge -->
        <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-600 hover:text-[#D26986] transition rounded-full hover:bg-rose-50">
          <i class="fa-solid fa-cart-shopping text-lg"></i>
          <span id="cart-badge" class="absolute top-0 right-0 bg-[#D26986] text-white text-xs w-5 h-5 flex items-center justify-center rounded-full font-bold">
            {{ array_sum(session('cart', [])) }}
          </span>
        </a>
        
        <!-- Wishlist Button (selalu tampil; tamu diarahkan ke login) -->
        @auth
        <a href="{{ route('wishlist.index') }}" title="Wishlist" class="relative p-2 text-gray-600 hover:text-[#D26986] transition rounded-full hover:bg-rose-50 {{ request()->routeIs('wishlist.*') ? 'text-[#D26986] bg-rose-50' : '' }}">
          <i class="fa-regular fa-heart text-lg"></i>
        </a>
        @else
        <a href="{{ route('login') }}" title="Wishlist" class="relative p-2 text-gray-600 hover:text-[#D26986] transition rounded-full hover:bg-rose-50">
          <i class="fa-regular fa-heart text-lg"></i>
        </a>
        @endauth

        @auth
        <!-- Profile Dropdown (Authenticated) -->
        <div class="relative" x-data="{ open: false }">
          <button @click="open = !open" class="flex items-center space-x-2 bg-[#D26986] hover:bg-[#BD5773] text-white px-3 sm:px-4 py-2.5 rounded-full font-semibold text-sm shadow-md transition">
            <div class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center text-xs font-bold">
              {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <span class="hidden sm:inline">{{ Str::limit(Auth::user()->name, 15) }}</span>
            <i class="fa-solid fa-chevron-down text-xs hidden sm:inline"></i>
          </button>
          
          <!-- Dropdown Menu -->
          <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-rose-100 py-2 z-50">
            <div class="px-4 py-3 border-b border-rose-100">
              <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
              <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
              @if(Auth::user()->isAdmin())
              <span class="inline-block mt-1 px-2 py-0.5 bg-[#D26986] text-white text-[10px] font-bold rounded-full">ADMIN</span>
              @endif
            </div>
            <a href="{{ route('profile.show') }}" class="flex items-center space-x-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-rose-50 transition">
              <i class="fa-solid fa-user w-5"></i>
              <span>Profile Saya</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="flex items-center space-x-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-rose-50 transition">
              <i class="fa-solid fa-pen-to-square w-5"></i>
              <span>Edit Profile</span>
            </a>
            @if(Auth::user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-rose-50 transition">
              <i class="fa-solid fa-gauge w-5"></i>
              <span>Admin Dashboard</span>
            </a>
            @endif
            <div class="border-t border-rose-100 mt-2 pt-2">
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center space-x-2 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition w-full text-left">
                  <i class="fa-solid fa-right-from-bracket w-5"></i>
                  <span>Logout</span>
                </button>
              </form>
            </div>
          </div>
        </div>
        @else
        <!-- Login Button (Guest) -->
        <a href="{{ route('login') }}" class="hidden sm:flex items-center space-x-2 bg-[#D26986] hover:bg-[#BD5773] text-white px-5 py-2.5 rounded-full font-semibold text-sm shadow-md transition transform active:scale-95">
          <i class="fa-solid fa-right-to-bracket"></i>
          <span>Login</span>
        </a>
        @endauth
        <!-- Mobile Menu Toggle -->
        <button onclick="toggleMobileMenu()" class="md:hidden p-2 text-gray-600 hover:text-[#D26986]">
          <i class="fa-solid fa-bars text-xl"></i>
        </button>
      </div>
    </div>

    <!-- Mobile Menu Dropdown -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-b border-rose-100 px-6 py-4 space-y-3 shadow-lg">
      <a href="{{ route('dashboard') }}" class="block text-gray-700 font-medium hover:text-[#D26986]">Beranda</a>
      <a href="{{ route('catalog.index') }}" class="block text-gray-700 font-medium hover:text-[#D26986]">Katalog</a>
      <a href="{{ route('packages.index') }}" class="block text-gray-700 font-medium hover:text-[#D26986]">Paket Box</a>
      <a href="{{ route('about') }}" class="block text-gray-700 font-medium hover:text-[#D26986]">Tentang Kami</a>
      <a href="{{ route('outlets.index') }}" class="block text-gray-700 font-medium hover:text-[#D26986]">Outlet</a>
      <a href="{{ route('blog') }}" class="block text-gray-700 font-medium hover:text-[#D26986]">Blog</a>
      <a href="{{ route('faq') }}" class="block text-gray-700 font-medium hover:text-[#D26986]">FAQ</a>
      @auth
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full bg-[#D26986] text-white py-2 rounded-full font-semibold mt-2">Logout</button>
      </form>
      @else
      <button onclick="window.location.href='{{ route('login') }}'" class="w-full bg-[#D26986] text-white py-2 rounded-full font-semibold mt-2">Login / Register</button>
      @endauth
    </div>
  </header>

  <!-- Hero Section -->
  <section id="beranda" class="relative overflow-hidden bg-gradient-to-b from-[#FBE8EE] to-[#FFF9FA] py-12 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Hero Text -->
        <div class="lg:col-span-6 space-y-6 text-center lg:text-left">
          <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-[#2D2D2D] leading-tight">
            Sensasi Mochi Lembut, Kenyal, & <span class="text-[#D26986]">Meleleh</span> di Setiap Gigitan
          </h1>
          <p class="text-gray-600 text-base sm:text-lg max-w-xl mx-auto lg:mx-0">
            Dibuat dari setiap bahan pilihan, super kenyal di luar dan lumer di mulut. Pilihan rasa premium: Lotus Biscoff.
          </p>
          <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-4">
            <a href="{{ route('catalog.index') }}" class="w-full sm:w-auto bg-[#D26986] hover:bg-[#BD5773] text-white font-bold px-8 py-4 rounded-full shadow-lg shadow-rose-200 transition transform active:scale-95 text-center">
              Lihat Varian Rasa <i class="fa-solid fa-arrow-right ml-2"></i>
            </a>
            <a href="{{ route('catalog.index') }}" class="w-full sm:w-auto bg-white hover:bg-rose-50 text-[#D26986] border border-rose-200 font-bold px-8 py-4 rounded-full shadow-sm transition text-center">
              Paket Box Pilihan
            </a>
          </div>
          <!-- Stats Trust -->
          <div class="grid grid-cols-3 gap-4 pt-6 border-t border-rose-200/60 max-w-md mx-auto lg:mx-0 text-left">
            <div class="flex items-center space-x-2">
              <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] font-bold"><i class="fa-solid fa-check"></i></div>
              <div>
                <p class="text-xs font-bold">100% Halal</p>
                <p class="text-[10px] text-gray-500">Bahan Premium</p>
              </div>
            </div>
            <div class="flex items-center space-x-2">
              <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] font-bold"><i class="fa-solid fa-snowflake"></i></div>
              <div>
                <p class="text-xs font-bold">Fresh Chilled</p>
                <p class="text-[10px] text-gray-500">Selalu Segar Harian</p>
              </div>
            </div>
            <div class="flex items-center space-x-2">
              <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center text-[#D26986] font-bold"><i class="fa-solid fa-star"></i></div>
              <div>
                <p class="text-xs font-bold">4.9/5.0</p>
                <p class="text-[10px] text-gray-500">50rb+ Ulasan</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Hero Image Cards -->
        <div class="lg:col-span-6 relative">
          <div class="relative mx-auto max-w-md lg:max-w-none">
            <!-- Main Card Illustration -->
            <div class="bg-white p-4 rounded-3xl shadow-xl border border-rose-100 transform rotate-1 hover:rotate-0 transition duration-300">
              <img src="{{ asset('images/homepage/strawberry.png') }}" alt="Fresh Mochi" class="rounded-2xl w-full h-72 sm:h-80 object-cover">
              <div class="mt-4 flex items-center justify-between">
                <div>
                  <h3 class="font-bold text-gray-800">Special Daifuku Mochi</h3>
                  <p class="text-xs text-gray-500">Fresh strawberry inside</p>
                </div>
                <span class="bg-rose-50 text-[#D26986] font-extrabold px-3 py-1 rounded-full text-sm">Rp 5.000</span>
              </div>
            </div>
            <!-- Floating Badge -->
            <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-2xl shadow-lg border border-rose-100 flex items-center space-x-3 animate-bounce duration-1000">
              <div class="w-12 h-12 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 font-bold text-lg">
                <i class="fa-solid fa-award"></i>
              </div>
              <div>
                <p class="text-xs text-gray-500 font-medium">Terlaris Bulan Ini</p>
                <p class="text-sm font-bold text-gray-800">Strawberry Classic</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="varian" class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-12">
      <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mt-3">Nikmati Sensasi Kelezatan dari Berbagai Varian Mochi Pilihan Kami</h2>
      <div class="flex flex-wrap justify-center gap-2 mt-6">
        <button onclick="filterCatalog('all')" class="catalog-btn px-5 py-2 rounded-full text-sm font-semibold bg-[#D26986] text-white shadow-sm transition">Semua Varian</button>
        @foreach($filterCategories as $category)
        <button onclick="filterCatalog('{{ strtolower(str_replace(' ', '-', $category->name)) }}')" class="catalog-btn px-5 py-2 rounded-full text-sm font-semibold bg-white text-gray-600 hover:bg-rose-50 border border-rose-100 transition">{{ $category->name }}</button>
        @endforeach
      </div>
    </div>

    <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      @php
        $displayedProducts = $products->whereNotIn('category.name', ['Paket Box'])->take(6);
      @endphp
      @foreach($products->whereNotIn('category.name', ['Paket Box']) as $index => $product)
      <div class="product-card bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl transition border border-rose-100 flex flex-col justify-between group" 
           data-category="{{ strtolower(str_replace(' ', '-', $product->category->name)) }}"
           style="display: {{ $index < 6 ? 'flex' : 'none' }};">
        <a href="{{ route('catalog.show', $product) }}" class="cursor-pointer">
          <div class="relative overflow-hidden rounded-2xl mb-4">
            <img src="{{ $product->image_url }}" class="w-full h-56 object-cover transform group-hover:scale-105 transition duration-500">
            @if($loop->first)
            <span class="absolute top-3 left-3 bg-[#D26986] text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">Terlaris</span>
            @endif
          </div>
          <div class="flex items-center space-x-2 mb-2">
            <span class="bg-rose-50 text-[#D26986] text-xs font-semibold px-2.5 py-0.5 rounded">{{ $product->category->name }}</span>
            @if($product->rating_count > 0)
            <span class="bg-amber-50 text-amber-700 text-xs font-semibold px-2.5 py-0.5 rounded"><i class="fa-solid fa-star text-amber-400 mr-1"></i>{{ number_format($product->avg_rating, 1, ',', '.') }}</span>
            @endif
          </div>
          <h3 class="font-bold text-lg text-gray-800 group-hover:text-[#D26986] transition">{{ $product->name }}</h3>
          <p class="text-gray-500 text-xs mt-1 leading-relaxed">{{ Str::limit($product->description, 80) }}</p>
        </a>
        <div class="flex items-center justify-between mt-6 pt-4 border-t border-rose-50">
          <div>
            <span class="text-[10px] text-gray-400 block uppercase font-bold">Harga Satuan</span>
            <span class="text-lg font-extrabold text-[#D26986]">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
            @if($product->stock > 0)
            <span class="block text-[9px] text-gray-500 mt-0.5">Stok: {{ $product->stock }}</span>
            @endif
          </div>
          @if($product->stock > 0)
          <form method="POST" action="{{ route('cart.add', $product) }}" style="display: inline;">
            @csrf
            <input type="hidden" name="quantity" value="1">
            <button type="submit" class="w-10 h-10 rounded-full bg-[#D26986] hover:bg-[#BD5773] text-white flex items-center justify-center shadow-md transition transform active:scale-95">
              <i class="fa-solid fa-plus"></i>
            </button>
          </form>
          @else
          <button disabled class="w-10 h-10 rounded-full bg-gray-300 text-gray-500 flex items-center justify-center cursor-not-allowed">
            <i class="fa-solid fa-ban"></i>
          </button>
          @endif
          @auth
          <form method="POST" action="{{ route('wishlist.store', $product) }}" style="display: inline;">
            @csrf
            <button type="submit" title="Simpan ke wishlist" class="w-10 h-10 rounded-full bg-white border border-rose-200 text-[#D26986] hover:bg-rose-50 flex items-center justify-center transition">
              <i class="fa-regular fa-heart text-xs"></i>
            </button>
          </form>
          @else
          <a href="{{ route('login') }}" title="Simpan ke wishlist" class="w-10 h-10 rounded-full bg-white border border-rose-200 text-[#D26986] hover:bg-rose-50 flex items-center justify-center transition">
            <i class="fa-regular fa-heart text-xs"></i>
          </a>
          @endauth
        </div>
      </div>
      @endforeach
    </div>

    <div class="text-center mt-12">
      <a href="{{ route('catalog.index') }}" class="inline-block bg-white text-[#D26986] border border-[#D26986] hover:bg-rose-50 font-bold px-8 py-3 rounded-full shadow-sm transition">
        Lihat Varian Lainnya <i class="fa-solid fa-arrow-right ml-2"></i>
      </a>
    </div>
  </section>

  <section id="paket" class="py-16 bg-gradient-to-b from-white to-[#FBE8EE]/30 border-y border-rose-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-16">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mt-3">Bawa Pulang Kotak Kebahagiaan</h2>
        <p class="text-gray-600 text-sm mt-2">Pilihan box estetik yang cocok untuk dinikmati bersama keluarga atau dijadikan hadiah spesial.</p>
      </div>

      <!-- Box Grid -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">
        @foreach($boxPackages as $index => $box)
        <div class="bg-white rounded-3xl p-6 shadow-md border {{ $index === 1 ? 'border-2 border-[#D26986] shadow-xl transform md:-translate-y-4' : 'border-rose-100' }} flex flex-col justify-between relative group">
          @if($index === 1)
          <div class="absolute -top-3 left-1/2 transform -translate-x-1/2 bg-[#D26986] text-white text-[10px] uppercase font-extrabold tracking-wider px-4 py-1 rounded-full shadow-md">
            Paling Favorit
          </div>
          @else
          <span class="absolute top-4 right-4 bg-{{ $index === 0 ? 'rose' : 'indigo' }}-50 text-{{ $index === 0 ? '[#D26986]' : 'indigo-700' }} text-xs font-bold px-3 py-1 rounded-full">{{ $index === 0 ? 'Paling Hemat' : 'Eksklusif' }}</span>
          @endif
          <div>
            <a href="{{ route('packages.show', $box) }}" class="block cursor-pointer">
              <img src="{{ $box->image_url }}" alt="{{ $box->name }}" class="w-full h-48 object-cover rounded-2xl mb-6 transform group-hover:scale-105 transition duration-500">
              <h3 class="text-xl font-extrabold text-gray-900 group-hover:text-[#D26986] transition">{{ $box->name }}</h3>
              <p class="text-xs text-gray-500 mt-1">{{ Str::limit($box->description, 90) }}</p>
            </a>
            <ul class="mt-4 space-y-2 text-xs text-gray-600">
              @if(str_contains($box->name, '4'))
              <li><i class="fa-solid fa-check text-[#D26986] mr-2"></i> Bebas pilih 4 varian rasa mochi</li>
              <li><i class="fa-solid fa-check text-[#D26986] mr-2"></i> Termasuk greeting card mini</li>
              <li><i class="fa-solid fa-check text-[#D26986] mr-2"></i> Box pita cantik & eksklusif</li>
              @elseif(str_contains($box->name, '6'))
              <li><i class="fa-solid fa-check text-[#D26986] mr-2"></i> Bebas pilih 6 varian rasa mochi</li>
              <li><i class="fa-solid fa-check text-[#D26986] mr-2"></i> Free ice gel tahan dingin 3 jam</li>
              <li><i class="fa-solid fa-check text-[#D26986] mr-2"></i> Kartu ucapan custom & pita mewah</li>
              @else
              <li><i class="fa-solid fa-check text-[#D26986] mr-2"></i> Lengkap semua varian rasa (12 pcs)</li>
              <li><i class="fa-solid fa-check text-[#D26986] mr-2"></i> Hardbox mewah eksklusif Ekimochi</li>
              <li><i class="fa-solid fa-check text-[#D26986] mr-2"></i> Free Gift Bag & Double Ice Gel</li>
              @endif
            </ul>
          </div>
          <div class="mt-8 pt-6 border-t border-rose-50">
            <div class="flex items-center justify-between mb-4">
              <span class="text-xs text-gray-400 font-bold uppercase">Harga Paket</span>
              <span class="text-2xl font-extrabold text-[#D26986]">Rp {{ number_format($box->price, 0, ',', '.') }}</span>
            </div>
            <div class="grid grid-cols-2 gap-2">
              <a href="{{ route('packages.show', $box) }}" class="w-full bg-white border-2 border-[#D26986] hover:bg-rose-50 text-[#D26986] font-bold py-3 rounded-full transition text-sm text-center">
                <i class="fa-solid fa-eye mr-1"></i> Detail
              </a>
              @if($box->stock > 0)
              <form method="POST" action="{{ route('packages.addToCart', $box) }}">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="w-full bg-[#D26986] hover:bg-[#BD5773] text-white font-bold py-3 rounded-full shadow-md transition text-sm">
                  <i class="fa-solid fa-plus mr-1"></i> Keranjang
                </button>
              </form>
              @else
              <button disabled class="w-full bg-gray-300 text-gray-500 font-bold py-3 rounded-full text-sm cursor-not-allowed">
                <i class="fa-solid fa-ban mr-1"></i> Stok Habis
              </button>
              @endif
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Mengapa Ekimochi Selalu Istimewa -->
  <section id="tentang" class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-12">
      <h2 class="text-3xl font-extrabold text-gray-900 mt-3">Mengapa Ekimochi Selalu Istimewa?</h2>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition">
        <div class="w-12 h-12 rounded-2xl bg-rose-100 text-[#D26986] flex items-center justify-center text-xl font-bold mb-4">
          <i class="fa-solid fa-wheat-awn"></i>
        </div>
        <h3 class="font-bold text-gray-900 text-lg">Tepung Ketan Mochi Pilihan</h3>
        <p class="text-xs text-gray-500 mt-2 leading-relaxed">Kenyal pas 100% dari tepung ketan premium pilihan yang diolah dengan resep tradisional Jepang modern.</p>
      </div>
      <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition">
        <div class="w-12 h-12 rounded-2xl bg-rose-100 text-[#D26986] flex items-center justify-center text-xl font-bold mb-4">
          <i class="fa-solid fa-seedling"></i>
        </div>
        <h3 class="font-bold text-gray-900 text-lg">Buah Segar Cokelat Asli</h3>
        <p class="text-xs text-gray-500 mt-2 leading-relaxed">Isian buah segar asli setiap hari dan cokelat premium tanpa pemanis buatan agar aman dikonsumsi.</p>
      </div>
      <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition">
        <div class="w-12 h-12 rounded-2xl bg-rose-100 text-[#D26986] flex items-center justify-center text-xl font-bold mb-4">
          <i class="fa-solid fa-snowflake"></i>
        </div>
        <h3 class="font-bold text-gray-900 text-lg">Fresh Chilled Daily</h3>
        <p class="text-xs text-gray-500 mt-2 leading-relaxed">Selalu dibuat fresh setiap pagi dan disimpan dengan suhu terjaga demi menjaga tekstur kenyal sempurna.</p>
      </div>
      <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition">
        <div class="w-12 h-12 rounded-2xl bg-rose-100 text-[#D26986] flex items-center justify-center text-xl font-bold mb-4">
          <i class="fa-solid fa-box-open"></i>
        </div>
        <h3 class="font-bold text-gray-900 text-lg">Safe Delivery Packaging</h3>
        <p class="text-xs text-gray-500 mt-2 leading-relaxed">Dilengkapi ice pack khusus agar mochi tetap dingin dan tidak leleh selama perjalanan kurir instant.</p>
      </div>
    </div>
  </section>

  <!-- Testimoni Pelanggan -->
  <section class="py-16 bg-white border-y border-rose-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-12">
        <h2 class="text-3xl font-extrabold text-gray-900 mt-3">Dicintai Pecinta Dessert Lembut</h2>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-[#FFF9FA] p-6 rounded-3xl border border-rose-100 flex flex-col justify-between">
          <div>
            <div class="flex text-amber-400 text-sm mb-3">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <p class="text-gray-700 text-xs leading-relaxed italic">"Enak banget! Kulit mochinya tipis dan kenyal pas. Isian stroberinya masih segar dan manisnya nggak bikin enek. Bakalan langganan terus!"</p>
          </div>
          <div class="flex items-center space-x-3 mt-6 pt-4 border-t border-rose-100">
            <div class="w-10 h-10 rounded-full bg-rose-200 flex items-center justify-center font-bold text-[#D26986]">AS</div>
            <div>
              <p class="font-bold text-xs text-gray-800">Amanda Salsabila</p>
              <p class="text-[10px] text-gray-500">Verified Buyer - Jakarta</p>
            </div>
          </div>
        </div>

        <div class="bg-[#FFF9FA] p-6 rounded-3xl border border-rose-100 flex flex-col justify-between">
          <div>
            <div class="flex text-amber-400 text-sm mb-3">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <p class="text-gray-700 text-xs leading-relaxed italic">"Pesan Delight Box buat kado ultah sahabat, ternyata box-nya mewah banget udah dapet pita dan ice gel. Sahabatku suka banget!"</p>
          </div>
          <div class="flex items-center space-x-3 mt-6 pt-4 border-t border-rose-100">
            <div class="w-10 h-10 rounded-full bg-rose-200 flex items-center justify-center font-bold text-[#D26986]">RP</div>
            <div>
              <p class="font-bold text-xs text-gray-800">Rizky Pratama</p>
              <p class="text-[10px] text-gray-500">Verified Buyer - Bandung</p>
            </div>
          </div>
        </div>

        <div class="bg-[#FFF9FA] p-6 rounded-3xl border border-rose-100 flex flex-col justify-between">
          <div>
            <div class="flex text-amber-400 text-sm mb-3">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <p class="text-gray-700 text-xs leading-relaxed italic">"Matcha-nya berasa banget teh hijaunya, nggak cuma manis doang. Tekstur mochinya lembut di mulut. Recommended!"</p>
          </div>
          <div class="flex items-center space-x-3 mt-6 pt-4 border-t border-rose-100">
            <div class="w-10 h-10 rounded-full bg-rose-200 flex items-center justify-center font-bold text-[#D26986]">NV</div>
            <div>
              <p class="font-bold text-xs text-gray-800">Nabila Vionita</p>
              <p class="text-[10px] text-gray-500">Verified Buyer - Surabaya</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Momen Manis di Instagram -->
  <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row items-center justify-between mb-8">
      <div>
        <h2 class="text-2xl font-extrabold text-gray-900 mt-2">Momen Manis di Instagram @Ekimochi</h2>
      </div>
      <a href="https://instagram.com" target="_blank" class="text-xs font-bold text-[#D26986] hover:underline mt-2 sm:mt-0">Ikuti @Ekimochi <i class="fa-brands fa-instagram ml-1"></i></a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <div class="relative group overflow-hidden rounded-2xl aspect-square">
        <img src="{{ asset('images/homepage/gambar.png') }}" alt="Instagram 1" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white">
          <i class="fa-brands fa-instagram text-2xl"></i></div>
      </div>
      <div class="relative group overflow-hidden rounded-2xl aspect-square">
        <img src="{{ asset('images/homepage/mochi strawberry.png') }}" alt="Instagram 2" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white">
          <i class="fa-brands fa-instagram text-2xl"></i></div>
      </div>
      <div class="relative group overflow-hidden rounded-2xl aspect-square">
        <img src="{{ asset('images/homepage/mango.png') }}" alt="Instagram 3" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white">
          <i class="fa-brands fa-instagram text-2xl"></i></div>
      </div>
      <div class="relative group overflow-hidden rounded-2xl aspect-square">
        <img src="{{ asset('images/homepage/lotus.png') }}" alt="Instagram 4" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white">
          <i class="fa-brands fa-instagram text-2xl"></i></div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer id="outlet" class="bg-white border-t border-rose-100 pt-16 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8 pb-12 border-b border-rose-100">
        <!-- Col 1 -->
        <div class="space-y-4">
          <img src="{{ \App\Models\Setting::get('logo_path') ? asset('storage/' . \App\Models\Setting::get('logo_path')) : asset('images/homepage/logo perusahaan.png') }}" alt="{{ \App\Models\Setting::get('store_name', 'Ekimochi') }}" style="width: 200px;">
          <p class="text-gray-500 text-xs leading-relaxed">{{ \App\Models\Setting::get('store_tagline', 'Mochi lembut premium dengan isian buah segar dan lelehan cokelat pilihan yang siap mencerahkan harimu.') }}</p>
          <div class="flex space-x-3 text-gray-500">
            <a href="{{ \App\Models\Setting::get('social_instagram', 'https://instagram.com') }}" target="_blank" rel="noopener" class="w-8 h-8 rounded-full bg-rose-50 flex items-center justify-center hover:text-[#D26986] transition"><i class="fa-brands fa-instagram"></i></a>
            <a href="{{ \App\Models\Setting::get('social_tiktok', 'https://tiktok.com') }}" target="_blank" rel="noopener" class="w-8 h-8 rounded-full bg-rose-50 flex items-center justify-center hover:text-[#D26986] transition"><i class="fa-brands fa-tiktok"></i></a>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('social_whatsapp', '6281234567890')) }}" target="_blank" rel="noopener" class="w-8 h-8 rounded-full bg-rose-50 flex items-center justify-center hover:text-[#D26986] transition"><i class="fa-brands fa-whatsapp"></i></a>
          </div>
        </div>

        <!-- Col 2 -->
        <div>
          <h4 class="font-bold text-gray-900 text-sm mb-4">Layanan Utama</h4>
          <ul class="space-y-2 text-xs text-gray-600">
            <li><a href="{{ route('catalog.index') }}" class="hover:text-[#D26986]">Pilihan Rasa Mochi</a></li>
            <li><a href="{{ route('packages.index') }}" class="hover:text-[#D26986]">Paket Kotak Gift Box</a></li>
            <li><a href="{{ route('blog') }}" class="hover:text-[#D26986]">Voucher Diskon Spesial</a></li>
            <li><a href="{{ route('contact') }}" class="hover:text-[#D26986]">Katering Acara & Pesta</a></li>
            <li><a href="{{ route('testimonials.index') }}" class="hover:text-[#D26986]">Testimoni Pelanggan</a></li>
            <li><a href="{{ route('tracking.index') }}" class="hover:text-[#D26986]">Lacak Pesanan</a></li>
          </ul>
        </div>

        <!-- Col 3 -->
        <div>
          <h4 class="font-bold text-gray-900 text-sm mb-4">Pusat Outlet</h4>
          <ul class="space-y-2 text-xs text-gray-600">
            <li><span class="font-semibold text-gray-800">Jakarta Selatan:</span> Senayan City Lt. LG</li>
            <li><span class="font-semibold text-gray-800">Bandung:</span> Jl. Riau No. 54</li>
            <li><span class="font-semibold text-gray-800">Surabaya:</span> Tunjungan Plaza 3</li>
            <li><span class="font-semibold text-gray-800">Jam Operasional:</span> 10.00 - 21.00 WIB</li>
          </ul>
        </div>

        <!-- Col 4 -->
        <div>
          <h4 class="font-bold text-gray-900 text-sm mb-4">Newsletter Promo</h4>
          <p class="text-xs text-gray-500 mb-3">Dapatkan info produk baru dan promo menarik langsung ke emailmu.</p>
          <form onsubmit="event.preventDefault(); showNotification('Terima kasih telah berlangganan!');" class="space-y-2">
            <input type="email" placeholder="Alamat emailmu..." class="w-full px-4 py-2 text-xs rounded-full border border-rose-200 focus:outline-none focus:border-[#D26986]" required>
            <button type="submit" class="w-full bg-[#D26986] text-white text-xs font-bold py-2 rounded-full hover:bg-[#BD5773] transition">Berlangganan</button>
          </form>
        </div>
      </div>

      <div class="flex flex-col sm:flex-row items-center justify-between pt-8 text-xs text-gray-500">
        <p>&copy; 2026 {{ \App\Models\Setting::get('store_name', 'Ekimochi') }} Indonesia. All rights reserved.</p>
        <div class="flex flex-wrap justify-center space-x-6 mt-4 sm:mt-0">
          <a href="{{ route('privacy') }}" class="hover:text-[#D26986]">Kebijakan Privasi</a>
          <a href="{{ route('terms') }}" class="hover:text-[#D26986]">Syarat & Ketentuan</a>
          <a href="{{ route('blog') }}" class="hover:text-[#D26986]">Blog</a>
          <a href="{{ route('contact') }}" class="hover:text-[#D26986]">Kontak</a>
          <a href="{{ route('faq') }}" class="hover:text-[#D26986]">FAQ</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Search Modal -->
  <div id="search-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-start justify-center pt-20 px-4 hidden">
    <div class="bg-white rounded-3xl w-full max-w-xl p-6 shadow-2xl space-y-4 animate-in fade-in zoom-in duration-200">
      <div class="flex items-center justify-between border-b border-rose-100 pb-3">
        <h3 class="font-bold text-gray-800 text-base"><i class="fa-solid fa-magnifying-glass text-[#D26986] mr-2"></i> Cari Varian Mochi</h3>
        <button onclick="closeSearchModal()" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-lg"></i></button>
      </div>
      <input type="text" id="search-input" oninput="handleSearch(this.value)" placeholder="Ketik nama mochi atau box..." class="w-full px-4 py-3 rounded-2xl border border-rose-200 focus:outline-none focus:border-[#D26986] text-sm">
      <div id="search-results" class="max-h-60 overflow-y-auto space-y-2">
        <p class="text-xs text-gray-400 text-center py-4">Ketik untuk mencari produk...</p>
      </div>
    </div>
  </div>

  <!-- Login / Register Modal -->
  <div id="login-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center px-4 hidden">
    <div class="bg-white rounded-3xl w-full max-w-md p-6 sm:p-8 shadow-2xl relative space-y-6">
      <button onclick="closeLoginModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-lg"></i></button>
      <div class="text-center">
        <span class="text-2xl font-extrabold text-[#D26986]"><i class="fa-solid fa-cookie-bite mr-2"></i>Ekimochi</span>
        <h3 class="text-xl font-bold text-gray-900 mt-2">Selamat Datang Kembali!</h3>
        <p class="text-xs text-gray-500 mt-1">Masuk untuk kemudahan pemesanan & kumpulkan poin.</p>
      </div>
      <form onsubmit="event.preventDefault(); handleLoginSubmit();" class="space-y-4">
        <div>
          <label class="block text-xs font-bold text-gray-700 mb-1">Email atau Nomor WhatsApp</label>
          <input type="text" placeholder="cth: nama@email.com" class="w-full px-4 py-3 text-xs rounded-xl border border-rose-200 focus:outline-none focus:border-[#D26986]" required>
        </div>
        <div>
          <label class="block text-xs font-bold text-gray-700 mb-1">Kata Sandi</label>
          <input type="password" placeholder="â€¢â€¢â€¢â€¢â€¢â€¢â€¢â€¢" class="w-full px-4 py-3 text-xs rounded-xl border border-rose-200 focus:outline-none focus:border-[#D26986]" required>
        </div>
        <button type="submit" class="w-full bg-[#D26986] hover:bg-[#BD5773] text-white font-bold py-3 rounded-full text-sm shadow-md transition">Masuk Akun</button>
      </form>
    </div>
  </div>

  <!-- Floating Toast Notification -->
  <div id="toast-notification" class="fixed bottom-6 right-6 z-50 bg-gray-900 text-white text-xs px-5 py-3 rounded-2xl shadow-xl transform translate-y-20 opacity-0 transition-all duration-300 flex items-center space-x-2">
    <i class="fa-solid fa-circle-check text-emerald-400 text-sm"></i>
    <span id="toast-message">Berhasil ditambahkan ke keranjang!</span>
  </div>

  <script>
    const navLinks = document.querySelectorAll('.nav-link');

    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            navLinks.forEach(item => item.classList.remove('bg-[#D26986]', 'text-white', 'font-semibold'));
            this.classList.add('bg-[#D26986]', 'text-white', 'font-semibold');
        });
    });
  </script>

  <!-- JavaScript Application Logic -->
  <script>
    function toggleMobileMenu() {
      const menu = document.getElementById('mobile-menu');
      menu.classList.toggle('hidden');
    }

    function openSearchModal() {
      document.getElementById('search-modal').classList.remove('hidden');
      document.getElementById('search-input').focus();
    }

    function closeSearchModal() {
      document.getElementById('search-modal').classList.add('hidden');
    }

    function openLoginModal() {
      document.getElementById('login-modal').classList.remove('hidden');
    }

    function closeLoginModal() {
      document.getElementById('login-modal').classList.add('hidden');
    }

    function showNotification(msg) {
      const toast = document.getElementById('toast-notification');
      document.getElementById('toast-message').innerText = msg;
      toast.classList.remove('translate-y-20', 'opacity-0');
      setTimeout(() => {
        toast.classList.add('translate-y-20', 'opacity-0');
      }, 3000);
    }

    function filterCatalog(category) {
      // Mengubah warna tombol yang diklik
      document.querySelectorAll('.catalog-btn').forEach(btn => {
        btn.classList.remove('bg-[#D26986]', 'text-white', 'shadow-sm');
        btn.classList.add('bg-white', 'text-gray-600', 'border', 'border-rose-100');
      });
      if (event && event.currentTarget) {
        event.currentTarget.classList.remove('bg-white', 'text-gray-600', 'border', 'border-rose-100');
        event.currentTarget.classList.add('bg-[#D26986]', 'text-white', 'shadow-sm');
      }

      // Menampilkan produk (maksimal 6 item per kategori)
      const cards = document.querySelectorAll('#product-grid .product-card');
      let visibleCount = 0;
      
      cards.forEach(card => {
        if ((category === 'all' || card.dataset.category === category) && visibleCount < 6) {
          card.style.display = 'flex';
          visibleCount++;
        } else {
          card.style.display = 'none';
        }
      });
    }

    function handleSearch(query) {
      const resultsContainer = document.getElementById('search-results');
      if (!query.trim()) {
        resultsContainer.innerHTML = `<p class="text-xs text-gray-400 text-center py-4">Ketik untuk mencari produk...</p>`;
        return;
      }

      // Data produk dari backend (aman dari XSS dengan JSON encoding)
      const products = {!! json_encode($products->map(function($product) {
        return [
          'id' => $product->id,
          'name' => $product->name,
          'price' => $product->price,
          'stock' => $product->stock,
          'image' => $product->image_url,
          'category' => optional($product->category)->name ?? 'Uncategorized'
        ];
      })->values()) !!};

      const filtered = products.filter(p => 
        p.name.toLowerCase().includes(query.toLowerCase()) ||
        p.category.toLowerCase().includes(query.toLowerCase())
      );

      if (filtered.length === 0) {
        resultsContainer.innerHTML = `<p class="text-xs text-gray-400 text-center py-4">Produk tidak ditemukan.</p>`;
        return;
      }

      let html = '';
      filtered.slice(0, 8).forEach(item => {
        if (item.stock > 0) {
          html += `
            <div class="flex items-center justify-between p-3 rounded-xl hover:bg-rose-50 transition border border-transparent hover:border-rose-200">
                <a href="/products/${item.id}" class="flex items-center space-x-3 flex-1" onclick="closeSearchModal()">
                    <img src="${item.image}" alt="${item.name}" class="w-10 h-10 rounded-lg object-cover" onerror="this.src='/images/placeholder.png'">
                    <div>
                        <h4 class="font-bold text-xs text-gray-800">${item.name}</h4>
                        <p class="text-[10px] text-[#D26986] font-semibold">Rp ${item.price.toLocaleString('id-ID')}</p>
                        <p class="text-[9px] text-gray-500">Stok: ${item.stock} | ${item.category || 'Uncategorized'}</p>
                    </div>
                </a>
                <form method="POST" action="/cart/add/${item.id}" class="inline">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="text-xs text-[#D26986] font-bold px-3 py-2 rounded-lg hover:bg-rose-100 transition">
                        <i class="fa-solid fa-plus"></i> Tambah
                    </button>
                </form>
            </div>
          `;        } else {
          html += `
            <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 opacity-60">
                <div class="flex items-center space-x-3">
                    <img src="${item.image}" alt="${item.name}" class="w-10 h-10 rounded-lg object-cover grayscale">
                    <div>
                        <h4 class="font-bold text-xs text-gray-500">${item.name}</h4>
                        <p class="text-[10px] text-gray-400 font-semibold">Stok Habis</p>
                    </div>
                </div>
                <span class="text-xs text-gray-400"><i class="fa-solid fa-ban"></i></span>
            </div>
          `;
        }
      });
      
      if (filtered.length > 8) {
        html += `<p class="text-[10px] text-gray-400 text-center pt-2">Dan ${filtered.length - 8} produk lainnya...</p>`;
      }
      
      resultsContainer.innerHTML = html;
    }

    function handleLoginSubmit() {
      closeLoginModal();
      showNotification('Berhasil masuk akun!');
    }
  </script>

  @if(session('success'))
  <script>
    showNotification(@json(session('success')));
  </script>
  @endif
</body>

</html>