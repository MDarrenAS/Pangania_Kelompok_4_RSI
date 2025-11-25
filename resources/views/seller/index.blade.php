<x-layouts.app.header :title="__('Seller Dashboard - Pangania')">
    <div class="bg-[#F8F5F2] min-h-screen">
        <!-- Page Header -->
        <div class="bg-[#F8F5F2] py-6 border-b border-gray-200">
            <div class="mx-auto max-w-7xl px-4 lg:px-24">
                <div class="flex items-center gap-8">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[#D9D9D9]">
                            <span class="text-lg font-semibold text-black">{{ auth()->user()->initials() }}</span>
                        </div>
                        <h1 class="text-[23.41px] font-normal text-black" style="font-family: Poppins;">{{ auth()->user()->name }}</h1>
                    </div>
                    <h2 class="text-[23.41px] font-normal text-black" style="font-family: Poppins; margin-left: calc(276px + 2rem + 3rem - 253px - 1rem);">
                        @if(($section ?? 'overview') === 'overview')
                            Overview
                        @elseif($section === 'add-listing')
                            Add Listing
                        @elseif($section === 'my-listing')
                            My Listings
                        @endif
                    </h2>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="mx-auto max-w-7xl px-4 py-8 lg:px-24">
            <div class="flex gap-8">
                <!-- Sidebar Navigation -->
                <div class="w-[276px] shrink-0">
                    <div class="bg-white p-6 flex flex-col gap-6">
                        <!-- Overview -->
                        <a href="{{ route('seller.overview') }}" class="flex items-center gap-4 {{ request()->routeIs('seller.overview') || request()->routeIs('seller.index') ? 'text-[#F46448]' : 'text-[#737373]' }}">
                            <svg class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <span class="text-[14px] font-bold leading-6 tracking-[0.2px]" style="font-family: Poppins;">Overview</span>
                        </a>

                        <!-- Add Listing -->
                        <a href="{{ route('seller.add-listing') }}" class="flex items-center gap-4 {{ request()->routeIs('seller.add-listing') ? 'text-[#F46448]' : 'text-[#737373]' }}">
                            <svg class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-[14px] font-bold leading-6 tracking-[0.2px]" style="font-family: Poppins;">Add Listing</span>
                        </a>

                        <!-- My Listings -->
                        <a href="{{ route('seller.my-listing') }}" class="flex items-center gap-4 {{ request()->routeIs('seller.my-listing') ? 'text-[#F46448]' : 'text-[#737373]' }}">
                            <svg class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                            <span class="text-[14px] font-bold leading-6 tracking-[0.2px]" style="font-family: Poppins;">My Listings</span>
                        </a>
                    </div>
                </div>

                <!-- Main Content Area -->
                <div class="flex-1">
                    @if(($section ?? 'overview') === 'overview')
                        <!-- Overview Section -->
                        <div class="bg-white rounded-lg p-8">
                            <h3 class="text-xl font-semibold text-black mb-6" style="font-family: Poppins;">Dashboard Overview</h3>

                            <!-- Stats Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                                <!-- Total Listings -->
                                <div class="bg-[#F8F5F2] p-6 rounded-lg">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-[#737373] text-sm font-medium" style="font-family: Poppins;">Total Listings</p>
                                            <p class="text-3xl font-bold text-[#F46448] mt-2" style="font-family: Poppins;">{{ $totalListings ?? 0 }}</p>
                                        </div>
                                        <svg class="size-12 text-[#F46448]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                        </svg>
                                    </div>
                                </div>

                                <!-- Active Orders -->
                                <div class="bg-[#F8F5F2] p-6 rounded-lg">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-[#737373] text-sm font-medium" style="font-family: Poppins;">Active Orders</p>
                                            <p class="text-3xl font-bold text-[#F46448] mt-2" style="font-family: Poppins;">{{ $activeOrders ?? 0 }}</p>
                                        </div>
                                        <svg class="size-12 text-[#F46448]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                        </svg>
                                    </div>
                                </div>

                                <!-- Total Revenue -->
                                <div class="bg-[#F8F5F2] p-6 rounded-lg">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-[#737373] text-sm font-medium" style="font-family: Poppins;">Total Revenue</p>
                                            <p class="text-3xl font-bold text-[#F46448] mt-2" style="font-family: Poppins;">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</p>
                                        </div>
                                        <svg class="size-12 text-[#F46448]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Recent Activity -->
                            <div class="mt-8">
                                <h4 class="text-lg font-semibold text-black mb-4" style="font-family: Poppins;">Recent Orders</h4>
                                @forelse($recentOrders ?? [] as $order)
                                    <div class="border border-gray-200 rounded-lg p-4 mb-4 hover:shadow-md transition-shadow">
                                        <div class="flex justify-between items-start mb-3">
                                            <div>
                                                <p class="text-[14px] font-semibold text-gray-800" style="font-family: Poppins;">Order #{{ $order->id_pesanan }}</p>
                                                <p class="text-[12px] text-gray-500 mt-1" style="font-family: Poppins;">
                                                    <flux:icon.user class="inline size-3 mr-1" />
                                                    {{ $order->pembeli->akun->name ?? 'N/A' }}
                                                </p>
                                                <p class="text-[12px] text-gray-500" style="font-family: Poppins;">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                            </div>
                                            <span class="px-3 py-1 rounded-full text-[12px] font-medium
                                                @if(in_array($order->status_pesanan, ['Pending', 'Diproses', 'Processing']))
                                                    bg-yellow-100 text-yellow-800
                                                @elseif(in_array($order->status_pesanan, ['Dikirim', 'Shipping']))
                                                    bg-blue-100 text-blue-800
                                                @elseif(in_array($order->status_pesanan, ['Selesai', 'Completed']))
                                                    bg-green-100 text-green-800
                                                @else
                                                    bg-red-100 text-red-800
                                                @endif"
                                                style="font-family: Poppins;">
                                                {{ $order->status_pesanan }}
                                            </span>
                                        </div>
                                        <div class="space-y-2">
                                            @foreach($order->detailPesanan as $item)
                                                <div class="flex justify-between text-[13px]">
                                                    <span class="text-gray-700" style="font-family: Poppins;">{{ $item->produk->nama_produk ?? 'Product Unavailable' }} x{{ $item->jumlah }}</span>
                                                    <span class="font-medium text-gray-800" style="font-family: Poppins;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="mt-3 pt-3 border-t border-gray-200 flex justify-between items-center">
                                            <span class="text-[12px] text-gray-600" style="font-family: Poppins;">Total</span>
                                            <span class="text-[16px] font-bold text-[#F46448]" style="font-family: Poppins;">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-12 text-[#737373]">
                                        <svg class="size-16 mx-auto mb-4 text-[#D9D9D9]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                        </svg>
                                        <p style="font-family: Poppins;">No recent orders</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                    @elseif($section === 'add-listing')
                        <!-- Add Listing Section -->
                        <div class="bg-white rounded-lg p-8">
                            <h3 class="text-xl font-semibold text-black mb-6" style="font-family: Poppins;">Add New Listing</h3>

                            <form method="POST" action="{{ route('seller.store-listing') }}" enctype="multipart/form-data">
                                @csrf

                                <!-- Product Name -->
                                <div class="mb-6">
                                    <label for="product_name" class="block text-[14px] font-medium text-black mb-2" style="font-family: Poppins;">Product Name</label>
                                    <input
                                        type="text"
                                        id="product_name"
                                        name="product_name"
                                        class="w-full px-4 py-3 border border-[#D9D9D9] rounded-lg focus:outline-none focus:border-[#F46448] text-black"
                                        style="font-family: Poppins;"
                                        placeholder="Enter product name"
                                        required
                                    >
                                    @error('product_name')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Category -->
                                <div class="mb-6">
                                    <label for="category" class="block text-[14px] font-medium text-black mb-2" style="font-family: Poppins;">Category</label>
                                    <select
                                        id="category"
                                        name="category"
                                        class="w-full px-4 py-3 border border-[#D9D9D9] rounded-lg focus:outline-none focus:border-[#F46448] text-black"
                                        style="font-family: Poppins;"
                                        required
                                    >
                                        <option value="" class="text-gray-400">Select a category</option>
                                        @foreach(\App\Models\KategoriProduk::all() as $category)
                                            <option value="{{ $category->id_kategori_produk }}" class="text-black">{{ $category->nama_kategori }}</option>
                                        @endforeach
                                    </select>
                                    @error('category')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Product Description -->
                                <div class="mb-6">
                                    <label for="description" class="block text-[14px] font-medium text-black mb-2" style="font-family: Poppins;">Description</label>
                                    <textarea
                                        id="description"
                                        name="description"
                                        rows="4"
                                        class="w-full px-4 py-3 border border-[#D9D9D9] rounded-lg focus:outline-none focus:border-[#F46448] text-black"
                                        style="font-family: Poppins;"
                                        placeholder="Enter product description"
                                        required
                                    ></textarea>
                                    @error('description')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Price and Stock -->
                                <div class="grid grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <label for="price" class="block text-[14px] font-medium text-black mb-2" style="font-family: Poppins;">Price (Rp)</label>
                                        <input
                                            type="number"
                                            id="price"
                                            name="price"
                                            step="1"
                                            class="w-full px-4 py-3 border border-[#D9D9D9] rounded-lg focus:outline-none focus:border-[#F46448] text-black"
                                            style="font-family: Poppins;"
                                            placeholder="0"
                                            required
                                        >
                                        @error('price')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="stock" class="block text-[14px] font-medium text-black mb-2" style="font-family: Poppins;">Stock Quantity</label>
                                        <input
                                            type="number"
                                            id="stock"
                                            name="stock"
                                            class="w-full px-4 py-3 border border-[#D9D9D9] rounded-lg focus:outline-none focus:border-[#F46448] text-black"
                                            style="font-family: Poppins;"
                                            placeholder="0"
                                            required
                                        >
                                        @error('stock')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Unit -->
                                <div class="mb-6">
                                    <label for="unit" class="block text-[14px] font-medium text-black mb-2" style="font-family: Poppins;">Unit</label>
                                    <input
                                        type="text"
                                        id="unit"
                                        name="unit"
                                        class="w-full px-4 py-3 border border-[#D9D9D9] rounded-lg focus:outline-none focus:border-[#F46448] text-black"
                                        style="font-family: Poppins;"
                                        placeholder="e.g., kg, pcs, box"
                                        required
                                    >
                                    @error('unit')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Product Images -->
                                <div class="mb-6">
                                    <label for="images" class="block text-[14px] font-medium text-black mb-2" style="font-family: Poppins;">Product Image</label>
                                    <input
                                        type="file"
                                        id="images"
                                        name="image"
                                        accept="image/*"
                                        class="w-full px-4 py-3 border border-[#D9D9D9] rounded-lg focus:outline-none focus:border-[#F46448] text-black"
                                        style="font-family: Poppins;"
                                    >
                                    <p class="text-[#737373] text-sm mt-1">Upload product image (JPG, PNG, max 2MB)</p>
                                    @error('image')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Submit Button -->
                                <div class="flex gap-4">
                                    <button
                                        type="submit"
                                        class="px-8 py-3 bg-[#F46448] text-white rounded-lg font-medium hover:bg-[#D84A2F] transition-colors"
                                        style="font-family: Poppins;"
                                    >
                                        Add Listing
                                    </button>
                                    <button
                                        type="reset"
                                        class="px-8 py-3 bg-[#D9D9D9] text-black rounded-lg font-medium hover:bg-[#c9c9c9] transition-colors"
                                        style="font-family: Poppins;"
                                    >
                                        Reset
                                    </button>
                                </div>
                            </form>
                        </div>

                    @elseif($section === 'my-listing')
                        <!-- My Listings Section -->
                        <div class="bg-white rounded-lg p-8">
                            <!-- Success/Error Messages -->
                            @if(session('success'))
                                <div id="success-alert" class="mb-6 flex items-center gap-3 rounded-lg bg-green-50 p-4 text-green-800 border border-green-200">
                                    <svg class="size-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>{{ session('success') }}</span>
                                </div>
                            @endif

                            @if(session('error'))
                                <div id="error-alert" class="mb-6 flex items-center gap-3 rounded-lg bg-red-50 p-4 text-red-800 border border-red-200">
                                    <svg class="size-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>{{ session('error') }}</span>
                                </div>
                            @endif

                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl font-semibold text-black" style="font-family: Poppins;">My Listings</h3>
                                <a
                                    href="{{ route('seller.add-listing') }}"
                                    class="px-6 py-2 bg-[#F46448] text-white rounded-lg font-medium hover:bg-[#D84A2F] transition-colors"
                                    style="font-family: Poppins;"
                                >
                                    + Add New
                                </a>
                            </div>

                            <!-- Products Grid -->
                            @forelse($products ?? [] as $product)
                                <div class="border border-gray-200 rounded-lg p-6 mb-4 hover:shadow-md transition-shadow">
                                    <div class="flex gap-6">
                                        <!-- Product Image -->
                                        <div class="w-32 h-32 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                            @if($product->foto_produk)
                                                <img src="{{ asset('storage/' . $product->foto_produk) }}" alt="{{ $product->nama_produk }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            @endif
                                        </div>

                                        <!-- Product Info -->
                                        <div class="flex-1">
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <h4 class="text-[16px] font-semibold text-gray-800 mb-1" style="font-family: Poppins;">{{ $product->nama_produk }}</h4>
                                                    <p class="text-[12px] text-gray-500 mb-2" style="font-family: Poppins;">
                                                        <flux:icon.tag class="inline size-3 mr-1" />
                                                        {{ $product->kategori->nama_kategori ?? 'No Category' }}
                                                    </p>
                                                    <p class="text-[13px] text-gray-600 line-clamp-2" style="font-family: Poppins;">{{ $product->deskripsi_produk }}</p>
                                                </div>
                                                <span class="px-3 py-1 rounded-full text-[12px] font-medium
                                                    @if($product->stok > 10)
                                                        bg-green-100 text-green-800
                                                    @elseif($product->stok > 0)
                                                        bg-yellow-100 text-yellow-800
                                                    @else
                                                        bg-red-100 text-red-800
                                                    @endif"
                                                    style="font-family: Poppins;">
                                                    @if($product->stok > 0)
                                                        In Stock ({{ $product->stok }})
                                                    @else
                                                        Out of Stock
                                                    @endif
                                                </span>
                                            </div>

                                            <div class="mt-4 flex justify-between items-center">
                                                <div>
                                                    <p class="text-[14px] text-gray-600 mb-1" style="font-family: Poppins;">Price</p>
                                                    <p class="text-[20px] font-bold text-[#F46448]" style="font-family: Poppins;">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                                                </div>
                                                <div class="flex gap-2">
                                                    <form action="{{ route('seller.edit-listing', $product->id_produk) }}" method="GET" class="inline">
                                                        <button type="submit" class="px-4 py-2 border border-[#F46448] text-[#F46448] rounded-lg font-medium hover:bg-[#F46448] hover:text-white transition-colors" style="font-family: Poppins;">
                                                            Edit
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('seller.delete-listing', $product->id_produk) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="px-4 py-2 border border-red-500 text-red-500 rounded-lg font-medium hover:bg-red-500 hover:text-white transition-colors" style="font-family: Poppins;">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <!-- Empty State -->
                                <div class="text-center py-16 text-[#737373]">
                                    <svg class="size-20 mx-auto mb-4 text-[#D9D9D9]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                    </svg>
                                    <p class="text-lg mb-2" style="font-family: Poppins;">No listings yet</p>
                                    <p class="text-sm mb-6" style="font-family: Poppins;">Start by adding your first product listing</p>
                                    <a
                                        href="{{ route('seller.add-listing') }}"
                                        class="inline-block px-8 py-3 bg-[#F46448] text-white rounded-lg font-medium hover:bg-[#D84A2F] transition-colors"
                                        style="font-family: Poppins;"
                                    >
                                        Add Your First Listing
                                    </a>
                                </div>
                            @endforelse
                        </div>

                    @elseif($section === 'edit-listing')
                        <!-- Edit Listing Section -->
                        <div class="bg-white rounded-lg p-8">
                            <h3 class="text-xl font-semibold text-black mb-6" style="font-family: Poppins;">Edit Listing</h3>

                            <form method="POST" action="{{ route('seller.update-listing', $product->id_produk) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <!-- Product Name -->
                                <div class="mb-6">
                                    <label for="product_name" class="block text-[14px] font-medium text-black mb-2" style="font-family: Poppins;">Product Name</label>
                                    <input
                                        type="text"
                                        id="product_name"
                                        name="product_name"
                                        value="{{ old('product_name', $product->nama_produk) }}"
                                        class="w-full px-4 py-3 border border-[#D9D9D9] rounded-lg focus:outline-none focus:border-[#F46448] text-black"
                                        style="font-family: Poppins;"
                                        placeholder="Enter product name"
                                        required
                                    >
                                    @error('product_name')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Category -->
                                <div class="mb-6">
                                    <label for="category" class="block text-[14px] font-medium text-black mb-2" style="font-family: Poppins;">Category</label>
                                    <select
                                        id="category"
                                        name="category"
                                        class="w-full px-4 py-3 border border-[#D9D9D9] rounded-lg focus:outline-none focus:border-[#F46448] text-black"
                                        style="font-family: Poppins;"
                                        required
                                    >
                                        <option value="" class="text-gray-400">Select a category</option>
                                        @foreach(\App\Models\KategoriProduk::all() as $category)
                                            <option value="{{ $category->id_kategori_produk }}"
                                                {{ old('category', $product->id_kategori_produk) == $category->id_kategori_produk ? 'selected' : '' }}
                                                class="text-black">
                                                {{ $category->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Product Description -->
                                <div class="mb-6">
                                    <label for="description" class="block text-[14px] font-medium text-black mb-2" style="font-family: Poppins;">Description</label>
                                    <textarea
                                        id="description"
                                        name="description"
                                        rows="4"
                                        class="w-full px-4 py-3 border border-[#D9D9D9] rounded-lg focus:outline-none focus:border-[#F46448] text-black"
                                        style="font-family: Poppins;"
                                        placeholder="Enter product description"
                                        required
                                    >{{ old('description', $product->deskripsi_produk) }}</textarea>
                                    @error('description')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Price and Stock -->
                                <div class="grid grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <label for="price" class="block text-[14px] font-medium text-black mb-2" style="font-family: Poppins;">Price (Rp)</label>
                                        <input
                                            type="number"
                                            id="price"
                                            name="price"
                                            value="{{ old('price', $product->harga) }}"
                                            step="1"
                                            class="w-full px-4 py-3 border border-[#D9D9D9] rounded-lg focus:outline-none focus:border-[#F46448] text-black"
                                            style="font-family: Poppins;"
                                            placeholder="0"
                                            required
                                        >
                                        @error('price')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="stock" class="block text-[14px] font-medium text-black mb-2" style="font-family: Poppins;">Stock Quantity</label>
                                        <input
                                            type="number"
                                            id="stock"
                                            name="stock"
                                            value="{{ old('stock', $product->stok) }}"
                                            class="w-full px-4 py-3 border border-[#D9D9D9] rounded-lg focus:outline-none focus:border-[#F46448] text-black"
                                            style="font-family: Poppins;"
                                            placeholder="0"
                                            required
                                        >
                                        @error('stock')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Unit -->
                                <div class="mb-6">
                                    <label for="unit" class="block text-[14px] font-medium text-black mb-2" style="font-family: Poppins;">Unit</label>
                                    <input
                                        type="text"
                                        id="unit"
                                        name="unit"
                                        value="{{ old('unit', $product->satuan) }}"
                                        class="w-full px-4 py-3 border border-[#D9D9D9] rounded-lg focus:outline-none focus:border-[#F46448] text-black"
                                        style="font-family: Poppins;"
                                        placeholder="e.g., kg, pcs, box"
                                        required
                                    >
                                    @error('unit')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Current Image Preview -->
                                @if($product->foto_produk)
                                    <div class="mb-6">
                                        <label class="block text-[14px] font-medium text-black mb-2" style="font-family: Poppins;">Current Image</label>
                                        <img src="{{ asset('storage/' . $product->foto_produk) }}" alt="{{ $product->nama_produk }}" class="w-48 h-48 object-cover rounded-lg border border-gray-200">
                                    </div>
                                @endif

                                <!-- Product Image -->
                                <div class="mb-6">
                                    <label for="images" class="block text-[14px] font-medium text-black mb-2" style="font-family: Poppins;">Product Image {{ $product->foto_produk ? '(Upload new to replace)' : '' }}</label>
                                    <input
                                        type="file"
                                        id="images"
                                        name="image"
                                        accept="image/*"
                                        class="w-full px-4 py-3 border border-[#D9D9D9] rounded-lg focus:outline-none focus:border-[#F46448] text-black"
                                        style="font-family: Poppins;"
                                    >
                                    <p class="text-[#737373] text-sm mt-1">Upload product image (JPG, PNG, max 2MB)</p>
                                    @error('image')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Submit Buttons -->
                                <div class="flex gap-4">
                                    <button
                                        type="submit"
                                        class="px-8 py-3 bg-[#F46448] text-white rounded-lg font-medium hover:bg-[#D84A2F] transition-colors"
                                        style="font-family: Poppins;"
                                    >
                                        Update Listing
                                    </button>
                                    <a
                                        href="{{ route('seller.my-listing') }}"
                                        class="px-8 py-3 bg-[#D9D9D9] text-black rounded-lg font-medium hover:bg-[#c9c9c9] transition-colors"
                                        style="font-family: Poppins;"
                                    >
                                        Cancel
                                    </a>
                                </div>
                            </form>
                        </div>

                    @endif
                </div>
            </div>
        </div>
    </div>

    <x-layouts.app.footer />
        </div>
    </div>

    <script>
        // Auto-dismiss alerts after 5 seconds
        setTimeout(() => {
            const successAlert = document.getElementById('success-alert');
            const errorAlert = document.getElementById('error-alert');

            if (successAlert) {
                successAlert.style.transition = 'opacity 0.5s';
                successAlert.style.opacity = '0';
                setTimeout(() => successAlert.remove(), 500);
            }

            if (errorAlert) {
                errorAlert.style.transition = 'opacity 0.5s';
                errorAlert.style.opacity = '0';
                setTimeout(() => errorAlert.remove(), 500);
            }
        }, 5000);
    </script>
</x-layouts.app.header>
