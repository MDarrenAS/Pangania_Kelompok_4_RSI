<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
    protected $table = 'pengiriman';
    protected $primaryKey = 'id_pengiriman';
    public $timestamps = false;

    protected $fillable = [
        'alamat_tujuan',
        'tanggal_pengiriman_dijadwalkan',
        'waktu_pengiriman_dijadwalkan',
        'status_pengiriman',
        'delivery_type'
    ];

    protected $casts = [
        'tanggal_pengiriman_dijadwalkan' => 'date',
        'waktu_pengiriman_dijadwalkan' => 'datetime'
    ];

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'id_pengiriman', 'id_pengiriman');
    }

    public function logistik()
    {
        return $this->hasOne(Logistik::class, 'id_pengiriman', 'id_pengiriman');
    }
}
