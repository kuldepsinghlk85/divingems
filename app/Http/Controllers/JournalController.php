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
            ->firstOrFail();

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
