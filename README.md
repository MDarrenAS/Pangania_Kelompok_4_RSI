# 🌾 Pangania - Platform E-Commerce Pertanian B2B

![Laravel](https://img.shields.io/badge/Laravel-12.36.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-3.6.4-4E56A6?style=for-the-badge&logo=livewire&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind-3.0-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)

## 📖 Tentang Pangania

**Pangania** adalah platform e-commerce Business-to-Business (B2B) yang dirancang khusus untuk industri pertanian Indonesia. Platform ini menghubungkan petani, distributor, dan pembeli dalam satu ekosistem digital yang efisien, memfasilitasi transaksi produk pertanian dengan sistem pemesanan terjadwal, pengiriman instan, dan pelacakan real-time.

Pangania dibangun dengan teknologi modern menggunakan **Laravel 12** dan **Livewire 3**, memberikan pengalaman pengguna yang responsif dan interaktif tanpa kompleksitas framework JavaScript yang berlebihan.

## 👥 Tim Pengembang (Kelompok 4)

| Nama | NIM | Kode |
|------|-----|------|
| **Muhammad Darren Achilles Setiawan** | 245150401111049 | DAS |
| **Muhammad Akbar Ramadhani** | 245150401111050 | MAR |
| **Zahwan Ardy Septian Ridwan** | 245150407111087 | ZAR |
| **Sebastian Noel Putra Widjaja** | 245150400111066 | SNPW |

---

## ✨ Fitur Utama

### 🔐 1. **Sistem Autentikasi & Manajemen Peran**

#### **Kontrol Akses Multi-Peran**
- **Pembeli (Buyer)**: Akses untuk membeli produk pertanian dalam jumlah besar.
- **Penjual (Seller)**: Akses untuk mengelola produk, inventori, dan pesanan.
- **Admin**: Akses penuh untuk moderasi platform, manajemen pengguna, dan pemantauan transaksi.

#### **Keamanan Tingkat Enterprise**
```php
// Hashing Password dengan Bcrypt
protected function casts(): array {
    return ['password' => 'hashed'];
}

// Perlindungan Middleware
Route::middleware('admin')->group(function () {
    // Rute khusus Admin
});
```

#### **Fitur Autentikasi:**
- ✅ Registrasi dengan validasi email unik
- ✅ Login dengan manajemen sesi
- ✅ Hashing password otomatis (bcrypt)
- ✅ Middleware berbasis peran (`admin`, `seller.approved`)
- ✅ Siap untuk Autentikasi Dua Faktor (via Laravel Fortify)
- ✅ Sistem verifikasi akun

---

### 🛍️ 2. **Katalog & Pencarian Produk**

#### **Tampilan Produk yang Optimal**
```php
// Eager Loading untuk Performa
Produk::with(['penjual', 'kategori', 'reviews'])
    ->whereNotNull('stok')
    ->where('stok', '>', 0)
    ->paginate(12);
```

#### **Fitur Pencarian & Filter:**

**🔍 Pencarian Multi-Kriteria:**
- **Pencarian Kata Kunci**: Pencarian berdasarkan nama produk (query LIKE)
- **Filter Kategori**: Filter berdasarkan kategori produk (sayuran, buah, rempah, dll)
- **Filter Lokasi**: Filter berdasarkan provinsi penjual
- **Rentang Harga**: Filter harga minimum dan maksimum
- **Ketersediaan Stok**: Otomatis menyembunyikan produk yang stoknya habis

**📊 Pengurutan Lanjutan:**
- Popularitas (berdasarkan jumlah ulasan & rating)
- Harga: Terendah ke Tertinggi
- Harga: Tertinggi ke Terendah
- Produk Terbaru

**💡 Optimasi:**
- Pengindeksan database pada `nama_produk`, `harga`, `id_kategori_produk`
- Lazy loading untuk gambar produk
- Pagination untuk mengurangi waktu muat

---

### 📦 3. **CRUD Produk (Penjual)**

#### **Create - Tambah Produk Baru**
```php
// ID Produk Otomatis dengan format PRD-XXX
$lastProduct = Produk::withTrashed()
    ->where('id_produk', 'like', 'PRD-%')
    ->orderByRaw('CAST(SUBSTRING(id_produk, 5) AS UNSIGNED) DESC')
    ->first();
    
$nextNumber = $lastProduct ? intval(substr($lastProduct->id_produk, 4)) + 1 : 1;
$productId = 'PRD-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
```

**Validasi Input:**
- ✅ Nama produk: Wajib, maks 255 karakter
- ✅ Harga: Wajib, numerik, min 0
- ✅ Stok: Wajib, integer, min 0
- ✅ Foto produk: Gambar, maks 2MB, format: jpg/jpeg/png
- ✅ Deskripsi: Wajib, min 10 karakter
- ✅ Kategori: Wajib, ada di database
- ✅ Satuan: Wajib (kg, karung, ikat, dll)

#### **Read - Tampilkan Produk**
- Detail produk dengan informasi penjual
- Statistik rating & ulasan
- Ketersediaan stok real-time
- Gambar produk dengan fallback

#### **Update - Edit Produk**
```php
// Verifikasi Kepemilikan
$product = Produk::where('id_penjual', $penjual->id_penjual)
    ->where('id_produk', $id)
    ->firstOrFail();

// Penanganan Penggantian Gambar
if ($request->hasFile('image')) {
    Storage::disk('public')->delete($oldImage);
    $imagePath = $request->file('image')->store('products', 'public');
}
```

**Fitur Update:**
- ✅ Edit semua kolom produk
- ✅ Ganti gambar produk (hapus gambar lama otomatis)
- ✅ Update jumlah stok
- ✅ Ubah harga & deskripsi
- ✅ Verifikasi kepemilikan (penjual hanya bisa edit produk sendiri)

#### **Delete - Hapus Produk (Hanya Admin)**
```php
// Soft Delete untuk pelestarian data
use SoftDeletes;

public function destroy($id) {
    $product->delete(); // Mengatur timestamp deleted_at
}
```

**Keuntungan Soft Delete:**
- ✅ Riwayat pesanan tetap utuh
- ✅ Gambar produk tersimpan untuk referensi
- ✅ Dapat dipulihkan jika diperlukan
- ✅ ID Produk tidak akan bentrok
- ✅ Pelaporan & analitik tetap akurat

---

### 📅 4. **Pemesanan Terjadwal (Scheduled Ordering)**

#### **Opsi Pengiriman Fleksibel**

**🚚 Pengiriman Instan (Hari yang Sama)**
```php
// Kondisi untuk pengiriman instan:
// 1. Tanggal yang dipilih = hari ini
// 2. Pembeli & penjual di kota yang sama
// 3. Waktu pemesanan sebelum jam 8 malam

if ($allSameCity && $todaySelected) {
    $this->canUseInstantDelivery = true;
    $deliveryTime = '30-60 menit';
}
```

**📆 Pengiriman Terjadwal**
- Pilih beberapa tanggal pengiriman
- Setiap tanggal → pesanan terpisah
- Pemilihan slot waktu: 03:00 - 20:00 (slot per jam)
- Perencanaan tanggal masa depan (maks 30 hari ke depan)

#### **Aturan Pengiriman Berbasis Lokasi**

| Lokasi | Instan | Slot Waktu | Hanya Tanggal |
|--------|---------|-----------|-----------|
| **Satu Kota** | ✅ Ya | ✅ Ya | ✅ Ya |
| **Satu Provinsi** | ❌ Tidak | ✅ Ya | ✅ Ya |
| **Beda Provinsi** | ❌ Tidak | ❌ Tidak | ✅ Ya |

#### **Validasi Stok Real-time**
```php
// Validasi stok saat checkout
foreach ($cartItems as $item) {
    if ($product->stok < $item->quantity) {
        throw new \Exception(
            "Stok tidak mencukupi untuk {$product->nama_produk}. 
             Hanya tersedia {$product->stok} item."
        );
    }
    
    // Pengurangan stok atomik
    $product->decrement('stok', $item->quantity);
}
```

**Fitur Validasi:**
- ✅ Pengecekan stok real-time
- ✅ Penanganan error stok tidak cukup
- ✅ Transaksi database untuk atomisitas
- ✅ Snapshot stok di `harga_saat_pesan`
- ✅ Rollback jika validasi gagal

#### **Multi Pesanan per Checkout**
```php
// Skenario: Pilih 3 tanggal → 3 pesanan dibuat
// Format ID Pesanan: ORD-YYYYMMDD-SellerID-XXXXXX
foreach ($selectedDates as $date) {
    foreach ($itemsBySeller as $sellerId => $items) {
        $orderId = 'ORD-' . $date . '-' . $sellerId . '-' . uniqid();
        // Buat pesanan...
    }
}
```

---

### 💳 5. **Sistem Pembayaran**

#### **Alur Pembayaran**

```
┌─────────────┐      ┌──────────────┐      ┌─────────┐      ┌─────────┐
│   Pending   │ ───> │     Paid     │ ───> │  Lunas  │ ───> │ Selesai │
└─────────────┘      └──────────────┘      └─────────┘      └─────────┘
       │                                           
       └──────────────> Failed / Refunded
```

#### **Status Pembayaran:**

| Status | Deskripsi | Aktor |
|--------|-----------|-------|
| **Pending** | Menunggu konfirmasi pembayaran | Sistem |
| **Paid** | Pembayaran diterima, menunggu verifikasi | Pembeli |
| **Lunas** | Pembayaran terverifikasi & selesai | Admin |
| **Failed** | Pembayaran gagal/ditolak | Sistem/Admin |
| **Refunded** | Uang dikembalikan (pesanan dibatalkan) | Admin |

#### **Perhitungan Pembayaran**
```php
$subtotal = Σ(harga × quantity);
$tax = $subtotal × 0.10;  // PPN 10%
$shipping = calculateShipping($location);
$discount = $voucher ? $voucher->calculateDiscount($subtotal) : 0;

$total = $subtotal + $tax + $shipping - $discount;
```

#### **Metode Pembayaran:**
- 🏦 **Transfer Bank**: Transfer ke rekening penjual
- 💰 **E-Money/E-Wallet**: Pembayaran digital (GoPay, OVO, Dana, dll)

#### **Manajemen Pembayaran Admin:**
```php
// Admin dapat memperbarui status pembayaran
public function updatePayment(Request $request, $id) {
    $validated = $request->validate([
        'payment_status' => 'required|in:Pending,Paid,Lunas,Failed,Refunded'
    ]);
    
    $order->pembayaran->update([
        'status_pembayaran' => $validated['payment_status']
    ]);
}
```

#### **Sistem Voucher:**
- ✅ Validasi kode voucher
- ✅ Persyaratan pembelian minimum
- ✅ Diskon persentase atau nominal tetap
- ✅ Pengecekan tanggal kadaluarsa
- ✅ Satu kali penggunaan per pengguna

---

### 📍 6. **Pelacakan Pesanan Real-time**

#### **Timeline Aktivitas Pesanan**

```php
// 7 Jenis Aktivitas
const TYPE_CONFIRMED = 'confirmed';      // ✅ Pesanan dibuat
const TYPE_VERIFIED = 'verified';        // ✅ Pembayaran diverifikasi
const TYPE_PICKED_UP = 'picked_up';      // 📦 Barang diambil kurir
const TYPE_ON_WAY = 'on_way';           // 🚚 Sedang dikirim
const TYPE_REACHED_HUB = 'reached_hub';  // 🏢 Sampai hub/gudang
const TYPE_DELIVERED = 'delivered';      // ✅ Terkirim
const TYPE_CANCELLED = 'cancelled';      // ❌ Dibatalkan
```

#### **Tampilan Timeline:**
```blade
@foreach($order->activities as $activity)
    <div class="timeline-item">
        <!-- Ikon dengan kode warna -->
        <div class="icon bg-{{ $activity->color }}-100">
            <icon class="text-{{ $activity->color }}-600" />
        </div>
        
        <!-- Detail aktivitas -->
        <div>
            <p>{{ $activity->activityTypeInfo['label'] }}</p>
            <p>{{ $activity->description }}</p>
            <p>{{ $activity->activity_timestamp->format('d M, Y \a\t g:i A') }}</p>
        </div>
    </div>
@endforeach
```

#### **Kode Warna:**
- 🟢 **Hijau**: Terkirim, Terverifikasi (status sukses)
- 🔵 **Biru**: Dalam Proses (dikonfirmasi, diambil, dalam perjalanan, sampai hub)
- 🔴 **Merah**: Dibatalkan (status error)

#### **Kontrol Akses:**
- **Pembeli**: Lihat pelacakan di `/orders/{id}`
- **Penjual**: Lihat data yang sama di dashboard penjual
- **Admin**: Akses penuh dengan kemampuan edit & tambah aktivitas
- **Logistik**: Perbarui status pengiriman

---

### 📊 7. **Riwayat Transaksi**

#### **Tampilan Pembeli**
```php
// Ambil pesanan untuk pembeli dengan info penjual
$ongoingOrders = Pesanan::with(['detailPesanan.produk.penjual.akun', 'pengiriman'])
    ->where('id_pembeli', $pembeli->id_pembeli)
    ->whereIn('status_pesanan', ['Pending', 'Diproses', 'Processing', 'Dikirim', 'Shipping'])
    ->latest('tanggal_pesanan')
    ->get();

$pastOrders = Pesanan::with(['detailPesanan.produk.penjual.akun', 'pengiriman'])
    ->where('id_pembeli', $pembeli->id_pembeli)
    ->whereIn('status_pesanan', ['Selesai', 'Completed', 'Dibatalkan', 'Cancelled'])
    ->latest('tanggal_pesanan')
    ->get();
```

**Informasi yang Ditampilkan (Pembeli):**
- ✅ ID Pesanan & tanggal pemesanan
- ✅ Nama penjual & toko
- ✅ Daftar produk yang dibeli
- ✅ Total harga (termasuk pajak & ongkir)
- ✅ Status pembayaran
- ✅ Status pengiriman & estimasi waktu
- ✅ Informasi pelacakan

#### **Tampilan Penjual**
```php
// Ambil pesanan yang mengandung produk penjual
$productIds = Produk::where('id_penjual', $penjual->id_penjual)->pluck('id_produk');

$ongoingOrders = Pesanan::with(['detailPesanan.produk', 'pembeli.akun', 'pengiriman'])
    ->whereHas('detailPesanan', function($query) use ($productIds) {
        $query->whereIn('id_produk', $productIds);
    })
    ->whereIn('status_pesanan', ['Pending', 'Diproses', 'Processing', 'Dikirim', 'Shipping'])
    ->latest('tanggal_pesanan')
    ->get();
```

**Informasi yang Ditampilkan (Penjual):**
- ✅ ID Pesanan & tanggal pemesanan
- ✅ Nama pembeli & alamat pengiriman
- ✅ Produk yang dijual (hanya produk penjual tersebut)
- ✅ Kuantitas & subtotal per item
- ✅ Status pembayaran
- ✅ Jadwal pengiriman (tanggal & slot waktu)

#### **Penyaringan Pesanan:**
- **Pesanan Berlangsung**: Pending, Diproses, Processing, Dikirim, Shipping
- **Pesanan Selesai**: Selesai, Completed, Dibatalkan, Cancelled
- **Urutan**: Terbaru dulu (newest to oldest)

---

### ⭐ 8. **Sistem Ulasan & Rating**

#### **Validasi Ulasan**
```php
public function submitReview() {
    // 1. Pengguna harus login
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    
    // 2. Cek apakah sudah pernah mengulas
    $existingReview = Review::where('id_pembeli', $pembeli->id_pembeli)
        ->where('id_produk', $this->productId)
        ->first();
    
    if ($existingReview) {
        session()->flash('error', 'Anda sudah memberikan review untuk produk ini.');
        return;
    }
}
```

#### **Aturan Validasi Input:**
```php
protected $rules = [
    'rating' => 'required|numeric|min:1|max:5',
    'deskripsi' => 'required|min:10|max:1000',
    'photos.*' => 'nullable|image|max:2048', // 2MB per foto
];
```

#### **Fitur Ulasan:**

**📝 Komponen Ulasan:**
- ⭐ **Rating**: 1-5 bintang (wajib)
- 📄 **Deskripsi**: Min 10 karakter, maks 1000 (wajib)
- 📸 **Foto Ulasan**: Beberapa foto, maks 2MB masing-masing (opsional)

**🔒 Aturan Bisnis:**
- ✅ **Satu ulasan per produk per pengguna**: Pembeli hanya bisa mengulas 1x per produk
- ✅ **Wajib Login**: Harus login untuk mengirim ulasan
- ✅ **Unggah Foto**: Mendukung beberapa foto dengan pratinjau
- ✅ **Edit/Hapus**: Pemilik dapat mengedit/menghapus ulasan mereka

#### **Tampilan Ulasan**
```php
// Di halaman detail produk
$reviews = Review::with('pembeli.akun')
    ->where('id_produk', $productId)
    ->latest()
    ->get();

// Hitung statistik
$averageRating = $reviews->avg('rating');
$totalReviews = $reviews->count();
$ratingDistribution = [
    5 => $reviews->where('rating', 5)->count(),
    4 => $reviews->where('rating', 4)->count(),
    3 => $reviews->where('rating', 3)->count(),
    2 => $reviews->where('rating', 2)->count(),
    1 => $reviews->where('rating', 1)->count(),
];
```

**Elemen Tampilan Ulasan:**
- ✅ Nama pengulas & foto profil
- ✅ Rating (bintang)
- ✅ Teks ulasan
- ✅ Foto ulasan (galeri)
- ✅ Timestamp
- ✅ Vote bermanfaat (opsional)

---

### 🛒 9. **Keranjang Belanja & Checkout**

#### **Manajemen Keranjang (Livewire Reactive)**
```php
// Tambah ke keranjang
Cart::create([
    'id_pembeli' => $pembeli->id_pembeli,
    'id_produk' => $productId,
    'quantity' => $quantity,
    'is_selected' => true,
]);

// Update kuantitas
$cartItem->update(['quantity' => $newQuantity]);

// Hapus dari keranjang
$cartItem->delete();
```

#### **Fitur Beli Sekarang (Buy Now)**
```php
// Batalkan pilihan item lain saat Beli Sekarang diklik
Cart::where('id_pembeli', $pembeli->id_pembeli)
    ->where('id_produk', '!=', $productId)
    ->update(['is_selected' => false]);

// Redirect ke checkout dengan satu produk
return redirect()->route('checkout', ['product_id' => $productId]);
```

#### **Proses Checkout:**

**Langkah 1: Informasi Pengiriman**
- ✅ Alamat pengiriman (isi otomatis dari profil)
- ✅ Pilih tanggal pengiriman (bisa banyak tanggal)
- ✅ Pilih slot waktu per tanggal
- ✅ Toggle pengiriman instan (jika memenuhi syarat)

**Langkah 2: Tinjau Pesanan**
- ✅ Daftar semua produk yang dibeli
- ✅ Kuantitas & harga per item
- ✅ Perhitungan subtotal
- ✅ Pajak (PPN 10%)
- ✅ Biaya pengiriman
- ✅ Diskon (jika ada voucher)
- ✅ Total keseluruhan

**Langkah 3: Pembayaran**
- ✅ Pilih metode pembayaran
- ✅ Terapkan kode voucher
- ✅ Konfirmasi pesanan

**Langkah 4: Pesanan Dibuat**
```php
DB::beginTransaction();
try {
    // Buat pesanan (per tanggal, per penjual)
    // Validasi & kurangi stok
    // Buat catatan pembayaran
    // Buat catatan pengiriman
    // Buat aktivitas pesanan
    // Bersihkan keranjang
    
    DB::commit();
    return redirect()->route('orders.success');
} catch (\Exception $e) {
    DB::rollBack();
    session()->flash('error', $e->getMessage());
}
```

---

### 🔔 10. **Sistem Notifikasi**

#### **Notifikasi Pembeli:**
```php
$notifications = OrderActivity::with(['pesanan.detailPesanan.produk.penjual'])
    ->whereIn('id_pesanan', $buyerOrderIds)
    ->whereIn('activity_type', [
        OrderActivity::TYPE_CONFIRMED,  // Pesanan telah dibuat
        OrderActivity::TYPE_ON_WAY,     // Pesanan sedang dalam perjalanan
        OrderActivity::TYPE_DELIVERED   // Pesanan telah sampai
    ])
    ->orderBy('activity_timestamp', 'desc')
    ->paginate(20);
```

#### **Notifikasi Penjual:**
```php
$notifications = OrderActivity::with(['pesanan.detailPesanan.produk', 'pesanan.pembeli'])
    ->whereIn('id_pesanan', $sellerOrderIds)
    ->whereIn('activity_type', [
        OrderActivity::TYPE_CONFIRMED,  // Pesanan baru diterima
        OrderActivity::TYPE_VERIFIED,   // Pembayaran diverifikasi
        OrderActivity::TYPE_CANCELLED   // Pesanan dibatalkan
    ])
    ->orderBy('activity_timestamp', 'desc')
    ->paginate(20);
```

#### **Jenis Notifikasi:**
- 📦 **Pesanan Baru**: Saat pesanan dibuat
- ✅ **Pembayaran Terverifikasi**: Saat pembayaran diverifikasi
- 🚚 **Dalam Perjalanan**: Saat barang sedang dikirim
- ✅ **Terkirim**: Saat barang sudah sampai
- ❌ **Dibatalkan**: Saat pesanan dibatalkan

#### **Tampilan UI:**
```blade
<div class="notification-card">
    <img src="{{ $notification->pesanan->firstProduct->foto_produk }}" 
         class="w-20 h-20 object-cover rounded-lg">
    <div>
        <h3>{{ $notification->activityTypeInfo['label'] }}</h3>
        <p>{{ $notification->description }}</p>
        <p class="text-sm text-gray-500">
            {{ $notification->activity_timestamp->diffForHumans() }}
        </p>
    </div>
</div>
```

---

### 👨‍💼 11. **Dashboard Admin**

#### **Manajemen Pesanan:**
- ✅ Lihat semua pesanan dari semua penjual & pembeli
- ✅ Filter berdasarkan status, tanggal, penjual, pembeli
- ✅ Edit detail pesanan
- ✅ Perbarui status pembayaran (Pending → Paid → Lunas)
- ✅ Perbarui status pengiriman
- ✅ Tambah/Edit/Hapus aktivitas pesanan
- ✅ Batalkan pesanan dengan pengembalian dana

#### **Manajemen Produk:**
- ✅ Lihat semua produk (termasuk yang dihapus)
- ✅ Edit produk apa pun
- ✅ Soft delete produk
- ✅ Pulihkan produk yang dihapus
- ✅ Setujui/Tolak produk baru
- ✅ Pantau tingkat stok

#### **Manajemen Pengguna:**
- ✅ Lihat semua pengguna (pembeli, penjual, admin)
- ✅ Setujui/Tolak pendaftaran penjual
- ✅ Ban/Suspend pengguna
- ✅ Reset password pengguna
- ✅ Lihat log aktivitas pengguna

#### **Laporan & Analitik:**
- 📊 Total pendapatan
- 📈 Tren penjualan
- 👥 Pengguna aktif
- 📦 Statistik pesanan
- ⭐ Rata-rata rating
- 🏆 Produk & penjual teratas

---

## 🛠️ Teknologi yang Digunakan

### **Backend:**
- **Laravel 12.36.0**: Framework PHP terbaru dengan fitur modern
- **Livewire 3.6.4**: Komponen reaktif tanpa framework JavaScript
- **Laravel Fortify**: Scaffolding autentikasi
- **MySQL 8.0**: Database relasional dengan kepatuhan ACID

### **Frontend:**
- **Tailwind CSS 3.0**: Framework CSS utility-first
- **Alpine.js**: JavaScript ringan untuk interaktivitas
- **Flux UI**: Library komponen untuk Livewire
- **Blade Templates**: Mesin templating Laravel

### **Penyimpanan & Aset:**
- **Laravel Storage**: Manajemen file dengan symbolic links
- **Vite**: Alat build modern untuk bundling aset
- **Public Storage**: Unggah gambar untuk produk & ulasan

### **Alat Pengembangan:**
- **Composer**: Manajemen dependensi PHP
- **NPM**: Manajemen paket JavaScript
- **Laravel Herd**: Lingkungan pengembangan lokal
- **Git**: Kontrol versi

---

## 📋 Persyaratan Sistem

### **Persyaratan Server:**
- PHP >= 8.2
- MySQL >= 8.0 atau MariaDB >= 10.3
- Composer >= 2.0
- Node.js >= 18.x
- NPM >= 9.x

### **Ekstensi PHP:**
- BCMath
- Ctype
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PDO
- Tokenizer
- XML
- GD atau Imagick (untuk pemrosesan gambar)

---

## 🚀 Instalasi & Pengaturan

### **1. Clone Repository**
```bash
git clone https://github.com/username-anda/pangania.git
cd pangania
```

### **2. Install Dependencies**
```bash
# Install dependensi PHP
composer install

# Install dependensi JavaScript
npm install
```

### **3. Konfigurasi Environment**
```bash
# Salin file environment
cp .env.example .env

# Generate application key
php artisan key:generate
```

### **4. Setup Database**
```env
# Edit file .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pangania
DB_USERNAME=root
DB_PASSWORD=password_anda
```

```bash
# Jalankan migrasi
php artisan migrate

# Seed database (opsional)
php artisan db:seed
```

### **5. Setup Penyimpanan**
```bash
# Buat symbolic link untuk storage
php artisan storage:link
```

### **6. Build Aset**
```bash
# Development
npm run dev

# Production
npm run build
```

### **7. Jalankan Aplikasi**
```bash
# Menggunakan Laravel Herd (disarankan)
# Aplikasi akan tersedia di: http://pangania.test

# Atau menggunakan Artisan serve
php artisan serve
# Aplikasi tersedia di: http://localhost:8000
```

---

## 🗃️ Skema Database

### **Tabel Utama:**

#### **Pengguna & Autentikasi:**
- `users` - Akun pengguna (pembeli, penjual, admin)
- `pembeli` - Profil pembeli
- `penjual` - Profil penjual  
- `admin` - Profil admin

#### **Produk:**
- `produk` - Katalog produk
- `kategori_produk` - Kategori produk
- `etalase` - Etalase produk penjual
- `reviews` - Ulasan & rating produk

#### **Pesanan:**
- `pesanan` - Pesanan
- `detail_pesanan` - Item baris pesanan
- `order_activities` - Timeline pelacakan pesanan

#### **Pembayaran & Pengiriman:**
- `pembayaran` - Catatan pembayaran
- `pengiriman` - Catatan pengiriman/delivery
- `logistik` - Informasi logistik

#### **Belanja:**
- `cart` - Item keranjang belanja
- `voucher` - Voucher diskon

### **Fitur Database:**
- ✅ **Foreign Key Constraints**: Integritas data
- ✅ **Soft Deletes**: Pelestarian data
- ✅ **Indexes**: Query yang dioptimalkan
- ✅ **Timestamps**: Otomatis created_at & updated_at
- ✅ **Cascading Deletes**: Integritas referensial

---

## 🌍 Zona Waktu & Lokalisasi

```php
// config/app.php
'timezone' => 'Asia/Jakarta', // WIB (UTC+7)
'locale' => 'id',             // Bahasa Indonesia
'fallback_locale' => 'en',
```

**Fitur Lokalisasi:**
- ✅ Tanggal & waktu dalam format Indonesia
- ✅ Format mata uang: Rp (Rupiah)
- ✅ Format angka: 1.000.000 (titik sebagai pemisah)
- ✅ Antarmuka dalam Bahasa Indonesia

---

## 🔒 Fitur Keamanan

### **Keamanan Autentikasi:**
- ✅ **Bcrypt Password Hashing**: Hashing otomatis via Laravel Casts
- ✅ **Manajemen Sesi**: Penanganan sesi yang aman
- ✅ **Perlindungan CSRF**: Pencegahan Cross-Site Request Forgery
- ✅ **Rate Limiting**: Mencegah serangan brute force
- ✅ **Reset Password**: Pemulihan kata sandi yang aman

### **Otorisasi:**
- ✅ **Role-Based Access Control (RBAC)**: Peran Pembeli, Penjual, Admin
- ✅ **Perlindungan Middleware**: Otorisasi tingkat rute
- ✅ **Verifikasi Kepemilikan**: Pengguna hanya bisa mengedit data mereka sendiri
- ✅ **Rute Khusus Admin**: Dilindungi dengan error 403

### **Keamanan Data:**
- ✅ **Pencegahan SQL Injection**: Eloquent ORM & prepared statements
- ✅ **Perlindungan XSS**: Escaping template Blade
- ✅ **Validasi Unggah File**: Validasi tipe & ukuran gambar
- ✅ **Transaksi Database**: Kepatuhan ACID

---

## 📱 Desain Responsif

Platform Pangania dioptimalkan untuk berbagai perangkat:

- 📱 **Ponsel**: 320px - 767px
- 📱 **Tablet**: 768px - 1023px
- 💻 **Desktop**: 1024px+
- 🖥️ **Desktop Besar**: 1440px+

**Fitur Responsif:**
- ✅ Pendekatan Mobile-first
- ✅ UI ramah sentuhan
- ✅ Tata letak adaptif
- ✅ Gambar yang dioptimalkan
- ✅ Waktu muat cepat

---

## 🧪 Pengujian (Testing)

```bash
# Jalankan semua tes
php artisan test

# Jalankan file tes spesifik
php artisan test tests/Feature/ProductTest.php

# Jalankan dengan coverage
php artisan test --coverage
```

### **Cakupan Tes:**
- ✅ Feature Tests: Pengujian end-to-end
- ✅ Unit Tests: Pengujian komponen individu
- ✅ Browser Tests: Pengujian UI otomatis (Laravel Dusk)
- ✅ API Tests: Pengujian endpoint RESTful

---

## 📈 Optimasi Performa

### **Optimasi Database:**
- ✅ **Eager Loading**: Menghindari masalah query N+1
- ✅ **Pengindeksan Database**: Query lebih cepat
- ✅ **Query Caching**: Redis untuk cache hasil query
- ✅ **Pagination**: Mengurangi penggunaan memori

### **Optimasi Aset:**
- ✅ **Vite Build**: JavaScript & CSS yang dioptimalkan
- ✅ **Image Lazy Loading**: Memuat gambar saat dibutuhkan
- ✅ **CSS Purging**: Menghapus class Tailwind yang tidak digunakan
- ✅ **Minification**: Aset terkompresi untuk produksi

### **Strategi Caching:**
```bash
# Cache config
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Bersihkan semua cache
php artisan optimize:clear
```

---

## 🤝 Kontribusi

Kami menerima kontribusi dari pengembang lain! Berikut cara berkontribusi:

1. **Fork** repository ini
2. **Buat** branch fitur (`git checkout -b fitur/FiturKeren`)
3. **Commit** perubahan (`git commit -m 'Tambah FiturKeren'`)
4. **Push** ke branch (`git push origin fitur/FiturKeren`)
5. **Buka** Pull Request

### **Panduan Kontribusi:**
- Ikuti standar koding PSR-12
- Tulis unit tests untuk fitur baru
- Perbarui dokumentasi jika diperlukan
- Gunakan pesan commit yang deskriptif

---

## 📄 Lisensi

Proyek ini dilisensikan di bawah **MIT License** - lihat file [LICENSE](LICENSE) untuk detail.

---

## 👥 Penulis & Kontributor

**Pengembang Utama:**
- **Darren** - *Pekerjaan awal & pengembangan*

**Kontributor:**
- Daftar kontributor akan ditampilkan di sini

---

## 📞 Kontak & Dukungan

- **Email**: support@pangania.com
- **Website**: https://pangania.com
- **Dokumentasi**: https://docs.pangania.com
- **Pelacak Masalah**: https://github.com/username-anda/pangania/issues

---

## 🙏 Ucapan Terima Kasih

Terima kasih kepada:
- Tim Laravel Framework
- Tim Livewire
- Tim Tailwind CSS
- Komunitas Open Source
- Semua kontributor

---

## 📊 Statistik Proyek

![GitHub stars](https://img.shields.io/github/stars/username-anda/pangania?style=social)
![GitHub forks](https://img.shields.io/github/forks/username-anda/pangania?style=social)
![GitHub issues](https://img.shields.io/github/issues/username-anda/pangania)
![GitHub pull requests](https://img.shields.io/github/issues-pr/username-anda/pangania)

---

## 🗺️ Peta Jalan (Roadmap)

### **Fase 1 - Q1 2025** ✅
- [x] Autentikasi & otorisasi dasar
- [x] Katalog produk & pencarian
- [x] Keranjang belanja & checkout
- [x] Manajemen pesanan
- [x] Integrasi pembayaran
- [x] Sistem ulasan

### **Fase 2 - Q2 2025** 🔄
- [ ] Chat real-time antara pembeli & penjual
- [ ] Dashboard analitik lanjutan
- [ ] Aplikasi mobile (React Native)
- [ ] Notifikasi push
- [ ] Notifikasi email
- [ ] Verifikasi SMS

### **Fase 3 - Q3 2025** 📋
- [ ] Rekomendasi produk berbasis AI
- [ ] Manajemen inventori otomatis
- [ ] Dukungan multi-mata uang
- [ ] Dukungan multi-bahasa
- [ ] Paket berlangganan penjual
- [ ] Program loyalitas

### **Fase 4 - Q4 2025** 📋
- [ ] Integrasi dengan penyedia logistik
- [ ] Catatan transaksi berbasis Blockchain
- [ ] Integrasi IoT untuk pertanian cerdas
- [ ] Saran produk berbasis cuaca
- [ ] Deteksi penyakit tanaman (AI/ML)

---

## 💡 FAQ (Pertanyaan Umum)

### **Q: Apakah Pangania gratis untuk digunakan?**
A: Ya, platform Pangania gratis untuk pembeli. Penjual dikenakan komisi kecil untuk setiap transaksi.

### **Q: Bagaimana cara menjadi penjual di Pangania?**
A: Daftar sebagai penjual melalui halaman registrasi, lengkapi profil toko, dan tunggu persetujuan dari admin.

### **Q: Apakah ada minimum order?**
A: Minimum order tergantung pada kebijakan masing-masing penjual.

### **Q: Bagaimana cara melacak pesanan saya?**
A: Login ke akun Anda, buka "Pesanan Saya", dan klik pada pesanan yang ingin dilacak. Timeline pelacakan akan ditampilkan.

### **Q: Metode pembayaran apa saja yang diterima?**
A: Saat ini kami menerima Transfer Bank dan E-Wallet (GoPay, OVO, Dana).

### **Q: Bagaimana jika produk yang diterima rusak?**
A: Hubungi penjual melalui sistem chat atau hubungi dukungan kami untuk proses pengembalian/refund.

---

## 📊 Class Diagram per Fitur

### 1️⃣ FITUR REGISTRASI DAN LOGIN

```mermaid
classDiagram
    class User {
        +int id
        +string name
        +string email
        +string password
        +string role
        +datetime email_verified_at
        +string two_factor_secret
        +string two_factor_recovery_codes
        +datetime two_factor_confirmed_at
        +timestamps
        +register()
        +login()
        +logout()
        +enableTwoFactor()
        +confirmTwoFactor()
    }
    
    class Pembeli {
        +int id_pembeli
        +int id_user
        +string nama_pembeli
        +string alamat
        +string no_telp
        +string email
        +timestamps
        +getProfile()
        +updateProfile()
    }
    
    class Penjual {
        +int id_penjual
        +int id_user
        +string nama_penjual
        +string alamat
        +string no_telp
        +string email
        +string deskripsi_toko
        +timestamps
        +getProfile()
        +updateProfile()
    }
    
    class Admin {
        +int id_admin
        +int id_user
        +string nama_admin
        +string email
        +timestamps
        +getProfile()
    }
    
    class FortifyServiceProvider {
        +register()
        +boot()
        +configureAuthentication()
        +configureRegistration()
    }
    
    User "1" --> "0..1" Pembeli : has profile
    User "1" --> "0..1" Penjual : has profile
    User "1" --> "0..1" Admin : has profile
    FortifyServiceProvider ..> User : manages
```

---

### 2️⃣ FITUR TAMPILAN ETALASE PRODUK

```mermaid
classDiagram
    class Etalase {
        +int id_etalase
        +int id_penjual
        +string nama_etalase
        +timestamps
        +getProduk()
        +addProduk()
    }
    
    class Produk {
        +int id_produk
        +int id_penjual
        +int id_kategori
        +int id_etalase
        +string nama_produk
        +text deskripsi
        +decimal harga
        +int stok
        +string satuan
        +string gambar
        +timestamps
        +getDetails()
        +updateStok()
        +isAvailable()
    }
    
    class KategoriProduk {
        +int id_kategori
        +string nama_kategori
        +timestamps
        +getProduk()
    }
    
    class Penjual {
        +int id_penjual
        +string nama_penjual
        +string deskripsi_toko
        +getEtalase()
        +getProduk()
    }
    
    class ProductShow {
        +produk
        +reviews
        +averageRating
        +totalReviews
        +mount()
        +render()
    }
    
    Etalase "1" --> "*" Produk : contains
    Penjual "1" --> "*" Etalase : owns
    Penjual "1" --> "*" Produk : sells
    KategoriProduk "1" --> "*" Produk : categorizes
    ProductShow ..> Produk : displays
```

---

### 3️⃣ FITUR PENCARIAN DAN FILTER

```mermaid
classDiagram
    class Produk {
        +int id_produk
        +string nama_produk
        +text deskripsi
        +decimal harga
        +int stok
        +int id_kategori
        +int id_penjual
        +timestamps
        +scopeSearch(query)
        +scopeFilterByCategory(kategori)
        +scopeFilterByPrice(min, max)
        +scopeFilterBySeller(penjual)
        +scopeAvailable()
    }
    
    class KategoriProduk {
        +int id_kategori
        +string nama_kategori
        +timestamps
        +getProduk()
    }
    
    class Penjual {
        +int id_penjual
        +string nama_penjual
        +getProduk()
    }
    
    class SearchController {
        +search(request)
        +applyFilters(query, filters)
        +sortResults(query, sortBy)
    }
    
    SearchController ..> Produk : queries
    SearchController ..> KategoriProduk : filters by
    SearchController ..> Penjual : filters by
    Produk "*" --> "1" KategoriProduk : belongs to
    Produk "*" --> "1" Penjual : sold by
```

---

### 4️⃣ FITUR PENGUNGGAHAN PRODUK

```mermaid
classDiagram
    class Produk {
        +int id_produk
        +int id_penjual
        +int id_kategori
        +int id_etalase
        +string nama_produk
        +text deskripsi
        +decimal harga
        +int stok
        +string satuan
        +string gambar
        +timestamps
        +create()
        +update()
        +delete()
        +uploadImage()
    }
    
    class Penjual {
        +int id_penjual
        +int id_user
        +string nama_penjual
        +createProduk()
        +updateProduk()
        +deleteProduk()
    }
    
    class KategoriProduk {
        +int id_kategori
        +string nama_kategori
        +getAllKategori()
    }
    
    class Etalase {
        +int id_etalase
        +int id_penjual
        +string nama_etalase
        +getAllEtalase()
    }
    
    class SellerController {
        +index()
        +create()
        +store(request)
        +edit(id)
        +update(request, id)
        +destroy(id)
        +validateProduk(request)
        +handleImageUpload(file)
    }
    
    SellerController ..> Produk : manages
    SellerController ..> Penjual : authenticates
    Produk "*" --> "1" Penjual : owned by
    Produk "*" --> "1" KategoriProduk : categorized as
    Produk "*" --> "1" Etalase : displayed in
```

---

### 5️⃣ FITUR PEMBUATAN PESANAN

```mermaid
classDiagram
    class Cart {
        +int id
        +int id_pembeli
        +int id_produk
        +int quantity
        +timestamps
        +addToCart()
        +updateQuantity()
        +removeFromCart()
        +getTotal()
    }
    
    class Pesanan {
        +int id_pesanan
        +int id_pembeli
        +int id_penjual
        +datetime tanggal_pesanan
        +datetime tanggal_kirim
        +decimal total_harga
        +string status
        +string catatan
        +timestamps
        +create()
        +calculateTotal()
        +validateSchedule()
    }
    
    class DetailPesanan {
        +int id_detail
        +int id_pesanan
        +int id_produk
        +int jumlah
        +decimal harga_satuan
        +decimal subtotal
        +timestamps
        +calculateSubtotal()
    }
    
    class Produk {
        +int id_produk
        +string nama_produk
        +decimal harga
        +int stok
        +checkAvailability(quantity)
        +reserveStok(quantity)
    }
    
    class Pembeli {
        +int id_pembeli
        +string nama_pembeli
        +string alamat
        +string no_telp
        +createOrder()
    }
    
    class Checkout {
        +cartItems
        +totalAmount
        +scheduledDate
        +mount()
        +placeOrder()
        +validateOrder()
        +render()
    }
    
    Cart "*" --> "1" Pembeli : belongs to
    Cart "*" --> "1" Produk : contains
    Pesanan "*" --> "1" Pembeli : placed by
    Pesanan "1" --> "*" DetailPesanan : contains
    DetailPesanan "*" --> "1" Produk : references
    Checkout ..> Cart : reads
    Checkout ..> Pesanan : creates
```

---

### 6️⃣ FITUR MELAKUKAN PEMBAYARAN

```mermaid
classDiagram
    class Pesanan {
        +int id_pesanan
        +int id_pembeli
        +decimal total_harga
        +string status
        +updateStatus()
        +confirmPayment()
    }
    
    class Pembayaran {
        +int id_pembayaran
        +int id_pesanan
        +string metode_pembayaran
        +decimal jumlah
        +datetime tanggal_pembayaran
        +string status_pembayaran
        +string bukti_pembayaran
        +timestamps
        +create()
        +verify()
        +uploadBukti()
        +updateStatus()
    }
    
    class Pembeli {
        +int id_pembeli
        +string nama_pembeli
        +makePayment()
        +uploadProof()
    }
    
    class PaymentController {
        +showPaymentForm(id_pesanan)
        +processPayment(request)
        +uploadProof(request)
        +verifyPayment(id_pembayaran)
        +handlePaymentCallback()
    }
    
    Pembayaran "1" --> "1" Pesanan : pays for
    Pembayaran "*" --> "1" Pembeli : made by
    PaymentController ..> Pembayaran : manages
    PaymentController ..> Pesanan : updates
```

---

### 7️⃣ FITUR MENGELOLA PESANAN MASUK

```mermaid
classDiagram
    class Pesanan {
        +int id_pesanan
        +int id_penjual
        +int id_pembeli
        +string status
        +datetime tanggal_pesanan
        +datetime tanggal_kirim
        +updateStatus()
        +cancel()
        +confirm()
    }
    
    class DetailPesanan {
        +int id_detail
        +int id_pesanan
        +int id_produk
        +int jumlah
        +decimal subtotal
        +getDetails()
    }
    
    class Pengiriman {
        +int id_pengiriman
        +int id_pesanan
        +int id_logistik
        +string no_resi
        +string status_pengiriman
        +datetime tanggal_kirim
        +timestamps
        +create()
        +updateStatus()
        +assignCourier()
    }
    
    class Logistik {
        +int id_logistik
        +string nama_logistik
        +string no_telp
        +timestamps
        +getActiveOrders()
    }
    
    class Penjual {
        +int id_penjual
        +string nama_penjual
        +viewOrders()
        +processOrder()
        +confirmOrder()
        +rejectOrder()
    }
    
    class OrderActivity {
        +int id
        +int id_pesanan
        +string activity_type
        +text description
        +int created_by
        +timestamps
        +log()
        +getHistory()
    }
    
    Pesanan "*" --> "1" Penjual : received by
    Pesanan "1" --> "*" DetailPesanan : contains
    Pesanan "1" --> "0..1" Pengiriman : has
    Pengiriman "*" --> "1" Logistik : delivered by
    Pesanan "1" --> "*" OrderActivity : tracked by
```

---

### 8️⃣ FITUR RIWAYAT PEMESANAN

```mermaid
classDiagram
    class Pesanan {
        +int id_pesanan
        +int id_pembeli
        +int id_penjual
        +datetime tanggal_pesanan
        +datetime tanggal_kirim
        +decimal total_harga
        +string status
        +timestamps
        +getByPembeli(id_pembeli)
        +getByPenjual(id_penjual)
        +getByStatus(status)
        +getByDateRange(start, end)
    }
    
    class DetailPesanan {
        +int id_detail
        +int id_pesanan
        +int id_produk
        +int jumlah
        +decimal harga_satuan
        +decimal subtotal
        +getDetails()
    }
    
    class Pembayaran {
        +int id_pembayaran
        +int id_pesanan
        +string metode_pembayaran
        +datetime tanggal_pembayaran
        +string status_pembayaran
        +getByPesanan(id_pesanan)
    }
    
    class Pengiriman {
        +int id_pengiriman
        +int id_pesanan
        +string no_resi
        +string status_pengiriman
        +datetime tanggal_kirim
        +trackStatus()
    }
    
    class OrderActivity {
        +int id
        +int id_pesanan
        +string activity_type
        +text description
        +datetime created_at
        +getHistory(id_pesanan)
    }
    
    class Pembeli {
        +int id_pembeli
        +viewOrderHistory()
        +filterOrders(criteria)
    }
    
    class HistoryController {
        +index()
        +show(id_pesanan)
        +filterByStatus(status)
        +filterByDate(start, end)
        +exportHistory()
    }
    
    Pesanan "1" --> "*" DetailPesanan : contains
    Pesanan "1" --> "0..1" Pembayaran : has
    Pesanan "1" --> "0..1" Pengiriman : has
    Pesanan "1" --> "*" OrderActivity : tracked by
    Pesanan "*" --> "1" Pembeli : ordered by
    HistoryController ..> Pesanan : queries
```

---

### 9️⃣ FITUR REVIEW

```mermaid
classDiagram
    class Review {
        +int id
        +int id_produk
        +int id_pembeli
        +int id_pesanan
        +int rating
        +text comment
        +timestamps
        +create()
        +update()
        +delete()
        +canReview()
    }
    
    class Produk {
        +int id_produk
        +string nama_produk
        +getReviews()
        +getAverageRating()
        +getTotalReviews()
    }
    
    class Pembeli {
        +int id_pembeli
        +string nama_pembeli
        +writeReview()
        +updateReview()
        +deleteReview()
    }
    
    class Pesanan {
        +int id_pesanan
        +int id_pembeli
        +string status
        +canBeReviewed()
        +hasReview(id_produk)
    }
    
    class AddReview {
        +pesananId
        +produkId
        +rating
        +comment
        +mount()
        +save()
        +validateReview()
        +render()
    }
    
    class ProductReviews {
        +produkId
        +reviews
        +averageRating
        +totalReviews
        +mount()
        +loadReviews()
        +render()
    }
    
    Review "*" --> "1" Produk : reviews
    Review "*" --> "1" Pembeli : written by
    Review "*" --> "1" Pesanan : based on
    AddReview ..> Review : creates
    ProductReviews ..> Review : displays
```

---

## 📝 Penjelasan Diagram Class

Setiap diagram class di atas menunjukkan:

- **Atribut (Properties)**: Data yang disimpan dalam setiap class
- **Method (Fungsi)**: Operasi yang dapat dilakukan oleh class
- **Relasi Antar Class**:
  - `-->` untuk asosiasi/relasi langsung dengan kardinalitas ("1", "*", "0..1")
  - `..>` untuk dependency (class yang menggunakan class lain)
  
**Kardinalitas:**
- `1` = Satu (hanya satu)
- `*` = Banyak (nol atau lebih)
- `0..1` = Opsional (nol atau satu)

Diagram-diagram ini membantu memvisualisasikan struktur data dan alur kerja setiap fitur dalam sistem Pangania.

---

<div align="center">

**Dibuat dengan ❤️ untuk Industri Pertanian Indonesia**

⭐ **Beri bintang pada repository ini jika proyek ini membantu!** ⭐

</div>
