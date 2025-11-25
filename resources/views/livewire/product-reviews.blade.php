<div class="bg-white shadow-lg rounded-lg border border-black/30 p-8">
    <h2 class="text-xl font-medium text-black mb-6">Product Reviews</h2>

    <!-- Rating Summary -->
    <div class="flex items-baseline gap-1 mb-6">
        <span class="text-[32px] font-bold text-black">{{ number_format($averageRating, 1) }}</span>
        <span class="text-[#AAAAAA] text-[15px] font-medium">/ 5.0</span>
        <span class="text-[#888888] text-sm ml-4">({{ $totalReviews }} {{ $totalReviews === 1 ? 'review' : 'reviews' }})</span>
    </div>

    <!-- Filter Buttons -->
    <div class="flex flex-wrap items-center gap-3 mb-8">
        <button
            wire:click="clearFilters"
            class="px-4 py-1.5 rounded-sm transition-colors {{ is_null($selectedRating) && $filterType === 'all' ? 'bg-[#078080] text-white' : 'bg-transparent border border-black text-black hover:bg-gray-50' }}">
            <span class="text-[13px] font-medium">ALL ({{ $totalReviews }})</span>
        </button>

        @for ($i = 5; $i >= 1; $i--)
            <button
                wire:click="filterByRating({{ $i }})"
                class="px-4 py-1.5 rounded-sm transition-colors {{ $selectedRating === $i ? 'bg-[#078080] text-white' : 'bg-transparent border border-black text-black hover:bg-gray-50' }}">
                <span class="text-[13px] font-medium">{{ $i }} STAR{{ $i > 1 ? 'S' : '' }} ({{ $ratingCounts[$i] }})</span>
            </button>
        @endfor

        <div class="h-6 w-px bg-black mx-1"></div>

        <button
            wire:click="filterByType('photo')"
            class="px-4 py-1.5 rounded-sm transition-colors {{ $filterType === 'photo' ? 'bg-[#078080] text-white' : 'bg-transparent border border-black text-black hover:bg-gray-50' }}">
            <span class="text-[13px] font-medium">PHOTO</span>
        </button>
    </div>

    <!-- Review Items -->
    @if($reviews->count() > 0)
        <div class="space-y-8">
            @foreach($reviews as $review)
                <div class="{{ !$loop->last ? 'pb-8 border-b border-[#DDDDDD]' : '' }}">
                    <div class="flex items-start gap-4">
                        <img class="w-[45px] h-[45px] rounded-full object-cover flex-shrink-0"
                             src="https://ui-avatars.com/api/?name={{ urlencode($review->pembeli->akun->name ?? 'User') }}&background=078080&color=fff"
                             alt="{{ $review->pembeli->akun->name ?? 'User' }}" />

                        <div class="flex-1">
                            <div class="flex items-center gap-4 mb-1 flex-wrap">
                                <h3 class="text-[15px] font-medium text-black">{{ $review->pembeli->akun->name ?? 'Anonymous' }}</h3>
                                <div class="h-4 w-px bg-[#DDDDDD]"></div>

                                <!-- Star Rating -->
                                <div class="flex items-center gap-1">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                    <span class="text-[#888888] text-[10px] font-medium ml-1">({{ number_format($review->rating, 1) }})</span>
                                </div>

                                <div class="h-4 w-px bg-[#DDDDDD]"></div>
                                <span class="text-[#888888] text-[10px] font-medium">{{ $review->created_at->format('d F Y') }}</span>
                            </div>

                            @if($review->deskripsi)
                                <div class="text-black text-[11px] font-medium leading-[15px] mt-4">
                                    {{ $review->deskripsi }}
                                </div>
                            @endif

                            @if($review->foto_review && count($review->foto_review) > 0)
                                <div class="flex gap-4 mt-4 flex-wrap">
                                    @foreach($review->foto_review as $photo)
                                        <img class="w-[141px] h-[141px] object-cover rounded cursor-pointer hover:opacity-90 transition-opacity"
                                             src="{{ asset('storage/' . $photo) }}"
                                             alt="Review photo"
                                             onclick="window.open('{{ asset('storage/' . $photo) }}', '_blank')" />
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $reviews->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <p class="text-[#888888] text-sm">
                @if($selectedRating || $filterType !== 'all')
                    Tidak ada review yang sesuai dengan filter.
                @else
                    Belum ada review untuk produk ini.
                @endif
            </p>
        </div>
    @endif
</div>
