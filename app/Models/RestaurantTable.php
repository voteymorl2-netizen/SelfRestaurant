<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RestaurantTable extends Model
{
    protected $fillable = [
        'table_number',
        'capacity',
        'status',
        'description',
    ];

    // Một bàn có một mã QR
    public function qrCode(): HasOne
    {
        return $this->hasOne(QrCode::class, 'restaurant_table_id');
    }

    // Một bàn có nhiều giỏ hàng
    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class, 'restaurant_table_id');
    }

    // Một bàn có nhiều đơn hàng
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'restaurant_table_id');
    }
}