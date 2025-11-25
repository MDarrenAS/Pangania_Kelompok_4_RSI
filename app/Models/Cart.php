<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $table = 'cart';
    protected $primaryKey = 'id_cart';

    protected $fillable = [
        'id_pembeli',
        'id_produk',
        'quantity',
        'is_selected'
    ];

    protected $casts = [
        'is_selected' => 'boolean',
        'quantity' => 'integer'
    ];

    public function pembeli()
    {
        return $this->belongsTo(Pembeli::class, 'id_pembeli', 'id_pembeli');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function getTotalPriceAttribute()
    {
        return $this->quantity * $this->produk->harga;
    }
}
