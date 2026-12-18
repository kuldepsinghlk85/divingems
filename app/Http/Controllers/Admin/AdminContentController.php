<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSlide;
use App\Models\SocialLink;
use App\Models\MediaItem;
use App\Models\ActivityLog;
use App\Models\StoreSetting;
use App\Models\HomepageSection;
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
        $linksByPlatform = $links->keyBy(fn($item) => strtolower($item->platform));

        $platformsMeta = [
            'instagram' => ['label' => 'Instagram', 'icon' => '📸', 'placeholder' => 'https://instagram.com/divingems', 'default' => $linksByPlatform['instagram']->url ?? 'https://instagram.com/divingems'],
            'facebook' => ['label' => 'Facebook', 'icon' => '📘', 'placeholder' => 'https://facebook.com/divingems', 'default' => $linksByPlatform['facebook']->url ?? 'https://facebook.com/divingems'],
            'youtube' => ['label' => 'YouTube', 'icon' => '▶', 'placeholder' => 'https://youtube.com/@divingems', 'default' => $linksByPlatform['youtube']->url ?? 'https://youtube.com/@divingems'],
            'twitter' => ['label' => 'X (Twitter)', 'icon' => '𝕏', 'placeholder' => 'https://x.com/divingems', 'default' => 'https://x.com/divingems'],
            'whatsapp' => ['label' => 'WhatsApp Business', 'icon' => '💬', 'placeholder' => 'https://wa.me/919598069505', 'default' => 'https://wa.me/919598069505'],
        ];

        $profiles = [];
        foreach ($platformsMeta as $key => $meta) {
            $url = (string) \App\Models\StoreSetting::get("social_profile_{$key}_url", $meta['default']);
            $hasLink = trim($url) !== '';
            $profiles[$key] = [
                'key' => $key,
                'label' => $meta['label'],
                'icon' => $meta['icon'],
                'placeholder' => $meta['placeholder'],
                'url' => $url,
                'connected' => $hasLink,
                'allow_post' => (bool) \App\Models\StoreSetting::get("social_profile_{$key}_allow_post", $hasLink ? 1 : 0),
                'show_storefront' => (bool) \App\Models\StoreSetting::get("social_profile_{$key}_active", 1),
            ];
        }

        $rawHistory = \App\Models\StoreSetting::get('social_post_history', '[]');
        $postHistory = json_decode((string) $rawHistory, true);
        if (!is_array($postHistory)) {
            $postHistory = [];
        }

        return view('admin.content.social', compact('links', 'profiles', 'postHistory'));
    }

    public function updateSocialProfiles(Request $request)
    {
        $allowedKeys = ['instagram', 'facebook', 'youtube', 'twitter', 'whatsapp'];
        $input = $request->input('profiles', []);

        foreach ($allowedKeys as $key) {
            $row = $input[$key] ?? [];
            $rawUrl = trim((string) ($row['url'] ?? ''));

            if ($key === 'whatsapp' && $rawUrl !== '' && !str_starts_with($rawUrl, 'http')) {
                $digits = preg_replace('/[^0-9]/', '', $rawUrl);
                if ($digits !== '') {
                    $rawUrl = 'https://wa.me/' . $digits;
                }
            } elseif ($rawUrl !== '' && !preg_match('/^https?:\/\//i', $rawUrl)) {
                $rawUrl = 'https://' . $rawUrl;
            }

            $isConnected = $rawUrl !== '';
            $allowPost = $isConnected && !empty($row['allow_post']);
            $showStorefront = !empty($row['show_storefront']);

            \App\Models\StoreSetting::set("social_profile_{$key}_url", $rawUrl);
            \App\Models\StoreSetting::set("social_profile_{$key}_allow_post", $allowPost ? '1' : '0');
            \App\Models\StoreSetting::set("social_profile_{$key}_active", $showStorefront ? '1' : '0');

            // Keep matching SocialLink card in sync for Instagram, YouTube, Facebook
            $socialLink = SocialLink::whereRaw('LOWER(platform) = ?', [$key])->first();
            if ($socialLink) {
                $socialLink->update([
                    'url' => $rawUrl !== '' ? $rawUrl : null,
                    'is_active' => $showStorefront,
                ]);
            }
        }

        ActivityLog::log('Updated social media profile links & 1-click post permissions', 'StoreSetting');

        return back()->with('success', 'Social media links & 1-click post permissions updated successfully!')->with('active_social_tab', 'profile_links');
    }

    public function logSocialPost(Request $request)
    {
        $data = $request->validate([
            'platform' => 'required|string|max:40',
            'title' => 'required|string|max:200',
            'target_url' => 'nullable|string|max:500',
        ]);

        $rawHistory = \App\Models\StoreSetting::get('social_post_history', '[]');
        $history = json_decode((string) $rawHistory, true);
        if (!is_array($history)) {
            $history = [];
        }

        array_unshift($history, [
            'platform' => $data['platform'],
            'title' => $data['title'],
            'target_url' => $data['target_url'] ?? '',
            'dispatched_at' => now()->format('d M Y, h:i A'),
        ]);

        $history = array_slice($history, 0, 20);
        \App\Models\StoreSetting::set('social_post_history', json_encode($history));

        ActivityLog::log('1-Click Social Post dispatched to ' . $data['platform'], 'SocialLink');

        return response()->json(['success' => true, 'count' => count($history)]);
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
        $uploadedFiles = [];
        if ($request->hasFile('files')) {
            $uploadedFiles = $request->file('files');
        } elseif ($request->hasFile('file')) {
            $uploadedFiles = [$request->file('file')];
        }

        if (empty($uploadedFiles)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'No image file uploaded.'], 422);
            }
            return back()->with('error', 'No image file uploaded.');
        }

        $destDir = public_path('images/uploads');
        if (!file_exists($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $results = [];
        foreach ($uploadedFiles as $file) {
            if (!$file->isValid()) continue;
            $origName = $file->getClientOriginalName();
            $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $origName);
            $mime = $file->getClientMimeType() ?: 'image/jpeg';
            $file->move($destDir, $filename);

            $media = MediaItem::create([
                'file_name' => $origName,
                'file_path' => 'images/uploads/' . $filename,
                'file_type' => $mime,
                'file_size' => @filesize($destDir . '/' . $filename) ?: 0,
                'alt_text' => $request->alt_text ?: $origName,
                'title' => ucwords(str_replace(['-', '_'], ' ', pathinfo($origName, PATHINFO_FILENAME))),
            ]);

            $results[] = [
                'id' => $media->id,
                'title' => $media->title,
                'file_name' => $media->file_name,
                'url' => asset($media->file_path),
                'relative_path' => $media->file_path,
            ];

            ActivityLog::log('Uploaded media: ' . $media->file_name, 'MediaItem', $media->id);
        }

        if (empty($results)) {
            return response()->json(['success' => false, 'message' => 'Failed to upload image(s).'], 500);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'media' => $results[0],
                'items' => $results,
                'count' => count($results),
                'message' => count($results) . ' image(s) uploaded successfully.'
            ]);
        }

        return back()->with('success', count($results) . ' image(s) uploaded successfully.');
    }

    /**
     * Trust & Proof Banners Manager
     */
    public function trustBanners()
    {
        $section = HomepageSection::firstOrCreate(
            ['type' => 'trust_strip'],
            [
                'section_key' => 'trust_strip',
                'title' => 'The DIVINGEMS Promise',
                'subtitle' => 'Pure integrity in every gem, crystal and sacred design',
                'badge_text' => '100% VERIFIED AUTHENTICITY',
                'columns' => 4,
                'is_visible' => true,
                'display_order' => 8,
                'content_data' => [
                    'badges' => [
                        [
                            'icon' => '💎',
                            'title' => '100% Certified Natural',
                            'title_hindi' => '100% प्रमाणित प्राकृतिक',
                            'desc' => 'Cambay Gem Lab tested & verified',
                            'desc_hindi' => 'कैम्बे जेम लैब द्वारा परीक्षित एवं प्रमाणित'
                        ],
                        [
                            'icon' => '✨',
                            'title' => 'Energized by Experts',
                            'title_hindi' => 'वैदिक प्राण प्रतिष्ठित',
                            'desc' => 'Vedic mantra cleansed before dispatch',
                            'desc_hindi' => 'पवित्र गंगाजल व वैदिक मंत्रों से अभिमंत्रित'
                        ],
                        [
                            'icon' => '📦',
                            'title' => 'Free Express Delivery',
                            'title_hindi' => 'सुरक्षित एवं निःशुल्क डिलीवरी',
                            'desc' => 'Insured courier across India on ₹2000+',
                            'desc_hindi' => 'पूरे भारत में बीमायुक्त सुरक्षित कूरियर'
                        ],
                        [
                            'icon' => '🛡️',
                            'title' => 'Authenticity Guarantee',
                            'title_hindi' => 'आजीवन शुद्धता गारंटी',
                            'desc' => 'Lifetime purity & 7-day hassle-free returns',
                            'desc_hindi' => 'लाइफटाइम शुद्धता और 7-दिवसीय आसान वापसी'
                        ]
                    ]
                ]
            ]
        );

        $settings = [
            'motion_mode' => StoreSetting::get('trust_motion_mode', 'marquee'), // 'marquee' (smooth continuous sliding) or 'grid'
            'ticker_speed' => StoreSetting::get('trust_ticker_speed', '26'),
            'pause_on_hover' => StoreSetting::get('trust_pause_on_hover', '1'),

            // Lab Certificate Proof Banner
            'lab_proof_active' => StoreSetting::get('trust_lab_proof_active', '1'),
            'lab_proof_badge' => StoreSetting::get('trust_lab_proof_badge', 'GOVT REGISTERED GEMOLOGICAL LAB'),
            'lab_proof_title' => StoreSetting::get('trust_lab_proof_title', 'Cambay Gemological Laboratory Seal & Report'),
            'lab_proof_title_hindi' => StoreSetting::get('trust_lab_proof_title_hindi', 'कैम्बे जेमोलॉजिकल लैबोरेटरी सील एवं रिपोर्ट'),
            'lab_proof_desc' => StoreSetting::get('trust_lab_proof_desc', 'Every natural gemstone, crystal bracelet and sacred mala is accompanied by an individual laboratory identification report with QR verification seal.'),
            'lab_proof_image' => StoreSetting::get('trust_lab_proof_image', 'images/products/scorpio-bracelet-card.png'),

            // Vedic Cleansing Ritual Proof
            'vedic_proof_active' => StoreSetting::get('trust_vedic_proof_active', '1'),
            'vedic_proof_badge' => StoreSetting::get('trust_vedic_proof_badge', 'SACRED VEDIC PURIFICATION'),
            'vedic_proof_title' => StoreSetting::get('trust_vedic_proof_title', 'Resting Upon Himalayan Salt & Sandalwood Cleansing'),
            'vedic_proof_title_hindi' => StoreSetting::get('trust_vedic_proof_title_hindi', 'हिमालयन सेंधा नमक व चंदन धूप से शुद्धिकरण'),
            'vedic_proof_desc' => StoreSetting::get('trust_vedic_proof_desc', 'Each sacred design undergoes traditional Panchamrit / Gangajal sanctification and is energized before being dispatch-sealed.'),
            'vedic_proof_image' => StoreSetting::get('trust_vedic_proof_image', 'images/blog/home-peaceful-ritual.png'),

            // Proof Metrics / Statistics
            'stat_patrons' => StoreSetting::get('trust_stat_patrons', '15,000+'),
            'stat_rating' => StoreSetting::get('trust_stat_rating', '4.9/5 ★'),
            'stat_legacy' => StoreSetting::get('trust_stat_legacy', '12+ Years Offline'),
            'stat_certified' => StoreSetting::get('trust_stat_certified', '100% Lab Tested'),
        ];

        return view('admin.content.trust', compact('section', 'settings'));
    }

    public function updateTrustBanners(Request $request)
    {
        $section = HomepageSection::where('type', 'trust_strip')->first();
        if ($section) {
            $section->title = $request->input('section_title', 'The DIVINGEMS Promise');
            $section->subtitle = $request->input('section_subtitle', '');
            $section->badge_text = $request->input('badge_text', '100% VERIFIED AUTHENTICITY');
            $section->is_visible = $request->has('is_visible') ? true : false;

            // Process badges array
            $badges = [];
            if ($request->has('badges') && is_array($request->badges)) {
                foreach ($request->badges as $b) {
                    if (!empty($b['title'])) {
                        $badges[] = [
                            'icon' => $b['icon'] ?? '💎',
                            'title' => $b['title'],
                            'title_hindi' => $b['title_hindi'] ?? '',
                            'desc' => $b['desc'] ?? '',
                            'desc_hindi' => $b['desc_hindi'] ?? '',
                        ];
                    }
                }
            }
            $section->content_data = ['badges' => $badges];
            $section->save();
        }

        // Handle uploaded images if any
        if ($request->hasFile('lab_proof_image_file')) {
            $file = $request->file('lab_proof_image_file');
            if ($file->isValid()) {
                $name = 'lab_proof_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images/uploads'), $name);
                StoreSetting::set('trust_lab_proof_image', 'images/uploads/' . $name, 'trust');
            }
        } elseif ($request->filled('lab_proof_image')) {
            StoreSetting::set('trust_lab_proof_image', $request->input('lab_proof_image'), 'trust');
        }

        if ($request->hasFile('vedic_proof_image_file')) {
            $file = $request->file('vedic_proof_image_file');
            if ($file->isValid()) {
                $name = 'vedic_proof_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images/uploads'), $name);
                StoreSetting::set('trust_vedic_proof_image', 'images/uploads/' . $name, 'trust');
            }
        } elseif ($request->filled('vedic_proof_image')) {
            StoreSetting::set('trust_vedic_proof_image', $request->input('vedic_proof_image'), 'trust');
        }

        // Store settings
        StoreSetting::set('trust_motion_mode', $request->input('motion_mode', 'marquee'), 'trust');
        StoreSetting::set('trust_ticker_speed', $request->input('ticker_speed', '26'), 'trust');
        StoreSetting::set('trust_pause_on_hover', $request->has('pause_on_hover') ? '1' : '0', 'trust');

        StoreSetting::set('trust_lab_proof_active', $request->has('lab_proof_active') ? '1' : '0', 'trust');
        StoreSetting::set('trust_lab_proof_badge', $request->input('lab_proof_badge', 'GOVT REGISTERED GEMOLOGICAL LAB'), 'trust');
        StoreSetting::set('trust_lab_proof_title', $request->input('lab_proof_title', ''), 'trust');
        StoreSetting::set('trust_lab_proof_title_hindi', $request->input('lab_proof_title_hindi', ''), 'trust');
        StoreSetting::set('trust_lab_proof_desc', $request->input('lab_proof_desc', ''), 'trust');

        StoreSetting::set('trust_vedic_proof_active', $request->has('vedic_proof_active') ? '1' : '0', 'trust');
        StoreSetting::set('trust_vedic_proof_badge', $request->input('vedic_proof_badge', 'SACRED VEDIC PURIFICATION'), 'trust');
        StoreSetting::set('trust_vedic_proof_title', $request->input('vedic_proof_title', ''), 'trust');
        StoreSetting::set('trust_vedic_proof_title_hindi', $request->input('vedic_proof_title_hindi', ''), 'trust');
        StoreSetting::set('trust_vedic_proof_desc', $request->input('vedic_proof_desc', ''), 'trust');

        StoreSetting::set('trust_stat_patrons', $request->input('stat_patrons', '15,000+'), 'trust');
        StoreSetting::set('trust_stat_rating', $request->input('stat_rating', '4.9/5 ★'), 'trust');
        StoreSetting::set('trust_stat_legacy', $request->input('stat_legacy', '12+ Years Offline'), 'trust');
        StoreSetting::set('trust_stat_certified', $request->input('stat_certified', '100% Lab Tested'), 'trust');

        ActivityLog::log('Updated Trust & Proof Banners configuration and badges', 'HomepageSection');

        return back()->with('success', 'विश्वास एवं प्रमाण बैनर सफलतापूर्वक अपडेट कर दिए गए हैं (Trust & Proof Banners saved successfully).');
    }

    /**
     * Sacred Vedic Mission, Vision & Values Diamond Showcase Management
     */
    public function mission()
    {
        $settings = [
            'mission_section_active' => StoreSetting::get('mission_section_active', '1'),
            'mission_title' => StoreSetting::get('mission_title', 'Our Mission'),
            'mission_title_hindi' => StoreSetting::get('mission_title_hindi', 'हमारा मिशन एवं संकल्प'),
            'mission_badge' => StoreSetting::get('mission_badge', 'DIVINGEMS PHILOSOPHY'),

            'mission_p1_heading' => StoreSetting::get('mission_p1_heading', 'Missions'),
            'mission_p1_heading_hindi' => StoreSetting::get('mission_p1_heading_hindi', 'हमारा मिशन'),
            'mission_p1_text' => StoreSetting::get('mission_p1_text', '<strong>DIVINGEMS</strong> mission is to show that real change does not come from blind rituals, but from <strong>awareness and intent</strong>. Through genuine remedies and simple guidance, we help people understand the true logic behind ancient practices and use them to bring healing, clarity, and peace into their lives.'),
            'mission_p1_text_hindi' => StoreSetting::get('mission_p1_text_hindi', 'डिवाइनजेम्स का उद्देश्य यह समझाना है कि वास्तविक परिवर्तन अंधविश्वास से नहीं, बल्कि सही समझ और नीयत से आता है। प्राचीन वैदिक पद्धतियों के सही अर्थ और प्रामाणिक उपायों से हम आपके जीवन में सकारात्मकता और शांति लाते हैं।'),

            'mission_p2_heading' => StoreSetting::get('mission_p2_heading', 'Vision'),
            'mission_p2_heading_hindi' => StoreSetting::get('mission_p2_heading_hindi', 'हमारा दृष्टिकोण'),
            'mission_p2_text' => StoreSetting::get('mission_p2_text', 'Our vision is to create a world where <strong>spirituality is seen as a science of energy and consciousness</strong>—free from fear and superstition. A world where remedies are not seen as miracles, but as supportive tools that help people grow, manifest their goals, and find inner peace.'),
            'mission_p2_text_hindi' => StoreSetting::get('mission_p2_text_hindi', 'हमारी दृष्टि एक ऐसी दुनिया की है जहाँ अध्यात्म को भय या अंधविश्वास के रूप में नहीं, बल्कि ऊर्जा और चेतना के विज्ञान के रूप में देखा जाए—जहाँ रत्न और उपाय चमत्कारी अंधविश्वास नहीं, बल्कि आंतरिक शांति और आत्म-विकास के सहायक माध्यम बनें।'),

            'mission_p3_heading' => StoreSetting::get('mission_p3_heading', 'Values'),
            'mission_p3_heading_hindi' => StoreSetting::get('mission_p3_heading_hindi', 'हमारे मूल्य'),
            'mission_p3_text' => StoreSetting::get('mission_p3_text', '<strong>DIVINGEMS</strong> believes that remedies only work when combined with <strong>belief and intent</strong>. We value honesty, compassion, and balance, making spirituality simple and free from fear. For us, every bead, fast, mantra, or gemstone is meaningful only when it awakens strength within and helps people walk their spiritual journey with awareness and confidence.'),
            'mission_p3_text_hindi' => StoreSetting::get('mission_p3_text_hindi', 'हम ईमानदारी, करुणा और पारदर्शिता को सर्वोपरि मानते हैं। हमारे लिए प्रत्येक रुद्राक्ष, रत्न, या यंत्र तभी सार्थक है जब वह आपके भीतर आत्मबल और आत्मविश्वास का संचार करे।'),

            'mission_diamond_1_img' => StoreSetting::get('mission_diamond_1_img', 'images/about/vastu-purusha-mandala.jpg'),
            'mission_diamond_1_badge' => StoreSetting::get('mission_diamond_1_badge', 'VASTU MANDALA'),
            'mission_diamond_1_title' => StoreSetting::get('mission_diamond_1_title', 'Vastu Purusha Mandala & Sacred Geometry'),

            'mission_diamond_2_img' => StoreSetting::get('mission_diamond_2_img', 'images/about/loose-gemstones-crystals.jpg'),
            'mission_diamond_2_badge' => StoreSetting::get('mission_diamond_2_badge', 'NATURAL GEMSTONES'),
            'mission_diamond_2_title' => StoreSetting::get('mission_diamond_2_title', 'Certified Natural Gemstones & Crystals'),

            'mission_diamond_3_img' => StoreSetting::get('mission_diamond_3_img', 'images/about/astrology-zodiac-wheel.jpg'),
            'mission_diamond_3_badge' => StoreSetting::get('mission_diamond_3_badge', 'ZODIAC HARMONY'),
            'mission_diamond_3_title' => StoreSetting::get('mission_diamond_3_title', 'Zodiac Astrology & Planetary Harmonies'),

            'mission_diamond_4_img' => StoreSetting::get('mission_diamond_4_img', 'images/about/numerology-sacred-matrix.jpg'),
            'mission_diamond_4_badge' => StoreSetting::get('mission_diamond_4_badge', 'VEDIC NUMEROLOGY'),
            'mission_diamond_4_title' => StoreSetting::get('mission_diamond_4_title', 'Sacred Vedic Numerology Yantra'),
        ];

        return view('admin.content.mission', compact('settings'));
    }

    public function updateMission(Request $request)
    {
        StoreSetting::set('mission_section_active', $request->has('mission_section_active') ? '1' : '0', 'mission');
        StoreSetting::set('mission_title', $request->input('mission_title', 'Our Mission'), 'mission');
        StoreSetting::set('mission_title_hindi', $request->input('mission_title_hindi', ''), 'mission');
        StoreSetting::set('mission_badge', $request->input('mission_badge', 'DIVINGEMS PHILOSOPHY'), 'mission');

        // Pillar 1
        StoreSetting::set('mission_p1_heading', $request->input('mission_p1_heading', 'Missions'), 'mission');
        StoreSetting::set('mission_p1_heading_hindi', $request->input('mission_p1_heading_hindi', ''), 'mission');
        StoreSetting::set('mission_p1_text', $request->input('mission_p1_text', ''), 'mission');
        StoreSetting::set('mission_p1_text_hindi', $request->input('mission_p1_text_hindi', ''), 'mission');

        // Pillar 2
        StoreSetting::set('mission_p2_heading', $request->input('mission_p2_heading', 'Vision'), 'mission');
        StoreSetting::set('mission_p2_heading_hindi', $request->input('mission_p2_heading_hindi', ''), 'mission');
        StoreSetting::set('mission_p2_text', $request->input('mission_p2_text', ''), 'mission');
        StoreSetting::set('mission_p2_text_hindi', $request->input('mission_p2_text_hindi', ''), 'mission');

        // Pillar 3
        StoreSetting::set('mission_p3_heading', $request->input('mission_p3_heading', 'Values'), 'mission');
        StoreSetting::set('mission_p3_heading_hindi', $request->input('mission_p3_heading_hindi', ''), 'mission');
        StoreSetting::set('mission_p3_text', $request->input('mission_p3_text', ''), 'mission');
        StoreSetting::set('mission_p3_text_hindi', $request->input('mission_p3_text_hindi', ''), 'mission');

        // Diamond tiles 1-4
        for ($i = 1; $i <= 4; $i++) {
            if ($request->hasFile("diamond_{$i}_file")) {
                $file = $request->file("diamond_{$i}_file");
                if ($file->isValid()) {
                    $name = "diamond_showcase_{$i}_" . time() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('images/about'), $name);
                    StoreSetting::set("mission_diamond_{$i}_img", "images/about/{$name}", 'mission');
                }
            } elseif ($request->filled("mission_diamond_{$i}_img")) {
                StoreSetting::set("mission_diamond_{$i}_img", $request->input("mission_diamond_{$i}_img"), 'mission');
            }

            if ($request->filled("mission_diamond_{$i}_badge")) {
                StoreSetting::set("mission_diamond_{$i}_badge", $request->input("mission_diamond_{$i}_badge"), 'mission');
            }
            if ($request->filled("mission_diamond_{$i}_title")) {
                StoreSetting::set("mission_diamond_{$i}_title", $request->input("mission_diamond_{$i}_title"), 'mission');
            }
        }

        ActivityLog::log('Updated Our Mission, Vision & Diamond Showcase content', 'StoreSetting');

        return back()->with('success', 'मिशन एवं विज़न दर्शन (Our Mission & Philosophy) सफलतापूर्वक अपडेट हो गया है।');
    }

    /**
     * Page Header Themes & Banners Manager
     */
    public function headerThemes()
    {
        $settings = [
            'header_theme_global' => StoreSetting::get('header_theme_global', 'sacred_mandala'),
            
            // About Us
            'header_theme_about' => StoreSetting::get('header_theme_about', 'sacred_mandala'),
            'header_custom_img_about' => StoreSetting::get('header_custom_img_about', ''),
            'header_overlay_about' => StoreSetting::get('header_overlay_about', '0.35'),
            'header_badge_about' => StoreSetting::get('header_badge_about', 'OUR HERITAGE & APPROACH'),
            'header_title_about' => StoreSetting::get('header_title_about', 'Meaningful pieces.<br>Thoughtfully chosen.'),
            'header_subtitle_about' => StoreSetting::get('header_subtitle_about', 'Welcome to DIVINGEMS, a destination for crystals, gemstones and spiritual essentials chosen for their beauty, craftsmanship and personal significance.'),
            
            // Contact Us
            'header_theme_contact' => StoreSetting::get('header_theme_contact', 'sacred_mandala'),
            'header_custom_img_contact' => StoreSetting::get('header_custom_img_contact', ''),
            'header_overlay_contact' => StoreSetting::get('header_overlay_contact', '0.35'),
            'header_badge_contact' => StoreSetting::get('header_badge_contact', 'CUSTOMER SUPPORT & CONSULTATIONS'),
            'header_title_contact' => StoreSetting::get('header_title_contact', 'We are here to help.'),
            'header_subtitle_contact' => StoreSetting::get('header_subtitle_contact', 'Whether you have a question about a product, want to know more about materials and sizing, need help with an existing order or wish to enquire about returns, please reach out to us. We aim to reply to all enquiries within 1–2 business days.'),
            
            // Collections & Categories
            'header_collection_banner_active' => StoreSetting::get('header_collection_banner_active', '1'),
            'header_collection_banner_height' => StoreSetting::get('header_collection_banner_height', '260'),
            'header_collection_default_banner' => StoreSetting::get('header_collection_default_banner', 'images/themes/category-default-banner.jpg'),
            'header_banner_gemstones' => StoreSetting::get('header_banner_gemstones', 'images/themes/category-gemstones-banner.jpg'),
            'header_banner_malas' => StoreSetting::get('header_banner_malas', 'images/themes/category-malas-banner.jpg'),
            'header_banner_pyramids' => StoreSetting::get('header_banner_pyramids', 'images/themes/category-pyramids-banner.jpg'),
            
            // Journal & Static
            'header_theme_journal' => StoreSetting::get('header_theme_journal', 'sacred_mandala'),
            'header_theme_static' => StoreSetting::get('header_theme_static', 'sacred_mandala'),
        ];

        return view('admin.content.header_themes', compact('settings'));
    }

    public function updateHeaderThemes(Request $request)
    {
        StoreSetting::set('header_theme_global', $request->input('header_theme_global', 'sacred_mandala'), 'header_themes');

        // About Us
        StoreSetting::set('header_theme_about', $request->input('header_theme_about', 'sacred_mandala'), 'header_themes');
        StoreSetting::set('header_overlay_about', $request->input('header_overlay_about', '0.35'), 'header_themes');
        StoreSetting::set('header_badge_about', $request->input('header_badge_about', ''), 'header_themes');
        StoreSetting::set('header_title_about', $request->input('header_title_about', ''), 'header_themes');
        StoreSetting::set('header_subtitle_about', $request->input('header_subtitle_about', ''), 'header_themes');

        if ($request->hasFile('custom_img_about_file')) {
            $file = $request->file('custom_img_about_file');
            if ($file->isValid()) {
                $name = 'header_about_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images/themes'), $name);
                StoreSetting::set('header_custom_img_about', "images/themes/{$name}", 'header_themes');
            }
        } elseif ($request->filled('header_custom_img_about')) {
            StoreSetting::set('header_custom_img_about', $request->input('header_custom_img_about'), 'header_themes');
        }

        // Contact Us
        StoreSetting::set('header_theme_contact', $request->input('header_theme_contact', 'sacred_mandala'), 'header_themes');
        StoreSetting::set('header_overlay_contact', $request->input('header_overlay_contact', '0.35'), 'header_themes');
        StoreSetting::set('header_badge_contact', $request->input('header_badge_contact', ''), 'header_themes');
        StoreSetting::set('header_title_contact', $request->input('header_title_contact', ''), 'header_themes');
        StoreSetting::set('header_subtitle_contact', $request->input('header_subtitle_contact', ''), 'header_themes');

        if ($request->hasFile('custom_img_contact_file')) {
            $file = $request->file('custom_img_contact_file');
            if ($file->isValid()) {
                $name = 'header_contact_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images/themes'), $name);
                StoreSetting::set('header_custom_img_contact', "images/themes/{$name}", 'header_themes');
            }
        } elseif ($request->filled('header_custom_img_contact')) {
            StoreSetting::set('header_custom_img_contact', $request->input('header_custom_img_contact'), 'header_themes');
        }

        // Collections & Categories
        StoreSetting::set('header_collection_banner_active', $request->has('header_collection_banner_active') ? '1' : '0', 'header_themes');
        StoreSetting::set('header_collection_banner_height', $request->input('header_collection_banner_height', '260'), 'header_themes');

        if ($request->hasFile('collection_default_banner_file')) {
            $file = $request->file('collection_default_banner_file');
            if ($file->isValid()) {
                $name = 'collection_banner_def_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images/themes'), $name);
                StoreSetting::set('header_collection_default_banner', "images/themes/{$name}", 'header_themes');
            }
        } elseif ($request->filled('header_collection_default_banner')) {
            StoreSetting::set('header_collection_default_banner', $request->input('header_collection_default_banner'), 'header_themes');
        }

        // Category specific banner uploads
        if ($request->hasFile('banner_gemstones_file')) {
            $file = $request->file('banner_gemstones_file');
            if ($file->isValid()) {
                $name = 'cat_gemstones_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images/themes'), $name);
                StoreSetting::set('header_banner_gemstones', "images/themes/{$name}", 'header_themes');
            }
        }

        if ($request->hasFile('banner_malas_file')) {
            $file = $request->file('banner_malas_file');
            if ($file->isValid()) {
                $name = 'cat_malas_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images/themes'), $name);
                StoreSetting::set('header_banner_malas', "images/themes/{$name}", 'header_themes');
            }
        }

        if ($request->hasFile('banner_pyramids_file')) {
            $file = $request->file('banner_pyramids_file');
            if ($file->isValid()) {
                $name = 'cat_pyramids_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images/themes'), $name);
                StoreSetting::set('header_banner_pyramids', "images/themes/{$name}", 'header_themes');
            }
        }

        // Journal & Static
        StoreSetting::set('header_theme_journal', $request->input('header_theme_journal', 'sacred_mandala'), 'header_themes');
        StoreSetting::set('header_theme_static', $request->input('header_theme_static', 'sacred_mandala'), 'header_themes');

        ActivityLog::log('Updated Page Header Themes and Banners configuration', 'StoreSetting');

        return back()->with('success', 'पेज हेडर एवं बैनर थीम (Header Themes & Banners) सफलतापूर्वक अपडेट हो गई है।');
    }
}
