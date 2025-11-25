<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penjual extends Model
{
    use HasFactory;

    protected $table = 'penjual';
    protected $primaryKey = 'id_penjual';

    protected $fillable = [
        'id_akun',
        'nama_usaha',
        'alamat_usaha',
        'nomor_telepon',
        'nib',
        'full_business_address',
        'province',
        'city_regency',
        'postal_code',
        'business_phone',
        'website_social_media',
        'food_safety_certificate',
        'halal_certificate',
        'has_halal',
        'other_certificates',
        'verification_status',
        'verification_notes',
    ];

    public function akun(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_akun', 'id');
    }

    // Alias for akun relationship for consistency
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_akun', 'id');
    }

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'id_penjual', 'id_penjual');
    }
}
