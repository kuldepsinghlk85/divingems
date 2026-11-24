<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Product;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with('category');

        if ($request->filled('status')) {
            $query->where('is_published', $request->status === 'published');
        }

        $articles = $query->orderBy('display_order', 'asc')->paginate(15);

        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        $categories = ArticleCategory::all();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('admin.articles.create', compact('categories', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:500',
            'slug' => 'nullable|string|max:255',
            'category_id' => 'required|exists:article_categories,id',
            'subtitle' => 'nullable|string|max:5000',
            'type_badge' => 'nullable|string|max:50',
            'read_time' => 'nullable|string|max:30',
            'content' => 'required|string',
            'is_published' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'featured_image_path' => 'nullable|string|max:1000',
            'video_url' => 'nullable|string|max:1000',
        ]);

        $data['slug'] = !empty($request->slug) ? Str::slug($request->slug) : Str::slug($data['title']);
        $data['type_badge'] = $data['type_badge'] ?? 'JOURNAL';
        $data['read_time'] = $data['read_time'] ?? '5 min read';
        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');
        if ($data['is_published']) {
            $data['published_at'] = now();
        }

        // Image from Media Picker or direct upload
        if ($request->filled('featured_image_path')) {
            $data['featured_image'] = $request->featured_image_path;
        } elseif ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/uploads'), $filename);
            $data['featured_image'] = 'images/uploads/' . $filename;
        }

        // Extra metadata (Recommended Products, Video, Social Links)
        $inThisStory = [
            'video_url' => $request->video_url ?? null,
            'social_links' => [
                'whatsapp' => $request->social_whatsapp ?? null,
                'facebook' => $request->social_facebook ?? null,
                'twitter' => $request->social_twitter ?? null,
                'instagram' => $request->social_instagram ?? null,
                'linkedin' => $request->social_linkedin ?? null,
            ],
            'recommended_products' => $request->input('recommended_products', [])
        ];
        $data['in_this_story'] = $inThisStory;

        $article = Article::create($data);

        ActivityLog::log("Created article: {$article->title}", 'Article', $article->id);

        return redirect()->route('admin.articles.index')->with('success', 'Article created successfully.');
    }

    public function edit(int $id)
    {
        $article = Article::findOrFail($id);
        $categories = ArticleCategory::all();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('admin.articles.edit', compact('article', 'categories', 'products'));
    }

    public function update(Request $request, int $id)
    {
        $article = Article::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:500',
            'slug' => 'nullable|string|max:255',
            'category_id' => 'required|exists:article_categories,id',
            'subtitle' => 'nullable|string|max:5000',
            'type_badge' => 'nullable|string|max:50',
            'read_time' => 'nullable|string|max:30',
            'content' => 'required|string',
            'featured_image_path' => 'nullable|string|max:1000',
            'video_url' => 'nullable|string|max:1000',
        ]);

        $data['slug'] = !empty($request->slug) ? Str::slug($request->slug) : ($article->slug ?: Str::slug($data['title']));
        $data['type_badge'] = $data['type_badge'] ?? ($article->type_badge ?? 'JOURNAL');
        $data['read_time'] = $data['read_time'] ?? ($article->read_time ?? '5 min read');
        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->filled('featured_image_path')) {
            $data['featured_image'] = $request->featured_image_path;
        } elseif ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/uploads'), $filename);
            $data['featured_image'] = 'images/uploads/' . $filename;
        }

        $inThisStory = $article->in_this_story ?: [];
        $inThisStory['video_url'] = $request->video_url ?? null;
        $inThisStory['social_links'] = [
            'whatsapp' => $request->social_whatsapp ?? null,
            'facebook' => $request->social_facebook ?? null,
            'twitter' => $request->social_twitter ?? null,
            'instagram' => $request->social_instagram ?? null,
            'linkedin' => $request->social_linkedin ?? null,
        ];
        $inThisStory['recommended_products'] = $request->input('recommended_products', []);
        $data['in_this_story'] = $inThisStory;

        $article->update($data);

        ActivityLog::log("Updated article: {$article->title}", 'Article', $article->id);

        return redirect()->route('admin.articles.index')->with('success', 'Article updated.');
    }

    public function destroy(int $id)
    {
        $article = Article::findOrFail($id);
        $title = $article->title;
        $article->delete();

        ActivityLog::log("Deleted article: {$title}", 'Article', $id);

        return redirect()->route('admin.articles.index')->with('success', 'Article deleted.');
    }
}
