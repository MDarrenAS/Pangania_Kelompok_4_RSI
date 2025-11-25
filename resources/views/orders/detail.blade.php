<x-layouts.app.header :title="'Order Details - Pangania'">
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-5xl mx-auto px-4">
            <!-- Back Button -->
            <a href="{{ route('profile.orders') }}" class="inline-flex items-center gap-2 text-[14px] text-gray-600 hover:text-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] mb-6" style="font-family: Poppins;">
                <flux:icon.arrow-left class="size-4" />
                Back to Orders
            </a>

            <!-- Order Header Card -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h1 class="text-[24px] font-bold text-gray-900" style="font-family: Poppins;">#{{ $order->id_pesanan }}</h1>
                        <p class="text-[14px] text-gray-600 mt-1" style="font-family: Poppins;">Order Placed: {{ $order->created_at->format('d M Y, H:i') }}</p>

                        @if(auth()->user()->isSeller())
                            <p class="text-[14px] text-gray-700 mt-2" style="font-family: Poppins;">
                                <span class="font-semibold">Buyer:</span> {{ $order->pembeli->akun->name ?? 'N/A' }}
                            </p>
                        @elseif(auth()->user()->isBuyer())
                            @php
                                $firstProduct = $order->detailPesanan->first();
                                $seller = $firstProduct ? $firstProduct->produk->penjual->akun ?? null : null;
                            @endphp
                            @if($seller)
                                <p class="text-[14px] text-gray-700 mt-2" style="font-family: Poppins;">
                                    <span class="font-semibold">Seller:</span> {{ $seller->name }}
                                </p>
                            @endif
                        @endif
                    </div>
                    <span class="px-4 py-2 rounded-full text-[13px] font-bold uppercase
                        @if(in_array($order->status_pesanan, ['Pending', 'Diproses', 'Processing']))
                            bg-yellow-100 text-yellow-700
                        @elseif(in_array($order->status_pesanan, ['Dikirim', 'Shipping']))
                            bg-blue-100 text-blue-700
                        @elseif(in_array($order->status_pesanan, ['Selesai', 'Completed']))
                            bg-green-100 text-green-700
                        @else
                            bg-red-100 text-red-700
                        @endif"
                        style="font-family: Poppins;">
                        {{ strtoupper(str_replace(['Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'], ['Order In Progress', 'Shipping', 'Completed', 'Cancelled'], $order->status_pesanan)) }}
                    </span>
                </div>

                <!-- Delivery Type Badge -->
                @if($order->pengiriman && $order->pengiriman->delivery_type === 'instant')
                    <div class="mt-3">
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-orange-500 text-white rounded-lg text-[13px] font-bold" style="font-family: Poppins;">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd" />
                            </svg>
                            INSTANT DELIVERY (10-30 minutes)
                        </div>
                    </div>
                @endif

                @if($order->pengiriman)
                    <!-- Order Progress -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <p class="text-[14px] font-semibold text-gray-900 mb-4" style="font-family: Poppins;">Order expected arrival {{ \Carbon\Carbon::parse($order->pengiriman->tanggal_estimasi)->format('d M, Y') }}</p>

                        <div class="relative">
                            <!-- Progress Bar -->
                            <div class="flex items-center justify-between mb-2">
                                @php
                                    $statuses = ['Order Placed', 'Packaging', 'On The Road', 'Delivered'];
                                    $currentIndex = 0;
                                    if(in_array($order->status_pesanan, ['Pending', 'Diproses', 'Processing'])) $currentIndex = 1;
                                    if($order->status_pesanan === 'Dikirim' || $order->status_pesanan === 'Shipping') $currentIndex = 2;
                                    if($order->status_pesanan === 'Selesai' || $order->status_pesanan === 'Completed') $currentIndex = 3;
                                @endphp

                                @foreach($statuses as $index => $status)
                                    <div class="flex flex-col items-center flex-1">
                                        <div class="w-12 h-12 rounded-full flex items-center justify-center mb-2
                                            @if($index <= $currentIndex)
                                                bg-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] text-white
                                            @else
                                                bg-gray-200 text-gray-400
                                            @endif">
                                            @if($index == 0)
                                                <flux:icon.clipboard-document-list class="size-6" />
                                            @elseif($index == 1)
                                                <flux:icon.cube class="size-6" />
                                            @elseif($index == 2)
                                                <flux:icon.truck class="size-6" />
                                            @else
                                                <flux:icon.check-badge class="size-6" />
                                            @endif
                                        </div>
                                        <p class="text-[12px] text-center @if($index <= $currentIndex) font-semibold text-gray-900 @else text-gray-500 @endif" style="font-family: Poppins;">{{ $status }}</p>
                                    </div>

                                    @if($index < count($statuses) - 1)
                                        <div class="flex-1 h-1 @if($index < $currentIndex) bg-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] @else bg-gray-200 @endif mx-2 mb-8"></div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Order Activity -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <h2 class="text-[18px] font-bold text-gray-900 mb-4" style="font-family: Poppins;">Order Activity</h2>

                <div class="space-y-4">
                    @forelse($order->activities as $activity)
                        @php
                            $info = $activity->activityTypeInfo;
                            $bgColor = $info['color'] === 'green' ? 'bg-green-100' : ($info['color'] === 'red' ? 'bg-red-100' : 'bg-blue-100');
                            $textColor = $info['color'] === 'green' ? 'text-green-600' : ($info['color'] === 'red' ? 'text-red-600' : 'text-blue-600');
                        @endphp

                        <div class="flex gap-4">
                            <div class="w-14 h-14 {{ $bgColor }} rounded-lg flex items-center justify-center flex-shrink-0">
                                @if($info['icon'] === 'check-circle')
                                    <flux:icon.check-circle class="size-7 {{ $textColor }}" />
                                @elseif($info['icon'] === 'user')
                                    <flux:icon.user class="size-7 {{ $textColor }}" />
                                @elseif($info['icon'] === 'location-marker')
                                    <flux:icon.map-pin class="size-7 {{ $textColor }}" />
                                @elseif($info['icon'] === 'truck')
                                    <svg class="size-7 {{ $textColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                                    </svg>
                                @elseif($info['icon'] === 'clipboard-check')
                                    <flux:icon.clipboard-document-check class="size-7 {{ $textColor }}" />
                                @elseif($info['icon'] === 'x-circle')
                                    <flux:icon.x-circle class="size-7 {{ $textColor }}" />
                                @endif
                            </div>
                            <div class="flex-1">
                                <p class="text-[14px] font-semibold text-gray-900" style="font-family: Poppins;">{{ $info['label'] }}</p>
                                <p class="text-[14px] text-gray-600 mt-1" style="font-family: Poppins;">{{ $activity->description }}</p>
                                <p class="text-[13px] text-gray-500 mt-1" style="font-family: Poppins;">{{ $activity->activity_timestamp->format('d M, Y \a\t g:i A') }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <p class="text-sm text-gray-500" style="font-family: Poppins;">No activity recorded yet for this order.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Products -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <h2 class="text-[18px] font-bold text-gray-900 mb-4" style="font-family: Poppins;">Product(s)</h2>

                <div class="space-y-4">
                    @foreach($order->detailPesanan as $item)
                        <div class="flex gap-4 pb-4 @if(!$loop->last) border-b border-gray-200 @endif">
                            <div class="w-24 h-24 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                @if($item->produk && $item->produk->foto_produk)
                                    <img src="{{ asset('storage/' . $item->produk->foto_produk) }}" alt="{{ $item->produk->nama_produk }}" class="w-full h-full object-cover rounded-lg">
                                @else
                                    <flux:icon.photo class="size-12 text-gray-400" />
                                @endif
                            </div>
                            <div class="flex-1">
                                <h3 class="text-[16px] font-semibold text-gray-900" style="font-family: Poppins;">{{ $item->produk->nama_produk ?? 'Product Unavailable' }}</h3>
                                <p class="text-[14px] text-gray-600 mt-1" style="font-family: Poppins;">{{ $item->produk->deskripsi_produk ?? '' }}</p>
                                <p class="text-[14px] text-gray-700 mt-2" style="font-family: Poppins;">
                                    <span class="font-medium">Price:</span> Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                </p>
                                <p class="text-[14px] text-gray-700" style="font-family: Poppins;">
                                    <span class="font-medium">Quantity:</span> x{{ $item->jumlah }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-[12px] text-gray-600" style="font-family: Poppins;">SUBTOTAL</p>
                                <p class="text-[20px] font-bold text-gray-900 mt-1" style="font-family: Poppins;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Billing & Shipping -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Billing Address -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-[16px] font-bold text-gray-900 mb-4" style="font-family: Poppins;">Billing Address</h2>
                    <div class="text-[14px] text-gray-700 space-y-1" style="font-family: Poppins;">
                        <p class="font-semibold">{{ $order->pembeli->akun->name ?? 'N/A' }}</p>
                        <p>{{ $order->pembeli->alamat ?? 'No address' }}</p>
                        <p>Phone Number: {{ $order->pembeli->akun->phone ?? 'N/A' }}</p>
                        <p>Email: {{ $order->pembeli->akun->email }}</p>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-[16px] font-bold text-gray-900 mb-4" style="font-family: Poppins;">Shipping Address</h2>
                    <div class="text-[14px] text-gray-700 space-y-1" style="font-family: Poppins;">
                        <p class="font-semibold">{{ $order->pembeli->akun->name ?? 'N/A' }}</p>
                        <p>{{ $order->pembeli->alamat ?? 'No address' }}</p>
                        @if($order->pengiriman)
                            <p class="mt-3 font-medium">Courier: {{ $order->pengiriman->kurir }}</p>
                            <p>Tracking: {{ $order->pengiriman->nomor_resi ?? 'N/A' }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-[16px] font-bold text-gray-900 mb-4" style="font-family: Poppins;">Order Summary</h2>

                <div class="space-y-2 text-[14px]" style="font-family: Poppins;">
                    <div class="flex justify-between text-gray-700">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($order->detailPesanan->sum('subtotal'), 0, ',', '.') }}</span>
                    </div>
                    @if($order->pengiriman)
                        <div class="flex justify-between text-gray-700">
                            <span>Shipping ({{ $order->pengiriman->kurir }})</span>
                            <span>Rp {{ number_format($order->pengiriman->biaya ?? 0, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="border-t border-gray-200 pt-2 mt-2"></div>
                    <div class="flex justify-between text-[18px] font-bold text-gray-900">
                        <span>Total</span>
                        <span>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if($order->pembayaran)
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <p class="text-[14px] text-gray-700" style="font-family: Poppins;">
                            <span class="font-medium">Payment Method:</span> {{ $order->pembayaran->metode_pembayaran ?? 'N/A' }}
                        </p>
                        <p class="text-[14px] text-gray-700 mt-1" style="font-family: Poppins;">
                            <span class="font-medium">Payment Status:</span>
                            <span class="@if($order->pembayaran->status_pembayaran === 'Paid' || $order->pembayaran->status_pembayaran === 'Lunas') text-green-600 @else text-yellow-600 @endif font-semibold">
                                {{ $order->pembayaran->status_pembayaran ?? 'N/A' }}
                            </span>
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <x-layouts.app.footer />
</x-layouts.app.header>
