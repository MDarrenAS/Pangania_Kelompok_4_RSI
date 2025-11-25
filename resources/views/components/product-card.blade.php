@props(['product', 'height' => 'h-full'])

<a href="{{ route('product.show', $product->id_produk) }}" class="group block bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 {{ $height }}">
    <div class="relative overflow-hidden h-full">
        <!-- Product Image -->
        <img
            src="{{ $product->foto_produk ? asset('storage/' . $product->foto_produk) : asset('images/placeholder-product.jpg') }}"
            alt="{{ $product->nama_produk }}"
            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
        >

        <!-- Favorite Heart Icon -->
        <button
            type="button"
            class="absolute top-3 right-3 w-9 h-9 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-white transition-colors z-10"
            onclick="event.preventDefault(); toggleFavorite({{ $product->id_produk }})"
        >
            <svg class="w-5 h-5 text-gray-600 hover:text-red-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
        </button>

        <!-- Dark Gradient Overlay on Hover -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

        <!-- Product Info - Overlay on Image -->
        <div class="absolute bottom-0 left-0 right-0 p-4 pb-6 text-white">
            <!-- Price & Name - Slide Up on Hover -->
            <div class="transition-all duration-300 group-hover:-translate-y-4">
                <!-- Price -->
                <p class="text-2xl font-bold mb-2 drop-shadow-lg" style="font-family: Poppins;">
                    Rp {{ number_format($product->harga, 0, ',', '.') }}<span class="text-sm font-normal">/{{ $product->satuan ?? 'kg' }}</span>
                </p>

                <h3 class="text-lg font-semibold mb-2 line-clamp-1 drop-shadow-lg" style="font-family: Poppins;">
                    {{ $product->nama_produk }}
                </h3>
            </div>

            <!-- Seller Info & Rating - Fade Out on Hover -->
            <div class="transition-opacity duration-300 group-hover:opacity-0">
                <!-- Seller Info -->
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-5 h-5 bg-white/30 backdrop-blur-sm rounded-full flex-shrink-0"></div>
                    <p class="text-sm line-clamp-1 drop-shadow-lg">
                        {{ $product->penjual->nama_usaha ?? 'Unknown Seller' }}
                    </p>
                </div>

                <!-- Rating -->
                <div class="flex items-center gap-2">
                <div class="flex items-center">
                    @php
                        $rating = $product->reviews_avg_rating ?? $product->reviews->avg('rating') ?? 0;
                        $fullStars = floor($rating);
                        $hasHalfStar = ($rating - $fullStars) >= 0.5;
                    @endphp

                    @for($i = 0; $i < 5; $i++)
                        @if($i < $fullStars)
                            <!-- Full Star -->
                            <svg class="w-4 h-4 text-yellow-400 fill-current drop-shadow" viewBox="0 0 20 20">
                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                            </svg>
                        @elseif($i === $fullStars && $hasHalfStar)
                            <!-- Half Star -->
                            <svg class="w-4 h-4 text-yellow-400 drop-shadow" viewBox="0 0 20 20">
                                <defs>
                                    <linearGradient id="half-star-{{ $product->id_produk }}-{{ $i }}">
                                        <stop offset="50%" stop-color="currentColor" stop-opacity="1"/>
                                        <stop offset="50%" stop-color="currentColor" stop-opacity="0.2"/>
                                    </linearGradient>
                                </defs>
                                <path fill="url(#half-star-{{ $product->id_produk }}-{{ $i }})" d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                            </svg>
                        @else
                            <!-- Empty Star -->
                            <svg class="w-4 h-4 text-gray-300 fill-current drop-shadow" viewBox="0 0 20 20">
                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                            </svg>
                        @endif
                    @endfor
                </div>
                <span class="text-sm drop-shadow-lg">
                    {{ number_format($rating, 1) }}
                </span>
            </div>
            </div> <!-- End Seller & Rating fade out div -->
        </div>

        <!-- Add Button (hidden by default, visible on hover) -->
        <button
            type="button"
            onclick="event.preventDefault(); event.stopPropagation(); addToCart('{{ $product->id_produk }}')"
            class="absolute bottom-4 left-4 right-4 bg-white text-gray-900 font-semibold py-3 rounded-2xl opacity-0 group-hover:opacity-100 translate-y-4 group-hover:translate-y-0 transition-all duration-300 hover:bg-gray-100 z-10"
            style="font-family: Poppins;"
        >
            Add to Cart
        </button>
    </div>
</a>

