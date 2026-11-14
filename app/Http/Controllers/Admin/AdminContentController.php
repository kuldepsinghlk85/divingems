<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSlide;
use App\Models\SocialLink;
use App\Models\MediaItem;
use App\Models\ActivityLog;
use App\Models\StoreSetting;
use Illuminate\Http\Request;

class AdminContentController extends Controller
{
    /**
     * Homepage Slider
     */
    public function slider()
    {
        $slides = HomepageSlide::orderBy('display_order')->get();
        $settings = [
            'autoplay' => StoreSetting::get('slider_autoplay', '1'),
            'interval' => StoreSetting::get('slider_interval', '5000'),
            'transition' => StoreSetting::get('slider_transition', 'fade'),
            'show_arrows' => StoreSetting::get('slider_show_arrows', '1'),
            'show_dots' => StoreSetting::get('slider_show_dots', '1'),
        ];
        return view('admin.content.slider', compact('slides', 'settings'));
    }

    public function updateSliderSettings(Request $request)
    {
        $validated = $request->validate([
            'slider_interval' => 'required|numeric|min:1000|max:30000',
            'slider_transition' => 'required|string|in:fade,slide',
        ]);

        StoreSetting::set('slider_autoplay', $request->has('slider_autoplay') ? '1' : '0', 'slider');
        StoreSetting::set('slider_interval', (string)$validated['slider_interval'], 'slider');
        StoreSetting::set('slider_transition', $validated['slider_transition'], 'slider');
        StoreSetting::set('slider_show_arrows', $request->has('slider_show_arrows') ? '1' : '0', 'slider');
        StoreSetting::set('slider_show_dots', $request->has('slider_show_dots') ? '1' : '0', 'slider');

        ActivityLog::log('Updated homepage slider configuration settings', 'HomepageSlide');

        return back()->with('success', 'Slider carousel settings updated successfully.');
    }

    public function updateSlider(Request $request)
    {
        $request->validate([
            'slides' => 'required|array',
            'slides.*.id' => 'required|exists:homepage_slides,id',
            'slides.*.title' => 'required|string|max:255',
            'slides.*.title_hindi' => 'nullable|string|max:255',
            'slides.*.subtitle' => 'nullable|string|max:255',
            'slides.*.description' => 'nullable|string|max:1000',
            'slides.*.button_text' => 'required|string|max:100',
            'slides.*.button_link' => 'required|string|max:255',
            'slides.*.background_image' => 'nullable|string|max:255',
            'slides.*.display_order' => 'nullable|numeric',
            'slides.*.image' => 'nullable|image|max:10240',
        ]);

        foreach ($request->slides as $index => $sData) {
            $slide = HomepageSlide::find($sData['id']);
            if ($slide) {
                $bgImage = $sData['background_image'] ?? $slide->background_image;

                if ($request->hasFile("slides.{$index}.image")) {
                    $file = $request->file("slides.{$index}.image");
                    $filename = 'hero-slide-' . time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('images/hero'), $filename);
                    $bgImage = 'images/hero/' . $filename;

                    MediaItem::create([
                        'file_name' => $filename,
                        'file_path' => $bgImage,
                        'file_type' => 'image',
                        'file_size' => filesize(public_path($bgImage)),
                        'alt_text' => $sData['title'] . ' Hero Banner',
                    ]);
                }

                $slide->update([
                    'title' => $sData['title'],
                    'title_hindi' => $sData['title_hindi'] ?? null,
                    'subtitle' => $sData['subtitle'] ?? null,
                    'description' => $sData['description'] ?? null,
                    'button_text' => $sData['button_text'],
                    'button_link' => $sData['button_link'],
                    'background_image' => $bgImage,
                    'display_order' => $sData['display_order'] ?? $slide->display_order,
                    'is_active' => isset($sData['is_active']),
                ]);
            }
        }

        ActivityLog::log('Updated homepage hero slides', 'HomepageSlide');

