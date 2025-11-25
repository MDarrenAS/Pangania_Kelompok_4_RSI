<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <!-- Header -->
        <flux:header container class="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <a href="{{ route('home') }}" class="ms-2 me-5 flex items-center space-x-2 rtl:space-x-reverse lg:ms-0" wire:navigate>
                <x-app-logo />
            </a>

            <flux:navbar class="-mb-px max-lg:hidden">
                @if(Auth::user()->isAdmin())
                    <flux:navbar.item :href="route('admin.dashboard')" :current="request()->routeIs('admin.dashboard')" wire:navigate>
                        {{ __('Overview') }}
                    </flux:navbar.item>
                @elseif(Auth::user()->isSeller())
                    <flux:navbar.item :href="route('seller.dashboard')" :current="request()->routeIs('seller.dashboard')" wire:navigate>
                        {{ __('Overview') }}
                    </flux:navbar.item>
                @endif
            </flux:navbar>

            <flux:spacer />

            <!-- Desktop User Menu -->
            <flux:dropdown position="top" align="end">
                <flux:profile
                    class="cursor-pointer"
                    :initials="auth()->user()->initials()"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="user-circle" wire:navigate>{{ __('Profile') }}</flux:menu.item>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full" data-test="logout-button">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        <div class="flex h-[calc(100vh-4rem)]">
            <!-- Sidebar -->
            <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />



                <flux:navlist variant="outline">
                    @if(Auth::user()->isAdmin())
                        <flux:navlist.group :heading="__('Admin')" class="grid">
                            <flux:navlist.item icon="home" :href="route('admin.dashboard')" :current="request()->routeIs('admin.dashboard')" wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
                            <flux:navlist.item icon="user-group" href="#" wire:navigate>{{ __('Users') }}</flux:navlist.item>
                            <flux:navlist.item icon="shopping-bag" href="#" wire:navigate>{{ __('Products') }}</flux:navlist.item>
                            <flux:navlist.item icon="receipt-percent" href="#" wire:navigate>{{ __('Orders') }}</flux:navlist.item>
                            <flux:navlist.item icon="chart-bar" href="#" wire:navigate>{{ __('Reports') }}</flux:navlist.item>
                        </flux:navlist.group>
                    @elseif(Auth::user()->isSeller())
                        <flux:navlist.group :heading="__('Seller')" class="grid">
                            <flux:navlist.item icon="home" :href="route('seller.dashboard')" :current="request()->routeIs('seller.dashboard')" wire:navigate>{{ __('Overview') }}</flux:navlist.item>
                            <flux:navlist.item icon="plus-circle" href="#" wire:navigate>{{ __('Add Listing') }}</flux:navlist.item>
                            <flux:navlist.item icon="list-bullet" href="#" wire:navigate>{{ __('My Listings') }}</flux:navlist.item>
                            <flux:navlist.item icon="shopping-cart" href="#" wire:navigate>{{ __('Orders') }}</flux:navlist.item>
                            <flux:navlist.item icon="banknotes" href="#" wire:navigate>{{ __('Revenue') }}</flux:navlist.item>
                        </flux:navlist.group>
                    @endif
                </flux:navlist>

                <flux:spacer />

                <flux:navlist variant="outline">
                    <flux:navlist.item icon="question-mark-circle" href="#" target="_blank">
                        {{ __('Help & Support') }}
                    </flux:navlist.item>
                </flux:navlist>
            </flux:sidebar>

            <!-- Main Content Area -->
            <flux:main class="flex-1">
                {{ $slot }}
            </flux:main>
        </div>

        @fluxScripts
    </body>
</html>
