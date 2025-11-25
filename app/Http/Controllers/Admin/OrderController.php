<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\OrderActivity;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Pesanan::with(['pembeli.akun', 'detailPesanan.produk', 'pengiriman'])
            ->latest('tanggal_pesanan')
            ->paginate(20);

        return view('admin.orders', compact('orders'));
    }

    public function edit($id)
    {
        $order = Pesanan::with([
            'detailPesanan.produk.penjual.akun',
            'pembeli.akun',
            'pengiriman',
            'pembayaran',
            'activities'
        ])->findOrFail($id);

        $activityTypes = OrderActivity::getActivityTypes();

        return view('admin.order-edit', compact('order', 'activityTypes'));
    }

    public function update(Request $request, $id)
    {
        $order = Pesanan::findOrFail($id);

        $validated = $request->validate([
            'status_pesanan' => 'required|in:Pending,Diproses,Processing,Dikirim,Shipping,Selesai,Completed,Dibatalkan,Cancelled',
        ]);

        $oldStatus = $order->status_pesanan;
        $order->update($validated);

        // Also update shipping status if needed
        if ($order->pengiriman) {
            $shippingStatus = 'Pending';

            if (in_array($validated['status_pesanan'], ['Dikirim', 'Shipping'])) {
                $shippingStatus = 'Dalam Pengiriman';

                // Create "On The Way" notification if status changed
                if (!in_array($oldStatus, ['Dikirim', 'Shipping'])) {
                    OrderActivity::create([
                        'id_pesanan' => $order->id_pesanan,
                        'activity_type' => OrderActivity::TYPE_ON_WAY,
                        'description' => 'Order is on the way to your location',
                        'activity_timestamp' => now(),
                    ]);
                }
            } elseif (in_array($validated['status_pesanan'], ['Selesai', 'Completed'])) {
                $shippingStatus = 'Terkirim';

                // Create "Delivered" notification if status changed
                if (!in_array($oldStatus, ['Selesai', 'Completed'])) {
                    OrderActivity::create([
                        'id_pesanan' => $order->id_pesanan,
                        'activity_type' => OrderActivity::TYPE_DELIVERED,
                        'description' => 'Order has been delivered successfully',
                        'activity_timestamp' => now(),
                    ]);
                }
            }

            $order->pengiriman->update(['status_pengiriman' => $shippingStatus]);
        }

        return redirect()->route('admin.orders.edit', $id)->with('success', 'Order status updated successfully!');
    }

    public function updatePayment(Request $request, $id)
    {
        $order = Pesanan::findOrFail($id);

        $validated = $request->validate([
            'payment_status' => 'required|in:Pending,Paid,Lunas,Failed,Refunded',
        ]);

        if ($order->pembayaran) {
            $order->pembayaran->update(['status_pembayaran' => $validated['payment_status']]);
            return redirect()->route('admin.orders.edit', $id)->with('success', 'Payment status updated successfully!');
        }

        return redirect()->route('admin.orders.edit', $id)->with('error', 'No payment record found for this order.');
    }

    public function storeActivity(Request $request, $id)
    {
        $order = Pesanan::findOrFail($id);

        $validated = $request->validate([
            'activity_type' => 'required|in:delivered,picked_up,reached_hub,on_way,verified,confirmed,cancelled',
            'description' => 'required|string|max:255',
            'activity_timestamp' => 'required|date',
        ]);

        $order->activities()->create([
            'activity_type' => $validated['activity_type'],
            'description' => $validated['description'],
            'activity_timestamp' => $validated['activity_timestamp'],
        ]);

        // If activity is "verified", mark payment as completed
        if ($validated['activity_type'] === 'verified') {
            $order->pembayaran()->update([
                'status_pembayaran' => 'Completed',
                'tanggal_pembayaran' => now(),
            ]);
        }

        return redirect()->route('admin.orders.edit', $id)->with('success', 'Activity added successfully!');
    }

    public function updateActivity(Request $request, $id, $activityId)
    {
        $order = Pesanan::findOrFail($id);
        $activity = $order->activities()->findOrFail($activityId);

        $validated = $request->validate([
            'activity_type' => 'required|in:delivered,picked_up,reached_hub,on_way,verified,confirmed,cancelled',
            'description' => 'required|string|max:255',
            'activity_timestamp' => 'required|date',
        ]);

        $activity->update($validated);

        return redirect()->route('admin.orders.edit', $id)->with('success', 'Activity updated successfully!');
    }

    public function deleteActivity($id, $activityId)
    {
        $order = Pesanan::findOrFail($id);
        $activity = $order->activities()->findOrFail($activityId);
        $activity->delete();

        return redirect()->route('admin.orders.edit', $id)->with('success', 'Activity deleted successfully!');
    }
}
