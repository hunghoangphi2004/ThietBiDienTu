<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'title',
        'category_id',
        'description',
        'price',
        'discount_percentage',
        'stock',
        'thumbnail',
        'status',
        'featured',
        'position',
        'deleted',
        'createdBy',
        'updatedBy',
        'slug'
    ];

    protected $casts = [
        'createdBy' => 'array',
        'updatedBy' => 'array',
        'deleted' => 'boolean',
        'featured' => 'boolean',
        'position' => 'integer'
    ];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

}
