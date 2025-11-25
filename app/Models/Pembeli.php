<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pembeli extends Model
{
    use HasFactory;

    protected $table = 'pembeli';
    protected $primaryKey = 'id_pembeli';

    protected $fillable = [
        'id_akun',
        'nama_usaha_pembeli',
        'nama_pic',
        'alamat_pengiriman_default',
        'province',
        'city_regency',
        'postal_code',
        'nomor_telepon_usaha',
        'nib',
    ];

    public function akun(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_akun', 'id');
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_pembeli', 'id_pembeli');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'id_pembeli', 'id_pembeli');
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(Cart::class, 'id_pembeli', 'id_pembeli');
    }
}
