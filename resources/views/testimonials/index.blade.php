@extends('layouts.app')

@section('title', 'Testimoni Pelanggan - Ekimochi')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-b from-[#FBE8EE] to-[#FFF9FA] py-14 lg:py-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-3xl mx-auto">
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#2D2D2D] leading-tight mb-4">
        Testimoni <span class="text-[#D26986]">Pelanggan</span>
      </h1>
      <p class="text-gray-600 leading-relaxed">
        Ulasan jujur dari pelanggan yang sudah mencicipi mochi kami.
      </p>
      <div class="inline-flex items-center gap-3 mt-6 bg-white rounded-full px-6 py-3 border border-rose-100 shadow-sm">
        <div class="flex text-amber-400">
          <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
        </div>
        <span class="text-lg font-extrabold text-gray-900">{{ number_format($avgRating, 1, ',', '.') }}</span>
        <span class="text-sm text-gray-500">dari {{ $totalReviews }} ulasan</span>
      </div>
    </div>
  </div>
</section>

<section class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  @if(session('success'))
  <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-lg text-sm text-green-700">{{ session('success') }}</div>
  @endif
  @if(session('error'))
  <div class="mb-6 bg-red-50 border-l-4 border-red-400 p-4 rounded-lg text-sm text-red-700">{{ session('error') }}</div>
  @endif

  <!-- Form kirim ulasan untuk pembeli -->
  @auth
    @if($purchasableProducts->isNotEmpty())
    <div class="mb-12 bg-white rounded-3xl border border-rose-100 shadow-sm p-6 sm:p-8">
      <h2 class="text-lg font-bold text-gray-900 mb-1">Bagikan Pengalaman Anda</h2>
      <p class="text-xs text-gray-500 mb-5">Pilih produk yang sudah Anda beli, lalu beri rating dan ulasan.</p>
      <form method="POST" action="{{ route('testimonials.store') }}" class="space-y-4">
        @csrf
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-2">Produk yang Dibeli</label>
          <select name="product_id" required class="w-full px-4 py-3 rounded-xl border border-rose-200 focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm bg-white">
            @foreach($purchasableProducts as $product)
            <option value="{{ $product->id }}">{{ $product->name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-2">Rating</label>
          <div class="flex space-x-1" x-data="{ rating: 0 }">
            <template x-for="n in 5" :key="n">
              <button type="button" @click="rating = n" class="text-3xl focus:outline-none">
                <i class="fa-solid fa-star" :class="n <= rating ? 'text-amber-400' : 'text-gray-300'"></i>
              </button>
            </template>
            <input type="hidden" name="rating" :value="rating">
          </div>
          @error('rating')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-2">Ulasan Anda</label>
          <textarea name="review" rows="4" required class="w-full px-4 py-3 rounded-xl border border-rose-200 focus:outline-none focus:border-[#D26986] focus:ring-2 focus:ring-[#FBE8EE] text-sm" placeholder="Ceritakan rasa, kemasan, dan pelayanannya..."></textarea>
          @error('review')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="px-6 py-3 bg-[#D26986] hover:bg-[#BD5773] text-white text-sm font-bold rounded-full transition">
          <i class="fa-solid fa-paper-plane mr-2"></i>Kirim Ulasan
        </button>
      </form>
    </div>
    @endif
  @else
  <div class="mb-12 bg-white rounded-3xl border border-rose-100 shadow-sm p-6 text-center">
    <p class="text-sm text-gray-500">
      <i class="fa-solid fa-circle-info mr-1"></i>
      <a href="{{ route('login') }}" class="text-[#D26986] font-semibold hover:underline">Masuk</a> untuk mengirim ulasan produk yang pernah Anda beli.
    </p>
  </div>
  @endauth

  <!-- Daftar testimoni -->
  @forelse($testimonials as $testimonial)
  <div class="bg-white rounded-2xl border border-rose-100 shadow-sm p-6 mb-4">
    <div class="flex items-start justify-between gap-4">
      <div class="flex items-center space-x-3">
        <div class="w-11 h-11 rounded-full bg-[#FBE8EE] text-[#D26986] flex items-center justify-center font-bold text-lg">
          {{ strtoupper(substr($testimonial->user->name, 0, 1)) }}
        </div>
        <div>
          <p class="text-sm font-bold text-gray-900">{{ $testimonial->user->name }}</p>
          <p class="text-xs text-gray-400">{{ $testimonial->created_at->format('d M Y, H:i') }}</p>
        </div>
      </div>
      <div class="flex text-amber-400 text-sm">
        @for($i = 1; $i <= 5; $i++)
          <i class="fa-solid fa-star {{ $i <= $testimonial->rating ? '' : 'text-gray-300' }}"></i>
        @endfor
      </div>
    </div>
    <div class="mt-3 flex items-center gap-2">
      <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-[#FBE8EE] text-[#D26986] text-[11px] font-semibold">
        <i class="fa-solid fa-tag mr-1"></i>{{ $testimonial->product->name }}
      </span>
    </div>
    <p class="text-sm text-gray-600 leading-relaxed mt-3">{{ $testimonial->review }}</p>
  </div>
  @empty
  <div class="bg-white rounded-2xl border border-dashed border-rose-200 p-12 text-center">
    <p class="text-4xl mb-2">💬</p>
    <p class="text-sm text-gray-500">Belum ada testimoni. Jadilah yang pertama!</p>
  </div>
  @endforelse

  <div class="mt-8">
    {{ $testimonials->links() }}
  </div>
</section>
@endsection
