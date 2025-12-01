# 4.2 Program Implementation Code

Setiap anggota kelompok menuliskan implementasi kode sumber berdasarkan 1 kelas / modul yang terdapat pada Class Diagram / Arsitektur Modul pada dokumen sebelumnya.

---

## [DA - SC01] ProductController

**Fitur:** Tampilan Etalase Produk & Pencarian/Filter

```php
1   <?php
2   
3   namespace App\Http\Controllers;
4   
5   use App\Models\Produk;
6   use Illuminate\Http\Request;
7   
8   class ProductController extends Controller
9   {
10      /**
11       * Display a listing of products
12       */
13      public function index()
14      {
15          $products = Produk::with(['penjual', 'kategori', 'reviews'])
16              ->where('stok', '>', 0)
17              ->paginate(12);
18  
19          return view('product.index', compact('products'));
20      }
21  
22      /**
23       * Display the product detail page
24       */
25      public function show($id)
26      {
27          $product = Produk::with(['penjual', 'kategori', 'reviews'])
28              ->findOrFail($id);
29  
30          return view('product.show', compact('product'));
31      }
32  
33      /**
34       * Display search results
35       */
36      public function search(Request $request)
37      {
38          $query = $request->input('q');
39          $category = $request->input('category');
40          $location = $request->input('location');
41          $minPrice = $request->input('min_price');
42          $maxPrice = $request->input('max_price');
43          $sortBy = $request->input('sort_by', 'popularity');
44  
45          $products = Produk::with(['penjual', 'kategori', 'reviews'])
46              ->where('stok', '>', 0)
47              ->when($query, function ($q) use ($query) {
48                  $q->where('nama_produk', 'like', "%{$query}%");
49              })
50              ->when($category, function ($q) use ($category) {
51                  $q->where('id_kategori_produk', $category);
52              })
53              ->when($location, function ($q) use ($location) {
54                  $q->whereHas('penjual', function ($query) use ($location) {
55                      $query->where('province', $location);
56                  });
57              })
58              ->when($minPrice, function ($q) use ($minPrice) {
59                  $q->where('harga', '>=', $minPrice);
60              })
61              ->when($maxPrice, function ($q) use ($maxPrice) {
62                  $q->where('harga', '<=', $maxPrice);
63              })
64              ->when($sortBy === 'popularity', function ($q) {
65                  $q->withCount('detailPesanan')
66                    ->orderBy('detail_pesanan_count', 'desc');
67              })
68              ->when($sortBy === 'price_low', function ($q) {
69                  $q->orderBy('harga', 'asc');
70              })
71              ->when($sortBy === 'price_high', function ($q) {
72                  $q->orderBy('harga', 'desc');
73              })
74              ->when($sortBy === 'newest', function ($q) {
75                  $q->latest();
76              })
77              ->paginate(9);
78  
79          return view('product.search', compact('products', 'query'));
80      }
81  }
```

---

## [DA - SC02] SellerController

**Fitur:** Pengunggahan Produk & Mengelola Pesanan Masuk (Seller)


## [DA - SC03] CartController

**Fitur:** Pembuatan Pesanan (Keranjang Belanja)

