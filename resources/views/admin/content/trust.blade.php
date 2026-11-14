@extends('layouts.admin')

@section('title', 'Trust & Proof Banners Manager — DIVINGEMS Admin')
@section('breadcrumb', 'Content / Trust & Proof Banners')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Trust & Proof Banners Manager</h1>
            <p class="admin-page-sub">विश्वास एवं प्रामाणिकता प्रबंधक: Configure the continuous sliding trust ticker, 4-pillar authenticity badges, laboratory certification showcase, and Vedic energization proof.</p>
        </div>
        <div class="admin-header-buttons" style="display: flex; gap: 10px;">
            <a href="{{ route('home') }}" target="_blank" class="btn-admin-white" style="display: inline-flex; align-items: center; gap: 6px;">
                👁 Preview Live Homepage ↗
            </a>
            <button type="button" onclick="document.getElementById('trustBannersForm').submit()" class="btn-admin-gold" style="display: inline-flex; align-items: center; gap: 6px;">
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

    <form id="trustBannersForm" action="{{ route('admin.trust.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- 1. BANNER MOTION & PLAYBACK CONTROLS (चलने वाला स्लाइडर / RUNNING TICKER) -->
        <div class="admin-card" style="margin-bottom: 24px; border: 1.5px solid #D4AF37;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #FAF7F2; padding-bottom: 12px; flex-wrap: wrap; gap: 10px;">
                <div>
                    <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; color: #141414; margin: 0; display: flex; align-items: center; gap: 8px;">
                        <span>🛡️</span> Trust Banner Motion & Playback Engine (चलने वाला स्लाइडर)
                    </h3>
                    <div style="font-size: 12px; color: #78716C;">
                        Choose whether the trust badges continuously slide across the screen (स्मूथ स्लाइडिंग टिकर) or display as a static 4-column luxury grid.
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 700; color: #15803D; cursor: pointer; background: #DCFCE7; padding: 6px 12px; border-radius: 4px; border: 1px solid #86EFAC;">
                        <input type="checkbox" name="is_visible" value="1" {{ ($section->is_visible ?? true) ? 'checked' : '' }}>
                        Active on Homepage
                    </label>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1.2fr 1fr 1fr; gap: 20px;">
                <div class="admin-form-group">
                    <label class="admin-label">Banner Motion Mode</label>
                    <select name="motion_mode" class="admin-select" id="motionModeSelect" onchange="toggleMotionPreview(this.value)">
                        <option value="marquee" {{ ($settings['motion_mode'] ?? 'marquee') === 'marquee' ? 'selected' : '' }}>
                            🔄 Continuous Sliding Marquee (चलने वाला स्लाइडर / Infinite Loop)
                        </option>
                        <option value="grid" {{ ($settings['motion_mode'] ?? '') === 'grid' ? 'selected' : '' }}>
                            ⏹️ Static 4-Column Luxury Grid (स्थिर 4 कॉलम)
                        </option>
                    </select>
                    <p style="font-size: 11px; color: #78716C; margin-top: 4px;">
                        Marquee mode keeps badges gliding smoothly from right to left across all screens.
                    </p>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Sliding Speed (Seconds per cycle)</label>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <input type="range" name="ticker_speed" id="speedSlider" min="15" max="50" step="1" value="{{ $settings['ticker_speed'] ?? '26' }}" oninput="document.getElementById('speedVal').textContent = this.value + 's'; updatePreviewSpeed(this.value)" style="flex: 1; accent-color: #D4AF37;">
                        <span id="speedVal" style="font-family: monospace; font-size: 13px; font-weight: 700; width: 40px;">{{ $settings['ticker_speed'] ?? '26' }}s</span>
                    </div>
                    <p style="font-size: 11px; color: #78716C; margin-top: 4px;">Lower = faster slide; Higher = gentle relaxed glide.</p>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Interactive Behavior</label>
                    <div style="margin-top: 8px;">
                        <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer;">
                            <input type="checkbox" name="pause_on_hover" value="1" {{ ($settings['pause_on_hover'] ?? '1') == '1' ? 'checked' : '' }}>
                            <span>Pause sliding on cursor hover (माउस रखने पर रुके)</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. SECTION TITLES & TAGLINE -->
        <div class="admin-card" style="margin-bottom: 24px;">
            <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; color: #141414; margin-bottom: 16px;">
                Header Copy & Subtitle (द्विभाषी शीर्षक)
            </h3>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                <div class="admin-form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                        <label class="admin-label" style="margin: 0;">Badge Tag</label>
                    </div>
                    <input type="text" name="badge_text" value="{{ old('badge_text', $section->badge_text ?? '100% VERIFIED AUTHENTICITY') }}" class="admin-input">
                </div>

                <div class="admin-form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                        <label class="admin-label" style="margin: 0;">Section Title (English)</label>
                        <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#sectionTitleInput', 'en')">🎤 Voice</button>
                    </div>
                    <input type="text" name="section_title" id="sectionTitleInput" value="{{ old('section_title', $section->title ?? 'The DIVINGEMS Promise') }}" class="admin-input" required>
                </div>

                <div class="admin-form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                        <label class="admin-label" style="margin: 0;">Section Subtitle / Tagline</label>
                        <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#sectionSubInput', 'en')">🎤 Voice</button>
                    </div>
                    <input type="text" name="section_subtitle" id="sectionSubInput" value="{{ old('section_subtitle', $section->subtitle ?? 'Pure integrity in every gem, crystal and sacred design') }}" class="admin-input">
                </div>
            </div>
        </div>

        <!-- 3. TRUST BADGES STRIP EDITOR (4 CORE PILLARS) -->
        <div class="admin-card" style="margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #FAF7F2; padding-bottom: 10px;">
                <div>
                    <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; color: #141414; margin: 0;">
                        4 Pillars of Authenticity (ट्रस्ट बैज कार्ड्स)
                    </h3>
                    <div style="font-size: 12px; color: #78716C;">
                        These badges glide across the continuous sliding banner. Edit icons, bilingual titles, and descriptions.
                    </div>
                </div>
                <button type="button" class="btn-admin-white" onclick="addNewBadgeRow()" style="font-size: 11px; padding: 5px 12px;">
                    + Add Another Trust Badge
                </button>
            </div>

            <div id="trustBadgesList" style="display: flex; flex-direction: column; gap: 14px;">
                @php
                    $badges = $section->content_data['badges'] ?? [
                        ['icon' => '💎', 'title' => '100% Certified Natural', 'title_hindi' => '100% प्रमाणित प्राकृतिक', 'desc' => 'Cambay Gem Lab tested & verified', 'desc_hindi' => 'कैम्बे जेम लैब द्वारा परीक्षित एवं प्रमाणित'],
                        ['icon' => '✨', 'title' => 'Energized by Experts', 'title_hindi' => 'वैदिक प्राण प्रतिष्ठित', 'desc' => 'Vedic mantra cleansed before dispatch', 'desc_hindi' => 'पवित्र गंगाजल व वैदिक मंत्रों से अभिमंत्रित'],
                        ['icon' => '📦', 'title' => 'Free Express Delivery', 'title_hindi' => 'सुरक्षित एवं निःशुल्क डिलीवरी', 'desc' => 'Insured courier across India on ₹2000+', 'desc_hindi' => 'पूरे भारत में बीमायुक्त सुरक्षित कूरियर'],
                        ['icon' => '🛡️', 'title' => 'Authenticity Guarantee', 'title_hindi' => 'आजीवन शुद्धता गारंटी', 'desc' => 'Lifetime purity & 7-day hassle-free returns', 'desc_hindi' => 'लाइफटाइम शुद्धता और 7-दिवसीय आसान वापसी']
                    ];
                @endphp

                @foreach($badges as $idx => $b)
                    <div class="badge-item-card" style="background: #FFFDF9; border: 1px solid #EAE0CE; border-radius: 6px; padding: 14px 16px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; border-bottom: 1px dashed #EAE0CE; padding-bottom: 8px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="font-size: 11px; font-weight: 700; background: #141414; color: #D4AF37; padding: 2px 7px; border-radius: 3px;">
                                    BADGE #{{ $idx + 1 }}
                                </span>
                                <strong style="font-size: 13px; color: #141414;">{{ $b['title'] ?? 'Trust Pillar' }}</strong>
                            </div>
                            <button type="button" onclick="this.closest('.badge-item-card').remove(); updateLivePreview();" style="background: none; border: none; color: #DC2626; cursor: pointer; font-size: 12px; font-weight: 600;">
                                ✕ Delete Badge
                            </button>
                        </div>

                        <div style="display: grid; grid-template-columns: 80px 1.5fr 1.5fr 2fr 2fr; gap: 12px; align-items: start;">
                            <!-- Icon -->
                            <div>
                                <label class="admin-label" style="font-size: 11px;">Icon / Emoji</label>
                                <input type="text" name="badges[{{ $idx }}][icon]" value="{{ $b['icon'] ?? '💎' }}" class="admin-input" style="text-align: center; font-size: 18px; padding: 6px;" oninput="updateLivePreview()">
                            </div>

                            <!-- Title English -->
                            <div>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2px;">
                                    <label class="admin-label" style="font-size: 11px; margin: 0;">Title (Eng) *</label>
                                    <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#bTitleEng_{{ $idx }}', 'en')" style="font-size: 9px; padding: 1px 4px;">🎤</button>
                                </div>
                                <input type="text" name="badges[{{ $idx }}][title]" id="bTitleEng_{{ $idx }}" value="{{ $b['title'] ?? '' }}" class="admin-input" style="font-size: 12px; padding: 6px 8px;" required oninput="updateLivePreview()">
                            </div>

                            <!-- Title Hindi -->
                            <div>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2px;">
                                    <label class="admin-label" style="font-size: 11px; margin: 0;">Title (हिन्दी)</label>
                                    <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#bTitleHi_{{ $idx }}')" style="font-size: 9px; padding: 1px 4px;">🎤</button>
                                </div>
                                <input type="text" name="badges[{{ $idx }}][title_hindi]" id="bTitleHi_{{ $idx }}" value="{{ $b['title_hindi'] ?? '' }}" class="admin-input" style="font-size: 12px; padding: 6px 8px;" oninput="updateLivePreview()">
                            </div>

                            <!-- Desc English -->
                            <div>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2px;">
                                    <label class="admin-label" style="font-size: 11px; margin: 0;">Description (Eng)</label>
                                    <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#bDescEng_{{ $idx }}', 'en')" style="font-size: 9px; padding: 1px 4px;">🎤</button>
                                </div>
                                <input type="text" name="badges[{{ $idx }}][desc]" id="bDescEng_{{ $idx }}" value="{{ $b['desc'] ?? '' }}" class="admin-input" style="font-size: 12px; padding: 6px 8px;" oninput="updateLivePreview()">
                            </div>

                            <!-- Desc Hindi -->
                            <div>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2px;">
                                    <label class="admin-label" style="font-size: 11px; margin: 0;">Description (हिन्दी)</label>
                                    <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#bDescHi_{{ $idx }}')" style="font-size: 9px; padding: 1px 4px;">🎤</button>
                                </div>
                                <input type="text" name="badges[{{ $idx }}][desc_hindi]" id="bDescHi_{{ $idx }}" value="{{ $b['desc_hindi'] ?? '' }}" class="admin-input" style="font-size: 12px; padding: 6px 8px;" oninput="updateLivePreview()">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 4. LABORATORY CERTIFICATE & PROOF BANNER (लैब सर्टिफिकेशन प्रमाण बैनर) -->
        <div class="admin-card" style="margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #FAF7F2; padding-bottom: 10px;">
                <div>
                    <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; color: #141414; margin: 0;">
                        🔬 Laboratory Certification Showcase Banner
                    </h3>
                    <div style="font-size: 12px; color: #78716C;">
                        Features the Cambay Gemological Laboratory Seal, QR authenticity certificate, and testing standards.
                    </div>
                </div>
                <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; color: #15803D; cursor: pointer; background: #DCFCE7; padding: 5px 10px; border-radius: 4px;">
                    <input type="checkbox" name="lab_proof_active" value="1" {{ ($settings['lab_proof_active'] ?? '1') == '1' ? 'checked' : '' }}>
                    Show Lab Proof Banner
                </label>
            </div>

            <div style="display: grid; grid-template-columns: 280px 1fr; gap: 24px; align-items: start;">
                <!-- Certificate Artwork / Photo Preview -->
                <div>
                    <div style="width: 100%; height: 200px; border-radius: 6px; overflow: hidden; background: #FAF7F2; border: 1px solid #EAE0CE; margin-bottom: 10px; display: flex; align-items: center; justify-content: center;">
                        <img id="labProofPreviewImg" src="{{ asset($settings['lab_proof_image'] ?? 'images/products/scorpio-bracelet-card.png') }}" alt="Lab Certificate" style="width: 100%; height: 100%; object-fit: contain; background: #FFF;">
                    </div>
                    <input type="hidden" name="lab_proof_image" id="labProofImageInput" value="{{ $settings['lab_proof_image'] ?? 'images/products/scorpio-bracelet-card.png' }}">
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <button type="button" class="btn-admin-gold" style="font-size: 11px; padding: 6px 10px; justify-content: center;" onclick="openMediaPicker('#labProofImageInput', '#labProofPreviewImg')">
                            🖼 Pick Certificate from Library
                        </button>
                        <label class="btn-admin-white" style="font-size: 11px; padding: 6px 10px; justify-content: center; cursor: pointer; display: flex; align-items: center; gap: 4px;">
                            📁 Upload New Photo
                            <input type="file" name="lab_proof_image_file" accept="image/*" style="display: none;" onchange="previewLocalProofImage(this, '#labProofPreviewImg')">
                        </label>
                    </div>
                </div>

                <!-- Text Content -->
                <div>
                    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 14px; margin-bottom: 12px;">
                        <div class="admin-form-group">
                            <label class="admin-label">Lab Badge Text</label>
                            <input type="text" name="lab_proof_badge" value="{{ $settings['lab_proof_badge'] ?? 'GOVT REGISTERED GEMOLOGICAL LAB' }}" class="admin-input" style="font-size: 12px;">
                        </div>

                        <div class="admin-form-group">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                <label class="admin-label" style="margin: 0;">Certificate Headline (English)</label>
                                <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#labProofTitle', 'en')">🎤 Voice</button>
                            </div>
                            <input type="text" name="lab_proof_title" id="labProofTitle" value="{{ $settings['lab_proof_title'] ?? 'Cambay Gemological Laboratory Seal & Report' }}" class="admin-input" style="font-size: 12px;">
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <label class="admin-label" style="margin: 0;">Headline (हिन्दी)</label>
                            <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#labProofTitleHi')">🎤 बोलें</button>
                        </div>
                        <input type="text" name="lab_proof_title_hindi" id="labProofTitleHi" value="{{ $settings['lab_proof_title_hindi'] ?? 'कैम्बे जेमोलॉजिकल लैबोरेटरी सील एवं रिपोर्ट' }}" class="admin-input" style="font-size: 12px;">
                    </div>

                    <div class="admin-form-group" style="margin-bottom: 0;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <label class="admin-label" style="margin: 0;">Proof Description & Testing Scope</label>
                            <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#labProofDesc', 'en')">🎤 Voice</button>
                        </div>
                        <textarea name="lab_proof_desc" id="labProofDesc" class="admin-textarea" rows="3" style="font-size: 12px; line-height: 1.5;">{{ $settings['lab_proof_desc'] ?? 'Every natural gemstone, crystal bracelet and sacred mala is accompanied by an individual laboratory identification report with QR verification seal.' }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. VEDIC RITUAL & ENERGIZATION PROOF BANNER -->
        <div class="admin-card" style="margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #FAF7F2; padding-bottom: 10px;">
                <div>
                    <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; color: #141414; margin: 0;">
                        🕉️ Vedic Purification & Energization Banner
                    </h3>
                    <div style="font-size: 12px; color: #78716C;">
                        Highlight the sacred Gangajal, Himalayan pink rock salt, and sandalwood dhoop cleansing process.
                    </div>
                </div>
                <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; color: #15803D; cursor: pointer; background: #DCFCE7; padding: 5px 10px; border-radius: 4px;">
                    <input type="checkbox" name="vedic_proof_active" value="1" {{ ($settings['vedic_proof_active'] ?? '1') == '1' ? 'checked' : '' }}>
                    Show Vedic Cleansing Banner
                </label>
            </div>

            <div style="display: grid; grid-template-columns: 280px 1fr; gap: 24px; align-items: start;">
                <!-- Vedic Artwork Preview -->
                <div>
                    <div style="width: 100%; height: 200px; border-radius: 6px; overflow: hidden; background: #FAF7F2; border: 1px solid #EAE0CE; margin-bottom: 10px; display: flex; align-items: center; justify-content: center;">
                        <img id="vedicProofPreviewImg" src="{{ asset($settings['vedic_proof_image'] ?? 'images/blog/home-peaceful-ritual.png') }}" alt="Vedic Ritual" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <input type="hidden" name="vedic_proof_image" id="vedicProofImageInput" value="{{ $settings['vedic_proof_image'] ?? 'images/blog/home-peaceful-ritual.png' }}">
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <button type="button" class="btn-admin-gold" style="font-size: 11px; padding: 6px 10px; justify-content: center;" onclick="openMediaPicker('#vedicProofImageInput', '#vedicProofPreviewImg')">
                            🖼 Pick Photo from Library
                        </button>
                        <label class="btn-admin-white" style="font-size: 11px; padding: 6px 10px; justify-content: center; cursor: pointer; display: flex; align-items: center; gap: 4px;">
                            📁 Upload New Photo
                            <input type="file" name="vedic_proof_image_file" accept="image/*" style="display: none;" onchange="previewLocalProofImage(this, '#vedicProofPreviewImg')">
                        </label>
                    </div>
                </div>

                <!-- Text Content -->
                <div>
                    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 14px; margin-bottom: 12px;">
                        <div class="admin-form-group">
                            <label class="admin-label">Vedic Badge Tag</label>
                            <input type="text" name="vedic_proof_badge" value="{{ $settings['vedic_proof_badge'] ?? 'SACRED VEDIC PURIFICATION' }}" class="admin-input" style="font-size: 12px;">
                        </div>

                        <div class="admin-form-group">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                <label class="admin-label" style="margin: 0;">Ritual Headline (English)</label>
                                <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#vedicProofTitle', 'en')">🎤 Voice</button>
                            </div>
                            <input type="text" name="trust_vedic_proof_title" id="vedicProofTitle" value="{{ $settings['vedic_proof_title'] ?? 'Resting Upon Himalayan Salt & Sandalwood Cleansing' }}" class="admin-input" style="font-size: 12px;">
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <label class="admin-label" style="margin: 0;">Ritual Headline (हिन्दी)</label>
                            <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#vedicProofTitleHi')">🎤 बोलें</button>
                        </div>
                        <input type="text" name="trust_vedic_proof_title_hindi" id="vedicProofTitleHi" value="{{ $settings['vedic_proof_title_hindi'] ?? 'हिमालयन सेंधा नमक व चंदन धूप से शुद्धिकरण' }}" class="admin-input" style="font-size: 12px;">
                    </div>

                    <div class="admin-form-group" style="margin-bottom: 0;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <label class="admin-label" style="margin: 0;">Purification Description</label>
                            <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#vedicProofDesc', 'en')">🎤 Voice</button>
                        </div>
                        <textarea name="trust_vedic_proof_desc" id="vedicProofDesc" class="admin-textarea" rows="3" style="font-size: 12px; line-height: 1.5;">{{ $settings['vedic_proof_desc'] ?? 'Each sacred design undergoes traditional Panchamrit / Gangajal sanctification and is energized before being dispatch-sealed.' }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- 6. TRUST PROOF COUNTERS & METRICS -->
        <div class="admin-card" style="margin-bottom: 24px;">
            <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; color: #141414; margin-bottom: 16px;">
                📊 Proof Metrics & Trust Statistics (विश्वसनीयता के आंकड़े)
            </h3>

            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;">
                <div class="admin-form-group" style="margin-bottom: 0;">
                    <label class="admin-label">Blessed Patrons</label>
                    <input type="text" name="stat_patrons" value="{{ $settings['stat_patrons'] ?? '15,000+' }}" class="admin-input" style="font-weight: 700; color: #8A6D1C;">
                </div>

                <div class="admin-form-group" style="margin-bottom: 0;">
                    <label class="admin-label">Average Rating</label>
                    <input type="text" name="stat_rating" value="{{ $settings['stat_rating'] ?? '4.9/5 ★' }}" class="admin-input" style="font-weight: 700; color: #8A6D1C;">
                </div>

                <div class="admin-form-group" style="margin-bottom: 0;">
                    <label class="admin-label">Offline Heritage</label>
                    <input type="text" name="stat_legacy" value="{{ $settings['stat_legacy'] ?? '12+ Years Offline' }}" class="admin-input" style="font-weight: 700; color: #8A6D1C;">
                </div>

                <div class="admin-form-group" style="margin-bottom: 0;">
                    <label class="admin-label">Laboratory Guarantee</label>
                    <input type="text" name="stat_certified" value="{{ $settings['stat_certified'] ?? '100% Lab Tested' }}" class="admin-input" style="font-weight: 700; color: #8A6D1C;">
                </div>
            </div>
        </div>

        <!-- 7. REAL-TIME LIVE PREVIEW OF RUNNING SLIDER -->
        <div class="admin-card" style="margin-bottom: 30px; background: #FAF7F2; border: 1.5px solid #D4AF37;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                <h4 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.25rem; margin: 0; color: #141414; display: flex; align-items: center; gap: 8px;">
                    <span>⚡</span> Live Running Ticker Preview (वेबसाइट पर ऐसा दिखेगा)
                </h4>
                <span style="font-size: 11px; background: #D4AF37; color: #141414; font-weight: 700; padding: 2px 8px; border-radius: 10px;">
                    Live Animation Active
                </span>
            </div>

            <!-- Preview Outer Frame -->
            <div style="background: #F4EFE6; border: 1px solid #E2D7C3; border-radius: 6px; padding: 24px 0; overflow: hidden; position: relative;">
                <div id="liveTickerTrack" style="display: flex; gap: 24px; width: max-content; animation: previewMarquee {{ $settings['ticker_speed'] ?? '26' }}s linear infinite;">
                    <!-- Badges repeated for infinite smooth loop -->
                    @for($loopIdx = 0; $loopIdx < 2; $loopIdx++)
                        @foreach($badges as $b)
                            <div class="preview-badge-pill" style="display: flex; align-items: center; gap: 12px; background: #FFFFFF; padding: 10px 18px; border-radius: 30px; border: 1px solid #D8C7A5; box-shadow: 0 2px 6px rgba(0,0,0,0.04); flex-shrink: 0;">
                                <div style="width: 36px; height: 36px; border-radius: 50%; background: #FAF7F2; border: 1px solid #D4AF37; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                                    {{ $b['icon'] ?? '💎' }}
                                </div>
                                <div>
                                    <div style="font-weight: 700; font-size: 13px; color: #141414;">{{ $b['title'] ?? '' }}</div>
                                    <div style="font-size: 11px; color: #78716C;">{{ $b['desc'] ?? '' }}</div>
                                </div>
                            </div>
                        @endforeach
                    @endfor
                </div>
            </div>
        </div>

        <!-- Sticky Submit Footer -->
        <div style="position: sticky; bottom: 20px; z-index: 50; background: rgba(20, 20, 20, 0.95); backdrop-filter: blur(8px); padding: 14px 24px; border-radius: 8px; border: 1px solid #D4AF37; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
            <div style="color: #FAF7F2; font-size: 13px;">
                <strong style="color: #D4AF37;">Ready to apply changes?</strong> All trust badges, certificates, and motion speeds will update live on the homepage.
            </div>
            <button type="submit" class="btn-admin-gold" style="padding: 10px 24px; font-weight: 700; font-size: 0.95rem;">
                💾 Save Trust & Proof Banners
            </button>
        </div>

    </form>

    <style>
        @keyframes previewMarquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
    </style>

    <script>
        function updatePreviewSpeed(val) {
            const track = document.getElementById('liveTickerTrack');
            if (track) {
                track.style.animationDuration = val + 's';
            }
        }

        function toggleMotionPreview(val) {
            const track = document.getElementById('liveTickerTrack');
            if (!track) return;
            if (val === 'grid') {
                track.style.animation = 'none';
                track.style.width = '100%';
                track.style.justifyContent = 'space-around';
                track.style.flexWrap = 'wrap';
            } else {
                const speed = document.getElementById('speedSlider').value || 26;
                track.style.animation = `previewMarquee ${speed}s linear infinite`;
                track.style.width = 'max-content';
                track.style.justifyContent = 'flex-start';
                track.style.flexWrap = 'nowrap';
            }
        }

        function previewLocalProofImage(input, previewSelector) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.querySelector(previewSelector);
                    if (img) img.src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function addNewBadgeRow() {
            const list = document.getElementById('trustBadgesList');
            const newIdx = list.querySelectorAll('.badge-item-card').length;
            const card = document.createElement('div');
            card.className = 'badge-item-card';
            card.style.cssText = 'background: #FFFDF9; border: 1px solid #EAE0CE; border-radius: 6px; padding: 14px 16px;';
            card.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; border-bottom: 1px dashed #EAE0CE; padding-bottom: 8px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 11px; font-weight: 700; background: #141414; color: #D4AF37; padding: 2px 7px; border-radius: 3px;">
                            BADGE #${newIdx + 1}
                        </span>
                        <strong style="font-size: 13px; color: #141414;">New Trust Pillar</strong>
                    </div>
                    <button type="button" onclick="this.closest('.badge-item-card').remove();" style="background: none; border: none; color: #DC2626; cursor: pointer; font-size: 12px; font-weight: 600;">
                        ✕ Delete Badge
                    </button>
                </div>

                <div style="display: grid; grid-template-columns: 80px 1.5fr 1.5fr 2fr 2fr; gap: 12px; align-items: start;">
                    <div>
                        <label class="admin-label" style="font-size: 11px;">Icon / Emoji</label>
                        <input type="text" name="badges[${newIdx}][icon]" value="🛡️" class="admin-input" style="text-align: center; font-size: 18px; padding: 6px;">
                    </div>
                    <div>
                        <label class="admin-label" style="font-size: 11px;">Title (Eng) *</label>
                        <input type="text" name="badges[${newIdx}][title]" value="Certified Authenticity" class="admin-input" style="font-size: 12px; padding: 6px 8px;" required>
                    </div>
                    <div>
                        <label class="admin-label" style="font-size: 11px;">Title (हिन्दी)</label>
                        <input type="text" name="badges[${newIdx}][title_hindi]" value="प्रमाणित शुद्धता" class="admin-input" style="font-size: 12px; padding: 6px 8px;">
                    </div>
                    <div>
                        <label class="admin-label" style="font-size: 11px;">Description (Eng)</label>
                        <input type="text" name="badges[${newIdx}][desc]" value="Tested by certified gemologists" class="admin-input" style="font-size: 12px; padding: 6px 8px;">
                    </div>
                    <div>
                        <label class="admin-label" style="font-size: 11px;">Description (हिन्दी)</label>
                        <input type="text" name="badges[${newIdx}][desc_hindi]" value="विशेषज्ञों द्वारा परीक्षित" class="admin-input" style="font-size: 12px; padding: 6px 8px;">
                    </div>
                </div>
            `;
            list.appendChild(card);
        }
    </script>

@endsection
