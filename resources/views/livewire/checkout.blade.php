<div>
    <div class="bg-[#F8F5F2] min-h-screen pb-12">
        <div class="mx-auto max-w-[1440px] px-12 pt-8">
            @if (session('error'))
                <div class="mb-6 rounded-lg bg-red-100 border border-red-400 p-4 text-red-700" style="font-family: Poppins;">
                    {{ session('error') }}
                </div>
            @endif

            <div class="flex gap-6 justify-center items-start"  style="font-family: Poppins;">
                <!-- Left Column: Review Order -->
                <div class="bg-white rounded-lg border border-[#DEE2E7] p-6 w-[409px] shrink-0">
                    <div class="mb-6">
                        <h2 class="text-[17px] font-semibold" style="font-family: Poppins; color: #505050;">
                            1. Review Your Order ( {{ $selectedItems->sum(fn($items) => $items->count()) }} Items )
                        </h2>
                        <div class="flex items-center gap-1.5">
                            <svg style="width: 14px; height: 14px; color: #888888;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-[9.5px] font-semibold" style="font-family: Poppins; color: #585858;">All Tax is Estimated</span>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="space-y-4 mb-6 max-h-[400px] overflow-y-auto">
                        @foreach ($selectedItems as $sellerId => $items)
                            @foreach ($items as $item)
                                <div class="pb-4 border-b border-[#DEE2E7] last:border-0">
                                    <div class="flex gap-3">
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-[14px] font-medium mb-1.5 line-clamp-2" style="font-family: Poppins; color: #000000;">
                                                {{ $item->produk->nama_produk ?? 'Product Unavailable' }}
                                            </h4>
                                            <p class="text-[15px] font-semibold mb-2" style="font-family: Poppins; color: #424347;">
                                                Rp {{ number_format($item->produk->harga ?? 0, 0, ',', '.') }}
                                            </p>
                                            <div class="flex items-center gap-2">
                                                <div class="flex items-center gap-2 rounded-md px-2.5 py-1" style="background-color: #F5F5F5;">
                                                    <span class="text-base font-bold select-none cursor-not-allowed opacity-50" style="color: #BBBBBB;">−</span>
                                                    <span class="text-[15px] font-semibold min-w-[16px] text-center" style="font-family: Poppins; color: #000000;">{{ $item->quantity }}</span>
                                                    <span class="text-base font-bold select-none cursor-not-allowed opacity-50" style="color: #BBBBBB;">+</span>
                                                </div>
                                                <span class="text-[10px] text-gray-500 italic" style="font-family: Poppins;">(Read-only)</span>
                                            </div>
                                        </div>
                                        <div class="relative shrink-0" style="width: 100px; height: 100px;">
                                            <div class="absolute top-1 left-1 rounded flex items-center justify-center z-10" style="background-color: #000000; width: 18px; height: 18px;">
                                                <svg style="color: #FFFFFF; width: 10px; height: 10px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                            <img src="{{ ($item->produk && $item->produk->foto_produk) ? asset('storage/' . $item->produk->foto_produk) : asset('images/placeholder-product.jpg') }}"
                                                 alt="{{ $item->produk->nama_produk ?? 'Product' }}"
                                                 style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px; border: 1px solid #E0E0E0;">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>

                    @if ($selectedItems->isNotEmpty())
                        <div class="mt-6 border-t border-[#DEE2E7] pt-6">
                            <div class="flex justify-between mb-6">
                                <span class="text-[14.5px] font-bold" style="font-family: Poppins; color: #1C1C1C;">Subtotal</span>
                                <span class="text-[17px] font-bold" style="font-family: Poppins; color: #000000;">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>

                            <div class="mb-6">
                                <p class="text-[14.5px] font-bold mb-3" style="font-family: Poppins; color: #505050;">DELIVERY</p>
                                <div class="rounded-lg p-4 border-2" style="background-color: #F5F5F5; border-color: #078080;">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1">
                                            <p class="text-[16px] font-medium mb-1" style="font-family: Poppins; color: #505050;">SiCepat Halu</p>
                                            <p class="text-[12px]" style="font-family: Poppins; color: #888888;">(Guaranteed arrival in 1-3 days)</p>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="text-[16px] font-semibold" style="font-family: Poppins; color: #000000;">Rp {{ number_format($shipping, 0, ',', '.') }}</span>
                                            <div class="size-5 rounded-full border-2 flex items-center justify-center shrink-0" style="border-color: #078080; background-color: #FFFFFF;">
                                                <div class="size-2.5 rounded-full" style="background-color: #078080;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Coupon -->
                            <div class="rounded-lg p-4 border" style="background: linear-gradient(to right, #FFF7ED, #FFEDD5); border-color: #FED7AA;">
                                <p class="text-[14px] font-medium mb-3" style="font-family: Poppins; color: #505050;">Have a coupon?</p>

                                @if($appliedVoucher)
                                    <div class="flex items-center justify-between p-3 mb-2 rounded-lg" style="background-color: #E8F2E8;">
                                        <div>
                                            <p class="text-[13px] font-semibold" style="font-family: Poppins; color: #16A34A;">{{ $appliedVoucher->kode_voucher }}</p>
                                            <p class="text-[11px]" style="font-family: Poppins; color: #505050;">Discount: -Rp {{ number_format($discount, 0, ',', '.') }}</p>
                                        </div>
                                        <button wire:click="removeCoupon" type="button" class="text-[11px] underline" style="font-family: Poppins; color: #DC3623;">
                                            Remove
                                        </button>
                                    </div>
                                @else
                                    <div class="flex gap-2">
                                        <input type="text"
                                               wire:model="couponCode"
                                               placeholder="Add coupon"
                                               class="flex-1 rounded-lg border px-4 py-2.5 text-[13px] focus:outline-none focus:ring-2 focus:border-transparent"
                                               style="font-family: Poppins; color: #000000; background-color: #FFFFFF; border-color: #DEE2E7; --tw-ring-color: #078080;">
                                        <button wire:click="applyCoupon"
                                                type="button"
                                                class="rounded-lg px-6 py-2.5 text-[13px] font-semibold border transition-colors hover:bg-gray-50"
                                                style="font-family: Poppins; color: #078080; background-color: #FFFFFF; border-color: #DEE2E7;">
                                            Apply
                                        </button>
                                    </div>
                                @endif

                                @if (session('coupon-success'))
                                    <p class="mt-2 text-xs" style="font-family: Poppins; color: #16A34A;">{{ session('coupon-success') }}</p>
                                @endif
                                @if (session('coupon-error'))
                                    <p class="mt-2 text-xs" style="font-family: Poppins; color: #DC3623;">{{ session('coupon-error') }}</p>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Middle Column: Delivery Address -->
                <div class="bg-white rounded-lg border border-[#DEE2E7] p-6 w-[389px] shrink-0">
                    <div class="mb-6">
                        <h2 class="text-[17px] font-semibold mb-2" style="font-family: Poppins; color: #505050;">
                            2. Delivery Address
                        </h2>
                        <div class="flex items-center gap-1.5">
                            <svg style="width: 14px; height: 14px; color: #888888;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-[9.5px] font-semibold" style="font-family: Poppins; color: #585858;">IDN Delivery Only</span>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <p class="text-[12px] font-semibold mb-4" style="font-family: Poppins; color: #585858;">All Fields Required</p>

                        <!-- Email -->
                        <div>
                            <label class="text-[13px] font-semibold mb-2 block" style="font-family: Poppins; color: #000000;">
                                Email Address<span style="color: #DC3623;" class="ml-0.5">*</span>
                            </label>
                            <input type="email"
                                   wire:model="email"
                                   class="w-full h-[42px] rounded-lg border px-4 text-[14px] focus:outline-none focus:ring-2 focus:border-transparent"
                                   style="font-family: Poppins; color: #000000; background-color: #FFFFFF; border-color: #DEE2E7; --tw-ring-color: #078080;"
                                   placeholder="Enter your email">
                            @error('email') <span class="text-xs mt-1 block" style="font-family: Poppins; color: #DC2626;">{{ $message }}</span> @enderror
                        </div>

                        <!-- First Name -->
                        <div>
                            <label class="text-[13px] font-semibold mb-2 block" style="font-family: Poppins; color: #000000;">
                                First Name<span style="color: #DC3623;" class="ml-0.5">*</span>
                            </label>
                            <input type="text"
                                   wire:model="firstName"
                                   class="w-full h-[42px] rounded-lg border px-4 text-[14px] focus:outline-none focus:ring-2 focus:border-transparent"
                                   style="font-family: Poppins; color: #000000; background-color: #FFFFFF; border-color: #DEE2E7; --tw-ring-color: #078080;"
                                   placeholder="Enter your first name">
                            @error('firstName') <span class="text-xs mt-1 block" style="font-family: Poppins; color: #DC2626;">{{ $message }}</span> @enderror
                        </div>

                        <!-- Last Name -->
                        <div>
                            <label class="text-[13px] font-semibold mb-2 block" style="font-family: Poppins; color: #000000;">
                                Last Name<span style="color: #DC3623;" class="ml-0.5">*</span>
                            </label>
                            <input type="text"
                                   wire:model="lastName"
                                   class="w-full h-[42px] rounded-lg border px-4 text-[14px] focus:outline-none focus:ring-2 focus:border-transparent"
                                   style="font-family: Poppins; color: #000000; background-color: #FFFFFF; border-color: #DEE2E7; --tw-ring-color: #078080;"
                                   placeholder="Enter your last name">
                            @error('lastName') <span class="text-xs mt-1 block" style="font-family: Poppins; color: #DC2626;">{{ $message }}</span> @enderror
                        </div>

                        <!-- Telephone -->
                        <div>
                            <label class="text-[13px] font-semibold mb-2 block" style="font-family: Poppins; color: #000000;">
                                Telephone<span style="color: #DC3623;" class="ml-0.5">*</span>
                            </label>
                            <input type="tel"
                                   wire:model="telephone"
                                   class="w-full h-[42px] rounded-lg border px-4 text-[14px] focus:outline-none focus:ring-2 focus:border-transparent"
                                   style="font-family: Poppins; color: #000000; background-color: #FFFFFF; border-color: #DEE2E7; --tw-ring-color: #078080;"
                                   placeholder="Enter your phone number">
                            @error('telephone') <span class="text-xs mt-1 block" style="font-family: Poppins; color: #DC2626;">{{ $message }}</span> @enderror
                        </div>

                        <!-- Delivery Address -->
                        <div>
                            <label class="text-[13px] font-semibold mb-2 block" style="font-family: Poppins; color: #000000;">
                                Delivery Address<span style="color: #DC3623;" class="ml-0.5">*</span>
                            </label>
                            <input type="text"
                                   wire:model="deliveryAddress"
                                   class="w-full h-[42px] rounded-lg border px-4 text-[14px] focus:outline-none focus:ring-2 focus:border-transparent"
                                   style="font-family: Poppins; color: #000000; background-color: #FFFFFF; border-color: #DEE2E7; --tw-ring-color: #078080;"
                                   placeholder="Enter delivery address">
                            @error('deliveryAddress') <span class="text-xs mt-1 block" style="font-family: Poppins; color: #DC2626;">{{ $message }}</span> @enderror
                        </div>

                        <!-- Same Billing Address -->
                        <div class="flex items-center gap-2.5 pt-2">
                            <input type="checkbox"
                                   wire:model="sameBillingAddress"
                                   id="sameBilling"
                                   class="h-4 w-4 rounded focus:ring-[#078080]"
                                   style="border-color: #DEE2E7; color: #078080;">
                            <label for="sameBilling" class="text-[13px] font-medium" style="font-family: Poppins; color: #000000;">
                                Same Billing Address
                            </label>
                        </div>
                    </div>

                    <!-- Scheduled Order -->
                    <div class="mt-8 pt-6 border-t border-[#DEE2E7]">
                        <h3 class="text-[17px] font-semibold mb-4" style="font-family: Poppins; color: #505050;">3. Scheduled Order</h3>

                        <!-- Delivery Options Info -->
                        <div class="mb-4 p-3 rounded-lg" style="background-color: #E8F2E8;">
                            @if($canUseInstantDelivery)
                                <p class="text-[11px] font-medium" style="font-family: Poppins; color: #16A34A;">✓ Same city delivery - Instant (TODAY only), Time slots & Dates available</p>
                            @elseif($canSelectTimeSlot)
                                <p class="text-[11px] font-medium" style="font-family: Poppins; color: #F59E0B;">⚠ Same province - Time slots & Dates available (No instant)</p>
                            @else
                                <p class="text-[11px] font-medium" style="font-family: Poppins; color: #DC3623;">⚠ Different province - Only date selection available</p>
                            @endif
                        </div>

                        <p class="text-[12px] mb-4" style="font-family: Poppins; color: #888888;">Select one or more delivery dates (Multiple orders will be created for each date)</p>
                        <div class="flex gap-4">
                            <!-- Date Selection -->
                            <div class="flex flex-col gap-2">
                                <button wire:click="toggleDate('{{ now()->format('Y-m-d') }}')"
                                        type="button"
                                        class="rounded-lg px-4 py-3 text-center {{ in_array(now()->format('Y-m-d'), $selectedDates) ? 'ring-2 ring-[#078080]' : '' }}"
                                        style="background-color: #E9EAEC;">
                                    <p class="text-[11px] font-medium" style="font-family: Poppins; color: #505050;">Today<br>({{ now()->format('d M') }})</p>
                                </button>
                                <button wire:click="toggleDate('{{ now()->addDay()->format('Y-m-d') }}')"
                                        type="button"
                                        class="rounded-lg px-4 py-3 text-center {{ in_array(now()->addDay()->format('Y-m-d'), $selectedDates) ? 'ring-2 ring-[#078080]' : '' }}"
                                        style="background-color: #E9EAEC;">
                                    <p class="text-[11px] font-medium" style="font-family: Poppins; color: #505050;">Tomorrow<br>({{ now()->addDay()->format('d M') }})</p>
                                </button>
                                <button wire:click="toggleDate('{{ now()->addDays(2)->format('Y-m-d') }}')"
                                        type="button"
                                        class="rounded-lg px-4 py-3 text-center {{ in_array(now()->addDays(2)->format('Y-m-d'), $selectedDates) ? 'ring-2 ring-[#078080]' : '' }}"
                                        style="background-color: #E9EAEC;">
                                    <p class="text-[11px] font-medium" style="font-family: Poppins; color: #505050;">Day After<br>({{ now()->addDays(2)->format('d M') }})</p>
                                </button>
                                <button wire:click="toggleDate('{{ now()->addDays(3)->format('Y-m-d') }}')"
                                        type="button"
                                        class="rounded-lg px-4 py-3 text-center {{ in_array(now()->addDays(3)->format('Y-m-d'), $selectedDates) ? 'ring-2 ring-[#078080]' : '' }}"
                                        style="background-color: #E9EAEC;">
                                    <p class="text-[11px] font-medium" style="font-family: Poppins; color: #505050;">{{ now()->addDays(3)->format('l') }}<br>({{ now()->addDays(3)->format('d M') }})</p>
                                </button>
                            </div>

                            <!-- Time/Instant Selection (conditional) -->
                            <div class="flex-1 flex flex-col gap-2">
                                @php
                                    $todaySelected = in_array(now()->format('Y-m-d'), $selectedDates);
                                @endphp

                                @if($canUseInstantDelivery && $todaySelected)
                                    <!-- Instant Delivery Option (Same City & Same Day Only) -->
                                    <button wire:click="toggleInstantDelivery"
                                            type="button"
                                            class="rounded-lg px-3 py-2 flex items-center justify-between {{ $deliveryTime === 'instant' ? 'ring-2 ring-[#078080] bg-teal-50' : '' }}"
                                            style="{{ $deliveryTime === 'instant' ? '' : 'background-color: #E9EAEC;' }}">
                                        <span class="text-[10px] font-medium" style="font-family: Poppins; color: #505050;">
                                            @if($deliveryTime === 'instant')
                                                ✓ Instant (30 min - 1 hour)
                                            @else
                                                Instant (30 min - 1 hour)
                                            @endif
                                        </span>
                                        <span class="rounded-lg px-2 py-1 text-[7px] font-medium" style="font-family: Poppins; background-color: #E8F2E8; color: #505050;">Same Day Only</span>
                                    </button>
                                @elseif($canUseInstantDelivery && !$todaySelected)
                                    <!-- Instant Delivery Not Available (Today not selected) -->
                                    <div class="rounded-lg px-3 py-2 bg-gray-100 opacity-60">
                                        <span class="text-[10px] font-medium text-gray-500" style="font-family: Poppins;">
                                            Instant delivery (Select "Today" to enable)
                                        </span>
                                    </div>
                                @endif

                                @if($canSelectTimeSlot)
                                    <!-- Time Slot Selection (Same City or Same Province) -->
                                    <div class="text-[11px] font-semibold mb-2" style="font-family: Poppins; color: #505050;">Select Time Slot (3 AM - 8 PM):</div>
                                    @foreach($selectedDates as $date)
                                        <div class="mb-3 p-2 rounded-lg" style="background-color: #F5F5F5;">
                                            <p class="text-[10px] font-semibold mb-2" style="font-family: Poppins; color: #505050;">{{ \Carbon\Carbon::parse($date)->format('d M Y') }}</p>
                                            @php
                                                $availableSlots = $this->getAvailableTimeSlots($date);
                                            @endphp
                                            @if(count($availableSlots) > 0)
                                                <select wire:change="setTimeSlot('{{ $date }}', $event.target.value)" class="w-full rounded px-2 py-1 text-[10px] border bg-white text-black" style="font-family: Poppins; border-color: #DEE2E7; color: #000000;">
                                                    <option value="" style="color: #000000;">Select time</option>
                                                    @foreach($availableSlots as $slot)
                                                        <option value="{{ $slot['value'] }}" {{ isset($selectedTimeSlots[$date]) && $selectedTimeSlots[$date] === $slot['value'] ? 'selected' : '' }} style="color: #000000;">
                                                            {{ $slot['label'] }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            @else
                                                <p class="text-[9px] text-red-600 italic" style="font-family: Poppins;">No time slots available for this date (past date or after 8 PM)</p>
                                            @endif
                                        </div>
                                    @endforeach
                                @endif

                                @if($canOnlySelectDate)
                                    <!-- Date Only Message (Different Province) -->
                                    <div class="p-3 rounded-lg text-center" style="background-color: #FEF3C7;">
                                        <p class="text-[10px] font-medium" style="font-family: Poppins; color: #92400E;">
                                            Time slot selection not available for different province delivery
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Selected Dates Summary -->
                        @if(count($selectedDates) > 0)
                            <div class="mt-4 p-3 rounded-lg" style="background-color: #F0F9FF;">
                                @php
                                    $todayInSelection = in_array(now()->format('Y-m-d'), $selectedDates);
                                    $instantForToday = $deliveryTime === 'instant' && $todayInSelection;
                                @endphp
                                <p class="text-[11px] font-semibold mb-2" style="font-family: Poppins; color: #505050;">
                                    @if($instantForToday)
                                        Selected Dates ({{ count($selectedDates) }}) - Instant for Today ⚡
                                    @else
                                        Selected Dates ({{ count($selectedDates) }})
                                    @endif
                                </p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($selectedDates as $date)
                                        @php
                                            $isToday = $date === now()->format('Y-m-d');
                                        @endphp
                                        <span class="px-2 py-1 rounded text-[10px]" style="font-family: Poppins; background-color: #078080; color: #FFFFFF;">
                                            {{ \Carbon\Carbon::parse($date)->format('d M Y') }}
                                            @if($deliveryTime === 'instant' && $isToday)
                                                - Instant (30-60 min)
                                            @elseif(isset($selectedTimeSlots[$date]))
                                                - {{ $selectedTimeSlots[$date] }}
                                            @endif
                                        </span>
                                    @endforeach
                                </div>
                                <p class="text-[10px] mt-2" style="font-family: Poppins; color: #888888;">
                                    {{ count($selectedDates) }} separate order(s) will be created
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Right Column: Payment & Summary -->
                <div class="space-y-6 w-[409px] shrink-0">
                    <!-- Payment Method -->
                    <div class="rounded-lg border p-6" style="background-color: #FFFFFF; border-color: #DEE2E7;">
                        <div class="mb-6 flex items-start justify-between gap-3">
                            <h2 class="text-[17px] font-semibold" style="font-family: Poppins; color: #505050;">4. Select Payment Method</h2>
                            <div class="flex items-center gap-2 shrink-0">
                                <div class="rounded-full size-6 flex items-center justify-center" style="background-color: #F5F5F5;">
                                    <svg class="h-3.5 w-3.5" style="color: #505050;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                                <span class="text-[7px] font-bold tracking-tight leading-tight uppercase" style="font-family: Poppins; color: #000000;">Secure<br>Payment</span>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <!-- Credit Card -->
                            <button wire:click="$set('paymentMethod', 'credit_card')"
                                    type="button"
                                    class="w-full border-2 rounded-lg flex items-center justify-between px-4 py-3.5 hover:border-[#078080] transition-colors {{ $paymentMethod === 'credit_card' ? 'ring-2 ring-[#078080]' : '' }}"
                                    style="background-color: #FFFFFF; border-color: {{ $paymentMethod === 'credit_card' ? '#078080' : '#DEE2E7' }};">
                                <div class="flex items-center gap-3">
                                    <svg class="h-6 w-6" style="color: #505050;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                    </svg>
                                    <span class="text-[13px] font-semibold" style="font-family: Poppins; color: #000000;">Credit/Debit Card</span>
                                </div>
                                <svg class="h-5 w-5" style="color: #BBBBBB;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>

                            <!-- Bank Transfer -->
                            <button wire:click="$set('paymentMethod', 'bank_transfer')"
                                    type="button"
                                    class="w-full border-2 rounded-lg flex items-center justify-between px-4 py-3.5 hover:border-[#078080] transition-colors {{ $paymentMethod === 'bank_transfer' ? 'ring-2 ring-[#078080]' : '' }}"
                                    style="background-color: #FFFFFF; border-color: {{ $paymentMethod === 'bank_transfer' ? '#078080' : '#DEE2E7' }};">
                                <div class="flex items-center gap-3">
                                    <svg class="h-7 w-7" style="color: #505050;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                    </svg>
                                    <span class="text-[13px] font-semibold" style="font-family: Poppins; color: #000000;">Bank Transfer</span>
                                </div>
                                <svg class="h-5 w-5" style="color: #BBBBBB;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="rounded-lg border p-6" style="background-color: #FFFFFF; border-color: #DEE2E7;">
                        <h3 class="text-[17px] font-semibold mb-4" style="font-family: Poppins; color: #505050;">Order Summary</h3>

                        @if ($selectedItems->isNotEmpty())
                            <div class="text-[14px] font-medium text-right mb-4" style="font-family: Poppins; color: #4D4D4D;">
                                {{ $selectedItems->first()->first()->produk->penjual->nama_toko ?? 'Toko Sayur Serba Jawa' }}
                            </div>

                            <div class="space-y-3 mb-6">
                                @foreach ($selectedItems->flatten(1)->take(2) as $item)
                                    <div class="flex justify-between items-start gap-3">
                                        <span class="text-[13px] font-semibold text-black flex-1" style="font-family: Poppins;">{{ $item->produk->nama_produk ?? 'Product Unavailable' }}</span>
                                        <span class="text-[13px] font-semibold text-black whitespace-nowrap" style="font-family: Poppins;">Rp {{ number_format(($item->produk->harga ?? 0) * $item->quantity, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="space-y-3 mb-6 border-t border-[#DEE2E7] pt-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-[13px] font-bold text-[#505050] uppercase tracking-wide" style="font-family: Poppins;">Subtotal</span>
                                    <span class="text-[13px] font-bold text-black" style="font-family: Poppins;">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-[13px] font-medium text-black" style="font-family: Poppins;">Tax</span>
                                    <span class="text-[13px] font-medium text-black" style="font-family: Poppins;">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-[13px] font-medium text-black" style="font-family: Poppins;">Shipping</span>
                                    <span class="text-[13px] font-medium text-black" style="font-family: Poppins;">Rp {{ number_format($shipping, 0, ',', '.') }}</span>
                                </div>
                                @if($discount > 0)
                                    <div class="flex justify-between items-center">
                                        <span class="text-[13px] font-medium" style="font-family: Poppins; color: #16A34A;">Discount</span>
                                        <span class="text-[13px] font-medium" style="font-family: Poppins; color: #16A34A;">-Rp {{ number_format($discount, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                                <p class="text-[11px] font-normal text-[#505050] tracking-wide" style="font-family: Poppins;">
                                    SiCepat Halu (Estimasi: 1-3 Hari)
                                </p>
                            </div>

                            <!-- Order Total -->
                            <div class="bg-[#CECECE] rounded-lg px-5 py-4 mb-6">
                                <div class="flex items-center justify-between">
                                    <span class="text-[17px] font-semibold text-black" style="font-family: Poppins;">Order Total</span>
                                    <span class="text-[20px] font-bold text-black" style="font-family: Poppins;">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Email Promotion -->
                            <div class="flex items-start gap-2.5 mb-6">
                                <input type="checkbox"
                                       wire:model="emailPromotion"
                                       id="emailPromo"
                                       class="h-4 w-4 rounded border-[#DEE2E7] text-[#078080] focus:ring-[#078080] mt-0.5 shrink-0">
                                <label for="emailPromo" class="text-[12px] font-medium text-black leading-snug" style="font-family: Poppins;">
                                    Email me about new products, deals and more!
                                </label>
                            </div>

                            <!-- Complete Order Button -->
                            <button wire:click="completeOrder"
                                    type="button"
                                    class="w-full bg-[#078080] rounded-lg text-white px-8 py-4 text-[17px] font-bold hover:bg-[#066666] transition-colors shadow-sm"
                                    style="font-family: Poppins;">
                                Complete Order
                            </button>

                            <p class="mt-4 text-[10px] font-semibold text-[#767676] text-center leading-relaxed" style="font-family: Poppins;">
                                *By signing up or placing an order, you're consenting to our privacy policy.
                            </p>
                        @else
                            <p class="text-center text-[14px] text-[#888] py-8" style="font-family: Poppins;">No items in checkout</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
