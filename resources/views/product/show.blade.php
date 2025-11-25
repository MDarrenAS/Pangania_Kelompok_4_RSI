<x-layouts.app.header :title="$product->nama_produk . ' - Pangania'">
    <div class="w-full min-h-screen bg-[#F8F5F2] font-['Poppins'] py-10">
        <div class="max-w-[1240px] mx-auto px-4 space-y-6">

            <!-- Product Detail Card - Livewire Component -->
            @livewire('product-show', ['id' => $product->id_produk])

            <!-- Seller Information Card -->
            @php
                $sellerProductCount = \App\Models\Produk::where('id_penjual', $product->id_penjual)->count();
                $sellerTransactionCount = \DB::table('pesanan')
                    ->join('detail_pesanan', 'pesanan.id_pesanan', '=', 'detail_pesanan.id_pesanan')
                    ->join('produk', 'detail_pesanan.id_produk', '=', 'produk.id_produk')
                    ->where('produk.id_penjual', $product->id_penjual)
                    ->whereIn('pesanan.status_pesanan', ['Selesai', 'Dikirim'])
                    ->distinct('pesanan.id_pesanan')
                    ->count('pesanan.id_pesanan');
            @endphp
            <div class="bg-white shadow-lg rounded-lg border border-black/30 p-8">
                <div class="flex items-center gap-8">
                    <!-- Seller Avatar -->
                    <img class="w-[93px] h-[93px] rounded-full object-cover"
                         src="https://ui-avatars.com/api/?name={{ urlencode($product->penjual->nama_usaha) }}&background=078080&color=fff&size=93"
                         alt="{{ $product->penjual->nama_usaha }}" />

                    <!-- Seller Info -->
                    <div class="flex-1">
                        <h2 class="text-xl font-semibold text-black">{{ $product->penjual->nama_usaha }}</h2>
                    </div>

                    <!-- Divider -->
                    <div class="h-20 w-px bg-[#DDDDDD]"></div>

                    <!-- Seller Stats -->
                    <div class="grid grid-cols-2 gap-x-12 gap-y-4">
                        <div>
                            <div class="text-black text-[11px] font-medium mb-1">Location</div>
                            <div class="flex items-center gap-1">
                                <svg class="w-[18px] h-[18px] text-[#078080]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-[#078080] text-[11px] font-medium">{{ $product->penjual->province }}, {{ $product->penjual->city_regency }}</span>
                            </div>
                        </div>
                        <div>
                            <div class="text-black text-[11px] font-medium mb-1">Transactions</div>
                            <div class="text-[#078080] text-[11px] font-medium">{{ $sellerTransactionCount > 0 ? number_format($sellerTransactionCount) : '0' }}</div>
                        </div>
                        <div>
                            <div class="text-black text-[11px] font-medium mb-1">Products</div>
                            <div class="text-[#078080] text-[11px] font-medium">{{ $sellerProductCount }}</div>
                        </div>
                        <div>
                            <div class="text-black text-[11px] font-medium mb-1">Joined Since</div>
                            <div class="text-[#078080] text-[11px] font-medium">{{ $product->penjual->created_at->format('Y') }}</div>
                        </div>
                        <div class="col-span-2">
                            <div class="text-black text-[11px] font-medium mb-1">Certification</div>
                            @if($product->penjual->has_halal)
                                <div class="inline-flex items-center gap-1 bg-green-100 border border-green-500 rounded px-2 py-1">
                                    <svg class="w-3 h-3 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-green-700 text-[11px] font-bold">HALAL CERTIFIED</span>
                                </div>
                            @else
                                <div class="inline-flex items-center gap-1 bg-gray-100 border border-gray-400 rounded px-2 py-1">
                                    <span class="text-gray-600 text-[11px] font-medium">NOT HALAL CERTIFIED</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reviews Section - Livewire Component -->
            @livewire('product-reviews', ['productId' => $product->id_produk])

            <!-- Add Review Section - Livewire Component -->
            @livewire('add-review', ['productId' => $product->id_produk])

        </div>
    </div>
</x-layouts.app.header>
