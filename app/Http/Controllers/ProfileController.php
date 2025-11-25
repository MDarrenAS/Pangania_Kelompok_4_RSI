<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\OrderActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile.index', ['section' => 'profile']);
    }

    public function orders()
    {
        $user = Auth::user();
        $ongoingOrders = collect();
        $pastOrders = collect();

        if ($user->isBuyer()) {
            // For buyers: get their orders with seller info
            $pembeli = $user->pembeli;
            if ($pembeli) {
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
            }
        } elseif ($user->isSeller()) {
            // For sellers: get orders containing their products with buyer info
            $penjual = $user->penjual;
            if ($penjual) {
                $productIds = Produk::where('id_penjual', $penjual->id_penjual)->pluck('id_produk');

                $ongoingOrders = Pesanan::with(['detailPesanan.produk', 'pembeli.akun', 'pengiriman'])
                    ->whereHas('detailPesanan', function($query) use ($productIds) {
                        $query->whereIn('id_produk', $productIds);
                    })
                    ->whereIn('status_pesanan', ['Pending', 'Diproses', 'Processing', 'Dikirim', 'Shipping'])
                    ->latest('tanggal_pesanan')
                    ->get();

                $pastOrders = Pesanan::with(['detailPesanan.produk', 'pembeli.akun', 'pengiriman'])
                    ->whereHas('detailPesanan', function($query) use ($productIds) {
                        $query->whereIn('id_produk', $productIds);
                    })
                    ->whereIn('status_pesanan', ['Selesai', 'Completed', 'Dibatalkan', 'Cancelled'])
                    ->latest('tanggal_pesanan')
                    ->get();
            }
        }

        return view('profile.index', [
            'section' => 'orders',
            'ongoingOrders' => $ongoingOrders,
            'pastOrders' => $pastOrders
        ]);
    }

    public function notifications()
    {
        $user = Auth::user();
        $notifications = collect();

        if ($user->isBuyer()) {
            // For buyers: get notifications for their orders
            $pembeli = $user->pembeli;
            if ($pembeli) {
                $orderIds = Pesanan::where('id_pembeli', $pembeli->id_pembeli)->pluck('id_pesanan');

                $notifications = OrderActivity::with(['pesanan.detailPesanan.produk.penjual'])
                    ->whereIn('id_pesanan', $orderIds)
                    ->whereIn('activity_type', [
                        OrderActivity::TYPE_CONFIRMED,  // Order has been placed
                        OrderActivity::TYPE_ON_WAY,     // Order is on its way
                        OrderActivity::TYPE_DELIVERED   // Order has arrived
                    ])
                    ->orderBy('activity_timestamp', 'desc')
                    ->paginate(20);
            }
        } elseif ($user->isSeller()) {
            // For sellers: get notifications for orders containing their products
            $penjual = $user->penjual;
            if ($penjual) {
                $productIds = Produk::where('id_penjual', $penjual->id_penjual)->pluck('id_produk');

                $orderIds = Pesanan::whereHas('detailPesanan', function($query) use ($productIds) {
                    $query->whereIn('id_produk', $productIds);
                })->pluck('id_pesanan');

                $notifications = OrderActivity::with(['pesanan.detailPesanan.produk.penjual'])
                    ->whereIn('id_pesanan', $orderIds)
                    ->whereIn('activity_type', [
                        OrderActivity::TYPE_CONFIRMED,  // New order received
                        OrderActivity::TYPE_ON_WAY,     // Order picked up
                        OrderActivity::TYPE_DELIVERED   // Order delivered
                    ])
                    ->orderBy('activity_timestamp', 'desc')
                    ->paginate(20);
            }
        }

        return view('profile.index', [
            'section' => 'notifications',
            'notifications' => $notifications
        ]);
    }
}
