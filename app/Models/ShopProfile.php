<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopProfile extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone',
        'opening_hours',
    ];
}
