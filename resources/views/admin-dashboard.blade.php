<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin</title>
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
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-white bg-[#F46448] rounded-lg mb-1">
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

                <a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-3 text-[#737373] hover:bg-gray-50 rounded-lg mb-1">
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
                    <h1 class="text-2xl font-semibold text-black" style="font-family: Poppins;">Dashboard</h1>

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
                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-lg p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-[#5A607F] text-[10px] font-normal mb-1" style="font-family: Inter;">Total Revenue</p>
                                <h3 class="text-3xl font-bold text-[#F46448] mb-1" style="font-family: Inter;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                                <span class="text-[#06A561] text-[10px]" style="font-family: Inter;">↑ {{ $revenueChange }}</span>
                            </div>
                            <div class="bg-[#FEF0ED] p-3 rounded-full">
                                <svg class="size-6 text-[#F46448]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-[#5A607F] text-[10px] font-normal mb-1" style="font-family: Inter;">Orders</p>
                                <h3 class="text-3xl font-bold text-[#F46448] mb-1" style="font-family: Inter;">{{ number_format($totalOrders) }}</h3>
                                <span class="text-[#06A561] text-[10px]" style="font-family: Inter;">↑ {{ $ordersChange }}</span>
                            </div>
                            <div class="bg-[#FEF0ED] p-3 rounded-full">
                                <svg class="size-6 text-[#F46448]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-[#5A607F] text-[10px] font-normal mb-1" style="font-family: Inter;">Total Users</p>
                                <h3 class="text-3xl font-bold text-[#F46448] mb-1" style="font-family: Inter;">{{ number_format($totalUsers) }}</h3>
                                <span class="text-[#F0142F] text-[10px]" style="font-family: Inter;">All time</span>
                            </div>
                            <div class="bg-[#FEF0ED] p-3 rounded-full">
                                <svg class="size-6 text-[#F46448]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-[#5A607F] text-[10px] font-normal mb-1" style="font-family: Inter;">New Users</p>
                                <h3 class="text-3xl font-bold text-[#F46448] mb-1" style="font-family: Inter;">{{ number_format($newUsersThisMonth) }}</h3>
                                <span class="text-[#06A561] text-[10px]" style="font-family: Inter;">↑ {{ $usersChange }}</span>
                            </div>
                            <div class="bg-[#FEF0ED] p-3 rounded-full">
                                <svg class="size-6 text-[#F46448]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders Table -->
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h2 class="text-xl font-semibold text-black" style="font-family: Poppins;">Recent Orders</h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full" style="font-family: Poppins;">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-3 px-4 text-[14px] font-semibold text-[#737373]">Order ID</th>
                                    <th class="text-left py-3 px-4 text-[14px] font-semibold text-[#737373]">Customer</th>
                                    <th class="text-left py-3 px-4 text-[14px] font-semibold text-[#737373]">Product</th>
                                    <th class="text-left py-3 px-4 text-[14px] font-semibold text-[#737373]">Amount</th>
                                    <th class="text-left py-3 px-4 text-[14px] font-semibold text-[#737373]">Status</th>
                                    <th class="text-left py-3 px-4 text-[14px] font-semibold text-[#737373]">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders as $order)
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-4 px-4 text-[14px] text-black">{{ $order->id_pesanan }}</td>
                                    <td class="py-4 px-4 text-[14px] text-black">{{ $order->pembeli->akun->name ?? 'N/A' }}</td>
                                    <td class="py-4 px-4 text-[14px] text-[#737373]">
                                        {{ $order->detailPesanan->first()?->produk->nama_produk ?? 'Multiple Items' }}
                                        @if($order->detailPesanan->count() > 1)
                                            <span class="text-xs text-gray-400">(+{{ $order->detailPesanan->count() - 1 }})</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-[14px] text-black font-medium">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                    <td class="py-4 px-4">
                                        <span class="px-3 py-1 rounded-full text-[12px] font-medium
                                            @if(in_array($order->status_pesanan, ['Selesai', 'Completed'])) bg-green-100 text-green-700
                                            @elseif(in_array($order->status_pesanan, ['Pending', 'Diproses'])) bg-yellow-100 text-yellow-700
                                            @elseif(in_array($order->status_pesanan, ['Dikirim', 'Shipping', 'Processing'])) bg-blue-100 text-blue-700
                                            @else bg-gray-100 text-gray-700
                                            @endif">{{ $order->status_pesanan }}</span>
                                    </td>
                                    <td class="py-4 px-4 text-[14px] text-[#737373]">{{ $order->tanggal_pesanan->format('M d, Y') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-8 px-4 text-center text-[14px] text-[#737373]">
                                        No orders yet. Orders will appear here once created.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
