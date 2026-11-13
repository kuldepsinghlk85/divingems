@extends('layouts.admin')

@section('title', 'Homepage Slider & Hero Carousel Manager — DIVINGEMS Admin')
@section('breadcrumb', 'Content / Homepage Slider')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Hero Slides & Slider Carousel Manager</h1>
            <p class="admin-page-sub">Configure hero slides, image uploaders, bilingual copy (Hindi/English), call-to-action buttons, and auto-cycle slider settings.</p>
        </div>
        <div class="admin-header-buttons" style="display: flex; gap: 10px;">
            <button type="button" class="btn-admin-white" onclick="toggleNewSlideCard()" style="display: inline-flex; align-items: center; gap: 6px;">
                <span>+</span> Add New Slide
            </button>
            <a href="{{ route('home') }}" target="_blank" class="btn-admin-gold" style="display: inline-flex; align-items: center; gap: 6px;">
                Preview Live Homepage ↗
            </a>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20; display: flex; align-items: center; gap: 10px;">
            <span style="font-weight: bold; font-size: 1.1rem;">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div style="background: #FFEBEE; border-left: 3px solid #C62828; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #B71C1C;">
            <strong style="display: block; margin-bottom: 6px;">Please correct the following errors:</strong>
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 1. SLIDER CAROUSEL CONFIGURATION FACILITY CARD -->
    <div class="slider-config-panel">
        <form action="{{ route('admin.slider.settings') }}" method="POST">
            @csrf
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #FAF7F2; padding-bottom: 10px;">
                <div>
                    <strong style="font-size: 1.05rem; color: #141414; display: flex; align-items: center; gap: 8px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                        Slider Carousel Engine & Playback Controls
                    </strong>
                    <div style="font-size: 12px; color: #78716C;">Control multi-slide behavior, transitions, autoplay timer interval, and navigation indicators.</div>
                </div>
                <button type="submit" class="btn-admin-gold" style="font-size: 12px; padding: 7px 16px;">
                    💾 Save Slider Settings
                </button>
            </div>

            <div class="slider-settings-grid">
                <div>
                    <label class="admin-label">Autoplay Mode</label>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 7px 0;">
                        <input type="checkbox" name="slider_autoplay" value="1" {{ ($settings['autoplay'] ?? '1') == '1' ? 'checked' : '' }}>
                        <span style="font-size: 13px; font-weight: 600; color: #141414;">Auto-Cycle Slides</span>
                    </label>
                </div>

                <div>
                    <label class="admin-label">Slide Transition Delay</label>
                    <select name="slider_interval" class="admin-select" style="font-size: 13px;">
                        <option value="3000" {{ ($settings['interval'] ?? '5000') == '3000' ? 'selected' : '' }}>3 Seconds (Fast)</option>
                        <option value="5000" {{ ($settings['interval'] ?? '5000') == '5000' ? 'selected' : '' }}>5 Seconds (Standard Recommended)</option>
                        <option value="7000" {{ ($settings['interval'] ?? '5000') == '7000' ? 'selected' : '' }}>7 Seconds (Relaxed)</option>
                        <option value="10000" {{ ($settings['interval'] ?? '5000') == '10000' ? 'selected' : '' }}>10 Seconds (Slow)</option>
                    </select>
                </div>

                <div>
                    <label class="admin-label">Animation Style</label>
                    <select name="slider_transition" class="admin-select" style="font-size: 13px;">
                        <option value="fade" {{ ($settings['transition'] ?? 'fade') == 'fade' ? 'selected' : '' }}>Smooth Luxury Crossfade</option>
                        <option value="slide" {{ ($settings['transition'] ?? 'fade') == 'slide' ? 'selected' : '' }}>Horizontal Carousel Slide</option>
                    </select>
                </div>

                <div>
                    <label class="admin-label">Navigation Arrows</label>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 7px 0;">
                        <input type="checkbox" name="slider_show_arrows" value="1" {{ ($settings['show_arrows'] ?? '1') == '1' ? 'checked' : '' }}>
                        <span style="font-size: 13px; font-weight: 600; color: #141414;">Show Prev/Next Arrows</span>
                    </label>
                </div>

                <div>
                    <label class="admin-label">Slide Indicators</label>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 7px 0;">
                        <input type="checkbox" name="slider_show_dots" value="1" {{ ($settings['show_dots'] ?? '1') == '1' ? 'checked' : '' }}>
                        <span style="font-size: 13px; font-weight: 600; color: #141414;">Show Gold Dots (01, 02...)</span>
                    </label>
                </div>
            </div>
        </form>
    </div>

    <!-- 2. INTERACTIVE LIVE CAROUSEL SIMULATOR VIEWPORT -->
    @if($slides->count() > 0)
        <div class="slider-simulator-card">
            <div class="slider-sim-header">
                <div class="slider-sim-title">
                    <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: #16A34A; box-shadow: 0 0 6px #16A34A;"></span>
                    Live Carousel Simulator & Preview
                </div>
                <div style="font-size: 11px; color: #D4AF37; display: flex; align-items: center; gap: 14px;">
                    <span id="simActiveCounter">Slide 1 of {{ $slides->count() }}</span>
                    <button type="button" class="btn-admin-white" style="font-size: 10px; padding: 2px 8px; background: #2A2A2A; color: #FFF; border: 1px solid #444;" onclick="toggleSimAutoPlay(this)">
                        ⏸ Pause Auto-Play
                    </button>
                </div>
            </div>

            <div class="slider-sim-viewport" id="simViewport">
                @foreach($slides as $sIdx => $s)
                    @php
                        $bg = $s->background_image ? asset($s->background_image) : asset('images/hero/scorpio-hero.png');
                    @endphp
                    <div class="slider-sim-slide {{ $sIdx === 0 ? 'active' : '' }}" data-sim-index="{{ $sIdx }}" style="background-image: linear-gradient(to right, #0E0E0E 0%, #0E0E0E 38%, rgba(14, 14, 14, 0.8) 50%, rgba(14, 14, 14, 0.15) 65%, transparent 75%), url('{{ $bg }}');">
                        <div class="slider-sim-content">
                            @if($s->subtitle)
                                <div class="slider-sim-badge">{{ $s->subtitle }}</div>
                            @endif
                            <div class="slider-sim-h1">{{ $s->title }}</div>
                            @if(!empty($s->title_hindi))
                                <div class="slider-sim-hindi">{{ $s->title_hindi }}</div>
                            @endif
                            @if($s->description)
                                <div class="slider-sim-desc">{{ $s->description }}</div>
                            @endif
                            <a href="javascript:void(0)" class="slider-sim-btn">
                                <span>{{ $s->button_text ?: 'EXPLORE' }}</span>
                                <span>→</span>
                            </a>
                        </div>
                    </div>
                @endforeach

                <!-- Prev & Next Arrows for Simulator -->
                @if($slides->count() > 1)
                    <button type="button" class="slider-sim-nav prev" onclick="simPrevSlide()">‹</button>
                    <button type="button" class="slider-sim-nav next" onclick="simNextSlide()">›</button>

                    <div class="slider-sim-dots">
                        @foreach($slides as $sIdx => $s)
                            <div class="slider-sim-dot {{ $sIdx === 0 ? 'active' : '' }}" onclick="simGoToSlide({{ $sIdx }})" title="Slide {{ $sIdx + 1 }}"></div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- 3. ADD NEW SLIDE DRAWER (COLLAPSIBLE) -->
    <div id="newSlideDrawerCard" class="admin-card" style="display: none; border: 2px solid #D4AF37; background: #FAF9F6; margin-bottom: 28px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #EAE0CE; padding-bottom: 10px;">
            <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.4rem; color: #141414; margin: 0;">
                + Create New Homepage Hero Slide
            </h3>
            <button type="button" class="btn-admin-white" style="font-size: 11px; padding: 4px 10px;" onclick="toggleNewSlideCard()">✕ Close</button>
        </div>

        <form action="{{ route('admin.slider.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="display: grid; grid-template-columns: 320px 1fr; gap: 24px;">
                <!-- Drag & Drop Image Uploader Column -->
                <div>
                    <label class="admin-label">Slide Artwork Banner *</label>

                    <div class="dropzone-uploader" id="newSlideDropzone" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)" ondrop="handleDrop(event, 'newSlideLocalFileInput', '#newSlidePreviewImg', '#newSlideBgInput')">
                        <div class="dropzone-preview-wrap">
                            <img id="newSlidePreviewImg" src="{{ asset('images/hero/scorpio-hero.png') }}" alt="New Slide Preview">
                            <span class="dropzone-overlay-btn">📷 Preview</span>
                        </div>
                        <input type="hidden" name="background_image" id="newSlideBgInput" value="images/hero/scorpio-hero.png">

                        <div style="font-size: 12px; font-weight: 600; color: #141414; margin-bottom: 4px;">
                            Drag & Drop banner photo here
                        </div>
                        <div style="font-size: 11px; color: #78716C; margin-bottom: 10px;">
                            Recommended: 1920 × 750 px (Desktop) / JPG or WebP
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <label class="btn-admin-white" style="font-size: 12px; padding: 6px 10px; cursor: pointer; text-align: center; margin: 0;">
                                📁 Choose Local File
                                <input type="file" name="image" id="newSlideLocalFileInput" accept="image/*" style="display: none;" onchange="previewLocalImage(this, '#newSlidePreviewImg'); handleLocalFilePick(this, '#newSlideBgInput');">
                            </label>

                            <button type="button" class="btn-admin-gold" style="font-size: 12px; padding: 7px 10px; justify-content: center;" onclick="openMediaPicker('#newSlideBgInput', '#newSlidePreviewImg')">
                                🖼 Choose from Media Library
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Text Modification & Controls -->
                <div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 14px;">
                        <div class="admin-form-group">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                <label class="admin-label" style="margin: 0;">Slide Title (Hindi)</label>
                                <div style="display: flex; gap: 4px;">
                                    <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#newSlideTitleHindi', 'hi')">
                                        🎤 बोलें
                                    </button>
                                    <button type="button" class="transliterate-btn" onclick="transformHindiToEnglish('#newSlideTitleHindi', '#newSlideTitleEng')">
                                        🔄 Hindi → Eng
                                    </button>
                                </div>
                            </div>
                            <input type="text" name="title_hindi" id="newSlideTitleHindi" class="admin-input" placeholder="e.g. दिव्य रत्न और पवित्र आध्यात्मिक आभूषण">
                        </div>

                        <div class="admin-form-group">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                <label class="admin-label" style="margin: 0;">Slide Title (English) *</label>
                                <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#newSlideTitleEng', 'en')">
                                    🎤 Voice
                                </button>
                            </div>
                            <input type="text" name="title" id="newSlideTitleEng" class="admin-input" placeholder="e.g. Sacred Energies. Handcrafted Elegance." required>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 14px;">
                        <div class="admin-form-group">
                            <label class="admin-label">Subtitle / Badge Tagline</label>
                            <input type="text" name="subtitle" class="admin-input" placeholder="e.g. GEMS · JEWELS · DIVINE">
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-label">Short Descriptive Copy</label>
                            <input type="text" name="description" class="admin-input" placeholder="e.g. Meaningful gemstone jewellery inspired by zodiac wisdom...">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 16px; margin-bottom: 16px;">
                        <div class="admin-form-group">
                            <label class="admin-label">Button Label *</label>
                            <input type="text" name="button_text" class="admin-input" value="EXPLORE COLLECTION" required>
                        </div>

                        <div class="admin-form-group">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                <label class="admin-label" style="margin: 0;">Button Target Link *</label>
                                <select class="admin-select" style="width: auto; padding: 2px 6px; font-size: 11px;" onchange="if(this.value) document.getElementById('newSlideTargetLink').value=this.value;">
                                    <option value="">⚡ Quick Links</option>
                                    <option value="/collection/zodiac-bracelets">Zodiac Bracelets</option>
                                    <option value="/collection/natural-gemstones">Natural Gemstones</option>
                                    <option value="/collection/sacred-essentials">Sacred Essentials</option>
                                    <option value="/products">All Products</option>
                                    <option value="/about">About Us</option>
                                </select>
                            </div>
                            <input type="text" name="button_link" id="newSlideTargetLink" class="admin-input" value="/collection/zodiac-bracelets" required>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 10px;">
                        <button type="button" class="btn-admin-white" onclick="toggleNewSlideCard()">Cancel</button>
                        <button type="submit" class="btn-admin-gold">Create Slide</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- 4. ACTIVE HERO SLIDES EDITOR -->
    <form action="{{ route('admin.slider.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="admin-card" style="border: 1.5px solid #EAE0CE;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; border-bottom: 1px solid #FAF7F2; padding-bottom: 14px;">
                <div>
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.5rem; color: #141414; margin: 0;">Hero Slides Editor</h2>
                    <p style="font-size: 0.85rem; color: #78716C; margin: 4px 0 0 0;">Manage banner artwork, drag & drop image uploads, bilingual titles, and CTA buttons for active carousel slides.</p>
                </div>
                <button type="submit" class="btn-admin-gold" style="padding: 10px 24px; font-weight: 600;">
                    💾 Save All Slider Changes
                </button>
            </div>

            @foreach($slides as $index => $slide)
                @php
                    $bgPath = $slide->background_image ?: 'images/hero/scorpio-hero.png';
                    $fullAssetUrl = asset($bgPath);
                @endphp
                <div class="slide-editor-card" style="border: 1.5px solid #EAE0CE; padding: 22px; margin-bottom: 28px; border-radius: 8px; background: #FFFFFF; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                    <input type="hidden" name="slides[{{ $index }}][id]" value="{{ $slide->id }}">

                    <!-- Slide Top Bar -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; border-bottom: 1px solid #FAF7F2; padding-bottom: 10px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="background: #141414; color: #D4AF37; font-weight: 700; font-size: 12px; padding: 3px 10px; border-radius: 3px;">
                                SLIDE #{{ $index + 1 }}
                            </span>
                            <strong style="font-size: 1.1rem; color: #141414;">{{ $slide->title }}</strong>
                        </div>

                        <div style="display: flex; align-items: center; gap: 16px;">
                            <div style="display: flex; align-items: center; gap: 6px;">
                                <label style="font-size: 11px; font-weight: 600; color: #78716C;">Sort Order:</label>
                                <input type="number" name="slides[{{ $index }}][display_order]" value="{{ $slide->display_order ?? ($index + 1) }}" style="width: 55px; padding: 3px 6px; font-size: 12px; border: 1px solid #D8CFC4; border-radius: 4px;">
                            </div>

                            <label style="display: flex; align-items: center; gap: 6px; font-size: 0.88rem; cursor: pointer;">
                                <input type="checkbox" name="slides[{{ $index }}][is_active]" value="1" {{ $slide->is_active ? 'checked' : '' }}>
                                <span style="font-weight: 500;">Active on Homepage</span>
                            </label>

                            <button type="button" class="btn-admin-white" style="font-size: 11px; padding: 4px 8px; color: #DC2626;" onclick="if(confirm('Delete this hero slide?')) document.getElementById('deleteSlideForm_{{ $slide->id }}').submit()">
                                🗑 Delete
                            </button>
                        </div>
                    </div>

                    <!-- Slide Content: Left Image Uploader & Right Text Controls -->
                    <div style="display: grid; grid-template-columns: 320px 1fr; gap: 24px;">
                        <!-- Left: Proper Image Uploader (Dropzone + Media Library + Local Upload) -->
                        <div>
                            <label class="admin-label" style="display: flex; justify-content: space-between; align-items: center;">
                                <span>Banner Artwork Image</span>
                                <span style="font-size: 11px; color: #16A34A; font-weight: 600;">High-Res Banner</span>
                            </label>

                            <div class="dropzone-uploader" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)" ondrop="handleDrop(event, 'slideFileInput_{{ $index }}', '#slidePreviewImg_{{ $index }}', '#slideBgInput_{{ $index }}')">
                                <!-- Live Image Preview Box -->
                                <div class="dropzone-preview-wrap">
                                    <img id="slidePreviewImg_{{ $index }}" src="{{ $fullAssetUrl }}" alt="{{ $slide->title }}">
                                    <span class="dropzone-overlay-btn">📷 Preview</span>
                                </div>

                                <!-- Hidden path input linked to picker -->
                                <input type="hidden" name="slides[{{ $index }}][background_image]" id="slideBgInput_{{ $index }}" value="{{ $bgPath }}" onchange="document.getElementById('slidePreviewImg_{{ $index }}').src = this.value.startsWith('http') ? this.value : '/' + this.value.replace(/^\//, '');">

                                <div style="font-size: 12px; font-weight: 600; color: #141414; margin-bottom: 3px;">
                                    Drag & Drop image file here
                                </div>
                                <div style="font-size: 11px; color: #78716C; margin-bottom: 10px;">
                                    1920 × 750 px recommended · JPG, PNG, WebP
                                </div>

                                <!-- Action Buttons: Media Library & Local File -->
                                <div style="display: flex; flex-direction: column; gap: 8px;">
                                    <label class="btn-admin-white" style="font-size: 12px; padding: 6px 10px; cursor: pointer; text-align: center; margin: 0;">
                                        📁 Choose Local File
                                        <input type="file" name="slides[{{ $index }}][image]" id="slideFileInput_{{ $index }}" class="admin-input" accept="image/*" style="display: none;" onchange="previewLocalImage(this, '#slidePreviewImg_{{ $index }}'); handleLocalFilePick(this, '#slideBgInput_{{ $index }}');">
                                    </label>

                                    <button type="button" class="btn-admin-gold" style="font-size: 12px; padding: 7px 12px; justify-content: center;" onclick="openMediaPicker('#slideBgInput_{{ $index }}', '#slidePreviewImg_{{ $index }}')">
                                        🖼 Choose from Media Library
                                    </button>
                                </div>

                                <!-- Presets -->
                                <div style="font-size: 11px; color: #78716C; margin-top: 10px; text-align: left; border-top: 1px solid #EAE0CE; padding-top: 8px;">
                                    <span style="font-weight: 600;">Quick Presets:</span>
                                    <a href="javascript:void(0)" onclick="setSlidePreset({{ $index }}, 'images/hero/scorpio-hero.png')" style="color: #8A6D1C; text-decoration: underline; margin-left: 4px;">Scorpio Hero</a> ·
                                    <a href="javascript:void(0)" onclick="setSlidePreset({{ $index }}, 'images/categories/natural-gemstones.png')" style="color: #8A6D1C; text-decoration: underline;">Gemstones</a> ·
                                    <a href="javascript:void(0)" onclick="setSlidePreset({{ $index }}, 'images/categories/sacred-essentials.png')" style="color: #8A6D1C; text-decoration: underline;">Essentials</a>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Proper Text Modification Controls -->
                        <div>
                            <!-- Slide Title Controls (Bilingual Hindi + English + Voice Dictation) -->
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 14px;">
                                <div class="admin-form-group">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                        <label class="admin-label" style="margin: 0;">Slide Title (Hindi)</label>
                                        <div style="display: flex; gap: 4px;">
                                            <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#slideHindi_{{ $index }}', 'hi')">
                                                🎤 बोलें
                                            </button>
                                            <button type="button" class="transliterate-btn" onclick="transformHindiToEnglish('#slideHindi_{{ $index }}', '#slideEng_{{ $index }}')">
                                                🔄 Hindi → Eng
                                            </button>
                                        </div>
                                    </div>
                                    <input type="text" name="slides[{{ $index }}][title_hindi]" id="slideHindi_{{ $index }}" value="{{ old('slides.'.$index.'.title_hindi', $slide->title_hindi) }}" class="admin-input" placeholder="e.g. अपनी आस्था को संवारें, अपने प्रकाश को व्यक्त करें">
                                </div>

                                <div class="admin-form-group">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                        <label class="admin-label" style="margin: 0;">Slide Title (English) *</label>
                                        <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#slideEng_{{ $index }}', 'en')">
                                            🎤 Voice
                                        </button>
                                    </div>
                                    <input type="text" name="slides[{{ $index }}][title]" id="slideEng_{{ $index }}" value="{{ old('slides.'.$index.'.title', $slide->title) }}" class="admin-input" required>
                                </div>
                            </div>

                            <!-- Subtitle & Description Controls -->
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 14px;">
                                <div class="admin-form-group">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                        <label class="admin-label" style="margin: 0;">Subtitle / Badge Tagline</label>
                                        <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#slideSub_{{ $index }}', 'en')">
                                            🎤
                                        </button>
                                    </div>
                                    <input type="text" name="slides[{{ $index }}][subtitle]" id="slideSub_{{ $index }}" value="{{ old('slides.'.$index.'.subtitle', $slide->subtitle) }}" class="admin-input" placeholder="e.g. GEMS · JEWELS · DIVINE">
                                </div>

                                <div class="admin-form-group">
                                    <label class="admin-label">Descriptive Paragraph / Body Copy</label>
                                    <input type="text" name="slides[{{ $index }}][description]" value="{{ old('slides.'.$index.'.description', $slide->description) }}" class="admin-input" placeholder="e.g. Meaningful gemstone jewellery inspired by zodiac wisdom...">
                                </div>
                            </div>

                            <!-- Button CTA Label & Target URL with Quick Selector -->
                            <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 16px; margin-bottom: 12px;">
                                <div class="admin-form-group">
                                    <label class="admin-label">Button Label *</label>
                                    <input type="text" name="slides[{{ $index }}][button_text]" value="{{ old('slides.'.$index.'.button_text', $slide->button_text) }}" class="admin-input" required>
                                </div>

                                <div class="admin-form-group">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                        <label class="admin-label" style="margin: 0;">Button Target Link *</label>
                                        <select class="admin-select" style="width: auto; padding: 2px 6px; font-size: 11px;" onchange="if(this.value) document.getElementById('slideLink_{{ $index }}').value=this.value;">
                                            <option value="">⚡ Quick Store Routes</option>
                                            <option value="/collection/zodiac-bracelets">Zodiac Bracelets</option>
                                            <option value="/collection/natural-gemstones">Natural Gemstones</option>
                                            <option value="/collection/sacred-essentials">Sacred Essentials</option>
                                            <option value="/products">All Products</option>
                                            <option value="/about">About Us</option>
                                            <option value="/contact">Contact Page</option>
                                        </select>
                                    </div>
                                    <input type="text" name="slides[{{ $index }}][button_link]" id="slideLink_{{ $index }}" value="{{ old('slides.'.$index.'.button_link', $slide->button_link) }}" class="admin-input" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <div style="text-align: right; margin-top: 20px;">
                <button type="submit" class="btn-admin-gold" style="padding: 12px 28px; font-size: 1rem; font-weight: 600;">
                    💾 Save All Slider Changes
                </button>
            </div>
        </div>
    </form>

    <!-- Hidden Delete Forms for each slide -->
    @foreach($slides as $slide)
        <form id="deleteSlideForm_{{ $slide->id }}" action="{{ route('admin.slider.destroy', $slide->id) }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

    <script>
        function toggleNewSlideCard() {
            const card = document.getElementById('newSlideDrawerCard');
            if (card.style.display === 'none' || card.style.display === '') {
                card.style.display = 'block';
                card.scrollIntoView({ behavior: 'smooth' });
            } else {
                card.style.display = 'none';
            }
        }

        function setSlidePreset(index, path) {
            const input = document.getElementById('slideBgInput_' + index);
            const img = document.getElementById('slidePreviewImg_' + index);
            if (input && img) {
                input.value = path;
                img.src = '/' + path.replace(/^\//, '');
            }
        }

        function handleLocalFilePick(input, hiddenPathSelector) {
            if (input.files && input.files[0]) {
                const hiddenInput = document.querySelector(hiddenPathSelector);
                if (hiddenInput) {
                    hiddenInput.value = 'images/hero/' + input.files[0].name;
                }
            }
        }

        // Drag & Drop handlers
        function handleDragOver(e) {
            e.preventDefault();
            e.stopPropagation();
            e.currentTarget.classList.add('dragover');
        }

        function handleDragLeave(e) {
            e.preventDefault();
            e.stopPropagation();
            e.currentTarget.classList.remove('dragover');
        }

        function handleDrop(e, fileInputId, previewImgSelector, hiddenPathSelector) {
            e.preventDefault();
            e.stopPropagation();
            e.currentTarget.classList.remove('dragover');

            const dt = e.dataTransfer;
            const files = dt.files;
            if (files && files.length > 0) {
                const file = files[0];
                const inputEl = document.getElementById(fileInputId);
                if (inputEl) {
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    inputEl.files = dataTransfer.files;
                }

                // Preview immediately
                const reader = new FileReader();
                reader.onload = function(evt) {
                    const preview = document.querySelector(previewImgSelector);
                    if (preview) preview.src = evt.target.result;
                };
                reader.readAsDataURL(file);

                // Update hidden path
                const hiddenEl = document.querySelector(hiddenPathSelector);
                if (hiddenEl) hiddenEl.value = 'images/hero/' + file.name;
            }
        }

        // -------------------------------------------------------------
        // Simulator Carousel Logic
        // -------------------------------------------------------------
        let simCurrentIndex = 0;
        let simInterval = null;
        let simAutoPlayActive = true;
        const simSlides = document.querySelectorAll('.slider-sim-slide');
        const simDots = document.querySelectorAll('.slider-sim-dot');
        const simCounter = document.getElementById('simActiveCounter');

        function simShowSlide(index) {
            if (!simSlides.length) return;
            if (index < 0) index = simSlides.length - 1;
            if (index >= simSlides.length) index = 0;

            simSlides.forEach((slide, i) => {
                if (i === index) slide.classList.add('active');
                else slide.classList.remove('active');
            });

            simDots.forEach((dot, i) => {
                if (i === index) dot.classList.add('active');
                else dot.classList.remove('active');
            });

            simCurrentIndex = index;
            if (simCounter) {
                simCounter.textContent = `Slide ${index + 1} of ${simSlides.length}`;
            }
        }

        function simNextSlide() {
            simShowSlide(simCurrentIndex + 1);
            resetSimTimer();
        }

        function simPrevSlide() {
            simShowSlide(simCurrentIndex - 1);
            resetSimTimer();
        }

        function simGoToSlide(idx) {
            simShowSlide(idx);
            resetSimTimer();
        }

        function startSimTimer() {
            if (!simAutoPlayActive || simSlides.length <= 1) return;
            simInterval = setInterval(() => {
                simShowSlide(simCurrentIndex + 1);
            }, 4500);
        }

        function resetSimTimer() {
            if (simInterval) clearInterval(simInterval);
            startSimTimer();
        }

        function toggleSimAutoPlay(btn) {
            simAutoPlayActive = !simAutoPlayActive;
            if (simAutoPlayActive) {
                btn.textContent = '⏸ Pause Auto-Play';
                startSimTimer();
            } else {
                btn.textContent = '▶ Play Auto-Cycle';
                if (simInterval) clearInterval(simInterval);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            startSimTimer();
        });
    </script>

@endsection