```php
1   <?php
2   
3   namespace App\Http\Controllers;
4   
5   use App\Models\Cart;
6   use App\Models\Pembeli;
7   use App\Models\Produk;
8   use Illuminate\Http\Request;
9   use Illuminate\Support\Facades\Auth;
10  
11  class CartController extends Controller
12  {
13      public function add(Request $request)
14      {
15          $request->validate([
16              'id_produk' => 'required|string|exists:produk,id_produk',
17              'quantity' => 'required|integer|min:1'
18          ]);
19  
20          // Get pembeli record for authenticated user
21          $pembeli = Pembeli::where('id_akun', Auth::id())->first();
22  
23          if (!$pembeli) {
24              return response()->json([
25                  'success' => false,
26                  'message' => 'Profil pembeli tidak ditemukan'
27              ], 404);
28          }
29  
30          // Check if product exists and has enough stock
31          $produk = Produk::findOrFail($request->id_produk);
32  
33          if ($produk->stok < $request->quantity) {
34              return response()->json([
35                  'success' => false,
36                  'message' => 'Stok tidak mencukupi'
37              ], 400);
38          }
39  
40          // Check if item already in cart
41          $cartItem = Cart::where('id_pembeli', $pembeli->id_pembeli)
42                          ->where('id_produk', $request->id_produk)
43                          ->first();
44  
45          if ($cartItem) {
46              // Update quantity
47              $newQuantity = $cartItem->quantity + $request->quantity;
48  
49              if ($produk->stok < $newQuantity) {
50                  return response()->json([
51                      'success' => false,
52                      'message' => 'Stok tidak mencukupi'
53                  ], 400);
54              }
55  
56              $cartItem->quantity = $newQuantity;
57              $cartItem->save();
58          } else {
59              // Create new cart item
60              Cart::create([
61                  'id_pembeli' => $pembeli->id_pembeli,
62                  'id_produk' => $request->id_produk,
63                  'quantity' => $request->quantity,
64                  'is_selected' => true
65              ]);
66          }
67  
68          return response()->json([
69              'success' => true,
70              'message' => 'Produk berhasil ditambahkan ke keranjang'
71          ]);
72      }
73  }
```

---

## [DA - SC04] OrderController

**Fitur:** Riwayat Pemesanan (Detail Pesanan)

```php
1   <?php
2   
3   namespace App\Http\Controllers;
4   
5   use App\Models\Pesanan;
6   use Illuminate\Http\Request;
7   use Illuminate\Support\Facades\Auth;
8   
9   class OrderController extends Controller
10  {
11      public function show($id)
12      {
13          $user = Auth::user();
14  
15          // Get the order with all relationships
16          $order = Pesanan::with([
17              'detailPesanan.produk.penjual.akun',
18              'pembeli.akun',
19              'pengiriman',
20              'pembayaran',
21              'activities'
22          ])->where('id_pesanan', $id)->firstOrFail();
23  
24          // Check if user has permission to view this order
25          if ($user->isBuyer()) {
26              // Buyers can only view their own orders
27              if ($order->id_pembeli !== $user->pembeli->id_pembeli) {
28                  abort(403, 'Unauthorized access');
29              }
30          } elseif ($user->isSeller()) {
31              // Sellers can only view orders containing their products
32              $penjual = $user->penjual;
33              $productIds = $penjual->produk->pluck('id_produk');
34  
35              $hasSellerProduct = $order->detailPesanan->contains(function($item) use ($productIds) {
36                  return $productIds->contains($item->id_produk);
37              });
38  
39              if (!$hasSellerProduct) {
40                  abort(403, 'Unauthorized access');
41              }
42          }
43  
44          return view('orders.detail', compact('order'));
45      }
46  }
```

---

## [DA - SC05] ProfileController

**Fitur:** Riwayat Pemesanan & Notifikasi

