<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerController extends Controller
{
    public function overview()
    {
        $user = Auth::user();
        $penjual = $user->penjual;

        if (!$penjual) {
            return redirect()->route('home');
        }

        // Get seller's products
        $products = Produk::where('id_penjual', $penjual->id_penjual)->get();
        $totalListings = $products->count();

        // Get active orders containing seller's products
        $productIds = $products->pluck('id_produk');
        $activeOrders = Pesanan::whereHas('detailPesanan', function($query) use ($productIds) {
            $query->whereIn('id_produk', $productIds);
        })->whereIn('status_pesanan', ['Pending', 'Diproses', 'Processing', 'Dikirim', 'Shipping'])
        ->count();

        // Calculate total revenue from completed orders
        $totalRevenue = Pesanan::whereHas('detailPesanan', function($query) use ($productIds) {
            $query->whereIn('id_produk', $productIds);
        })->whereIn('status_pesanan', ['Selesai', 'Completed'])
        ->sum('total_harga');

        // Get recent orders
        $recentOrders = Pesanan::with(['detailPesanan.produk', 'pembeli.akun'])
            ->whereHas('detailPesanan', function($query) use ($productIds) {
                $query->whereIn('id_produk', $productIds);
            })
            ->latest('tanggal_pesanan')
            ->take(5)
            ->get();

        return view('seller.index', [
            'section' => 'overview',
            'totalListings' => $totalListings,
            'activeOrders' => $activeOrders,
            'totalRevenue' => $totalRevenue,
            'recentOrders' => $recentOrders
        ]);
    }

    public function myListing()
    {
        $user = Auth::user();
        $penjual = $user->penjual;

        if (!$penjual) {
            return redirect()->route('home');
        }

        $products = Produk::with(['kategori'])
            ->where('id_penjual', $penjual->id_penjual)
            ->latest()
            ->get();

        return view('seller.index', [
            'section' => 'my-listing',
            'products' => $products
        ]);
    }

    public function addListing()
    {
        return view('seller.index', ['section' => 'add-listing']);
    }

    public function storeListing(Request $request)
    {
        $user = Auth::user();
        $penjual = $user->penjual;

        if (!$penjual) {
            return redirect()->route('home');
        }

        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'category' => 'required|exists:kategori_produk,id_kategori_produk',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Generate unique product ID by finding the highest existing ID number
        $lastProduct = Produk::withTrashed()
            ->where('id_produk', 'like', 'PRD-%')
            ->orderByRaw('CAST(SUBSTRING(id_produk, 5) AS UNSIGNED) DESC')
            ->first();

        $nextNumber = $lastProduct
            ? intval(substr($lastProduct->id_produk, 4)) + 1
            : 1;

        $productId = 'PRD-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Produk::create([
            'id_produk' => $productId,
            'id_penjual' => $penjual->id_penjual,
            'id_kategori_produk' => $validated['category'],
            'nama_produk' => $validated['product_name'],
            'deskripsi_produk' => $validated['description'],
            'foto_produk' => $imagePath,
            'harga' => $validated['price'],
            'satuan' => $validated['unit'],
            'stok' => $validated['stock'],
        ]);

        return redirect()->route('seller.my-listing')->with('success', 'Product added successfully!');
    }

    public function editListing($id)
    {
        $user = Auth::user();
        $penjual = $user->penjual;

        if (!$penjual) {
            return redirect()->route('home');
        }

        $product = Produk::where('id_produk', $id)
            ->where('id_penjual', $penjual->id_penjual)
            ->firstOrFail();

        return view('seller.index', [
            'section' => 'edit-listing',
            'product' => $product
        ]);
    }

    public function updateListing(Request $request, $id)
    {
        $user = Auth::user();
        $penjual = $user->penjual;

        if (!$penjual) {
            return redirect()->route('home');
        }

        $product = Produk::where('id_produk', $id)
            ->where('id_penjual', $penjual->id_penjual)
            ->firstOrFail();

        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'category' => 'required|exists:kategori_produk,id_kategori_produk',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = $product->foto_produk;
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($imagePath && \Storage::disk('public')->exists($imagePath)) {
                \Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'id_kategori_produk' => $validated['category'],
            'nama_produk' => $validated['product_name'],
            'deskripsi_produk' => $validated['description'],
            'foto_produk' => $imagePath,
            'harga' => $validated['price'],
            'satuan' => $validated['unit'],
            'stok' => $validated['stock'],
        ]);

        return redirect()->route('seller.my-listing')->with('success', 'Product updated successfully!');
    }

    public function deleteListing($id)
    {
        $user = Auth::user();
        $penjual = $user->penjual;

        if (!$penjual) {
            return redirect()->route('home');
        }

        $product = Produk::where('id_produk', $id)
            ->where('id_penjual', $penjual->id_penjual)
            ->firstOrFail();

        // With soft delete, we can safely "delete" products even with orders
        // The product will be hidden but data remains for order history

        // Delete image if exists (optional - you might want to keep it)
        // Commenting out to keep images for order history
        // if ($product->foto_produk && \Storage::disk('public')->exists($product->foto_produk)) {
        //     \Storage::disk('public')->delete($product->foto_produk);
        // }

        $productName = $product->nama_produk;
        $product->delete(); // Soft delete - just sets deleted_at timestamp

        return redirect()->route('seller.my-listing')->with('success', "Product '{$productName}' has been archived successfully!");
    }
}
