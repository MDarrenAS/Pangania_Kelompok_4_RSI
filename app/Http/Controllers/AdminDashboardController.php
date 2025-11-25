<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Get total revenue from completed orders
        $totalRevenue = Pesanan::whereIn('status_pesanan', ['Selesai', 'Completed'])->sum('total_harga');

        // Get total orders count
        $totalOrders = Pesanan::count();

        // Get total users count
        $totalUsers = User::count();

        // Get new users this month
        $newUsersThisMonth = User::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Get recent orders with buyer details
        $recentOrders = Pesanan::with(['pembeli.akun', 'detailPesanan.produk'])
            ->latest('tanggal_pesanan')
            ->take(10)
            ->get();

        // Calculate percentage changes compared to last month
        $lastMonthRevenue = Pesanan::whereIn('status_pesanan', ['Selesai', 'Completed'])
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('total_harga');

        $revenueChange = $lastMonthRevenue > 0
            ? (($totalRevenue - $lastMonthRevenue) / $lastMonthRevenue * 100)
            : 100;
        $revenueChange = ($revenueChange >= 0 ? '+' : '') . number_format($revenueChange, 2) . '%';

        $lastMonthOrders = Pesanan::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();

        $ordersChange = $lastMonthOrders > 0
            ? (($totalOrders - $lastMonthOrders) / $lastMonthOrders * 100)
            : 100;
        $ordersChange = ($ordersChange >= 0 ? '+' : '') . number_format($ordersChange, 2) . '%';

        $lastMonthUsers = User::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();

        $usersChange = $lastMonthUsers > 0
            ? (($totalUsers - $lastMonthUsers) / $lastMonthUsers * 100)
            : 100;
        $usersChange = ($usersChange >= 0 ? '+' : '') . number_format($usersChange, 2) . '%';

        return view('admin-dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'totalUsers',
            'newUsersThisMonth',
            'recentOrders',
            'revenueChange',
            'ordersChange',
            'usersChange'
        ));
    }
}