```php
1   <?php
2   
3   namespace App\Http\Controllers;
4   
5   use App\Models\Pesanan;
6   use App\Models\Produk;
7   use App\Models\OrderActivity;
8   use Illuminate\Http\Request;
9   use Illuminate\Support\Facades\Auth;
10  
11  class ProfileController extends Controller
12  {
13      public function index()
14      {
15          return view('profile.index', ['section' => 'profile']);
16      }
17  
18      public function orders()
19      {
20          $user = Auth::user();
21          $ongoingOrders = collect();
22          $pastOrders = collect();
23  
24          if ($user->isBuyer()) {
25              // For buyers: get their orders with seller info
26              $pembeli = $user->pembeli;
27              if ($pembeli) {
28                  $ongoingOrders = Pesanan::with(['detailPesanan.produk.penjual.akun', 'pengiriman'])
29                      ->where('id_pembeli', $pembeli->id_pembeli)
30                      ->whereIn('status_pesanan', ['Pending', 'Diproses', 'Processing', 'Dikirim', 'Shipping'])
31                      ->latest('tanggal_pesanan')
32                      ->get();
33  
34                  $pastOrders = Pesanan::with(['detailPesanan.produk.penjual.akun', 'pengiriman'])
35                      ->where('id_pembeli', $pembeli->id_pembeli)
36                      ->whereIn('status_pesanan', ['Selesai', 'Completed', 'Dibatalkan', 'Cancelled'])
37                      ->latest('tanggal_pesanan')
38                      ->get();
39              }
40          } elseif ($user->isSeller()) {
41              // For sellers: get orders containing their products with buyer info
42              $penjual = $user->penjual;
43              if ($penjual) {
44                  $productIds = Produk::where('id_penjual', $penjual->id_penjual)->pluck('id_produk');
45  
46                  $ongoingOrders = Pesanan::with(['detailPesanan.produk', 'pembeli.akun', 'pengiriman'])
47                      ->whereHas('detailPesanan', function($query) use ($productIds) {
48                          $query->whereIn('id_produk', $productIds);
49                      })
50                      ->whereIn('status_pesanan', ['Pending', 'Diproses', 'Processing', 'Dikirim', 'Shipping'])
51                      ->latest('tanggal_pesanan')
52                      ->get();
53  
54                  $pastOrders = Pesanan::with(['detailPesanan.produk', 'pembeli.akun', 'pengiriman'])
55                      ->whereHas('detailPesanan', function($query) use ($productIds) {
56                          $query->whereIn('id_produk', $productIds);
57                      })
58                      ->whereIn('status_pesanan', ['Selesai', 'Completed', 'Dibatalkan', 'Cancelled'])
59                      ->latest('tanggal_pesanan')
60                      ->get();
61              }
62          }
63  
64          return view('profile.index', [
65              'section' => 'orders',
66              'ongoingOrders' => $ongoingOrders,
67              'pastOrders' => $pastOrders
68          ]);
69      }
70  
71      public function notifications()
72      {
73          $user = Auth::user();
74          $notifications = collect();
75  
76          if ($user->isBuyer()) {
77              // For buyers: get notifications for their orders
78              $pembeli = $user->pembeli;
79              if ($pembeli) {
80                  $orderIds = Pesanan::where('id_pembeli', $pembeli->id_pembeli)->pluck('id_pesanan');
81  
82                  $notifications = OrderActivity::with(['pesanan.detailPesanan.produk.penjual'])
83                      ->whereIn('id_pesanan', $orderIds)
84                      ->whereIn('activity_type', [
85                          OrderActivity::TYPE_CONFIRMED,
86                          OrderActivity::TYPE_ON_WAY,
87                          OrderActivity::TYPE_DELIVERED
88                      ])
89                      ->orderBy('activity_timestamp', 'desc')
90                      ->paginate(20);
91              }
92          } elseif ($user->isSeller()) {
93              // For sellers: get notifications for orders containing their products
94              $penjual = $user->penjual;
95              if ($penjual) {
96                  $productIds = Produk::where('id_penjual', $penjual->id_penjual)->pluck('id_produk');
97  
98                  $orderIds = Pesanan::whereHas('detailPesanan', function($query) use ($productIds) {
99                      $query->whereIn('id_produk', $productIds);
100                 })->pluck('id_pesanan');
101 
102                 $notifications = OrderActivity::with(['pesanan.detailPesanan.produk', 'pesanan.pembeli'])
103                     ->whereIn('id_pesanan', $orderIds)
104                     ->orderBy('activity_timestamp', 'desc')
105                     ->paginate(20);
106             }
107         }
108 
109         return view('profile.index', [
110             'section' => 'notifications',
111             'notifications' => $notifications
112         ]);
113     }
114 }
```

---

## [DA - SC06] Admin\OrderController

**Fitur:** Mengelola Pesanan Masuk (Admin)

