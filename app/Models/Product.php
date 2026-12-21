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

    public function getRattiConfigAttribute(): array
    {
        $raw = StoreSetting::get("product_ratti_{$this->id}", '');
        if (!$raw) {
            return ['enabled' => false, 'price_per_ratti' => null, 'options' => []];
        }
        $decoded = json_decode((string) $raw, true);
        if (!is_array($decoded)) {
            return ['enabled' => false, 'price_per_ratti' => null, 'options' => []];
        }
        return [
            'enabled' => !empty($decoded['enabled']),
            'price_per_ratti' => isset($decoded['price_per_ratti']) && (float) $decoded['price_per_ratti'] > 0 ? (float) $decoded['price_per_ratti'] : null,
            'options' => is_array($decoded['options'] ?? null) ? array_values($decoded['options']) : [],
        ];
    }

    public function getIsPerRattiAttribute(): bool
    {
        $cfg = $this->ratti_config;
        return !empty($cfg['enabled']) && !empty($cfg['price_per_ratti']) && $cfg['price_per_ratti'] > 0;
    }

    public function getPricePerRattiAttribute(): ?float
    {
        return $this->ratti_config['price_per_ratti'] ?? null;
    }

    public function getRattiOptionsAttribute(): array
    {
        $opts = $this->ratti_config['options'] ?? [];
        return !empty($opts) ? $opts : [3, 4, 5, 5.25, 6, 6.25, 7, 7.25, 8, 9, 10, 11, 12];
    }

    public function getEffectivePriceAttribute(): ?float
    {
        if ($this->is_per_ratti && $this->price_per_ratti) {
            return $this->price_per_ratti;
        }
        if ($this->price_type === 'on_request' || empty($this->price)) {
            return null;
        }
        if (!empty($this->sale_price) && (float) $this->sale_price > 0 && (float) $this->sale_price < (float) $this->price) {
            return (float) $this->sale_price;
        }
        return (float) $this->price;
    }

    public function getHasDiscountAttribute(): bool
    {
        if ($this->is_per_ratti) {
            return false;
        }
        return $this->price_type !== 'on_request'
            && !empty($this->price)
            && !empty($this->sale_price)
            && (float) $this->sale_price > 0
            && (float) $this->sale_price < (float) $this->price;
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->is_per_ratti && $this->price_per_ratti) {
            return '₹' . number_format($this->price_per_ratti, 0) . ' / Ratti';
        }
        $effective = $this->effective_price;
        if (is_null($effective)) {
            return 'Price on request';
        }
        return '₹' . number_format($effective, 0);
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
     * 2. Suggest active products from the same categories first (relevant category-wise)
     * 3. Then suggest active products from the same zodiac signs if still needed
     * 4. Exclude current, unpublished, and duplicates
     */
    public function getRelatedProducts(int $limit = 4)
    {
        $manual = $this->manualRelatedProducts()
            ->where('is_active', true)
            ->with('images')
            ->get();

        $collected = collect($manual);

        if ($collected->count() < $limit) {
            $catIds = $this->categories->pluck('id')->toArray();
            $existingIds = $collected->pluck('id')->push($this->id)->toArray();

            if (!empty($catIds)) {
                $sameCategory = Product::where('is_active', true)
                    ->whereNotIn('id', $existingIds)
                    ->whereHas('categories', function ($catQ) use ($catIds) {
                        $catQ->whereIn('categories.id', $catIds);
                    })
                    ->with('images')
                    ->take($limit - $collected->count())
                    ->get();
                $collected = $collected->concat($sameCategory);
            }
        }

        if ($collected->count() < $limit) {
            $zodiacIds = $this->zodiacSigns->pluck('id')->toArray();
            $existingIds = $collected->pluck('id')->push($this->id)->toArray();

            if (!empty($zodiacIds)) {
                $sameZodiac = Product::where('is_active', true)
                    ->whereNotIn('id', $existingIds)
                    ->whereHas('zodiacSigns', function ($zQ) use ($zodiacIds) {
                        $zQ->whereIn('zodiac_signs.id', $zodiacIds);
                    })
                    ->with('images')
                    ->take($limit - $collected->count())
                    ->get();
                $collected = $collected->concat($sameZodiac);
            }
        }

        // If still insufficient, fill with other active products
        if ($collected->count() < $limit) {
            $existingIds = $collected->pluck('id')->push($this->id)->toArray();
            $more = Product::where('is_active', true)
                ->whereNotIn('id', $existingIds)
                ->with('images')
                ->take($limit - $collected->count())
                ->get();
            $collected = $collected->concat($more);
        }

        return $collected->take($limit);
    }
}
