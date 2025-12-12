<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',
        'discountPercentage', 
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discountPercentage' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function getPriceNewAttribute()
    {
        return $this->price - ($this->price * $this->discountPercentage / 100);
    }

    public function getTotalAttribute()
    {
        return $this->priceNew * $this->quantity;
    }
}