```php
1   <?php
2   
3   namespace App\Http\Controllers\Admin;
4   
5   use App\Http\Controllers\Controller;
6   use App\Models\Pesanan;
7   use App\Models\OrderActivity;
8   use Illuminate\Http\Request;
9   
10  class OrderController extends Controller
11  {
12      public function index()
13      {
14          $orders = Pesanan::with(['pembeli.akun', 'detailPesanan.produk', 'pengiriman'])
15              ->latest('tanggal_pesanan')
16              ->paginate(20);
17  
18          return view('admin.orders', compact('orders'));
19      }
20  
21      public function edit($id)
22      {
23          $order = Pesanan::with([
24              'detailPesanan.produk.penjual.akun',
25              'pembeli.akun',
26              'pengiriman',
27              'pembayaran',
28              'activities'
29          ])->findOrFail($id);
30  
31          $activityTypes = OrderActivity::getActivityTypes();
32  
33          return view('admin.order-edit', compact('order', 'activityTypes'));
34      }
35  
36      public function update(Request $request, $id)
37      {
38          $order = Pesanan::findOrFail($id);
39  
40          $validated = $request->validate([
41              'status_pesanan' => 'required|in:Pending,Diproses,Processing,Dikirim,Shipping,Selesai,Completed,Dibatalkan,Cancelled',
42          ]);
43  
44          $oldStatus = $order->status_pesanan;
45          $order->update($validated);
46  
47          // Also update shipping status if needed
48          if ($order->pengiriman) {
49              $shippingStatus = 'Pending';
50  
51              if (in_array($validated['status_pesanan'], ['Dikirim', 'Shipping'])) {
52                  $shippingStatus = 'Dalam Pengiriman';
53  
54                  // Create "On The Way" notification if status changed
55                  if (!in_array($oldStatus, ['Dikirim', 'Shipping'])) {
56                      OrderActivity::create([
57                          'id_pesanan' => $order->id_pesanan,
58                          'activity_type' => OrderActivity::TYPE_ON_WAY,
59                          'description' => 'Order is on the way to your location',
60                          'activity_timestamp' => now(),
61                      ]);
62                  }
63              } elseif (in_array($validated['status_pesanan'], ['Selesai', 'Completed'])) {
64                  $shippingStatus = 'Terkirim';
65  
66                  // Create "Delivered" notification if status changed
67                  if (!in_array($oldStatus, ['Selesai', 'Completed'])) {
68                      OrderActivity::create([
69                          'id_pesanan' => $order->id_pesanan,
70                          'activity_type' => OrderActivity::TYPE_DELIVERED,
71                          'description' => 'Order has been delivered successfully',
72                          'activity_timestamp' => now(),
73                      ]);
74                  }
75              }
76  
77              $order->pengiriman->update(['status_pengiriman' => $shippingStatus]);
78          }
79  
80          return redirect()->route('admin.orders.edit', $id)
81              ->with('success', 'Order status updated successfully!');
82      }
83  
84      public function updatePayment(Request $request, $id)
85      {
86          $order = Pesanan::findOrFail($id);
87  
88          $validated = $request->validate([
89              'payment_status' => 'required|in:Pending,Paid,Lunas,Failed,Refunded',
90          ]);
91  
92          if ($order->pembayaran) {
93              $order->pembayaran->update(['status_pembayaran' => $validated['payment_status']]);
94              return redirect()->route('admin.orders.edit', $id)
95                  ->with('success', 'Payment status updated successfully!');
96          }
97  
98          return redirect()->route('admin.orders.edit', $id)
99              ->with('error', 'No payment record found for this order.');
100     }
101 
102     public function storeActivity(Request $request, $id)
103     {
104         $validated = $request->validate([
105             'activity_type' => 'required|string',
106             'description' => 'required|string|max:500',
107             'activity_timestamp' => 'required|date',
108         ]);
109 
110         OrderActivity::create([
111             'id_pesanan' => $id,
112             'activity_type' => $validated['activity_type'],
113             'description' => $validated['description'],
114             'activity_timestamp' => $validated['activity_timestamp'],
115         ]);
116 
117         return redirect()->route('admin.orders.edit', $id)
118             ->with('success', 'Activity added successfully!');
119     }
120 
121     public function updateActivity(Request $request, $id, $activityId)
122     {
123         $validated = $request->validate([
124             'activity_type' => 'required|string',
125             'description' => 'required|string|max:500',
126             'activity_timestamp' => 'required|date',
127         ]);
128 
129         $activity = OrderActivity::where('id', $activityId)
130             ->where('id_pesanan', $id)
131             ->firstOrFail();
132 
133         $activity->update($validated);
134 
135         return redirect()->route('admin.orders.edit', $id)
136             ->with('success', 'Activity updated successfully!');
137     }
138 
139     public function deleteActivity($id, $activityId)
140     {
141         $activity = OrderActivity::where('id', $activityId)
142             ->where('id_pesanan', $id)
143             ->firstOrFail();
144 
145         $activity->delete();
146 
147         return redirect()->route('admin.orders.edit', $id)
148             ->with('success', 'Activity deleted successfully!');
149     }
150 }
```

