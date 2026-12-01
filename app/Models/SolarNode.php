<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolarNode extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'celestial_name',
        'badge',
        'section_anchor',
        'orbit_radius',
        'orbit_speed',
        'planet_size',
        'orbit_inclination',
        'initial_angle',
        'color_primary',
        'color_secondary',
        'emissive_color',
        'planet_style',
        'has_rings',
        'moons_count',
        'summary',
        'highlights',
        'metrics',
        'sort_order',
    ];

    protected $casts = [
        'orbit_radius' => 'float',
        'orbit_speed' => 'float',
        'planet_size' => 'float',
        'orbit_inclination' => 'float',
        'initial_angle' => 'float',
        'has_rings' => 'boolean',
        'moons_count' => 'integer',
        'highlights' => 'array',
        'metrics' => 'array',
        'sort_order' => 'integer',
    ];
}
