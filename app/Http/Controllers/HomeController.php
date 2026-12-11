<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ZodiacSign;
use App\Models\Article;
use App\Models\SocialLink;
use App\Models\HomepageSlide;
use App\Models\HomepageSection;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', $this->loadHomepageData());
    }

    public function mobile()
    {
        return view('mobile.home', $this->loadHomepageData());
    }

    /**
     * Load shared storefront data for desktop and mobile homepages.
     */
    protected function loadHomepageData(): array
    {
        if (HomepageSection::count() <= 1) {
            \Illuminate\Support\Facades\Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\HomepageDesignerSeeder',
                '--force' => true,
            ]);
        }

        // 1. Dynamic Homepage Sections ordered by display_order
        $sections = HomepageSection::with(['category.products' => function ($q) {
            $q->where('is_active', true)->orderBy('id', 'asc')->take(8);
        }])
        ->where('is_visible', true)
        ->orderBy('display_order')
        ->get();

        // 2. Circular quick categories for the circular bar module
        $circleCategories = Category::where('is_featured_home', true)
            ->where('is_active', true)
            ->orderBy('display_order')
            ->get();

        if ($circleCategories->isEmpty()) {
            $circleCategories = Category::where('is_active', true)->orderBy('display_order')->take(12)->get();
        }

        // 3. Slides & Collections
        $slides = HomepageSlide::where('is_active', true)->orderBy('display_order')->get();
        $categories = Category::whereNull('parent_id')->where('is_active', true)->orderBy('display_order')->take(4)->get();

        // 4. Featured products
        $featuredProducts = Product::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('id', 'asc')
            ->take(8)
            ->get();

        // 5. Zodiac signs
        $zodiacSigns = ZodiacSign::where('is_active', true)->orderBy('display_order')->get();

        // 6. Journal articles
        $journalArticles = Article::where('is_published', true)
            ->orderBy('display_order', 'asc')
            ->take(4)
            ->get();

        // 7. Social links
        $socialLinks = SocialLink::where('is_active', true)->orderBy('display_order')->take(3)->get();

        // Preload products for each section
        foreach ($sections as $section) {
            if (in_array($section->type, ['product_grid_4', 'product_grid_3', 'exclusive_gemstones', 'yantras_grid'])) {
                if ($section->category_id && $section->category) {
                    $catIds = array_merge([$section->category->id], $section->category->subcategories()->pluck('id')->toArray());
                    $sectionProducts = Product::where('is_active', true)
                        ->whereHas('categories', function ($q) use ($catIds) {
                            $q->whereIn('categories.id', $catIds);
                        })
                        ->with('images')
                        ->orderBy('is_featured', 'desc')
                        ->orderBy('id', 'asc')
                        ->take($section->columns ?: 4)
                        ->get();
                } else {
                    $sectionProducts = Product::where('is_active', true)
                        ->where('is_featured', true)
                        ->with('images')
                        ->take($section->columns ?: 4)
                        ->get();
                }
                $section->loaded_products = $sectionProducts;
            }
        }

        return compact(
            'sections',
            'circleCategories',
            'slides',
            'categories',
            'featuredProducts',
            'zodiacSigns',
            'journalArticles',
            'socialLinks'
        );
    }
}
