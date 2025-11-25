<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Validation - Admin Dashboard</title>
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

                <a href="{{ route('admin.validation.index') }}" class="flex items-center gap-3 px-4 py-3 text-white bg-[#F46448] rounded-lg mb-1">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-[14px]">Validation</span>
                    @if($sellers->where('verification_status', 'pending')->count() > 0)
                        <span class="ml-auto bg-[#FF3A44] text-white text-xs px-2 py-1 rounded-full">
                            {{ $sellers->where('verification_status', 'pending')->count() }}
                        </span>
                    @endif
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
        <main class="flex-1 overflow-y-auto">
            <!-- Header -->
            <header class="bg-white border-b sticky top-0 z-10">
                <div class="px-8 py-6">
                    <h1 class="text-2xl font-semibold text-gray-900" style="font-family: Poppins;">Seller Validation</h1>
                    <p class="text-sm text-gray-500 mt-1" style="font-family: Poppins;">Review and approve seller registrations</p>
                </div>
            </header>

            <!-- Content -->
            <div class="p-8">
                @if(session('success'))
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center" style="font-family: Poppins;">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Filters and Search -->
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <!-- Status Tabs -->
                        <div class="flex space-x-2" style="font-family: Poppins;">
                            <a href="{{ route('admin.validation.index', ['status' => 'pending']) }}"
                               class="px-4 py-2 rounded-lg font-medium transition-colors {{ $status === 'pending' ? 'bg-[#F46448] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                Pending
                                @php
                                    $pendingCount = \App\Models\Penjual::where('verification_status', 'pending')->count();
                                @endphp
                                @if($pendingCount > 0)
                                    <span class="ml-2 bg-white text-[#F46448] text-xs px-2 py-1 rounded-full">{{ $pendingCount }}</span>
                                @endif
                            </a>
                            <a href="{{ route('admin.validation.index', ['status' => 'approved']) }}"
                               class="px-4 py-2 rounded-lg font-medium transition-colors {{ $status === 'approved' ? 'bg-[#F46448] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                Approved
                            </a>
                            <a href="{{ route('admin.validation.index', ['status' => 'rejected']) }}"
                               class="px-4 py-2 rounded-lg font-medium transition-colors {{ $status === 'rejected' ? 'bg-[#F46448] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                Rejected
                            </a>
                        </div>

                        <!-- Search -->
                        <form method="GET" class="flex items-center space-x-2" style="font-family: Poppins;">
                            <input type="hidden" name="status" value="{{ $status }}">
                            <input
                                type="text"
                                name="search"
                                placeholder="Search by business name, NIB, or email..."
                                value="{{ request('search') }}"
                                class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#F46448] w-80"
                            >
                            <button type="submit" class="px-4 py-2 bg-[#F46448] text-white rounded-lg hover:bg-[#E5533C] transition-colors">
                                Search
                            </button>
                            @if(request('search'))
                                <a href="{{ route('admin.validation.index', ['status' => $status]) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                                    Clear
                                </a>
                            @endif
                        </form>
                    </div>
                </div>

                <!-- Sellers Table -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Business Name</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">NIB</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Contact Person</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Submitted</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($sellers as $seller)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900">{{ $seller->nama_usaha }}</div>
                                        <div class="text-sm text-gray-500">{{ $seller->province ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-mono text-sm text-gray-900">{{ $seller->nib ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-gray-900">{{ $seller->user->name ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-gray-900">{{ $seller->user->email ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900">{{ $seller->created_at->format('M d, Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $seller->created_at->diffForHumans() }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($seller->verification_status === 'pending')
                                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">
                                                Pending
                                            </span>
                                        @elseif($seller->verification_status === 'approved')
                                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                                Approved
                                            </span>
                                        @else
                                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">
                                                Rejected
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('admin.validation.show', $seller->id_penjual) }}"
                                           class="inline-flex items-center px-3 py-1.5 bg-[#F46448] text-white text-sm font-medium rounded-lg hover:bg-[#E5533C] transition-colors" style="font-family: Poppins;">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            Review
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                        </svg>
                                        <p class="text-lg font-medium">No sellers found</p>
                                        <p class="text-sm mt-1">There are no {{ $status }} sellers at the moment.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    @if($sellers->hasPages())
                        <div class="px-6 py-4 border-t border-gray-200">
                            {{ $sellers->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</body>
</html>
