<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Voucher;
use Carbon\Carbon;

class VoucherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vouchers = [
            [
                'kode_voucher' => 'WELCOME10',
                'nama_voucher' => 'Welcome Discount 10%',
                'deskripsi' => 'Get 10% off on your first order',
                'tipe_diskon' => 'percentage',
                'nilai_diskon' => 10,
                'minimum_pembelian' => 100000,
                'maksimum_diskon' => 50000,
                'kuota' => 100,
                'digunakan' => 0,
                'tanggal_mulai' => Carbon::now(),
                'tanggal_berakhir' => Carbon::now()->addMonths(3),
                'is_active' => true,
            ],
            [
                'kode_voucher' => 'SAVE50K',
                'nama_voucher' => 'Save 50.000',
                'deskripsi' => 'Get flat 50.000 discount on orders above 500.000',
                'tipe_diskon' => 'fixed',
                'nilai_diskon' => 50000,
                'minimum_pembelian' => 500000,
                'maksimum_diskon' => null,
                'kuota' => 50,
                'digunakan' => 0,
                'tanggal_mulai' => Carbon::now(),
                'tanggal_berakhir' => Carbon::now()->addMonths(2),
                'is_active' => true,
            ],
            [
                'kode_voucher' => 'FREESHIP',
                'nama_voucher' => 'Free Shipping',
                'deskripsi' => 'Free shipping for orders above 200.000',
                'tipe_diskon' => 'percentage',
                'nilai_diskon' => 5,
                'minimum_pembelian' => 200000,
                'maksimum_diskon' => 20000,
                'kuota' => null, // Unlimited
                'digunakan' => 0,
                'tanggal_mulai' => Carbon::now(),
                'tanggal_berakhir' => Carbon::now()->addMonth(),
                'is_active' => true,
            ],
            [
                'kode_voucher' => 'NEWYEAR25',
                'nama_voucher' => 'New Year 25% Off',
                'deskripsi' => '25% discount for new year celebration',
                'tipe_diskon' => 'percentage',
                'nilai_diskon' => 25,
                'minimum_pembelian' => 300000,
                'maksimum_diskon' => 100000,
                'kuota' => 30,
                'digunakan' => 0,
                'tanggal_mulai' => Carbon::now(),
                'tanggal_berakhir' => Carbon::now()->addWeeks(2),
                'is_active' => true,
            ],
        ];

        foreach ($vouchers as $voucher) {
            Voucher::create($voucher);
        }
    }
}
