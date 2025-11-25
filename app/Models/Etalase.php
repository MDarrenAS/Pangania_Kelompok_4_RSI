<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Etalase extends Model
{
    protected $table = 'etalase';
    protected $primaryKey = 'id_etalase';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_etalase',
        'id_produk',
        'id_penjual',
        'nama_etalase',
    ];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function penjual(): BelongsTo
    {
        return $this->belongsTo(Penjual::class, 'id_penjual', 'id_penjual');
    }
}
