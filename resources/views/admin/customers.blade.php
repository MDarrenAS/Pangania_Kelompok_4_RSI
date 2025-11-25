<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers - Admin Dashboard - Pangania</title>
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

                <a href="{{ route('admin.customers') }}" class="flex items-center gap-3 px-4 py-3 text-white bg-[#F46448] rounded-lg mb-1">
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
                    <h1 class="text-2xl font-semibold text-black" style="font-family: Poppins;">Customers</h1>

                    <div class="flex items-center gap-4">
                        <button class="p-2 hover:bg-gray-100 rounded-lg">
                            <svg class="size-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            <span class="absolute top-3 right-20 size-2 bg-[#F46448] rounded-full"></span>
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
                <div class="bg-white rounded-lg shadow-sm">
                    <!-- Tabs and Actions -->
                    <div class="border-b border-gray-200 px-6 py-4">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex gap-6" style="font-family: Poppins;">
                                <a href="{{ route('admin.customers') }}" class="text-[14px] font-medium {{ !request('role') ? 'text-[#F46448] border-b-2 border-[#F46448]' : 'text-[#737373]' }} pb-2">All Customers</a>
                                <a href="{{ route('admin.customers', ['role' => 'buyer']) }}" class="text-[14px] font-medium {{ request('role') === 'buyer' ? 'text-[#F46448] border-b-2 border-[#F46448]' : 'text-[#737373]' }} pb-2">Buyers</a>
                                <a href="{{ route('admin.customers', ['role' => 'seller']) }}" class="text-[14px] font-medium {{ request('role') === 'seller' ? 'text-[#F46448] border-b-2 border-[#F46448]' : 'text-[#737373]' }} pb-2">Sellers</a>
                            </div>
                        </div>

                        <form method="GET" action="{{ route('admin.customers') }}" class="flex items-center gap-3">
                            <input type="hidden" name="role" value="{{ request('role') }}">

                            <select name="status" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 rounded-lg text-[14px] text-[#737373]" style="font-family: Poppins;">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                            </select>

                            <div class="flex-1 relative">
                                <svg class="size-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customers..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-[14px]" style="font-family: Poppins;">
                            </div>

                            <button type="submit" class="px-4 py-2 bg-[#F46448] text-white rounded-lg hover:bg-[#D84A2F] text-[14px]" style="font-family: Poppins;">
                                Search
                            </button>

                            @if(request('search') || request('status'))
                                <a href="{{ route('admin.customers', request('role') ? ['role' => request('role')] : []) }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-[14px]" style="font-family: Poppins;">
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
                                    <th class="text-left py-3 px-6 text-[14px] font-semibold text-[#737373]">Name</th>
                                    <th class="text-left py-3 px-6 text-[14px] font-semibold text-[#737373]">Email</th>
                                    <th class="text-left py-3 px-6 text-[14px] font-semibold text-[#737373]">Role</th>
                                    <th class="text-left py-3 px-6 text-[14px] font-semibold text-[#737373]">Status</th>
                                    <th class="text-left py-3 px-6 text-[14px] font-semibold text-[#737373]">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($customers as $customer)
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-4 px-6">
                                        <input type="checkbox" class="rounded">
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            <div class="size-10 rounded-full bg-[#{{ substr(md5($customer->email), 0, 6) }}] flex items-center justify-center text-white font-semibold text-[14px]">
                                                {{ strtoupper(substr($customer->name, 0, 1)) }}
                                            </div>
                                            <span class="text-[14px] text-black">{{ $customer->name }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 text-[14px] text-[#737373]">
                                        {{ $customer->email }}
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="px-3 py-1 rounded-full text-[12px] font-medium {{ $customer->role === 'seller' ? 'bg-orange-100 text-orange-700' : 'bg-blue-100 text-blue-700' }}">
                                            {{ ucfirst($customer->role) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="px-3 py-1 rounded-full text-[12px] font-medium
                                            @if($customer->status_akun === 'active') bg-green-100 text-green-700
                                            @elseif($customer->status_akun === 'pending') bg-yellow-100 text-yellow-700
                                            @else bg-red-100 text-red-700
                                            @endif">
                                            {{ ucfirst($customer->status_akun ?? 'active') }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-2">
                                            @if($customer->status_akun !== 'pending')
                                                <form action="{{ route('admin.customers.toggle-status', $customer->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="px-3 py-1 text-[12px] font-medium rounded-lg {{ $customer->status_akun === 'active' ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                                        {{ $customer->status_akun === 'active' ? 'Suspend' : 'Activate' }}
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-[12px] text-gray-500">Pending Review</span>
                                            @endif

                                            <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1 text-[12px] font-medium rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-8 px-6 text-center text-[14px] text-[#737373]">
                                        No customers yet.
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
                                @if($customers->onFirstPage())
                                    <button disabled class="px-3 py-2 border border-gray-300 rounded-lg text-[#737373] opacity-50">←</button>
                                @else
                                    <a href="{{ $customers->previousPageUrl() }}" class="px-3 py-2 border border-gray-300 rounded-lg text-[#737373] hover:bg-gray-50">←</a>
                                @endif

                                @foreach($customers->getUrlRange(1, $customers->lastPage()) as $page => $url)
                                    @if($page == $customers->currentPage())
                                        <button class="px-3 py-2 bg-[#F46448] text-white rounded-lg">{{ $page }}</button>
                                    @else
                                        <a href="{{ $url }}" class="px-3 py-2 border border-gray-300 rounded-lg text-[#737373] hover:bg-gray-50">{{ $page }}</a>
                                    @endif
                                @endforeach

                                @if($customers->hasMorePages())
                                    <a href="{{ $customers->nextPageUrl() }}" class="px-3 py-2 border border-gray-300 rounded-lg text-[#737373] hover:bg-gray-50">→</a>
                                @else
                                    <button disabled class="px-3 py-2 border border-gray-300 rounded-lg text-[#737373] opacity-50">→</button>
                                @endif
                            </div>

                            <span class="text-[14px] text-[#737373]" style="font-family: Poppins;">{{ $customers->total() }} Results</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