---

## [DA - SC07] Auth\VerificationController

**Fitur:** Registrasi dan Login (Verifikasi Penjual)

```php
1   <?php
2   
3   namespace App\Http\Controllers\Auth;
4   
5   use App\Http\Controllers\Controller;
6   use Illuminate\Http\Request;
7   use Illuminate\Support\Facades\Auth;
8   use Illuminate\Support\Facades\Storage;
9   
10  class VerificationController extends Controller
11  {
12      /**
13       * Show the seller verification form
14       */
15      public function show()
16      {
17          if (!Auth::check() || !Auth::user()->isSeller()) {
18              return redirect()->route('home');
19          }
20  
21          return view('livewire.auth.seller-verification');
22      }
23  
24      /**
25       * Handle seller verification file uploads
26       */
27      public function store(Request $request)
28      {
29          if (!Auth::check() || !Auth::user()->isSeller()) {
30              return redirect()->route('home');
31          }
32  
33          $validated = $request->validate([
34              'food_safety_certificate' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
35              'has_halal' => ['nullable', 'boolean'],
36              'halal_certificate' => ['required_if:has_halal,1', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
37              'other_certificates' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
38          ]);
39  
40          $user = Auth::user();
41          $penjual = $user->penjual;
42  
43          if (!$penjual) {
44              return redirect()->route('home')->with('error', 'Seller profile not found');
45          }
46  
47          // Create directory for this user's certificates
48          $userFolder = 'certificates/' . $user->id;
49  
50          // Upload Food Safety Certificate
51          if ($request->hasFile('food_safety_certificate')) {
52              if ($penjual->food_safety_certificate && Storage::exists('public/' . $penjual->food_safety_certificate)) {
53                  Storage::delete('public/' . $penjual->food_safety_certificate);
54              }
55  
56              $foodSafetyCert = $request->file('food_safety_certificate');
57              $foodSafetyPath = $foodSafetyCert->store($userFolder, 'public');
58              $penjual->food_safety_certificate = $foodSafetyPath;
59          }
60  
61          // Handle Halal Certification
62          $penjual->has_halal = $request->has('has_halal') && $request->has_halal == '1';
63  
64          // Upload Halal Certificate only if has_halal is checked
65          if ($penjual->has_halal && $request->hasFile('halal_certificate')) {
66              if ($penjual->halal_certificate && Storage::exists('public/' . $penjual->halal_certificate)) {
67                  Storage::delete('public/' . $penjual->halal_certificate);
68              }
69  
70              $halalCert = $request->file('halal_certificate');
71              $halalPath = $halalCert->store($userFolder, 'public');
72              $penjual->halal_certificate = $halalPath;
73          } elseif (!$penjual->has_halal) {
74              if ($penjual->halal_certificate && Storage::exists('public/' . $penjual->halal_certificate)) {
75                  Storage::delete('public/' . $penjual->halal_certificate);
76              }
77              $penjual->halal_certificate = null;
78          }
79  
80          // Upload Other Certificates (Optional)
81          if ($request->hasFile('other_certificates')) {
82              if ($penjual->other_certificates && Storage::exists('public/' . $penjual->other_certificates)) {
83                  Storage::delete('public/' . $penjual->other_certificates);
84              }
85  
86              $otherCert = $request->file('other_certificates');
87              $otherPath = $otherCert->store($userFolder, 'public');
88              $penjual->other_certificates = $otherPath;
89          }
90  
91          // Update verification status to pending
92          $penjual->verification_status = 'pending';
93          $penjual->save();
94  
95          return redirect()->route('seller.overview')
96              ->with('success', 'Certificates uploaded successfully! Your account is pending verification.');
97      }
98  }
```

