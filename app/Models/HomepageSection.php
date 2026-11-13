<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomepageSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_key',
        'type',
        'title',
        'subtitle',
        'badge_text',
        'button_text',
        'button_link',
        'columns',
        'category_id',
        'is_visible',
        'display_order',
        'content_data',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'content_data' => 'array',
        'columns' => 'integer',
        'display_order' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
