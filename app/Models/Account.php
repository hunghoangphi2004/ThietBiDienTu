<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Account extends Model
{
    protected $fillable = [
        'fullname',
        'email',
        'password',
        'token',
        'phone',
        'avatar',
        'role_id',
        'status',
        'createdBy',
        'updatedBy',
        'deletedBy',
        'deleted'
    ];

    protected $casts = [
        'createdBy' => 'array',
        'updatedBy' => 'array',
        'deletedBy' => 'array',
        'deleted' => 'boolean'
    ];

    protected static function booted()
    {
        static::creating(function ($account) {
            if (empty($account->token)) {
                $account->token = Str::random(20);
            }
        });
    }

    protected $hidden = ['password'];

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
}
