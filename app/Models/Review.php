<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table = 'review';
    protected $primaryKey = 'id_review';
    public $timestamps = true;

    protected $fillable = [
        'id_pembeli',
        'id_produk',
        'rating',
        'deskripsi',
        'foto_review'
    ];

    protected $casts = [
        'foto_review' => 'array',
        'rating' => 'decimal:1'
    ];

    public function pembeli()
    {
        return $this->belongsTo(Pembeli::class, 'id_pembeli', 'id_pembeli');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}
