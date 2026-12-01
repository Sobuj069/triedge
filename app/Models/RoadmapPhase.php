<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoadmapPhase extends Model
{
    protected $fillable = [
        'phase_label',
        'timeframe',
        'title',
        'milestone_badge',
        'points',
        'sort_order',
    ];

    protected $casts = [
        'points' => 'array',
        'sort_order' => 'integer',
    ];
}
