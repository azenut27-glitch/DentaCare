<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    /**
     * Tinutukoy kung aling mga column sa `services` table ang puwedeng i-save
     * o i-update gamit ang `Service::create([...])` kapag nag-add ng service ang admin.
     */
    protected $fillable = [
        'name',        // Pangalan ng dental service
        'price',       // Presyo ng service
        'description', // Maikling deskripsyon ng service
        'is_active',   // Status kung active o archived/deactivated
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}