<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', \App\Models\Setting::get('store_name', 'Ekimochi'))</title>
  <link rel="icon" type="image/png" href="{{ \App\Models\Setting::get('favicon_path') ? asset('storage/' . \App\Models\Setting::get('favicon_path')) : asset('images/homepage/logo perusahaan.png') }}">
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
            }
          },
          fontFamily: {
            sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
          }
        }
      }
    }
  </script>
</head>

<body class="bg-[#FFF9FA] text-[#2D2D2D] antialiased">

  <!-- Navbar -->
  <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-rose-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
      <!-- Logo -->
      <div class="flex items-center space-x-8">
        <a href="{{ route('home') }}" class="flex items-center space-x-2">
          <img src="{{ \App\Models\Setting::get('logo_path') ? asset('storage/' . \App\Models\Setting::get('logo_path')) : asset('images/homepage/logo perusahaan.png') }}" alt="{{ \App\Models\Setting::get('store_name', 'Ekimochi') }}" class="w-[130px] sm:w-[200px]">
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
      <div class="flex items-center space-x-4">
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
        <!-- Notification Bell -->
        <a href="{{ route('notification.index') }}" title="Notifikasi"
           class="relative p-2 text-gray-600 hover:text-[#D26986] transition rounded-full hover:bg-rose-50 {{ request()->routeIs('notification.*') ? 'text-[#D26986] bg-rose-50' : '' }}">
          <i class="fa-regular fa-bell text-lg"></i>
          @if(($unreadNotifications = Auth::user()->unreadNotifications()->count()) > 0)
          <span class="absolute top-0 right-0 bg-[#D26986] text-white text-xs min-w-5 h-5 px-1 flex items-center justify-center rounded-full font-bold">
            {{ $unreadNotifications > 9 ? '9+' : $unreadNotifications }}
          </span>
          @endif
        </a>
        <!-- Profile Dropdown (Authenticated) -->
        <div class="relative" x-data="{ open: false }">
          <button @click="open = !open" class="flex items-center space-x-2 bg-[#D26986] hover:bg-[#BD5773] text-white px-4 py-2.5 rounded-full font-semibold text-sm shadow-md transition">
            <div class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center text-xs font-bold">
              {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <span class="hidden sm:inline">{{ Str::limit(Auth::user()->name, 15) }}</span>
            <i class="fa-solid fa-chevron-down text-xs"></i>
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
            <a href="{{ route('notification.index') }}" class="flex items-center space-x-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-rose-50 transition">
              <i class="fa-solid fa-bell w-5"></i>
              <span>Preferensi Notifikasi</span>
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
      <a href="/" class="block text-gray-700 font-medium hover:text-[#D26986]">Beranda</a>
      <a href="{{ route('catalog.index') }}" class="block text-gray-700 font-medium hover:text-[#D26986]">Katalog</a>
      <a href="{{ route('packages.index') }}" class="block text-gray-700 font-medium hover:text-[#D26986]">Paket Box</a>
      <a href="{{ route('about') }}" class="block text-gray-700 font-medium hover:text-[#D26986]">Tentang Kami</a>
      <a href="{{ route('outlets.index') }}" class="block text-gray-700 font-medium hover:text-[#D26986]">Outlet</a>
      <a href="{{ route('blog') }}" class="block text-gray-700 font-medium hover:text-[#D26986]">Blog</a>
      <a href="{{ route('faq') }}" class="block text-gray-700 font-medium hover:text-[#D26986]">FAQ</a>
      @auth
      <a href="{{ route('profile.show') }}" class="block text-gray-700 font-medium hover:text-[#D26986]">Profil Saya</a>
      <a href="{{ route('notification.index') }}" class="block text-gray-700 font-medium hover:text-[#D26986]">Preferensi Notifikasi</a>
      <a href="{{ route('wishlist.index') }}" class="block text-gray-700 font-medium hover:text-[#D26986]"><i class="fa-regular fa-heart mr-2"></i>Wishlist</a>
      @endauth
      @guest
      <a href="{{ route('login') }}" class="block w-full bg-[#D26986] text-white py-2 rounded-full font-semibold mt-2 text-center">Login / Register</a>
      @endguest
    </div>
  </header>

  <!-- Main Content -->
  <main>
    @yield('content')
  </main>

  <!-- Search Modal (Global) -->
  <div id="search-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-start justify-center pt-20 px-4 hidden">
    <div class="bg-white rounded-3xl w-full max-w-xl p-6 shadow-2xl space-y-4 animate-in fade-in zoom-in duration-200">
      <div class="flex items-center justify-between border-b border-rose-100 pb-3">
        <h3 class="font-bold text-gray-800 text-base"><i class="fa-solid fa-magnifying-glass text-[#D26986] mr-2"></i> Cari Varian Mochi</h3>
        <button onclick="closeSearchModal()" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-lg"></i></button>
      </div>
      <input type="text" id="search-input" oninput="handleSearch(this.value)" placeholder="Ketik nama mochi atau kategori..." class="w-full px-4 py-3 rounded-2xl border border-rose-200 focus:outline-none focus:border-[#D26986] text-sm">
      <div id="search-results" class="max-h-96 overflow-y-auto space-y-2">
        <p class="text-xs text-gray-400 text-center py-4">Ketik untuk mencari produk...</p>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer id="outlet" class="bg-white border-t border-rose-100 pt-16 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8 pb-12 border-b border-rose-100">
        <!-- Col 1 -->
        <div class="space-y-4">
          <img src="{{ \App\Models\Setting::get('logo_path') ? asset('storage/' . \App\Models\Setting::get('logo_path')) : asset('images/homepage/logo perusahaan.png') }}" alt="{{ \App\Models\Setting::get('store_name', 'Ekimochi') }}" class="w-[130px] sm:w-[200px]">
          <p class="text-gray-500 text-xs leading-relaxed">{{ \App\Models\Setting::get('store_tagline', 'Mochi lembut premium dengan isian buah segar dan lelehan cokelat pilihan.') }}</p>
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
            <li><span class="font-semibold text-gray-800">Alamat:</span> {{ \App\Models\Setting::get('contact_address', 'Senayan City Lt. LG, Jakarta Selatan') }}</li>
            <li><span class="font-semibold text-gray-800">Telepon:</span> {{ \App\Models\Setting::get('contact_phone', '+62 812-3456-7890') }}</li>
            <li><span class="font-semibold text-gray-800">Email:</span> {{ \App\Models\Setting::get('contact_email', 'halo@ekimochi.id') }}</li>
            <li><span class="font-semibold text-gray-800">Jam Operasional:</span> 10.00 - 21.00 WIB</li>
          </ul>
        </div>

        <!-- Col 4 -->
        <div>
          <h4 class="font-bold text-gray-900 text-sm mb-4">Newsletter Promo</h4>
          <p class="text-xs text-gray-500 mb-3">Dapatkan info produk baru dan promo menarik langsung ke emailmu.</p>
          <form class="space-y-2">
            <input type="email" placeholder="Alamat emailmu..." class="w-full px-4 py-2 text-xs rounded-full border border-rose-200 focus:outline-none focus:border-[#D26986]" required>
            <button type="submit" class="w-full bg-[#D26986] text-white text-xs font-bold py-2 rounded-full hover:bg-[#BD5773] transition">Berlangganan</button>
          </form>
        </div>
      </div>

      <div class="flex flex-col sm:flex-row items-center justify-between pt-8 text-xs text-gray-500">
        <p>&copy; 2026 {{ \App\Models\Setting::get('store_name', 'Ekimochi') }} Indonesia. All rights reserved.</p>
        <div class="flex space-x-6 mt-4 sm:mt-0">
          <a href="{{ route('privacy') }}" class="hover:text-[#D26986]">Kebijakan Privasi</a>
          <a href="{{ route('terms') }}" class="hover:text-[#D26986]">Syarat & Ketentuan</a>
          <a href="{{ route('blog') }}" class="hover:text-[#D26986]">Blog</a>
          <a href="{{ route('contact') }}" class="hover:text-[#D26986]">Kontak</a>
          <a href="{{ route('faq') }}" class="hover:text-[#D26986]">FAQ</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Global Search JavaScript -->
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
      document.getElementById('search-input').value = '';
      document.getElementById('search-results').innerHTML = '<p class="text-xs text-gray-400 text-center py-4">Ketik untuk mencari produk...</p>';
    }

    function handleSearch(query) {
      const resultsContainer = document.getElementById('search-results');
      if (!query.trim()) {
        resultsContainer.innerHTML = `<p class="text-xs text-gray-400 text-center py-4">Ketik untuk mencari produk...</p>`;
        return;
      }

      // Data produk dari backend (aman dari XSS dengan JSON encoding)
      const products = @json($searchProducts ?? []);

      const filtered = products.filter(p => 
        p.name.toLowerCase().includes(query.toLowerCase()) ||
        (p.category && p.category.toLowerCase().includes(query.toLowerCase()))
      );

      if (filtered.length === 0) {
        resultsContainer.innerHTML = `<p class="text-xs text-gray-400 text-center py-4">Produk tidak ditemukan.</p>`;
        return;
      }

      let html = '';
      filtered.slice(0, 8).forEach(item => {
        const productUrl = `/products/${item.id}`;
        const addToCartUrl = `/cart/add/${item.id}`;
        
        if (item.stock > 0) {
          html += `
            <div class="flex items-center justify-between p-3 rounded-xl hover:bg-rose-50 transition border border-transparent hover:border-rose-200">
                <a href="${productUrl}" class="flex items-center space-x-3 flex-1" onclick="closeSearchModal()">
                    <img src="${item.image}" alt="${item.name}" class="w-10 h-10 rounded-lg object-cover" onerror="this.src='/images/placeholder.png'">
                    <div>
                        <h4 class="font-bold text-xs text-gray-800">${item.name}</h4>
                        <p class="text-[10px] text-[#D26986] font-semibold">Rp ${item.price.toLocaleString('id-ID')}</p>
                        <p class="text-[9px] text-gray-500">Stok: ${item.stock} | ${item.category || 'Uncategorized'}</p>
                    </div>
                </a>
                <form method="POST" action="${addToCartUrl}" class="inline">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="text-xs text-[#D26986] font-bold px-3 py-2 rounded-lg hover:bg-rose-100 transition">
                        <i class="fa-solid fa-plus"></i> Tambah
                    </button>
                </form>
            </div>
          `;
        } else {
          html += `
            <a href="${productUrl}" onclick="closeSearchModal()" class="flex items-center justify-between p-3 rounded-xl bg-gray-50 opacity-60 hover:opacity-80 transition">
                <div class="flex items-center space-x-3">
                    <img src="${item.image}" alt="${item.name}" class="w-10 h-10 rounded-lg object-cover grayscale">
                    <div>
                        <h4 class="font-bold text-xs text-gray-500">${item.name}</h4>
                        <p class="text-[10px] text-gray-400 font-semibold">Stok Habis</p>
                    </div>
                </div>
                <span class="text-xs text-gray-400"><i class="fa-solid fa-ban"></i></span>
            </a>
          `;
        }
      });
      
      if (filtered.length > 8) {
        html += `<p class="text-[10px] text-gray-400 text-center pt-2">Dan ${filtered.length - 8} produk lainnya...</p>`;
      }
      
      resultsContainer.innerHTML = html;
    }

    // Close modal when clicking outside
    document.addEventListener('click', function(event) {
      const modal = document.getElementById('search-modal');
      if (event.target === modal) {
        closeSearchModal();
      }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(event) {
      if (event.key === 'Escape') {
        closeSearchModal();
      }
    });
  </script>
<!-- Gambar apa pun yang gagal dimuat (file hilang di storage/upload) diganti placeholder -->
  <script>
    document.addEventListener('error', function (e) {
      var img = e.target;
      if (img.tagName === 'IMG' && !img.dataset.fallbackApplied) {
        img.dataset.fallbackApplied = '1';
        img.src = '{{ asset('images/placeholder.png') }}';
      }
    }, true);
  </script>

</body>
</html>
