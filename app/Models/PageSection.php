<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    protected $fillable = [
        'page',
        'section_key',
        'title',
        'subtitle',
        'content',
        'image_path',
        'extra_json',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'extra_json' => 'array',
        'is_active' => 'boolean',
    ];
}