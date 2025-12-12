<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    use HasFactory;

    protected $table = 'product_categories';

    protected $fillable = [
        'title',
        'description',
        'parent_id',
        'thumbnail',
        'status',
        'position',
        'deleted',
        'createdBy',
        'deletedBy',
        'updatedBy',
        'slug',
    ];

    protected $casts = [
        'createdBy' => 'array', 
        'deletedBy' => 'array',
        'updatedBy' => 'array',
        'deleted' => 'boolean',
    ];

    public function parent()
    {
        return $this->belongsTo(ProductCategory::class, 'parent_id');
    }

    // public function children()
    // {
    //     return $this->hasMany(ProductCategory::class, 'parent_id');
    // }

    public function children()
    {
        return $this->hasMany(ProductCategory::class, 'parent_id')
                    ->where('deleted', false)
                    ->where('status', 'active')
                    ->orderBy('position', 'asc')
                    ->with('children'); // Load đệ quy tất cả cấp con
    }
}
