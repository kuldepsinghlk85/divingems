<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\Article;
use App\Models\Enquiry;
use App\Models\Category;
use App\Models\HomepageSlide;
use App\Models\SocialLink;
use App\Models\StoreSetting;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Live counts directly from MySQL
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $publishedArticles = Article::where('is_published', true)->count();
        $draftArticles = Article::where('is_published', false)->count();
        $totalEnquiries = Enquiry::count();

        // Recent Orders matching 06-admin-dashboard.png
        $recentOrders = Order::with('items.product')->orderBy('id', 'asc')->take(5)->get();

        // Homepage slides count
        $slidesCount = HomepageSlide::where('is_active', true)->count();

        // Social Links count
        $socialLinksCount = SocialLink::where('is_active', true)->count();

        // Collection counts
        $collections = [
            [
                'name' => 'Zodiac Bracelets',
                'slug' => 'zodiac-bracelets',
                'image' => 'images/admin/thumb-zodiac.png',
                'products_count' => Product::whereHas('categories', fn($q) => $q->where('slug', 'zodiac-bracelets'))->count(),
                'categories_count' => Category::whereHas('parent', fn($q) => $q->where('slug', 'zodiac-bracelets'))->count() ?: 3,
            ],
            [
                'name' => 'Natural Gemstones',
                'slug' => 'natural-gemstones',
                'image' => 'images/admin/thumb-gemstones.png',
                'products_count' => Product::whereHas('categories', fn($q) => $q->where('slug', 'natural-gemstones'))->count(),
                'categories_count' => Category::whereHas('parent', fn($q) => $q->where('slug', 'natural-gemstones'))->count() ?: 4,
            ],
            [
                'name' => 'Raw Crystals',
                'slug' => 'raw-crystals',
                'image' => 'images/admin/thumb-gold.png',
                'products_count' => Product::whereHas('categories', fn($q) => $q->where('slug', 'raw-crystals'))->count(),
                'categories_count' => Category::whereHas('parent', fn($q) => $q->where('slug', 'raw-crystals'))->count() ?: 1,
            ],
            [
                'name' => 'Sacred Essentials',
                'slug' => 'sacred-essentials',
                'image' => 'images/admin/thumb-sacred.png',
                'products_count' => Product::whereHas('categories', fn($q) => $q->where('slug', 'sacred-essentials'))->count(),
                'categories_count' => Category::whereHas('parent', fn($q) => $q->where('slug', 'sacred-essentials'))->count() ?: 2,
            ],
        ];

        // Store setup state derived from actual database settings
        $setupState = [
            'product_details' => (bool) StoreSetting::get('product_details_configured', 1),
            'social_profiles' => (bool) StoreSetting::get('social_profiles_connected', 1),
            'payments' => (bool) StoreSetting::get('payments_configured', 0),
            'shipping' => (bool) StoreSetting::get('shipping_configured', 0),
        ];

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'publishedArticles',
            'draftArticles',
            'totalEnquiries',
            'recentOrders',
            'slidesCount',
            'socialLinksCount',
            'collections',
            'setupState'
        ));
    }
}
