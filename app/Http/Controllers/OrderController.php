<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function show($id)
    {
        $user = Auth::user();

        // Get the order with all relationships
        $order = Pesanan::with([
            'detailPesanan.produk.penjual.akun',
            'pembeli.akun',
            'pengiriman',
            'pembayaran',
            'activities'
        ])->where('id_pesanan', $id)->firstOrFail();

        // Check if user has permission to view this order
        if ($user->isBuyer()) {
            // Buyers can only view their own orders
            if ($order->id_pembeli !== $user->pembeli->id_pembeli) {
                abort(403, 'Unauthorized access');
            }
        } elseif ($user->isSeller()) {
            // Sellers can only view orders containing their products
            $penjual = $user->penjual;
            $productIds = $penjual->produk->pluck('id_produk');

            $hasSellerProduct = $order->detailPesanan->contains(function($item) use ($productIds) {
                return $productIds->contains($item->id_produk);
            });

            if (!$hasSellerProduct) {
                abort(403, 'Unauthorized access');
            }
        }

        return view('orders.detail', compact('order'));
    }
}
