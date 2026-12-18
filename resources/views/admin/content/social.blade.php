@extends('layouts.admin')

@section('title', 'Social Media Management & Post Generator — DIVINGEMS Admin')
@section('breadcrumb', 'Content / Social Media Hub')

@section('content')

    <div class="admin-header-row">
        <div>
            <div style="display: inline-block; background: #FAF9F6; border: 1px solid #D4AF37; color: #8A6D1C; font-size: 11px; font-weight: 600; padding: 2px 10px; border-radius: 20px; margin-bottom: 6px;">
                Social Media Hub & 1-Click Post Generator
            </div>
            <h1 class="admin-page-title">Social Media Management & Post Generator</h1>
            <p class="admin-page-sub">Manage social links, create new posts, and publish with 1-click from one place.</p>
        </div>
        <div class="admin-header-buttons" style="display: flex; gap: 10px;">
            <button type="button" class="btn-admin-white" style="display: inline-flex; align-items: center; gap: 6px;" onclick="syncChannels()">
                🔄 Sync Official Channels
            </button>
            <a href="{{ route('home') }}#community" target="_blank" class="btn-admin-gold" style="display: inline-flex; align-items: center; gap: 6px;">
                View Live Social Page (/social) ↗
            </a>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Top Navigation Tabs matching Screenshot 4 -->
    <div style="display: flex; gap: 10px; margin-bottom: 24px; flex-wrap: wrap;">
        <button type="button" class="btn-admin-white active-tab" id="tabPostGenBtn" onclick="switchSocialTab('post_generator')" style="font-size: 13px; padding: 8px 18px; background: #141414; color: #D4AF37; border-color: #141414;">
            ✍ 1-Click Post Generator
        </button>
        <button type="button" class="btn-admin-white" id="tabProfileLinksBtn" onclick="switchSocialTab('profile_links')" style="font-size: 13px; padding: 8px 18px;">
            🔗 Profile Links
        </button>
        <button type="button" class="btn-admin-white" id="tabConnectBoxesBtn" onclick="switchSocialTab('connect_boxes')" style="font-size: 13px; padding: 8px 18px;">
            📦 Homepage Connect Boxes
        </button>
        <button type="button" class="btn-admin-white" id="tabHistoryBtn" onclick="switchSocialTab('post_history')" style="font-size: 13px; padding: 8px 18px;">
            📜 Post History ({{ count($postHistory ?? []) }})
        </button>
    </div>

    <!-- 1-Click Post Generator Section (Screenshot 4) -->
    <div id="sectionPostGenerator" style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 30px;">
        <!-- Left: Create New Social Post -->
        <div class="admin-card" style="border: 1.5px solid #EAE0CE;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #141414; margin: 0;">
                    ✦ Create New Social Post
                </h3>
                <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#postCaptionInput', 'hi')" title="Speak post caption">
                    🎤 बोलकर लिखें
                </button>
            </div>
            <p style="font-size: 0.82rem; color: #78716C; margin-bottom: 18px;">Write once — Instantly publish across Facebook, Instagram, YouTube, X, and WhatsApp.</p>

            <form id="socialPostForm" onsubmit="event.preventDefault(); openShareModal();">
                <div class="admin-form-group">
                    <label class="admin-label">Post Title / Topic *</label>
                    <input type="text" id="postTitleInput" class="admin-input" placeholder="e.g. Pure Nepali Rudraksha: Sacred Healing & Spiritual Grounding" value="Pure Nepali Rudraksha: Sacred Healing & Spiritual Grounding" required oninput="updateSocialPreview()">
                </div>

                <!-- MULTI-PARAGRAPH CONTENT BUILDER (Multiple paragraph जोड़ने की सुविधा) -->
                <div class="admin-form-group" style="margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; flex-wrap: wrap; gap: 8px;">
                        <div>
                            <label class="admin-label" style="margin: 0; font-weight: 700; color: #141414; font-size: 0.95rem;">
                                Post Content / Body (Multi-Paragraph Builder) *
                            </label>
                            <div style="font-size: 11px; color: #78716C;">
                                अलग-अलग पैराग्राफ जोड़ें। प्रत्येक पैराग्राफ को बोलकर (`🎤 बोलें`) लिख सकते हैं।
                            </div>
                        </div>
                        <button type="button" class="btn-admin-gold" onclick="addNewParagraphBlock()" style="font-size: 11px; padding: 4px 10px; display: inline-flex; align-items: center; gap: 4px;">
                            <span>+</span> Add Paragraph
                        </button>
                    </div>

                    <!-- Dynamic Paragraph Cards Container -->
                    <div id="socialParagraphsContainer" style="display: flex; flex-direction: column; gap: 10px;">
                        <!-- Paragraph 1 -->
                        <div class="social-paragraph-block" style="background: #FFFDF9; border: 1.5px solid #EAE0CE; border-radius: 6px; padding: 10px 14px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                <span style="font-size: 10px; font-weight: 700; background: #141414; color: #D4AF37; padding: 2px 7px; border-radius: 3px;">
                                    PARAGRAPH #1 · Hook / पवित्र शुरुआत
                                </span>
                                <div style="display: flex; gap: 6px; align-items: center;">
                                    <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate(this.closest('.social-paragraph-block').querySelector('textarea'), 'hi')" style="font-size: 10px; padding: 2px 6px;">🎤 बोलें</button>
                                    <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate(this.closest('.social-paragraph-block').querySelector('textarea'), 'en')" style="font-size: 10px; padding: 2px 6px;">🎤 Voice</button>
                                </div>
                            </div>
                            <textarea class="admin-textarea social-para-textarea" rows="2" style="font-size: 13px; line-height: 1.5;" placeholder="पहला पैराग्राफ लिखें (e.g. Handcrafted from authentic natural seeds and sanctified according to ancient Vedic traditions.)..." oninput="updateSocialPreview()">Handcrafted from authentic natural seeds and sanctified according to ancient Vedic traditions. Discover our newly released certified collection with laboratory documentation.</textarea>
                        </div>

                        <!-- Paragraph 2 -->
                        <div class="social-paragraph-block" style="background: #FFFDF9; border: 1.5px solid #EAE0CE; border-radius: 6px; padding: 10px 14px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                <span style="font-size: 10px; font-weight: 700; background: #FAF7F2; border: 1px solid #D4AF37; color: #8A6D1C; padding: 2px 7px; border-radius: 3px;">
                                    PARAGRAPH #2 · Sacred Craft & Significance / आध्यात्मिक महत्व
                                </span>
                                <div style="display: flex; gap: 6px; align-items: center;">
                                    <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate(this.closest('.social-paragraph-block').querySelector('textarea'), 'hi')" style="font-size: 10px; padding: 2px 6px;">🎤 बोलें</button>
                                    <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate(this.closest('.social-paragraph-block').querySelector('textarea'), 'en')" style="font-size: 10px; padding: 2px 6px;">🎤 Voice</button>
                                    <button type="button" onclick="this.closest('.social-paragraph-block').remove(); updateSocialPreview();" style="background: none; border: none; color: #DC2626; cursor: pointer; font-size: 13px; font-weight: bold; margin-left: 4px;" title="Delete this paragraph">✕</button>
                                </div>
                            </div>
                            <textarea class="admin-textarea social-para-textarea" rows="2" style="font-size: 13px; line-height: 1.5;" placeholder="दूसरा पैराग्राफ लिखें..." oninput="updateSocialPreview()">Each sacred bead is individually inspected for natural crystalline depth, bead symmetry and tactile vibration, resting upon Himalayan rock salt before final dispatch.</textarea>
                        </div>

                        <!-- Paragraph 3 -->
                        <div class="social-paragraph-block" style="background: #FFFDF9; border: 1.5px solid #EAE0CE; border-radius: 6px; padding: 10px 14px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                <span style="font-size: 10px; font-weight: 700; background: #FAF7F2; border: 1px solid #D4AF37; color: #8A6D1C; padding: 2px 7px; border-radius: 3px;">
                                    PARAGRAPH #3 · Quality & Guarantee / प्रामाणिकता
                                </span>
                                <div style="display: flex; gap: 6px; align-items: center;">
                                    <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate(this.closest('.social-paragraph-block').querySelector('textarea'), 'hi')" style="font-size: 10px; padding: 2px 6px;">🎤 बोलें</button>
                                    <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate(this.closest('.social-paragraph-block').querySelector('textarea'), 'en')" style="font-size: 10px; padding: 2px 6px;">🎤 Voice</button>
                                    <button type="button" onclick="this.closest('.social-paragraph-block').remove(); updateSocialPreview();" style="background: none; border: none; color: #DC2626; cursor: pointer; font-size: 13px; font-weight: bold; margin-left: 4px;" title="Delete this paragraph">✕</button>
                                </div>
                            </div>
                            <textarea class="admin-textarea social-para-textarea" rows="2" style="font-size: 13px; line-height: 1.5;" placeholder="तीसरा पैराग्राफ लिखें..." oninput="updateSocialPreview()">Crystals, gemstones and spiritual essentials, chosen with care. Delivered in secure tamper-evident packaging with laboratory report card.</textarea>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px;">
                        <button type="button" class="btn-admin-white" onclick="addNewParagraphBlock()" style="font-size: 11px; padding: 4px 12px; border: 1px dashed #D4AF37;">
                            + Add Another Paragraph / नया पैराग्राफ
                        </button>
                        <span id="captionCharCount" style="font-size: 0.75rem; color: #78716C; font-weight: 600;">3 paragraphs · 0 chars</span>
                    </div>
                </div>

                <!-- MEDIA ATTACHMENT: PHOTO UPLOADER & VIDEO UPLOADER (इमेज व वीडियो अपलोडर) -->
                <div class="admin-form-group" style="margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; flex-wrap: wrap; gap: 8px;">
                        <label class="admin-label" style="margin: 0; font-weight: 700; color: #141414; font-size: 0.95rem;">
                            Media Attachment (इमेज या वीडियो अपलोडर) *
                        </label>
                        
                        <!-- Media Type Selector -->
                        <div style="display: inline-flex; border: 1.5px solid #D4AF37; border-radius: 4px; overflow: hidden; background: #fff;">
                            <button type="button" id="btnMediaModePhoto" onclick="switchSocialMediaMode('photo')" style="padding: 4px 12px; font-size: 12px; border: none; cursor: pointer; background: #D4AF37; color: #141414; font-weight: 700; transition: all 0.2s;">
                                📷 Photo / Image
                            </button>
                            <button type="button" id="btnMediaModeVideo" onclick="switchSocialMediaMode('video')" style="padding: 4px 12px; font-size: 12px; border: none; cursor: pointer; background: #FAF7F2; color: #78716C; font-weight: 600; border-left: 1px solid #D4AF37; transition: all 0.2s;">
                                🎥 Video / Reel / Short
                            </button>
                        </div>
                    </div>

                    <!-- PANE 1: PHOTO / IMAGE UPLOADER -->
                    <div id="socialPhotoPane" style="display: block; background: #FFFDF9; border: 1.5px solid #EAE0CE; border-radius: 6px; padding: 14px;">
                        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-bottom: 10px;">
                            <label class="btn-admin-gold" style="font-size: 12px; padding: 6px 12px; cursor: pointer; margin: 0; display: inline-flex; align-items: center; gap: 6px;">
                                📁 Upload Photo from Device
                                <input type="file" id="socialImageFileInput" accept="image/*" style="display: none;" onchange="handleSocialImageFile(this)">
                            </label>
                            <button type="button" class="btn-admin-white" style="font-size: 12px; padding: 6px 12px; margin: 0; display: inline-flex; align-items: center; gap: 6px;" onclick="openMediaPicker('#postMediaUrl', '#previewPostImg')">
                                🖼 Select from Media Library
                            </button>
                            <button type="button" id="btnRemoveImage" onclick="clearSocialImage()" style="display: none; background: none; border: none; color: #DC2626; font-size: 11px; cursor: pointer; font-weight: 600;">
                                ✕ Remove
                            </button>
                        </div>

                        <div style="display: grid; grid-template-columns: 80px 1fr; gap: 12px; align-items: center;">
                            <div style="width: 80px; height: 60px; border-radius: 4px; overflow: hidden; background: #FAF7F2; border: 1px solid #D8C7A5; display: flex; align-items: center; justify-content: center;">
                                <img id="formPhotoThumb" src="{{ asset('images/products/scorpio-bracelet-card.png') }}" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div>
                                <input type="text" id="postMediaUrl" class="admin-input" value="images/products/scorpio-bracelet-card.png" placeholder="Image path or URL..." style="font-size: 12px; padding: 6px 10px;" oninput="updateSocialPreview()">
                                <div style="font-size: 11px; color: #78716C; margin-top: 3px;">
                                    PNG, JPG, WebP supported. Renders immediately in the live preview.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PANE 2: VIDEO / REEL UPLOADER -->
                    <div id="socialVideoPane" style="display: none; background: #FFFDF9; border: 1.5px solid #D4AF37; border-radius: 6px; padding: 14px;">
                        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-bottom: 10px;">
                            <label class="btn-admin-gold" style="font-size: 12px; padding: 6px 12px; cursor: pointer; margin: 0; display: inline-flex; align-items: center; gap: 6px;">
                                📁 Upload MP4 / Reel Video from Device
                                <input type="file" id="socialVideoFileInput" accept="video/mp4,video/webm,video/quicktime,video/mov" style="display: none;" onchange="handleSocialVideoFile(this)">
                            </label>
                            <button type="button" id="btnRemoveVideo" onclick="clearSocialVideo()" style="display: none; background: none; border: none; color: #DC2626; font-size: 11px; cursor: pointer; font-weight: 600;">
                                ✕ Remove Video
                            </button>
                        </div>

                        <div class="admin-form-group" style="margin-bottom: 0;">
                            <label class="admin-label" style="font-size: 11px;">Or Paste YouTube Shorts / Video Link / MP4 URL</label>
                            <input type="text" id="postVideoUrl" class="admin-input" placeholder="e.g. https://www.youtube.com/watch?v=... or https://youtube.com/shorts/... or .mp4 URL" style="font-size: 12px; padding: 6px 10px;" oninput="handleVideoUrlInput(this.value)">
                            <div style="font-size: 11px; color: #78716C; margin-top: 3px;">
                                Video player will automatically render in the Live Preview on the right.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TARGET LINK -->
                <div class="admin-form-group">
                    <label class="admin-label">Target Link (URL) *</label>
                    <input type="url" id="postTargetUrl" class="admin-input" value="https://divingems.com/products/scorpio-crystal-bracelet" oninput="updateSocialPreview()">
                </div>

                <!-- Hashtags Container matching Screenshot 4 -->
                <div class="admin-form-group">
                    <label class="admin-label">Hashtags</label>
                    <div id="hashtagList" style="display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 8px;">
                        <span class="status-badge hashtag-pill active" onclick="toggleHashtag(this)" style="cursor: pointer; background: #16A34A; color: #fff; font-size: 11px;">#DIVINGEMS ✓</span>
                        <span class="status-badge hashtag-pill active" onclick="toggleHashtag(this)" style="cursor: pointer; background: #16A34A; color: #fff; font-size: 11px;">#Rudraksha ✓</span>
                        <span class="status-badge hashtag-pill active" onclick="toggleHashtag(this)" style="cursor: pointer; background: #16A34A; color: #fff; font-size: 11px;">#NaturalCrystals ✓</span>
                        <span class="status-badge hashtag-pill" onclick="toggleHashtag(this)" style="cursor: pointer; background: #FAF9F6; border: 1px solid #D4AF37; color: #8A6D1C; font-size: 11px;">#SpiritualHealing +</span>
                        <span class="status-badge hashtag-pill" onclick="toggleHashtag(this)" style="cursor: pointer; background: #FAF9F6; border: 1px solid #D4AF37; color: #8A6D1C; font-size: 11px;">#VastuShastra +</span>
                        <span class="status-badge hashtag-pill" onclick="toggleHashtag(this)" style="cursor: pointer; background: #FAF9F6; border: 1px solid #D4AF37; color: #8A6D1C; font-size: 11px;">#GemstoneCertification +</span>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <input type="text" id="newHashtagInput" class="admin-input" placeholder="Add custom hashtag... (Press Enter)" onkeypress="if(event.key === 'Enter'){event.preventDefault(); addCustomHashtag();}">
                        <button type="button" class="btn-admin-white" onclick="addCustomHashtag()">Add</button>
                    </div>
                </div>

                <!-- Select Target Platforms -->
                <div class="admin-form-group">
                    <label class="admin-label">Select Target Platforms</label>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
                        <label style="display: flex; align-items: center; gap: 6px; font-size: 12px; background: #FAF9F6; border: 1px solid #EAE0CE; padding: 8px 10px; border-radius: 4px; cursor: pointer;">
                            <input type="checkbox" name="platform_fb" checked> <span>Facebook ✓</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 6px; font-size: 12px; background: #FAF9F6; border: 1px solid #EAE0CE; padding: 8px 10px; border-radius: 4px; cursor: pointer;">
                            <input type="checkbox" name="platform_ig" checked> <span>Instagram ✓</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 6px; font-size: 12px; background: #FAF9F6; border: 1px solid #EAE0CE; padding: 8px 10px; border-radius: 4px; cursor: pointer;">
                            <input type="checkbox" name="platform_yt" checked> <span>YouTube Community ✓</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 6px; font-size: 12px; background: #FAF9F6; border: 1px solid #EAE0CE; padding: 8px 10px; border-radius: 4px; cursor: pointer;">
                            <input type="checkbox" name="platform_x" checked> <span>X (Twitter) ✓</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 6px; font-size: 12px; background: #FAF9F6; border: 1px solid #EAE0CE; padding: 8px 10px; border-radius: 4px; cursor: pointer;">
                            <input type="checkbox" name="platform_wa" checked> <span>WhatsApp Broadcast ✓</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 6px; font-size: 12px; background: #FAF9F6; border: 1px solid #EAE0CE; padding: 8px 10px; border-radius: 4px; cursor: pointer;">
                            <input type="checkbox" name="platform_li"> <span>LinkedIn</span>
                        </label>
                    </div>
                </div>

                <div style="margin-bottom: 20px; background: #FAF9F6; padding: 12px 14px; border: 1px solid #EAE0CE; border-radius: 4px;">
                    <label style="display: flex; align-items: flex-start; gap: 8px; font-size: 0.86rem; cursor: pointer;">
                        <input type="checkbox" name="update_homepage_connect" value="1" checked style="margin-top: 3px;">
                        <div>
                            <strong>Update Live on Homepage "Connect With Us" Section</strong>
                            <p style="font-size: 0.78rem; color: #78716C; margin: 2px 0 0 0;">A summary of this post will immediately appear in the corresponding homepage social card.</p>
                        </div>
                    </label>
                </div>

                <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 12px; font-size: 0.95rem;">
                    🚀 Create Post & Open 1-Click Share Panel
                </button>
            </form>
        </div>

        <!-- Right: Live Social Media Preview -->
        <div>
            <div class="admin-card" style="border: 1.5px solid #EAE0CE; background: #fff; position: sticky; top: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; border-bottom: 1px solid #FAF7F2; padding-bottom: 8px;">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin: 0; color: #141414;">Live Social Media Preview</h3>
                    <!-- Platform tabs F I X W YT -->
                    <div style="display: flex; gap: 5px;">
                        <span class="preview-plat-icon active" onclick="switchPreviewPlatform('fb', this)" title="Facebook Preview" style="width: 26px; height: 26px; border-radius: 50%; background: #1877F2; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; cursor: pointer; border: 2px solid #141414;">F</span>
                        <span class="preview-plat-icon" onclick="switchPreviewPlatform('ig', this)" title="Instagram Preview" style="width: 26px; height: 26px; border-radius: 50%; background: #E1306C; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; cursor: pointer;">I</span>
                        <span class="preview-plat-icon" onclick="switchPreviewPlatform('x', this)" title="X (Twitter) Preview" style="width: 26px; height: 26px; border-radius: 50%; background: #141414; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; cursor: pointer;">X</span>
                        <span class="preview-plat-icon" onclick="switchPreviewPlatform('wa', this)" title="WhatsApp Preview" style="width: 26px; height: 26px; border-radius: 50%; background: #25D366; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; cursor: pointer;">W</span>
                        <span class="preview-plat-icon" onclick="switchPreviewPlatform('yt', this)" title="YouTube Preview" style="width: 26px; height: 26px; border-radius: 50%; background: #FF0000; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 700; cursor: pointer;">YT</span>
                    </div>
                </div>

                <!-- Social Card Mockup -->
                <div style="border: 1px solid #EAE0CE; border-radius: 8px; overflow: hidden; background: #fff; box-shadow: 0 4px 14px rgba(0,0,0,0.06);">
                    <div style="padding: 12px 14px; display: flex; align-items: center; gap: 10px;">
                        <div style="width: 38px; height: 38px; border-radius: 50%; background: #141414; color: #D4AF37; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; border: 1.5px solid #D4AF37;">
                            DG
                        </div>
                        <div>
                            <div style="font-weight: 700; font-size: 13px; color: #141414;" id="previewProfileName">DIVINGEMS Official ✓</div>
                            <div style="font-size: 11px; color: #78716C;" id="previewTimestamp">Just now · 🌍 Public</div>
                        </div>
                    </div>

                    <!-- Hashtags -->
                    <div style="padding: 0 14px 6px;">
                        <span id="previewPostHashtags" style="color: #1877F2; font-weight: 600; font-size: 12.5px;">#DIVINGEMS #Rudraksha #NaturalCrystals</span>
                    </div>

                    <!-- Multi-Paragraph Container -->
                    <div id="previewMultiParagraphs" style="padding: 0 14px 12px; font-size: 13px; line-height: 1.6; color: #1C1917;">
                        <!-- Injected dynamically as separated paragraphs -->
                    </div>

                    <!-- Media Container (Image or Playable Video) -->
                    <div id="previewMediaWrapper" style="background: #000; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center; min-height: 220px; max-height: 300px;">
                        <!-- Image -->
                        <img id="previewPostImg" src="{{ asset('images/products/scorpio-bracelet-card.png') }}" style="width: 100%; height: 260px; object-fit: cover; display: block;">

                        <!-- Video Player -->
                        <video id="previewPostVideo" controls autoplay muted loop playsinline style="width: 100%; max-height: 280px; display: none; background: #000;"></video>

                        <!-- Iframe Embed -->
                        <div id="previewIframeWrap" style="display: none; width: 100%; height: 260px;"></div>

                        <!-- Media Badge Overlay -->
                        <span id="previewMediaBadge" style="position: absolute; top: 10px; right: 10px; background: rgba(20,20,20,0.85); color: #FAF7F2; font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 12px; border: 1px solid rgba(212,175,55,0.4);">
                            📷 PHOTO
                        </span>
                    </div>

                    <!-- Link Preview Card -->
                    <div style="padding: 10px 14px; background: #FAF9F6; border-top: 1px solid #EAE0CE; display: flex; justify-content: space-between; align-items: center;">
                        <div style="font-size: 11px; color: #78716C; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 240px;">
                            <span id="previewPostUrl">https://divingems.com/products/scorpio-crystal-bracelet</span>
                        </div>
                        <span style="font-size: 11px; color: #8A6D1C; font-weight: 700;">Visit Store ↗</span>
                    </div>

                    <!-- Mock Interaction Bar -->
                    <div id="previewInteractionBar" style="padding: 8px 14px; border-top: 1px solid #FAF7F2; background: #FFF; display: flex; justify-content: space-around; font-size: 12px; color: #78716C; font-weight: 600;">
                        <span>👍 Like (128)</span>
                        <span>💬 Comment (24)</span>
                        <span>↗ Share</span>
                        <span>🔖 Save</span>
                    </div>
                </div>

                <div style="margin-top: 16px; background: #FFF9ED; border-left: 3px solid #D4AF37; padding: 12px 14px; border-radius: 2px;">
                    <p style="font-size: 0.78rem; color: #694C12; margin: 0; line-height: 1.4;">
                        💡 <strong>1-Click Dispatch:</strong> Submitting will open direct dispatch actions to WhatsApp, Facebook, X, Instagram, and YouTube.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 2: Social Media Profile Links & 1-Click Post Permissions -->
    <div id="sectionProfileLinks" style="display: none;">
        <form action="{{ route('admin.social.profiles.update') }}" method="POST">
            @csrf
            <div class="admin-card" style="border: 1.5px solid #EAE0CE;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; border-bottom: 1px solid #E8E5DF; padding-bottom: 15px; flex-wrap: wrap; gap: 12px;">
                    <div>
                        <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; color: #141414; margin: 0;">
                            Social Media Profile Links &amp; 1-Click Post Permissions
                        </h2>
                        <p style="font-size: 0.84rem; color: #78716C; margin: 4px 0 0;">
                            Add or update your official social media links below. Once linked, enable <strong>1-Click Post Permission</strong> to publish directly from the Post Generator.
                        </p>
                    </div>
                    <button type="submit" class="btn-admin-gold" style="padding: 10px 22px;">Save Links &amp; Permissions</button>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 18px;">
                    @foreach(($profiles ?? []) as $pKey => $prof)
                        <div style="border: 1.5px solid {{ $prof['connected'] ? '#D4AF37' : '#E8E5DF' }}; border-radius: 6px; padding: 18px; background: {{ $prof['connected'] ? '#FFFDF9' : '#FFFFFF' }}; display: flex; flex-direction: column; gap: 12px;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div style="display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 1rem; color: #141414;">
                                    <span>{{ $prof['icon'] }}</span>
                                    <span>{{ $prof['label'] }}</span>
                                </div>
                                <span id="statusBadge_{{ $pKey }}" style="font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 12px; background: {{ $prof['connected'] ? '#DCFCE7' : '#FEF3C7' }}; color: {{ $prof['connected'] ? '#166534' : '#92400E' }};">
                                    {{ $prof['connected'] ? '✓ Linked' : '○ Not Linked' }}
                                </span>
                            </div>

                            <div class="admin-form-group" style="margin-bottom: 0;">
                                <label class="admin-label">Official Profile / Channel URL</label>
                                <input type="text"
                                       name="profiles[{{ $pKey }}][url]"
                                       id="profileUrl_{{ $pKey }}"
                                       value="{{ $prof['url'] }}"
                                       placeholder="{{ $prof['placeholder'] }}"
                                       class="admin-input"
                                       oninput="onProfileUrlInput('{{ $pKey }}', this.value)">
                            </div>

                            <div style="display: flex; flex-direction: column; gap: 8px; padding-top: 6px; border-top: 1px dashed #EAE0CE;">
                                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; font-weight: 600; color: #141414; cursor: pointer;">
                                    <input type="checkbox"
                                           name="profiles[{{ $pKey }}][allow_post]"
                                           id="allowPost_{{ $pKey }}"
                                           value="1"
                                           {{ $prof['allow_post'] ? 'checked' : '' }}
                                           {{ !$prof['connected'] ? 'disabled' : '' }}>
                                    <span>Allow 1-Click Post Permission</span>
                                </label>
                                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.82rem; color: #57534E; cursor: pointer;">
                                    <input type="checkbox"
                                           name="profiles[{{ $pKey }}][show_storefront]"
                                           value="1"
                                           {{ $prof['show_storefront'] ? 'checked' : '' }}>
                                    <span>Show Link on Website Storefront &amp; Footer</span>
                                </label>
                            </div>

                            @if($prof['connected'])
                                <div style="font-size: 0.78rem;">
                                    <a href="{{ $prof['url'] }}" target="_blank" style="color: #9C712C; font-weight: 600; text-decoration: underline;">
                                        Open {{ $prof['label'] }} Profile ↗
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </form>
    </div>

    <!-- Tab 3: Homepage Connect Boxes -->
    <div id="sectionConnectBoxes" style="display: none;">
        <form action="{{ route('admin.social.update') }}" method="POST">
            @csrf
            <div class="admin-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #E8E5DF; padding-bottom: 15px;">
                    <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #141414; margin: 0;">Homepage Community Cards</h2>
                    <button type="submit" class="btn-admin-gold">Save Community Cards</button>
                </div>

                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;">
                    @foreach($links as $index => $link)
                        <input type="hidden" name="links[{{ $index }}][id]" value="{{ $link->id }}">
                        <div style="border: 1px solid #E8E5DF; border-radius: 4px; overflow: hidden; background: #fff; display: flex; flex-direction: column;">
                            <div style="height: 150px; overflow: hidden; position: relative; background: #141414;">
                                <img src="{{ asset($link->image_url) }}" alt="{{ $link->title }}" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.85;">
                                <span style="position: absolute; top: 10px; left: 10px; background: rgba(20,20,20,0.85); color: #D4AF37; font-size: 0.75rem; padding: 3px 8px; letter-spacing: 0.08em; text-transform: uppercase;">
                                    {{ $link->platform }}
                                </span>
                            </div>
                            <div style="padding: 16px; flex: 1; display: flex; flex-direction: column; gap: 10px;">
                                <div class="admin-form-group">
                                    <label class="admin-label">Card Title *</label>
                                    <input type="text" name="links[{{ $index }}][title]" value="{{ old('links.'.$index.'.title', $link->title) }}" class="admin-input" required>
                                </div>

                                <div class="admin-form-group">
                                    <label class="admin-label">Description Copy</label>
                                    <textarea name="links[{{ $index }}][description]" class="admin-textarea" rows="2">{{ old('links.'.$index.'.description', $link->description) }}</textarea>
                                </div>

                                <div class="admin-form-group">
                                    <label class="admin-label">Button CTA Label *</label>
                                    <input type="text" name="links[{{ $index }}][button_text]" value="{{ old('links.'.$index.'.button_text', $link->button_text) }}" class="admin-input" required>
                                </div>

                                <div class="admin-form-group">
                                    <label class="admin-label">Target URL (Official Profile)</label>
                                    <input type="url" name="links[{{ $index }}][url]" value="{{ old('links.'.$index.'.url', $link->url) }}" class="admin-input" placeholder="https://instagram.com/divingems">
                                </div>

                                <div style="margin-top: auto; padding-top: 10px; border-top: 1px solid #f0ede6;">
                                    <label style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; cursor: pointer;">
                                        <input type="checkbox" name="links[{{ $index }}][is_active]" value="1" {{ $link->is_active ? 'checked' : '' }}>
                                        <span>Active on Community Section</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </form>
    </div>

    <!-- Tab 4: Post History -->
    <div id="sectionPostHistory" style="display: none;">
        <div class="admin-card">
            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #141414; margin: 0 0 16px;">
                1-Click Social Post Dispatch History
            </h2>
            @if(empty($postHistory))
                <div style="padding: 24px; text-align: center; color: #78716C; background: #FAF9F6; border: 1px dashed #EAE0CE; border-radius: 6px;">
                    No 1-Click social posts dispatched yet. Use the <strong>1-Click Post Generator</strong> tab to publish.
                </div>
            @else
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Platform</th>
                            <th>Post Title / Topic</th>
                            <th>Target URL</th>
                            <th>Dispatched At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($postHistory as $item)
                            <tr>
                                <td><span class="status-badge" style="background: #FAF7F2; color: #8A6D1C; border: 1px solid #D4AF37;">{{ $item['platform'] ?? '' }}</span></td>
                                <td><strong>{{ $item['title'] ?? '' }}</strong></td>
                                <td style="font-size: 0.82rem; color: #57534E;">{{ $item['target_url'] ?? '' }}</td>
                                <td style="font-size: 0.82rem; color: #78716C;">{{ $item['dispatched_at'] ?? '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <!-- 1-Click Share Modal -->
    <div id="socialShareModal" class="admin-modal-backdrop" style="display: none;">
        <div class="admin-modal-box" style="max-width: 520px; padding: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #EAE0CE; padding-bottom: 10px;">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #141414; margin: 0;">
                    1-Click Social Media Publisher
                </h3>
                <button type="button" class="btn-admin-white" style="font-size: 11px; padding: 4px 8px;" onclick="closeShareModal()">✕</button>
            </div>

            <p style="font-size: 0.86rem; color: #57534E; margin-bottom: 16px;">Only linked channels with <strong>1-Click Post Permission</strong> enabled can publish directly:</p>

            <div style="display: flex; flex-direction: column; gap: 10px;">
                @php
                    $waAllowed = !empty($profiles['whatsapp']['connected']) && !empty($profiles['whatsapp']['allow_post']);
                    $fbAllowed = !empty($profiles['facebook']['connected']) && !empty($profiles['facebook']['allow_post']);
                    $twAllowed = !empty($profiles['twitter']['connected']) && !empty($profiles['twitter']['allow_post']);
                    $igAllowed = !empty($profiles['instagram']['connected']) && !empty($profiles['instagram']['allow_post']);
                    $ytAllowed = !empty($profiles['youtube']['connected']) && !empty($profiles['youtube']['allow_post']);
                @endphp

                <button type="button" class="btn-alert-whatsapp" style="justify-content: center; padding: 12px; opacity: {{ $waAllowed ? '1' : '0.45' }};" {{ !$waAllowed ? 'disabled' : '' }} onclick="dispatchWhatsApp()">
                    🟢 Dispatch on WhatsApp Broadcast {{ !$waAllowed ? '(Permission Off / Not Linked)' : '' }}
                </button>

                <button type="button" class="btn-admin-white" style="justify-content: center; padding: 12px; background: #1877F2; color: #fff; border-color: #1877F2; opacity: {{ $fbAllowed ? '1' : '0.45' }};" {{ !$fbAllowed ? 'disabled' : '' }} onclick="dispatchFacebook()">
                    Share on Facebook {{ !$fbAllowed ? '(Permission Off / Not Linked)' : '' }}
                </button>

                <button type="button" class="btn-admin-white" style="justify-content: center; padding: 12px; background: #000; color: #fff; border-color: #000; opacity: {{ $twAllowed ? '1' : '0.45' }};" {{ !$twAllowed ? 'disabled' : '' }} onclick="dispatchTwitter()">
                    Post on X (Twitter) {{ !$twAllowed ? '(Permission Off / Not Linked)' : '' }}
                </button>

                <button type="button" class="btn-admin-white" style="justify-content: center; padding: 12px; background: #E1306C; color: #fff; border-color: #E1306C; opacity: {{ $igAllowed ? '1' : '0.45' }};" {{ !$igAllowed ? 'disabled' : '' }} onclick="dispatchProfileWithCopy('Instagram', '{{ $profiles['instagram']['url'] ?? 'https://instagram.com/divingems' }}')">
                    📸 Copy Caption &amp; Open Instagram {{ !$igAllowed ? '(Permission Off / Not Linked)' : '' }}
                </button>

                <button type="button" class="btn-admin-white" style="justify-content: center; padding: 12px; background: #FF0000; color: #fff; border-color: #FF0000; opacity: {{ $ytAllowed ? '1' : '0.45' }};" {{ !$ytAllowed ? 'disabled' : '' }} onclick="dispatchProfileWithCopy('YouTube', '{{ $profiles['youtube']['url'] ?? 'https://youtube.com/@divingems' }}')">
                    ▶ Copy Caption &amp; Open YouTube {{ !$ytAllowed ? '(Permission Off / Not Linked)' : '' }}
                </button>

                <button type="button" class="btn-admin-white" style="justify-content: center; padding: 12px;" onclick="copyDraftToClipboard()">
                    📋 Copy Text &amp; Link to Clipboard
                </button>

                <div style="text-align: center; margin-top: 6px;">
                    <button type="button" onclick="closeShareModal(); switchSocialTab('profile_links');" style="background: none; border: none; color: #9C712C; font-size: 0.82rem; font-weight: 600; text-decoration: underline; cursor: pointer;">
                        🔗 Manage Profile Links &amp; 1-Click Permissions →
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let activeMediaMode = 'photo'; // 'photo' or 'video'

        // Switch between Photo & Video / Reel modes
        function switchSocialMediaMode(mode) {
            activeMediaMode = mode;
            const btnPhoto = document.getElementById('btnMediaModePhoto');
            const btnVideo = document.getElementById('btnMediaModeVideo');
            const panePhoto = document.getElementById('socialPhotoPane');
            const paneVideo = document.getElementById('socialVideoPane');

            const previewImg = document.getElementById('previewPostImg');
            const previewVideo = document.getElementById('previewPostVideo');
            const previewIframeWrap = document.getElementById('previewIframeWrap');
            const previewBadge = document.getElementById('previewMediaBadge');

            if (mode === 'photo') {
                btnPhoto.style.background = '#D4AF37';
                btnPhoto.style.color = '#141414';
                btnPhoto.style.fontWeight = '700';
                btnVideo.style.background = '#FAF7F2';
                btnVideo.style.color = '#78716C';
                btnVideo.style.fontWeight = '600';

                panePhoto.style.display = 'block';
                paneVideo.style.display = 'none';

                previewImg.style.display = 'block';
                previewVideo.style.display = 'none';
                if (!previewVideo.paused) previewVideo.pause();
                previewIframeWrap.style.display = 'none';
                previewBadge.textContent = '📷 PHOTO';
            } else {
                btnVideo.style.background = '#D4AF37';
                btnVideo.style.color = '#141414';
                btnVideo.style.fontWeight = '700';
                btnPhoto.style.background = '#FAF7F2';
                btnPhoto.style.color = '#78716C';
                btnPhoto.style.fontWeight = '600';

                panePhoto.style.display = 'none';
                paneVideo.style.display = 'block';

                previewImg.style.display = 'none';
                if (previewIframeWrap.innerHTML.trim() !== '') {
                    previewIframeWrap.style.display = 'block';
                    previewVideo.style.display = 'none';
                    previewBadge.textContent = '▶ YOUTUBE';
                } else if (previewVideo.src && previewVideo.src !== window.location.href) {
                    previewVideo.style.display = 'block';
                    previewIframeWrap.style.display = 'none';
                    previewBadge.textContent = '🎥 VIDEO / REEL';
                } else {
                    previewVideo.style.display = 'none';
                    previewIframeWrap.style.display = 'block';
                    previewIframeWrap.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;color:#FAF7F2;font-size:13px;flex-direction:column;gap:8px;"><span style="font-size:28px;">🎥</span><span>Upload a video or enter a YouTube/Reel link</span></div>';
                    previewBadge.textContent = '🎥 VIDEO';
                }
            }
        }

        // Photo Upload Handling
        function handleSocialImageFile(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const reader = new FileReader();
                reader.onload = function(e) {
                    const dataUrl = e.target.result;
                    document.getElementById('formPhotoThumb').src = dataUrl;
                    document.getElementById('previewPostImg').src = dataUrl;
                    document.getElementById('postMediaUrl').value = file.name;
                    document.getElementById('btnRemoveImage').style.display = 'inline-block';
                    switchSocialMediaMode('photo');
                };
                reader.readAsDataURL(file);
            }
        }

        function clearSocialImage() {
            const input = document.getElementById('socialImageFileInput');
            if (input) input.value = '';
            const defaultImg = "{{ asset('images/products/scorpio-bracelet-card.png') }}";
            document.getElementById('formPhotoThumb').src = defaultImg;
            document.getElementById('previewPostImg').src = defaultImg;
            document.getElementById('postMediaUrl').value = 'images/products/scorpio-bracelet-card.png';
            document.getElementById('btnRemoveImage').style.display = 'none';
            switchSocialMediaMode('photo');
        }

        // Video Upload Handling
        function handleSocialVideoFile(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const objUrl = URL.createObjectURL(file);
                const videoEl = document.getElementById('previewPostVideo');
                const iframeWrap = document.getElementById('previewIframeWrap');
                
                iframeWrap.innerHTML = '';
                iframeWrap.style.display = 'none';

                videoEl.src = objUrl;
                videoEl.style.display = 'block';
                videoEl.load();
                videoEl.play().catch(() => {});

                document.getElementById('postVideoUrl').value = file.name;
                document.getElementById('btnRemoveVideo').style.display = 'inline-block';
                switchSocialMediaMode('video');
                document.getElementById('previewMediaBadge').textContent = '🎥 REEL / VIDEO';
            }
        }

        function handleVideoUrlInput(rawUrl) {
            const url = (rawUrl || '').trim();
            const videoEl = document.getElementById('previewPostVideo');
            const iframeWrap = document.getElementById('previewIframeWrap');
            const btnRemove = document.getElementById('btnRemoveVideo');

            if (!url) {
                clearSocialVideo();
                return;
            }

            btnRemove.style.display = 'inline-block';

            // Check YouTube link (shorts, embed, watch)
            const ytMatch = url.match(/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|shorts\/))([\w-]{11})/);
            if (ytMatch && ytMatch[1]) {
                const videoId = ytMatch[1];
                videoEl.pause();
                videoEl.src = '';
                videoEl.style.display = 'none';

                iframeWrap.innerHTML = `<iframe width="100%" height="260" src="https://www.youtube.com/embed/${videoId}?autoplay=1&mute=1" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="border:none;"></iframe>`;
                iframeWrap.style.display = 'block';
                switchSocialMediaMode('video');
                document.getElementById('previewMediaBadge').textContent = '▶ YOUTUBE';
                return;
            }

            // Direct MP4 / WebM / Video URL
            if (url.match(/\.(mp4|webm|mov|m4v)(\?.*)?$/i) || url.startsWith('http')) {
                iframeWrap.innerHTML = '';
                iframeWrap.style.display = 'none';

                videoEl.src = url;
                videoEl.style.display = 'block';
                videoEl.load();
                videoEl.play().catch(() => {});
                switchSocialMediaMode('video');
                document.getElementById('previewMediaBadge').textContent = '🎥 VIDEO';
            }
        }

        function clearSocialVideo() {
            const fileInput = document.getElementById('socialVideoFileInput');
            if (fileInput) fileInput.value = '';
            const urlInput = document.getElementById('postVideoUrl');
            if (urlInput) urlInput.value = '';

            const videoEl = document.getElementById('previewPostVideo');
            if (videoEl) {
                videoEl.pause();
                videoEl.src = '';
                videoEl.style.display = 'none';
            }

            const iframeWrap = document.getElementById('previewIframeWrap');
            if (iframeWrap) {
                iframeWrap.innerHTML = '';
                iframeWrap.style.display = 'none';
            }

            document.getElementById('btnRemoveVideo').style.display = 'none';
            switchSocialMediaMode('photo');
        }

        // Multi-Paragraph Builder Functions
        function addNewParagraphBlock() {
            const container = document.getElementById('socialParagraphsContainer');
            const totalCount = container.querySelectorAll('.social-paragraph-block').length + 1;

            const block = document.createElement('div');
            block.className = 'social-paragraph-block';
            block.style.cssText = 'background: #FFFDF9; border: 1.5px solid #EAE0CE; border-radius: 6px; padding: 10px 14px; margin-top: 4px;';
            block.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <span style="font-size: 10px; font-weight: 700; background: #FAF7F2; border: 1px solid #D4AF37; color: #8A6D1C; padding: 2px 7px; border-radius: 3px;">
                        PARAGRAPH #${totalCount} · Special Details / अतिरिक्त विवरण
                    </span>
                    <div style="display: flex; gap: 6px; align-items: center;">
                        <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate(this.closest('.social-paragraph-block').querySelector('textarea'), 'hi')" style="font-size: 10px; padding: 2px 6px;">🎤 बोलें</button>
                        <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate(this.closest('.social-paragraph-block').querySelector('textarea'), 'en')" style="font-size: 10px; padding: 2px 6px;">🎤 Voice</button>
                        <button type="button" onclick="this.closest('.social-paragraph-block').remove(); updateSocialPreview();" style="background: none; border: none; color: #DC2626; cursor: pointer; font-size: 13px; font-weight: bold; margin-left: 4px;" title="Delete this paragraph">✕</button>
                    </div>
                </div>
                <textarea class="admin-textarea social-para-textarea" rows="2" style="font-size: 13px; line-height: 1.5;" placeholder="अगला पैराग्राफ लिखें या बोलकर डिक्टेट करें..." oninput="updateSocialPreview()"></textarea>
            `;

            container.appendChild(block);
            const ta = block.querySelector('textarea');
            if (ta) ta.focus();
            updateSocialPreview();
        }

        function updateSocialPreview() {
            const textareas = document.querySelectorAll('.social-para-textarea');
            const paragraphs = [];
            let totalChars = 0;

            textareas.forEach(ta => {
                const text = ta.value.trim();
                if (text) {
                    paragraphs.push(text);
                    totalChars += text.length;
                }
            });

            const countEl = document.getElementById('captionCharCount');
            if (countEl) {
                countEl.textContent = `${paragraphs.length} paragraphs · ${totalChars} characters`;
            }

            const targetUrl = (document.getElementById('postTargetUrl').value || '').trim();
            const previewUrl = document.getElementById('previewPostUrl');
            if (previewUrl) {
                previewUrl.textContent = targetUrl || 'https://divingems.com';
            }

            // Populate live preview paragraphs
            const previewContainer = document.getElementById('previewMultiParagraphs');
            if (previewContainer) {
                previewContainer.innerHTML = '';
                if (paragraphs.length === 0) {
                    previewContainer.innerHTML = '<p style="color: #9CA3AF; font-style: italic; margin: 0;">Start writing your post paragraphs on the left to see the live preview...</p>';
                } else {
                    paragraphs.forEach(p => {
                        const pEl = document.createElement('p');
                        pEl.style.cssText = 'margin: 0 0 8px 0; color: #1C1917;';
                        pEl.textContent = p;
                        previewContainer.appendChild(pEl);
                    });
                }
            }

            // If in photo mode, check postMediaUrl
            if (activeMediaMode === 'photo') {
                const mediaUrl = document.getElementById('postMediaUrl').value;
                const imgEl = document.getElementById('previewPostImg');
                if (mediaUrl && imgEl) {
                    if (mediaUrl.startsWith('data:') || mediaUrl.startsWith('blob:') || mediaUrl.startsWith('http')) {
                        imgEl.src = mediaUrl;
                    } else {
                        imgEl.src = '/' + mediaUrl.replace(/^\//, '');
                    }
                }
            }
        }

        // Platform Switcher
        function switchPreviewPlatform(plat, el) {
            document.querySelectorAll('.preview-plat-icon').forEach(icon => {
                icon.style.border = 'none';
                icon.classList.remove('active');
            });
            el.classList.add('active');
            el.style.border = '2px solid #141414';

            const profName = document.getElementById('previewProfileName');
            const bar = document.getElementById('previewInteractionBar');

            if (plat === 'fb') {
                profName.textContent = 'DIVINGEMS Official ✓';
                bar.innerHTML = '<span>👍 Like (128)</span><span>💬 Comment (24)</span><span>↗ Share</span><span>🔖 Save</span>';
            } else if (plat === 'ig') {
                profName.textContent = 'divingems_official • Follow';
                bar.innerHTML = '<span>❤️ 452</span><span>💬 38</span><span>✈️ Send</span><span>🔖 Bookmark</span>';
            } else if (plat === 'x') {
                profName.textContent = 'DIVINGEMS (@divingems) ✦';
                bar.innerHTML = '<span>💬 14</span><span>🔁 52</span><span>❤️ 198</span><span>📊 2.4K</span>';
            } else if (plat === 'wa') {
                profName.textContent = 'DIVINGEMS Broadcast & Community';
                bar.innerHTML = '<span>🟢 Forward to WhatsApp Group</span><span>💬 Reply</span>';
            } else if (plat === 'yt') {
                profName.textContent = 'DIVINGEMS Sacred Channel ✓';
                bar.innerHTML = '<span>👍 320</span><span>👎</span><span>💬 45</span><span>↗ Share</span>';
            }
        }

        function toggleHashtag(el) {
            el.classList.toggle('active');
            if (el.classList.contains('active')) {
                el.style.background = '#16A34A';
                el.style.color = '#fff';
                el.textContent = el.textContent.replace('+', '✓');
            } else {
                el.style.background = '#FAF9F6';
                el.style.color = '#8A6D1C';
                el.textContent = el.textContent.replace('✓', '+');
            }
            refreshHashtagsPreview();
        }

        function addCustomHashtag() {
            const input = document.getElementById('newHashtagInput');
            let tag = input.value.trim();
            if (!tag) return;
            if (!tag.startsWith('#')) tag = '#' + tag;

            const span = document.createElement('span');
            span.className = 'status-badge hashtag-pill active';
            span.style.cssText = 'cursor: pointer; background: #16A34A; color: #fff; font-size: 11px; margin-right: 6px;';
            span.textContent = tag + ' ✓';
            span.onclick = function() { toggleHashtag(this); };

            document.getElementById('hashtagList').appendChild(span);
            input.value = '';
            refreshHashtagsPreview();
        }

        function refreshHashtagsPreview() {
            const activeTags = [];
            document.querySelectorAll('#hashtagList .active').forEach(el => {
                activeTags.push(el.textContent.replace('✓', '').trim());
            });
            document.getElementById('previewPostHashtags').textContent = activeTags.join(' ');
        }

        function onProfileUrlInput(key, val) {
            const hasVal = val.trim().length > 0;
            const badge = document.getElementById('statusBadge_' + key);
            const allowBox = document.getElementById('allowPost_' + key);
            if (badge) {
                badge.textContent = hasVal ? '✓ Linked' : '○ Not Linked';
                badge.style.background = hasVal ? '#DCFCE7' : '#FEF3C7';
                badge.style.color = hasVal ? '#166534' : '#92400E';
            }
            if (allowBox) {
                allowBox.disabled = !hasVal;
                if (hasVal && !allowBox.checked) {
                    allowBox.checked = true;
                } else if (!hasVal) {
                    allowBox.checked = false;
                }
            }
        }

        function switchSocialTab(tab) {
            const sections = {
                post_generator: document.getElementById('sectionPostGenerator'),
                profile_links: document.getElementById('sectionProfileLinks'),
                connect_boxes: document.getElementById('sectionConnectBoxes'),
                post_history: document.getElementById('sectionPostHistory')
            };
            const buttons = {
                post_generator: document.getElementById('tabPostGenBtn'),
                profile_links: document.getElementById('tabProfileLinksBtn'),
                connect_boxes: document.getElementById('tabConnectBoxesBtn'),
                post_history: document.getElementById('tabHistoryBtn')
            };

            Object.keys(sections).forEach(k => {
                if (sections[k]) {
                    sections[k].style.display = (k === tab) ? (k === 'post_generator' ? 'grid' : 'block') : 'none';
                }
                if (buttons[k]) {
                    if (k === tab) {
                        buttons[k].style.background = '#141414';
                        buttons[k].style.color = '#D4AF37';
                        buttons[k].style.borderColor = '#141414';
                    } else {
                        buttons[k].style.background = '#FFFFFF';
                        buttons[k].style.color = '#141414';
                        buttons[k].style.borderColor = '#D8CFC4';
                    }
                }
            });
        }

        function recordSocialDispatch(platform) {
            const title = (document.getElementById('postTitleInput')?.value || 'Social Post').trim();
            const targetUrl = (document.getElementById('postTargetUrl')?.value || '').trim();
            fetch("{{ route('admin.social.log_post') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ platform, title, target_url: targetUrl })
            }).catch(() => {});
        }

        function openShareModal() {
            document.getElementById('socialShareModal').style.display = 'flex';
        }

        function closeShareModal() {
            document.getElementById('socialShareModal').style.display = 'none';
        }

        function getFullShareText() {
            const textareas = document.querySelectorAll('.social-para-textarea');
            const paragraphs = [];
            textareas.forEach(ta => {
                const text = ta.value.trim();
                if (text) paragraphs.push(text);
            });
            const bodyCopy = paragraphs.join('\n\n');
            const targetUrl = document.getElementById('postTargetUrl').value;
            const hashtags = document.getElementById('previewPostHashtags').textContent;
            return `${hashtags}\n\n${bodyCopy}\n\nExplore at: ${targetUrl}`;
        }

        function dispatchWhatsApp() {
            recordSocialDispatch('WhatsApp');
            const text = encodeURIComponent(getFullShareText());
            window.open(`https://wa.me/?text=${text}`, '_blank');
        }

        function dispatchFacebook() {
            recordSocialDispatch('Facebook');
            const url = encodeURIComponent(document.getElementById('postTargetUrl').value);
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank');
        }

        function dispatchTwitter() {
            recordSocialDispatch('X (Twitter)');
            const text = encodeURIComponent(getFullShareText());
            window.open(`https://twitter.com/intent/tweet?text=${text}`, '_blank');
        }

        function dispatchProfileWithCopy(platform, profileUrl) {
            recordSocialDispatch(platform);
            navigator.clipboard.writeText(getFullShareText()).finally(() => {
                window.open(profileUrl, '_blank');
            });
        }

        function copyDraftToClipboard() {
            navigator.clipboard.writeText(getFullShareText()).then(() => {
                alert('Social draft copied to clipboard with all paragraphs and hashtags!');
            });
        }

        function syncChannels() {
            switchSocialTab('profile_links');
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateSocialPreview();
            refreshHashtagsPreview();
            @if(session('active_social_tab'))
                switchSocialTab('{{ session('active_social_tab') }}');
            @endif
        });
    </script>

@endsection
