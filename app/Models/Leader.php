<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leader extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'role',
        'designation_badge',
        'photo',
        'email',
        'linkedin_url',
        'education',
        'experience_highlight',
        'bio',
        'highlights',
        'sort_order',
    ];

    protected $casts = [
        'highlights' => 'array',
        'sort_order' => 'integer',
    ];
}
