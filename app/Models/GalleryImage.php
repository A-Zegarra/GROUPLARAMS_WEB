<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryImage extends Model
{
    protected $fillable = [
        'image_path',
        'caption',
        'show_in_hero',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'show_in_hero' => 'boolean',
        'is_active' => 'boolean',
    ];
}
