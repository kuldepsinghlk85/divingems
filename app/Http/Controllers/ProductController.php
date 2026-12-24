<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ZodiacSign;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Collection / Catalog & Search page
     */
    public function index(Request $request, ?string $slug = null)
    {
        $currentCategory = null;
        if ($slug) {
            $currentCategory = Category::where('slug', $slug)->first();
        }

        $query = Product::where('is_active', true)->with(['categories', 'images', 'zodiacSigns']);

        // Filter by category or subcategory
        if ($currentCategory) {
            $categoryIds = [$currentCategory->id];
            // Include subcategories
            $subIds = $currentCategory->subcategories->pluck('id')->toArray();
            $categoryIds = array_merge($categoryIds, $subIds);

            $query->whereHas('categories', function ($q) use ($categoryIds) {
                $q->whereIn('categories.id', $categoryIds);
            });
        } elseif ($request->filled('category')) {
            $cat = Category::where('slug', $request->input('category'))->first();
            if ($cat) {
                $categoryIds = array_merge([$cat->id], $cat->subcategories->pluck('id')->toArray());
                $query->whereHas('categories', function ($q) use ($categoryIds) {
                    $q->whereIn('categories.id', $categoryIds);
                });
            }
        }

        // Filter by Zodiac Sign
        $selectedZodiac = null;
        if ($request->filled('zodiac')) {
            $selectedZodiac = ZodiacSign::where('slug', $request->input('zodiac'))->first();
            if ($selectedZodiac) {
                $query->whereHas('zodiacSigns', function ($q) use ($selectedZodiac) {
                    $q->where('zodiac_signs.id', $selectedZodiac->id);
                });
            }
        }

        // Search query
        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('subtitle', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Price Type filter (fixed price vs price on request)
        if ($request->filled('price_type')) {
            $query->where('price_type', $request->input('price_type'));
        }

        // Material specification filter
        if ($request->filled('material')) {
            $mat = $request->input('material');
            $query->whereHas('specifications', function ($q) use ($mat) {
                $q->where('spec_value', 'like', "%{$mat}%");
            });
        }

        // Sorting
        $sort = $request->input('sort', 'default');
        switch ($sort) {
            case 'price_low':
                $query->orderByRaw('CASE WHEN price_type = "on_request" THEN 1 ELSE 0 END, price ASC');
                break;
            case 'price_high':
                $query->orderByRaw('CASE WHEN price_type = "on_request" THEN 1 ELSE 0 END, price DESC');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->orderBy('is_featured', 'desc')->orderBy('id', 'asc');
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        // Handle AJAX Infinite Scroll requests
        if ($request->ajax() || $request->wantsJson() || $request->has('load_more')) {
            $html = view('products.partials.product_cards', compact('products'))->render();
            return response()->json([
                'success' => true,
                'html' => $html,
                'hasMore' => $products->hasMorePages(),
                'nextPageUrl' => $products->nextPageUrl(),
                'currentPage' => $products->currentPage(),
                'lastPage' => $products->lastPage(),
                'total' => $products->total(),
                'from' => $products->firstItem() ?? 0,
                'to' => $products->lastItem() ?? 0,
                'countText' => 'Showing 1–' . ($products->lastItem() ?? 0) . ' of ' . $products->total() . ' handcrafted pieces',
            ]);
        }

        $rawCategories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->where('slug', '!=', 'gold-silver')
            ->with(['subcategories' => function($q) {
                $q->where('is_active', true)->orderBy('display_order');
            }])
            ->orderBy('display_order')
            ->get();

        $categories = $rawCategories->map(function ($cat) {
            $catIds = array_merge([$cat->id], $cat->subcategories->pluck('id')->toArray());
            $cat->products_count = Product::where('is_active', true)
                ->whereHas('categories', fn($q) => $q->whereIn('categories.id', $catIds))
                ->count();
            return $cat;
        })->filter(function ($cat) use ($currentCategory, $request) {
            return $cat->products_count > 0
                || ($currentCategory && $currentCategory->id === $cat->id)
                || $request->input('category') === $cat->slug;
        })->values();

        $zodiacSigns = ZodiacSign::where('is_active', true)
            ->withCount(['products' => function($q) {
                $q->where('is_active', true);
            }])
            ->orderBy('display_order')
            ->get();

        return view('products.index', compact(
            'products',
            'categories',
            'currentCategory',
            'zodiacSigns',
            'selectedZodiac'
        ));
    }

    /**
     * Product details page (Matching 02 & 07-Product-Description.png)
     */
    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['categories', 'images', 'variants', 'specifications', 'zodiacSigns', 'manualRelatedProducts'])
            ->firstOrFail();

        // 1. Get related products using the specified logic:
        // Manual first -> collection/zodiac relevance -> active, excluding current and duplicates
        $relatedProducts = $product->getRelatedProducts(4);

        // 2. Track Recently Viewed in current visitor's session (separated per visitor)
        $recentlyViewedIds = session()->get('recently_viewed', []);
        
        // Remove current product id if already present to put it at front
        $recentlyViewedIds = array_diff($recentlyViewedIds, [$product->id]);
        array_unshift($recentlyViewedIds, $product->id);
        // Keep last 6 viewed
        $recentlyViewedIds = array_slice($recentlyViewedIds, 0, 6);
        session()->put('recently_viewed', $recentlyViewedIds);

        // Fetch other recently viewed products (exclude current)
        $otherRecentIds = array_diff($recentlyViewedIds, [$product->id]);
        $recentlyViewed = Product::whereIn('id', $otherRecentIds)
            ->where('is_active', true)
            ->with('images')
            ->take(2)
            ->get();

        // If visitor has no history yet, supply default showcase pair from reference (Scorpio & Gold-Silver Edit)
        if ($recentlyViewed->isEmpty()) {
            $recentlyViewed = Product::where('is_active', true)
                ->where('id', '!=', $product->id)
                ->whereIn('slug', ['scorpio-crystal-bracelet', 'gold-silver-bracelet-edit', 'amethyst-bracelet-natural-amethyst'])
                ->take(2)
                ->get();
        }

        return view('products.show', compact('product', 'relatedProducts', 'recentlyViewed'));
    }
}
