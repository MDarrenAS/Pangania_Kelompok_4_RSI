<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order - Admin Dashboard - Pangania</title>
    <link rel="icon" href="{{ asset('images/LOGO 4.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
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

                <a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-3 text-[#737373] hover:bg-gray-50 rounded-lg mb-1">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <span class="text-[14px]">Products</span>
                </a>

                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-3 text-white bg-[#F46448] rounded-lg mb-1">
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
                        <span class="text-[14px]" style="font-family: Poppins;">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-auto">
            <!-- Top Bar -->
            <header class="bg-white border-b border-gray-200 px-8 py-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-semibold text-black" style="font-family: Poppins;">Edit Order #{{ $order->id_pesanan }}</h1>

                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50" style="font-family: Poppins;">
                            Back to Orders
                        </a>

                        <button class="p-2 hover:bg-gray-100 rounded-lg relative">
                            <svg class="size-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            <span class="absolute top-3 right-3 size-2 bg-[#F46448] rounded-full"></span>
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

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Order Status Form -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-lg shadow p-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-6" style="font-family: Poppins;">Order Status</h2>

                            <form method="POST" action="{{ route('admin.orders.update', $order->id_pesanan) }}">
                                @csrf
                                @method('PATCH')

                                <div class="mb-6">
                                    <label for="status_pesanan" class="block text-sm font-medium text-gray-700 mb-2" style="font-family: Poppins;">Current Status</label>
                                    <select id="status_pesanan" name="status_pesanan" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F46448] focus:border-transparent" style="font-family: Poppins;">
                                        <option value="Pending" {{ $order->status_pesanan === 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="Diproses" {{ $order->status_pesanan === 'Diproses' ? 'selected' : '' }}>Diproses (Processing)</option>
                                        <option value="Dikirim" {{ $order->status_pesanan === 'Dikirim' ? 'selected' : '' }}>Dikirim (Shipping)</option>
                                        <option value="Selesai" {{ $order->status_pesanan === 'Selesai' ? 'selected' : '' }}>Selesai (Completed)</option>
                                        <option value="Dibatalkan" {{ $order->status_pesanan === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan (Cancelled)</option>
                                    </select>
                                    @error('status_pesanan')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                                    <h3 class="text-sm font-semibold text-blue-900 mb-2" style="font-family: Poppins;">Status Guide:</h3>
                                    <ul class="text-sm text-blue-800 space-y-1" style="font-family: Poppins;">
                                        <li><strong>Pending:</strong> Order received, waiting for confirmation</li>
                                        <li><strong>Diproses:</strong> Order confirmed and being prepared</li>
                                        <li><strong>Dikirim:</strong> Order is on the way to customer</li>
                                        <li><strong>Selesai:</strong> Order delivered successfully</li>
                                        <li><strong>Dibatalkan:</strong> Order cancelled</li>
                                    </ul>
                                </div>

                                <button type="submit" class="w-full px-6 py-3 bg-[#F46448] text-white rounded-lg font-semibold hover:bg-[#D84A2F] transition-colors" style="font-family: Poppins;">
                                    Update Order Status
                                </button>
                            </form>
                        </div>

                        <!-- Order Items -->
                        <div class="bg-white rounded-lg shadow p-6 mt-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-4" style="font-family: Poppins;">Order Items</h2>
                            <div class="space-y-4">
                                @foreach($order->detailPesanan as $item)
                                    <div class="flex gap-4 pb-4 border-b border-gray-200">
                                        <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center overflow-hidden">
                                            @if($item->produk && $item->produk->foto_produk)
                                                <img src="{{ asset('storage/' . $item->produk->foto_produk) }}" alt="{{ $item->produk->nama_produk }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="size-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="text-sm font-semibold text-gray-900" style="font-family: Poppins;">{{ $item->produk->nama_produk ?? 'Product Unavailable' }}</h3>
                                            <p class="text-sm text-gray-600 mt-1" style="font-family: Poppins;">Qty: {{ $item->jumlah }} x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</p>
                                            <p class="text-sm font-semibold text-gray-900 mt-1" style="font-family: Poppins;">Subtotal: Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <div class="flex justify-between items-center">
                                    <span class="text-lg font-bold text-gray-900" style="font-family: Poppins;">Total</span>
                                    <span class="text-lg font-bold text-[#F46448]" style="font-family: Poppins;">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Information -->
                    <div class="space-y-6">
                        <!-- Customer Info -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h2 class="text-lg font-bold text-gray-900 mb-4" style="font-family: Poppins;">Customer Information</h2>
                            <div class="space-y-2 text-sm" style="font-family: Poppins;">
                                <p><strong>Name:</strong> {{ $order->pembeli->akun->name ?? 'N/A' }}</p>
                                <p><strong>Email:</strong> {{ $order->pembeli->akun->email ?? 'N/A' }}</p>
                                <p><strong>Phone:</strong> {{ $order->pembeli->akun->phone ?? 'N/A' }}</p>
                                <p><strong>Address:</strong> {{ $order->pembeli->alamat ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <!-- Shipping Info -->
                        @if($order->pengiriman)
                            <div class="bg-white rounded-lg shadow p-6">
                                <h2 class="text-lg font-bold text-gray-900 mb-4" style="font-family: Poppins;">Shipping Information</h2>
                                <div class="space-y-2 text-sm" style="font-family: Poppins;">
                                    <p><strong>Courier:</strong> {{ $order->pengiriman->kurir }}</p>
                                    <p><strong>Tracking:</strong> {{ $order->pengiriman->nomor_resi ?? 'N/A' }}</p>
                                    <p><strong>Status:</strong> {{ $order->pengiriman->status_pengiriman }}</p>
                                    <p><strong>Est. Arrival:</strong> {{ \Carbon\Carbon::parse($order->pengiriman->tanggal_estimasi)->format('d M Y') }}</p>
                                </div>
                            </div>
                        @endif

                        <!-- Payment Info -->
                        @if($order->pembayaran)
                            <div class="bg-white rounded-lg shadow p-6">
                                <h2 class="text-lg font-bold text-gray-900 mb-4" style="font-family: Poppins;">Payment Information</h2>

                                <form method="POST" action="{{ route('admin.orders.update-payment', $order->id_pesanan) }}" class="space-y-4">
                                    @csrf
                                    @method('PATCH')

                                    <div class="space-y-2 text-sm" style="font-family: Poppins;">
                                        <p><strong>Method:</strong> {{ $order->pembayaran->metode_pembayaran }}</p>
                                        <p><strong>Amount:</strong> Rp {{ number_format($order->pembayaran->jumlah_pembayaran ?? 0, 0, ',', '.') }}</p>
                                    </div>

                                    <div>
                                        <label for="payment_status" class="block text-sm font-medium text-gray-700 mb-2" style="font-family: Poppins;">Payment Status</label>
                                        <select id="payment_status" name="payment_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F46448] focus:border-transparent text-sm" style="font-family: Poppins;">
                                            <option value="Pending" {{ $order->pembayaran->status_pembayaran === 'Pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="Paid" {{ $order->pembayaran->status_pembayaran === 'Paid' ? 'selected' : '' }}>Paid</option>
                                            <option value="Lunas" {{ $order->pembayaran->status_pembayaran === 'Lunas' ? 'selected' : '' }}>Lunas (Paid in Full)</option>
                                            <option value="Failed" {{ $order->pembayaran->status_pembayaran === 'Failed' ? 'selected' : '' }}>Failed</option>
                                            <option value="Refunded" {{ $order->pembayaran->status_pembayaran === 'Refunded' ? 'selected' : '' }}>Refunded</option>
                                        </select>
                                    </div>

                                    <button type="submit" class="w-full px-4 py-2 bg-[#F46448] text-white rounded-lg font-medium hover:bg-[#D84A2F] transition-colors text-sm" style="font-family: Poppins;">
                                        Update Payment Status
                                    </button>
                                </form>
                            </div>
                        @endif

                        <!-- Order Details -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h2 class="text-lg font-bold text-gray-900 mb-4" style="font-family: Poppins;">Order Details</h2>
                            <div class="space-y-2 text-sm" style="font-family: Poppins;">
                                <p><strong>Order ID:</strong> {{ $order->id_pesanan }}</p>
                                <p><strong>Order Date:</strong> {{ $order->created_at->format('d M Y, H:i') }}</p>
                                <p><strong>Last Updated:</strong> {{ $order->updated_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>

                        <!-- Order Activities -->
                        <div class="bg-white rounded-lg shadow-sm p-6" x-data="{ showAddForm: false, editingId: null }">
                            <div class="flex items-center justify-between mb-6">
                                <h2 class="text-xl font-bold text-gray-900" style="font-family: Poppins;">Order Activities</h2>
                                <button @click="showAddForm = !showAddForm" type="button" class="px-4 py-2 bg-[#F46448] text-white rounded-lg font-medium hover:bg-[#D84A2F] transition-colors flex items-center gap-2" style="font-family: Poppins;">
                                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Add Activity
                                </button>
                            </div>

                            @if(session('success'))
                                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                                    <span class="block sm:inline">{{ session('success') }}</span>
                                </div>
                            @endif

                            <!-- Add Activity Form -->
                            <div x-show="showAddForm" x-cloak class="mb-6 p-6 bg-gray-50 rounded-lg border border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4" style="font-family: Poppins;">Add New Activity</h3>
                                <form action="{{ route('admin.orders.activities.store', $order->id_pesanan) }}" method="POST" class="space-y-4">
                                    @csrf
                                    <div>
                                        <label for="activity_type" class="block text-sm font-medium text-gray-700 mb-2" style="font-family: Poppins;">Activity Type</label>
                                        <select id="activity_type" name="activity_type" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F46448] focus:border-transparent" style="font-family: Poppins;" required>
                                            <option value="">Select Activity Type</option>
                                            @foreach($activityTypes as $key => $type)
                                                <option value="{{ $key }}">{{ $type['label'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2" style="font-family: Poppins;">Description</label>
                                        <input type="text" id="description" name="description" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F46448] focus:border-transparent" style="font-family: Poppins;" placeholder="e.g., Package arrived at sorting facility" required>
                                    </div>

                                    <div>
                                        <label for="activity_timestamp" class="block text-sm font-medium text-gray-700 mb-2" style="font-family: Poppins;">Date & Time</label>
                                        <input type="datetime-local" id="activity_timestamp" name="activity_timestamp" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F46448] focus:border-transparent" style="font-family: Poppins;" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                                    </div>

                                    <div class="flex gap-3 pt-2">
                                        <button type="submit" class="px-6 py-3 bg-[#F46448] text-white rounded-lg font-semibold hover:bg-[#D84A2F] transition-colors" style="font-family: Poppins;">
                                            Save Activity
                                        </button>
                                        <button type="button" @click="showAddForm = false" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300 transition-colors" style="font-family: Poppins;">
                                            Cancel
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Activities List -->
                            <div class="space-y-4">
                                @forelse($order->activities as $activity)
                                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow" x-data="{ editing: false }">
                                        <!-- View Mode -->
                                        <div x-show="!editing" class="flex items-start gap-4">
                                            <div class="flex-shrink-0">
                                                @php
                                                    $info = $activity->activityTypeInfo;
                                                    $iconColor = $info['color'] === 'green' ? 'text-green-600' : ($info['color'] === 'red' ? 'text-red-600' : 'text-blue-600');
                                                @endphp
                                                <div class="size-10 rounded-full bg-{{ $info['color'] }}-100 flex items-center justify-center">
                                                    @if($info['icon'] === 'check-circle')
                                                        <svg class="size-6 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                    @elseif($info['icon'] === 'user')
                                                        <svg class="size-6 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                        </svg>
                                                    @elseif($info['icon'] === 'location-marker')
                                                        <svg class="size-6 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        </svg>
                                                    @elseif($info['icon'] === 'truck')
                                                        <svg class="size-6 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                                                        </svg>
                                                    @elseif($info['icon'] === 'clipboard-check')
                                                        <svg class="size-6 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                                        </svg>
                                                    @elseif($info['icon'] === 'x-circle')
                                                        <svg class="size-6 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="flex-1">
                                                <div class="flex items-start justify-between">
                                                    <div>
                                                        <h4 class="text-sm font-semibold text-gray-900" style="font-family: Poppins;">{{ $info['label'] }}</h4>
                                                        <p class="text-sm text-gray-600 mt-1" style="font-family: Poppins;">{{ $activity->description }}</p>
                                                        <p class="text-xs text-gray-500 mt-2" style="font-family: Poppins;">{{ $activity->activity_timestamp->format('d M Y, H:i') }}</p>
                                                    </div>
                                                    <div class="flex gap-2">
                                                        <button type="button" @click="editing = true" class="text-blue-600 hover:text-blue-800">
                                                            <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                            </svg>
                                                        </button>
                                                        <form action="{{ route('admin.orders.activities.delete', [$order->id_pesanan, $activity->id]) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this activity?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-red-600 hover:text-red-800">
                                                                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Edit Mode -->
                                        <div x-show="editing" x-cloak>
                                            <form action="{{ route('admin.orders.activities.update', [$order->id_pesanan, $activity->id]) }}" method="POST" class="space-y-4">
                                                @csrf
                                                @method('PATCH')

                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-2" style="font-family: Poppins;">Activity Type</label>
                                                    <select name="activity_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F46448]" style="font-family: Poppins;" required>
                                                        @foreach($activityTypes as $key => $type)
                                                            <option value="{{ $key }}" {{ $activity->activity_type === $key ? 'selected' : '' }}>{{ $type['label'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-2" style="font-family: Poppins;">Description</label>
                                                    <input type="text" name="description" value="{{ $activity->description }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F46448]" style="font-family: Poppins;" required>
                                                </div>

                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-2" style="font-family: Poppins;">Date & Time</label>
                                                    <input type="datetime-local" name="activity_timestamp" value="{{ $activity->activity_timestamp->format('Y-m-d\TH:i') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F46448]" style="font-family: Poppins;" required>
                                                </div>

                                                <div class="flex gap-3">
                                                    <button type="submit" class="px-4 py-2 bg-[#F46448] text-white rounded-lg font-medium hover:bg-[#D84A2F]" style="font-family: Poppins;">
                                                        Update
                                                    </button>
                                                    <button type="button" @click="editing = false" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-medium hover:bg-gray-300" style="font-family: Poppins;">
                                                        Cancel
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-8">
                                        <svg class="mx-auto size-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                        </svg>
                                        <p class="mt-2 text-sm text-gray-500" style="font-family: Poppins;">No activities yet. Add your first activity to track this order.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</body>
</html>
