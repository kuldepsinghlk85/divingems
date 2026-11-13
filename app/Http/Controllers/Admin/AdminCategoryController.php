<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::withCount('products')->orderBy('display_order');

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('name_hindi', 'like', "%{$term}%")
                  ->orWhere('slug', 'like', "%{$term}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'visible') {
                $query->where('is_active', true);
            } elseif ($request->status === 'hidden') {
                $query->where('is_active', false);
            }
        }

        $categories = $query->get();

        $allCategories = Category::all();
        $totalCategories = $allCategories->count();
        $visibleCategories = $allCategories->where('is_active', true)->count();
        $hiddenCategories = $allCategories->where('is_active', false)->count();
        $totalActiveProducts = Product::where('is_active', true)->count();

        return view('admin.categories.index', compact(
            'categories',
            'totalCategories',
            'visibleCategories',
            'hiddenCategories',
            'totalActiveProducts'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'name_hindi' => 'nullable|string|max:150',
            'slug' => 'nullable|string|max:150',
            'description' => 'nullable|string|max:1000',
            'icon' => 'nullable|string|max:50',
            'image_path' => 'nullable|string|max:255',
        ]);

        $slug = !empty($request->slug) ? Str::slug($request->slug) : Str::slug($request->name);

        // Ensure unique slug
        $baseSlug = $slug;
        $counter = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $imagePath = $request->image_path ?: 'images/categories/natural-gemstones.png';
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
            $file->move(public_path('images/categories'), $filename);
            $imagePath = 'images/categories/' . $filename;
        }

        $maxOrder = Category::max('display_order') ?? 0;

        $category = Category::create([
            'name' => $request->name,
            'name_hindi' => $request->name_hindi,
            'slug' => $slug,
            'description' => $request->description,
            'icon' => $request->icon ?: 'sparkles',
            'image' => $imagePath,
            'is_featured_home' => $request->boolean('is_featured_home', true),
            'is_active' => true,
            'display_order' => $maxOrder + 1,
        ]);

        ActivityLog::log("Created category: {$category->name}", 'Category', $category->id);

        return redirect()->route('admin.categories.index')->with('success', 'New category created successfully.');
    }

    public function update(Request $request, int $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:150',
            'name_hindi' => 'nullable|string|max:150',
            'slug' => 'nullable|string|max:150',
            'description' => 'nullable|string|max:1000',
            'icon' => 'nullable|string|max:50',
            'image_path' => 'nullable|string|max:255',
        ]);

        $data = [
            'name' => $request->name,
            'name_hindi' => $request->name_hindi,
            'description' => $request->description,
            'icon' => $request->icon ?: $category->icon,
            'is_featured_home' => $request->boolean('is_featured_home', $category->is_featured_home),
        ];

        if (!empty($request->slug) && $request->slug !== $category->slug) {
            $data['slug'] = Str::slug($request->slug);
        }

        if ($request->filled('image_path')) {
            $data['image'] = $request->image_path;
        } elseif ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
            $file->move(public_path('images/categories'), $filename);
            $data['image'] = 'images/categories/' . $filename;
        }

        $category->update($data);

        ActivityLog::log("Updated category: {$category->name}", 'Category', $category->id);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function toggleVisibility(Request $request, int $id)
    {
        $category = Category::findOrFail($id);
        $category->is_active = !$category->is_active;
        $category->save();

        ActivityLog::log("Toggled category visibility: {$category->name} -> " . ($category->is_active ? 'Visible' : 'Hidden'), 'Category', $category->id);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'is_active' => $category->is_active,
                'message' => 'Visibility updated.'
            ]);
        }

        return back()->with('success', "Category '{$category->name}' is now " . ($category->is_active ? 'Visible' : 'Hidden'));
    }

    public function destroy(int $id)
    {
        $category = Category::findOrFail($id);
        $name = $category->name;
        $category->delete();

        ActivityLog::log("Deleted category: {$name}", 'Category', $id);

        return redirect()->route('admin.categories.index')->with('success', "Category '{$name}' deleted successfully.");
    }
}
