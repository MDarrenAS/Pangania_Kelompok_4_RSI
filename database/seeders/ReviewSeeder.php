<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\Pembeli;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reviews = [
            [
                'rating' => 5.0,
                'deskripsi' => 'Sebagai pelaku usaha di bidang F&B, menemukan pemasok yang dapat diandalkan dengan kualitas produk yang konsisten adalah prioritas utama kami. Pembelian perdana kami sebanyak 10 KG dari toko ini telah memberikan hasil yang sangat memuaskan dan melebihi ekspektasi. Kualitas produk yang kami terima sesuai dengan deskripsi dan spesifikasi yang tercantum. Bulir berasnya utuh, bersih, dan memiliki standar kualitas yang kami butuhkan untuk menjaga mutu hidangan kami.',
            ],
            [
                'rating' => 5.0,
                'deskripsi' => 'Saya sangat puas dengan pembelian sayur melalui platform ini. Dari proses pemesanan hingga pengiriman, semuanya berjalan dengan sangat lancar dan profesional. Sayur yang saya terima tiba dalam kondisi segar, bersih, dan rapi dalam kemasan. Setiap jenis sayur memiliki warna dan tekstur yang menandakan kualitas panen yang baik—tidak layu, tidak ada cacat, dan aromanya masih sangat segar seolah baru dipetik dari kebun.',
            ],
            [
                'rating' => 4.0,
                'deskripsi' => 'Produk sangat berkualitas dan fresh. Packaging rapi dan pengiriman cepat. Sangat merekomendasikan untuk yang butuh bahan makanan segar!',
            ],
            [
                'rating' => 5.0,
                'deskripsi' => 'Excellent product! Kualitas premium dengan harga yang sangat reasonable. Penjualnya juga sangat responsif dan helpful. Will definitely order again!',
            ],
            [
                'rating' => 4.5,
                'deskripsi' => 'Bagus banget! Produknya segar dan berkualitas tinggi. Cuma pengirimannya agak lama, tapi overall sangat puas. Recommended!',
            ],
        ];

        $pembelis = Pembeli::all();
        $produks = Produk::limit(5)->get();

        if ($pembelis->isEmpty() || $produks->isEmpty()) {
            $this->command->warn('No pembeli or produk found. Please seed pembeli and produk first.');
            return;
        }

        foreach ($produks as $index => $produk) {
            // Create 2-3 reviews per product
            $numReviews = rand(2, 3);

            for ($i = 0; $i < $numReviews; $i++) {
                $pembeli = $pembelis->random();
                $reviewData = $reviews[($index + $i) % count($reviews)];

                Review::create([
                    'id_pembeli' => $pembeli->id_pembeli,
                    'id_produk' => $produk->id_produk,
                    'rating' => $reviewData['rating'],
                    'deskripsi' => $reviewData['deskripsi'],
                    'foto_review' => null,
                    'created_at' => now()->subDays(rand(1, 30)),
                ]);
            }
        }

        $this->command->info('Reviews seeded successfully!');
    }
}
