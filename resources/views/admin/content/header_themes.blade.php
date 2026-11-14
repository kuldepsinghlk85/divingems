@extends('layouts.admin')

@section('title', 'Page Header Themes & Banners — DIVINGEMS Admin')
@section('breadcrumb', 'Content / Page Themes & Banners')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">पेज हेडर एवं बैनर थीम प्रबंधक (Page Themes & Banners)</h1>
            <p class="admin-page-sub">Configure the luxury hero theme background, banners, and overlays for About Us, Contact Us, Collections, Journal, and Policy pages. Eliminates empty voids and ensures a cohesive sacred luxury aesthetic.</p>
        </div>
        <div class="admin-header-buttons" style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('about') }}" target="_blank" class="btn-admin-white" style="display: inline-flex; align-items: center; gap: 6px;">
                👁 Preview About Us ↗
            </a>
            <a href="{{ route('contact') }}" target="_blank" class="btn-admin-white" style="display: inline-flex; align-items: center; gap: 6px;">
                👁 Preview Contact Us ↗
            </a>
            <a href="{{ route('collection.show', 'natural-gemstones') }}" target="_blank" class="btn-admin-white" style="display: inline-flex; align-items: center; gap: 6px;">
                👁 Preview Category Banner ↗
            </a>
            <button type="button" onclick="document.getElementById('headerThemesForm').submit()" class="btn-admin-gold" style="display: inline-flex; align-items: center; gap: 6px;">
                💾 Save All Changes
            </button>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20; display: flex; align-items: center; gap: 10px;">
            <span style="font-weight: bold; font-size: 1.1rem;">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- 0. THEME PRESET CATALOGUE (VISUAL SHOWCASE) -->
    <div class="admin-card" style="margin-bottom: 24px; border: 1.5px solid #D4AF37;">
        <div style="margin-bottom: 16px; border-bottom: 1px solid #FAF7F2; padding-bottom: 12px;">
            <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; color: #141414; margin: 0; display: flex; align-items: center; gap: 8px;">
                <span>✨</span> Available Sacred Luxury Header Themes (उपलब्ध थीम संग्रह)
            </h3>
            <div style="font-size: 12px; color: #78716C;">
                These high-resolution theme backgrounds are dynamically rendered under the main navigation menu across various pages.
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
            <!-- Theme 1 -->
            <div style="border: 1px solid #D4AF37; border-radius: 6px; overflow: hidden; background: #141414;">
                <div style="height: 100px; background: #141414 url('{{ asset('images/themes/sacred-mandala-dark.svg') }}') center/cover no-repeat; border-bottom: 1px solid #D4AF37; position: relative;">
                    <span style="position: absolute; bottom: 6px; right: 8px; font-size: 10px; font-weight: 700; color: #D4AF37; background: rgba(0,0,0,0.7); padding: 2px 6px; border-radius: 3px;">SACRED MANDALA</span>
                </div>
                <div style="padding: 10px 12px; color: #FFF;">
                    <strong style="font-size: 12px; display: block; color: #D4AF37;">1. वैदिक श्री यंत्र व मंडला</strong>
                    <span style="font-size: 11px; color: #A8A29E;">Dark obsidian with gold sacred yantra geometry.</span>
                </div>
            </div>

            <!-- Theme 2 -->
            <div style="border: 1px solid #3B82F6; border-radius: 6px; overflow: hidden; background: #0A1526;">
                <div style="height: 100px; background: #0A1526 url('{{ asset('images/themes/celestial-zodiac-navy.svg') }}') center/cover no-repeat; border-bottom: 1px solid #3B82F6; position: relative;">
                    <span style="position: absolute; bottom: 6px; right: 8px; font-size: 10px; font-weight: 700; color: #FFE57F; background: rgba(0,0,0,0.7); padding: 2px 6px; border-radius: 3px;">CELESTIAL ZODIAC</span>
                </div>
                <div style="padding: 10px 12px; color: #FFF;">
                    <strong style="font-size: 12px; display: block; color: #93C5FD;">2. ब्रह्मांडीय नक्षत्र एवं राशि चक्र</strong>
                    <span style="font-size: 11px; color: #94A3B8;">Deep sapphire navy with starfield constellations.</span>
                </div>
            </div>

            <!-- Theme 3 -->
            <div style="border: 1px solid #D97706; border-radius: 6px; overflow: hidden; background: #FAF7F2;">
                <div style="height: 100px; background: #FAF7F2 url('{{ asset('images/themes/alabaster-marble-gold.svg') }}') center/cover no-repeat; border-bottom: 1px solid #D97706; position: relative;">
                    <span style="position: absolute; bottom: 6px; right: 8px; font-size: 10px; font-weight: 700; color: #8A6418; background: rgba(255,255,255,0.85); padding: 2px 6px; border-radius: 3px;">ALABASTER MARBLE</span>
                </div>
                <div style="padding: 10px 12px; color: #141414;">
                    <strong style="font-size: 12px; display: block; color: #8A6418;">3. शाही संगमरमर व स्वर्ण शिराएं</strong>
                    <span style="font-size: 11px; color: #78716C;">Alabaster ivory with antique gold veining.</span>
                </div>
            </div>

            <!-- Theme 4 -->
            <div style="border: 1px solid #57534E; border-radius: 6px; overflow: hidden; background: #121212;">
                <div style="height: 100px; background: #121212 url('{{ asset('images/themes/royal-obsidian.svg') }}') center/cover no-repeat; border-bottom: 1px solid #57534E; position: relative;">
                    <span style="position: absolute; bottom: 6px; right: 8px; font-size: 10px; font-weight: 700; color: #D4AF37; background: rgba(0,0,0,0.7); padding: 2px 6px; border-radius: 3px;">ROYAL OBSIDIAN</span>
                </div>
                <div style="padding: 10px 12px; color: #FFF;">
                    <strong style="font-size: 12px; display: block; color: #E7E5E4;">4. शाही ऑब्सिडियन क्रिस्टल</strong>
                    <span style="font-size: 11px; color: #A8A29E;">Crystalline dark facets with gold accents.</span>
                </div>
            </div>
        </div>
    </div>

    <form id="headerThemesForm" action="{{ route('admin.header_themes.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- 1. ABOUT US PAGE THEME -->
        <div class="admin-card" style="margin-bottom: 24px;">
            <div style="margin-bottom: 16px; border-bottom: 1px solid #FAF7F2; padding-bottom: 12px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; color: #141414; margin: 0; display: flex; align-items: center; gap: 8px;">
                        <span>🏛️</span> About Us Page Header Theme (हमारे बारे में पेज हेडर)
                    </h3>
                    <div style="font-size: 12px; color: #78716C;">
                        Replaces the plain solid black box with a luxury theme background, gold borders, and customizable typography.
                    </div>
                </div>
                <a href="{{ route('about') }}" target="_blank" class="btn-admin-white" style="font-size: 12px; padding: 4px 10px;">View Live Page ↗</a>
            </div>

            <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 20px;">
                <div>
                    <div class="admin-form-group">
                        <label class="admin-label">Select Background Theme</label>
                        <select name="header_theme_about" class="admin-select" id="aboutThemeSelect">
                            <option value="sacred_mandala" {{ ($settings['header_theme_about'] ?? '') === 'sacred_mandala' ? 'selected' : '' }}>
                                ✨ 1. वैदिक श्री यंत्र व मंडला (Sacred Vedic Mandala - Dark Obsidian)
                            </option>
                            <option value="celestial_zodiac" {{ ($settings['header_theme_about'] ?? '') === 'celestial_zodiac' ? 'selected' : '' }}>
                                🌌 2. ब्रह्मांडीय नक्षत्र एवं राशि चक्र (Celestial Zodiac - Midnight Navy)
                            </option>
                            <option value="alabaster_marble" {{ ($settings['header_theme_about'] ?? '') === 'alabaster_marble' ? 'selected' : '' }}>
                                🏛️ 3. शाही संगमरमर व स्वर्ण शिराएं (Alabaster Gold Marble - Ivory Stone)
                            </option>
                            <option value="royal_obsidian" {{ ($settings['header_theme_about'] ?? '') === 'royal_obsidian' ? 'selected' : '' }}>
                                💎 4. शाही ऑब्सिडियन क्रिस्टल (Royal Obsidian - Dark Faceted)
                            </option>
                            <option value="custom_banner" {{ ($settings['header_theme_about'] ?? '') === 'custom_banner' ? 'selected' : '' }}>
                                🖼️ 5. कस्टम अपलोडेड इमेज (Custom Uploaded Image)
                            </option>
                        </select>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Upload Custom Background Image (Optional)</label>
                        <input type="file" name="custom_img_about_file" class="admin-input" accept="image/*">
                        <input type="hidden" name="header_custom_img_about" value="{{ $settings['header_custom_img_about'] ?? '' }}">
                        @if(!empty($settings['header_custom_img_about']))
                            <div style="font-size: 11px; color: #15803D; margin-top: 4px;">Current Custom Image: {{ $settings['header_custom_img_about'] }}</div>
                        @endif
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Background Tint / Overlay Darkness (0.1 to 0.7)</label>
                        <input type="number" step="0.05" min="0.0" max="0.9" name="header_overlay_about" class="admin-input" value="{{ $settings['header_overlay_about'] ?? '0.35' }}">
                        <div style="font-size: 11px; color: #78716C;">Higher value makes the background darker for maximum text readability.</div>
                    </div>
                </div>

                <div>
                    <div class="admin-form-group">
                        <label class="admin-label">Eyebrow Badge Tag</label>
                        <input type="text" name="header_badge_about" class="admin-input" value="{{ $settings['header_badge_about'] ?? 'OUR HERITAGE & APPROACH' }}">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Main Heading</label>
                        <input type="text" name="header_title_about" class="admin-input" value="{{ $settings['header_title_about'] ?? 'Meaningful pieces.<br>Thoughtfully chosen.' }}">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Subtitle Description</label>
                        <textarea name="header_subtitle_about" class="admin-textarea" rows="3">{{ $settings['header_subtitle_about'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. CONTACT US PAGE THEME -->
        <div class="admin-card" style="margin-bottom: 24px;">
            <div style="margin-bottom: 16px; border-bottom: 1px solid #FAF7F2; padding-bottom: 12px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; color: #141414; margin: 0; display: flex; align-items: center; gap: 8px;">
                        <span>📞</span> Contact Us Page Header Theme (संपर्क करें पेज हेडर)
                    </h3>
                    <div style="font-size: 12px; color: #78716C;">
                        Customizes the Contact page hero header under the navigation bar.
                    </div>
                </div>
                <a href="{{ route('contact') }}" target="_blank" class="btn-admin-white" style="font-size: 12px; padding: 4px 10px;">View Live Page ↗</a>
            </div>

            <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 20px;">
                <div>
                    <div class="admin-form-group">
                        <label class="admin-label">Select Background Theme</label>
                        <select name="header_theme_contact" class="admin-select">
                            <option value="sacred_mandala" {{ ($settings['header_theme_contact'] ?? '') === 'sacred_mandala' ? 'selected' : '' }}>
                                ✨ 1. वैदिक श्री यंत्र व मंडला (Sacred Vedic Mandala - Dark Obsidian)
                            </option>
                            <option value="celestial_zodiac" {{ ($settings['header_theme_contact'] ?? '') === 'celestial_zodiac' ? 'selected' : '' }}>
                                🌌 2. ब्रह्मांडीय नक्षत्र एवं राशि चक्र (Celestial Zodiac - Midnight Navy)
                            </option>
                            <option value="alabaster_marble" {{ ($settings['header_theme_contact'] ?? '') === 'alabaster_marble' ? 'selected' : '' }}>
                                🏛️ 3. शाही संगमरमर व स्वर्ण शिराएं (Alabaster Gold Marble - Ivory Stone)
                            </option>
                            <option value="royal_obsidian" {{ ($settings['header_theme_contact'] ?? '') === 'royal_obsidian' ? 'selected' : '' }}>
                                💎 4. शाही ऑब्सिडियन क्रिस्टल (Royal Obsidian - Dark Faceted)
                            </option>
                            <option value="custom_banner" {{ ($settings['header_theme_contact'] ?? '') === 'custom_banner' ? 'selected' : '' }}>
                                🖼️ 5. कस्टम अपलोडेड इमेज (Custom Uploaded Image)
                            </option>
                        </select>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Upload Custom Background Image (Optional)</label>
                        <input type="file" name="custom_img_contact_file" class="admin-input" accept="image/*">
                        <input type="hidden" name="header_custom_img_contact" value="{{ $settings['header_custom_img_contact'] ?? '' }}">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Background Tint / Overlay Darkness</label>
                        <input type="number" step="0.05" min="0.0" max="0.9" name="header_overlay_contact" class="admin-input" value="{{ $settings['header_overlay_contact'] ?? '0.35' }}">
                    </div>
                </div>

                <div>
                    <div class="admin-form-group">
                        <label class="admin-label">Eyebrow Badge Tag</label>
                        <input type="text" name="header_badge_contact" class="admin-input" value="{{ $settings['header_badge_contact'] ?? 'CUSTOMER SUPPORT & CONSULTATIONS' }}">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Main Heading</label>
                        <input type="text" name="header_title_contact" class="admin-input" value="{{ $settings['header_title_contact'] ?? 'We are here to help.' }}">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Subtitle Description</label>
                        <textarea name="header_subtitle_contact" class="admin-textarea" rows="3">{{ $settings['header_subtitle_contact'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. COLLECTIONS & CATEGORIES HERO BANNERS (मीनू के नीचे का एरिया / CATEGORY BANNERS) -->
        <div class="admin-card" style="margin-bottom: 24px; border: 1.5px solid #D4AF37;">
            <div style="margin-bottom: 16px; border-bottom: 1px solid #FAF7F2; padding-bottom: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                <div>
                    <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; color: #141414; margin: 0; display: flex; align-items: center; gap: 8px;">
                        <span>💎</span> Collection & Category Banners (कलेक्शन व कैटेगरी बैनर - पहली फोटो के अनुसार)
                    </h3>
                    <div style="font-size: 12px; color: #78716C;">
                        Fixes empty voids like Natural Gemstones by showing luxury themed banners with rounded corners, gold badges, and product counts matching the Zodiac Bracelets slider.
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 700; color: #15803D; cursor: pointer; background: #DCFCE7; padding: 6px 12px; border-radius: 4px; border: 1px solid #86EFAC;">
                        <input type="checkbox" name="header_collection_banner_active" value="1" {{ ($settings['header_collection_banner_active'] ?? '1') == '1' ? 'checked' : '' }}>
                        Enable Category Banners
                    </label>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="admin-form-group">
                    <label class="admin-label">Banner Height in Pixels</label>
                    <select name="header_collection_banner_height" class="admin-select">
                        <option value="200" {{ ($settings['header_collection_banner_height'] ?? '260') == '200' ? 'selected' : '' }}>Compact (200px)</option>
                        <option value="260" {{ ($settings['header_collection_banner_height'] ?? '260') == '260' ? 'selected' : '' }}>Standard Approved (260px - Matches Image 1)</option>
                        <option value="320" {{ ($settings['header_collection_banner_height'] ?? '260') == '320' ? 'selected' : '' }}>Panoramic Large (320px)</option>
                    </select>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Default Collection Banner Photo</label>
                    <input type="file" name="collection_default_banner_file" class="admin-input" accept="image/*">
                    <input type="hidden" name="header_collection_default_banner" value="{{ $settings['header_collection_default_banner'] ?? 'images/themes/category-default-banner.jpg' }}">
                </div>
            </div>

            <!-- Specific Category Banners Preview & Uploader -->
            <h4 style="font-size: 0.95rem; font-weight: 700; color: #141414; margin: 16px 0 10px 0; border-top: 1px dashed #EAE0CE; padding-top: 14px;">
                Category-Specific Luxury Banners (कैटेगरी के अनुसार बैनर)
            </h4>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
                <!-- Gemstones -->
                <div style="border: 1px solid #EAE0CE; border-radius: 6px; padding: 12px; background: #FAF7F2;">
                    <div style="height: 110px; border-radius: 4px; overflow: hidden; background: #000 url('{{ asset($settings['header_banner_gemstones'] ?? 'images/themes/category-gemstones-banner.jpg') }}') center/cover no-repeat; margin-bottom: 8px;"></div>
                    <strong style="font-size: 12px; color: #141414; display: block; margin-bottom: 4px;">Natural Gemstones & Crystals</strong>
                    <div style="font-size: 11px; color: #78716C; margin-bottom: 6px;">URL: /collection/natural-gemstones</div>
                    <input type="file" name="banner_gemstones_file" class="admin-input" accept="image/*" style="font-size: 11px; padding: 4px;">
                </div>

                <!-- Malas -->
                <div style="border: 1px solid #EAE0CE; border-radius: 6px; padding: 12px; background: #FAF7F2;">
                    <div style="height: 110px; border-radius: 4px; overflow: hidden; background: #000 url('{{ asset($settings['header_banner_malas'] ?? 'images/themes/category-malas-banner.jpg') }}') center/cover no-repeat; margin-bottom: 8px;"></div>
                    <strong style="font-size: 12px; color: #141414; display: block; margin-bottom: 4px;">Rudraksha & Sacred Malas</strong>
                    <div style="font-size: 11px; color: #78716C; margin-bottom: 6px;">URL: /collection/rudraksha-malas</div>
                    <input type="file" name="banner_malas_file" class="admin-input" accept="image/*" style="font-size: 11px; padding: 4px;">
                </div>

                <!-- Pyramids -->
                <div style="border: 1px solid #EAE0CE; border-radius: 6px; padding: 12px; background: #FAF7F2;">
                    <div style="height: 110px; border-radius: 4px; overflow: hidden; background: #000 url('{{ asset($settings['header_banner_pyramids'] ?? 'images/themes/category-pyramids-banner.jpg') }}') center/cover no-repeat; margin-bottom: 8px;"></div>
                    <strong style="font-size: 12px; color: #141414; display: block; margin-bottom: 4px;">Sacred Pyramids & Vastu</strong>
                    <div style="font-size: 11px; color: #78716C; margin-bottom: 6px;">URL: /collection/sacred-pyramids</div>
                    <input type="file" name="banner_pyramids_file" class="admin-input" accept="image/*" style="font-size: 11px; padding: 4px;">
                </div>
            </div>
        </div>

        <!-- 4. JOURNAL & POLICY PAGES THEMES -->
        <div class="admin-card" style="margin-bottom: 24px;">
            <div style="margin-bottom: 16px; border-bottom: 1px solid #FAF7F2; padding-bottom: 12px;">
                <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; color: #141414; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <span>📰</span> Journal & Policy Pages Themes (ब्लॉग एवं अन्य पन्नों की थीम)
                </h3>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="admin-form-group">
                    <label class="admin-label">Blog / Journal Header Theme</label>
                    <select name="header_theme_journal" class="admin-select">
                        <option value="sacred_mandala" {{ ($settings['header_theme_journal'] ?? '') === 'sacred_mandala' ? 'selected' : '' }}>Sacred Vedic Mandala</option>
                        <option value="celestial_zodiac" {{ ($settings['header_theme_journal'] ?? '') === 'celestial_zodiac' ? 'selected' : '' }}>Celestial Zodiac</option>
                        <option value="alabaster_marble" {{ ($settings['header_theme_journal'] ?? '') === 'alabaster_marble' ? 'selected' : '' }}>Alabaster Gold Marble</option>
                        <option value="royal_obsidian" {{ ($settings['header_theme_journal'] ?? '') === 'royal_obsidian' ? 'selected' : '' }}>Royal Obsidian</option>
                    </select>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">FAQ & Policy Pages (Shipping, Returns, Privacy)</label>
                    <select name="header_theme_static" class="admin-select">
                        <option value="sacred_mandala" {{ ($settings['header_theme_static'] ?? '') === 'sacred_mandala' ? 'selected' : '' }}>Sacred Vedic Mandala</option>
                        <option value="celestial_zodiac" {{ ($settings['header_theme_static'] ?? '') === 'celestial_zodiac' ? 'selected' : '' }}>Celestial Zodiac</option>
                        <option value="alabaster_marble" {{ ($settings['header_theme_static'] ?? '') === 'alabaster_marble' ? 'selected' : '' }}>Alabaster Gold Marble</option>
                        <option value="royal_obsidian" {{ ($settings['header_theme_static'] ?? '') === 'royal_obsidian' ? 'selected' : '' }}>Royal Obsidian</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- SUBMIT BAR -->
        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 20px; margin-bottom: 40px;">
            <a href="{{ route('admin.dashboard') }}" class="btn-admin-white">Cancel</a>
            <button type="submit" class="btn-admin-gold" style="padding: 12px 30px; font-size: 1rem;">
                💾 Save All Changes (थीम व बैनर सुरक्षित करें)
            </button>
        </div>
    </form>

@endsection
