@extends('layouts.admin')

@section('title', 'Our Mission, Vision & Diamond Showcase — DIVINGEMS Admin')
@section('breadcrumb', 'Content / Our Mission & Philosophy')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">हमारा मिशन एवं विज़न दर्शन (Our Mission & Philosophy)</h1>
            <p class="admin-page-sub">Configure the sacred 3-pillar philosophy (Missions, Vision, Values) and the 4-diamond sacred geometry visual collage appearing on the About Us page and Homepage.</p>
        </div>
        <div class="admin-header-buttons" style="display: flex; gap: 10px;">
            <a href="{{ route('about') }}" target="_blank" class="btn-admin-white" style="display: inline-flex; align-items: center; gap: 6px;">
                👁 Preview About Us ↗
            </a>
            <a href="{{ route('home') }}" target="_blank" class="btn-admin-white" style="display: inline-flex; align-items: center; gap: 6px;">
                🏠 Preview Homepage ↗
            </a>
            <button type="button" onclick="document.getElementById('missionForm').submit()" class="btn-admin-gold" style="display: inline-flex; align-items: center; gap: 6px;">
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

    <form id="missionForm" action="{{ route('admin.mission.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- 1. GENERAL & HEADER SETTINGS -->
        <div class="admin-card" style="margin-bottom: 24px; border: 1.5px solid #D4AF37;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #FAF7F2; padding-bottom: 12px; flex-wrap: wrap; gap: 10px;">
                <div>
                    <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; color: #141414; margin: 0; display: flex; align-items: center; gap: 8px;">
                        <span>🏛️</span> Header & Section Visibility
                    </h3>
                    <div style="font-size: 12px; color: #78716C;">
                        Section title, divider, and global activation on About Us & Homepage.
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 700; color: #15803D; cursor: pointer; background: #DCFCE7; padding: 6px 12px; border-radius: 4px; border: 1px solid #86EFAC;">
                        <input type="checkbox" name="mission_section_active" value="1" {{ ($settings['mission_section_active'] ?? '1') == '1' ? 'checked' : '' }}>
                        Active on Website
                    </label>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                <div class="admin-form-group">
                    <label class="admin-label">Section Title (English)</label>
                    <input type="text" name="mission_title" class="admin-input" value="{{ $settings['mission_title'] ?? 'Our Mission' }}" required>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Section Title (Hindi)</label>
                    <input type="text" name="mission_title_hindi" class="admin-input" value="{{ $settings['mission_title_hindi'] ?? 'हमारा मिशन एवं संकल्प' }}">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Badge Tag</label>
                    <input type="text" name="mission_badge" class="admin-input" value="{{ $settings['mission_badge'] ?? 'DIVINGEMS PHILOSOPHY' }}">
                </div>
            </div>
        </div>

        <!-- 2. THE THREE SACRED VALUE PILLARS -->
        <div class="admin-card" style="margin-bottom: 24px;">
            <div style="margin-bottom: 18px; border-bottom: 1px solid #FAF7F2; padding-bottom: 12px;">
                <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; color: #141414; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <span>◆</span> The Three Value Pillars (स्तम्भ: Missions, Vision, Values)
                </h3>
                <div style="font-size: 12px; color: #78716C;">
                    Inspired by sacred awareness, intention, and Vedic science. Use voice dictation to speak directly in Hindi or English.
                </div>
            </div>

            <!-- Pillar 1: Missions -->
            <div style="background: #FAF7F2; border: 1px solid #EAE0CE; border-radius: 6px; padding: 18px; margin-bottom: 16px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 18px;">📋</span>
                        <strong style="font-size: 1.05rem; color: #141414;">Pillar 1: Missions (जागरूकता एवं नीयत)</strong>
                    </div>
                    <button type="button" class="btn-voice" onclick="startVoiceInput('p1_text', 'hi-IN')" style="font-size: 12px; padding: 4px 10px; border-radius: 4px; border: 1px solid #D4AF37; background: #FFF; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                        🎙️ बोलकर लिखें (Hindi Voice)
                    </button>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 14px;">
                    <div class="admin-form-group">
                        <label class="admin-label">Heading</label>
                        <input type="text" name="mission_p1_heading" class="admin-input" value="{{ $settings['mission_p1_heading'] ?? 'Missions' }}">
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Description (HTML allowed: &lt;strong&gt; for gold emphasis)</label>
                        <textarea id="p1_text" name="mission_p1_text" class="admin-textarea" rows="3">{{ $settings['mission_p1_text'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Pillar 2: Vision -->
            <div style="background: #FAF7F2; border: 1px solid #EAE0CE; border-radius: 6px; padding: 18px; margin-bottom: 16px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 18px;">🎯</span>
                        <strong style="font-size: 1.05rem; color: #141414;">Pillar 2: Vision (ऊर्जा एवं चेतना का विज्ञान)</strong>
                    </div>
                    <button type="button" class="btn-voice" onclick="startVoiceInput('p2_text', 'hi-IN')" style="font-size: 12px; padding: 4px 10px; border-radius: 4px; border: 1px solid #D4AF37; background: #FFF; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                        🎙️ बोलकर लिखें (Hindi Voice)
                    </button>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 14px;">
                    <div class="admin-form-group">
                        <label class="admin-label">Heading</label>
                        <input type="text" name="mission_p2_heading" class="admin-input" value="{{ $settings['mission_p2_heading'] ?? 'Vision' }}">
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Description (HTML allowed)</label>
                        <textarea id="p2_text" name="mission_p2_text" class="admin-textarea" rows="3">{{ $settings['mission_p2_text'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Pillar 3: Values -->
            <div style="background: #FAF7F2; border: 1px solid #EAE0CE; border-radius: 6px; padding: 18px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 18px;">💎</span>
                        <strong style="font-size: 1.05rem; color: #141414;">Pillar 3: Values (सत्य, करुणा, संतुलन)</strong>
                    </div>
                    <button type="button" class="btn-voice" onclick="startVoiceInput('p3_text', 'hi-IN')" style="font-size: 12px; padding: 4px 10px; border-radius: 4px; border: 1px solid #D4AF37; background: #FFF; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                        🎙️ बोलकर लिखें (Hindi Voice)
                    </button>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 14px;">
                    <div class="admin-form-group">
                        <label class="admin-label">Heading</label>
                        <input type="text" name="mission_p3_heading" class="admin-input" value="{{ $settings['mission_p3_heading'] ?? 'Values' }}">
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Description (HTML allowed)</label>
                        <textarea id="p3_text" name="mission_p3_text" class="admin-textarea" rows="3">{{ $settings['mission_p3_text'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. FOUR DIAMOND SHOWCASE GRAPHICS (45-DEGREE ROTATED COLLAGE) -->
        <div class="admin-card" style="margin-bottom: 24px;">
            <div style="margin-bottom: 18px; border-bottom: 1px solid #FAF7F2; padding-bottom: 12px;">
                <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; color: #141414; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <span>✨</span> Diamond Visual Showcase (45° रोटेटेड चतुष्कोणीय रत्न कोलाज)
                </h3>
                <div style="font-size: 12px; color: #78716C;">
                    The 4 sacred visual diamonds arranged in harmony: Vastu Mandala, Certified Crystals, Zodiac Wheel, and Vedic Numerology Matrix.
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <!-- Diamond 1: Vastu Mandala -->
                <div style="border: 1px solid #EAE0CE; border-radius: 6px; padding: 16px; background: #FAF7F2;">
                    <div style="display: flex; gap: 14px; align-items: center; margin-bottom: 12px;">
                        <div style="width: 70px; height: 70px; border-radius: 6px; overflow: hidden; border: 2px solid #D4AF37; flex-shrink: 0; background: #000;">
                            <img src="{{ asset($settings['mission_diamond_1_img'] ?? 'images/about/vastu-purusha-mandala.jpg') }}" alt="Diamond 1" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div>
                            <strong style="color: #141414; font-size: 0.95rem;">Diamond 1: Top (Vastu Mandala)</strong>
                            <div style="font-size: 11px; color: #78716C;">Coordinates: Top Center</div>
                        </div>
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Badge Label</label>
                        <input type="text" name="mission_diamond_1_badge" class="admin-input" value="{{ $settings['mission_diamond_1_badge'] ?? 'VASTU MANDALA' }}">
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Hover Title</label>
                        <input type="text" name="mission_diamond_1_title" class="admin-input" value="{{ $settings['mission_diamond_1_title'] ?? 'Vastu Purusha Mandala & Sacred Geometry' }}">
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Upload New Photo</label>
                        <input type="file" name="diamond_1_file" class="admin-input" accept="image/*">
                        <input type="hidden" name="mission_diamond_1_img" value="{{ $settings['mission_diamond_1_img'] ?? 'images/about/vastu-purusha-mandala.jpg' }}">
                    </div>
                </div>

                <!-- Diamond 2: Natural Gemstones -->
                <div style="border: 1px solid #EAE0CE; border-radius: 6px; padding: 16px; background: #FAF7F2;">
                    <div style="display: flex; gap: 14px; align-items: center; margin-bottom: 12px;">
                        <div style="width: 70px; height: 70px; border-radius: 6px; overflow: hidden; border: 2px solid #D4AF37; flex-shrink: 0; background: #000;">
                            <img src="{{ asset($settings['mission_diamond_2_img'] ?? 'images/about/loose-gemstones-crystals.jpg') }}" alt="Diamond 2" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div>
                            <strong style="color: #141414; font-size: 0.95rem;">Diamond 2: Center-Left (Gemstones)</strong>
                            <div style="font-size: 11px; color: #78716C;">Coordinates: Center Left</div>
                        </div>
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Badge Label</label>
                        <input type="text" name="mission_diamond_2_badge" class="admin-input" value="{{ $settings['mission_diamond_2_badge'] ?? 'NATURAL GEMSTONES' }}">
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Hover Title</label>
                        <input type="text" name="mission_diamond_2_title" class="admin-input" value="{{ $settings['mission_diamond_2_title'] ?? 'Certified Natural Gemstones & Crystals' }}">
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Upload New Photo</label>
                        <input type="file" name="diamond_2_file" class="admin-input" accept="image/*">
                        <input type="hidden" name="mission_diamond_2_img" value="{{ $settings['mission_diamond_2_img'] ?? 'images/about/loose-gemstones-crystals.jpg' }}">
                    </div>
                </div>

                <!-- Diamond 3: Astrology Wheel -->
                <div style="border: 1px solid #EAE0CE; border-radius: 6px; padding: 16px; background: #FAF7F2;">
                    <div style="display: flex; gap: 14px; align-items: center; margin-bottom: 12px;">
                        <div style="width: 70px; height: 70px; border-radius: 6px; overflow: hidden; border: 2px solid #D4AF37; flex-shrink: 0; background: #000;">
                            <img src="{{ asset($settings['mission_diamond_3_img'] ?? 'images/about/astrology-zodiac-wheel.jpg') }}" alt="Diamond 3" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div>
                            <strong style="color: #141414; font-size: 0.95rem;">Diamond 3: Right (Zodiac Astrology)</strong>
                            <div style="font-size: 11px; color: #78716C;">Coordinates: Primary Right (Large)</div>
                        </div>
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Badge Label</label>
                        <input type="text" name="mission_diamond_3_badge" class="admin-input" value="{{ $settings['mission_diamond_3_badge'] ?? 'ZODIAC HARMONY' }}">
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Hover Title</label>
                        <input type="text" name="mission_diamond_3_title" class="admin-input" value="{{ $settings['mission_diamond_3_title'] ?? 'Zodiac Astrology & Planetary Harmonies' }}">
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Upload New Photo</label>
                        <input type="file" name="diamond_3_file" class="admin-input" accept="image/*">
                        <input type="hidden" name="mission_diamond_3_img" value="{{ $settings['mission_diamond_3_img'] ?? 'images/about/astrology-zodiac-wheel.jpg' }}">
                    </div>
                </div>

                <!-- Diamond 4: Vedic Numerology -->
                <div style="border: 1px solid #EAE0CE; border-radius: 6px; padding: 16px; background: #FAF7F2;">
                    <div style="display: flex; gap: 14px; align-items: center; margin-bottom: 12px;">
                        <div style="width: 70px; height: 70px; border-radius: 6px; overflow: hidden; border: 2px solid #D4AF37; flex-shrink: 0; background: #000;">
                            <img src="{{ asset($settings['mission_diamond_4_img'] ?? 'images/about/numerology-sacred-matrix.jpg') }}" alt="Diamond 4" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div>
                            <strong style="color: #141414; font-size: 0.95rem;">Diamond 4: Bottom (Vedic Numerology)</strong>
                            <div style="font-size: 11px; color: #78716C;">Coordinates: Bottom Center</div>
                        </div>
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Badge Label</label>
                        <input type="text" name="mission_diamond_4_badge" class="admin-input" value="{{ $settings['mission_diamond_4_badge'] ?? 'VEDIC NUMEROLOGY' }}">
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Hover Title</label>
                        <input type="text" name="mission_diamond_4_title" class="admin-input" value="{{ $settings['mission_diamond_4_title'] ?? 'Sacred Vedic Numerology Yantra' }}">
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Upload New Photo</label>
                        <input type="file" name="diamond_4_file" class="admin-input" accept="image/*">
                        <input type="hidden" name="mission_diamond_4_img" value="{{ $settings['mission_diamond_4_img'] ?? 'images/about/numerology-sacred-matrix.jpg' }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- SUBMIT BAR -->
        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 20px; margin-bottom: 40px;">
            <a href="{{ route('admin.dashboard') }}" class="btn-admin-white">Cancel</a>
            <button type="submit" class="btn-admin-gold" style="padding: 12px 30px; font-size: 1rem;">
                💾 Save All Changes (अपडेट करें)
            </button>
        </div>
    </form>

    <script>
        // Web Speech API Voice Dictation
        function startVoiceInput(targetId, lang) {
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            if (!SpeechRecognition) {
                alert('आपके ब्राउज़र में वॉइस टाइपिंग समर्थित नहीं है। कृपया Google Chrome का उपयोग करें।');
                return;
            }

            const recognition = new SpeechRecognition();
            recognition.lang = lang || 'hi-IN';
            recognition.continuous = false;
            recognition.interimResults = false;

            const target = document.getElementById(targetId);
            const btn = event.currentTarget;
            const originalText = btn.innerHTML;
            btn.innerHTML = '🔴 सुन रहा हूँ... बोलिए (Listening)';
            btn.style.background = '#FEE2E2';
            btn.style.borderColor = '#EF4444';

            recognition.onresult = function(event) {
                const transcript = event.results[0][0].transcript;
                if (target.value) {
                    target.value += ' ' + transcript;
                } else {
                    target.value = transcript;
                }
            };

            recognition.onerror = function(event) {
                console.error('Speech recognition error:', event.error);
                alert('वॉइस इनपुट त्रुटि: ' + event.error);
            };

            recognition.onend = function() {
                btn.innerHTML = originalText;
                btn.style.background = '#FFF';
                btn.style.borderColor = '#D4AF37';
            };

            recognition.start();
        }
    </script>

@endsection
