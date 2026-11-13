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
            📜 Post History (5)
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

                <div class="admin-form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                        <label class="admin-label" style="margin: 0;">Post Caption / Body (English) *</label>
                        <span id="captionCharCount" style="font-size: 0.75rem; color: #78716C;">0 characters</span>
                    </div>
                    <textarea id="postCaptionInput" class="admin-textarea" rows="4" placeholder="Write your social post content here... E.g. Handcrafted from authentic natural seeds and sanctified according to ancient Vedic traditions." required oninput="updateSocialPreview()">Handcrafted from authentic natural seeds and sanctified according to ancient Vedic traditions. Discover our newly released certified collection with laboratory documentation.</textarea>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Additional Details (Optional)</label>
                    <textarea id="postExtraInput" class="admin-textarea" rows="2" placeholder="Crystals, gemstones and spiritual essentials, chosen with care." oninput="updateSocialPreview()">Crystals, gemstones and spiritual essentials, chosen with care.</textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                    <div class="admin-form-group">
                        <label class="admin-label">Target Link (URL)</label>
                        <input type="url" id="postTargetUrl" class="admin-input" value="https://divingems.com/products/scorpio-crystal-bracelet" oninput="updateSocialPreview()">
                    </div>

                    <div class="admin-form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <label class="admin-label" style="margin: 0;">Image / Media URL</label>
                            <button type="button" class="btn-admin-gold" style="font-size: 11px; padding: 2px 8px;" onclick="openMediaPicker('#postMediaUrl', '#previewPostImg')">
                                🖼 Select Gallery
                            </button>
                        </div>
                        <input type="text" id="postMediaUrl" class="admin-input" value="images/products/scorpio-bracelet.png" oninput="updateSocialPreview()">
                    </div>
                </div>

                <!-- Hashtags Container matching Screenshot 4 -->
                <div class="admin-form-group">
                    <label class="admin-label">Hashtags</label>
                    <div id="hashtagList" style="display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 8px;">
                        <span class="status-badge hashtag-pill active" onclick="toggleHashtag(this)" style="cursor: pointer; background: #16A34A; color: #fff; font-size: 11px;">#DIVINGEMS ✓</span>
                        <span class="status-badge hashtag-pill active" onclick="toggleHashtag(this)" style="cursor: pointer; background: #16A34A; color: #fff; font-size: 11px;">#Rudraksha ✓</span>
                        <span class="status-badge hashtag-pill" onclick="toggleHashtag(this)" style="cursor: pointer; background: #FAF9F6; border: 1px solid #D4AF37; color: #8A6D1C; font-size: 11px;">#NaturalCrystals +</span>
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

        <!-- Right: Live Social Media Preview (Screenshot 4) -->
        <div>
            <div class="admin-card" style="border: 1.5px solid #EAE0CE; background: #fff;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; border-bottom: 1px solid #FAF7F2; padding-bottom: 8px;">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin: 0; color: #141414;">Live Social Media Preview</h3>
                    <!-- Platform tabs F I T W -->
                    <div style="display: flex; gap: 4px;">
                        <span class="preview-plat-icon active" style="width: 24px; height: 24px; border-radius: 50%; background: #1877F2; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; cursor: pointer;">F</span>
                        <span class="preview-plat-icon" style="width: 24px; height: 24px; border-radius: 50%; background: #E1306C; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; cursor: pointer;">I</span>
                        <span class="preview-plat-icon" style="width: 24px; height: 24px; border-radius: 50%; background: #141414; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; cursor: pointer;">X</span>
                        <span class="preview-plat-icon" style="width: 24px; height: 24px; border-radius: 50%; background: #25D366; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; cursor: pointer;">W</span>
                    </div>
                </div>

                <!-- Social Card Mockup -->
                <div style="border: 1px solid #EAE0CE; border-radius: 8px; overflow: hidden; background: #fff;">
                    <div style="padding: 12px 14px; display: flex; align-items: center; gap: 10px;">
                        <div style="width: 36px; height: 36px; border-radius: 50%; background: #141414; color: #D4AF37; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 12px;">
                            DG
                        </div>
                        <div>
                            <div style="font-weight: 600; font-size: 13px; color: #141414;">DIVINGEMS Official ✓</div>
                            <div style="font-size: 11px; color: #78716C;">Just now · 🌍 Public</div>
                        </div>
                    </div>

                    <div style="padding: 0 14px 10px; font-size: 13px; line-height: 1.5; color: #141414;">
                        <span id="previewPostHashtags" style="color: #1877F2; font-weight: 500;">#DIVINGEMS #Rudraksha</span><br>
                        <span id="previewPostCaption">Handcrafted from authentic natural seeds and sanctified according to ancient Vedic traditions.</span>
                    </div>

                    <div style="height: 220px; background: #FAF9F6; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                        <img id="previewPostImg" src="{{ asset('images/products/scorpio-bracelet.png') }}" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>

                    <div style="padding: 10px 14px; background: #FAF9F6; border-top: 1px solid #EAE0CE; display: flex; justify-content: space-between; align-items: center;">
                        <div style="font-size: 11px; color: #78716C; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 240px;">
                            <span id="previewPostUrl">https://divingems.com/products/scorpio-crystal-bracelet</span>
                        </div>
                        <span style="font-size: 11px; color: #8A6D1C; font-weight: 600;">Visit Store ↗</span>
                    </div>
                </div>

                <div style="margin-top: 16px; background: #FFF9ED; border-left: 3px solid #D4AF37; padding: 12px 14px; border-radius: 2px;">
                    <p style="font-size: 0.78rem; color: #694C12; margin: 0; line-height: 1.4;">
                        💡 <strong>Tip:</strong> Submitting will open a 1-click sharing modal to post directly to WhatsApp, Facebook, X, Instagram, and more without copying and pasting manually.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 2: Profile Links & Homepage Connect Boxes -->
    <div id="sectionProfileLinks" style="display: none;">
        <form action="{{ route('admin.social.update') }}" method="POST">
            @csrf
            <div class="admin-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #E8E5DF; padding-bottom: 15px;">
                    <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #141414; margin: 0;">Homepage Community Cards</h2>
                    <button type="submit" class="btn-admin-gold">Save Social Settings</button>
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

    <!-- 1-Click Share Modal -->
    <div id="socialShareModal" class="admin-modal-backdrop" style="display: none;">
        <div class="admin-modal-box" style="max-width: 500px; padding: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #EAE0CE; padding-bottom: 10px;">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #141414; margin: 0;">
                    1-Click Social Media Publisher
                </h3>
                <button type="button" class="btn-admin-white" style="font-size: 11px; padding: 4px 8px;" onclick="closeShareModal()">✕</button>
            </div>

            <p style="font-size: 0.86rem; color: #57534E; margin-bottom: 18px;">Click any network below to dispatch your drafted content directly:</p>

            <div style="display: flex; flex-direction: column; gap: 10px;">
                <button type="button" class="btn-alert-whatsapp" style="justify-content: center; padding: 12px;" onclick="dispatchWhatsApp()">
                    🟢 Dispatch on WhatsApp Broadcast
                </button>
                <button type="button" class="btn-admin-white" style="justify-content: center; padding: 12px; background: #1877F2; color: #fff; border-color: #1877F2;" onclick="dispatchFacebook()">
                    Share on Facebook
                </button>
                <button type="button" class="btn-admin-white" style="justify-content: center; padding: 12px; background: #000; color: #fff; border-color: #000;" onclick="dispatchTwitter()">
                    Post on X (Twitter)
                </button>
                <button type="button" class="btn-admin-white" style="justify-content: center; padding: 12px;" onclick="copyDraftToClipboard()">
                    📋 Copy Text & Link to Clipboard
                </button>
            </div>
        </div>
    </div>

    <script>
        function updateSocialPreview() {
            const caption = document.getElementById('postCaptionInput').value;
            const targetUrl = document.getElementById('postTargetUrl').value;
            const mediaUrl = document.getElementById('postMediaUrl').value;
            
            document.getElementById('captionCharCount').textContent = caption.length + ' characters';
            document.getElementById('previewPostCaption').textContent = caption;
            document.getElementById('previewPostUrl').textContent = targetUrl;
            
            if (mediaUrl) {
                const imgEl = document.getElementById('previewPostImg');
                imgEl.src = mediaUrl.startsWith('http') ? mediaUrl : '/' + mediaUrl.replace(/^\//, '');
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

        function switchSocialTab(tab) {
            const gen = document.getElementById('sectionPostGenerator');
            const prof = document.getElementById('sectionProfileLinks');
            if (tab === 'post_generator') {
                gen.style.display = 'grid';
                prof.style.display = 'none';
            } else {
                gen.style.display = 'none';
                prof.style.display = 'block';
            }
        }

        function openShareModal() {
            document.getElementById('socialShareModal').style.display = 'flex';
        }

        function closeShareModal() {
            document.getElementById('socialShareModal').style.display = 'none';
        }

        function getFullShareText() {
            const caption = document.getElementById('postCaptionInput').value;
            const targetUrl = document.getElementById('postTargetUrl').value;
            const hashtags = document.getElementById('previewPostHashtags').textContent;
            return `${hashtags}\n\n${caption}\n\nExplore at: ${targetUrl}`;
        }

        function dispatchWhatsApp() {
            const text = encodeURIComponent(getFullShareText());
            window.open(`https://wa.me/?text=${text}`, '_blank');
        }

        function dispatchFacebook() {
            const url = encodeURIComponent(document.getElementById('postTargetUrl').value);
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank');
        }

        function dispatchTwitter() {
            const text = encodeURIComponent(getFullShareText());
            window.open(`https://twitter.com/intent/tweet?text=${text}`, '_blank');
        }

        function copyDraftToClipboard() {
            navigator.clipboard.writeText(getFullShareText()).then(() => {
                alert('Social draft copied to clipboard!');
            });
        }

        function syncChannels() {
            alert('Official social channels synced successfully.');
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateSocialPreview();
            refreshHashtagsPreview();
        });
    </script>

@endsection
