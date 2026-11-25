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
                        <!-- Module Insertion Helper Bar -->
                        <div style="background: #FAF7F2; border: 1px solid #EAE0CE; border-bottom: none; border-radius: 6px 6px 0 0; padding: 10px 14px; display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                            <span style="font-size: 11px; font-weight: 700; color: #8A6D1C; text-transform: uppercase;">+ Add to Article:</span>

                            <!-- Direct Inline Photo Upload (Supports Multiple Files at Once) -->
                            <label id="multiInlinePhotoWrap" class="btn-admin-gold" style="padding: 5px 12px; font-size: 11px; margin: 0; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; font-weight: 700;">
                                📁 Upload Photo(s) into Article
                                <input type="file" id="inlineMultiPhotoUploader" accept="image/*" multiple style="display: none;" onchange="handleInlineMultiPhotoUpload(this)">
                            </label>

                            <!-- Insert Image from Media Library -->
                            <button type="button" onclick="openMediaPickerForArticle()" class="btn-admin-white" style="padding: 5px 10px; font-size: 11px; margin: 0;">
                                🖼 Media Library Photo
                            </button>

                            <!-- Insert 2-Photo Gallery Grid -->
                            <button type="button" onclick="insertMultiPhotoGallery(2)" class="btn-admin-white" style="padding: 5px 10px; font-size: 11px; margin: 0;">
                                📸 2-Photo Row
                            </button>

                            <!-- Insert 3-Photo Gallery Grid -->
                            <button type="button" onclick="insertMultiPhotoGallery(3)" class="btn-admin-white" style="padding: 5px 10px; font-size: 11px; margin: 0;">
                                📸 3-Photo Row
                            </button>

                            <!-- Insert Mindful Paragraph Section -->
                            <button type="button" onclick="insertParagraphSection()" class="btn-admin-white" style="padding: 5px 10px; font-size: 11px; margin: 0;">
                                📝 Paragraph Section
                            </button>

                            <!-- Insert Highlight Callout -->
                            <button type="button" onclick="insertQuoteBox()" class="btn-admin-white" style="padding: 5px 10px; font-size: 11px; margin: 0;">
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

                <!-- Dedicated In-Article Photos (बीच-बीच की 2 से 3 तस्वीरें) -->
                @php
                    $storyMeta = $article->in_this_story ?: [];
                    $existingGallery = $storyMeta['gallery_images'] ?? [];
                    $selectedRecProducts = $storyMeta['recommended_products'] ?? [];
                    $savedVideoUrl = $storyMeta['video_url'] ?? '';
                    $socialSaved = $storyMeta['social_links'] ?? [];
                @endphp
                <div class="admin-card" style="margin-bottom: 24px; border-left: 4px solid #D4AF37;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
                        <div>
                            <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; margin: 0; color: #141414;">
                                📸 In-Article Photos (आर्टिकल के बीच-बीच की 2 से 3 तस्वीरें)
                            </h3>
                            <div style="font-size: 12px; color: #7A7670;">Upload up to 3 dedicated photos to place between paragraphs. You can insert them at cursor, after specific paragraphs, or as a gallery.</div>
                        </div>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                            <button type="button" class="btn-admin-white" style="font-size: 11px; padding: 5px 10px;" onclick="distributePhotosInParagraphs()">
                                ✨ Auto-Weave Photos between Paragraphs
                            </button>
                            <button type="button" class="btn-admin-gold" style="font-size: 11px; padding: 5px 10px;" onclick="insertGalleryGridFromSlots()">
                                🖼 Insert Photos as Gallery Grid
                            </button>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
                        @for($i = 1; $i <= 3; $i++)
                            @php
                                $slotPhoto = $existingGallery[$i - 1] ?? null;
                                $slotUrl = $slotPhoto['url'] ?? '';
                                $slotCaption = $slotPhoto['caption'] ?? '';
                            @endphp
                            <div style="background: #FAF7F2; border: 1.5px dashed #D8CFC4; border-radius: 6px; padding: 14px; position: relative;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                    <strong style="font-size: 12px; color: #8A6D1C; text-transform: uppercase;">Photo #{{ $i }}</strong>
                                    <span id="slotStatus_{{ $i }}" style="font-size: 10px; font-weight: 700; color: {{ $slotUrl ? '#2E7D32' : '#8A8175' }};">
                                        {{ $slotUrl ? '✓ Photo Ready' : 'Empty' }}
                                    </span>
                                </div>

                                <div style="width: 100%; height: 130px; border-radius: 4px; overflow: hidden; background: #FFF; border: 1px solid #EAE0CE; margin-bottom: 10px; display: flex; align-items: center; justify-content: center; position: relative;">
                                    <img id="slotImgPreview_{{ $i }}" src="{{ $slotUrl ? asset($slotUrl) : '' }}" style="width: 100%; height: 100%; object-fit: cover; {{ $slotUrl ? '' : 'display: none;' }}">
                                    <div id="slotPlaceholder_{{ $i }}" style="color: #A8A29E; font-size: 11px; text-align: center; {{ $slotUrl ? 'display: none;' : '' }}">
                                        <div style="font-size: 24px; margin-bottom: 4px;">📷</div>
                                        Upload or Select Photo {{ $i }}
                                    </div>
                                </div>

                                <input type="hidden" name="inset_photo_path_{{ $i }}" id="slotPathInput_{{ $i }}" value="{{ $slotUrl }}">

                                <div style="display: flex; gap: 6px; margin-bottom: 8px;">
                                    <label class="btn-admin-white" style="flex: 1; text-align: center; font-size: 11px; padding: 5px 8px; margin: 0; cursor: pointer;">
                                        📁 Upload
                                        <input type="file" name="inset_photo_{{ $i }}" accept="image/*" style="display: none;" onchange="handleSlotPhotoUpload(this, {{ $i }})">
                                    </label>
                                    <button type="button" class="btn-admin-white" style="flex: 1; font-size: 11px; padding: 5px 8px; margin: 0;" onclick="openMediaPicker('#slotPathInput_{{ $i }}', '#slotImgPreview_{{ $i }}', () => onSlotMediaPicked({{ $i }}))">
                                        🖼 Media
                                    </button>
                                </div>

                                <div style="margin-bottom: 8px;">
                                    <input type="text" name="inset_caption_{{ $i }}" id="slotCaptionInput_{{ $i }}" value="{{ $slotCaption }}" class="admin-input" placeholder="Photo {{ $i }} Caption / Description" style="font-size: 11px; padding: 6px 8px;">
                                </div>

                                <div style="display: flex; gap: 6px;">
                                    <button type="button" class="btn-admin-gold" style="flex: 1; font-size: 11px; padding: 5px 6px; justify-content: center;" onclick="insertSlotPhotoToEditor({{ $i }})">
                                        📥 Insert at Cursor
                                    </button>
                                    <button type="button" class="btn-admin-white" style="font-size: 11px; padding: 5px 6px;" title="Insert after Paragraph {{ $i }}" onclick="insertPhotoAfterParagraph({{ $i }})">
                                        After ¶{{ $i }}
                                    </button>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>

                <!-- Attached Products / Recommended Items Module (Bottom Attachment) -->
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
                    <div id="coverFileSelectedBadge" style="display: none; background: #E8F5E9; color: #2E7D32; font-size: 11px; font-weight: 700; padding: 6px 10px; border-radius: 4px; margin-bottom: 8px; border: 1px solid #C8E6C9;"></div>

                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <label class="btn-admin-white" style="cursor: pointer; padding: 8px 12px; font-size: 12px; text-align: center; margin: 0; font-weight: 600;">
                            📁 Choose Local File (नई फोटो चुनें)
                            <input type="file" name="image" id="coverFileInput" accept="image/*" style="display: none;" onchange="handleCoverFileSelect(this)">
                        </label>

                        <button type="button" class="btn-admin-gold" style="padding: 8px 12px; font-size: 12px; justify-content: center;" onclick="openMediaPicker('#featuredImagePathInput', '#coverPreviewImg')">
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

        // Modern, fail-safe HTML insertion at cursor or end of editor
        function insertHtmlAtCursor(html) {
            const editor = document.getElementById('visualContentEditor');
            editor.focus();
            const sel = window.getSelection();
            if (sel && sel.rangeCount > 0 && editor.contains(sel.anchorNode)) {
                const range = sel.getRangeAt(0);
                range.deleteContents();
                const el = document.createElement('div');
                el.innerHTML = html;
                const frag = document.createDocumentFragment();
                let node, lastNode;
                while ((node = el.firstChild)) {
                    lastNode = frag.appendChild(node);
                }
                range.insertNode(frag);
                if (lastNode) {
                    range.setStartAfter(lastNode);
                    range.collapse(true);
                    sel.removeAllRanges();
                    sel.addRange(range);
                }
            } else {
                editor.insertAdjacentHTML('beforeend', html);
            }
            syncContent();
        }

        function handleCoverFileSelect(input) {
            if (input.files && input.files[0]) {
                previewLocalImage(input, '#coverPreviewImg');
                const badge = document.getElementById('coverFileSelectedBadge');
                if (badge) {
                    badge.textContent = '✓ Selected File: ' + input.files[0].name;
                    badge.style.display = 'block';
                }
                const pathInput = document.getElementById('featuredImagePathInput');
                if (pathInput) pathInput.value = '';
            }
        }

        // Dedicated Slot Photo Upload
        function handleSlotPhotoUpload(input, slot) {
            if (!input.files || !input.files[0]) return;
            const file = input.files[0];
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('slotImgPreview_' + slot);
                const placeholder = document.getElementById('slotPlaceholder_' + slot);
                const status = document.getElementById('slotStatus_' + slot);
                if (img) {
                    img.src = e.target.result;
                    img.style.display = 'block';
                }
                if (placeholder) placeholder.style.display = 'none';
                if (status) {
                    status.textContent = '✓ Ready to Insert';
                    status.style.color = '#2E7D32';
                }
                const captionInput = document.getElementById('slotCaptionInput_' + slot);
                if (captionInput && !captionInput.value) {
                    captionInput.value = file.name.replace(/\.[^/.]+$/, "").replace(/[-_]/g, ' ');
                }
            };
            reader.readAsDataURL(file);
        }

        function onSlotMediaPicked(slot) {
            const pathInput = document.getElementById('slotPathInput_' + slot);
            const img = document.getElementById('slotImgPreview_' + slot);
            const placeholder = document.getElementById('slotPlaceholder_' + slot);
            const status = document.getElementById('slotStatus_' + slot);
            if (img && pathInput && pathInput.value) {
                img.style.display = 'block';
                if (placeholder) placeholder.style.display = 'none';
                if (status) {
                    status.textContent = '✓ Media Selected';
                    status.style.color = '#2E7D32';
                }
            }
        }

        function insertSlotPhotoToEditor(slot) {
            const img = document.getElementById('slotImgPreview_' + slot);
            const captionInput = document.getElementById('slotCaptionInput_' + slot);
            if (!img || !img.src || img.style.display === 'none') {
                alert('कृपया पहले Photo ' + slot + ' में कोई फोटो चुनें या अपलोड करें।');
                return;
            }
            const caption = captionInput ? captionInput.value : '';
            const html = `
                <figure class="article-figure-block" style="text-align: center; margin: 32px 0;">
                    <img src="${img.src}" alt="${caption || 'Article Photo'}" style="max-width: 100%; border-radius: 6px; box-shadow: 0 4px 18px rgba(0,0,0,0.08); border: 1px solid #EAE0CE;">
                    ${caption ? `<figcaption style="font-size: 13px; color: #78716C; margin-top: 8px; font-style: italic;">${caption}</figcaption>` : ''}
                </figure>
                <p><br></p>
            `;
            insertHtmlAtCursor(html);
        }

        function insertPhotoAfterParagraph(slot) {
            const img = document.getElementById('slotImgPreview_' + slot);
            const captionInput = document.getElementById('slotCaptionInput_' + slot);
            if (!img || !img.src || img.style.display === 'none') {
                alert('कृपया पहले Photo ' + slot + ' में कोई फोटो चुनें या अपलोड करें।');
                return;
            }
            const caption = captionInput ? captionInput.value : '';
            const editor = document.getElementById('visualContentEditor');
            const paragraphs = editor.querySelectorAll('p');

            const photoHtml = `
                <figure class="article-figure-block" style="text-align: center; margin: 32px 0;">
                    <img src="${img.src}" alt="${caption || 'Article Photo'}" style="max-width: 100%; border-radius: 6px; box-shadow: 0 4px 18px rgba(0,0,0,0.08); border: 1px solid #EAE0CE;">
                    ${caption ? `<figcaption style="font-size: 13px; color: #78716C; margin-top: 8px; font-style: italic;">${caption}</figcaption>` : ''}
                </figure>
                <p><br></p>
            `;

            const targetIdx = slot - 1;
            if (paragraphs.length > targetIdx) {
                paragraphs[targetIdx].insertAdjacentHTML('afterend', photoHtml);
            } else if (paragraphs.length > 0) {
                paragraphs[paragraphs.length - 1].insertAdjacentHTML('afterend', photoHtml);
            } else {
                editor.insertAdjacentHTML('beforeend', photoHtml);
            }
            syncContent();
            alert(`Photo ${slot} को पैराग्राफ के बाद सफलतापूर्वक जोड़ दिया गया है!`);
        }

        function distributePhotosInParagraphs() {
            const editor = document.getElementById('visualContentEditor');
            const paragraphs = editor.querySelectorAll('p');
            if (paragraphs.length === 0) {
                alert('कृपया पहले आर्टिकल में कुछ पैराग्राफ लिखें ताकि फोटो उनके बीच में लगाई जा सकें।');
                return;
            }

            let insertedCount = 0;
            for (let i = 1; i <= 3; i++) {
                const img = document.getElementById('slotImgPreview_' + i);
                const captionInput = document.getElementById('slotCaptionInput_' + i);
                if (img && img.src && img.style.display !== 'none') {
                    const caption = captionInput ? captionInput.value : '';
                    const photoHtml = `
                        <figure class="article-figure-block" style="text-align: center; margin: 32px 0;">
                            <img src="${img.src}" alt="${caption || 'Article Photo'}" style="max-width: 100%; border-radius: 6px; box-shadow: 0 4px 18px rgba(0,0,0,0.08); border: 1px solid #EAE0CE;">
                            ${caption ? `<figcaption style="font-size: 13px; color: #78716C; margin-top: 8px; font-style: italic;">${caption}</figcaption>` : ''}
                        </figure>
                        <p><br></p>
                    `;
                    const targetIdx = Math.min((i - 1) * 2, paragraphs.length - 1);
                    paragraphs[targetIdx].insertAdjacentHTML('afterend', photoHtml);
                    insertedCount++;
                }
            }

            if (insertedCount === 0) {
                alert('कृपया पहले नीचे Photo 1, 2, या 3 में से कम से कम एक फोटो चुनें या अपलोड करें।');
                return;
            }
            syncContent();
            alert(`${insertedCount} तस्वीरें सफलतापूर्वक पैराग्राफ्स के बीच में व्यवस्थित कर दी गई हैं!`);
        }

        function insertGalleryGridFromSlots() {
            const validPhotos = [];
            for (let i = 1; i <= 3; i++) {
                const img = document.getElementById('slotImgPreview_' + i);
                const captionInput = document.getElementById('slotCaptionInput_' + i);
                if (img && img.src && img.style.display !== 'none') {
                    validPhotos.push({
                        src: img.src,
                        caption: captionInput ? captionInput.value : `Photo ${i}`
                    });
                }
            }

            if (validPhotos.length < 2) {
                alert('गैलरी ग्रिड बनाने के लिए नीचे कम से कम 2 फोटो अपलोड करें।');
                return;
            }

            const colClass = validPhotos.length === 2 ? 'photo-gallery-2col' : 'photo-gallery-3col';
            let gridHtml = `<div class="${colClass}" style="display: grid; grid-template-columns: repeat(${validPhotos.length}, 1fr); gap: 16px; margin: 32px 0;">`;
            validPhotos.forEach(p => {
                gridHtml += `
                    <div class="photo-gallery-item" style="text-align: center;">
                        <img src="${p.src}" alt="${p.caption}" style="width: 100%; height: 230px; object-fit: cover; border-radius: 6px; border: 1px solid #EAE0CE;">
                        ${p.caption ? `<div style="font-size: 12px; color: #78716C; margin-top: 6px; font-style: italic;">${p.caption}</div>` : ''}
                    </div>
                `;
            });
            gridHtml += `</div><p><br></p>`;
            insertHtmlAtCursor(gridHtml);
        }

        function handleInlineMultiPhotoUpload(input) {
            if (!input.files || input.files.length === 0) return;
            const files = Array.from(input.files);
            const formData = new FormData();
            files.forEach(f => formData.append('files[]', f));
            formData.append('_token', '{{ csrf_token() }}');

            const wrap = document.getElementById('multiInlinePhotoWrap');
            if (wrap) wrap.style.opacity = '0.6';

            fetch('{{ route("admin.media.upload") }}', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (wrap) wrap.style.opacity = '1';
                if (data.success && data.items && data.items.length > 0) {
                    if (data.items.length === 1) {
                        const it = data.items[0];
                        const html = `
                            <figure class="article-figure-block" style="text-align: center; margin: 32px 0;">
                                <img src="${it.url}" alt="${it.title}" style="max-width: 100%; border-radius: 6px; box-shadow: 0 4px 18px rgba(0,0,0,0.08); border: 1px solid #EAE0CE;">
                                <figcaption style="font-size: 12px; color: #78716C; margin-top: 8px; font-style: italic;">${it.title}</figcaption>
                            </figure>
                            <p><br></p>
                        `;
                        insertHtmlAtCursor(html);
                    } else {
                        const cols = Math.min(data.items.length, 3);
                        let gridHtml = `<div class="photo-gallery-${cols}col" style="display: grid; grid-template-columns: repeat(${cols}, 1fr); gap: 16px; margin: 32px 0;">`;
                        data.items.forEach(it => {
                            gridHtml += `
                                <div class="photo-gallery-item" style="text-align: center;">
                                    <img src="${it.url}" alt="${it.title}" style="width: 100%; height: 230px; object-fit: cover; border-radius: 6px; border: 1px solid #EAE0CE;">
                                    <div style="font-size: 12px; color: #78716C; margin-top: 6px; font-style: italic;">${it.title}</div>
                                </div>
                            `;
                        });
                        gridHtml += `</div><p><br></p>`;
                        insertHtmlAtCursor(gridHtml);
                    }
                } else {
                    alert('Upload failed: ' + (data.message || 'Error'));
                }
                input.value = '';
            })
            .catch(err => {
                if (wrap) wrap.style.opacity = '1';
                console.error(err);
                alert('Upload error. Please try again.');
                input.value = '';
            });
        }

        function insertQuoteBox() {
            const html = '<div style="background: #FAF7F2; border-left: 4px solid #D4AF37; padding: 18px 24px; margin: 26px 0; font-style: italic; color: #333; font-size: 16px; line-height: 1.7; border-radius: 0 4px 4px 0;">"Write your highlighted devotional quote or gemstone insight here..."</div><p><br></p>';
            insertHtmlAtCursor(html);
        }

        function insertParagraphSection() {
            const html = `
                <section class="article-section-block" style="margin: 36px 0; padding-bottom: 24px; border-bottom: 1px solid #F3EDE2;">
                    <h2 style="font-family: Georgia, serif; font-size: 1.85rem; color: #141414; margin-bottom: 12px;">New Section Heading</h2>
                    <p style="font-size: 16px; line-height: 1.8; color: #333; margin-bottom: 16px;">Write or dictate your mindful story paragraph here. You can also place photos right below this paragraph.</p>
                </section>
                <p><br></p>
            `;
            insertHtmlAtCursor(html);
        }

        function insertMultiPhotoGallery(cols = 2) {
            const placeholder1 = '/images/categories/natural-gemstones.png';
            const placeholder2 = '/images/categories/sacred-essentials.png';
            const placeholder3 = '/images/categories/gold-silver.png';

            let gridHtml = `<div class="photo-gallery-${cols}col" style="display: grid; grid-template-columns: repeat(${cols}, 1fr); gap: 16px; margin: 32px 0;">`;
            gridHtml += `
                <div class="photo-gallery-item" style="text-align: center;">
                    <img src="${placeholder1}" style="width: 100%; height: 230px; object-fit: cover; border-radius: 6px; border: 1px solid #EAE0CE;">
                    <div style="font-size: 12px; color: #78716C; margin-top: 6px; font-style: italic;">Photo 1 Caption</div>
                </div>
                <div class="photo-gallery-item" style="text-align: center;">
                    <img src="${placeholder2}" style="width: 100%; height: 230px; object-fit: cover; border-radius: 6px; border: 1px solid #EAE0CE;">
                    <div style="font-size: 12px; color: #78716C; margin-top: 6px; font-style: italic;">Photo 2 Caption</div>
                </div>
            `;
            if (cols === 3) {
                gridHtml += `
                    <div class="photo-gallery-item" style="text-align: center;">
                        <img src="${placeholder3}" style="width: 100%; height: 230px; object-fit: cover; border-radius: 6px; border: 1px solid #EAE0CE;">
                        <div style="font-size: 12px; color: #78716C; margin-top: 6px; font-style: italic;">Photo 3 Caption</div>
                    </div>
                `;
            }
            gridHtml += `</div><p><br></p>`;
            insertHtmlAtCursor(gridHtml);
        }

        function openMediaPickerForArticle() {
            openMediaPicker('#featuredImagePathInput', null);
            const originalSelect = window.selectMediaItem;
            window.selectMediaItem = function(relPath, fullUrl) {
                const imgHtml = `
                    <figure class="article-figure-block" style="text-align: center; margin: 32px 0;">
                        <img src="${fullUrl}" alt="Article Illustration" style="max-width: 100%; border-radius: 6px; border: 1px solid #EAE0CE; box-shadow: 0 4px 18px rgba(0,0,0,0.08);">
                        <figcaption style="font-size: 12px; color: #78716C; margin-top: 8px; font-style: italic;">Illustration / Gemstone Detail</figcaption>
                    </figure>
                    <p><br></p>
                `;
                insertHtmlAtCursor(imgHtml);
                window.selectMediaItem = originalSelect;
                closeMediaPicker();
            };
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
