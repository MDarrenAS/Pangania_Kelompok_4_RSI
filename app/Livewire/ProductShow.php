<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Produk;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductShow extends Component
{
    public $product;
    public $quantity = 1;

    protected $listeners = ['reviewAdded' => 'refreshProduct'];

    public function mount($id)
    {
        $this->product = Produk::with(['penjual', 'kategori', 'reviews'])
            ->withCount(['reviews'])
            ->findOrFail($id);
    }

    public function refreshProduct()
    {
        // Reload the product with fresh review data
        $this->product = Produk::with(['penjual', 'kategori', 'reviews'])
            ->withCount(['reviews'])
            ->findOrFail($this->product->id_produk);
    }

    public function addToCart()
    {
        if (!Auth::check()) {
            session()->flash('error', 'Please login to add items to cart');
            return redirect()->route('login');
        }

        // Get pembeli record
        $pembeli = Auth::user()->pembeli;
        if (!$pembeli) {
            session()->flash('error', 'Please complete your buyer profile');
            return;
        }

        // Check stock availability
        if ($this->product->stok <= 0) {
            session()->flash('error', 'Sorry, this product is out of stock');
            return;
        }

        if ($this->quantity > $this->product->stok) {
            session()->flash('error', 'Sorry, only ' . $this->product->stok . ' items available in stock');
            return;
        }

        $existingCart = Cart::where('id_pembeli', $pembeli->id_pembeli)
            ->where('id_produk', $this->product->id_produk)
            ->first();

        if ($existingCart) {
            $newQuantity = $existingCart->quantity + $this->quantity;

            // Check if new total quantity exceeds stock
            if ($newQuantity > $this->product->stok) {
                session()->flash('error', 'Cannot add more items. Only ' . $this->product->stok . ' items available (you already have ' . $existingCart->quantity . ' in cart)');
                return;
            }

            $existingCart->quantity = $newQuantity;
            $existingCart->save();
            session()->flash('success', 'Product quantity updated in cart');
        } else {
            Cart::create([
                'id_pembeli' => $pembeli->id_pembeli,
                'id_produk' => $this->product->id_produk,
                'quantity' => $this->quantity,
                'is_selected' => false,
            ]);
            session()->flash('success', 'Product added to cart');
        }

        $this->dispatch('cart-updated');
    }

    public function buyNow()
    {
        if (!Auth::check()) {
            session()->flash('error', 'Please login to purchase');
            return redirect()->route('login');
        }

        // Get pembeli record
        $pembeli = Auth::user()->pembeli;
        if (!$pembeli) {
            session()->flash('error', 'Please complete your buyer profile');
            return;
        }

        // Check stock availability
        if ($this->product->stok <= 0) {
            session()->flash('error', 'Sorry, this product is out of stock');
            return;
        }

        if ($this->quantity > $this->product->stok) {
            session()->flash('error', 'Sorry, only ' . $this->product->stok . ' items available in stock');
            return;
        }

        // Add to cart first OR update existing cart
        $existingCart = Cart::where('id_pembeli', $pembeli->id_pembeli)
            ->where('id_produk', $this->product->id_produk)
            ->first();

        // IMPORTANT: Unselect all other items - Buy Now should only checkout THIS product
        Cart::where('id_pembeli', $pembeli->id_pembeli)
            ->where('id_produk', '!=', $this->product->id_produk)
            ->update(['is_selected' => false]);

        if ($existingCart) {
            // Check if quantity exceeds stock
            if ($this->quantity > $this->product->stok) {
                session()->flash('error', 'Sorry, only ' . $this->product->stok . ' items available in stock');
                return;
            }

            $existingCart->quantity = $this->quantity;
            $existingCart->is_selected = true; // Mark as selected for Buy Now
            $existingCart->save();
            $cartId = $existingCart->id_cart;
        } else {
            $cart = Cart::create([
                'id_pembeli' => $pembeli->id_pembeli,
                'id_produk' => $this->product->id_produk,
                'quantity' => $this->quantity,
                'is_selected' => true, // Mark as selected for Buy Now
            ]);
            $cartId = $cart->id_cart;
        }

        // Redirect to checkout with only this product
        return redirect()->route('checkout', ['product_id' => $this->product->id_produk]);
    }

    public function incrementQuantity()
    {
        if ($this->quantity < $this->product->stok) {
            $this->quantity++;
        }
    }

    public function decrementQuantity()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function render()
    {
        // Get seller stats
        $sellerProductCount = Produk::where('id_penjual', $this->product->id_penjual)->count();

        // Get seller transaction count (count of completed orders)
        $sellerTransactionCount = \DB::table('pesanan')
            ->join('detail_pesanan', 'pesanan.id_pesanan', '=', 'detail_pesanan.id_pesanan')
            ->join('produk', 'detail_pesanan.id_produk', '=', 'produk.id_produk')
            ->where('produk.id_penjual', $this->product->id_penjual)
            ->whereIn('pesanan.status_pesanan', ['Selesai', 'Dikirim'])
            ->distinct('pesanan.id_pesanan')
            ->count('pesanan.id_pesanan');

        return view('livewire.product-show', [
            'sellerProductCount' => $sellerProductCount,
            'sellerTransactionCount' => $sellerTransactionCount,
        ]);
    }
}
