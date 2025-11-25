<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of products
     */
    public function index()
    {
        $products = Produk::with(['penjual', 'kategori', 'reviews'])
            ->where('stok', '>', 0)
            ->paginate(12);

        return view('product.index', compact('products'));
    }

    /**
     * Display the product detail page
     */
    public function show($id)
    {
        $product = Produk::with(['penjual', 'kategori', 'reviews'])
            ->findOrFail($id);

        return view('product.show', compact('product'));
    }

    /**
     * Display search results
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        $category = $request->input('category'); // Now this is category ID
        $location = $request->input('location'); // Now this is province from penjual
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $sortBy = $request->input('sort_by', 'popularity');

        $products = Produk::with(['penjual', 'kategori', 'reviews'])
            ->where('stok', '>', 0)
            ->when($query, function ($q) use ($query) {
                $q->where('nama_produk', 'like', "%{$query}%");
            })
            ->when($category, function ($q) use ($category) {
                // Filter by category ID
                $q->where('id_kategori_produk', $category);
            })
            ->when($location, function ($q) use ($location) {
                // Filter by seller's province
                $q->whereHas('penjual', function ($query) use ($location) {
                    $query->where('province', $location);
                });
            })
            ->when($minPrice, function ($q) use ($minPrice) {
                $q->where('harga', '>=', $minPrice);
            })
            ->when($maxPrice, function ($q) use ($maxPrice) {
                $q->where('harga', '<=', $maxPrice);
            })
            ->when($sortBy === 'popularity', function ($q) {
                // Sort by number of times ordered (popularity based on sales)
                $q->withCount('detailPesanan')
                  ->orderBy('detail_pesanan_count', 'desc');
            })
            ->when($sortBy === 'price_low', function ($q) {
                $q->orderBy('harga', 'asc');
            })
            ->when($sortBy === 'price_high', function ($q) {
                $q->orderBy('harga', 'desc');
            })
            ->when($sortBy === 'newest', function ($q) {
                $q->latest();
            })
            ->paginate(9);

        return view('product.search', compact('products', 'query'));
    }
}
