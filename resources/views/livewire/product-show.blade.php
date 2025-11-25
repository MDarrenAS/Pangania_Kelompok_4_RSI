<div class="bg-white shadow-lg rounded-lg border border-black/30 p-8">
    @if (session()->has('success'))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-init="setTimeout(() => show = false, 3000)"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-init="setTimeout(() => show = false, 5000)"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Left Side: Images -->
        <div class="space-y-4">
            <!-- Main Product Image -->
            <div class="relative">
                <img class="w-full h-[380px] object-cover rounded-lg shadow-md"
                     src="{{ $product->foto_produk ? asset('storage/' . $product->foto_produk) : 'https://placehold.co/569x379' }}"
                     alt="{{ $product->nama_produk }}" />
            </div>

            <!-- Thumbnail Images -->
            <div class="relative flex gap-3">
                <button class="absolute -left-4 top-1/2 -translate-y-1/2 p-3 bg-[#FA8232] rounded-full border-2 border-white cursor-pointer hover:bg-[#e6752d] transition-colors z-10">
                    <svg class="w-3 h-3" fill="none" stroke="white" stroke-width="2" viewBox="0 0 8 14">
                        <path d="M7 1L1 7l6 6"/>
                    </svg>
                </button>

                <img class="w-[125px] h-[125px] rounded-lg object-cover" src="{{ $product->foto_produk ? asset('storage/' . $product->foto_produk) : 'https://placehold.co/125x125' }}" />
                <img class="w-[125px] h-[125px] rounded-lg object-cover" src="https://placehold.co/125x125" />
                <img class="w-[125px] h-[125px] rounded-lg object-cover" src="https://placehold.co/125x125" />
                <img class="w-[125px] h-[125px] rounded-lg object-cover" src="https://placehold.co/125x125" />

                <button class="absolute -right-4 top-1/2 -translate-y-1/2 p-3 bg-[#FA8232] rounded-full border-2 border-white cursor-pointer hover:bg-[#e6752d] transition-colors z-10">
                    <svg class="w-3 h-3" fill="none" stroke="white" stroke-width="2" viewBox="0 0 8 14">
                        <path d="M1 1l6 6-6 6"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Right Side: Product Info -->
        <div class="space-y-6">
            <!-- Popular Badge & Product Name -->
            <div>
                <div class="inline-block bg-[#FF0B0B] px-4 py-1.5 mb-3">
                    <span class="text-white text-[15px] font-medium">Popular</span>
                </div>
                <h1 class="text-2xl font-medium text-black">{{ $product->nama_produk }}</h1>
            </div>

            <!-- Rating and Reviews -->
            <div class="flex items-center gap-3">
                <span class="text-base font-medium text-black underline">{{ number_format($product->reviews->avg('rating') ?? 4.98, 2) }}</span>
                <span class="text-base font-medium text-black underline">{{ $product->reviews_count ?? $product->reviews->count() }}</span>
                <span class="text-[#555555] text-[11px] font-medium">Reviews</span>
            </div>

            <!-- Price Box -->
            <div class="bg-[#EEEEEE] rounded-lg p-5">
                <div class="flex items-baseline">
                    <span class="text-[#078080] text-2xl font-medium">Rp</span>
                    <span class="text-[#078080] text-5xl font-medium ml-2">{{ number_format($product->harga, 0, ',', '.') }}</span>
                    <span class="text-[#078080] text-2xl font-medium ml-2">/ {{ $product->satuan }}</span>
                </div>
            </div>

            <!-- Voucher Section -->
            <div>
                <div class="text-black text-[13px] font-medium mb-2">Available Vouchers</div>
                <div class="flex flex-wrap gap-3">
                    <div class="bg-[#078080] px-4 py-2">
                        <span class="text-white text-[15px] font-medium">DISKON 15%</span>
                    </div>
                    <div class="bg-[#078080] px-4 py-2">
                        <span class="text-white text-[15px] font-medium">DISKON 20%</span>
                    </div>
                    <div class="bg-[#F45D48] rounded px-4 py-2">
                        <span class="text-white text-xs font-medium">More Discounts ></span>
                    </div>
                </div>
            </div>

            <!-- Stock Section -->
            <div class="flex items-center gap-4">
                <span class="text-black text-[13px] font-medium">Stock</span>
                <div class="border rounded-sm px-4 py-1.5 {{ $product->stok > 0 ? 'border-black' : 'border-red-500 bg-red-50' }}">
                    @if($product->stok > 0)
                        <span class="text-black text-[13px] font-medium">{{ $product->stok }}</span>
                    @else
                        <span class="text-red-600 text-[13px] font-semibold">Out of Stock</span>
                    @endif
                </div>
            </div>

            <!-- Category Section -->
            <div class="flex items-center gap-4">
                <span class="text-black text-[13px] font-medium">Category</span>
                <div class="border border-black rounded-sm px-4 py-1.5">
                    <span class="text-black text-[13px] font-medium">{{ $product->kategori->nama_kategori ?? 'N/A' }}</span>
                </div>
            </div>

            <!-- Seller Section -->
            <div class="flex items-center gap-4">
                <span class="text-black text-[13px] font-medium">Seller</span>
                <div class="flex items-center gap-2">
                    <span class="text-black text-[13px] font-medium">{{ $product->penjual->nama_usaha ?? 'Unknown Seller' }}</span>
                </div>
            </div>

            <!-- Quantity Selector -->
            @if($product->stok > 0)
                <div class="flex items-center gap-4">
                    <span class="text-black text-[13px] font-medium">Quantity</span>
                    <div class="flex items-center border border-black rounded-sm">
                        <button wire:click="decrementQuantity" class="px-4 py-1.5 hover:bg-gray-100 transition-colors">
                            <span class="text-black text-[13px] font-semibold">-</span>
                        </button>
                        <div class="px-4 py-1.5 border-x border-black">
                            <span class="text-black text-[13px] font-medium">{{ $quantity }}</span>
                        </div>
                        <button wire:click="incrementQuantity" class="px-4 py-1.5 hover:bg-gray-100 transition-colors">
                            <span class="text-black text-[13px] font-semibold">+</span>
                        </button>
                    </div>
                </div>
            @endif

            <!-- Action Buttons -->
            <div class="flex gap-2.5">
                @if($product->stok > 0)
                    <button wire:click="addToCart" class="flex-1 px-6 py-2.5 border border-[#078080] rounded-sm hover:bg-[#078080]/5 transition-colors">
                        <span class="text-[#078080] text-[13px] font-semibold">Add to Cart</span>
                    </button>
                    <button wire:click="buyNow" class="flex-1 px-6 py-2.5 bg-[#078080] rounded-sm hover:bg-[#078080]/90 transition-colors">
                        <span class="text-white text-[13px] font-semibold">Buy Now</span>
                    </button>
                @else
                    <button disabled class="flex-1 px-6 py-2.5 bg-gray-300 rounded-sm cursor-not-allowed">
                        <span class="text-gray-600 text-[13px] font-semibold">Out of Stock</span>
                    </button>
                @endif
            </div>

        </div>
    </div>

    <!-- Product Description Section -->

        <h2 class="text-xl font-semibold text-black mb-4">Product Description</h2>
        <div class="bg-[#F8F5F2] rounded-lg p-6">
            <p class="text-[#555555] text-[15px] leading-relaxed whitespace-pre-line">{{ $product->deskripsi_produk ?? 'No description available for this product.' }}</p>
        </div>

</div>
