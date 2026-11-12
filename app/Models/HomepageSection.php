<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomepageSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_key',
        'title',
        'subtitle',
        'is_visible',
        'display_order',
        'content_data',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'content_data' => 'array',
    ];
}
