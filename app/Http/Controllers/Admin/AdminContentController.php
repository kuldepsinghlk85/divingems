<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSlide;
use App\Models\SocialLink;
use App\Models\MediaItem;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AdminContentController extends Controller
{
    /**
     * Homepage Slider
     */
    public function slider()
    {
        $slides = HomepageSlide::orderBy('display_order')->get();
        return view('admin.content.slider', compact('slides'));
    }

    public function updateSlider(Request $request)
    {
        $request->validate([
            'slides' => 'required|array',
            'slides.*.id' => 'required|exists:homepage_slides,id',
            'slides.*.title' => 'required|string|max:200',
            'slides.*.subtitle' => 'nullable|string|max:200',
            'slides.*.button_text' => 'required|string|max:100',
            'slides.*.button_link' => 'required|string|max:200',
        ]);

        foreach ($request->slides as $sData) {
            $slide = HomepageSlide::find($sData['id']);
            if ($slide) {
                $slide->update([
                    'title' => $sData['title'],
                    'subtitle' => $sData['subtitle'] ?? null,
                    'button_text' => $sData['button_text'],
                    'button_link' => $sData['button_link'],
                    'is_active' => isset($sData['is_active']),
                ]);
            }
        }

        ActivityLog::log('Updated homepage slides', 'HomepageSlide');

        return back()->with('success', 'Homepage slider updated successfully.');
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
