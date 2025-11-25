<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderActivity extends Model
{
    protected $fillable = [
        'id_pesanan',
        'activity_type',
        'description',
        'activity_timestamp',
    ];

    protected $casts = [
        'activity_timestamp' => 'datetime',
    ];

    // Activity type constants
    const TYPE_DELIVERED = 'delivered';
    const TYPE_PICKED_UP = 'picked_up';
    const TYPE_REACHED_HUB = 'reached_hub';
    const TYPE_ON_WAY = 'on_way';
    const TYPE_VERIFIED = 'verified';
    const TYPE_CONFIRMED = 'confirmed';
    const TYPE_CANCELLED = 'cancelled';

    public static function getActivityTypes()
    {
        return [
            self::TYPE_DELIVERED => ['label' => 'Delivered', 'icon' => 'check-circle', 'color' => 'green'],
            self::TYPE_PICKED_UP => ['label' => 'Picked Up', 'icon' => 'user', 'color' => 'blue'],
            self::TYPE_REACHED_HUB => ['label' => 'Reached Hub', 'icon' => 'location-marker', 'color' => 'blue'],
            self::TYPE_ON_WAY => ['label' => 'On The Way', 'icon' => 'truck', 'color' => 'blue'],
            self::TYPE_VERIFIED => ['label' => 'Verified', 'icon' => 'check-circle', 'color' => 'green'],
            self::TYPE_CONFIRMED => ['label' => 'Confirmed', 'icon' => 'clipboard-check', 'color' => 'blue'],
            self::TYPE_CANCELLED => ['label' => 'Cancelled', 'icon' => 'x-circle', 'color' => 'red'],
        ];
    }

    public function getActivityTypeInfoAttribute()
    {
        return self::getActivityTypes()[$this->activity_type] ?? ['label' => 'Unknown', 'icon' => 'question-mark-circle', 'color' => 'gray'];
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }
}
