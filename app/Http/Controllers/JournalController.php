<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\SocialLink;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    /**
     * Editorial blog listing (Matching 03-blog-articles.png)
     */
    public function index(Request $request)
    {
        $categories = ArticleCategory::where('is_active', true)->orderBy('display_order')->get();
        $selectedCategory = null;

        $query = Article::where('is_published', true)->whereNotNull('published_at');

        if ($request->filled('category') && $request->input('category') !== 'all-stories') {
            $cat = ArticleCategory::where('slug', $request->input('category'))->first();
            if ($cat) {
                $selectedCategory = $cat;
                $query->where('category_id', $cat->id);
            }
        }

        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('subtitle', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Featured article matching 03-blog-articles.png
        $featuredArticle = Article::where('is_published', true)
            ->where('is_featured', true)
            ->first();

        // If no featured explicitly set or when searching, fetch first
        if (!$featuredArticle) {
            $featuredArticle = Article::where('is_published', true)->first();
        }

        $featuredId = $featuredArticle ? $featuredArticle->id : 0;

        $articles = $query->where('id', '!=', $featuredId)
            ->orderBy('display_order', 'asc')
            ->paginate(6)
            ->withQueryString();

        return view('journal.index', compact(
            'articles',
            'categories',
            'selectedCategory',
            'featuredArticle'
        ));
    }

    /**
     * Single article view (Matching 04-article-social.png)
     */
    public function show(string $slug)
    {
        $article = Article::where('slug', $slug)
            ->where('is_published', true)
            ->with('category')
            ->first();

        if (!$article && in_array($slug, ['small-rituals-for-lasting-beauty', 'jewellery-care-guide', 'care-guide'], true)) {
            $article = new Article([
                'title' => 'Small rituals for lasting beauty.',
                'slug' => 'small-rituals-for-lasting-beauty',
                'subtitle' => 'Simple ways to care for the pieces that hold meaning.',
                'type_badge' => 'GUIDE',
                'read_time' => '4 min read',
                'featured_image' => file_exists(public_path('images/blog/single-care-guide-hero.png')) ? 'images/blog/single-care-guide-hero.png' : 'images/blog/home-guide-gemstones.png',
                'content' => '<h3>A little care, every day</h3><p>Your jewellery stays beautiful for longer with simple, mindful habits. Keep your pieces away from perfumes, lotions, and harsh cleaners, as the chemicals can dull their natural shine and affect the finish over time. It\'s a small step, but it makes a lasting difference.</p><h3>Give every piece its own space</h3><p>Store each piece separately, ideally in a soft pouch or a lined jewellery box. This helps prevent scratches, tangling, and unnecessary wear, especially for delicate designs and gemstone pieces. A little organisation keeps your jewellery looking its best and ready to wear.</p><h3>Care begins with knowing your materials</h3><p>Different materials, such as gold, silver, and natural gemstones, can have different care needs. When in doubt, ask our concierge about the specific material and the best way to care for it. Knowing what your piece is made of helps you choose the right routine, so it stays beautiful and meaningful for years to come.</p>',
                'is_published' => true,
                'published_at' => now(),
            ]);
            $article->id = 0;
        }

        if (!$article) {
            abort(404);
        }

        // 3 Related stories for 04-article-social.png
        $relatedArticles = Article::where('is_published', true)
            ->where('id', '!=', $article->id)
            ->take(3)
            ->get();

        // Social media links for dark community section
        $socialLinks = SocialLink::where('is_active', true)->orderBy('display_order')->take(3)->get();

        return view('journal.show', compact('article', 'relatedArticles', 'socialLinks'));
    }
}
