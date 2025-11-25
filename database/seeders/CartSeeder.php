<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cart;
use App\Models\Pembeli;
use App\Models\Produk;

class CartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first buyer (buyer1@pangania.com)
        $pembeli = Pembeli::first();

        if (!$pembeli) {
            $this->command->info('No pembeli found. Skipping cart seeder.');
            return;
        }

        // Get first 3 products
        $products = Produk::take(3)->get();

        foreach ($products as $index => $product) {
            Cart::create([
                'id_pembeli' => $pembeli->id_pembeli,
                'id_produk' => $product->id_produk,
                'quantity' => $index + 1, // 1, 2, 3
                'is_selected' => true
            ]);
        }

        $this->command->info('Cart items created successfully!');
    }
}

