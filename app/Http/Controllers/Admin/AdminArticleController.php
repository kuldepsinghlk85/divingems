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
        $categories = $this->getArticleCategories();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('admin.articles.create', compact('categories', 'products'));
    }

    /**
     * Load article categories, seeding default categories if the table is empty.
     */
    protected function getArticleCategories()
    {
        if (ArticleCategory::count() === 0) {
            foreach ([
                ['name' => 'Gemstone Wisdom', 'slug' => 'gemstone-wisdom'],
                ['name' => 'Zodiac & Astrology', 'slug' => 'zodiac-astrology'],
                ['name' => 'Sacred Rituals', 'slug' => 'sacred-rituals'],
                ['name' => 'Crystal Care Guide', 'slug' => 'crystal-care-guide'],
                ['name' => 'Rudraksha & Malas', 'slug' => 'rudraksha-malas'],
                ['name' => 'Vastu & Energy', 'slug' => 'vastu-energy'],
            ] as $cat) {
                ArticleCategory::firstOrCreate(['slug' => $cat['slug']], $cat);
            }
        }

        return ArticleCategory::orderBy('name')->get();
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

        $destDir = public_path('images/uploads');
        if (!file_exists($destDir)) {
            mkdir($destDir, 0755, true);
        }

        // Direct Cover Photo Upload takes priority over hidden default preset
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
            $file->move($destDir, $filename);
            $data['featured_image'] = 'images/uploads/' . $filename;
        } elseif ($request->filled('featured_image_path')) {
            $data['featured_image'] = $request->featured_image_path;
        }

        // Dedicated Inset Photos (2-3 Photos within Article)
        $galleryImages = [];
        for ($i = 1; $i <= 3; $i++) {
            $caption = $request->input("inset_caption_{$i}");
            if ($request->hasFile("inset_photo_{$i}")) {
                $f = $request->file("inset_photo_{$i}");
                $fn = time() . "_inset{$i}_" . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $f->getClientOriginalName());
                $f->move($destDir, $fn);
                $galleryImages[] = [
                    'url' => 'images/uploads/' . $fn,
                    'caption' => $caption ?: "Article Illustration {$i}",
                    'index' => $i
                ];
            } elseif ($request->filled("inset_photo_path_{$i}")) {
                $galleryImages[] = [
                    'url' => $request->input("inset_photo_path_{$i}"),
                    'caption' => $caption ?: "Article Illustration {$i}",
                    'index' => $i
                ];
            }
        }

        // Extra metadata (Recommended Products, Video, Social Links, Inset Photos)
        $inThisStory = [
            'video_url' => $request->video_url ?? null,
            'social_links' => [
                'whatsapp' => $request->social_whatsapp ?? null,
                'facebook' => $request->social_facebook ?? null,
                'twitter' => $request->social_twitter ?? null,
                'instagram' => $request->social_instagram ?? null,
                'linkedin' => $request->social_linkedin ?? null,
            ],
            'recommended_products' => $request->input('recommended_products', []),
            'gallery_images' => $galleryImages,
        ];
        $data['in_this_story'] = $inThisStory;

        $article = Article::create($data);

        ActivityLog::log("Created article: {$article->title}", 'Article', $article->id);

        return redirect()->route('admin.articles.index')->with('success', 'Article created successfully.');
    }

    public function edit(int $id)
    {
        $article = Article::findOrFail($id);
        $categories = $this->getArticleCategories();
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

        $destDir = public_path('images/uploads');
        if (!file_exists($destDir)) {
            mkdir($destDir, 0755, true);
        }

        // Direct Cover Photo Upload takes priority
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
            $file->move($destDir, $filename);
            $data['featured_image'] = 'images/uploads/' . $filename;
        } elseif ($request->filled('featured_image_path')) {
            $data['featured_image'] = $request->featured_image_path;
        }

        $inThisStory = $article->in_this_story ?: [];
        $galleryImages = $inThisStory['gallery_images'] ?? [];

        // Check for newly uploaded or updated inset photos 1, 2, 3
        for ($i = 1; $i <= 3; $i++) {
            $caption = $request->input("inset_caption_{$i}");
            if ($request->hasFile("inset_photo_{$i}")) {
                $f = $request->file("inset_photo_{$i}");
                $fn = time() . "_inset{$i}_" . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $f->getClientOriginalName());
                $f->move($destDir, $fn);
                $galleryImages[$i - 1] = [
                    'url' => 'images/uploads/' . $fn,
                    'caption' => $caption ?: "Article Illustration {$i}",
                    'index' => $i
                ];
            } elseif ($request->filled("inset_photo_path_{$i}")) {
                $galleryImages[$i - 1] = [
                    'url' => $request->input("inset_photo_path_{$i}"),
                    'caption' => $caption ?: "Article Illustration {$i}",
                    'index' => $i
                ];
            } elseif (!empty($caption) && isset($galleryImages[$i - 1])) {
                $galleryImages[$i - 1]['caption'] = $caption;
            }
        }
        $inThisStory['gallery_images'] = array_values(array_filter($galleryImages));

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
