<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\KategoriProduk;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with(['penjual.akun', 'kategori', 'reviews']);

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_produk', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi_produk', 'like', '%' . $search . '%')
                  ->orWhereHas('kategori', function($q) use ($search) {
                      $q->where('nama_kategori', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('penjual.akun', function($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        // Filter by stock status
        if ($request->has('stock') && $request->stock != '') {
            if ($request->stock === 'in_stock') {
                $query->where('stok', '>', 0);
            } elseif ($request->stock === 'out_of_stock') {
                $query->where('stok', '<=', 0);
            }
        }

        // Sort functionality
        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'name_asc':
                $query->orderBy('nama_produk', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('nama_produk', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('harga', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('harga', 'desc');
                break;
            case 'stock_asc':
                $query->orderBy('stok', 'asc');
                break;
            case 'stock_desc':
                $query->orderBy('stok', 'desc');
                break;
            default:
                $query->latest();
        }

        $products = $query->paginate(10)->withQueryString();

        return view('admin.products', compact('products'));
    }

    public function destroy($id)
    {
        $product = Produk::findOrFail($id);

        // With soft delete, we can safely "delete" products even with orders
        // The product will be hidden but data remains for order history

        // Delete product image if exists (optional - you might want to keep it)
        // Commenting out to keep images for order history
        // if ($product->foto_produk && \Storage::disk('public')->exists($product->foto_produk)) {
        //     \Storage::disk('public')->delete($product->foto_produk);
        // }

        $productName = $product->nama_produk;
        $product->delete(); // Soft delete - just sets deleted_at timestamp

        return redirect()->route('admin.products')->with('success', "Product '{$productName}' has been archived successfully!");
    }
}
