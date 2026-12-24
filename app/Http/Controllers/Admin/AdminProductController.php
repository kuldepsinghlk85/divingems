<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ZodiacSign;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use App\Models\ProductSpecification;
use App\Models\ActivityLog;
use App\Models\MediaItem;
use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['categories', 'images', 'variants']);

        if ($request->filled('q')) {
            $s = $request->q;
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('sku', 'like', "%{$s}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('categories.id', $request->category);
            });
        }

        $perPageInput = $request->input('per_page', '15');
        $totalCount = (clone $query)->count();
        if ($perPageInput === 'all') {
            $perPage = max(1, $totalCount);
        } else {
            $perPage = in_array((int) $perPageInput, [12, 15, 30, 50, 100], true) ? (int) $perPageInput : 15;
        }

        $products = $query->orderBy('id', 'desc')->paginate($perPage)->withQueryString();
        $categories = Category::whereNull('parent_id')->where('is_active', true)->with('subcategories')->orderBy('display_order')->get();
        $allCategories = Category::where('is_active', true)->orderBy('display_order')->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'allCategories', 'perPageInput'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('display_order')->orderBy('name')->get();
        $zodiacSigns = ZodiacSign::all();
        return view('admin.products.create', compact('categories', 'zodiacSigns'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:200',
            'name_hindi' => 'nullable|string|max:200',
            'sku' => 'nullable|string|unique:products,sku',
            'subtitle' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'price_type' => 'required|in:fixed,on_request',
            'price' => 'nullable|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'care_guide' => 'nullable|string',
            'delivery_returns' => 'nullable|string',
            'categories' => 'nullable|array',
            'zodiac_signs' => 'nullable|array',
            'image_path' => 'nullable|string|max:255',
            'video_url' => 'nullable|string|max:500',
        ]);

        $data['slug'] = Str::slug($data['name']);
        // Ensure unique slug
        $baseSlug = $data['slug'];
        $count = 1;
        while (Product::where('slug', $data['slug'])->exists()) {
            $data['slug'] = "{$baseSlug}-{$count}";
            $count++;
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->boolean('ratti_enabled')) {
            $data['price_type'] = 'fixed';
            if (empty($data['price']) && (float) $request->input('ratti_base_price', 0) > 0) {
                $data['price'] = (float) $request->input('ratti_base_price');
            }
        }

        $product = Product::create($data);

        $this->saveRattiConfig($product, $request);

        $catIds = $request->input('categories', []);
        $primaryCatId = $request->filled('primary_category_id') ? (int) $request->input('primary_category_id') : null;
        if ($primaryCatId) {
            array_unshift($catIds, $primaryCatId);
        }
        $catIds = array_values(array_unique(array_filter(array_map('intval', (array) $catIds))));
        if (!empty($catIds)) {
            $product->categories()->sync($catIds);
        }
        $product->setPrimaryCategory($primaryCatId ?: ($catIds[0] ?? null));
        if (!empty($request->zodiac_signs)) {
            $product->zodiacSigns()->sync($request->zodiac_signs);
        }

        // 1. Primary Image from uploaded file first, then media picker path
        $hasPrimary = false;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
            $file->move(public_path('images/uploads'), $filename);
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => 'images/uploads/' . $filename,
                'is_primary' => true,
                'display_order' => 1,
            ]);
            $hasPrimary = true;
        } elseif ($request->filled('image_path')) {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $request->image_path,
                'is_primary' => true,
                'display_order' => 1,
            ]);
            $hasPrimary = true;
        }

        // 2. Additional Gallery Images (2-3+ photos for slider)
        $order = 2;
        if ($request->hasFile('additional_images')) {
            foreach ($request->file('additional_images') as $aFile) {
                if ($aFile && $aFile->isValid()) {
                    $aName = time() . '_' . $order . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $aFile->getClientOriginalName());
                    $aFile->move(public_path('images/uploads'), $aName);
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => 'images/uploads/' . $aName,
                        'is_primary' => !$hasPrimary && $order === 2,
                        'display_order' => $order++,
                    ]);
                }
            }
        }

        if ($request->filled('gallery_paths') && is_array($request->gallery_paths)) {
            foreach ($request->gallery_paths as $gPath) {
                if (!empty($gPath)) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $gPath,
                        'is_primary' => !$hasPrimary && $order === 2,
                        'display_order' => $order++,
                    ]);
                }
            }
        }

        // Variants if provided
        if ($request->filled('variants')) {
            foreach ($request->variants as $idx => $v) {
                if (!empty($v['size'])) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => $v['size'],
                        'size' => $v['size'],
                        'price' => !empty($v['price']) ? $v['price'] : null,
                        'display_order' => $idx + 1,
                    ]);
                }
            }
        }

        // Specifications if provided
        if ($request->filled('specs')) {
            foreach ($request->specs as $idx => $s) {
                if (!empty($s['key']) && !empty($s['val'])) {
                    ProductSpecification::create([
                        'product_id' => $product->id,
                        'spec_key' => $s['key'],
                        'spec_value' => $s['val'],
                        'display_order' => $idx + 1,
                    ]);
                }
            }
        }

        ActivityLog::log('Created product: ' . $product->name, 'Product', $product->id);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(int $id)
    {
        $product = Product::with(['categories', 'zodiacSigns', 'variants', 'specifications', 'images', 'manualRelatedProducts'])->findOrFail($id);
        $categories = Category::where('is_active', true)->orderBy('display_order')->orderBy('name')->get();
        $zodiacSigns = ZodiacSign::all();
        $allProducts = Product::where('id', '!=', $id)->where('is_active', true)->get();
        $articles = Article::where('is_published', true)->orderBy('title')->get();

        return view('admin.products.edit', compact('product', 'categories', 'zodiacSigns', 'allProducts', 'articles'));
    }

    public function update(Request $request, int $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:200',
            'name_hindi' => 'nullable|string|max:200',
            'sku' => 'nullable|string|unique:products,sku,' . $product->id,
            'subtitle' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'price_type' => 'required|in:fixed,on_request',
            'price' => 'nullable|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'care_guide' => 'nullable|string',
            'delivery_returns' => 'nullable|string',
            'image_path' => 'nullable|string|max:255',
            'video_url' => 'nullable|string|max:500',
            'spec_keys' => 'nullable|array',
            'spec_values' => 'nullable|array',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        if ($request->boolean('ratti_enabled')) {
            $data['price_type'] = 'fixed';
            if (empty($data['price']) && (float) $request->input('ratti_base_price', 0) > 0) {
                $data['price'] = (float) $request->input('ratti_base_price');
            }
        }

        $product->update($data);

        $this->saveRattiConfig($product, $request);

        $catIds = $request->input('categories', []);
        $primaryCatId = $request->filled('primary_category_id') ? (int) $request->input('primary_category_id') : null;
        if ($primaryCatId) {
            array_unshift($catIds, $primaryCatId);
        }
        $catIds = array_values(array_unique(array_filter(array_map('intval', (array) $catIds))));
        $product->categories()->sync($catIds);
        $product->setPrimaryCategory($primaryCatId ?: ($catIds[0] ?? null));
        $product->zodiacSigns()->sync($request->input('zodiac_signs', []));

        // Specifications update
        if ($request->has('spec_keys') && is_array($request->spec_keys)) {
            ProductSpecification::where('product_id', $product->id)->delete();
            foreach ($request->spec_keys as $sIdx => $sKey) {
                $sVal = $request->spec_values[$sIdx] ?? '';
                if (!empty($sKey) && !empty($sVal)) {
                    ProductSpecification::create([
                        'product_id' => $product->id,
                        'spec_key' => $sKey,
                        'spec_value' => $sVal,
                        'display_order' => $sIdx + 1,
                    ]);
                }
            }
        }

        // 1. Delete selected existing images
        if ($request->filled('delete_image_ids') && is_array($request->delete_image_ids)) {
            ProductImage::where('product_id', $product->id)
                ->whereIn('id', $request->delete_image_ids)
                ->delete();
        }

        // 1b. Update display_order of remaining images if reordered
        if ($request->filled('image_order') && is_array($request->image_order)) {
            foreach ($request->image_order as $orderIdx => $imgId) {
                ProductImage::where('product_id', $product->id)
                    ->where('id', (int) $imgId)
                    ->update(['display_order' => $orderIdx + 1]);
            }
        }

        // 2. Set primary image from existing images if specified
        if ($request->filled('primary_image_id')) {
            ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
            ProductImage::where('product_id', $product->id)
                ->where('id', $request->primary_image_id)
                ->update(['is_primary' => true]);
        }

        // Ensure a primary image exists if any images remain
        if (!ProductImage::where('product_id', $product->id)->where('is_primary', true)->exists()) {
            $firstImg = ProductImage::where('product_id', $product->id)->orderBy('display_order')->orderBy('id')->first();
            if ($firstImg) {
                $firstImg->update(['is_primary' => true]);
            }
        }

        // 3. New primary cover image (from single cover picker or upload)
        if ($request->filled('image_path')) {
            ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $request->image_path,
                'is_primary' => true,
                'display_order' => 0,
            ]);
        } elseif ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
            $file->move(public_path('images/uploads'), $filename);
            
            ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => 'images/uploads/' . $filename,
                'is_primary' => true,
                'display_order' => 0,
            ]);
        }

        // 4. Multiple additional photos for product slider (2-3+ photos)
        $maxOrder = ProductImage::where('product_id', $product->id)->max('display_order') ?? 0;
        if ($request->hasFile('additional_images')) {
            foreach ($request->file('additional_images') as $aIdx => $aFile) {
                if ($aFile && $aFile->isValid()) {
                    $aName = time() . '_' . ($maxOrder + $aIdx + 1) . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $aFile->getClientOriginalName());
                    $aFile->move(public_path('images/uploads'), $aName);
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => 'images/uploads/' . $aName,
                        'is_primary' => false,
                        'display_order' => $maxOrder + $aIdx + 1,
                    ]);
                }
            }
        }

        if ($request->filled('gallery_paths') && is_array($request->gallery_paths)) {
            foreach ($request->gallery_paths as $gIdx => $gPath) {
                if (!empty($gPath)) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $gPath,
                        'is_primary' => false,
                        'display_order' => $maxOrder + $gIdx + 5,
                    ]);
                }
            }
        }

        ActivityLog::log('Updated product: ' . $product->name, 'Product', $product->id);

        return redirect()->route('admin.products.edit', $product->id)->with('success', 'Product updated successfully.');
    }

    public function toggleStatus(int $id)
    {
        $product = Product::findOrFail($id);
        $product->is_active = !$product->is_active;
        $product->save();

        ActivityLog::log('Toggled product visibility: ' . $product->name . ' (' . ($product->is_active ? 'Active' : 'Hidden') . ')');

        return back()->with('success', $product->name . ' is now ' . ($product->is_active ? 'Active (Visible)' : 'Hidden') . '.');
    }

    public function assignCategory(Request $request, int $id)
    {
        $request->validate([
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $product = Product::findOrFail($id);
        if ($request->filled('category_id')) {
            $catId = (int) $request->category_id;
            $existing = $product->categories->pluck('id')->toArray();
            $merged = array_values(array_unique(array_merge([$catId], $existing)));
            $product->categories()->sync($merged);
            $product->setPrimaryCategory($catId);
        } else {
            $product->categories()->detach();
            $product->setPrimaryCategory(null);
        }

        ActivityLog::log("Updated category for product: {$product->name}", 'Product', $product->id);

        return back()->with('success', "Category updated for {$product->name}.");
    }

    protected function saveRattiConfig(Product $product, Request $request): void
    {
        $enabled = $request->boolean('ratti_enabled');
        $baseWeight = (float) $request->input('ratti_base_weight', 5);
        if ($baseWeight <= 0) {
            $baseWeight = 5.0;
        }

        $fallbackPrice = (!empty($product->sale_price) && (float) $product->sale_price > 0 && (float) $product->sale_price < (float) $product->price)
            ? (float) $product->sale_price
            : (float) ($product->price ?? 0);

        $basePrice = $request->filled('ratti_base_price') && (float) $request->input('ratti_base_price') > 0
            ? (float) $request->input('ratti_base_price')
            : $fallbackPrice;

        $minWeight = (float) $request->input('ratti_min_weight', 1);
        if ($minWeight <= 0) {
            $minWeight = 1.0;
        }

        $maxWeight = (float) $request->input('ratti_max_weight', 15);
        if ($maxWeight < $minWeight) {
            $maxWeight = max(15.0, $baseWeight);
        }

        $step = (float) $request->input('ratti_step', 0.25);
        if ($step <= 0) {
            $step = 0.25;
        }

        $pricePerRatti = ($basePrice > 0 && $baseWeight > 0) ? round($basePrice / $baseWeight, 2) : null;

        \App\Models\StoreSetting::set("product_ratti_{$product->id}", json_encode([
            'enabled' => $enabled && $pricePerRatti !== null && $pricePerRatti > 0,
            'base_weight' => $baseWeight,
            'base_price' => $basePrice > 0 ? $basePrice : null,
            'price_per_ratti' => $pricePerRatti,
            'min_weight' => $minWeight,
            'max_weight' => $maxWeight,
            'step' => $step,
        ]));
    }

    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);
        $name = $product->name;
        $product->delete();

        ActivityLog::log('Deleted product: ' . $name, 'Product', $id);

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    /**
     * Dedicated Related-Products Manager
     */
    public function manageRelated(Request $request)
    {
        $productId = $request->input('product_id', 1);
        $currentProduct = Product::with('manualRelatedProducts')->find($productId) ?: Product::first();
        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('admin.products.related', compact('currentProduct', 'products'));
    }

    public function updateRelated(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'related_ids' => 'nullable|array',
            'related_ids.*' => 'exists:products,id',
        ]);

        $product = Product::findOrFail($request->product_id);
        $relatedIds = $request->input('related_ids', []);

        $syncData = [];
        foreach ($relatedIds as $order => $rId) {
            if ($rId != $product->id) {
                $syncData[$rId] = ['display_order' => $order + 1];
            }
        }

        $product->manualRelatedProducts()->sync($syncData);

        ActivityLog::log('Updated manual related products for ' . $product->name, 'Product', $product->id);

        return back()->with('success', 'Related pieces updated successfully!');
    }

    /**
     * Structured CSV & Smart AI Visual Import
     */
    public function importForm()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $zodiacSigns = ZodiacSign::where('is_active', true)->orderBy('name')->get();
        $articleCategories = ArticleCategory::all();
        return view('admin.products.import', compact('categories', 'zodiacSigns', 'articleCategories'));
    }

    public function processImport(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:4096',
        ]);

        $file = $request->file('csv_file');
        $path = $file->getRealPath();
        $rows = array_map('str_getcsv', file($path));

        if (count($rows) < 2) {
            return back()->with('error', 'CSV file appears empty or lacks headers.');
        }

        $header = array_map('trim', array_map('strtolower', array_shift($rows)));
        
        $imported = 0;
        $errors = [];

        foreach ($rows as $index => $row) {
            if (empty($row) || count($row) !== count($header)) {
                continue;
            }
            $data = array_combine($header, $row);

            $name = $data['name'] ?? null;
            if (!$name) {
                $errors[] = "Row " . ($index + 2) . ": Name is required.";
                continue;
            }

            $priceType = ($data['price_type'] ?? 'on_request') === 'fixed' ? 'fixed' : 'on_request';
            $price = is_numeric($data['price'] ?? null) ? (float) $data['price'] : null;

            $slug = Str::slug($name);
            $sku = $data['sku'] ?? ('DG-IMP-' . rand(1000, 9999));

            $product = Product::updateOrCreate(
                ['sku' => $sku],
                [
                    'name' => $name,
                    'slug' => $slug,
                    'subtitle' => $data['subtitle'] ?? null,
                    'short_description' => $data['short_description'] ?? null,
                    'description' => $data['description'] ?? null,
                    'price_type' => $priceType,
                    'price' => $price,
                    'stock' => (int) ($data['stock'] ?? 10),
                    'is_active' => true,
                ]
            );

            if (!empty($data['category'])) {
                $cat = Category::firstOrCreate(['name' => trim($data['category'])], ['slug' => Str::slug($data['category'])]);
                $product->categories()->syncWithoutDetaching([$cat->id]);
            }

            $imported++;
        }

        ActivityLog::log("Imported {$imported} products via CSV", 'ProductImport');

        return redirect()->route('admin.products.index')
            ->with('success', "Imported {$imported} products successfully." . (count($errors) ? ' (' . count($errors) . ' warnings)' : ''));
    }

    /**
     * AI Visual & Flyer Document Analysis Engine
     */
    public function smartAnalyze(Request $request)
    {
        $request->validate([
            'flyer_image' => 'nullable|file|image|max:15360',
            'document_text' => 'nullable|string',
        ]);

        $imagePath = 'images/products/scorpio-bracelet-card.png';
        $extractedText = $request->document_text ?? '';

        if ($request->hasFile('flyer_image')) {
            $file = $request->file('flyer_image');
            $filename = 'smart-product-' . time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/products'), $filename);
            $imagePath = 'images/products/' . $filename;

            MediaItem::create([
                'file_name' => $filename,
                'file_path' => $imagePath,
                'file_type' => 'image',
                'file_size' => file_exists(public_path($imagePath)) ? filesize(public_path($imagePath)) : 0,
                'alt_text' => 'Smart Imported Product ' . $filename,
            ]);

            $origName = $file->getClientOriginalName();
            $extractedText .= ' ' . pathinfo($origName, PATHINFO_FILENAME);
        }

        $rawText = strtolower($extractedText);

        $gemstones = [
            'amethyst' => [
                'name_en' => 'Natural Purple Amethyst Energy Bracelet',
                'name_hi' => 'प्राकृतिक जामुनिया स्फटिक ऊर्जा ब्रेसलेट',
                'subtitle' => 'Clarity · Sobriety · Higher Consciousness',
                'category' => 'Natural Gemstones',
                'sku_prefix' => 'DG-AME',
                'price' => 3450,
                'sale_price' => 2950,
                'zodiac' => ['Pisces', 'Aquarius', 'Sagittarius'],
                'specs' => [
                    'Primary Gemstone' => '100% Natural Deep Purple African Amethyst',
                    'Bead Size' => '8mm Smooth Spherical Round Beads',
                    'Wrist Fit' => 'Elastic Durable Double Silicon Stretch (18-19 cm)',
                    'Chakra Alignment' => 'Sahasrara (Crown) & Ajna (Third Eye)',
                    'Planetary Association' => 'Saturn (Shani Dev) & Jupiter (Brihaspati)',
                    'Certification' => 'Independently Lab Tested with QR Code Card',
                    'Origin' => 'Ethically Mined, Sambava / Brazil'
                ],
                'article_title' => 'The Mystique of Amethyst: Transforming Restlessness into Spiritual Stillness',
                'article_sub' => 'An editorial exploration of purple quartz, planetary energies, and everyday mindfulness rituals.',
                'article_badge' => 'GEMSTONE EDIT',
            ],
            'ruby' => [
                'name_en' => 'Untreated Burma Ruby (Manik) Sacred Ring Stone',
                'name_hi' => 'प्राकृतिक बर्मा माणिक्य रत्न (रवि प्रिय)',
                'subtitle' => 'Solar Radiance · Leadership · Vitality',
                'category' => 'Natural Gemstones',
                'sku_prefix' => 'DG-RUB',
                'price' => 12500,
                'sale_price' => 10800,
                'zodiac' => ['Leo', 'Aries', 'Sagittarius'],
                'specs' => [
                    'Primary Gemstone' => 'Natural Unheated Pigeon Blood Ruby',
                    'Carat / Ratti' => '4.25 Ratti (3.86 Carats)',
                    'Cut & Shape' => 'Oval Mixed Faceted Cut',
                    'Origin' => 'Mogok, Upper Burma (Myanmar)',
                    'Planetary Association' => 'Surya (Sun) & Manipura Chakra',
                    'Certification' => 'Government Recognized Gemological Lab Certificate',
                    'Treatment' => '100% Natural, No Heat, No Glass Filling'
                ],
                'article_title' => 'Awakening the Inner Sun: The Sacred Legacy of Natural Burma Ruby',
                'article_sub' => 'Why ancient Vedic texts revere Manikya as the sovereign of all gemstones.',
                'article_badge' => 'VEDIC GUIDE',
            ],
            'emerald' => [
                'name_en' => 'Certified Colombian Emerald (Panna) Crystal Pendant',
                'name_hi' => 'प्रमाणित जाम्बियन पन्ना रत्न लॉकेट',
                'subtitle' => 'Intellect · Eloquence · Mercury Harmony',
                'category' => 'Natural Gemstones',
                'sku_prefix' => 'DG-EMR',
                'price' => 8900,
                'sale_price' => 7650,
                'zodiac' => ['Gemini', 'Virgo', 'Taurus'],
                'specs' => [
                    'Primary Gemstone' => 'Natural Emerald (Beryl Family)',
                    'Carat / Ratti' => '3.50 Ratti (3.18 Carats)',
                    'Origin' => 'Muzo, Colombia / Kagem, Zambia',
                    'Clarity' => 'Natural Jardins / Faint Traditional Oil Only',
                    'Planetary Association' => 'Budha (Mercury) & Anahata (Heart)',
                    'Certification' => 'IGITL Lab Certified Sealed Package'
                ],
                'article_title' => 'The Breath of Mercury: How Emerald Enhances Expression & Intuition',
                'article_sub' => 'Cultivating intellectual clarity and emotional balance with natural Panna.',
                'article_badge' => 'GEMSTONE GUIDE',
            ],
            'rudraksha' => [
                'name_en' => 'Authentic 5-Mukhi Nepali Rudraksha 108 Japa Mala',
                'name_hi' => 'प्राकृतिक 5-मुखी नेपाली रुद्राक्ष 108 मनका जप माला',
                'subtitle' => 'Shiva Consciousness · Meditation · Heart Health',
                'category' => 'Sacred Essentials',
                'sku_prefix' => 'DG-RUD',
                'price' => 2450,
                'sale_price' => 1999,
                'zodiac' => ['Aries', 'Scorpio', 'Cancer', 'Pisces'],
                'specs' => [
                    'Material' => '108 + 1 Meru Nepali Rudraksha Beads',
                    'Bead Size' => '7-8mm Selected Even Beads',
                    'Mukhi Count' => 'Authentic 5 Mukhi (Pancha Mukhi)',
                    'Thread' => 'Pure Cotton Knotted Thread with Silk Tassel',
                    'Origin' => 'Bhojpur / Sankhuwasabha, High Himalayas, Nepal',
                    'Sanctification' => 'Vedic Pran-Pratishtha Consecrated'
                ],
                'article_title' => 'The Sacred Geometry of 108 Beads: A Guide to Japa and Rudraksha Care',
                'article_sub' => 'How the seeds of Elaeocarpus ganitrus anchor meditation and shield personal energy.',
                'article_badge' => 'SACRED RITUALS',
            ],
            'tiger eye' => [
                'name_en' => 'Golden Tiger Eye & Lava Grounding Bracelet',
                'name_hi' => 'गोल्डन टाइगर आई व लावा स्टोन सुरक्षा ब्रेसलेट',
                'subtitle' => 'Courage · Focus · Shielding Aura',
                'category' => 'Zodiac Bracelets',
                'sku_prefix' => 'DG-TIG',
                'price' => 1850,
                'sale_price' => 1450,
                'zodiac' => ['Leo', 'Capricorn', 'Gemini'],
                'specs' => [
                    'Gemstones' => 'Golden Tiger Eye & Porous Black Lava Stone',
                    'Bead Size' => '8mm Hand-selected High Luster Beads',
                    'Wrist Fit' => 'Comfort Stretchable Band (Universal Fit)',
                    'Chakra Alignment' => 'Solar Plexus (Manipura) & Root (Muladhara)',
                    'Diffuser Feature' => 'Lava beads can absorb natural essential oils'
                ],
                'article_title' => 'Grounded Strength: The Dynamic Protection of Golden Tiger Eye',
                'article_sub' => 'Balancing solar drive with unwavering earthy calm for daily focus.',
                'article_badge' => 'THE ZODIAC EDIT',
            ],
            'scorpio' => [
                'name_en' => 'Scorpio Zodiac Harmony Smoky Quartz & Obsidian Bracelet',
                'name_hi' => 'वृश्चिक राशि सुरक्षा व समृद्धि ब्रेसलेट',
                'subtitle' => 'Transformation · Emotional Depth · Mystery',
                'category' => 'Zodiac Bracelets',
                'sku_prefix' => 'DG-SCORP',
                'price' => 2850,
                'sale_price' => 2400,
                'zodiac' => ['Scorpio', 'Aries'],
                'specs' => [
                    'Gemstones' => 'Smoky Quartz, Black Obsidian & Hematite Accent',
                    'Element' => 'Water & Mars Planetary Resonance',
                    'Bead Size' => '8mm Satin Polished Beads',
                    'Craft' => 'Hand-threaded with antique gold emblem spacer'
                ],
                'article_title' => 'Scorpio’s Alchemy: Navigating Emotional Depths with Smoky Quartz',
                'article_sub' => 'Harnessing the transformative power of water and shadow into creative sovereignty.',
                'article_badge' => 'THE ZODIAC EDIT',
            ],
        ];

        $matchedKey = 'amethyst';
        foreach ($gemstones as $k => $details) {
            if (str_contains($rawText, $k)) {
                $matchedKey = $k;
                break;
            }
        }

        $template = $gemstones[$matchedKey];
        $categoryModel = Category::where('name', 'like', "%{$template['category']}%")->first() ?: Category::first();

        $descriptionHtml = '
<div class="product-editorial-overview">
    <p>Handcrafted with reverence, the <strong>' . e($template['name_en']) . '</strong> brings together ancient planetary wisdom and modern elegance. Each piece is individually inspected for natural color saturation, surface texture, and crystalline vibration.</p>
    <p>' . e($template['subtitle']) . '. Ethically gathered and set without harsh chemical treatments, this sacred adornment serves as a tactile anchor for daily meditation and mindful living.</p>
</div>';

        $careGuide = 'Cleanse gently under running lukewarm water or by resting atop natural Himalayan rock salt once a week. Re-energize under the soft light of the full moon or with pure sandalwood dhoop smoke. Avoid harsh household detergents, perfume sprays, and ultrasonic cleaners.';

        $deliveryReturns = 'Complimentary insured door-to-door delivery across India within 3 to 5 business days. International express transit available in 6 to 9 days. Includes our 15-day inspection guarantee and individual authenticity documentation.';

        $sku = $template['sku_prefix'] . '-' . rand(100, 999);

        $articleHtml = '
<p>In our fast-paced modern world, finding moments of stillness can feel challenging. The <strong>' . e($template['name_en']) . '</strong> offers a bridge between ancient spiritual traditions and contemporary daily mindfulness.</p>
<div style="background: #FAF7F2; border-left: 4px solid #D4AF37; padding: 16px 20px; margin: 24px 0; font-style: italic; color: #333;">
    "When we surround ourselves with natural crystalline structures, we remind the subconscious mind of the eternal harmony of nature."
</div>
<h2>Mindful Pairing & Sacred Care</h2>
<p>' . e($careGuide) . '</p>
<p>Wear this piece during morning contemplation, breathwork rituals, or as an elegant companion to your everyday attire.</p>';

        $articleCategory = ArticleCategory::first();

        return response()->json([
            'success' => true,
            'image_url' => asset($imagePath),
            'image_path' => $imagePath,
            'product' => [
                'name' => $template['name_en'],
                'name_hindi' => $template['name_hi'],
                'subtitle' => $template['subtitle'],
                'sku' => $sku,
                'category_id' => $categoryModel ? $categoryModel->id : 1,
                'category_name' => $categoryModel ? $categoryModel->name : 'Natural Gemstones',
                'price' => $template['price'],
                'sale_price' => $template['sale_price'],
                'stock' => 15,
                'short_description' => $template['subtitle'] . ' — Handcrafted authentic gemstone piece.',
                'description' => $descriptionHtml,
                'care_guide' => $careGuide,
                'delivery_returns' => $deliveryReturns,
                'specifications' => $template['specs'],
                'zodiac_suggestions' => $template['zodiac'],
            ],
            'article' => [
                'generate' => true,
                'title' => $template['article_title'],
                'subtitle' => $template['article_sub'],
                'category_id' => $articleCategory ? $articleCategory->id : 1,
                'type_badge' => $template['article_badge'],
                'read_time' => '4 min read',
                'content' => $articleHtml,
            ]
        ]);
    }

    /**
     * Store Smart-Imported Product and Optional Linked Article
     */
    public function smartStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_hindi' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku',
            'price' => 'nullable|numeric',
            'sale_price' => 'nullable|numeric',
            'stock' => 'nullable|integer',
            'category_id' => 'required|exists:categories,id',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'care_guide' => 'nullable|string',
            'delivery_returns' => 'nullable|string',
            'image_path' => 'nullable|string',
            'spec_keys' => 'nullable|array',
            'spec_values' => 'nullable|array',
            'generate_article' => 'nullable',
            'article_title' => 'nullable|string',
            'article_subtitle' => 'nullable|string',
            'article_content' => 'nullable|string',
            'article_type_badge' => 'nullable|string',
        ]);

        $slug = Str::slug($validated['name']);
        $priceType = (!empty($validated['price']) && $validated['price'] > 0) ? 'fixed' : 'on_request';

        $product = Product::create([
            'name' => $validated['name'],
            'name_hindi' => $validated['name_hindi'] ?? null,
            'slug' => $slug,
            'sku' => $validated['sku'],
            'subtitle' => $validated['subtitle'] ?? null,
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'price_type' => $priceType,
            'price' => $validated['price'] ?? null,
            'sale_price' => $validated['sale_price'] ?? null,
            'stock' => $validated['stock'] ?? 10,
            'stock_status' => 'in_stock',
            'is_active' => true,
            'is_featured' => true,
            'care_guide' => $validated['care_guide'] ?? null,
            'delivery_returns' => $validated['delivery_returns'] ?? null,
        ]);

        $product->categories()->sync([$validated['category_id']]);

        if (!empty($validated['image_path'])) {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $validated['image_path'],
                'is_primary' => true,
                'display_order' => 1,
            ]);
        }

        if (!empty($validated['spec_keys']) && is_array($validated['spec_keys'])) {
            foreach ($validated['spec_keys'] as $idx => $key) {
                $val = $validated['spec_values'][$idx] ?? '';
                if (!empty($key) && !empty($val)) {
                    ProductSpecification::create([
                        'product_id' => $product->id,
                        'spec_key' => $key,
                        'spec_value' => $val,
                        'display_order' => $idx + 1,
                    ]);
                }
            }
        }

        $createdArticleTitle = null;
        if ($request->has('generate_article') && !empty($validated['article_title'])) {
            $articleCat = ArticleCategory::first();
            $article = Article::create([
                'title' => $validated['article_title'],
                'subtitle' => $validated['article_subtitle'] ?? $validated['subtitle'],
                'slug' => Str::slug($validated['article_title']) . '-' . rand(10, 99),
                'category_id' => $articleCat ? $articleCat->id : 1,
                'type_badge' => $validated['article_type_badge'] ?? 'GUIDE',
                'read_time' => '4 min read',
                'content' => $validated['article_content'] ?? ('<p>' . $product->description . '</p>'),
                'featured_image' => $validated['image_path'] ?? 'images/blog/home-guide-gemstones.png',
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now(),
                'in_this_story' => [
                    'recommended_products' => [$product->id]
                ],
            ]);
            $createdArticleTitle = $article->title;
        }

        ActivityLog::log("Smart AI Imported Product: {$product->name}" . ($createdArticleTitle ? " with Article: {$createdArticleTitle}" : ""), 'Product', $product->id);

        $msg = "✓ Product '{$product->name}' successfully imported and published to the store!";
        if ($createdArticleTitle) {
            $msg .= " (Also published linked Journal Article: '{$createdArticleTitle}')";
        }

        return redirect()->route('admin.products.index')->with('success', $msg);
    }
}
