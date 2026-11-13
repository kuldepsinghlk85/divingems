@extends('layouts.admin')

@section('title', 'Homepage Slider & Hero Banners — DIVINGEMS Admin')
@section('breadcrumb', 'Content / Homepage Slider')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Hero Slides & Banner Designer</h1>
            <p class="admin-page-sub">Configure hero titles, bilingual copy, call-to-action buttons, and high-resolution banner photography.</p>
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
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20;">
            {{ session('success') }}
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div style="background: #FFEBEE; border-left: 3px solid #C62828; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #B71C1C;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Add New Slide Drawer (Collapsible) -->
    <div id="newSlideDrawerCard" class="admin-card" style="display: none; border: 2px solid #D4AF37; background: #FAF9F6; margin-bottom: 28px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #EAE0CE; padding-bottom: 10px;">
            <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #141414; margin: 0;">
                + Create New Homepage Hero Slide
            </h3>
            <button type="button" class="btn-admin-white" style="font-size: 11px; padding: 4px 10px;" onclick="toggleNewSlideCard()">✕ Close</button>
        </div>

        <form action="{{ route('admin.slider.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="display: grid; grid-template-columns: 280px 1fr; gap: 24px;">
                <!-- Image Upload & Media Library Column -->
                <div>
                    <label class="admin-label">Slide Banner Image *</label>
                    <div style="width: 100%; height: 180px; overflow: hidden; border: 1.5px solid #EAE0CE; border-radius: 6px; background: #141414; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; position: relative;">
                        <img id="newSlidePreviewImg" src="{{ asset('images/hero/scorpio-hero.png') }}" alt="New Slide" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <input type="hidden" name="background_image" id="newSlideBgInput" value="images/hero/scorpio-hero.png">

                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <button type="button" class="btn-admin-gold" style="font-size: 12px; padding: 7px 12px; justify-content: center;" onclick="openMediaPicker('#newSlideBgInput', '#newSlidePreviewImg')">
                            🖼 Choose from Media Library
                        </button>
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <input type="file" name="image" class="admin-input" accept="image/*" style="font-size: 11px; padding: 5px;" onchange="previewLocalImage(this, '#newSlidePreviewImg')">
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
                            <label class="admin-label">Subtitle / Badge</label>
                            <input type="text" name="subtitle" class="admin-input" placeholder="e.g. NATURAL GEMSTONES & SACRED MALAS">
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-label">Short Description</label>
                            <input type="text" name="description" class="admin-input" placeholder="e.g. Ethically sourced, unheated natural crystals with certified authenticity.">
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

    <!-- Active Slides Editor Form -->
    <form action="{{ route('admin.slider.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="admin-card" style="border: 1.5px solid #EAE0CE;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; border-bottom: 1px solid #FAF7F2; padding-bottom: 14px;">
                <div>
                    <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; color: #141414; margin: 0;">Hero Slides Editor</h2>
                    <p style="font-size: 0.85rem; color: #78716C; margin: 4px 0 0 0;">Manage image artwork, bilingual titles, and CTA links for active carousel banners.</p>
                </div>
                <button type="submit" class="btn-admin-gold" style="padding: 10px 22px; font-weight: 600;">
                    💾 Save All Slider Changes
                </button>
            </div>

            @foreach($slides as $index => $slide)
                @php
                    $bgPath = $slide->background_image ?: 'images/hero/scorpio-hero.png';
                    $fullAssetUrl = asset($bgPath);
                @endphp
                <div class="slide-editor-card" style="border: 1.5px solid #EAE0CE; padding: 22px; margin-bottom: 28px; border-radius: 6px; background: #FFFFFF; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                    <input type="hidden" name="slides[{{ $index }}][id]" value="{{ $slide->id }}">

                    <!-- Slide Top Bar -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; border-bottom: 1px solid #FAF7F2; padding-bottom: 10px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="background: #141414; color: #D4AF37; font-weight: 700; font-size: 12px; padding: 2px 8px; border-radius: 3px;">
                                SLIDE #{{ $index + 1 }}
                            </span>
                            <strong style="font-size: 1.05rem; color: #141414;">{{ $slide->title }}</strong>
                        </div>

                        <div style="display: flex; align-items: center; gap: 12px;">
                            <label style="display: flex; align-items: center; gap: 6px; font-size: 0.88rem; cursor: pointer;">
                                <input type="checkbox" name="slides[{{ $index }}][is_active]" value="1" {{ $slide->is_active ? 'checked' : '' }}>
                                <span style="font-weight: 500;">Display this slide actively on homepage</span>
                            </label>

                            <button type="button" class="btn-admin-white" style="font-size: 11px; padding: 4px 8px; color: #DC2626;" onclick="if(confirm('Delete this hero slide?')) document.getElementById('deleteSlideForm_{{ $slide->id }}').submit()">
                                🗑 Delete
                            </button>
                        </div>
                    </div>

                    <!-- Slide Content: Left Image Uploader & Right Text Controls -->
                    <div style="display: grid; grid-template-columns: 280px 1fr; gap: 24px;">
                        <!-- Left: Proper Image Uploader (Fixes the broken image & missing uploader) -->
                        <div>
                            <label class="admin-label" style="display: flex; justify-content: space-between; align-items: center;">
                                <span>Banner Image</span>
                                <span style="font-size: 11px; color: #16A34A; font-weight: 600;">High-Res Banner</span>
                            </label>

                            <!-- Live Image Preview Box -->
                            <div style="width: 100%; height: 180px; overflow: hidden; border: 1.5px solid #EAE0CE; border-radius: 6px; background: #141414; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; position: relative;">
                                <img id="slidePreviewImg_{{ $index }}" src="{{ $fullAssetUrl }}" alt="{{ $slide->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>

                            <!-- Hidden path input linked to picker -->
                            <input type="hidden" name="slides[{{ $index }}][background_image]" id="slideBgInput_{{ $index }}" value="{{ $bgPath }}" onchange="document.getElementById('slidePreviewImg_{{ $index }}').src = this.value.startsWith('http') ? this.value : '/' + this.value.replace(/^\//, '');">

                            <!-- Two Options: Media Library or Direct File Upload -->
                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                <button type="button" class="btn-admin-gold" style="font-size: 12px; padding: 7px 12px; justify-content: center;" onclick="openMediaPicker('#slideBgInput_{{ $index }}', '#slidePreviewImg_{{ $index }}')">
                                    🖼 Select from Media Library
                                </button>

                                <div style="border: 1px dashed #EAE0CE; padding: 8px; border-radius: 4px; background: #FAF9F6;">
                                    <div style="font-size: 11px; color: #78716C; margin-bottom: 4px;">Or upload replacement file:</div>
                                    <input type="file" name="slides[{{ $index }}][image]" class="admin-input" accept="image/*" style="font-size: 11px; padding: 4px;" onchange="previewLocalImage(this, '#slidePreviewImg_{{ $index }}')">
                                </div>

                                <!-- Quick Presets -->
                                <div style="font-size: 11px; color: #78716C; margin-top: 2px;">
                                    <span>Presets:</span>
                                    <a href="javascript:void(0)" onclick="setSlidePreset({{ $index }}, 'images/hero/scorpio-hero.png')" style="color: #8A6D1C; text-decoration: underline; margin-left: 4px;">Hero 1</a> ·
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
    </script>

@endsection
