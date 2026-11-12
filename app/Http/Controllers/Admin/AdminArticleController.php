<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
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
        return view('admin.articles.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:article_categories,id',
            'subtitle' => 'nullable|string|max:255',
            'type_badge' => 'required|string|max:50',
            'read_time' => 'required|string|max:30',
            'content' => 'required|string',
            'is_published' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
        ]);

        $data['slug'] = Str::slug($data['title']);
        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');
        if ($data['is_published']) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/uploads'), $filename);
            $data['featured_image'] = 'images/uploads/' . $filename;
        }

        $article = Article::create($data);

        ActivityLog::log("Created article: {$article->title}", 'Article', $article->id);

        return redirect()->route('admin.articles.index')->with('success', 'Article created successfully.');
    }

    public function edit(int $id)
    {
        $article = Article::findOrFail($id);
        $categories = ArticleCategory::all();
        return view('admin.articles.edit', compact('article', 'categories'));
    }

    public function update(Request $request, int $id)
    {
        $article = Article::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:article_categories,id',
            'subtitle' => 'nullable|string|max:255',
            'type_badge' => 'required|string|max:50',
            'read_time' => 'required|string|max:30',
            'content' => 'required|string',
        ]);

        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/uploads'), $filename);
            $data['featured_image'] = 'images/uploads/' . $filename;
        }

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
