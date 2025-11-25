<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Admin Dashboard - Pangania</title>
    <link rel="icon" href="{{ asset('images/LOGO 4.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-[#F8F9FA]">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-sm flex flex-col">
            <div class="p-6">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/LOGO 3.png') }}" alt="Pangania" class="h-10">
                </div>
            </div>

            <nav class="flex-1 px-4" style="font-family: Poppins;">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-[#737373] hover:bg-gray-50 rounded-lg mb-1">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span class="text-[14px]">Dashboard</span>
                </a>

                <a href="{{ route('admin.customers') }}" class="flex items-center gap-3 px-4 py-3 text-[#737373] hover:bg-gray-50 rounded-lg mb-1">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <span class="text-[14px]">Customers</span>
                </a>

                <a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-3 text-white bg-[#F46448] rounded-lg mb-1">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <span class="text-[14px]">Products</span>
                </a>

                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-3 text-[#737373] hover:bg-gray-50 rounded-lg mb-1">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <span class="text-[14px]">Orders</span>
                </a>

                <a href="{{ route('admin.validation.index') }}" class="flex items-center gap-3 px-4 py-3 text-[#737373] hover:bg-gray-50 rounded-lg mb-1">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-[14px]">Validation</span>
                </a>
            </nav>

            <div class="px-4 pb-6">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 px-4 py-3 text-[#737373] hover:bg-gray-50 rounded-lg w-full">
                        <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span class="text-[14px]">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-auto">
            <!-- Top Bar -->
            <header class="bg-white border-b border-gray-200 px-8 py-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-semibold text-black" style="font-family: Poppins;">Products</h1>

                    <div class="flex items-center gap-4">
                        <button class="p-2 hover:bg-gray-100 rounded-lg relative">
                            <svg class="size-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            <span class="absolute top-1 right-1 size-2 bg-[#F46448] rounded-full"></span>
                        </button>

                        <div class="flex items-center gap-3">
                            <div class="size-10 rounded-full bg-[#F46448] flex items-center justify-center text-white font-semibold">
                                A
                            </div>
                            <span class="text-[14px] font-medium" style="font-family: Poppins;">Admin</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <div class="p-8">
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

                <div class="bg-white rounded-lg shadow-sm">
                    <!-- Actions -->
                    <div class="border-b border-gray-200 px-6 py-4">
                        <form method="GET" action="{{ route('admin.products') }}" class="flex items-center gap-3">
                            <select name="stock" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 rounded-lg text-[14px] text-[#737373]" style="font-family: Poppins;">
                                <option value="">All Stock Status</option>
                                <option value="in_stock" {{ request('stock') === 'in_stock' ? 'selected' : '' }}>In Stock</option>
                                <option value="out_of_stock" {{ request('stock') === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                            </select>

                            <div class="flex-1 relative">
                                <svg class="size-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-[14px]" style="font-family: Poppins;">
                            </div>

                            <button type="submit" class="px-4 py-2 bg-[#F46448] text-white rounded-lg hover:bg-[#D84A2F] text-[14px]" style="font-family: Poppins;">
                                Search
                            </button>

                            @if(request('search') || request('stock'))
                                <a href="{{ route('admin.products') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-[14px]" style="font-family: Poppins;">
                                    Clear
                                </a>
                            @endif
                        </form>
                    </div>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full" style="font-family: Poppins;">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-3 px-6 text-[14px] font-semibold text-[#737373]">
                                        <input type="checkbox" class="rounded">
                                    </th>
                                    <th class="text-left py-3 px-6 text-[14px] font-semibold text-[#737373]">Product</th>
                                    <th class="text-left py-3 px-6 text-[14px] font-semibold text-[#737373]">Inventory</th>
                                    <th class="text-left py-3 px-6 text-[14px] font-semibold text-[#737373]">Unit</th>
                                    <th class="text-left py-3 px-6 text-[14px] font-semibold text-[#737373]">Price</th>
                                    <th class="text-left py-3 px-6 text-[14px] font-semibold text-[#737373]">Reviews</th>
                                    <th class="text-left py-3 px-6 text-[14px] font-semibold text-[#737373]">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-4 px-6">
                                        <input type="checkbox" class="rounded">
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            <div class="size-12 rounded bg-gray-100 flex items-center justify-center overflow-hidden">
                                                @if($product->foto_produk)
                                                    <img src="{{ asset('storage/' . $product->foto_produk) }}" alt="{{ $product->nama_produk }}" class="w-full h-full object-cover">
                                                @else
                                                    <svg class="size-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="text-[14px] text-black font-medium">{{ $product->nama_produk }}</div>
                                                <div class="text-[12px] text-[#737373]">{{ $product->kategori->nama_kategori ?? 'N/A' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        @if($product->stok > 0)
                                            <span class="text-[14px] text-black">{{ $product->stok }} in stock</span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-[12px] font-medium bg-gray-100 text-gray-700">Out of Stock</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 text-[14px] text-[#737373]">
                                        {{ $product->satuan ?? 'N/A' }}
                                    </td>
                                    <td class="py-4 px-6 text-[14px] text-black font-medium">
                                        Rp {{ number_format($product->harga, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-6 text-[14px] text-[#737373]">
                                        {{ $product->reviews->count() }} reviews
                                    </td>
                                    <td class="py-4 px-6">
                                        <form action="{{ route('admin.products.destroy', $product->id_produk) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">
                                                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-8 px-6 text-center text-[14px] text-[#737373]">
                                        No products yet.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="flex gap-2">
                                @if($products->onFirstPage())
                                    <button disabled class="px-3 py-2 border border-gray-300 rounded-lg text-[#737373] opacity-50">←</button>
                                @else
                                    <a href="{{ $products->previousPageUrl() }}" class="px-3 py-2 border border-gray-300 rounded-lg text-[#737373] hover:bg-gray-50">←</a>
                                @endif

                                @foreach($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                    @if($page == $products->currentPage())
                                        <button class="px-3 py-2 bg-[#F46448] text-white rounded-lg">{{ $page }}</button>
                                    @else
                                        <a href="{{ $url }}" class="px-3 py-2 border border-gray-300 rounded-lg text-[#737373] hover:bg-gray-50">{{ $page }}</a>
                                    @endif
                                @endforeach

                                @if($products->hasMorePages())
                                    <a href="{{ $products->nextPageUrl() }}" class="px-3 py-2 border border-gray-300 rounded-lg text-[#737373] hover:bg-gray-50">→</a>
                                @else
                                    <button disabled class="px-3 py-2 border border-gray-300 rounded-lg text-[#737373] opacity-50">→</button>
                                @endif
                            </div>

                            <span class="text-[14px] text-[#737373]" style="font-family: Poppins;">{{ $products->total() }} Results</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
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
</body>
</html>
