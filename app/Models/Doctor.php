<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'name', 'image_url', 'specialty', 'location', 'location_full',
        'booking_link', 'availability', 'available_days', 'order',
    ];

    protected $casts = [
        'available_days' => 'array',
    ];
}
