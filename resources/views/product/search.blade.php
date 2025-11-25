<x-layouts.app.header>
    <div class="min-h-screen bg-[#F8F5F2] py-12" style="font-family: Poppins;">
        <div class="max-w-[1440px] mx-auto px-4 lg:px-12">
            <!-- Top Bar -->
            <div class="flex items-center justify-between mb-12">
                <!-- Left: Filter Button -->
                <button class="flex items-center gap-2 text-[#252B42] text-[24px] font-bold">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M3 4h18v2H3V4zm0 7h12v2H3v-2zm0 7h6v2H3v-2z"/>
                    </svg>
                    FILTER
                </button>

                <!-- Center: Search Result Title -->
                <h1 class="text-[#252B42] text-[24px] font-bold">
                    Search Result for "{{ request('q') }}"
                </h1>

                <!-- Right: Sort Controls -->
                <form action="{{ route('products.search') }}" method="GET" class="flex items-center gap-4">
                    <!-- Preserve existing filters -->
                    <input type="hidden" name="q" value="{{ request('q') }}">
                    <input type="hidden" name="location" value="{{ request('location') }}">
                    <input type="hidden" name="category" value="{{ request('category') }}">
                    <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                    <input type="hidden" name="max_price" value="{{ request('max_price') }}">

                    <span class="text-[#737373] text-[16px] font-bold">Sorting</span>
                    <select name="sort_by" onchange="this.form.submit()" class="bg-white border border-[#E6E6E6] rounded-[5px] px-4 py-2 text-[#737373] text-[14px] font-bold">
                        <option value="popularity" {{ request('sort_by') == 'popularity' || !request('sort_by') ? 'selected' : '' }}>Popularity</option>
                        <option value="price_low" {{ request('sort_by') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort_by') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="newest" {{ request('sort_by') == 'newest' ? 'selected' : '' }}>Newest</option>
                    </select>
                    <button type="submit" class="bg-[#078080] text-white px-6 py-2 rounded-[5px] text-[14px] font-bold">
                        Sort
                    </button>
                </form>
            </div>

            <!-- Main Content -->
            <div class="flex gap-8">
                <!-- Left Sidebar - Filters -->
                <form action="{{ route('products.search') }}" method="GET" class="w-[273px] flex-shrink-0 space-y-6">
                    <!-- Preserve existing search query -->
                    <input type="hidden" name="q" value="{{ request('q') }}">

                    <!-- Location Filter (Province from Penjual) -->
                    <div class="bg-white p-6 rounded-lg shadow-sm">
                        <h3 class="text-[#252B42] text-[16px] font-bold mb-6">Location</h3>
                        <div class="space-y-4">
                            <!-- All Locations option to clear filter -->
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="radio" name="location" value="" {{ !request('location') ? 'checked' : '' }} onchange="this.form.submit()" class="w-6 h-6 bg-white border-2 border-[#DCDCDC] rounded-full checked:bg-[#DCDCDC] checked:border-[#DCDCDC] appearance-none">
                                <span class="text-[#737373] text-[14px] font-bold">All Locations</span>
                            </label>

                            @php
                                $provinces = \App\Models\Penjual::whereNotNull('province')
                                    ->distinct()
                                    ->pluck('province')
                                    ->filter()
                                    ->take(7);
                            @endphp
                            @foreach($provinces as $province)
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="radio" name="location" value="{{ $province }}" {{ request('location') == $province ? 'checked' : '' }} onchange="this.form.submit()" class="w-6 h-6 bg-white border-2 border-[#DCDCDC] rounded-full checked:bg-[#DCDCDC] checked:border-[#DCDCDC] appearance-none">
                                    <span class="text-[#737373] text-[14px] font-bold">{{ $province }}</span>
                                </label>
                            @endforeach
                        </div>
                        @if($provinces->count() > 7)
                            <button type="button" class="mt-6 border border-[#ECECEC] rounded-[5px] px-5 py-2 text-[#737373] text-[14px] font-bold flex items-center gap-2">
                                More
                                <svg class="w-2 h-3 rotate-90" fill="currentColor" viewBox="0 0 6 10">
                                    <path d="M1 1l4 4-4 4"/>
                                </svg>
                            </button>
                        @endif
                    </div>

                    <!-- Category Filter (From kategori_produk table) -->
                    <div class="bg-white p-6 rounded-lg shadow-sm">
                        <h3 class="text-[#252B42] text-[16px] font-bold mb-6">Category</h3>
                        <div class="space-y-4">
                            <!-- All Categories option to clear filter -->
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }} onchange="this.form.submit()" class="w-6 h-6 bg-white border-2 border-[#DCDCDC] rounded-full checked:bg-[#DCDCDC] checked:border-[#DCDCDC] appearance-none">
                                <span class="text-[#737373] text-[14px] font-bold">All Categories</span>
                            </label>

                            @php
                                $categories = \App\Models\KategoriProduk::all();
                            @endphp
                            @foreach($categories as $kategori)
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="radio" name="category" value="{{ $kategori->id_kategori_produk }}" {{ request('category') == $kategori->id_kategori_produk ? 'checked' : '' }} onchange="this.form.submit()" class="w-6 h-6 bg-white border-2 border-[#DCDCDC] rounded-full checked:bg-[#DCDCDC] checked:border-[#DCDCDC] appearance-none">
                                    <span class="text-[#737373] text-[14px] font-bold">{{ $kategori->nama_kategori }}</span>
                                </label>
                            @endforeach
                        </div>
                        @if($categories->count() > 6)
                            <button type="button" class="mt-6 border border-[#ECECEC] rounded-[5px] px-5 py-2 text-[#737373] text-[14px] font-bold flex items-center gap-2">
                                More
                                <svg class="w-2 h-3 rotate-90" fill="currentColor" viewBox="0 0 6 10">
                                    <path d="M1 1l4 4-4 4"/>
                                </svg>
                            </button>
                        @endif
                    </div>

                    <!-- Price Range Filter -->
                    <div class="bg-white p-6 rounded-lg shadow-sm">
                        <h3 class="text-[#252B42] text-[16px] font-bold mb-6">Price Range</h3>
                        <div class="flex items-center gap-3 mb-4">
                            <input type="number" name="min_price" placeholder="Rp MIN" value="{{ request('min_price') }}" class="w-[89px] h-[49px] bg-[#F9F9F9] border border-[#E6E6E6] rounded-[5px] px-4 text-[#737373] text-[14px]">
                            <span class="text-black text-[27px]">-</span>
                            <input type="number" name="max_price" placeholder="Rp MAKS" value="{{ request('max_price') }}" class="w-[89px] h-[49px] bg-[#F9F9F9] border border-[#E6E6E6] rounded-[5px] px-3 text-[#737373] text-[14px]">
                        </div>
                        <button type="submit" class="w-full bg-[#078080] text-white text-[14px] font-bold py-2 rounded-[5px]">
                            Filter
                        </button>
                    </div>
                </form>

                <!-- Right Content - Product Grid -->
                <div class="flex-1">
                    <!-- Product Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7 mb-12">
                        @forelse ($products as $product)
                            <x-product-card :product="$product" height="h-[317px]" />
                        @empty
                            <div class="col-span-full text-center py-12">
                                <p class="text-[#737373] text-[18px]">No products found.</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    <div class="flex justify-center">
                        <div class="inline-flex bg-white rounded-[7px] shadow-sm border border-[#BDBDBD] overflow-hidden">
                            <a href="{{ $products->url(1) }}" class="px-6 py-6 {{ $products->onFirstPage() ? 'bg-[#F3F3F3] text-[#BDBDBD]' : 'bg-white text-[#078080] hover:bg-gray-50' }} border-r border-[#BDBDBD] text-[14px] font-bold">
                                First
                            </a>

                            @foreach ($products->getUrlRange(1, min(3, $products->lastPage())) as $page => $url)
                                <a href="{{ $url }}" class="px-5 py-6 {{ $page == $products->currentPage() ? 'bg-[#078080] text-white' : 'bg-white text-[#078080] hover:bg-gray-50' }} border-r border-[#E9E9E9] text-[14px] font-bold">
                                    {{ $page }}
                                </a>
                            @endforeach

                            <a href="{{ $products->nextPageUrl() }}" class="px-6 py-6 {{ !$products->hasMorePages() ? 'bg-[#F3F3F3] text-[#BDBDBD]' : 'bg-white text-[#078080] hover:bg-gray-50' }} border-[#E8E8E8] text-[14px] font-bold">
                                Next
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app.header>
