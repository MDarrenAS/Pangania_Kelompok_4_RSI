<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Penjual;
use App\Models\KategoriProduk;
use App\Models\Produk;
use App\Models\Etalase;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProductWithLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing categories or create if they don't exist
        $kategoriSayur = KategoriProduk::firstOrCreate(
            ['nama_kategori' => 'Sayuran'],
            ['deskripsi_kategori' => 'Berbagai jenis sayuran segar']
        );

        $kategoriBuah = KategoriProduk::firstOrCreate(
            ['nama_kategori' => 'Buah-buahan'],
            ['deskripsi_kategori' => 'Buah segar berkualitas tinggi']
        );

        $kategoriRempah = KategoriProduk::firstOrCreate(
            ['nama_kategori' => 'Rempah-rempah'],
            ['deskripsi_kategori' => 'Bumbu dan rempah asli nusantara']
        );

        $kategoriUmbi = KategoriProduk::firstOrCreate(
            ['nama_kategori' => 'Umbi-umbian'],
            ['deskripsi_kategori' => 'Umbi segar dan bergizi']
        );

        $kategoriDaging = KategoriProduk::firstOrCreate(
            ['nama_kategori' => 'Daging & Unggas'],
            ['deskripsi_kategori' => 'Daging segar berkualitas']
        );

        // Create sellers from different locations
        $locations = [
            [
                'city' => 'Surabaya',
                'business_name' => 'Sayur Segar Surabaya',
                'email' => 'seller.surabaya@pangania.com',
                'address' => 'Jl. Pasar Besar No. 15, Surabaya',
                'phone' => '031-5551234',
            ],
            [
                'city' => 'Medan',
                'business_name' => 'Buah Tropis Medan',
                'email' => 'seller.medan@pangania.com',
                'address' => 'Jl. Gatot Subroto No. 88, Medan',
                'phone' => '061-4445678',
            ],
            [
                'city' => 'Semarang',
                'business_name' => 'Rempah Nusantara Semarang',
                'email' => 'seller.semarang@pangania.com',
                'address' => 'Jl. Pandanaran No. 45, Semarang',
                'phone' => '024-7778899',
            ],
            [
                'city' => 'Yogyakarta',
                'business_name' => 'Organik Jogja',
                'email' => 'seller.jogja@pangania.com',
                'address' => 'Jl. Malioboro No. 123, Yogyakarta',
                'phone' => '0274-556789',
            ],
            [
                'city' => 'Malang',
                'business_name' => 'Kebun Sayur Malang',
                'email' => 'seller.malang@pangania.com',
                'address' => 'Jl. Ijen No. 67, Malang',
                'phone' => '0341-334455',
            ],
            [
                'city' => 'Bali',
                'business_name' => 'Bali Fresh Produce',
                'email' => 'seller.bali@pangania.com',
                'address' => 'Jl. Sunset Road No. 99, Denpasar',
                'phone' => '0361-223344',
            ],
            [
                'city' => 'Makassar',
                'business_name' => 'Hasil Bumi Makassar',
                'email' => 'seller.makassar@pangania.com',
                'address' => 'Jl. Ahmad Yani No. 34, Makassar',
                'phone' => '0411-667788',
            ],
            [
                'city' => 'Palembang',
                'business_name' => 'Agro Palembang',
                'email' => 'seller.palembang@pangania.com',
                'address' => 'Jl. Sudirman No. 56, Palembang',
                'phone' => '0711-889900',
            ],
        ];

        $productCounter = 6; // Start from PRD-006 since we already have PRD-001 to PRD-005

        foreach ($locations as $location) {
            // Create seller user
            $user = User::create([
                'name' => $location['business_name'],
                'email' => $location['email'],
                'password' => Hash::make('password'),
                'role' => 'seller',
                'status_akun' => 'Aktif'
            ]);

            // Create seller profile
            $penjual = Penjual::create([
                'id_akun' => $user->id,
                'nama_usaha' => $location['business_name'],
                'alamat_usaha' => $location['address'],
                'nomor_telepon' => $location['phone'],
                'city_regency' => $location['city'],
                'province' => $this->getProvince($location['city']),
            ]);

            // Create products for each seller
            $products = $this->getProductsForLocation($location['city'], $penjual->id_penjual, [
                'sayur' => $kategoriSayur->id_kategori_produk,
                'buah' => $kategoriBuah->id_kategori_produk,
                'rempah' => $kategoriRempah->id_kategori_produk,
                'umbi' => $kategoriUmbi->id_kategori_produk,
                'daging' => $kategoriDaging->id_kategori_produk,
            ]);

            foreach ($products as $productData) {
                $productId = 'PRD-' . str_pad($productCounter, 3, '0', STR_PAD_LEFT);

                $produk = Produk::create([
                    'id_produk' => $productId,
                    'id_penjual' => $penjual->id_penjual,
                    'id_kategori_produk' => $productData['kategori'],
                    'nama_produk' => $productData['nama'],
                    'deskripsi_produk' => $productData['deskripsi'],
                    'foto_produk' => $productData['foto'],
                    'harga' => $productData['harga'],
                    'satuan' => $productData['satuan'],
                    'stok' => $productData['stok']
                ]);

                // Create etalase entry
                Etalase::create([
                    'id_produk' => $productId,
                    'nama_etalase' => $productData['etalase']
                ]);

                $productCounter++;
            }
        }

        // Also create etalase entries for existing products
        $existingProducts = Produk::whereIn('id_produk', ['PRD-001', 'PRD-002', 'PRD-003', 'PRD-004', 'PRD-005'])->get();
        foreach ($existingProducts as $product) {
            if (!Etalase::where('id_produk', $product->id_produk)->exists()) {
                $etalaseName = match($product->id_produk) {
                    'PRD-001', 'PRD-002' => 'Sayuran Segar Jakarta',
                    'PRD-003', 'PRD-004' => 'Buah Premium Bandung',
                    'PRD-005' => 'Rempah Pilihan Jakarta',
                    default => 'Produk Unggulan'
                };

                Etalase::create([
                    'id_produk' => $product->id_produk,
                    'nama_etalase' => $etalaseName
                ]);
            }
        }
    }

    private function getProvince($city)
    {
        return match($city) {
            'Jakarta' => 'DKI Jakarta',
            'Bandung' => 'Jawa Barat',
            'Surabaya' => 'Jawa Timur',
            'Semarang' => 'Jawa Tengah',
            'Yogyakarta' => 'D.I. Yogyakarta',
            'Malang' => 'Jawa Timur',
            'Medan' => 'Sumatera Utara',
            'Palembang' => 'Sumatera Selatan',
            'Makassar' => 'Sulawesi Selatan',
            'Bali' => 'Bali',
            default => 'Unknown'
        };
    }

    private function getProductsForLocation($city, $penjualId, $categories)
    {
        $products = [
            'Surabaya' => [
                [
                    'nama' => 'Kangkung Surabaya',
                    'deskripsi' => 'Kangkung segar dari petani lokal Surabaya',
                    'foto' => 'kangkung.jpg',
                    'harga' => 12000,
                    'satuan' => 'kg',
                    'stok' => 150,
                    'kategori' => $categories['sayur'],
                    'etalase' => 'Sayuran Segar Surabaya'
                ],
                [
                    'nama' => 'Sawi Hijau',
                    'deskripsi' => 'Sawi hijau organik tanpa pestisida',
                    'foto' => 'sawi.jpg',
                    'harga' => 13000,
                    'satuan' => 'kg',
                    'stok' => 120,
                    'kategori' => $categories['sayur'],
                    'etalase' => 'Sayuran Segar Surabaya'
                ],
                [
                    'nama' => 'Bawang Merah Lokal',
                    'deskripsi' => 'Bawang merah kualitas premium',
                    'foto' => 'bawang-merah.jpg',
                    'harga' => 35000,
                    'satuan' => 'kg',
                    'stok' => 80,
                    'kategori' => $categories['rempah'],
                    'etalase' => 'Rempah Pilihan'
                ],
            ],
            'Medan' => [
                [
                    'nama' => 'Durian Medan',
                    'deskripsi' => 'Durian premium khas Medan, legit dan manis',
                    'foto' => 'durian.jpg',
                    'harga' => 75000,
                    'satuan' => 'kg',
                    'stok' => 40,
                    'kategori' => $categories['buah'],
                    'etalase' => 'Buah Tropis Medan'
                ],
                [
                    'nama' => 'Markisa Medan',
                    'deskripsi' => 'Markisa segar khas Medan',
                    'foto' => 'markisa.jpg',
                    'harga' => 28000,
                    'satuan' => 'kg',
                    'stok' => 60,
                    'kategori' => $categories['buah'],
                    'etalase' => 'Buah Tropis Medan'
                ],
                [
                    'nama' => 'Salak',
                    'deskripsi' => 'Salak pondoh manis dan renyah',
                    'foto' => 'salak.jpg',
                    'harga' => 22000,
                    'satuan' => 'kg',
                    'stok' => 70,
                    'kategori' => $categories['buah'],
                    'etalase' => 'Buah Tropis Medan'
                ],
            ],
            'Semarang' => [
                [
                    'nama' => 'Jahe Merah',
                    'deskripsi' => 'Jahe merah berkhasiat tinggi',
                    'foto' => 'jahe-merah.jpg',
                    'harga' => 42000,
                    'satuan' => 'kg',
                    'stok' => 90,
                    'kategori' => $categories['rempah'],
                    'etalase' => 'Rempah Nusantara'
                ],
                [
                    'nama' => 'Kunyit Segar',
                    'deskripsi' => 'Kunyit segar kualitas terbaik',
                    'foto' => 'kunyit.jpg',
                    'harga' => 25000,
                    'satuan' => 'kg',
                    'stok' => 100,
                    'kategori' => $categories['rempah'],
                    'etalase' => 'Rempah Nusantara'
                ],
                [
                    'nama' => 'Lengkuas',
                    'deskripsi' => 'Lengkuas segar untuk masakan',
                    'foto' => 'lengkuas.jpg',
                    'harga' => 18000,
                    'satuan' => 'kg',
                    'stok' => 85,
                    'kategori' => $categories['rempah'],
                    'etalase' => 'Rempah Nusantara'
                ],
            ],
            'Yogyakarta' => [
                [
                    'nama' => 'Bayam Organik Jogja',
                    'deskripsi' => 'Bayam organik dari kebun Jogja',
                    'foto' => 'bayam-organik.jpg',
                    'harga' => 16000,
                    'satuan' => 'kg',
                    'stok' => 110,
                    'kategori' => $categories['sayur'],
                    'etalase' => 'Organik Pilihan'
                ],
                [
                    'nama' => 'Wortel Organik',
                    'deskripsi' => 'Wortel organik segar dan manis',
                    'foto' => 'wortel.jpg',
                    'harga' => 19000,
                    'satuan' => 'kg',
                    'stok' => 95,
                    'kategori' => $categories['sayur'],
                    'etalase' => 'Organik Pilihan'
                ],
                [
                    'nama' => 'Brokoli',
                    'deskripsi' => 'Brokoli segar bergizi tinggi',
                    'foto' => 'brokoli.jpg',
                    'harga' => 32000,
                    'satuan' => 'kg',
                    'stok' => 65,
                    'kategori' => $categories['sayur'],
                    'etalase' => 'Organik Pilihan'
                ],
            ],
            'Malang' => [
                [
                    'nama' => 'Apel Malang Premium',
                    'deskripsi' => 'Apel Malang grade A, manis dan renyah',
                    'foto' => 'apel-malang.jpg',
                    'harga' => 38000,
                    'satuan' => 'kg',
                    'stok' => 75,
                    'kategori' => $categories['buah'],
                    'etalase' => 'Buah Premium Malang'
                ],
                [
                    'nama' => 'Kentang Malang',
                    'deskripsi' => 'Kentang premium dari dataran tinggi Malang',
                    'foto' => 'kentang.jpg',
                    'harga' => 23000,
                    'satuan' => 'kg',
                    'stok' => 120,
                    'kategori' => $categories['umbi'],
                    'etalase' => 'Umbi Berkualitas'
                ],
                [
                    'nama' => 'Strawberry Malang',
                    'deskripsi' => 'Strawberry segar dari kebun Malang',
                    'foto' => 'strawberry.jpg',
                    'harga' => 55000,
                    'satuan' => 'kg',
                    'stok' => 45,
                    'kategori' => $categories['buah'],
                    'etalase' => 'Buah Premium Malang'
                ],
            ],
            'Bali' => [
                [
                    'nama' => 'Buah Naga Bali',
                    'deskripsi' => 'Buah naga merah segar dari Bali',
                    'foto' => 'buah-naga.jpg',
                    'harga' => 33000,
                    'satuan' => 'kg',
                    'stok' => 70,
                    'kategori' => $categories['buah'],
                    'etalase' => 'Buah Eksotis Bali'
                ],
                [
                    'nama' => 'Jeruk Bali',
                    'deskripsi' => 'Jeruk manis khas Bali',
                    'foto' => 'jeruk-bali.jpg',
                    'harga' => 27000,
                    'satuan' => 'kg',
                    'stok' => 90,
                    'kategori' => $categories['buah'],
                    'etalase' => 'Buah Eksotis Bali'
                ],
                [
                    'nama' => 'Mangga Gedong',
                    'deskripsi' => 'Mangga gedong manis dari Bali',
                    'foto' => 'mangga.jpg',
                    'harga' => 31000,
                    'satuan' => 'kg',
                    'stok' => 55,
                    'kategori' => $categories['buah'],
                    'etalase' => 'Buah Eksotis Bali'
                ],
            ],
            'Makassar' => [
                [
                    'nama' => 'Ubi Ungu Makassar',
                    'deskripsi' => 'Ubi ungu khas Makassar, manis dan bergizi',
                    'foto' => 'ubi-ungu.jpg',
                    'harga' => 17000,
                    'satuan' => 'kg',
                    'stok' => 130,
                    'kategori' => $categories['umbi'],
                    'etalase' => 'Umbi Nusantara'
                ],
                [
                    'nama' => 'Singkong Segar',
                    'deskripsi' => 'Singkong segar untuk berbagai olahan',
                    'foto' => 'singkong.jpg',
                    'harga' => 9000,
                    'satuan' => 'kg',
                    'stok' => 150,
                    'kategori' => $categories['umbi'],
                    'etalase' => 'Umbi Nusantara'
                ],
                [
                    'nama' => 'Pisang Raja',
                    'deskripsi' => 'Pisang raja matang sempurna',
                    'foto' => 'pisang-raja.jpg',
                    'harga' => 21000,
                    'satuan' => 'kg',
                    'stok' => 100,
                    'kategori' => $categories['buah'],
                    'etalase' => 'Buah Lokal'
                ],
            ],
            'Palembang' => [
                [
                    'nama' => 'Nanas Palembang',
                    'deskripsi' => 'Nanas manis khas Palembang',
                    'foto' => 'nanas.jpg',
                    'harga' => 18000,
                    'satuan' => 'kg',
                    'stok' => 85,
                    'kategori' => $categories['buah'],
                    'etalase' => 'Buah Segar Palembang'
                ],
                [
                    'nama' => 'Terong Ungu',
                    'deskripsi' => 'Terong ungu segar untuk masakan',
                    'foto' => 'terong.jpg',
                    'harga' => 14000,
                    'satuan' => 'kg',
                    'stok' => 95,
                    'kategori' => $categories['sayur'],
                    'etalase' => 'Sayuran Segar'
                ],
                [
                    'nama' => 'Petai',
                    'deskripsi' => 'Petai segar kualitas premium',
                    'foto' => 'petai.jpg',
                    'harga' => 48000,
                    'satuan' => 'kg',
                    'stok' => 50,
                    'kategori' => $categories['sayur'],
                    'etalase' => 'Sayuran Segar'
                ],
            ],
        ];

        return $products[$city] ?? [];
    }
}