---

## [DA - SC08] Admin\ValidationController

**Fitur:** Registrasi dan Login (Validasi Seller oleh Admin)

```php
1   <?php
2   
3   namespace App\Http\Controllers\Admin;
4   
5   use App\Http\Controllers\Controller;
6   use App\Models\Penjual;
7   use App\Models\User;
8   use Illuminate\Http\Request;
9   
10  class ValidationController extends Controller
11  {
12      /**
13       * Display a listing of pending seller validations
14       */
15      public function index(Request $request)
16      {
17          $status = $request->get('status', 'pending');
18  
19          $query = Penjual::with('user')
20              ->where('verification_status', $status);
21  
22          // Search functionality
23          if ($search = $request->get('search')) {
24              $query->where(function ($q) use ($search) {
25                  $q->where('nama_usaha', 'like', "%{$search}%")
26                    ->orWhere('nib', 'like', "%{$search}%")
27                    ->orWhereHas('user', function ($userQuery) use ($search) {
28                        $userQuery->where('name', 'like', "%{$search}%")
29                                  ->orWhere('email', 'like', "%{$search}%");
30                    });
31              });
32          }
33  
34          $sellers = $query->orderBy('created_at', 'desc')->paginate(20);
35  
36          return view('admin.validation.index', compact('sellers', 'status'));
37      }
38  
39      /**
40       * Show detailed view of a seller for validation
41       */
42      public function show($id)
43      {
44          $penjual = Penjual::with('user')->findOrFail($id);
45  
46          return view('admin.validation.show', compact('penjual'));
47      }
48  
49      /**
50       * Approve a seller
51       */
52      public function approve($id)
53      {
54          $penjual = Penjual::with('user')->findOrFail($id);
55  
56          $penjual->verification_status = 'approved';
57          $penjual->verification_notes = null;
58          $penjual->save();
59  
60          // Activate the user account
61          $user = $penjual->user;
62          if ($user) {
63              $user->status_akun = User::STATUS_ACTIVE;
64              $user->save();
65          }
66  
67          return redirect()->route('admin.validation.index')
68              ->with('success', "Seller '{$penjual->nama_usaha}' has been approved successfully.");
69      }
70  
71      /**
72       * Reject a seller
73       */
74      public function reject(Request $request, $id)
75      {
76          $request->validate([
77              'rejection_notes' => ['required', 'string', 'max:1000'],
78          ]);
79  
80          $penjual = Penjual::with('user')->findOrFail($id);
81  
82          $penjual->verification_status = 'rejected';
83          $penjual->verification_notes = $request->rejection_notes;
84          $penjual->save();
85  
86          // Suspend the user account
87          $user = $penjual->user;
88          if ($user) {
89              $user->status_akun = User::STATUS_SUSPENDED;
90              $user->save();
91          }
92  
93          return redirect()->route('admin.validation.index')
94              ->with('success', "Seller '{$penjual->nama_usaha}' has been rejected.");
95      }
96  }
```

---

## [DA - LC01] Livewire\Checkout

**Fitur:** Pembuatan Pesanan & Pembayaran

