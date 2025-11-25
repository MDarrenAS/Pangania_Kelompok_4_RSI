<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Penjual;
use App\Models\Pembeli;
use App\Models\KategoriProduk;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Pengiriman;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@pangania.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status_akun' => 'Aktif'
        ]);

        // Create seller users
        $seller1 = User::create([
            'name' => 'Toko Sayur Segar',
            'email' => 'seller1@pangania.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'status_akun' => 'Aktif'
        ]);

        $seller2 = User::create([
            'name' => 'Buah Fresh',
            'email' => 'seller2@pangania.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'status_akun' => 'Aktif'
        ]);

        // Create buyer users
        $buyer1 = User::create([
            'name' => 'Restoran Nusantara',
            'email' => 'buyer1@pangania.com',
            'password' => Hash::make('password'),
            'role' => 'buyer',
            'status_akun' => 'Aktif'
        ]);

        $buyer2 = User::create([
            'name' => 'Warung Makan Sederhana',
            'email' => 'buyer2@pangania.com',
            'password' => Hash::make('password'),
            'role' => 'buyer',
            'status_akun' => 'Aktif'
        ]);

        // Create penjual profiles
        $penjualProfile1 = Penjual::create([
            'id_akun' => $seller1->id,
            'nama_usaha' => 'Toko Sayur Segar',
            'alamat_usaha' => 'Jl. Pasar Raya No. 123, Jakarta',
            'nomor_telepon' => '081234567890'
        ]);

        $penjualProfile2 = Penjual::create([
            'id_akun' => $seller2->id,
            'nama_usaha' => 'Buah Fresh Market',
            'alamat_usaha' => 'Jl. Segar Sejahtera No. 45, Bandung',
            'nomor_telepon' => '081298765432'
        ]);

        // Create pembeli profiles
        $pembeliProfile1 = Pembeli::create([
            'id_akun' => $buyer1->id,
            'nama_usaha_pembeli' => 'Restoran Nusantara',
            'nama_pic' => 'Budi Santoso',
            'alamat_pengiriman_default' => 'Jl. Kuliner No. 78, Jakarta',
            'nomor_telepon_usaha' => '021-5551234',
            'province' => 'Jawa Timur',
            'city_regency' => 'Surabaya'
        ]);

        $pembeliProfile2 = Pembeli::create([
            'id_akun' => $buyer2->id,
            'nama_usaha_pembeli' => 'Warung Makan Sederhana',
            'nama_pic' => 'Siti Aminah',
            'alamat_pengiriman_default' => 'Jl. Warung No. 22, Surabaya',
            'nomor_telepon_usaha' => '031-7778899',
            'province' => 'Jawa Timur',
            'city_regency' => 'Surabaya'
        ]);

        // Create categories
        $kategoriSayur = KategoriProduk::create([
            'nama_kategori' => 'Sayuran',
            'deskripsi_kategori' => 'Berbagai jenis sayuran segar'
        ]);

        $kategoriBuah = KategoriProduk::create([
            'nama_kategori' => 'Buah-buahan',
            'deskripsi_kategori' => 'Buah segar berkualitas tinggi'
        ]);

        $kategoriRempah = KategoriProduk::create([
            'nama_kategori' => 'Rempah-rempah',
            'deskripsi_kategori' => 'Bumbu dan rempah asli nusantara'
        ]);

        // Create products from seller 1
        $produk1 = Produk::create([
            'id_produk' => 'PRD-001',
            'id_penjual' => $penjualProfile1->id_penjual,
            'id_kategori_produk' => $kategoriSayur->id_kategori_produk,
            'nama_produk' => 'Bayam Organik',
            'deskripsi_produk' => 'Bayam organik segar tanpa pestisida',
            'foto_produk' => 'bayam.jpg',
            'harga' => 15000,
            'satuan' => 'kg',
            'stok' => 100
        ]);

        $produk2 = Produk::create([
            'id_produk' => 'PRD-002',
            'id_penjual' => $penjualProfile1->id_penjual,
            'id_kategori_produk' => $kategoriSayur->id_kategori_produk,
            'nama_produk' => 'Tomat Merah',
            'deskripsi_produk' => 'Tomat merah segar dari kebun lokal',
            'foto_produk' => 'tomat.jpg',
            'harga' => 20000,
            'satuan' => 'kg',
            'stok' => 80
        ]);

        // Create products from seller 2
        $produk3 = Produk::create([
            'id_produk' => 'PRD-003',
            'id_penjual' => $penjualProfile2->id_penjual,
            'id_kategori_produk' => $kategoriBuah->id_kategori_produk,
            'nama_produk' => 'Apel Malang',
            'deskripsi_produk' => 'Apel segar dari Malang, manis dan renyah',
            'foto_produk' => 'apel.jpg',
            'harga' => 35000,
            'satuan' => 'kg',
            'stok' => 50
        ]);

        $produk4 = Produk::create([
            'id_produk' => 'PRD-004',
            'id_penjual' => $penjualProfile2->id_penjual,
            'id_kategori_produk' => $kategoriBuah->id_kategori_produk,
            'nama_produk' => 'Jeruk Pontianak',
            'deskripsi_produk' => 'Jeruk manis dari Pontianak',
            'foto_produk' => 'jeruk.jpg',
            'harga' => 25000,
            'satuan' => 'kg',
            'stok' => 60
        ]);

        $produk5 = Produk::create([
            'id_produk' => 'PRD-005',
            'id_penjual' => $penjualProfile1->id_penjual,
            'id_kategori_produk' => $kategoriRempah->id_kategori_produk,
            'nama_produk' => 'Cabai Merah Keriting',
            'deskripsi_produk' => 'Cabai merah segar, pedas mantap',
            'foto_produk' => 'cabai.jpg',
            'harga' => 45000,
            'satuan' => 'kg',
            'stok' => 30
        ]);

        // Create orders with pengiriman
        $pengiriman1 = Pengiriman::create([
            'alamat_tujuan' => 'Jl. Kuliner No. 78, Jakarta',
            'tanggal_pengiriman_dijadwalkan' => now()->addDays(1),
            'waktu_pengiriman_dijadwalkan' => '09:00:00',
            'status_pengiriman' => 'Pending'
        ]);

        $pesanan1 = Pesanan::create([
            'id_pesanan' => 'ORD-' . now()->format('Ymd') . '-001',
            'id_pembeli' => $pembeliProfile1->id_pembeli,
            'tanggal_pesanan' => now()->subDays(2),
            'total_harga' => 250000,
            'status_pesanan' => 'Completed',
            'id_pengiriman' => $pengiriman1->id_pengiriman
        ]);

        DetailPesanan::create([
            'id_pesanan' => $pesanan1->id_pesanan,
            'id_produk' => $produk1->id_produk,
            'jumlah' => 5,
            'harga_saat_pesan' => 15000,
            'subtotal' => 75000
        ]);

        DetailPesanan::create([
            'id_pesanan' => $pesanan1->id_pesanan,
            'id_produk' => $produk2->id_produk,
            'jumlah' => 3,
            'harga_saat_pesan' => 20000,
            'subtotal' => 60000
        ]);

        DetailPesanan::create([
            'id_pesanan' => $pesanan1->id_pesanan,
            'id_produk' => $produk5->id_produk,
            'jumlah' => 2,
            'harga_saat_pesan' => 45000,
            'subtotal' => 90000
        ]);

        // Order 2
        $pengiriman2 = Pengiriman::create([
            'alamat_tujuan' => 'Jl. Warung No. 22, Surabaya',
            'tanggal_pengiriman_dijadwalkan' => now()->addDays(2),
            'waktu_pengiriman_dijadwalkan' => '10:00:00',
            'status_pengiriman' => 'Pending'
        ]);

        $pesanan2 = Pesanan::create([
            'id_pesanan' => 'ORD-' . now()->format('Ymd') . '-002',
            'id_pembeli' => $pembeliProfile2->id_pembeli,
            'tanggal_pesanan' => now()->subDays(1),
            'total_harga' => 180000,
            'status_pesanan' => 'Pending',
            'id_pengiriman' => $pengiriman2->id_pengiriman
        ]);

        DetailPesanan::create([
            'id_pesanan' => $pesanan2->id_pesanan,
            'id_produk' => $produk3->id_produk,
            'jumlah' => 3,
            'harga_saat_pesan' => 35000,
            'subtotal' => 105000
        ]);

        DetailPesanan::create([
            'id_pesanan' => $pesanan2->id_pesanan,
            'id_produk' => $produk4->id_produk,
            'jumlah' => 3,
            'harga_saat_pesan' => 25000,
            'subtotal' => 75000
        ]);

        // Order 3
        $pengiriman3 = Pengiriman::create([
            'alamat_tujuan' => 'Jl. Kuliner No. 78, Jakarta',
            'tanggal_pengiriman_dijadwalkan' => now(),
            'waktu_pengiriman_dijadwalkan' => '14:00:00',
            'status_pengiriman' => 'On Delivery'
        ]);

        $pesanan3 = Pesanan::create([
            'id_pesanan' => 'ORD-' . now()->format('Ymd') . '-003',
            'id_pembeli' => $pembeliProfile1->id_pembeli,
            'tanggal_pesanan' => now(),
            'total_harga' => 125000,
            'status_pesanan' => 'Processing',
            'id_pengiriman' => $pengiriman3->id_pengiriman
        ]);

        DetailPesanan::create([
            'id_pesanan' => $pesanan3->id_pesanan,
            'id_produk' => $produk3->id_produk,
            'jumlah' => 2,
            'harga_saat_pesan' => 35000,
            'subtotal' => 70000
        ]);

        DetailPesanan::create([
            'id_pesanan' => $pesanan3->id_pesanan,
            'id_produk' => $produk1->id_produk,
            'jumlah' => 3,
            'harga_saat_pesan' => 15000,
            'subtotal' => 45000
        ]);

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin: admin@pangania.com / password');
        $this->command->info('Seller 1: seller1@pangania.com / password');
        $this->command->info('Seller 2: seller2@pangania.com / password');
        $this->command->info('Buyer 1: buyer1@pangania.com / password');
        $this->command->info('Buyer 2: buyer2@pangania.com / password');
    }
}

