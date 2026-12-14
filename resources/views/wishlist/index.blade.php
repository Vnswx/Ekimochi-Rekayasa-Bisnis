@extends('layouts.app')

@section('title', 'Wishlist Saya - Ekimochi')

@section('content')
<section class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <nav class="text-xs text-gray-500 mb-6">
    <a href="{{ route('home') }}" class="hover:text-[#D26986] transition">Beranda</a>
    <span class="mx-2">/</span>
    <span class="text-gray-900 font-semibold">Wishlist Saya</span>
  </nav>

  <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-6">
    <i class="fa-solid fa-heart text-[#D26986] mr-2"></i>Wishlist Saya
    <span class="text-base font-semibold text-gray-400">({{ $wishlists->count() }} produk)</span>
  </h1>

  @if(session('success'))
  <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-lg text-sm text-green-700">{{ session('success') }}</div>
  @endif

  @if($wishlists->isEmpty())
  <div class="bg-white rounded-3xl border border-dashed border-rose-200 p-16 text-center">
    <p class="text-5xl mb-4">🤍</p>
    <p class="text-gray-600 font-semibold mb-1">Wishlist Anda masih kosong</p>
    <p class="text-sm text-gray-400 mb-6">Simpan produk favorit untuk dibeli nanti.</p>
    <a href="{{ route('catalog.index') }}" class="inline-block px-6 py-3 bg-[#D26986] hover:bg-[#BD5773] text-white text-sm font-bold rounded-full transition">
      <i class="fa-solid fa-store mr-2"></i>Jelajahi Katalog
    </a>
  </div>
  @else
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
    @foreach($wishlists as $wishlist)
    @php $product = $wishlist->product; @endphp
    <div class="bg-white rounded-2xl border border-rose-100 shadow-sm overflow-hidden hover:shadow-xl transition-all duration-300">
      <a href="{{ route('catalog.show', $product) }}">
        <div class="aspect-square bg-gradient-to-br from-[#FBE8EE] to-white overflow-hidden">
          @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
          @else
            <div class="w-full h-full flex items-center justify-center text-6xl">🍡</div>
          @endif
        </div>
      </a>
      <div class="p-4 space-y-3">
        <div>
          <a href="{{ route('catalog.show', $product) }}" class="text-sm font-bold text-gray-900 line-clamp-2 hover:text-[#D26986] transition">{{ $product->name }}</a>
          <p class="text-xs text-gray-400 mt-0.5">{{ optional($product->category)->name }}</p>
        </div>
        <div class="flex items-center justify-between">
          <span class="text-lg font-extrabold text-[#D26986]">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
          @if($product->stock > 0)
            <span class="text-[10px] font-semibold text-green-600 bg-green-50 px-2 py-1 rounded-full">Tersedia</span>
          @else
            <span class="text-[10px] font-semibold text-red-600 bg-red-50 px-2 py-1 rounded-full">Habis</span>
          @endif
        </div>
        <div class="flex gap-2">
          @if($product->stock > 0)
          <form method="POST" action="{{ route('wishlist.moveToCart', $product) }}" class="flex-1">
            @csrf
            <button type="submit" class="w-full px-3 py-2.5 bg-[#D26986] hover:bg-[#BD5773] text-white text-xs font-bold rounded-xl transition">
              <i class="fa-solid fa-cart-plus mr-1"></i>Ke Keranjang
            </button>
          </form>
          @endif
          <form method="POST" action="{{ route('wishlist.destroy', $product) }}">
            @csrf
            @method('DELETE')
            <button type="submit" title="Hapus dari wishlist" class="px-3 py-2.5 bg-gray-100 hover:bg-red-50 text-gray-500 hover:text-red-500 text-xs rounded-xl transition">
              <i class="fa-solid fa-trash"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
    @endforeach
  </div>
  @endif
</section>
@endsection