```php
1   <?php
2   
3   namespace App\Livewire;
4   
5   use Livewire\Component;
6   use App\Models\Cart;
7   use App\Models\Pembeli;
8   use App\Models\Pesanan;
9   use App\Models\DetailPesanan;
10  use App\Models\Pengiriman;
11  use App\Models\Pembayaran;
12  use App\Models\Voucher;
13  use App\Models\OrderActivity;
14  use Illuminate\Support\Facades\Auth;
15  use Illuminate\Support\Facades\DB;
16  use Carbon\Carbon;
17  
18  class Checkout extends Component
19  {
20      public $email = '';
21      public $firstName = '';
22      public $lastName = '';
23      public $telephone = '';
24      public $deliveryAddress = '';
25      public $sameBillingAddress = true;
26      public $paymentMethod = 'credit_card';
27      public $selectedDates = [];
28      public $selectedTimeSlots = [];
29      public $deliveryTime = null;
30      public $couponCode = '';
31      public $appliedVoucher = null;
32      public $discount = 0;
33  
34      public $canUseInstantDelivery = false;
35      public $canSelectTimeSlot = false;
36      public $canOnlySelectDate = false;
37  
38      public $emailPromotion = true;
39      public $singleProductCheckout = false;
40      public $productId = null;
41  
42      protected $rules = [
43          'email' => 'required|email',
44          'firstName' => 'required|string|max:255',
45          'lastName' => 'required|string|max:255',
46          'telephone' => 'required|string|max:20',
47          'deliveryAddress' => 'required|string|max:500',
48          'selectedDates' => 'required|array|min:1',
49      ];
50  
51      public function mount($product_id = null)
52      {
53          if (!Auth::check()) {
54              return redirect()->route('login');
55          }
56  
57          $pembeli = Pembeli::where('id_akun', Auth::id())->first();
58  
59          if ($pembeli) {
60              Cart::where('id_pembeli', $pembeli->id_pembeli)
61                  ->whereHas('produk', function ($q) {
62                      $q->whereNotNull('deleted_at');
63                  })
64                  ->delete();
65          }
66  
67          if ($product_id) {
68              $this->singleProductCheckout = true;
69              $this->productId = $product_id;
70          }
71  
72          $user = Auth::user();
73  
74          if ($pembeli) {
75              $this->email = $user->email;
76              $this->firstName = explode(' ', $user->name)[0] ?? '';
77              $this->lastName = implode(' ', array_slice(explode(' ', $user->name), 1)) ?? '';
78              $this->telephone = $pembeli->nomor_telepon_usaha ?? '';
79              $this->deliveryAddress = $pembeli->alamat_pengiriman_default ?? '';
80  
81              $this->determineDeliveryOptions();
82          }
83  
84          $this->selectedDates = [now()->format('Y-m-d')];
85      }
86  
87      private function determineDeliveryOptions()
88      {
89          $pembeli = Auth::user()->pembeli;
90  
91          if (!$pembeli) {
92              $this->canOnlySelectDate = true;
93              return;
94          }
95  
96          if ($this->singleProductCheckout && $this->productId) {
97              $selectedItems = Cart::where('id_pembeli', $pembeli->id_pembeli)
98                  ->where('id_produk', $this->productId)
99                  ->with('produk.penjual')
100                 ->get();
101 
102             if ($selectedItems->isEmpty()) {
103                 $product = \App\Models\Produk::with('penjual')->find($this->productId);
104                 if ($product) {
105                     $tempCart = new \stdClass();
106                     $tempCart->produk = $product;
107                     $selectedItems = collect([$tempCart]);
108                 }
109             }
110         } else {
111             $selectedItems = Cart::where('id_pembeli', $pembeli->id_pembeli)
112                 ->where('is_selected', true)
113                 ->with('produk.penjual')
114                 ->get();
115         }
116 
117         if ($selectedItems->isEmpty()) {
118             $this->canOnlySelectDate = true;
119             return;
120         }
121 
122         $sellers = $selectedItems->pluck('produk.penjual')->unique('id_penjual');
123 
124         $buyerProvince = $pembeli->province;
125         $buyerCity = $pembeli->city_regency;
126 
127         $allSameCity = true;
128         $allSameProvince = true;
129 
130         foreach ($sellers as $seller) {
131             if ($seller->city_regency !== $buyerCity) {
132                 $allSameCity = false;
133             }
134             if ($seller->province !== $buyerProvince) {
135                 $allSameProvince = false;
136             }
137         }
138 
139         if ($allSameCity) {
140             $this->canUseInstantDelivery = true;
141             $this->canSelectTimeSlot = true;
142         } elseif ($allSameProvince) {
143             $this->canSelectTimeSlot = true;
144         } else {
145             $this->canOnlySelectDate = true;
146         }
147     }
148 
149     public function render()
150     {
151         return view('livewire.checkout');
152     }
153 }
```

