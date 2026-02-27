<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'title', 'subtitle', 'category', 'description', 'icon_type',
        'bullets', 'order', 'is_primary', 'side',
    ];

    protected $casts = [
        'bullets' => 'array',
        'is_primary' => 'boolean',
    ];
}
