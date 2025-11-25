<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Produk extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_produk',
        'id_penjual',
        'id_kategori_produk',
        'nama_produk',
        'deskripsi_produk',
        'foto_produk',
        'harga',
        'satuan',
        'stok',
    ];

    protected $casts = [
        'harga' => 'integer',
        'stok' => 'integer',
    ];

    public function penjual(): BelongsTo
    {
        return $this->belongsTo(Penjual::class, 'id_penjual', 'id_penjual');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriProduk::class, 'id_kategori_produk', 'id_kategori_produk');
    }

    public function etalase(): HasMany
    {
        return $this->hasMany(Etalase::class, 'id_produk', 'id_produk');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_produk', 'id_produk');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'id_produk', 'id_produk');
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(Cart::class, 'id_produk', 'id_produk');
    }
}
