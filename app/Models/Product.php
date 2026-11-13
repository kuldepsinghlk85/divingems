<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_hindi',
        'slug',
        'sku',
        'subtitle',
        'short_description',
        'description',
        'price_type',
        'price',
        'sale_price',
        'stock',
        'stock_status',
        'is_featured',
        'is_active',
        'is_combo',
        'care_guide',
        'delivery_returns',
        'meta_title',
        'meta_description',
        'video_url',
    ];

    public function getVideoEmbedUrlAttribute(): ?string
    {
        if (empty($this->video_url)) {
            return null;
        }

        $url = trim($this->video_url);

        // YouTube: https://www.youtube.com/watch?v=XXXX or https://youtu.be/XXXX or shorts
        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1] . '?autoplay=1&rel=0';
        }

        // Vimeo: https://vimeo.com/XXXX
        if (preg_match('/vimeo\.com\/(?:video\/)?([0-9]+)/', $url, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1';
        }

        return $url;
    }

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'stock' => 'integer',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'is_combo' => 'boolean',
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'product_categories');
    }

    public function zodiacSigns()
    {
        return $this->belongsToMany(ZodiacSign::class, 'product_zodiac_signs');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class)->orderBy('display_order');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('display_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function specifications()
    {
        return $this->hasMany(ProductSpecification::class)->orderBy('display_order');
    }

    public function manualRelatedProducts()
    {
        return $this->belongsToMany(Product::class, 'related_products', 'product_id', 'related_product_id')
                    ->withPivot('display_order')
                    ->orderByPivot('display_order');
    }

    public function comboItems()
    {
        return $this->hasMany(ComboItem::class, 'combo_product_id');
    }

    public function enquiries()
    {
        return $this->hasMany(Enquiry::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->price_type === 'on_request' || empty($this->price)) {
            return 'Price on request';
        }
        return '₹' . number_format($this->sale_price ?: $this->price, 0);
    }

    public function getTitleAttribute(): string
    {
        return $this->name ?? '';
    }

    public function getFeaturedImageAttribute(): string
    {
        $primary = $this->images->firstWhere('is_primary', true) ?: $this->images->first();
        if ($primary && !empty($primary->image_path)) {
            return $primary->image_path;
        }
        return 'images/products/scorpio-bracelet-card.png';
    }

    public function getMainImageUrlAttribute(): string
    {
        $primary = $this->images->firstWhere('is_primary', true) ?: $this->images->first();
        if ($primary && file_exists(public_path($primary->image_path))) {
            return asset($primary->image_path);
        }
        return asset('images/products/scorpio-bracelet-card.png');
    }

    /**
     * Get related products according to the strict specification:
     * 1. Use manually selected related products first
     * 2. If none or insufficient, suggest active products from the same collection/category/zodiac
     * 3. Exclude current, unpublished, and duplicates
     */
    public function getRelatedProducts(int $limit = 4)
    {
        $manual = $this->manualRelatedProducts()
            ->where('is_active', true)
            ->get();

        $collected = collect($manual);

        if ($collected->count() < $limit) {
            $catIds = $this->categories->pluck('id')->toArray();
            $zodiacIds = $this->zodiacSigns->pluck('id')->toArray();

            $existingIds = $collected->pluck('id')->push($this->id)->toArray();

            $fallbackQuery = Product::where('is_active', true)
                ->whereNotIn('id', $existingIds);

            if (!empty($catIds) || !empty($zodiacIds)) {
                $fallbackQuery->where(function ($q) use ($catIds, $zodiacIds) {
                    if (!empty($catIds)) {
                        $q->whereHas('categories', function ($catQ) use ($catIds) {
                            $catQ->whereIn('categories.id', $catIds);
                        });
                    }
                    if (!empty($zodiacIds)) {
                        $q->orWhereHas('zodiacSigns', function ($zQ) use ($zodiacIds) {
                            $zQ->whereIn('zodiac_signs.id', $zodiacIds);
                        });
                    }
                });
            }

            $fallbacks = $fallbackQuery->take($limit - $collected->count())->get();
            $collected = $collected->concat($fallbacks);
        }

        // If still insufficient, fill with other active products
        if ($collected->count() < $limit) {
            $existingIds = $collected->pluck('id')->push($this->id)->toArray();
            $more = Product::where('is_active', true)
                ->whereNotIn('id', $existingIds)
                ->take($limit - $collected->count())
                ->get();
            $collected = $collected->concat($more);
        }

        return $collected->take($limit);
    }
}
