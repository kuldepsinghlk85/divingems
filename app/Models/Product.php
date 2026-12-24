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

    public function getPrimaryCategoryIdAttribute(): ?int
    {
        $saved = StoreSetting::where('group_name', 'product_primary_category')
            ->where('setting_key', 'product_' . $this->id)
            ->value('setting_value');

        $cats = $this->relationLoaded('categories') ? $this->categories : $this->categories()->get();

        if ($saved !== null && $saved !== '') {
            $savedId = (int) $saved;
            if ($cats->contains('id', $savedId)) {
                return $savedId;
            }
        }

        return $cats->first()?->id;
    }

    public function getPrimaryCategoryAttribute(): ?Category
    {
        $primaryId = $this->primary_category_id;
        if (!$primaryId) {
            return null;
        }
        $cats = $this->relationLoaded('categories') ? $this->categories : $this->categories()->get();
        return $cats->firstWhere('id', $primaryId);
    }

    public function setPrimaryCategory(?int $catId): void
    {
        if ($catId && $catId > 0) {
            StoreSetting::updateOrCreate(
                ['group_name' => 'product_primary_category', 'setting_key' => 'product_' . $this->id],
                ['setting_value' => (string) $catId]
            );
        } else {
            StoreSetting::where('group_name', 'product_primary_category')
                ->where('setting_key', 'product_' . $this->id)
                ->delete();
        }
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
        $existingFixedPrice = (!empty($this->sale_price) && (float) $this->sale_price > 0 && (float) $this->sale_price < (float) $this->price)
            ? (float) $this->sale_price
            : ((float) ($this->price ?? 0));

        $defaults = [
            'enabled' => false,
            'base_weight' => 5.0,
            'base_price' => $existingFixedPrice > 0 ? $existingFixedPrice : null,
            'price_per_ratti' => $existingFixedPrice > 0 ? round($existingFixedPrice / 5, 2) : null,
            'min_weight' => 1.0,
            'max_weight' => 15.0,
            'step' => 0.25,
        ];

        $raw = StoreSetting::get("product_ratti_{$this->id}", '');
        if (!$raw) {
            return $defaults;
        }
        $decoded = json_decode((string) $raw, true);
        if (!is_array($decoded)) {
            return $defaults;
        }

        $baseWeight = isset($decoded['base_weight']) && (float) $decoded['base_weight'] > 0
            ? (float) $decoded['base_weight']
            : 5.0;

        $basePrice = isset($decoded['base_price']) && (float) $decoded['base_price'] > 0
            ? (float) $decoded['base_price']
            : ($existingFixedPrice > 0 ? $existingFixedPrice : null);

        // Formula: Price Per Ratti = Base Price / Base Weight (never trust stale price_per_ratti if base_price & base_weight exist)
        $pricePerRatti = ($basePrice !== null && $basePrice > 0 && $baseWeight > 0)
            ? round($basePrice / $baseWeight, 2)
            : (isset($decoded['price_per_ratti']) && (float) $decoded['price_per_ratti'] > 0 ? (float) $decoded['price_per_ratti'] : null);

        $minWeight = isset($decoded['min_weight']) && (float) $decoded['min_weight'] > 0 ? (float) $decoded['min_weight'] : 1.0;
        $maxWeight = isset($decoded['max_weight']) && (float) $decoded['max_weight'] >= $minWeight ? (float) $decoded['max_weight'] : max(15.0, $baseWeight);
        $step = isset($decoded['step']) && (float) $decoded['step'] > 0 ? (float) $decoded['step'] : 0.25;

        return [
            'enabled' => !empty($decoded['enabled']) && $pricePerRatti !== null && $pricePerRatti > 0,
            'base_weight' => $baseWeight,
            'base_price' => $basePrice,
            'price_per_ratti' => $pricePerRatti,
            'min_weight' => $minWeight,
            'max_weight' => $maxWeight,
            'step' => $step,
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

    public function getRattiBaseWeightAttribute(): float
    {
        return (float) ($this->ratti_config['base_weight'] ?? 5.0);
    }

    public function getRattiBasePriceAttribute(): ?float
    {
        return $this->ratti_config['base_price'] ?? null;
    }

    public function calculateRattiPrice(float $weight): float
    {
        $ppr = (float) ($this->price_per_ratti ?? 0);
        return round($ppr * $weight, 2);
    }

    public function getEffectivePriceAttribute(): ?float
    {
        if ($this->is_per_ratti && $this->ratti_base_price) {
            return (float) $this->ratti_base_price;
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

    public function getDiscountPercentAttribute(): int
    {
        if (!$this->has_discount || empty($this->price) || (float) $this->price <= 0) {
            return 0;
        }
        return (int) round((((float) $this->price - (float) $this->sale_price) / (float) $this->price) * 100);
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->is_per_ratti && $this->ratti_base_price) {
            $bw = rtrim(rtrim(number_format($this->ratti_base_weight, 2, '.', ''), '0'), '.');
            return '₹' . number_format($this->ratti_base_price, 0) . " ({$bw} Ratti)";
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
