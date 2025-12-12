<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'carts';
    protected $fillable = ['user_id'];

    public function items()
    {
        return $this->hasMany(CartItem::class, 'cart_id');
    }

    public function getTotalQuantityAttribute()
    {
        return $this->items()->sum('quantity');
    }

    public function getTotalPriceAttribute()
    {
        $total = 0;
        foreach ($this->items as $item) {
            $product = $item->product;
            $priceNew = $product->price - ($product->price * ($product->discount_percentage ?? 0) / 100);
            $total += $priceNew * $item->quantity;
        }
        return $total;
    }
}