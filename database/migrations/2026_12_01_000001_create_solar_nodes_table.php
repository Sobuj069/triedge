<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solar_nodes', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('celestial_name');
            $table->string('badge');
            $table->string('section_anchor')->default('#platform');
            $table->float('orbit_radius');
            $table->float('orbit_speed');
            $table->float('planet_size');
            $table->float('orbit_inclination')->default(0.03);
            $table->float('initial_angle')->default(0);
            $table->string('color_primary');
            $table->string('color_secondary');
            $table->string('emissive_color');
            $table->string('planet_style')->default('terrestrial');
            $table->boolean('has_rings')->default(false);
            $table->unsignedInteger('moons_count')->default(0);
            $table->text('summary');
            $table->json('highlights');
            $table->json('metrics');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solar_nodes');
    }
};
