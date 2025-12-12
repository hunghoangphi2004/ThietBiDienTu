<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['title', 'description', 'permissions', 'deleted', 'deleted_at'];
    protected $casts = [
        'permissions' => 'array',
        'deleted' => 'boolean',
        'deleted_at' => 'datetime',
    ];
}
