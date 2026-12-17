<section class="mt-16">
  <div class="flex items-center justify-between flex-wrap gap-2 mb-6">
    <h2 class="text-2xl font-extrabold text-gray-900">Ulasan Pelanggan</h2>
    @if($product->testimonials_count > 0)
      <p class="text-sm font-semibold text-[#D26986]">
        ★ {{ number_format($product->testimonials_avg_rating, 1) }} / 5 ({{ $product->testimonials_count }} ulasan)
      </p>
    @endif
  </div>

  @if(session('success'))
    <div class="bg-green-50 text-green-700 p-3 rounded-xl mb-4">{{ session('success') }}</div>
  @endif

  @auth
    @if($canReview)
      <form method="POST" action="{{ route('catalog.testimonial.store', $product) }}" class="bg-white p-6 rounded-2xl border border-rose-100 mb-6 space-y-3">
        @csrf
        <label class="block font-semibold">Beri penilaian</label>
        <select name="rating" class="w-full border rounded-lg p-2" required>
          @for($i = 5; $i >= 1; $i--)
            <option value="{{ $i }}">{{ $i }} bintang</option>
          @endfor
        </select>
        <textarea name="comment" rows="3" maxlength="1000" class="w-full border rounded-xl p-3" placeholder="Ceritakan pengalamanmu (opsional)"></textarea>
        <button type="submit" class="bg-[#D26986] text-white px-5 py-2 rounded-full font-semibold">Kirim Ulasan</button>
      </form>
    @else
      <p class="text-sm text-gray-500 mb-6">Hanya pembeli yang sudah menerima produk ini yang bisa memberi ulasan.</p>
    @endif
  @endauth

  <div class="space-y-4">
    @forelse($product->testimonials as $t)
      <div class="bg-white p-5 rounded-2xl border border-rose-100">
        <p class="font-semibold">{{ $t->user->name }} <span class="text-[#D26986]">{{ str_repeat('★', $t->rating) }}</span></p>
        @if($t->comment)<p class="text-sm text-gray-600 mt-1">{{ $t->comment }}</p>@endif
      </div>
    @empty
      <p class="text-sm text-gray-500">Belum ada ulasan.</p>
    @endforelse
  </div>
</section>