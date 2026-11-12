<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ZodiacSign;
use App\Models\Article;
use App\Models\SocialLink;
use App\Models\HomepageSlide;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $slides = HomepageSlide::where('is_active', true)->orderBy('display_order')->get();
        $categories = Category::whereNull('parent_id')->where('is_active', true)->orderBy('display_order')->take(4)->get();
        
        // 4 Featured products matching 01-homepage.png
        $featuredProducts = Product::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('id', 'asc')
            ->take(4)
            ->get();

        $zodiacSigns = ZodiacSign::where('is_active', true)->orderBy('display_order')->get();

        // 3 Journal previews exactly matching 01-homepage.png
        $journalPreviews = Article::where('is_published', true)
            ->whereIn('slug', [
                'a-beginners-guide-to-natural-gemstones',
                'zodiac-bracelets-meaning-how-to-choose-yours',
                'creating-a-peaceful-daily-ritual'
            ])
            ->orderByRaw("FIELD(slug, 'a-beginners-guide-to-natural-gemstones', 'zodiac-bracelets-meaning-how-to-choose-yours', 'creating-a-peaceful-daily-ritual')")
            ->get();

        if ($journalPreviews->count() < 3) {
            $journalPreviews = Article::where('is_published', true)->orderBy('display_order', 'asc')->take(3)->get();
        }

        // 3 Social links matching 01-homepage.png
        $socialLinks = SocialLink::where('is_active', true)->orderBy('display_order')->take(3)->get();

        return view('home', compact(
            'slides',
            'categories',
            'featuredProducts',
            'zodiacSigns',
            'journalPreviews',
            'socialLinks'
        ));
    }
}
