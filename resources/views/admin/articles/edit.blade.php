@extends('layouts.admin')

@section('title', 'Edit Editorial Article — ' . $article->title . ' — DIVINGEMS Admin')
@section('breadcrumb', 'Content / Edit Article')

@section('content')

    <div class="admin-header-row" style="margin-bottom: 20px;">
        <div>
            <h1 class="admin-page-title">Edit Editorial Article / Blog Post</h1>
            <p class="admin-page-sub">Supports Voice-to-Text dictation in Hindi & English, rich visual & HTML source editor, paragraph modules, multi-photo insertions, and bottom product attachments.</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('admin.articles.index') }}" class="btn-admin-white">← Back to Articles</a>
            <a href="{{ route('journal.show', $article->slug) }}" target="_blank" class="btn-admin-gold">View on Site ↗</a>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20; display: flex; align-items: center; gap: 8px;">
            <strong>✓</strong> <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Voice Typing Control Bar -->
    <div style="background: #FFF; border: 1px solid #EAE0CE; border-left: 4px solid #A67C37; border-radius: 6px; padding: 12px 20px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.02);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background: #E53935; animation: pingDot 1.6s infinite;"></span>
            <strong style="font-size: 13px; color: #141414;">Voice-to-Text (Voice Typing):</strong>
            <span style="font-size: 13px; color: #555;">Click mic <span style="color: #A67C37; font-weight: 700;">🎤</span> beside any field or in editor toolbar to dictate</span>
        </div>
        <div style="display: flex; align-items: center; gap: 8px;">
            <span style="font-size: 12px; font-weight: 600; color: #777;">Dictation Language:</span>
            <button type="button" id="langBtnHi" onclick="switchArticleVoiceLang('hi')" style="padding: 4px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; border: 1px solid #A67C37; background: #A67C37; color: #FFF; cursor: pointer;">
                Hindi (हिन्दी)
            </button>
            <button type="button" id="langBtnEn" onclick="switchArticleVoiceLang('en')" style="padding: 4px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; border: 1px solid #D8CFC4; background: #FAF7F2; color: #444; cursor: pointer;">
                English
            </button>
        </div>
    </div>

    <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" id="articleEditForm">
        @csrf
        @method('PUT')

        <div style="display: grid; grid-template-columns: 2.3fr 1fr; gap: 28px; align-items: start;">
            
            <!-- Left Column: Title, Excerpt, Content Modules, Attached Products -->
            <div>
                <div class="admin-card" style="margin-bottom: 24px;">
                    
                    <!-- Blog Title -->
                    <div class="admin-form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                            <label class="admin-label" style="margin: 0;">Article / Blog Title *</label>
                            <div style="display: flex; gap: 8px;">
                                <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#articleTitleInput')">
                                    🎤 Voice Dictate
                                </button>
                                <button type="button" class="transliterate-btn" onclick="transformHindiToEnglish('#articleTitleInput', '#articleTitleInput', '#articleSlugInput')">
                                    🔄 Hindi → English & Slug
                                </button>
                            </div>
                        </div>
                        <input type="text" name="title" id="articleTitleInput" class="admin-input" 
                               value="{{ old('title', $article->title) }}" required>
                    </div>

                    <!-- URL Slug -->
                    <div class="admin-form-group">
                        <label class="admin-label">URL Slug *</label>
                        <input type="text" name="slug" id="articleSlugInput" class="admin-input" 
                               value="{{ old('slug', $article->slug) }}">
                        <div style="font-size: 11px; color: #8A8175; margin-top: 4px;">Public URL: https://www.divingems.com/journal/{{ $article->slug }}</div>
                    </div>

                    <!-- Short Excerpt / Summary -->
                    <div class="admin-form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                            <label class="admin-label" style="margin: 0;">Short Excerpt / Subtitle *</label>
                            <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#articleExcerptInput')">
                                🎤 Voice Dictate
                            </button>
                        </div>
                        <textarea name="subtitle" id="articleExcerptInput" class="admin-textarea" rows="3">{{ old('subtitle', $article->subtitle) }}</textarea>
                    </div>

                    <!-- Full Article Content & Paragraph Modules with Multi-Photo Upload & Raw HTML Mode -->
                    <div class="admin-form-group" style="margin-bottom: 0;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; flex-wrap: wrap; gap: 8px;">
                            <div>
                                <label class="admin-label" style="margin: 0;">Full Article Content & Paragraph Builder *</label>
                                <div style="font-size: 11px; color: #7A7670;">Supports inline images, multi-photo galleries, voice typing, and direct HTML editing.</div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#visualContentEditor')">
                                    🎤 Voice Dictate
                                </button>
                                <div style="display: inline-flex; border: 1px solid #D8CFC4; border-radius: 4px; overflow: hidden;">
                                    <button type="button" id="tabVisual" onclick="switchEditorMode('visual')" style="padding: 4px 10px; font-size: 11px; font-weight: 700; background: #141414; color: #FFF; border: none; cursor: pointer;">
                                        Visual Editor
                                    </button>
                                    <button type="button" id="tabHtml" onclick="switchEditorMode('html')" style="padding: 4px 10px; font-size: 11px; font-weight: 600; background: #FAF7F2; color: #333; border: none; border-left: 1px solid #D8CFC4; cursor: pointer;">
                                        &lt;&gt; HTML Source
                                    </button>
                                    <button type="button" id="tabPreview" onclick="switchEditorMode('preview')" style="padding: 4px 10px; font-size: 11px; font-weight: 600; background: #FAF7F2; color: #333; border: none; border-left: 1px solid #D8CFC4; cursor: pointer;">
                                        👁 Preview
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Module Insertion Helper Bar -->
                        <div style="background: #FAF7F2; border: 1px solid #EAE0CE; border-bottom: none; border-radius: 6px 6px 0 0; padding: 8px 12px; display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                            <span style="font-size: 11px; font-weight: 700; color: #8A6D1C; text-transform: uppercase;">+ Add Modules:</span>

                            <!-- Insert Image from Media Library -->
                            <button type="button" onclick="openMediaPickerForArticle()" class="btn-admin-gold" style="padding: 4px 10px; font-size: 11px; margin: 0;">
                                🖼 Media Library Photo
                            </button>

                            <!-- Direct Inline Photo Upload -->
                            <label class="btn-admin-white" style="padding: 4px 10px; font-size: 11px; margin: 0; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                                📁 Upload Photo into Article
                                <input type="file" id="inlinePhotoUploader" accept="image/*" style="display: none;" onchange="handleInlinePhotoUpload(this)">
                            </label>

                            <!-- Insert Multi-Photo Gallery Grid -->
                            <button type="button" onclick="insertMultiPhotoGallery()" class="btn-admin-white" style="padding: 4px 10px; font-size: 11px; margin: 0;">
                                📸 2-Column Photo Gallery
                            </button>

                            <!-- Insert Mindful Paragraph Section -->
                            <button type="button" onclick="insertParagraphSection()" class="btn-admin-white" style="padding: 4px 10px; font-size: 11px; margin: 0;">
                                📝 Paragraph Section
                            </button>

                            <!-- Insert Highlight Callout -->
                            <button type="button" onclick="insertQuoteBox()" class="btn-admin-white" style="padding: 4px 10px; font-size: 11px; margin: 0;">
                                📦 Sacred Insight Box
                            </button>
                        </div>

                        <!-- Editor Formatting Toolbar -->
                        <div id="editorToolbar" style="background: #F5EFEB; border: 1px solid #EAE0CE; border-bottom: none; padding: 6px 12px; display: flex; align-items: center; flex-wrap: wrap; gap: 6px;">
                            <select onchange="formatDoc('formatBlock', this.value); this.selectedIndex=0;" style="padding: 3px 6px; font-size: 11px; border: 1px solid #D8CFC4; border-radius: 3px; background: #FFF;">
                                <option value="" selected>STYLE: Heading...</option>
                                <option value="h2">Heading 2 (H2)</option>
                                <option value="h3">Heading 3 (H3)</option>
                                <option value="h4">Heading 4 (H4)</option>
                                <option value="p">Paragraph</option>
                            </select>

                            <button type="button" onclick="formatDoc('fontSize', '4')" title="Font Size A+" style="padding: 3px 6px; font-size: 11px; font-weight: 700; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">A+</button>
                            <button type="button" onclick="formatDoc('fontSize', '2')" title="Font Size A-" style="padding: 3px 6px; font-size: 10px; font-weight: 700; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">A-</button>

                            <span style="height: 16px; width: 1px; background: #D8CFC4; margin: 0 2px;"></span>

                            <button type="button" onclick="formatDoc('bold')" title="Bold" style="padding: 3px 6px; font-size: 11px; font-weight: 700; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">B</button>
                            <button type="button" onclick="formatDoc('italic')" title="Italic" style="padding: 3px 6px; font-size: 11px; font-style: italic; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">I</button>
                            <button type="button" onclick="formatDoc('underline')" title="Underline" style="padding: 3px 6px; font-size: 11px; text-decoration: underline; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">U</button>
                            <button type="button" onclick="formatDoc('strikeThrough')" title="Strikethrough" style="padding: 3px 6px; font-size: 11px; text-decoration: line-through; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">S</button>

                            <span style="height: 16px; width: 1px; background: #D8CFC4; margin: 0 2px;"></span>

                            <button type="button" onclick="formatDoc('insertUnorderedList')" title="Bullet List" style="padding: 3px 6px; font-size: 11px; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">• List</button>
                            <button type="button" onclick="formatDoc('insertOrderedList')" title="Numbered List" style="padding: 3px 6px; font-size: 11px; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">1. List</button>
                            <button type="button" onclick="formatDoc('insertHorizontalRule')" title="Divider" style="padding: 3px 6px; font-size: 11px; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">— Line</button>
                        </div>

                        <!-- Visual Editable Content Area -->
                        <div id="visualContentEditor" contenteditable="true" 
                             style="min-height: 380px; padding: 20px; border: 1px solid #EAE0CE; border-radius: 0 0 6px 6px; background: #FFFFFF; font-size: 15px; line-height: 1.8; color: #2B2824; outline: none; overflow-y: auto;">
                            {!! old('content', $article->content) !!}
                        </div>

                        <!-- Raw HTML Textarea (Bidirectional Sync) -->
                        <textarea name="content" id="rawContentTextarea" style="display: none; width: 100%; min-height: 380px; padding: 16px; border: 1px solid #EAE0CE; border-radius: 0 0 6px 6px; font-family: 'Courier New', monospace; font-size: 13px; line-height: 1.6; background: #1A1A1A; color: #A5D6A7;">{!! old('content', $article->content) !!}</textarea>

                        <!-- Preview Div -->
                        <div id="previewContentDiv" style="display: none; min-height: 380px; padding: 24px; border: 1px solid #EAE0CE; border-radius: 0 0 6px 6px; background: #FAF7F2; line-height: 1.8;"></div>

                        <div style="font-size: 11px; color: #8A6418; background: #FFFDF9; border: 1px dashed #D4AF37; padding: 6px 12px; border-radius: 4px; margin-top: 8px;">
                            💡 <strong>Tip:</strong> You can edit directly in <strong>Visual Editor</strong> or switch to <strong>&lt;&gt; HTML Source</strong> mode to modify direct HTML tags. Click the mic button to dictate paragraphs in Hindi or English.
                        </div>
                    </div>

                </div>

                <!-- Attached Products / Recommended Items Module (Bottom Attachment) -->
                @php
                    $storyMeta = $article->in_this_story ?: [];
                    $selectedRecProducts = $storyMeta['recommended_products'] ?? [];
                    $savedVideoUrl = $storyMeta['video_url'] ?? '';
                    $socialSaved = $storyMeta['social_links'] ?? [];
                @endphp
                <div class="admin-card" style="margin-bottom: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
                        <div>
                            <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; margin: 0; color: #141414;">
                                🛍 Attached Products & Sacred Pieces (Displays at Bottom of Blog)
                            </h3>
                            <div style="font-size: 11px; color: #7A7670;">Select products to attach to this article. They will be displayed at the bottom of the article on the public store with photos, pricing, and direct "View Piece" buttons.</div>
                        </div>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <span id="selectedProductCountBadge" style="background: #E8F5E9; color: #2E7D32; font-weight: 700; font-size: 11px; padding: 4px 10px; border-radius: 12px; border: 1px solid #C8E6C9;">
                                {{ count($selectedRecProducts) }} Products Attached
                            </span>
                            <button type="button" onclick="toggleSelectAllProducts(true)" style="background: #FFF; border: 1px solid #D8CFC4; padding: 3px 8px; font-size: 11px; border-radius: 3px; cursor: pointer;">Select All</button>
                            <button type="button" onclick="toggleSelectAllProducts(false)" style="background: #FFF; border: 1px solid #D8CFC4; padding: 3px 8px; font-size: 11px; border-radius: 3px; cursor: pointer;">Clear</button>
                        </div>
                    </div>

                    <!-- Search Filter for Products -->
                    <div style="margin-bottom: 14px;">
                        <input type="text" id="productSearchFilter" placeholder="Search products by title..." 
                               oninput="filterRecommendedProducts(this.value)"
                               style="width: 100%; padding: 8px 12px; border: 1px solid #D8CFC4; border-radius: 4px; font-size: 13px; background: #FAF7F2;">
                    </div>

                    <!-- Product Checkbox Grid -->
                    <div id="recommendedProductGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 12px; max-height: 290px; overflow-y: auto; padding: 4px;">
                        @foreach($products as $p)
                            @php
                                $isChecked = in_array($p->id, $selectedRecProducts);
                            @endphp
                            <label class="rec-product-card" data-title="{{ strtolower($p->name) }}" style="display: flex; align-items: center; gap: 10px; padding: 8px 12px; border: 1px solid {{ $isChecked ? '#B6893B' : '#EAE0CE' }}; border-radius: 4px; background: {{ $isChecked ? '#FDF9EE' : '#FFF' }}; cursor: pointer; transition: all 0.15s;">
                                <input type="checkbox" name="recommended_products[]" value="{{ $p->id }}" {{ $isChecked ? 'checked' : '' }} onchange="updateSelectedProductCount()" style="cursor: pointer;">
                                <img src="{{ $p->main_image_url }}" style="width: 42px; height: 42px; object-fit: cover; border-radius: 3px; border: 1px solid #EAE0CE;">
                                <div style="flex: 1; overflow: hidden;">
                                    <div style="font-size: 12px; font-weight: 600; color: #141414; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $p->name }}</div>
                                    <div style="font-size: 11px; color: #A67C37; font-weight: 700;">{{ $p->formatted_price }}</div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Video & Social Media Links -->
                <div class="admin-card" style="margin-bottom: 24px;">
                    <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; margin: 0 0 12px 0; color: #141414;">
                        🎥 Video & Social Community Links
                    </h3>

                    <div style="margin-bottom: 14px;">
                        <label class="admin-label">YouTube or MP4 Video Embed URL</label>
                        <input type="url" name="video_url" class="admin-input" placeholder="https://www.youtube.com/watch?v=..." value="{{ old('video_url', $savedVideoUrl) }}">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                        <div>
                            <label class="admin-label">WhatsApp Share / Enquiry Link</label>
                            <input type="text" name="social_whatsapp" class="admin-input" value="{{ old('social_whatsapp', $socialSaved['whatsapp'] ?? 'https://wa.me/919569896239') }}">
                        </div>
                        <div>
                            <label class="admin-label">Instagram Link</label>
                            <input type="text" name="social_instagram" class="admin-input" value="{{ old('social_instagram', $socialSaved['instagram'] ?? 'https://instagram.com/divingems') }}">
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column: Cover Photo & Publication Controls -->
            <div>
                <!-- Cover Image Card with Modern Drag & Drop Uploader -->
                <div class="admin-card" style="margin-bottom: 24px;">
                    <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; margin: 0 0 12px 0; color: #141414;">
                        🖼 Article Cover Image
                    </h3>

                    <div class="dropzone-preview-wrap" style="height: 180px; margin-bottom: 10px;">
                        <img id="coverPreviewImg" src="{{ asset($article->featured_image ?: 'images/blog/home-guide-gemstones.png') }}" alt="Cover">
                        <span class="dropzone-overlay-btn">Cover Photo</span>
                    </div>

                    <input type="hidden" name="featured_image_path" id="featuredImagePathInput" value="{{ old('featured_image_path', $article->featured_image) }}">

                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <label class="btn-admin-white" style="cursor: pointer; padding: 7px 12px; font-size: 12px; text-align: center; margin: 0;">
                            📁 Choose Local File
                            <input type="file" name="image" accept="image/*" style="display: none;" onchange="previewLocalImage(this, '#coverPreviewImg')">
                        </label>

                        <button type="button" class="btn-admin-gold" style="padding: 7px 12px; font-size: 12px; justify-content: center;" onclick="openMediaPicker('#featuredImagePathInput', '#coverPreviewImg')">
                            🖼 Choose from Media Library
                        </button>
                    </div>

                    <div style="font-size: 11px; color: #78716C; margin-top: 10px; border-top: 1px solid #FAF7F2; padding-top: 8px;">
                        <strong>Presets:</strong> 
                        <a href="javascript:void(0)" onclick="setCoverPreset('images/blog/home-guide-gemstones.png')" style="color: #A67C37; margin: 0 4px;">Gemstones</a> · 
                        <a href="javascript:void(0)" onclick="setCoverPreset('images/blog/home-zodiac-bracelets.png')" style="color: #A67C37; margin: 0 4px;">Zodiac</a> · 
                        <a href="javascript:void(0)" onclick="setCoverPreset('images/blog/home-peaceful-ritual.png')" style="color: #A67C37; margin: 0 4px;">Rituals</a> · 
                        <a href="javascript:void(0)" onclick="setCoverPreset('images/blog/article-small-rituals.png')" style="color: #A67C37; margin: 0 4px;">Care Guide</a>
                    </div>
                </div>

                <!-- Publication Controls -->
                <div class="admin-card" style="position: sticky; top: 80px;">
                    <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; margin: 0 0 16px 0; border-bottom: 1px solid #EAE0CE; padding-bottom: 10px; color: #141414;">
                        Publication Controls
                    </h3>

                    <div class="admin-form-group">
                        <label class="admin-label">Category *</label>
                        <select name="category_id" class="admin-select" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $article->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Type Badge *</label>
                        <select name="type_badge" class="admin-select">
                            <option value="JOURNAL" {{ $article->type_badge == 'JOURNAL' ? 'selected' : '' }}>JOURNAL</option>
                            <option value="GUIDE" {{ $article->type_badge == 'GUIDE' ? 'selected' : '' }}>GUIDE</option>
                            <option value="ARTICLE" {{ $article->type_badge == 'ARTICLE' ? 'selected' : '' }}>ARTICLE</option>
                            <option value="THE ZODIAC EDIT" {{ $article->type_badge == 'THE ZODIAC EDIT' ? 'selected' : '' }}>THE ZODIAC EDIT</option>
                            <option value="SACRED RITUALS" {{ $article->type_badge == 'SACRED RITUALS' ? 'selected' : '' }}>SACRED RITUALS</option>
                            <option value="GEMSTONE GUIDE" {{ $article->type_badge == 'GEMSTONE GUIDE' ? 'selected' : '' }}>GEMSTONE GUIDE</option>
                        </select>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Estimated Read Time</label>
                        <input type="text" name="read_time" value="{{ old('read_time', $article->read_time) }}" class="admin-input">
                    </div>

                    <div style="background: #FAF7F2; border: 1px solid #EAE0CE; padding: 12px 14px; border-radius: 4px; margin-bottom: 20px;">
                        <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; cursor: pointer;">
                            <input type="checkbox" name="is_published" value="1" {{ $article->is_published ? 'checked' : '' }}>
                            <span style="font-size: 13px; font-weight: 600; color: #141414;">Published Live</span>
                        </label>

                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" name="is_featured" value="1" {{ $article->is_featured ? 'checked' : '' }}>
                            <span style="font-size: 13px; font-weight: 600; color: #141414;">Feature on Journal Index</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 12px 20px; font-size: 1rem; font-weight: 700;">
                        💾 Save Article Changes
                    </button>
                </div>
            </div>

        </div>
    </form>

    <script>
        function switchArticleVoiceLang(lang) {
            setVoiceLanguage(lang);
            const btnHi = document.getElementById('langBtnHi');
            const btnEn = document.getElementById('langBtnEn');
            if (lang === 'hi') {
                btnHi.style.background = '#A67C37';
                btnHi.style.color = '#FFF';
                btnHi.style.borderColor = '#A67C37';
                btnEn.style.background = '#FAF7F2';
                btnEn.style.color = '#444';
                btnEn.style.borderColor = '#D8CFC4';
            } else {
                btnEn.style.background = '#A67C37';
                btnEn.style.color = '#FFF';
                btnEn.style.borderColor = '#A67C37';
                btnHi.style.background = '#FAF7F2';
                btnHi.style.color = '#444';
                btnHi.style.borderColor = '#D8CFC4';
            }
        }

        function formatDoc(cmd, value = null) {
            document.getElementById('visualContentEditor').focus();
            document.execCommand(cmd, false, value);
            syncContent();
        }

        function insertQuoteBox() {
            const html = '<div style="background: #FAF7F2; border-left: 4px solid #D4AF37; padding: 16px 20px; margin: 20px 0; font-style: italic; color: #333; font-size: 15px;">"Write your highlighted devotional quote or gemstone insight here..."</div><p><br></p>';
            document.getElementById('visualContentEditor').focus();
            document.execCommand('insertHTML', false, html);
            syncContent();
        }

        function insertParagraphSection() {
            const html = '<section style="margin: 28px 0; padding-bottom: 16px; border-bottom: 1px solid #FAF7F2;"><h2 style="font-family: Georgia, serif; font-size: 1.8rem; color: #141414; margin-bottom: 10px;">New Section Sub-Heading</h2><p style="font-size: 15px; line-height: 1.8; color: #333;">Write or dictate your mindful story paragraph here...</p></section><p><br></p>';
            document.getElementById('visualContentEditor').focus();
            document.execCommand('insertHTML', false, html);
            syncContent();
        }

        function insertMultiPhotoGallery() {
            const html = `
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin: 24px 0;">
                    <div style="text-align: center;">
                        <img src="/images/categories/natural-gemstones.png" style="width: 100%; height: 200px; object-fit: cover; border-radius: 4px; border: 1px solid #EAE0CE;">
                        <div style="font-size: 11px; color: #78716C; margin-top: 5px; font-style: italic;">Photo 1 Description / Caption</div>
                    </div>
                    <div style="text-align: center;">
                        <img src="/images/categories/sacred-essentials.png" style="width: 100%; height: 200px; object-fit: cover; border-radius: 4px; border: 1px solid #EAE0CE;">
                        <div style="font-size: 11px; color: #78716C; margin-top: 5px; font-style: italic;">Photo 2 Description / Caption</div>
                    </div>
                </div>
                <p><br></p>
            `;
            document.getElementById('visualContentEditor').focus();
            document.execCommand('insertHTML', false, html);
            syncContent();
        }

        function openMediaPickerForArticle() {
            openMediaPicker('#featuredImagePathInput', null);
            const originalSelect = window.selectMediaItem;
            window.selectMediaItem = function(relPath, fullUrl) {
                const imgHtml = `<figure style="text-align: center; margin: 20px 0;"><img src="${fullUrl}" alt="Article Illustration" style="max-width: 100%; border-radius: 4px; border: 1px solid #EAE0CE; box-shadow: 0 4px 12px rgba(0,0,0,0.06);"><figcaption style="font-size: 12px; color: #78716C; margin-top: 6px; font-style: italic;">Illustration / Gemstone Detail</figcaption></figure><p><br></p>`;
                document.getElementById('visualContentEditor').focus();
                document.execCommand('insertHTML', false, imgHtml);
                syncContent();
                window.selectMediaItem = originalSelect;
                closeMediaPicker();
            };
        }

        function handleInlinePhotoUpload(input) {
            if (!input.files || input.files.length === 0) return;
            const file = input.files[0];
            const formData = new FormData();
            formData.append('file', file);
            formData.append('_token', '{{ csrf_token() }}');

            fetch('{{ route("admin.media.upload") }}', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.media) {
                    const imgHtml = `<figure style="text-align: center; margin: 20px 0;"><img src="${data.media.url}" alt="${file.name}" style="max-width: 100%; border-radius: 4px; border: 1px solid #EAE0CE; box-shadow: 0 4px 12px rgba(0,0,0,0.06);"><figcaption style="font-size: 12px; color: #78716C; margin-top: 6px; font-style: italic;">${file.name}</figcaption></figure><p><br></p>`;
                    document.getElementById('visualContentEditor').focus();
                    document.execCommand('insertHTML', false, imgHtml);
                    syncContent();
                } else {
                    alert('Upload failed: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(err => {
                console.error(err);
                alert('Upload error.');
            });
        }

        function switchEditorMode(mode) {
            const visual = document.getElementById('visualContentEditor');
            const raw = document.getElementById('rawContentTextarea');
            const preview = document.getElementById('previewContentDiv');
            const toolbar = document.getElementById('editorToolbar');

            const tabV = document.getElementById('tabVisual');
            const tabH = document.getElementById('tabHtml');
            const tabP = document.getElementById('tabPreview');

            [tabV, tabH, tabP].forEach(t => {
                t.style.background = '#FAF7F2';
                t.style.color = '#333';
            });

            if (mode === 'visual') {
                syncFromRaw();
                visual.style.display = 'block';
                raw.style.display = 'none';
                preview.style.display = 'none';
                toolbar.style.opacity = '1';
                toolbar.style.pointerEvents = 'auto';
                tabV.style.background = '#141414';
                tabV.style.color = '#FFF';
            } else if (mode === 'html') {
                syncContent();
                visual.style.display = 'none';
                raw.style.display = 'block';
                preview.style.display = 'none';
                toolbar.style.opacity = '0.4';
                toolbar.style.pointerEvents = 'none';
                tabH.style.background = '#141414';
                tabH.style.color = '#FFF';
            } else if (mode === 'preview') {
                syncContent();
                preview.innerHTML = raw.value;
                visual.style.display = 'none';
                raw.style.display = 'none';
                preview.style.display = 'block';
                toolbar.style.opacity = '0.4';
                toolbar.style.pointerEvents = 'none';
                tabP.style.background = '#141414';
                tabP.style.color = '#FFF';
            }
        }

        function syncContent() {
            const visual = document.getElementById('visualContentEditor');
            const raw = document.getElementById('rawContentTextarea');
            if (visual && raw) raw.value = visual.innerHTML;
        }

        function syncFromRaw() {
            const visual = document.getElementById('visualContentEditor');
            const raw = document.getElementById('rawContentTextarea');
            if (visual && raw) visual.innerHTML = raw.value;
        }

        function setCoverPreset(path) {
            document.getElementById('featuredImagePathInput').value = path;
            document.getElementById('coverPreviewImg').src = '/' + path.replace(/^\//, '');
        }

        function updateSelectedProductCount() {
            const cbs = document.querySelectorAll('input[name="recommended_products[]"]:checked');
            const badge = document.getElementById('selectedProductCountBadge');
            if (badge) badge.textContent = `${cbs.length} Products Attached`;

            document.querySelectorAll('.rec-product-card').forEach(card => {
                const cb = card.querySelector('input[type="checkbox"]');
                if (cb && cb.checked) {
                    card.style.borderColor = '#B6893B';
                    card.style.background = '#FDF9EE';
                } else {
                    card.style.borderColor = '#EAE0CE';
                    card.style.background = '#FFF';
                }
            });
        }

        function toggleSelectAllProducts(checkAll) {
            const cbs = document.querySelectorAll('input[name="recommended_products[]"]');
            cbs.forEach(cb => cb.checked = checkAll);
            updateSelectedProductCount();
        }

        function filterRecommendedProducts(query) {
            const q = query.toLowerCase().trim();
            document.querySelectorAll('.rec-product-card').forEach(card => {
                const title = card.getAttribute('data-title') || '';
                card.style.display = title.includes(q) ? 'flex' : 'none';
            });
        }

        document.getElementById('visualContentEditor').addEventListener('input', syncContent);
        document.getElementById('rawContentTextarea').addEventListener('input', syncFromRaw);
        document.getElementById('articleEditForm').addEventListener('submit', syncContent);
    </script>

@endsection
