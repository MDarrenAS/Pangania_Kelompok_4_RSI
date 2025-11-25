<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $table = 'voucher';
    protected $primaryKey = 'id_voucher';

    protected $fillable = [
        'kode_voucher',
        'nama_voucher',
        'deskripsi',
        'tipe_diskon',
        'nilai_diskon',
        'minimum_pembelian',
        'maksimum_diskon',
        'kuota',
        'digunakan',
        'tanggal_mulai',
        'tanggal_berakhir',
        'is_active',
    ];

    protected $casts = [
        'nilai_diskon' => 'decimal:2',
        'minimum_pembelian' => 'decimal:2',
        'maksimum_diskon' => 'decimal:2',
        'tanggal_mulai' => 'datetime',
        'tanggal_berakhir' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Check if voucher is valid
     */
    public function isValid($subtotal = 0)
    {
        if (!$this->is_active) {
            return false;
        }

        if (now()->lt($this->tanggal_mulai) || now()->gt($this->tanggal_berakhir)) {
            return false;
        }

        if ($this->kuota !== null && $this->digunakan >= $this->kuota) {
            return false;
        }

        if ($subtotal < $this->minimum_pembelian) {
            return false;
        }

        return true;
    }

    /**
     * Calculate discount amount
     */
    public function calculateDiscount($subtotal)
    {
        if (!$this->isValid($subtotal)) {
            return 0;
        }

        if ($this->tipe_diskon === 'percentage') {
            $discount = $subtotal * ($this->nilai_diskon / 100);

            if ($this->maksimum_diskon !== null && $discount > $this->maksimum_diskon) {
                return $this->maksimum_diskon;
            }

            return $discount;
        }

        // Fixed amount
        return min($this->nilai_diskon, $subtotal);
    }
}
