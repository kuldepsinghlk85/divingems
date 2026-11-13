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

        $products = $query->orderBy('id', 'desc')->paginate(15)->withQueryString();
        $categories = Category::whereNull('parent_id')->with('subcategories')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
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

        $product = Product::create($data);

        if (!empty($request->categories)) {
            $product->categories()->sync($request->categories);
        }
        if (!empty($request->zodiac_signs)) {
            $product->zodiacSigns()->sync($request->zodiac_signs);
        }

        // Image from media picker or upload
        if ($request->filled('image_path')) {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $request->image_path,
                'is_primary' => true,
                'display_order' => 1,
            ]);
        } elseif ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/uploads'), $filename);
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => 'images/uploads/' . $filename,
                'is_primary' => true,
                'display_order' => 1,
            ]);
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
        $categories = Category::all();
        $zodiacSigns = ZodiacSign::all();
        $allProducts = Product::where('id', '!=', $id)->where('is_active', true)->get();

        return view('admin.products.edit', compact('product', 'categories', 'zodiacSigns', 'allProducts'));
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
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        $product->update($data);

        $product->categories()->sync($request->input('categories', []));
        $product->zodiacSigns()->sync($request->input('zodiac_signs', []));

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
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/uploads'), $filename);
            
            ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => 'images/uploads/' . $filename,
                'is_primary' => true,
                'display_order' => 0,
            ]);
        }

        ActivityLog::log('Updated product: ' . $product->name, 'Product', $product->id);

        return redirect()->route('admin.products.edit', $product->id)->with('success', 'Product updated successfully.');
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
     * Structured CSV Import with Preview & Validation
     */
    public function importForm()
    {
        return view('admin.products.import');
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
}
