<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'model_code',
        'brand',
        'partnership_tier',
        'category',
        'power_rating',
        'summary',
        'specs',
        'applications',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'specs' => 'array',
        'applications' => 'array',
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
    ];
}
