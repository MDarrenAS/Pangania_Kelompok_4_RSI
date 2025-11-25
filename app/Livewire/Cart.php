<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Cart as CartModel;
use App\Models\Pembeli;
use Illuminate\Support\Facades\Auth;

class Cart extends Component
{
    public $selectAll = false;
    public $search = '';

    protected $listeners = ['cartUpdated' => '$refresh'];

    public function mount()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
    }

    public function updateQuantity($cartId, $action)
    {
        $cart = CartModel::findOrFail($cartId);

        if ($action === 'increment') {
            $cart->quantity += 1;
        } elseif ($action === 'decrement' && $cart->quantity > 1) {
            $cart->quantity -= 1;
        }

        $cart->save();
    }

    public function removeItem($cartId)
    {
        CartModel::findOrFail($cartId)->delete();
    }

    public function toggleSelection($cartId)
    {
        $cart = CartModel::findOrFail($cartId);
        $cart->is_selected = !$cart->is_selected;
        $cart->save();
    }

    public function toggleSellerItems($sellerId)
    {
        $pembeli = Pembeli::where('id_akun', Auth::id())->first();

        if (!$pembeli) {
            return;
        }

        // Get all cart items for this seller
        $sellerItems = CartModel::whereHas('produk', function($query) use ($sellerId) {
            $query->where('id_penjual', $sellerId);
        })->where('id_pembeli', $pembeli->id_pembeli)->get();

        // Check if all items are currently selected
        $allSelected = $sellerItems->every(fn($item) => $item->is_selected);

        // Toggle: if all selected, unselect all; otherwise select all
        $newState = !$allSelected;

        CartModel::whereHas('produk', function($query) use ($sellerId) {
            $query->where('id_penjual', $sellerId);
        })->where('id_pembeli', $pembeli->id_pembeli)
          ->update(['is_selected' => $newState]);
    }

    public function toggleSelectAll()
    {
        $pembeli = Pembeli::where('id_akun', Auth::id())->first();

        if (!$pembeli) {
            return;
        }

        $this->selectAll = !$this->selectAll;

        CartModel::where('id_pembeli', $pembeli->id_pembeli)
            ->update(['is_selected' => $this->selectAll]);
    }

    public function checkout()
    {
        $pembeli = Pembeli::where('id_akun', Auth::id())->first();

        if (!$pembeli) {
            return redirect()->route('login');
        }

        $selectedItems = CartModel::where('id_pembeli', $pembeli->id_pembeli)
            ->where('is_selected', true)
            ->count();

        if ($selectedItems === 0) {
            session()->flash('error', 'Please select at least one product to checkout');
            return;
        }

        return redirect()->route('checkout');
    }

    public function render()
    {
        $pembeli = Pembeli::where('id_akun', Auth::id())->first();

        $cartItems = collect();
        $totalPrice = 0;
        $selectedCount = 0;

        if ($pembeli) {
            // Remove cart items with soft-deleted products
            CartModel::where('id_pembeli', $pembeli->id_pembeli)
                ->whereHas('produk', function ($q) {
                    $q->whereNotNull('deleted_at');
                })
                ->delete();

            $query = CartModel::with(['produk.penjual', 'produk'])
                ->where('id_pembeli', $pembeli->id_pembeli);

            // Apply search filter if search term exists
            if ($this->search) {
                $query->whereHas('produk', function ($q) {
                    $q->where('nama_produk', 'like', '%' . $this->search . '%');
                });
            }

            $cartItems = $query->get()->groupBy('produk.id_penjual');

            $selected = CartModel::where('id_pembeli', $pembeli->id_pembeli)
                ->where('is_selected', true)
                ->with('produk')
                ->get();

            $totalPrice = $selected->sum(function ($item) {
                return $item->quantity * ($item->produk->harga ?? 0);
            });

            $selectedCount = $selected->count();

            // Check if all items are selected
            $totalItems = CartModel::where('id_pembeli', $pembeli->id_pembeli)->count();
            $this->selectAll = ($totalItems > 0 && $selectedCount === $totalItems);
        }

        return view('livewire.cart', [
            'cartItems' => $cartItems,
            'totalPrice' => $totalPrice,
            'selectedCount' => $selectedCount
        ]);
    }
}

