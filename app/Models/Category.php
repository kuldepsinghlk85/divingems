<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'name',
        'name_hindi',
        'slug',
        'description',
        'image',
        'icon',
        'is_featured_home',
        'display_order',
        'is_active',
        'video_url',
        'gallery_images',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured_home' => 'boolean',
        'display_order' => 'integer',
        'gallery_images' => 'array',
    ];

    public function getVideoEmbedUrlAttribute(): ?string
    {
        if (empty($this->video_url)) {
            return null;
        }

        $url = trim($this->video_url);

        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1] . '?autoplay=1&rel=0';
        }

        if (preg_match('/vimeo\.com\/(?:video\/)?([0-9]+)/', $url, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1';
        }

        return $url;
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function subcategories()
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('display_order');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_categories');
    }

    public function getDisplayImageUrlAttribute(): string
    {
        if (!empty($this->image) && file_exists(public_path($this->image))) {
            return asset($this->image);
        }

        if (!empty($this->gallery_images) && is_array($this->gallery_images)) {
            foreach ($this->gallery_images as $gImg) {
                if (!empty($gImg) && file_exists(public_path($gImg))) {
                    return asset($gImg);
                }
            }
        }

        $firstProduct = $this->products()->where('is_active', true)->with('images')->first();
        if ($firstProduct) {
            return $firstProduct->main_image_url;
        }

        return asset('images/categories/natural-gemstones.png');
    }

    public function getMobileImagePathAttribute(): ?string
    {
        $path = trim((string) StoreSetting::get("category_mobile_image_{$this->id}", ''));
        return $path !== '' ? $path : null;
    }

    public function getMobileImageUrlAttribute(): string
    {
        $mobPath = $this->mobile_image_path;
        if ($mobPath && file_exists(public_path($mobPath))) {
            return asset($mobPath);
        }

        return $this->display_image_url;
    }
}
