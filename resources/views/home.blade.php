<x-layouts.app.header :title="__('Home')">
    <!-- Hero Section with Featured Products -->
    <section class="bg-[#F8F5F2] px-4 py-12 lg:px-24">
        <div class="mx-auto grid max-w-7xl gap-8 lg:grid-cols-[2fr_1fr]">
            <!-- Left Column: Large Featured + 2 Small -->
            <div class="flex flex-col gap-8">
                <!-- Large Featured Banner -->
                <div class="relative h-[394px] overflow-hidden rounded-[15px] bg-cover bg-center" style="background-image: url('{{ asset('images/Catalog 1.png') }}'); background-blend-mode: darken;">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/40 to-transparent"></div>
                    <div class="relative flex h-full flex-col justify-between p-7">
                        <div class="flex flex-col gap-1.5">
                            <span class="inline-block w-fit rounded-[17px] border border-[#F8F5F2] px-5 py-1.5 text-[17px] font-medium text-[#F8F5F2]">Weekly Trending</span>
                            <h2 class="text-[56px] font-semibold leading-[61px] text-[#F8F5F2]">Best Pangania Collection</h2>
                            <p class="text-[14px] font-medium text-[#F8F5F2]">Dapatkan produk-produk trending yang ada di Pangania saat ini</p>
                        </div>
                        <button class="w-fit rounded-[17px] bg-[#078080] px-5 py-1.5 text-[14px] font-medium text-white">Shop Now</button>
                    </div>
                </div>

                <!-- Two Small Banners -->
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="relative h-[246px] overflow-hidden rounded-[15px] bg-cover bg-center" style="background-image: url('{{ asset('images/Frame 81.png') }}'); background-blend-mode: darken;">
                        <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-transparent"></div>
                        <div class="relative flex h-full flex-col justify-between p-4">
                            <div class="flex flex-col gap-1">
                                <span class="inline-block w-fit rounded-[11px] border border-[#F8F5F2] px-3 py-1 text-[12px] font-medium text-[#F8F5F2]">Weekly Trending</span>
                                <h3 class="text-[28px] font-semibold leading-[38px] text-[#F8F5F2]">Best Pangania Collection</h3>
                                <p class="text-[12px] font-medium text-[#F8F5F2]">Dapatkan produk-produk trending yang ada di Pangania saat ini</p>
                            </div>
                            <button class="w-fit rounded-[11px] bg-[#078080] px-3 py-1 text-[12px] font-medium text-white">Shop Now</button>
                        </div>
                    </div>
                    <div class="relative h-[246px] overflow-hidden rounded-[15px] bg-cover bg-center" style="background-image: url('{{ asset('images/Frame 83.png') }}'); background-blend-mode: darken;">
                        <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-transparent"></div>
                        <div class="relative flex h-full flex-col justify-between p-4">
                            <div class="flex flex-col gap-1.5">
                                <span class="inline-block w-fit rounded-[11px] border border-[#F8F5F2] px-3 py-1 text-[11px] font-medium text-[#F8F5F2]">Weekly Trending</span>
                                <h3 class="text-[28px] font-semibold leading-[38px] text-[#F8F5F2]">Best Pangania Collection</h3>
                                <p class="text-[10.5px] font-medium text-[#F8F5F2]">Dapatkan produk-produk trending yang ada di Pangania saat ini</p>
                            </div>
                            <button class="w-fit rounded-[11px] bg-[#078080] px-3 py-1 text-[12px] font-medium text-white">Shop Now</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Tall Banner -->
            <div class="relative h-[682px] overflow-hidden rounded-[15px] bg-cover bg-center" style="background-image: url('{{ asset('images/Frame 84.png') }}'); background-blend-mode: darken;">
                <div class="absolute inset-0 bg-gradient-to-b from-black/60 to-transparent"></div>
                <div class="relative flex flex-col justify-between p-4 h-[228px]">
                    <div class="flex flex-col gap-1.5">
                        <span class="inline-block w-fit rounded-[13px] border border-[#F8F5F2] px-4 py-1 text-[13px] font-medium text-[#F8F5F2]">Weekly Trending</span>
                        <h3 class="text-[35px] font-semibold leading-[45px] text-[#F8F5F2]">Best Pangania Collection</h3>
                        <p class="text-[12px] font-medium text-[#F8F5F2]">Dapatkan produk-produk trending yang ada di Pangania saat ini</p>
                    </div>
                    <button class="w-fit rounded-[13px] bg-[#078080] px-4 py-1 text-[14px] font-medium text-white">Shop Now</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Weekly Best Deals Section -->
    <section class="relative overflow-hidden rounded-[50px] bg-[#078080] py-16">
        <div class="mx-auto max-w-7xl px-4 lg:px-24">
            <!-- Section Header -->
            <div class="mb-14 flex flex-col gap-6">
                <h2 class="text-[26px] font-semibold leading-[38px] text-[#F8F5F2]">Categories</h2>
                <div class="flex items-center justify-between">
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('products.search', ['category' => 'Vegetables']) }}" class="rounded-[11px] bg-[#F46448] px-3 py-1 text-[12px] font-medium text-black">Vegetables</a>
                        <a href="{{ route('products.search', ['category' => 'Fruits']) }}" class="rounded-[11px] border border-[#F8F5F2] px-3 py-1 text-[12px] font-medium text-[#F8F5F2] hover:bg-[#F46448] hover:text-black transition-colors">Fruits</a>
                        <a href="{{ route('products.search', ['category' => 'Fish and Seafood']) }}" class="rounded-[11px] border border-[#F8F5F2] px-3 py-1 text-[12px] font-medium text-[#F8F5F2] hover:bg-[#F46448] hover:text-black transition-colors">Fish and Seafood</a>
                        <a href="{{ route('products.search', ['category' => 'Meat']) }}" class="rounded-[11px] border border-[#F8F5F2] px-3 py-1 text-[12px] font-medium text-[#F8F5F2] hover:bg-[#F46448] hover:text-black transition-colors">Meat</a>
                        <a href="{{ route('products.search', ['category' => 'Egg']) }}" class="rounded-[11px] border border-[#F8F5F2] px-3 py-1 text-[12px] font-medium text-[#F8F5F2] hover:bg-[#F46448] hover:text-black transition-colors">Egg</a>
                        <a href="{{ route('products.search', ['category' => 'Beans']) }}" class="rounded-[11px] border border-[#F8F5F2] px-3 py-1 text-[12px] font-medium text-[#F8F5F2] hover:bg-[#F46448] hover:text-black transition-colors">Beans</a>
                    </div>
                    <!-- View All Button -->
                    <a href="{{ route('products.search') }}" class="flex items-center gap-2 rounded-[10px] bg-white px-6 py-2 text-[15px] font-semibold text-black hover:bg-gray-100 transition-colors">
                        View All
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="mb-12 grid grid-cols-2 gap-6 md:grid-cols-3 lg:grid-cols-5">
                @foreach ($products->take(5) as $product)
                    <x-product-card :product="$product" height="h-[240px]" />
                @endforeach
            </div>

            <!-- Large Product Grid -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($products->skip(5)->take(3) as $product)
                    <x-product-card :product="$product" height="h-[240px]" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- Most Popular Section -->
    <section class="bg-[#F8F5F2] py-12">
        <div class="mx-auto max-w-7xl px-4 lg:px-24">
            <div class="overflow-hidden rounded-[50px] bg-[#C7DEDC] px-12 py-12" x-data="{ scrollContainer: null }" x-init="scrollContainer = $refs.carousel">
                <!-- Tabs -->
                <div class="mb-12 flex justify-center gap-8">
                    <a href="{{ route('products.search', ['sort_by' => 'popularity', 'period' => 'today']) }}" class="rounded-[10px] bg-[#F46448] px-5 py-1.5 text-[15px] font-semibold text-[#F8F5F2] hover:bg-[#E5533C] transition-colors">Most Popular Today</a>
                    <a href="{{ route('products.search', ['sort_by' => 'popularity', 'period' => 'week']) }}" class="rounded-[10px] border border-black px-5 py-1.5 text-[15px] font-semibold text-black hover:bg-[#F46448] hover:text-[#F8F5F2] hover:border-[#F46448] transition-colors">This Week</a>
                    <a href="{{ route('products.search', ['sort_by' => 'popularity', 'period' => 'month']) }}" class="rounded-[10px] border border-black px-5 py-1.5 text-[15px] font-semibold text-black hover:bg-[#F46448] hover:text-[#F8F5F2] hover:border-[#F46448] transition-colors">This Month</a>
                    <a href="{{ route('products.search', ['sort_by' => 'popularity', 'period' => 'year']) }}" class="rounded-[10px] border border-black px-5 py-1.5 text-[15px] font-semibold text-black hover:bg-[#F46448] hover:text-[#F8F5F2] hover:border-[#F46448] transition-colors">This Year</a>
                </div>

                <!-- Products Carousel -->
                <div class="flex gap-8 overflow-x-auto pb-4 scroll-smooth" x-ref="carousel" style="scrollbar-width: none; -ms-overflow-style: none;">
                    @foreach ($products->take(6) as $product)
                        <div class="w-[353px] flex-shrink-0">
                            <x-product-card :product="$product" height="h-[240px]" />
                        </div>
                    @endforeach
                </div>

                <!-- Navigation Controls -->
                <div class="mt-8 flex justify-center">
                    <div class="flex items-center gap-6 rounded-[20px] bg-[#2D2D2D] px-6 py-3">
                        <button
                            @click="scrollContainer.scrollBy({ left: -369, behavior: 'smooth' })"
                            class="rounded-[10px] bg-white p-2 hover:bg-gray-100 transition-colors flex-shrink-0"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <div class="flex gap-2">
                            <div class="h-2 w-2 rounded-full bg-white"></div>
                            <div class="h-2 w-2 rounded-full bg-gray-500"></div>
                            <div class="h-2 w-2 rounded-full bg-gray-500"></div>
                            <div class="h-2 w-2 rounded-full bg-gray-500"></div>
                            <div class="h-2 w-2 rounded-full bg-gray-500"></div>
                        </div>
                        <button
                            @click="scrollContainer.scrollBy({ left: 369, behavior: 'smooth' })"
                            class="rounded-[10px] bg-white p-2 hover:bg-gray-100 transition-colors flex-shrink-0"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                        <a href="{{ route('products.search', ['sort_by' => 'popularity']) }}" class="rounded-[10px] bg-white px-6 py-2 text-[15px] font-semibold text-black hover:bg-gray-100 transition-colors">
                            View All
                            <svg xmlns="http://www.w3.org/2000/svg" class="inline-block h-4 w-4 ml-1 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Us Section -->
    <section class="bg-[#F8F5F2] py-16 overflow-hidden">
        <div class="mx-auto flex max-w-7xl flex-col items-center gap-16 lg:flex-row lg:pr-0">
            <!-- Left Content -->
            <div class="flex flex-1 flex-col gap-9 px-4 lg:px-12">
                <p class="text-[14px] font-medium leading-[17px] text-[#1A202C]">Neque porro quisquam est qui dolorem ipsum quia</p>
                <div class="flex flex-col gap-1">
                    <h2 class="text-[46px] font-extrabold uppercase leading-[56px] text-[#1A202C]">ABOUT US</h2>
                    <p class="text-[16px] font-medium leading-[26px] text-[#1A202C]/45">Pangania adalah marketplace B2B yang merevolusi rantai pasok pangan Indonesia. Kami menghubungkan produsen (petani, peternak) secara langsung dengan bisnis F&B (restoran, hotel, katering) untuk menciptakan ekosistem perdagangan yang lebih efisien, transparan, dan adil.</p>
                </div>
                <div class="flex items-center gap-8">
                    <button class="rounded bg-[#F46448] px-5 py-2.5 text-[16px] font-semibold text-[#F8F5F2]">Get to Know Us</button>
                    <a href="#" class="text-[16px] font-semibold text-[#1A202C]">See all product</a>
                </div>
            </div>
            <!-- Right Image -->
            <div class="flex-1 flex justify-end">
                <img src="{{ asset('images/About Us Section.png') }}" alt="About Us" class="h-[680px] w-full rounded-bl-[63px] rounded-tl-[63px] object-cover" />
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="overflow-hidden rounded-[50px] bg-[#078080] py-20">
        <div class="mx-auto max-w-7xl px-4 text-center lg:px-24">
            <h2 class="mb-6 text-[35px] font-medium leading-[50px]">
                <span class="text-[#F46448]">Trusted by </span>
                <span class="text-[#F8F5F2]">Thousands of<br/>Happy Customer</span>
            </h2>
            <p class="mx-auto mb-16 max-w-xl text-[18px] font-normal leading-[27px] text-[#F8F5F2]">Temukan pandangan-pandangan menarik dari seluruh pengguna Pangania di seluruh Indonesia</p>

            <!-- Testimonial Cards -->
            <div class="flex gap-12 overflow-x-auto pb-8">
                @php
                $testimonialProfiles = ['profilepicture.png', 'profilepicture1.png', 'profilepicture3.png'];
                @endphp
                @foreach ($testimonialProfiles as $profile)
                <div class="min-w-[400px] rounded-[10px] bg-[#D3DCE7] p-8">
                    <div class="mb-6 flex items-center gap-4">
                        <img src="{{ asset('images/' . $profile) }}" alt="User" class="h-10 w-10 rounded-full object-cover" />
                        <div class="text-left">
                            <div class="text-[18px] font-medium leading-[30px] text-[#486284]">Viezh Robert</div>
                            <div class="text-[14px] font-normal leading-[30px] text-[#486284]">Warsaw, Poland</div>
                        </div>
                        <div class="ml-auto text-[16px] font-normal text-[#486284]">4.5</div>
                    </div>
                    <p class="text-[16px] font-normal leading-[30px] text-[#486284]">"Wow... I am very happy to use this Pangania, it turned out to be more than my expectations and so far there have been no problems. Pangania always the best".</p>
                </div>
                @endforeach
            </div>

            <!-- Navigation -->
            <div class="mt-12 flex items-center justify-between">
                <div class="flex gap-4">
                    <div class="h-4 w-4 rounded-full bg-[#9A9A9A]"></div>
                    <div class="h-4 w-4 rounded-full bg-[#9A9A9A]"></div>
                    <div class="h-4 w-4 rounded-full bg-[#9A9A9A]"></div>
                </div>
                <div class="flex gap-8">
                    <button class="text-[#F8F5F2]">←</button>
                    <button class="text-[#F8F5F2]">→</button>
                </div>
            </div>
        </div>
    </section>
<x-layouts.app.footer />
</x-layouts.app.header>

