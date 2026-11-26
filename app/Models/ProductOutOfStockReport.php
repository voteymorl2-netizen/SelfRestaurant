<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductOutOfStockReport extends Model
{
    protected $fillable = [
        'product_id',
        'reported_by',
        'reason',
        'status',
        'processed_by',
        'processed_at',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
