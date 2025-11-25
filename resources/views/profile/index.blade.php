<x-layouts.app.header :title="__('My Profile - Pangania')">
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
                        @if(($section ?? 'profile') === 'profile')
                            Manage your profile
                        @elseif($section === 'orders')
                            My Orders
                        @elseif($section === 'notifications')
                            Notifications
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
                        <!-- My Profile -->
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-4 {{ request()->routeIs('profile.edit') || request()->routeIs('profile.index') ? (auth()->user()->isSeller() || auth()->user()->isAdmin() ? 'text-[#F46448]' : 'text-[#078080]') : 'text-[#737373]' }}">
                            <flux:icon.home class="size-6" />
                            <span class="text-[14px] font-bold leading-6 tracking-[0.2px]" style="font-family: Poppins;">My Profile</span>
                        </a>

                        <!-- My Orders -->
                        <a href="{{ route('profile.orders') }}" class="flex items-center gap-4 {{ request()->routeIs('profile.orders') ? (auth()->user()->isSeller() || auth()->user()->isAdmin() ? 'text-[#F46448]' : 'text-[#078080]') : 'text-[#737373]' }}">
                            <flux:icon.shopping-bag class="size-6" />
                            <span class="text-[14px] font-bold leading-6 tracking-[0.2px]" style="font-family: Poppins;">My Orders</span>
                        </a>

                        <!-- Notification -->
                        <a href="{{ route('profile.notifications') }}" class="flex items-center gap-4 {{ request()->routeIs('profile.notifications') ? (auth()->user()->isSeller() || auth()->user()->isAdmin() ? 'text-[#F46448]' : 'text-[#078080]') : 'text-[#737373]' }}">
                            <flux:icon.bell class="size-6" />
                            <span class="text-[14px] font-bold leading-6 tracking-[0.2px]" style="font-family: Poppins;">Notification</span>
                        </a>
                    </div>
                </div>

                <!-- Profile Form -->
                <div class="flex-1 bg-white p-12">
                    @if(($section ?? 'profile') === 'profile')
                        <!-- My Profile Section -->
                        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="flex gap-12">
                            @csrf
                            @method('PATCH')

                            <!-- Left Column - Profile Picture -->
                            <div class="flex flex-col items-center gap-6">
                                <div class="h-[213px] w-[213px] overflow-hidden rounded-full bg-[#D9D9D9]">
                                    @if(auth()->user()->profile_photo_path)
                                        <img src="{{ auth()->user()->profile_photo_url }}" alt="Profile" class="h-full w-full object-cover" />
                                    @endif
                                </div>
                                <button type="button" class="rounded-md bg-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] px-12 py-4 text-[14px] font-bold leading-[22px] tracking-[0.2px] text-white" style="font-family: Poppins;">
                                    Choose Image
                                </button>
                            </div>

                            <!-- Right Column - Form Fields -->
                            <div class="flex-1 space-y-8">
                                <!-- Username -->
                                <div class="flex items-center gap-8">
                                    <label class="w-24 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373]" style="font-family: Poppins;">Username :</label>
                                    <input
                                        type="text"
                                        name="username"
                                        value="{{ old('username', auth()->user()->username ?? auth()->user()->name) }}"
                                        class="flex-1 rounded-md border border-[#E6E6E6] bg-[#F9F9F9] px-5 py-3 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373] focus:border-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] focus:outline-none"
                                        style="font-family: Poppins;"
                                    />
                                </div>

                                <!-- Name -->
                                <div class="flex items-center gap-8">
                                    <label class="w-24 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373]" style="font-family: Poppins;">Name :</label>
                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ old('name', auth()->user()->name) }}"
                                        class="flex-1 rounded-md border border-[#E6E6E6] bg-[#F9F9F9] px-5 py-3 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373] focus:border-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] focus:outline-none"
                                        style="font-family: Poppins;"
                                    />
                                </div>

                                <!-- Email -->
                                <div class="flex items-center gap-8">
                                    <label class="w-24 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373]" style="font-family: Poppins;">Email :</label>
                                    <input
                                        type="email"
                                        name="email"
                                        value="{{ old('email', auth()->user()->email) }}"
                                        class="flex-1 rounded-md border border-[#E6E6E6] bg-[#F9F9F9] px-5 py-3 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373] focus:border-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] focus:outline-none"
                                        style="font-family: Poppins;"
                                    />
                                </div>

                                <!-- Phone No. -->
                                <div class="flex items-center gap-8">
                                    <label class="w-24 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373]" style="font-family: Poppins;">Phone No. :</label>
                                    <input
                                        type="text"
                                        name="phone"
                                        value="{{ old('phone', auth()->user()->isBuyer() ? (auth()->user()->pembeli->nomor_telepon_usaha ?? '') : (auth()->user()->isSeller() ? (auth()->user()->penjual->nomor_telepon ?? '') : '')) }}"
                                        class="flex-1 rounded-md border border-[#E6E6E6] bg-[#F9F9F9] px-5 py-3 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373] focus:border-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] focus:outline-none"
                                        style="font-family: Poppins;"
                                        placeholder="+62 819 4760 3999"
                                    />
                                </div>

                                <!-- Address -->
                                <div class="flex items-center gap-8">
                                    <label class="w-24 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373]" style="font-family: Poppins;">Address :</label>
                                    <input
                                        type="text"
                                        name="address"
                                        value="{{ old('address', auth()->user()->isBuyer() ? (auth()->user()->pembeli->alamat_pengiriman_default ?? '') : (auth()->user()->isSeller() ? (auth()->user()->penjual->alamat_usaha ?? '') : '')) }}"
                                        class="flex-1 rounded-md border border-[#E6E6E6] bg-[#F9F9F9] px-5 py-3 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373] focus:border-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] focus:outline-none"
                                        style="font-family: Poppins;"
                                        placeholder="Jln Agung"
                                    />
                                </div>

                                <!-- Province -->
                                <div class="flex items-center gap-8">
                                    <label class="w-24 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373]" style="font-family: Poppins;">Province :</label>
                                    <input
                                        type="text"
                                        name="province"
                                        value="{{ old('province', auth()->user()->isBuyer() ? auth()->user()->pembeli->province ?? '' : (auth()->user()->isSeller() ? auth()->user()->penjual->province ?? '' : '')) }}"
                                        class="flex-1 rounded-md border border-[#E6E6E6] bg-[#F9F9F9] px-5 py-3 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373] focus:border-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] focus:outline-none"
                                        style="font-family: Poppins;"
                                        placeholder="DKI Jakarta"
                                    />
                                </div>

                                <!-- City -->
                                <div class="flex items-center gap-8">
                                    <label class="w-24 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373]" style="font-family: Poppins;">City :</label>
                                    <input
                                        type="text"
                                        name="city"
                                        value="{{ old('city', auth()->user()->isBuyer() ? auth()->user()->pembeli->city_regency ?? '' : (auth()->user()->isSeller() ? auth()->user()->penjual->city_regency ?? '' : '')) }}"
                                        class="flex-1 rounded-md border border-[#E6E6E6] bg-[#F9F9F9] px-5 py-3 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373] focus:border-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] focus:outline-none"
                                        style="font-family: Poppins;"
                                        placeholder="Jakarta Selatan"
                                    />
                                </div>

                                <!-- Shop Name (only for buyers/sellers) -->
                                @if(auth()->user()->role === 'buyer' || auth()->user()->role === 'seller')
                                <div class="flex items-center gap-8">
                                    <label class="w-24 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373]" style="font-family: Poppins;">Shop Name:</label>
                                    <input
                                        type="text"
                                        name="shop_name"
                                        value="{{ old('shop_name', auth()->user()->isSeller() ? (auth()->user()->penjual->nama_toko ?? auth()->user()->penjual->nama_usaha ?? '') : '') }}"
                                        class="flex-1 rounded-md border border-[#E6E6E6] bg-[#F9F9F9] px-5 py-3 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373] focus:border-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] focus:outline-none"
                                        style="font-family: Poppins;"
                                        placeholder="Resto Lezat 67"
                                    />
                                </div>
                                @endif

                                <!-- Change Password Section -->
                                <div class="pt-6 border-t border-gray-200">
                                    <h3 class="text-[18px] font-semibold text-black mb-6" style="font-family: Poppins;">Change Password</h3>

                                    <!-- Current Password -->
                                    <div class="flex items-center gap-8 mb-6">
                                        <label class="w-32 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373]" style="font-family: Poppins;">Current Password :</label>
                                        <input
                                            type="password"
                                            name="current_password"
                                            class="flex-1 rounded-md border border-[#E6E6E6] bg-[#F9F9F9] px-5 py-3 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373] focus:border-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] focus:outline-none"
                                            style="font-family: Poppins;"
                                        />
                                    </div>

                                    <!-- New Password -->
                                    <div class="flex items-center gap-8 mb-6">
                                        <label class="w-32 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373]" style="font-family: Poppins;">New Password :</label>
                                        <input
                                            type="password"
                                            name="password"
                                            class="flex-1 rounded-md border border-[#E6E6E6] bg-[#F9F9F9] px-5 py-3 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373] focus:border-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] focus:outline-none"
                                            style="font-family: Poppins;"
                                        />
                                    </div>

                                    <!-- Confirm Password -->
                                    <div class="flex items-center gap-8">
                                        <label class="w-32 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373]" style="font-family: Poppins;">Confirm Password :</label>
                                        <input
                                            type="password"
                                            name="password_confirmation"
                                            class="flex-1 rounded-md border border-[#E6E6E6] bg-[#F9F9F9] px-5 py-3 text-[14px] font-normal leading-7 tracking-[0.2px] text-[#737373] focus:border-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] focus:outline-none"
                                            style="font-family: Poppins;"
                                        />
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex justify-between items-center pt-6">
                                    <button type="submit" class="rounded-md bg-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] px-12 py-3 text-[15px] font-semibold text-white" style="font-family: Poppins;">
                                        Save Changes
                                    </button>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="rounded-full bg-[#FF3A44] px-12 py-3 text-[15px] font-medium text-white" style="font-family: Poppins;">
                                            Log Out
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </form>
                    @elseif($section === 'orders')
                        <!-- My Orders Section -->
                        <div class="space-y-6" x-data="{ activeTab: 'ongoing' }">
                            <!-- Tabs -->
                            <div class="flex gap-4 border-b border-gray-200">
                                <button
                                    @click="activeTab = 'ongoing'"
                                    :class="activeTab === 'ongoing'
                                        ? 'text-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] border-b-2 border-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}]'
                                        : 'text-[#737373] border-b-2 border-transparent'"
                                    class="px-6 py-3 text-[14px] font-semibold transition-colors"
                                    style="font-family: Poppins;">
                                    Ongoing Orders
                                </button>
                                <button
                                    @click="activeTab = 'past'"
                                    :class="activeTab === 'past'
                                        ? 'text-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] border-b-2 border-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}]'
                                        : 'text-[#737373] border-b-2 border-transparent'"
                                    class="px-6 py-3 text-[14px] font-semibold transition-colors"
                                    style="font-family: Poppins;">
                                    Past Orders
                                </button>
                            </div>

                            <!-- Ongoing Orders Tab -->
                            <div x-show="activeTab === 'ongoing'" class="space-y-4">
                                @forelse($ongoingOrders ?? [] as $order)
                                    <a href="{{ route('orders.show', $order->id_pesanan) }}" class="block border border-gray-200 rounded-lg p-6 hover:shadow-lg hover:border-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}] transition-all cursor-pointer">
                                        <div class="flex items-center gap-4">
                                            <!-- Order Image -->
                                            <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                @php
                                                    $firstProduct = $order->detailPesanan->first();
                                                @endphp
                                                @if($firstProduct && $firstProduct->produk && $firstProduct->produk->foto_produk)
                                                    <img src="{{ asset('storage/' . $firstProduct->produk->foto_produk) }}" alt="Order" class="w-full h-full object-cover rounded-lg">
                                                @else
                                                    <flux:icon.shopping-bag class="size-10 text-gray-400" />
                                                @endif
                                            </div>

                                            <!-- Order Info -->
                                            <div class="flex-1">
                                                <div class="flex justify-between items-start mb-2">
                                                    <div>
                                                        <p class="text-[14px] font-semibold text-gray-800" style="font-family: Poppins;">Pesanan #{{ str_replace('ORD-', '', $order->id_pesanan) }}</p>
                                                        <p class="text-[12px] text-gray-500 mt-1" style="font-family: Poppins;">Order Made Date: {{ $order->created_at->format('d-m-Y H:i') }}</p>
                                                    </div>
                                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase
                                                        @if(in_array($order->status_pesanan, ['Pending', 'Diproses', 'Processing']))
                                                            bg-yellow-100 text-yellow-700
                                                        @elseif(in_array($order->status_pesanan, ['Dikirim', 'Shipping']))
                                                            bg-blue-100 text-blue-700
                                                        @endif"
                                                        style="font-family: Poppins;">
                                                        {{ strtoupper(str_replace(['Diproses', 'Dikirim'], ['Order In Progress', 'Shipping'], $order->status_pesanan)) }}
                                                    </span>
                                                </div>

                                                <!-- Seller/Buyer Info -->
                                                @if(auth()->user()->isSeller())
                                                    <div class="inline-block px-3 py-1 bg-[#078080] text-white rounded-full text-[11px] font-medium mb-2" style="font-family: Poppins;">
                                                        Buyer: {{ $order->pembeli->akun->name ?? 'N/A' }}
                                                    </div>
                                                @elseif(auth()->user()->isBuyer())
                                                    @php
                                                        $seller = $firstProduct ? $firstProduct->produk->penjual->akun ?? null : null;
                                                    @endphp
                                                    @if($seller)
                                                        <div class="inline-block px-3 py-1 bg-[#078080] text-white rounded-full text-[11px] font-medium mb-2" style="font-family: Poppins;">
                                                            Seller: {{ $seller->name }}
                                                        </div>
                                                    @endif
                                                @endif

                                                <!-- Delivery Type Badge -->
                                                @if($order->pengiriman && $order->pengiriman->delivery_type === 'instant')
                                                    <div class="inline-block px-3 py-1 bg-orange-500 text-white rounded-full text-[11px] font-bold ml-2" style="font-family: Poppins;">
                                                        ⚡ INSTANT DELIVERY
                                                    </div>
                                                @endif

                                                <!-- Total and Status -->
                                                <div class="flex justify-between items-center mt-2">
                                                    <div>
                                                        <p class="text-[12px] text-gray-600" style="font-family: Poppins;">Total: <span class="text-[18px] font-bold text-gray-900">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span></p>
                                                        <p class="text-[11px] font-semibold mt-1" style="font-family: Poppins;">
                                                            Status:
                                                            <span class="
                                                                @if(in_array($order->status_pesanan, ['Pending', 'Diproses', 'Processing']))
                                                                    text-yellow-600
                                                                @elseif(in_array($order->status_pesanan, ['Dikirim', 'Shipping']))
                                                                    text-blue-600
                                                                @endif">
                                                                {{ strtoupper(str_replace(['Diproses', 'Dikirim'], ['ORDER IN PROGRESS', 'SHIPPING'], $order->status_pesanan)) }}
                                                            </span>
                                                        </p>
                                                    </div>
                                                    <flux:icon.chevron-right class="size-6 text-gray-400" />
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <!-- Empty State -->
                                    <div class="flex flex-col items-center justify-center py-20 text-center">
                                        <flux:icon.shopping-bag class="size-20 text-gray-300 mb-4" />
                                        <p class="text-[16px] text-[#737373]" style="font-family: Poppins;">No ongoing orders</p>
                                        <p class="text-[14px] text-[#A0A0A0] mt-2" style="font-family: Poppins;">Your active orders will appear here</p>
                                    </div>
                                @endforelse
                            </div>

                            <!-- Past Orders Tab -->
                            <div x-show="activeTab === 'past'" class="space-y-4">
                                @forelse($pastOrders ?? [] as $order)
                                    <a href="{{ route('orders.show', $order->id_pesanan) }}" class="block border border-gray-200 rounded-lg p-6 hover:shadow-lg hover:border-gray-400 transition-all cursor-pointer opacity-75">
                                        <div class="flex items-center gap-4">
                                            <!-- Order Image -->
                                            <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                @php
                                                    $firstProduct = $order->detailPesanan->first();
                                                @endphp
                                                @if($firstProduct && $firstProduct->produk && $firstProduct->produk->foto_produk)
                                                    <img src="{{ asset('storage/' . $firstProduct->produk->foto_produk) }}" alt="Order" class="w-full h-full object-cover rounded-lg">
                                                @else
                                                    <flux:icon.shopping-bag class="size-10 text-gray-400" />
                                                @endif
                                            </div>

                                            <!-- Order Info -->
                                            <div class="flex-1">
                                                <div class="flex justify-between items-start mb-2">
                                                    <div>
                                                        <p class="text-[14px] font-semibold text-gray-800" style="font-family: Poppins;">Pesanan #{{ str_replace('ORD-', '', $order->id_pesanan) }}</p>
                                                        <p class="text-[12px] text-gray-500 mt-1" style="font-family: Poppins;">Order Made Date: {{ $order->created_at->format('d-m-Y H:i') }}</p>
                                                    </div>
                                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase
                                                        @if(in_array($order->status_pesanan, ['Selesai', 'Completed']))
                                                            bg-green-100 text-green-700
                                                        @elseif(in_array($order->status_pesanan, ['Dibatalkan', 'Cancelled']))
                                                            bg-red-100 text-red-700
                                                        @endif"
                                                        style="font-family: Poppins;">
                                                        {{ strtoupper(str_replace(['Selesai', 'Dibatalkan'], ['Completed', 'Cancelled'], $order->status_pesanan)) }}
                                                    </span>
                                                </div>

                                                <!-- Seller/Buyer Info -->
                                                @if(auth()->user()->isSeller())
                                                    <div class="inline-block px-3 py-1 bg-gray-400 text-white rounded-full text-[11px] font-medium mb-2" style="font-family: Poppins;">
                                                        Buyer: {{ $order->pembeli->akun->name ?? 'N/A' }}
                                                    </div>
                                                @elseif(auth()->user()->isBuyer())
                                                    @php
                                                        $seller = $firstProduct ? $firstProduct->produk->penjual->akun ?? null : null;
                                                    @endphp
                                                    @if($seller)
                                                        <div class="inline-block px-3 py-1 bg-gray-400 text-white rounded-full text-[11px] font-medium mb-2" style="font-family: Poppins;">
                                                            Seller: {{ $seller->name }}
                                                        </div>
                                                    @endif
                                                @endif

                                                <!-- Delivery Type Badge -->
                                                @if($order->pengiriman && $order->pengiriman->delivery_type === 'instant')
                                                    <div class="inline-block px-3 py-1 bg-orange-500 text-white rounded-full text-[11px] font-bold ml-2" style="font-family: Poppins;">
                                                        ⚡ INSTANT DELIVERY
                                                    </div>
                                                @endif

                                                <!-- Total and Status -->
                                                <div class="flex justify-between items-center mt-2">
                                                    <div>
                                                        <p class="text-[12px] text-gray-600" style="font-family: Poppins;">Total: <span class="text-[18px] font-bold text-gray-900">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span></p>
                                                        <p class="text-[11px] font-semibold mt-1" style="font-family: Poppins;">
                                                            Status:
                                                            <span class="
                                                                @if(in_array($order->status_pesanan, ['Selesai', 'Completed']))
                                                                    text-green-600
                                                                @elseif(in_array($order->status_pesanan, ['Dibatalkan', 'Cancelled']))
                                                                    text-red-600
                                                                @endif">
                                                                {{ strtoupper(str_replace(['Selesai', 'Dibatalkan'], ['COMPLETED', 'CANCELLED'], $order->status_pesanan)) }}
                                                            </span>
                                                        </p>
                                                    </div>
                                                    <flux:icon.chevron-right class="size-6 text-gray-400" />
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <!-- Empty State -->
                                    <div class="flex flex-col items-center justify-center py-20 text-center">
                                        <flux:icon.shopping-bag class="size-20 text-gray-300 mb-4" />
                                        <p class="text-[16px] text-[#737373]" style="font-family: Poppins;">No past orders</p>
                                        <p class="text-[14px] text-[#A0A0A0] mt-2" style="font-family: Poppins;">Your completed and cancelled orders will appear here</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @elseif($section === 'notifications')
                        <!-- Notifications Section -->
                        <div class="space-y-3">
                            @forelse($notifications as $notification)
                                @php
                                    $order = $notification->pesanan;
                                    $firstProduct = $order->detailPesanan->first();

                                    // Determine notification message and status color
                                    $message = '';
                                    $statusClass = '';

                                    if ($notification->activity_type === 'confirmed') {
                                        $message = 'Order Was Made!';
                                        $statusClass = 'text-[#078080]';
                                    } elseif ($notification->activity_type === 'on_way') {
                                        $message = 'Order is on its way!';
                                        $statusClass = 'text-blue-600';
                                    } elseif ($notification->activity_type === 'delivered') {
                                        $message = 'Order Completed!';
                                        $statusClass = 'text-[#078080]';
                                    }
                                @endphp

                                <a href="{{ route('orders.show', $order->id_pesanan) }}" class="block bg-white rounded-lg border border-gray-200 hover:shadow-md transition-all">
                                    <div class="flex items-start gap-4 p-4">
                                        <!-- Product Image -->
                                        <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                            @if($firstProduct && $firstProduct->produk && $firstProduct->produk->foto_produk)
                                                <img src="{{ asset('storage/' . $firstProduct->produk->foto_produk) }}"
                                                     alt="{{ $firstProduct->produk->nama_produk }}"
                                                     class="w-full h-full object-cover">
                                            @else
                                                <flux:icon.photo class="size-10 text-gray-400" />
                                            @endif
                                        </div>

                                        <!-- Notification Content -->
                                        <div class="flex-1 min-w-0">
                                            <!-- Seller Badge -->
                                            @php
                                                $sellerName = 'Unknown Seller';
                                                if ($firstProduct && $firstProduct->produk) {
                                                    $sellerName = $firstProduct->produk->penjual->nama_toko ?? 'Unknown Seller';
                                                }
                                            @endphp
                                            <div class="inline-block bg-[#078080] text-white text-[11px] font-medium px-3 py-1 rounded-full mb-2" style="font-family: Poppins;">
                                                Seller - {{ $sellerName }}
                                            </div>

                                            <!-- Order Info -->
                                            <div class="space-y-1">
                                                <div class="flex items-center gap-2 flex-wrap">
                                                    <span class="text-[14px] font-semibold text-black" style="font-family: Poppins;">
                                                        Order #{{ $order->id_pesanan }}
                                                    </span>
                                                    <span class="text-[13px] font-semibold {{ $statusClass }}" style="font-family: Poppins;">
                                                        {{ $message }}
                                                    </span>
                                                </div>

                                                <!-- Timestamp -->
                                                <p class="text-[12px] text-[#737373]" style="font-family: Poppins;">
                                                    {{ $notification->activity_timestamp->format('d M Y, H:i') }}
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Arrow Icon -->
                                        <flux:icon.chevron-right class="size-5 text-gray-400 flex-shrink-0 mt-1" />
                                    </div>
                                </a>
                            @empty
                                <!-- Empty State -->
                                <div class="flex flex-col items-center justify-center py-20 text-center bg-white">
                                    <flux:icon.bell class="size-20 text-gray-300 mb-4" />
                                    <p class="text-[16px] text-[#737373]" style="font-family: Poppins;">No notifications yet</p>
                                    <p class="text-[14px] text-[#A0A0A0] mt-2" style="font-family: Poppins;">You'll receive notifications about your orders here</p>
                                </div>
                            @endforelse

                            <!-- Pagination -->
                            @if($notifications->hasPages())
                                <div class="mt-6">
                                    {{ $notifications->links() }}
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <x-layouts.app.footer />
</x-layouts.app.header>
