<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminHomepageDesignerController extends Controller
{
    public function index()
    {
        if (HomepageSection::count() <= 1) {
            \Illuminate\Support\Facades\Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\HomepageDesignerSeeder',
                '--force' => true,
            ]);
        }

        $sections = HomepageSection::with('category')
            ->orderBy('display_order')
            ->get();

        $categories = Category::withCount('products')
            ->orderBy('display_order')
            ->get();

        $sectionTypes = [
            'hero_slider' => [
                'name' => 'हीरो स्लाइडर / Hero Banner Slider',
                'desc' => 'फुल-विड्थ लक्ज़री हीरो बैनर, मुख्य शीर्षक, उप-शीर्षक और दो एक्शन बटन्स',
                'icon' => '🖼️'
            ],
            'circle_categories' => [
                'name' => 'सर्कल कैटेगरी बार / Circular Quick Categories',
                'desc' => 'राउंड आइकॉन बार जिसमें सभी मुख्य क्रिस्टल कैटेगरीज क्विक-स्क्रॉल में दिखती हैं',
                'icon' => '⭕'
            ],
            'promo_grid_4' => [
                'name' => '4-इमेज प्रोमो ग्रिड / 4-Card Promo Banners',
                'desc' => 'चार आकर्षक इमेज कार्ड्स (फेस्टिव सेट्स, हीलिंग कॉर्नर, वेल्थ सेट्स)',
                'icon' => '🎴'
            ],
            'product_grid_4' => [
                'name' => 'प्रोडक्ट ग्रिड (4 कॉलम) / 4-Column Product Grid',
                'desc' => 'कैटेगरी या बेस्ट सेलर के 4 प्रोडक्ट्स डिस्काउंट बैज, प्राइस और ऐड टू कार्ट के साथ',
                'icon' => '🛍️'
            ],
            'product_grid_3' => [
                'name' => 'प्रोडक्ट ग्रिड (3 कॉलम) / 3-Column Product Grid',
                'desc' => 'तीन बड़े प्रोमिनेंट प्रोडक्ट कार्ड्स',
                'icon' => '🎁'
            ],
            'exclusive_gemstones' => [
                'name' => 'एक्सक्लूसिव रत्न (रेड सिल्क) / Exclusive Crimson Silk',
                'desc' => 'रॉयल रेड वेलवेट बैकग्राउंड पर 4 सर्टिफाइड प्रेशियस जेमस्टोन्स',
                'icon' => '👑'
            ],
            'split_banner' => [
                'name' => 'स्प्लिट फीचर बैनर / Zodiac Feature Banner',
                'desc' => 'डार्क बैकग्राउंड, बुलेट पॉइंट्स, सीटीए बटन और साइड में जोडिएक/सर्कल विजुअल',
                'icon' => '✨'
            ],
            'trust_strip' => [
                'name' => 'ट्रस्ट एवं ऑथेंटिसिटी स्ट्रिप / Trust Badges',
                'desc' => 'लैब टेस्टिंग, वैदिक ब्लेसिंग, फ्री शिपिंग और गारंटी के 4 बैज',
                'icon' => '🛡️'
            ],
            'bento_grid' => [
                'name' => 'मल्टी-रेशियो बेंटो ग्रिड / Bento Asymmetric Grid',
                'desc' => 'अलग-अलग आस्पेक्ट रेशियो (पोर्ट्रेट पेन, स्क्वायर पिरामिड, बड़ा मनी मैग्नेट बैनर)',
                'icon' => '📐'
            ],
            'reels_strip' => [
                'name' => 'वीडियो एवं रील्स स्ट्रिप / Vertical Reels Strip',
                'desc' => '5 वर्टिकल स्मार्टफोन वीडियो कार्ड्स प्ले-बटन और व्यू-काउंट के साथ',
                'icon' => '📱'
            ],
            'yantras_grid' => [
                'name' => 'यंत्र एवं फ्रेम्स (4 कॉलम) / Yantras & Sacred Frames',
                'desc' => 'गोल्ड प्लेटेड सिद्ध यंत्र और पवित्र फ्रेम्स',
                'icon' => '🕉️'
            ],
            'full_banner' => [
                'name' => 'डेकोर स्टोरी मास्टर बैनर / Decor Master Banner',
                'desc' => 'इमोशनल फुल-विड्थ इमेज, हेडिंग, सबटाइटल और की-फीचर्स',
                'icon' => '🏡'
            ],
            'testimonials' => [
                'name' => 'कस्टमर टेस्टीमोनियल्स / Video & Reviews Cards',
                'desc' => 'वेरिफाइड कस्टमर कोट्स, 5-स्टार रेटिंग्स और वीडियो थंबनेल्स',
                'icon' => '💬'
            ],
            'journal_grid' => [
                'name' => 'जर्नल एवं ब्लॉग ग्रिड / Journal 4-Col Grid',
                'desc' => 'चार आर्टिकल कार्ड्स विथ रीड टाइम, हेडिंग्स और कवर्स',
                'icon' => '📖'
            ],
            'about_intro' => [
                'name' => 'अबाउट अस एवं विशेषताएं / About DIVINGEMS & Pillars',
                'desc' => 'स्टोर का परिचय, ऑफलाइन अनुभव, पारदर्शिता और व्हाई चूज अस के मुख्य स्तंभ',
                'icon' => '📜'
            ],
        ];

        return view('admin.designer.index', compact('sections', 'categories', 'sectionTypes'));
    }

    public function toggleVisibility(Request $request, $id)
    {
        $section = HomepageSection::findOrFail($id);
        $section->is_visible = !$section->is_visible;
        $section->save();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'is_visible' => $section->is_visible,
                'message' => $section->is_visible
                    ? "सेक्शन '{$section->title}' अब होमपेज पर विजिबल (Visible) है।"
                    : "सेक्शन '{$section->title}' को होमपेज पर इनविजिबल (Hidden) कर दिया गया है।"
            ]);
        }

        $msg = $section->is_visible
            ? "सेक्शन '{$section->title}' अब होमपेज पर विजिबल है।"
            : "सेक्शन '{$section->title}' को इनविजिबल (छिपाया) कर दिया गया है।";

        return back()->with('success', $msg);
    }

    public function move(Request $request, $id, $direction)
    {
        $current = HomepageSection::findOrFail($id);
        $order = $current->display_order;

        if ($direction === 'up') {
            $swap = HomepageSection::where('display_order', '<', $order)
                ->orderBy('display_order', 'desc')
                ->first();
        } else {
            $swap = HomepageSection::where('display_order', '>', $order)
                ->orderBy('display_order', 'asc')
                ->first();
        }

        if ($swap) {
            $swapOrder = $swap->display_order;
            $swap->display_order = $order;
            $swap->save();

            $current->display_order = $swapOrder;
            $current->save();
        }

        return back()->with('success', "सेक्शन '{$current->title}' का क्रम सफलतापूर्वक बदला गया।");
    }

    public function storeSection(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'subtitle' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'columns' => 'nullable|integer|min:1|max:12',
            'badge_text' => 'nullable|string|max:100',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'is_visible' => 'nullable|boolean',
        ]);

        $maxOrder = HomepageSection::max('display_order') ?? 0;
        $key = Str::slug($request->title) . '-' . time();

        $section = HomepageSection::create([
            'section_key' => $key,
            'type' => $request->type,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'category_id' => $request->category_id ?: null,
            'columns' => $request->columns ?: 4,
            'badge_text' => $request->badge_text,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'is_visible' => $request->has('is_visible'),
            'display_order' => $maxOrder + 1,
            'content_data' => [
                'limit' => $request->columns ?: 4,
            ]
        ]);

        return back()->with('success', "नया होम पेज मॉड्यूल '{$section->title}' सफलतापूर्वक जोड़ दिया गया!");
    }

    public function updateSection(Request $request, $id)
    {
        $section = HomepageSection::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'subtitle' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'columns' => 'nullable|integer|min:1|max:12',
            'badge_text' => 'nullable|string|max:100',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'display_order' => 'required|integer',
            'is_visible' => 'nullable|boolean',
        ]);

        $section->update([
            'title' => $request->title,
            'type' => $request->type,
            'subtitle' => $request->subtitle,
            'category_id' => $request->category_id ?: null,
            'columns' => $request->columns ?: 4,
            'badge_text' => $request->badge_text,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'display_order' => $request->display_order,
            'is_visible' => $request->has('is_visible'),
        ]);

        return back()->with('success', "मॉड्यूल '{$section->title}' को सफलतापूर्वक अपडेट किया गया।");
    }

    public function destroySection($id)
    {
        $section = HomepageSection::findOrFail($id);
        $title = $section->title;
        $section->delete();

        return back()->with('success', "मॉड्यूल '{$title}' को हटा दिया गया।");
    }

    // Category Creation & Management directly from Homepage Designer
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100|unique:categories,slug',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:20',
            'is_featured_home' => 'nullable|boolean',
            'display_order' => 'nullable|integer',
            'image' => 'nullable|image|max:3072',
        ]);

        $slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->name);

        // Ensure unique slug
        $originalSlug = $slug;
        $counter = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $imagePath = 'images/categories/natural-gemstones.png';
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'cat-' . $slug . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/categories'), $filename);
            $imagePath = 'images/categories/' . $filename;
        }

        $maxOrder = Category::max('display_order') ?? 0;

        $category = Category::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'icon' => $request->icon ?: '💎',
            'image' => $imagePath,
            'display_order' => $request->display_order ?: ($maxOrder + 1),
            'is_featured_home' => $request->has('is_featured_home'),
            'is_active' => true,
        ]);

        return back()->with('success', "नई कैटेगरी '{$category->name}' सफलतापूर्वक बना दी गई है!");
    }

    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'required|string|max:100|unique:categories,slug,' . $id,
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:20',
            'display_order' => 'required|integer',
            'is_featured_home' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|max:3072',
        ]);

        $imagePath = $category->image;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'cat-' . $category->slug . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/categories'), $filename);
            $imagePath = 'images/categories/' . $filename;
        }

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->slug),
            'description' => $request->description,
            'icon' => $request->icon ?: '💎',
            'image' => $imagePath,
            'display_order' => $request->display_order,
            'is_featured_home' => $request->has('is_featured_home'),
            'is_active' => $request->has('is_active'),
        ]);

        return back()->with('success', "कैटेगरी '{$category->name}' को सफलतापूर्वक अपडेट किया गया।");
    }
}
