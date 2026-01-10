<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
        'price',
        'stock',
        'image_url',
        'is_promo',
    ];

    protected $casts = [
        'is_promo' => 'boolean',
    ];
}
