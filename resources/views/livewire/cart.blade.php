<div>
    <div class="w-full min-h-screen bg-[#F8F5F2] font-['Poppins'] py-10">
        <div class="max-w-[1240px] mx-auto px-4">

            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-[32px] font-semibold text-black">Shopping Cart</h1>
            </div>

            @if($cartItems->isEmpty())
                <!-- Empty Cart -->
                <div class="bg-white rounded-lg p-24 text-center">
                    <div class="mb-6">
                        <svg class="w-32 h-32 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <p class="text-gray-600 text-lg mb-8">Let's fill your cart with quality products!</p>
                    <a href="{{ route('home') }}" class="inline-block px-8 py-3 bg-[#078080] text-white text-base font-medium rounded-lg hover:bg-[#066666] transition-colors">
                        Start Shopping
                    </a>
                </div>
            @else
                <!-- Search Bar -->
                <div class="mb-6 flex justify-end">
                    <div class="w-full max-w-3xl flex items-center gap-4 rounded-[35px] bg-[#D9D9D9] px-4 py-1.5">
                        <svg class="w-5 h-5 text-black/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <input
                            type="text"
                            wire:model.live="search"
                            placeholder="Search your product"
                            class="flex-1 bg-transparent text-[16px] font-medium text-black placeholder:text-black/50 focus:outline-none">
                        <button class="rounded-[20px] bg-[#078080] px-6 py-1.5 text-[16px] font-medium text-white">
                            Search
                        </button>
                    </div>
                </div>

                <!-- Table Header -->
                <div class="bg-white rounded-lg px-8 py-4 mb-4 flex justify-between items-center">
                    <div class="flex items-center gap-4">
                        <label class="cursor-pointer opacity-0 pointer-events-none">
                            <img src="{{ asset('images/UncheckedCart (1).png') }}" class="w-6 h-6" alt="Unchecked">
                        </label>
                        <div style="width: 100px;"></div>
                        <div class="w-48">
                            <span class="text-base font-normal text-black">Produk</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-24">
                        <span class="text-base font-normal text-black w-32 text-center">Unit Price</span>
                        <span class="text-base font-normal text-black text-center" style="width: 140px;">Quantity</span>
                        <span class="text-base font-normal text-black w-32 text-center">Total Price</span>
                        <span class="text-base font-normal text-black text-center" style="width: 60px;">Action</span>
                    </div>
                </div>

                <!-- Cart Items by Seller -->
                @foreach($cartItems as $sellerId => $items)
                    @php
                        $seller = $items->first()->produk->penjual;
                        $allSellerItemsSelected = $items->every(fn($item) => $item->is_selected);
                    @endphp

                    <div class="bg-white rounded-lg mb-4">
                        <!-- Seller Header -->
                        <div class="px-8 py-4 border-b border-gray-200">
                            <div class="flex items-center gap-5">
                                <label class="cursor-pointer" wire:click="toggleSellerItems({{ $sellerId }})">
                                    @if($allSellerItemsSelected)
                                        <img src="{{ asset('images/CheckedCart.png') }}" class="w-6 h-6" alt="Checked">
                                    @else
                                        <img src="{{ asset('images/UncheckedCart (1).png') }}" class="w-6 h-6" alt="Unchecked">
                                    @endif
                                </label>
                                <span class="text-base font-normal text-black">{{ $seller->nama_usaha }}</span>
                            </div>
                        </div>

                        <!-- Products -->
                        @foreach($items as $item)
                            <div class="px-8 py-4 border-b border-gray-100 flex justify-between items-center">
                                <!-- Product Info -->
                                <div class="flex items-center gap-4">
                                    <label class="cursor-pointer" wire:click="toggleSelection({{ $item->id_cart }})">
                                        @if($item->is_selected)
                                            <img src="{{ asset('images/CheckedCart.png') }}" class="w-6 h-6" alt="Checked">
                                        @else
                                            <img src="{{ asset('images/UncheckedCart (1).png') }}" class="w-6 h-6" alt="Unchecked">
                                        @endif
                                    </label>
                                    <img src="{{ ($item->produk && $item->produk->foto_produk) ? asset('storage/' . $item->produk->foto_produk) : 'https://placehold.co/100x100' }}"
                                         alt="{{ $item->produk->nama_produk ?? 'Product' }}"
                                         style="width: 100px; height: 100px; object-fit: cover; border-radius: 0.25rem;">
                                    <div class="w-48">
                                        <p class="text-base font-normal text-black line-clamp-2">{{ $item->produk->nama_produk ?? 'Product Unavailable' }}</p>
                                    </div>
                                </div>

                                <!-- Price, Quantity, Total, Actions -->
                                <div class="flex items-center gap-24">
                                    <!-- Unit Price -->
                                    <span class="text-base font-normal text-black w-32 text-center">Rp {{ number_format($item->produk->harga ?? 0, 0, ',', '.') }}</span>

                                    <!-- Quantity Controls -->
                                    <div class="flex items-center border-t border-b border-black" style="width: 140px; justify-content: center;">
                                        <button wire:click="updateQuantity({{ $item->id_cart }}, 'decrement')"
                                                class="w-[25px] h-[25px] border-r border-black flex items-center justify-center hover:bg-gray-100">
                                            <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                            </svg>
                                        </button>
                                        <span class="text-lg font-normal text-black px-5">{{ $item->quantity }}</span>
                                        <button wire:click="updateQuantity({{ $item->id_cart }}, 'increment')"
                                                class="w-[25px] h-[25px] border-l border-black flex items-center justify-center hover:bg-gray-100">
                                            <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <!-- Total Price -->
                                    <span class="text-base font-normal text-black w-32 text-center">Rp {{ number_format($item->quantity * ($item->produk->harga ?? 0), 0, ',', '.') }}</span>

                                    <!-- Delete Button -->
                                    <button wire:click="removeItem({{ $item->id_cart }})"
                                            wire:confirm="Are you sure you want to remove this product?"
                                            class="text-base font-normal text-red-600 hover:text-red-800 text-center"
                                            style="width: 60px;">
                                        Delete
                                    </button>
                                </div>
                            </div>
                        @endforeach

                        <!-- Voucher Info -->
                        <div class="px-8 py-4">
                            <div class="flex items-center gap-4">
                                <img src="{{ asset('images/coupuncart.png') }}" class="w-8 h-8" alt="Voucher">
                                <span class="text-base font-normal text-black">Available Discount Voucher up to Rp150K</span>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Footer Checkout Bar -->
                <div class="bg-white rounded-lg px-8 py-4 flex justify-between items-center sticky bottom-0">
                    <div class="flex items-center gap-5">
                        <label class="cursor-pointer" wire:click="toggleSelectAll">
                            @if($selectAll)
                                <img src="{{ asset('images/CheckedCart.png') }}" class="w-6 h-6" alt="Checked">
                            @else
                                <img src="{{ asset('images/UncheckedCart (1).png') }}" class="w-6 h-6" alt="Unchecked">
                            @endif
                        </label>
                        <span class="text-base font-normal text-black">Select All</span>
                    </div>
                    <div class="flex items-center gap-8">
                        <div class="text-base font-normal text-black">
                            Total ({{ $selectedCount }} product{{ $selectedCount != 1 ? 's' : '' }}):
                            <span class="text-xl font-semibold text-black ml-2">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                        </div>
                        <button wire:click="checkout"
                                class="px-8 py-4 bg-[#F46448] text-white text-base font-medium rounded-[20px] hover:bg-[#e05540] transition-colors">
                            Checkout
                        </button>
                    </div>
                </div>

                @if(session()->has('error'))
                    <div class="fixed bottom-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg">
                        {{ session('error') }}
                    </div>
                @endif

                @if(session()->has('success'))
                    <div class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
                        {{ session('success') }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