        return back()->with('success', 'Homepage slider updated successfully.');
    }

    public function storeSlide(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_hindi' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'button_text' => 'required|string|max:100',
            'button_link' => 'required|string|max:255',
            'background_image' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:10240',
        ]);

        $bgImage = $validated['background_image'] ?? 'images/hero/scorpio-hero.png';

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'hero-slide-' . time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/hero'), $filename);
            $bgImage = 'images/hero/' . $filename;
        }

        $validated['background_image'] = $bgImage;
        $validated['is_active'] = true;
        $validated['display_order'] = (HomepageSlide::max('display_order') ?? 0) + 1;

        HomepageSlide::create($validated);

        ActivityLog::log('Created new hero slide: ' . $validated['title'], 'HomepageSlide');

        return back()->with('success', 'New hero slide added successfully.');
    }

    public function destroySlide($id)
    {
        $slide = HomepageSlide::findOrFail($id);
        $title = $slide->title;
        $slide->delete();

        ActivityLog::log('Deleted hero slide: ' . $title, 'HomepageSlide');

        return back()->with('success', "Hero slide '{$title}' removed.");
    }

    /**
     * Social Media Hub
     */
    public function social()
    {
        $links = SocialLink::orderBy('display_order')->get();
        return view('admin.content.social', compact('links'));
    }

    public function updateSocial(Request $request)
    {
        $request->validate([
            'links' => 'required|array',
            'links.*.id' => 'required|exists:social_links,id',
            'links.*.title' => 'required|string|max:100',
            'links.*.description' => 'nullable|string|max:255',
            'links.*.button_text' => 'required|string|max:100',
            'links.*.url' => 'nullable|url|max:255',
        ]);

        foreach ($request->links as $lData) {
            $link = SocialLink::find($lData['id']);
            if ($link) {
                $link->update([
                    'title' => $lData['title'],
                    'description' => $lData['description'] ?? null,
                    'button_text' => $lData['button_text'],
                    'url' => $lData['url'] ?? null,
                    'is_active' => isset($lData['is_active']),
                ]);
            }
        }

        ActivityLog::log('Updated social media connections', 'SocialLink');

        return back()->with('success', 'Social media hub updated.');
    }

    /**
     * Media Library
     */
    public function media()
    {
        $media = MediaItem::orderBy('id', 'desc')->paginate(20);
        return view('admin.content.media', compact('media'));
    }

    public function mediaJson(Request $request)
    {
        $query = MediaItem::orderBy('id', 'desc');

        if ($request->search) {
            $term = $request->search;
            $query->where(function($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('file_name', 'like', "%{$term}%")
                  ->orWhere('file_path', 'like', "%{$term}%");
            });
        }

        $media = $query->paginate(30);

        return response()->json([
            'success' => true,
            'data' => $media->map(function ($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'file_name' => $item->file_name,
                    'url' => asset($item->file_path),
                    'relative_path' => $item->file_path,
                ];
            }),
            'current_page' => $media->currentPage(),
            'last_page' => $media->lastPage(),
            'total' => $media->total(),
        ]);
    }

    public function uploadMedia(Request $request)
    {
        $request->validate([
            'file' => 'required|file|image|max:10240', // max 10MB
            'alt_text' => 'nullable|string|max:200',
        ]);

        $file = $request->file('file');
        $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
        
        $destDir = public_path('images/uploads');
        if (!file_exists($destDir)) {
            mkdir($destDir, 0755, true);
        }
        
        $file->move($destDir, $filename);

        $media = MediaItem::create([
            'file_name' => $file->getClientOriginalName(),
            'file_path' => 'images/uploads/' . $filename,
            'file_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'alt_text' => $request->alt_text ?: $file->getClientOriginalName(),
            'title' => ucwords(str_replace(['-', '_'], ' ', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))),
        ]);

        ActivityLog::log('Uploaded media: ' . $media->file_name, 'MediaItem', $media->id);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'media' => [
                    'id' => $media->id,
                    'title' => $media->title,
                    'file_name' => $media->file_name,
                    'url' => asset($media->file_path),
                    'relative_path' => $media->file_path,
                ],
                'message' => 'Media uploaded successfully.'
            ]);
        }

        return back()->with('success', 'Media uploaded successfully.');
    }
}