---

## [DA - LC02] Livewire\AddReview

**Fitur:** Review Produk

```php
1   <?php
2   
3   namespace App\Livewire;
4   
5   use App\Models\Review;
6   use App\Models\Pembeli;
7   use Illuminate\Support\Facades\Auth;
8   use Illuminate\Support\Facades\Storage;
9   use Livewire\Component;
10  use Livewire\WithFileUploads;
11  
12  class AddReview extends Component
13  {
14      use WithFileUploads;
15  
16      public $productId;
17      public $rating = 5;
18      public $deskripsi = '';
19      public $photos = [];
20      public $uploadedPhotos = [];
21  
22      protected $rules = [
23          'rating' => 'required|numeric|min:1|max:5',
24          'deskripsi' => 'required|min:10|max:1000',
25          'photos.*' => 'nullable|image|max:2048',
26      ];
27  
28      protected $messages = [
29          'rating.required' => 'Silakan pilih rating.',
30          'rating.min' => 'Rating minimal 1 bintang.',
31          'rating.max' => 'Rating maksimal 5 bintang.',
32          'deskripsi.required' => 'Deskripsi review harus diisi.',
33          'deskripsi.min' => 'Deskripsi minimal 10 karakter.',
34          'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
35          'photos.*.image' => 'File harus berupa gambar.',
36          'photos.*.max' => 'Ukuran gambar maksimal 2MB.',
37      ];
38  
39      public function mount($productId)
40      {
41          $this->productId = $productId;
42      }
43  
44      public function updatedPhotos()
45      {
46          $this->validate([
47              'photos.*' => 'nullable|image|max:2048',
48          ]);
49      }
50  
51      public function removePhoto($index)
52      {
53          array_splice($this->photos, $index, 1);
54      }
55  
56      public function submitReview()
57      {
58          // Check if user is logged in
59          if (!Auth::check()) {
60              session()->flash('error', 'Anda harus login untuk memberikan review.');
61              return redirect()->route('login');
62          }
63  
64          // Get pembeli record for current user
65          $pembeli = Pembeli::where('id_akun', Auth::id())->first();
66  
67          if (!$pembeli) {
68              session()->flash('error', 'Profil pembeli tidak ditemukan.');
69              return;
70          }
71  
72          // Check if user already reviewed this product
73          $existingReview = Review::where('id_pembeli', $pembeli->id_pembeli)
74              ->where('id_produk', $this->productId)
75              ->first();
76  
77          if ($existingReview) {
78              session()->flash('error', 'Anda sudah memberikan review untuk produk ini.');
79              return;
80          }
81  
82          $this->validate();
83  
84          // Upload photos
85          $photoPaths = [];
86          if ($this->photos) {
87              foreach ($this->photos as $photo) {
88                  $path = $photo->store('reviews', 'public');
89                  $photoPaths[] = $path;
90              }
91          }
92  
93          // Create review
94          Review::create([
95              'id_pembeli' => $pembeli->id_pembeli,
96              'id_produk' => $this->productId,
97              'rating' => $this->rating,
98              'deskripsi' => $this->deskripsi,
99              'foto_review' => $photoPaths,
100         ]);
101 
102         // Reset form
103         $this->reset(['rating', 'deskripsi', 'photos']);
104         $this->rating = 5;
105 
106         session()->flash('success', 'Review berhasil ditambahkan!');
107 
108         // Emit event to refresh reviews list
109         $this->dispatch('reviewAdded');
110     }
111 
112     public function render()
113     {
114         return view('livewire.add-review');
115     }
116 }
```

---

**CATATAN:**
- Ganti `[DA - SC01]`, `[DA - SC02]`, dll. dengan **inisial anggota kelompok** yang sesuai
- Contoh: `[JD - SC01]` untuk John Doe, `[AS - SC02]` untuk Alice Smith, dll.
- Setiap anggota kelompok mengambil 1-2 controller untuk didokumentasikan
- Pastikan semua fitur terwakili oleh controller yang didokumentasikan
