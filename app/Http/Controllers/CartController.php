<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Pembeli;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|string|exists:produk,id_produk',
            'quantity' => 'required|integer|min:1'
        ]);

        // Get pembeli record for authenticated user
        $pembeli = Pembeli::where('id_akun', Auth::id())->first();

        if (!$pembeli) {
            return response()->json([
                'success' => false,
                'message' => 'Profil pembeli tidak ditemukan'
            ], 404);
        }

        // Check if product exists and has enough stock
        $produk = Produk::findOrFail($request->id_produk);

        if ($produk->stok < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stok tidak mencukupi'
            ], 400);
        }

        // Check if item already in cart
        $cartItem = Cart::where('id_pembeli', $pembeli->id_pembeli)
                        ->where('id_produk', $request->id_produk)
                        ->first();

        if ($cartItem) {
            // Update quantity
            $newQuantity = $cartItem->quantity + $request->quantity;

            if ($produk->stok < $newQuantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi'
                ], 400);
            }

            $cartItem->quantity = $newQuantity;
            $cartItem->save();
        } else {
            // Create new cart item
            Cart::create([
                'id_pembeli' => $pembeli->id_pembeli,
                'id_produk' => $request->id_produk,
                'quantity' => $request->quantity,
                'is_selected' => true
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang'
        ]);
    }
}
