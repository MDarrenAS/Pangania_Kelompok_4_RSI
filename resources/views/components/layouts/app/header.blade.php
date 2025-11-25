<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    </head>
    <body class="min-h-screen bg-[#F8F5F2]" style="font-family: 'Poppins', sans-serif;">
        <!-- Main Header with Search -->
        <div class="border-b border-gray-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-2.5 lg:px-24">
                <div class="flex items-center justify-between gap-6">
                    <!-- Logo -->
                    <a href="{{ route('home') }}" class="flex-shrink-0" wire:navigate>
                        <x-app-logo />
                    </a>

                    <!-- Search Bar (Desktop) - Hidden for Admin/Seller -->
                    @if(!auth()->check() || (!auth()->user()->isSeller() && !auth()->user()->isAdmin()))
                    <form action="{{ route('products.search') }}" method="GET" class="hidden flex-1 max-w-3xl lg:flex items-center gap-4 rounded-[35px] bg-[#D9D9D9] px-4 py-1.5">
                        <flux:icon.magnifying-glass class="size-6 text-black/50" />
                        <input type="text" name="q" placeholder="Search your product" class="flex-1 bg-transparent text-[16px] font-medium text-black placeholder:text-black/50 focus:outline-none" />
                        <button type="submit" class="rounded-[20px] bg-[#078080] px-6 py-1.5 text-[16px] font-medium text-white">Search</button>
                    </form>
                    @endif

                    <!-- Right Side Icons & Buttons -->
                    <div class="flex items-center gap-5">
                        @auth
                        <!-- Wishlist & Cart Icons (Authenticated) -->
                        <div class="hidden lg:flex items-center gap-5">
                            <a href="#" class="text-black hover:text-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}]">
                                <flux:icon.heart class="size-6" />
                            </a>
                            <a href="{{ route('cart.index') }}" class="text-black hover:text-[{{ auth()->user()->isSeller() || auth()->user()->isAdmin() ? '#F46448' : '#078080' }}]" wire:navigate>
                                <flux:icon.shopping-cart class="size-6" />
                            </a>
                        </div>

                        <!-- Account Dropdown for Authenticated Users -->
                        <flux:dropdown position="top" align="end">
                            <button class="flex items-center gap-3 rounded-[20px] px-6 py-1.5 text-[16px] font-medium text-black ">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-300 text-sm font-semibold text-black">
                                    {{ auth()->user()->initials() }}
                                </span>
                                <span class="hidden md:inline">{{ auth()->user()->name }}</span>
                            </button>
                            <flux:menu>
                                <flux:menu.item :href="route('profile.index')" icon="user-circle" wire:navigate>{{ __('My Profile') }}</flux:menu.item>
                                <flux:menu.item :href="route('profile.orders')" icon="shopping-bag" wire:navigate>{{ __('My Orders') }}</flux:menu.item>
                                <flux:menu.item :href="route('profile.notifications')" icon="bell" wire:navigate>{{ __('Notification') }}</flux:menu.item>
                                <flux:menu.separator />
                                <form method="POST" action="{{ route('logout') }}" class="w-full">
                                    @csrf
                                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                                        {{ __('Log Out') }}
                                    </flux:menu.item>
                                </form>
                            </flux:menu>
                        </flux:dropdown>
                        @else
                        <!-- Wishlist & Cart Icons (Guest) -->
                        <div class="hidden lg:flex items-center gap-5">
                            <a href="#" class="text-black hover:text-[#078080]">
                                <flux:icon.heart class="size-6" />
                            </a>
                            <a href="#" class="text-black hover:text-[#078080]">
                                <flux:icon.shopping-cart class="size-6" />
                            </a>
                        </div>

                        <!-- Sign In Button for Guests -->
                        <a href="{{ route('login') }}" class="rounded-[20px] bg-[#F45D48] px-6 py-1.5 text-[16px] font-medium text-black hover:bg-[#F45D48]/90">
                            Sign In
                        </a>
                        @endauth

                        <!-- Mobile Menu Toggle -->
                        <flux:sidebar.toggle class="lg:hidden" icon="bars-3" inset="left" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Bar (Desktop) -->
        <div class="border-b border-gray-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-3 lg:px-24">
                <div class="hidden lg:flex items-center justify-between">
                    <!-- Browse Categories Button -->
                    @auth
                        @if(auth()->user()->isSeller() || auth()->user()->isAdmin())
                            <button class="flex items-center gap-2 rounded-[30px] px-4 py-1.5 text-[16px] font-medium text-black" style="background-color: rgba(244, 100, 72, 0.2);">
                                <flux:icon.bars-3 class="size-5" />
                                Browse Categories
                                <flux:icon.chevron-down class="size-5" />
                            </button>
                        @else
                            <button class="flex items-center gap-2 rounded-[30px] px-4 py-1.5 text-[16px] font-medium text-black" style="background-color: rgba(7, 128, 128, 0.2);">
                                <flux:icon.bars-3 class="size-5" />
                                Browse Categories
                                <flux:icon.chevron-down class="size-5" />
                            </button>
                        @endif
                    @else
                        <button class="flex items-center gap-2 rounded-[30px] px-4 py-1.5 text-[16px] font-medium text-black" style="background-color: rgba(7, 128, 128, 0.2);">
                            <flux:icon.bars-3 class="size-5" />
                            Browse Categories
                            <flux:icon.chevron-down class="size-5" />
                        </button>
                    @endauth

                    <!-- Navigation Links -->
                    <div class="flex items-center gap-8">
                        <button class="flex items-center gap-1 text-[16px] font-medium text-black">
                            Shop
                            <flux:icon.chevron-down class="size-5" />
                        </button>
                        <button class="flex items-center gap-1 text-[16px] font-medium text-black">
                            Super Deals
                            <flux:icon.chevron-down class="size-5" />
                        </button>
                        <span class="text-[16px] font-medium text-black">Super Deals</span>
                        <button class="flex items-center gap-1 text-[16px] font-medium text-black">
                            What's New
                            <flux:icon.chevron-down class="size-5" />
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <flux:sidebar stashable sticky class="lg:hidden border-e border-zinc-200 bg-white">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('home') }}" class="ms-1 flex items-center space-x-2 rtl:space-x-reverse">
                <x-app-logo />
            </a>

            <!-- Mobile Search - Hidden for Admin/Seller -->
            @if(!auth()->check() || (!auth()->user()->isSeller() && !auth()->user()->isAdmin()))
            <form action="{{ route('products.search') }}" method="GET" class="mx-4 my-4 flex items-center gap-3 rounded-[35px] bg-[#D9D9D9] px-4 py-2">
                <flux:icon.magnifying-glass class="size-5 text-black/50" />
                <input type="text" name="q" placeholder="Search your product" class="flex-1 bg-transparent text-sm text-black placeholder:text-black/50 focus:outline-none" />
                <button type="submit" class="text-[#078080] text-sm font-medium">Search</button>
            </form>
            @endif

            @auth
            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('Platform')">
                    <flux:navlist.item icon="home" :href="route('home')" :current="request()->routeIs('home')" wire:navigate>{{ __('Home') }}</flux:navlist.item>
                    <flux:navlist.item icon="heart" href="#">{{ __('Wishlist') }}</flux:navlist.item>
                    <flux:navlist.item icon="shopping-cart" href="#">{{ __('Cart') }}</flux:navlist.item>
                </flux:navlist.group>

                <flux:navlist.group :heading="__('Account')">
                    <flux:navlist.item icon="user-circle" :href="route('profile.edit')" wire:navigate>{{ __('Profile') }}</flux:navlist.item>
                    <flux:navlist.item icon="cog" :href="route('profile.edit')" wire:navigate>{{ __('Settings') }}</flux:navlist.item>
                </flux:navlist.group>

                <flux:navlist.group>
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:navlist.item as="button" type="submit" icon="arrow-right-start-on-rectangle">
                            {{ __('Log Out') }}
                        </flux:navlist.item>
                    </form>
                </flux:navlist.group>
            </flux:navlist>
            @else
            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('Browse')">
                    <flux:navlist.item icon="home" :href="route('home')" :current="request()->routeIs('home')">{{ __('Home') }}</flux:navlist.item>
                    <flux:navlist.item href="#">{{ __('Shop') }}</flux:navlist.item>
                    <flux:navlist.item href="#">{{ __('Super Deals') }}</flux:navlist.item>
                    <flux:navlist.item href="#">{{ __('What\'s New') }}</flux:navlist.item>
                </flux:navlist.group>

                <flux:navlist.group :heading="__('Account')">
                    <flux:navlist.item icon="arrow-right-start-on-rectangle" :href="route('login')">{{ __('Log In') }}</flux:navlist.item>
                    <flux:navlist.item icon="user-plus" :href="route('register')">{{ __('Sign Up') }}</flux:navlist.item>
                </flux:navlist.group>
            </flux:navlist>
            @endauth

            <flux:spacer />
        </flux:sidebar>

        {{ $slot }}

        @fluxScripts

        <script>
            // Add to Cart function
            function addToCart(productId) {
                console.log('addToCart called with productId:', productId);
                @auth
                fetch('{{ route("cart.add") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        id_produk: productId,
                        quantity: 1
                    })
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    if (data.success) {
                        // Show success notification
                        showNotification('Produk berhasil ditambahkan ke keranjang!', 'success');
                        // Dispatch event to update cart count if you have one
                        if (window.Livewire) {
                            window.Livewire.dispatch('cartUpdated');
                        }
                    } else {
                        showNotification(data.message || 'Gagal menambahkan produk', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Terjadi kesalahan', 'error');
                });
                @else
                console.log('User not authenticated, redirecting to login');
                window.location.href = '{{ route("login") }}';
                @endauth
            }

            // Simple notification function
            function showNotification(message, type) {
                const notification = document.createElement('div');
                notification.className = `fixed bottom-4 right-4 px-6 py-3 rounded-lg shadow-lg text-white z-50 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'}`;
                notification.textContent = message;
                document.body.appendChild(notification);

                setTimeout(() => {
                    notification.remove();
                }, 3000);
            }

            // Favorite toggle function
            function toggleFavorite(productId) {
                console.log('Toggle favorite for product:', productId);
                // Implement favorite functionality later
            }
        </script>
    </body>
</html>
