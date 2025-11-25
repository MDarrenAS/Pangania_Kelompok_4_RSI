<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Cart;
use App\Models\Pembeli;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Pengiriman;
use App\Models\Pembayaran;
use App\Models\Voucher;
use App\Models\OrderActivity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Checkout extends Component
{
    public $email = '';
    public $firstName = '';
    public $lastName = '';
    public $telephone = '';
    public $deliveryAddress = '';
    public $sameBillingAddress = true;
    public $paymentMethod = 'credit_card';
    public $selectedDates = []; // Multiple dates selection
    public $selectedTimeSlots = []; // Time slots for each date [date => time]
    public $deliveryTime = null;
    public $couponCode = '';
    public $appliedVoucher = null;
    public $discount = 0;

    // Location matching flags
    public $canUseInstantDelivery = false;
    public $canSelectTimeSlot = false;
    public $canOnlySelectDate = false;

    public $emailPromotion = true;
    public $singleProductCheckout = false;
    public $productId = null;

    protected $rules = [
        'email' => 'required|email',
        'firstName' => 'required|string|max:255',
        'lastName' => 'required|string|max:255',
        'telephone' => 'required|string|max:20',
        'deliveryAddress' => 'required|string|max:500',
        'selectedDates' => 'required|array|min:1',
    ];

    public function mount($product_id = null)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $pembeli = Pembeli::where('id_akun', Auth::id())->first();

        // Remove cart items with soft-deleted products
        if ($pembeli) {
            Cart::where('id_pembeli', $pembeli->id_pembeli)
                ->whereHas('produk', function ($q) {
                    $q->whereNotNull('deleted_at');
                })
                ->delete();
        }

        // Check if this is a single product checkout
        if ($product_id) {
            $this->singleProductCheckout = true;
            $this->productId = $product_id;
        }

        // Pre-fill user data
        $user = Auth::user();

        if ($pembeli) {
            $this->email = $user->email;
            $this->firstName = explode(' ', $user->name)[0] ?? '';
            $this->lastName = implode(' ', array_slice(explode(' ', $user->name), 1)) ?? '';
            $this->telephone = $pembeli->nomor_telepon_usaha ?? '';
            $this->deliveryAddress = $pembeli->alamat_pengiriman_default ?? '';

            // Determine delivery options based on location
            $this->determineDeliveryOptions();
        }

        // Initialize with today's date
        $this->selectedDates = [now()->format('Y-m-d')];
    }

    private function determineDeliveryOptions()
    {
        $pembeli = Auth::user()->pembeli;

        if (!$pembeli) {
            $this->canOnlySelectDate = true;
            return;
        }

        // Get selected cart items based on checkout mode
        if ($this->singleProductCheckout && $this->productId) {
            // Single product checkout - get only the specific product from cart
            $selectedItems = Cart::where('id_pembeli', $pembeli->id_pembeli)
                ->where('id_produk', $this->productId)
                ->with('produk.penjual')
                ->get();

            // If product not in cart yet (Buy Now might have timing issue), get it directly
            if ($selectedItems->isEmpty()) {
                $product = \App\Models\Produk::with('penjual')->find($this->productId);
                if ($product) {
                    // Create a temporary cart-like object for location checking
                    $tempCart = new \stdClass();
                    $tempCart->produk = $product;
                    $selectedItems = collect([$tempCart]);
                }
            }
        } else {
            // Normal checkout - get all items in cart
            $selectedItems = Cart::where('id_pembeli', $pembeli->id_pembeli)
                ->where('is_selected', true)
                ->with('produk.penjual')
                ->get();
        }

        if ($selectedItems->isEmpty()) {
            $this->canOnlySelectDate = true;
            return;
        }

        // Get all unique sellers
        $sellers = $selectedItems->pluck('produk.penjual')->unique('id_penjual');

        $buyerProvince = $pembeli->province;
        $buyerCity = $pembeli->city_regency;

        $allSameCity = true;
        $allSameProvince = true;

        foreach ($sellers as $seller) {
            if ($seller->city_regency !== $buyerCity) {
                $allSameCity = false;
            }
            if ($seller->province !== $buyerProvince) {
                $allSameProvince = false;
            }
        }

        // Set delivery options based on location matching
        if ($allSameCity) {
            // Same city: Can use instant delivery + time slots + dates
            $this->canUseInstantDelivery = true;
            $this->canSelectTimeSlot = true;
            $this->canOnlySelectDate = false;
        } elseif ($allSameProvince) {
            // Same province, different city: Can use time slots + dates (NO instant)
            $this->canUseInstantDelivery = false;
            $this->canSelectTimeSlot = true;
            $this->canOnlySelectDate = false;
        } else {
            // Different province: Can ONLY select dates
            $this->canUseInstantDelivery = false;
            $this->canSelectTimeSlot = false;
            $this->canOnlySelectDate = true;
        }
    }

    public function toggleDate($date)
    {
        if (in_array($date, $this->selectedDates)) {
            // Remove date if already selected
            $this->selectedDates = array_values(array_diff($this->selectedDates, [$date]));
            // Also remove the time slot for this date
            unset($this->selectedTimeSlots[$date]);

            // If removing today's date, clear instant delivery
            if ($date === now()->format('Y-m-d') && $this->deliveryTime === 'instant') {
                $this->deliveryTime = null;
            }
        } else {
            // Add date
            $this->selectedDates[] = $date;
        }
    }

    public function setTimeSlot($date, $time)
    {
        $this->selectedTimeSlots[$date] = $time;
    }

    public function toggleInstantDelivery()
    {
        // Toggle instant delivery on/off
        if ($this->deliveryTime === 'instant') {
            $this->deliveryTime = null; // Unselect
        } else {
            $this->deliveryTime = 'instant'; // Select
        }
    }

    public function getAvailableTimeSlots($date)
    {
        $slots = [];
        $selectedDate = Carbon::parse($date);
        $now = now();

        // Don't show slots for past dates
        if ($selectedDate->isPast() && !$selectedDate->isToday()) {
            return $slots;
        }

        // Working hours: 3 AM (03:00) to 8 PM (20:00)
        $startHour = 3;
        $endHour = 20;

        // If selecting today, start from current hour + 1
        if ($selectedDate->isToday()) {
            $currentHour = $now->hour;
            $startHour = max($startHour, $currentHour + 1);

            // If it's already past 8 PM, no slots available
            if ($startHour >= $endHour) {
                return $slots;
            }
        }

        // Generate hourly slots
        for ($hour = $startHour; $hour < $endHour; $hour++) {
            $timeStart = str_pad($hour, 2, '0', STR_PAD_LEFT) . ':00';
            $timeEnd = str_pad($hour + 1, 2, '0', STR_PAD_LEFT) . ':00';
            $slots[] = [
                'value' => $timeStart,
                'label' => $timeStart . ' - ' . $timeEnd,
            ];
        }

        return $slots;
    }

    public function applyCoupon()
    {
        if (empty($this->couponCode)) {
            session()->flash('coupon-error', 'Please enter a coupon code');
            return;
        }

        $voucher = Voucher::where('kode_voucher', strtoupper($this->couponCode))
            ->where('is_active', true)
            ->first();

        if (!$voucher) {
            session()->flash('coupon-error', 'Invalid coupon code');
            $this->appliedVoucher = null;
            $this->discount = 0;
            return;
        }

        $pembeli = Pembeli::where('id_akun', Auth::id())->first();
        $selectedItems = Cart::where('id_pembeli', $pembeli->id_pembeli)
            ->where('is_selected', true)
            ->with('produk')
            ->get();

        $subtotal = $selectedItems->sum(function ($item) {
            return ($item->produk->harga ?? 0) * $item->quantity;
        });

        if (!$voucher->isValid($subtotal)) {
            session()->flash('coupon-error', 'Voucher is not valid or minimum purchase not met');
            $this->appliedVoucher = null;
            $this->discount = 0;
            return;
        }

        $this->appliedVoucher = $voucher;
        $this->discount = $voucher->calculateDiscount($subtotal);

        session()->flash('coupon-success', 'Coupon applied successfully! Discount: Rp ' . number_format($this->discount, 0, ',', '.'));
    }

    public function removeCoupon()
    {
        $this->appliedVoucher = null;
        $this->discount = 0;
        $this->couponCode = '';
        session()->forget(['coupon-success', 'coupon-error']);
    }

    public function completeOrder()
    {
        $this->validate();

        $pembeli = Pembeli::where('id_akun', Auth::id())->first();

        if (!$pembeli) {
            session()->flash('error', 'Buyer not found');
            return;
        }

        // Get cart items based on checkout mode
        if ($this->singleProductCheckout && $this->productId) {
            // Single product checkout
            $selectedItems = Cart::where('id_pembeli', $pembeli->id_pembeli)
                ->where('id_produk', $this->productId)
                ->with('produk.penjual')
                ->get();
        } else {
            // Normal checkout - get all cart items
            $selectedItems = Cart::where('id_pembeli', $pembeli->id_pembeli)
                ->where('is_selected', true)
                ->with('produk.penjual')
                ->get();
        }

        if ($selectedItems->isEmpty()) {
            session()->flash('error', 'No items in cart for checkout');
            return redirect()->route('cart.index');
        }

        if (empty($this->selectedDates)) {
            session()->flash('error', 'Please select at least one delivery date');
            return;
        }

        // Validate time slots for dates that require them
        if ($this->canSelectTimeSlot) {
            foreach ($this->selectedDates as $date) {
                $isToday = $date === now()->format('Y-m-d');
                $hasTimeSlot = isset($this->selectedTimeSlots[$date]);
                $hasInstant = ($this->deliveryTime === 'instant' && $isToday);

                // For non-today dates or today without instant, require time slot
                if (!$hasInstant && !$hasTimeSlot) {
                    session()->flash('error', 'Please select a time slot for ' . Carbon::parse($date)->format('d M Y'));
                    return;
                }
            }
        }

        try {
            DB::beginTransaction();

            // Calculate totals
            $subtotal = $selectedItems->sum(function ($item) {
                return ($item->produk->harga ?? 0) * $item->quantity;
            });

            $tax = $subtotal * 0.10; // 10% tax
            $shippingCost = 8.14 * 15000; // Convert to IDR (example rate)

            // Apply discount
            $discount = $this->discount;

            $total = $subtotal + $tax + $shippingCost - $discount;

            // Group items by seller
            $itemsBySeller = $selectedItems->groupBy('produk.id_penjual');

            $createdOrders = [];

            // Create separate order for each date
            foreach ($this->selectedDates as $date) {
                $deliveryDate = Carbon::parse($date);

                // Create order for each seller on this date
                foreach ($itemsBySeller as $sellerId => $sellerItems) {
                    // Calculate seller's subtotal
                    $sellerSubtotal = $sellerItems->sum(function ($item) {
                        return ($item->produk->harga ?? 0) * $item->quantity;
                    });

                    // Proportional discount for this seller
                    $sellerDiscount = ($sellerSubtotal / $subtotal) * $discount;
                    $sellerTax = $sellerSubtotal * 0.10;
                    $sellerShipping = ($sellerSubtotal / $subtotal) * $shippingCost;
                    $sellerTotal = $sellerSubtotal + $sellerTax + $sellerShipping - $sellerDiscount;

                    // Generate order ID
                    $orderId = 'ORD-' . $deliveryDate->format('Ymd') . '-' . $sellerId . '-' . strtoupper(substr(uniqid(), -6));

                    // Determine delivery time based on options and selection
                    $deliveryTime = $this->getDeliveryTimeForDate($date);

                    // Determine delivery type (instant or scheduled)
                    // Instant is ONLY for same-day delivery
                    $isToday = $date === now()->format('Y-m-d');
                    $deliveryType = ($this->canUseInstantDelivery && $this->deliveryTime === 'instant' && $isToday) ? 'instant' : 'scheduled';

                    // Create shipping record first
                    $pengiriman = Pengiriman::create([
                        'alamat_tujuan' => $this->deliveryAddress,
                        'tanggal_pengiriman_dijadwalkan' => $deliveryDate,
                        'waktu_pengiriman_dijadwalkan' => $deliveryTime,
                        'status_pengiriman' => 'Pending',
                        'delivery_type' => $deliveryType,
                    ]);

                    // Create order
                    $order = Pesanan::create([
                        'id_pesanan' => $orderId,
                        'id_pembeli' => $pembeli->id_pembeli,
                        'tanggal_pesanan' => now(),
                        'total_harga' => $sellerTotal,
                        'status_pesanan' => 'Pending',
                        'id_pengiriman' => $pengiriman->id_pengiriman,
                    ]);

                    // Create order details for this seller's items
                    foreach ($sellerItems as $item) {
                        // Check stock availability
                        $product = $item->produk;
                        if (!$product) {
                            throw new \Exception("Product no longer available");
                        }

                        if ($product->stok < $item->quantity) {
                            throw new \Exception("Insufficient stock for product: {$product->nama_produk}. Only {$product->stok} items available.");
                        }

                        // Deduct stock
                        $product->decrement('stok', $item->quantity);

                        DetailPesanan::create([
                            'id_pesanan' => $order->id_pesanan,
                            'id_produk' => $item->id_produk,
                            'jumlah' => $item->quantity,
                            'harga_saat_pesan' => $product->harga,
                            'subtotal' => $product->harga * $item->quantity,
                        ]);
                    }

                    // Create payment record
                    Pembayaran::create([
                        'id_pesanan' => $order->id_pesanan,
                        'metode_pembayaran' => $this->getPaymentMethodName(),
                        'jumlah_bayar' => $sellerTotal,
                        'status_pembayaran' => 'Pending',
                        'tanggal_pembayaran' => now(),
                    ]);

                    // Create order activity notification for "Order Was Made!"
                    OrderActivity::create([
                        'id_pesanan' => $order->id_pesanan,
                        'activity_type' => OrderActivity::TYPE_CONFIRMED,
                        'description' => 'Order has been placed successfully',
                        'activity_timestamp' => now(),
                    ]);

                    $createdOrders[] = $order->id_pesanan;
                }
            }

            // Update voucher usage if applied
            if ($this->appliedVoucher) {
                $this->appliedVoucher->increment('digunakan');
            }

            // Delete cart items
            if ($this->singleProductCheckout && $this->productId) {
                // Only delete the specific product from cart
                Cart::where('id_pembeli', $pembeli->id_pembeli)
                    ->where('id_produk', $this->productId)
                    ->delete();
            } else {
                // Delete only selected cart items
                Cart::where('id_pembeli', $pembeli->id_pembeli)
                    ->where('is_selected', true)
                    ->delete();
            }

            DB::commit();

            session()->flash('success', count($createdOrders) . ' order(s) placed successfully!');

            // Redirect to home page with success message
            return redirect()->route('home')->with('success', 'Your order has been placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Error placing order: ' . $e->getMessage());
        }
    }

    private function getDeliveryTimeForDate($date)
    {
        // Instant delivery is ONLY for same-day (today) delivery
        $isToday = $date === now()->format('Y-m-d');

        // If instant delivery is selected and available AND it's for today
        if ($this->canUseInstantDelivery && $this->deliveryTime === 'instant' && $isToday) {
            // Calculate instant delivery time (30 min - 1 hour from now)
            return now()->addMinutes(30)->format('H:i:s');
        }

        // If time slot is selected for this date
        if (isset($this->selectedTimeSlots[$date])) {
            return $this->selectedTimeSlots[$date] . ':00';
        }

        // Default: Use the selected delivery time or default to 10:00
        return match($this->deliveryTime) {
            '10-30-minutes' => now()->addMinutes(30)->format('H:i:s'),
            '1-hour' => now()->addHour()->format('H:i:s'),
            default => '10:00:00',
        };
    }

    private function getDeliveryTime()
    {
        return match($this->deliveryTime) {
            '10-30-minutes' => '10:00:00',
            '1-hour' => '11:00:00',
            default => '10:00:00',
        };
    }

    private function getPaymentMethodName()
    {
        return match($this->paymentMethod) {
            'credit_card' => 'Credit/Debit Card',
            'bank_transfer' => 'Bank Transfer',
            'cod' => 'Cash on Delivery',
            default => 'Credit/Debit Card',
        };
    }

    public function render()
    {
        $pembeli = Pembeli::where('id_akun', Auth::id())->first();

        $selectedItems = collect();
        $subtotal = 0;
        $tax = 0;
        $shipping = 0;
        $total = 0;

        if ($pembeli) {
            // Get cart items based on checkout mode
            if ($this->singleProductCheckout && $this->productId) {
                // Single product checkout - only get the specific product
                $allItems = Cart::where('id_pembeli', $pembeli->id_pembeli)
                    ->where('id_produk', $this->productId)
                    ->with('produk.penjual')
                    ->get();

                // If product not in cart yet (Buy Now), get it directly
                if ($allItems->isEmpty()) {
                    $product = \App\Models\Produk::with('penjual')->find($this->productId);
                    if ($product) {
                        // Create a temporary cart-like object
                        $tempCart = new Cart();
                        $tempCart->id_produk = $product->id_produk;
                        $tempCart->produk = $product;
                        $tempCart->quantity = 1; // Default quantity
                        $tempCart->id_pembeli = $pembeli->id_pembeli;
                        $allItems = collect([$tempCart]);
                    }
                }

                $selectedItems = $allItems->groupBy('produk.id_penjual');
            } else {
                // Normal checkout - get all items in cart
                $allItems = Cart::where('id_pembeli', $pembeli->id_pembeli)
                    ->where('is_selected', true)
                    ->with('produk.penjual')
                    ->get();

                $selectedItems = $allItems->groupBy('produk.id_penjual');
            }

            $subtotal = $allItems->sum(function ($item) {
                return ($item->produk->harga ?? 0) * $item->quantity;
            });

            $tax = $subtotal * 0.10; // 10% tax
            $shipping = 8.14 * 15000; // Convert to IDR
            $total = $subtotal + $tax + $shipping - $this->discount;
        }

        return view('livewire.checkout', [
            'selectedItems' => $selectedItems,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'shipping' => $shipping,
            'total' => $total,
            'discount' => $this->discount,
        ]);
    }
}
