<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'subtitle',
        'type_badge',
        'read_time',
        'featured_image',
        'content',
        'in_this_story',
        'is_featured',
        'is_published',
        'published_at',
        'meta_title',
        'meta_description',
        'display_order',
    ];

    protected $casts = [
        'in_this_story' => 'array',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(ArticleCategory::class, 'category_id');
    }

    public function getImageUrlAttribute(): string
    {
        if (empty($this->featured_image)) {
            return asset('images/blog/article-choosing-piece.png');
        }
        if (str_starts_with($this->featured_image, 'http://') || str_starts_with($this->featured_image, 'https://')) {
            return $this->featured_image;
        }
        return asset($this->featured_image);
    }
}
