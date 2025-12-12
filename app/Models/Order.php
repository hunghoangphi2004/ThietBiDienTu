<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'cart_id',
        'fullname',
        'phone',
        'address',
        'total_price',
        'status',
        'deleted',
        'deletedBy',
        'updatedBy',
        'deletedAt',
    ];

    protected $casts = [
        'deleted' => 'boolean',
        'total_price' => 'decimal:2',
        'deletedBy' => 'array',     
        'updatedBy' => 'array',    
        'deletedAt' => 'datetime',
    ];

    public function cart()
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function getUserInfoAttribute()
    {
        return [
            'fullname' => $this->fullname,
            'phone' => $this->phone,
            'address' => $this->address,
        ];
    }

    public function getTotalQuantityAttribute()
    {
        return $this->items()->sum('quantity');
    }
}