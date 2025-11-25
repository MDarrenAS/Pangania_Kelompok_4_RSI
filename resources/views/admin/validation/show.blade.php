<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Seller - {{ $penjual->nama_usaha }}</title>
    <link rel="icon" href="{{ asset('images/LOGO 4.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#F8F9FA]" x-data="{ showRejectModal: false, rejectionNotes: '' }">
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
                <div class="px-8 py-6 flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('admin.validation.index') }}" class="text-gray-600 hover:text-[#F46448] transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-2xl font-semibold text-gray-900" style="font-family: Poppins;">Review Seller Application</h1>
                            <p class="text-sm text-gray-500 mt-1" style="font-family: Poppins;">{{ $penjual->nama_usaha }}</p>
                        </div>
                    </div>
                    <div>
                        @if($penjual->verification_status === 'pending')
                            <span class="px-4 py-2 text-sm font-medium rounded-full bg-yellow-100 text-yellow-800">
                                Pending Review
                            </span>
                        @elseif($penjual->verification_status === 'approved')
                            <span class="px-4 py-2 text-sm font-medium rounded-full bg-green-100 text-green-800">
                                Approved
                            </span>
                        @else
                            <span class="px-4 py-2 text-sm font-medium rounded-full bg-red-100 text-red-800">
                                Rejected
                            </span>
                        @endif
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="p-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Left Column - Business Details -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Business Information -->
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-[#F46448]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                Business Information
                            </h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Business Name</label>
                                    <p class="text-gray-900">{{ $penjual->nama_usaha }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">NIB (Business Legality Number)</label>
                                    <p class="text-gray-900 font-mono">{{ $penjual->nib ?? 'N/A' }}</p>
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Full Business Address</label>
                                    <p class="text-gray-900">{{ $penjual->full_business_address ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Province</label>
                                    <p class="text-gray-900">{{ $penjual->province ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">City/Regency</label>
                                    <p class="text-gray-900">{{ $penjual->city_regency ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Postal Code</label>
                                    <p class="text-gray-900">{{ $penjual->postal_code ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Business Phone</label>
                                    <p class="text-gray-900">{{ $penjual->business_phone ?? 'N/A' }}</p>
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Website/Social Media</label>
                                    <p class="text-gray-900">{{ $penjual->website_social_media ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Person -->
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-[#F46448]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Contact Person
                            </h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Name</label>
                                    <p class="text-gray-900">{{ $penjual->user->name ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
                                    <p class="text-gray-900">{{ $penjual->user->email ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Registration Date</label>
                                    <p class="text-gray-900">{{ $penjual->created_at->format('F d, Y') }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Account Status</label>
                                    <p class="text-gray-900">{{ $penjual->user->status_akun ?? 'Active' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Certificates -->
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-[#F46448]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Business Certificates
                            </h3>
                            <div class="space-y-4">
                                <!-- Food Safety Certificate -->
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="font-medium text-gray-800">Food Safety Certificate</h4>
                                        @if($penjual->food_safety_certificate)
                                            <span class="px-2 py-1 text-xs font-medium rounded bg-green-100 text-green-800">Uploaded</span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-medium rounded bg-red-100 text-red-800">Missing</span>
                                        @endif
                                    </div>
                                    @if($penjual->food_safety_certificate)
                                        <div class="mb-2">
                                            <p class="text-xs text-gray-500">
                                                File: {{ strtoupper(pathinfo($penjual->food_safety_certificate, PATHINFO_EXTENSION)) }}
                                            </p>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ Storage::url($penjual->food_safety_certificate) }}" target="_blank" rel="noopener noreferrer"
                                               class="inline-flex items-center px-3 py-2 bg-[#F46448] text-white text-sm rounded-lg hover:bg-[#E5533C] transition-colors"
                                               title="Open file in new tab">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                </svg>
                                                Open File
                                            </a>
                                            <a href="{{ Storage::url($penjual->food_safety_certificate) }}" download
                                               class="inline-flex items-center px-3 py-2 bg-gray-200 text-gray-700 text-sm rounded-lg hover:bg-gray-300 transition-colors"
                                               title="Download file">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                                </svg>
                                                Download
                                            </a>
                                        </div>
                                    @else
                                        <p class="text-sm text-gray-500">No certificate uploaded</p>
                                    @endif
                                </div>

                                <!-- Halal Certificate -->
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="font-medium text-gray-800">Halal Certificate</h4>
                                        @if($penjual->has_halal)
                                            @if($penjual->halal_certificate)
                                                <span class="px-2 py-1 text-xs font-medium rounded bg-green-100 text-green-800">Uploaded</span>
                                            @else
                                                <span class="px-2 py-1 text-xs font-medium rounded bg-yellow-100 text-yellow-800">Pending Upload</span>
                                            @endif
                                        @else
                                            <span class="px-2 py-1 text-xs font-medium rounded bg-gray-100 text-gray-800">NOT HALAL</span>
                                        @endif
                                    </div>
                                    @if($penjual->has_halal && $penjual->halal_certificate)
                                        <div class="mb-2">
                                            <p class="text-xs text-gray-500">
                                                File: {{ strtoupper(pathinfo($penjual->halal_certificate, PATHINFO_EXTENSION)) }}
                                            </p>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ Storage::url($penjual->halal_certificate) }}" target="_blank" rel="noopener noreferrer"
                                               class="inline-flex items-center px-3 py-2 bg-[#F46448] text-white text-sm rounded-lg hover:bg-[#E5533C] transition-colors"
                                               title="Open file in new tab">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                </svg>
                                                Open File
                                            </a>
                                            <a href="{{ Storage::url($penjual->halal_certificate) }}" download
                                               class="inline-flex items-center px-3 py-2 bg-gray-200 text-gray-700 text-sm rounded-lg hover:bg-gray-300 transition-colors"
                                               title="Download file">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                                </svg>
                                                Download
                                            </a>
                                        </div>
                                    @elseif($penjual->has_halal)
                                        <p class="text-sm text-gray-500">Seller claims halal certification but hasn't uploaded the certificate yet</p>
                                    @else
                                        <p class="text-sm text-gray-500">Seller indicated products are NOT halal certified</p>
                                    @endif
                                </div>

                                <!-- Other Certificates -->
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="font-medium text-gray-800">Other Certificates (Optional)</h4>
                                        @if($penjual->other_certificates)
                                            <span class="px-2 py-1 text-xs font-medium rounded bg-green-100 text-green-800">Uploaded</span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-medium rounded bg-gray-100 text-gray-600">Not Provided</span>
                                        @endif
                                    </div>
                                    @if($penjual->other_certificates)
                                        <div class="mb-2">
                                            <p class="text-xs text-gray-500">
                                                File: {{ strtoupper(pathinfo($penjual->other_certificates, PATHINFO_EXTENSION)) }}
                                            </p>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ Storage::url($penjual->other_certificates) }}" target="_blank" rel="noopener noreferrer"
                                               class="inline-flex items-center px-3 py-2 bg-[#F46448] text-white text-sm rounded-lg hover:bg-[#E5533C] transition-colors"
                                               title="Open file in new tab">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                </svg>
                                                Open File
                                            </a>
                                            <a href="{{ Storage::url($penjual->other_certificates) }}" download
                                               class="inline-flex items-center px-3 py-2 bg-gray-200 text-gray-700 text-sm rounded-lg hover:bg-gray-300 transition-colors"
                                               title="Download file">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                                </svg>
                                                Download
                                            </a>
                                        </div>
                                    @else
                                        <p class="text-sm text-gray-500">No additional certificates provided</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($penjual->verification_status === 'rejected' && $penjual->verification_notes)
                            <!-- Rejection Notes -->
                            <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                                <h3 class="text-lg font-semibold text-red-800 mb-2 flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Rejection Notes
                                </h3>
                                <p class="text-gray-700">{{ $penjual->verification_notes }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Right Column - Actions -->
                    <div class="space-y-6">
                        <!-- Action Buttons -->
                        @if($penjual->verification_status === 'pending')
                            <div class="bg-white rounded-lg shadow-sm p-6">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">Actions</h3>
                                <div class="space-y-3">
                                    <form method="POST" action="{{ route('admin.validation.approve', $penjual->id_penjual) }}" onsubmit="return confirm('Are you sure you want to approve this seller?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="w-full px-4 py-3 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition-colors flex items-center justify-center">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Approve Seller
                                        </button>
                                    </form>

                                    <button @click="showRejectModal = true" type="button" class="w-full px-4 py-3 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-colors flex items-center justify-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        Reject Seller
                                    </button>
                                </div>
                            </div>
                        @endif

                        <!-- Quick Info -->
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Info</h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between py-2 border-b">
                                    <span class="text-sm text-gray-600">Submitted</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $penjual->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="flex items-center justify-between py-2 border-b">
                                    <span class="text-sm text-gray-600">Certificates</span>
                                    <span class="text-sm font-medium text-gray-900">
                                        @php
                                            $certCount = 0;
                                            if($penjual->food_safety_certificate) $certCount++;
                                            if($penjual->halal_certificate) $certCount++;
                                            if($penjual->other_certificates) $certCount++;
                                        @endphp
                                        {{ $certCount }}/3 uploaded
                                    </span>
                                </div>
                                <div class="flex items-center justify-between py-2">
                                    <span class="text-sm text-gray-600">Status</span>
                                    <span class="text-sm font-medium {{ $penjual->verification_status === 'approved' ? 'text-green-600' : ($penjual->verification_status === 'rejected' ? 'text-red-600' : 'text-yellow-600') }}">
                                        {{ ucfirst($penjual->verification_status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Reject Modal -->
    <div x-show="showRejectModal"
         x-cloak
         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
         @click.self="showRejectModal = false">
        <div class="bg-white rounded-lg shadow-xl p-6 max-w-md w-full mx-4" @click.stop>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-semibold text-gray-800">Reject Seller Application</h3>
                <button @click="showRejectModal = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.validation.reject', $penjual->id_penjual) }}">
                @csrf
                @method('PATCH')

                <div class="mb-4">
                    <label for="rejection_notes" class="block text-sm font-medium text-gray-700 mb-2">
                        Rejection Reason <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="rejection_notes"
                        name="rejection_notes"
                        rows="4"
                        required
                        x-model="rejectionNotes"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                        placeholder="Please provide a detailed reason for rejection..."
                    ></textarea>
                    <p class="text-xs text-gray-500 mt-1">This will be sent to the seller via email.</p>
                </div>

                <div class="flex space-x-3">
                    <button type="button" @click="showRejectModal = false" class="flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                        Reject Seller
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</body>
</html>
