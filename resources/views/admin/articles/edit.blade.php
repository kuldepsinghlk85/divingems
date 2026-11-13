@extends('layouts.admin')

@section('title', 'Edit Editorial Article — ' . $article->title . ' — DIVINGEMS Admin')
@section('breadcrumb', 'Content / Edit Article')

@section('content')

    <div class="admin-header-row" style="margin-bottom: 20px;">
        <div>
            <h1 class="admin-page-title">Edit Editorial Article / Blog Post</h1>
            <p class="admin-page-sub">Supports Voice-to-Text dictation in Hindi & English, rich visual editor, image uploader, and social links.</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('admin.articles.index') }}" class="btn-admin-white">← Back to Articles</a>
            <a href="{{ route('journal.show', $article->slug) }}" target="_blank" class="btn-admin-white">View on Site ↗</a>
        </div>
    </div>

    <!-- Voice Typing Control Bar matching Screenshot 4 -->
    <div style="background: #FFF; border: 1px solid #EAE0CE; border-left: 4px solid #A67C37; border-radius: 6px; padding: 12px 20px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.02);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background: #E53935;"></span>
            <strong style="font-size: 13px; color: #141414;">Voice-to-Text (Voice Typing):</strong>
            <span style="font-size: 13px; color: #555;">Click mic <span style="color: #A67C37; font-weight: 700;">🎤</span> beside any field to dictate</span>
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

        <div style="display: grid; grid-template-columns: 2.2fr 1fr; gap: 28px; align-items: start;">
            
            <!-- Left Column: Title, Excerpt, Visual Content Editor -->
            <div>
                <div class="admin-card" style="margin-bottom: 24px;">
                    
                    <!-- Blog Title -->
                    <div class="admin-form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                            <label class="admin-label" style="margin: 0;">Blog Title *</label>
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
                            <label class="admin-label" style="margin: 0;">Short Excerpt / Summary *</label>
                            <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#articleExcerptInput')">
                                🎤 Voice Dictate
                            </button>
                        </div>
                        <textarea name="subtitle" id="articleExcerptInput" class="admin-textarea" rows="3">{{ old('subtitle', $article->subtitle) }}</textarea>
                    </div>

                    <!-- Full Article Content (HTML & Visual Editor) matching Screenshot 4 -->
                    <div class="admin-form-group" style="margin-bottom: 0;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; flex-wrap: wrap; gap: 8px;">
                            <div>
                                <label class="admin-label" style="margin: 0;">Full Article Content (HTML & Visual Editor) *</label>
                                <div style="font-size: 11px; color: #7A7670;">Visual WYSIWYG & HTML Editor (Headings, Bold, Font Sizes, Colors, Lists & Media)</div>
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

                        <!-- Editor Toolbar -->
                        <div id="editorToolbar" style="background: #F5EFEB; border: 1px solid #EAE0CE; border-bottom: none; border-radius: 6px 6px 0 0; padding: 8px 12px; display: flex; align-items: center; flex-wrap: wrap; gap: 6px;">
                            <select onchange="formatDoc('formatBlock', this.value); this.selectedIndex=0;" style="padding: 4px 8px; font-size: 12px; border: 1px solid #D8CFC4; border-radius: 3px; background: #FFF;">
                                <option value="" selected>STYLE: Heading...</option>
                                <option value="h2">Heading 2 (H2)</option>
                                <option value="h3">Heading 3 (H3)</option>
                                <option value="h4">Heading 4 (H4)</option>
                                <option value="p">Paragraph</option>
                            </select>

                            <button type="button" onclick="formatDoc('fontSize', '4')" title="Font Size A+" style="padding: 4px 8px; font-size: 12px; font-weight: 700; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">A+</button>
                            <button type="button" onclick="formatDoc('fontSize', '2')" title="Font Size A-" style="padding: 4px 8px; font-size: 11px; font-weight: 700; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">A-</button>

                            <span style="height: 18px; width: 1px; background: #D8CFC4; margin: 0 2px;"></span>

                            <button type="button" onclick="formatDoc('bold')" title="Bold" style="padding: 4px 8px; font-size: 12px; font-weight: 700; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">B</button>
                            <button type="button" onclick="formatDoc('italic')" title="Italic" style="padding: 4px 8px; font-size: 12px; font-style: italic; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">I</button>
                            <button type="button" onclick="formatDoc('underline')" title="Underline" style="padding: 4px 8px; font-size: 12px; text-decoration: underline; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">U</button>
                            <button type="button" onclick="formatDoc('strikeThrough')" title="Strikethrough" style="padding: 4px 8px; font-size: 12px; text-decoration: line-through; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">S</button>

                            <span style="height: 18px; width: 1px; background: #D8CFC4; margin: 0 2px;"></span>

                            <button type="button" onclick="formatDoc('insertUnorderedList')" title="Bullet List" style="padding: 4px 8px; font-size: 12px; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">• List</button>
                            <button type="button" onclick="formatDoc('insertOrderedList')" title="Numbered List" style="padding: 4px 8px; font-size: 12px; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">1. List</button>
                            <button type="button" onclick="insertQuoteBox()" title="Callout Box" style="padding: 4px 8px; font-size: 12px; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">📦 Box</button>
                            <button type="button" onclick="formatDoc('insertHorizontalRule')" title="Divider" style="padding: 4px 8px; font-size: 12px; background: #FFF; border: 1px solid #D8CFC4; border-radius: 3px; cursor: pointer;">— Line</button>

                            <span style="height: 18px; width: 1px; background: #D8CFC4; margin: 0 2px;"></span>

                            <!-- Insert Image from Media Gallery -->
                            <button type="button" onclick="openMediaPickerForArticle()" class="btn-admin-gold" style="padding: 4px 10px; font-size: 11px; margin: 0;">
                                🖼 Insert Image
                            </button>
                        </div>

                        <!-- Visual Editable Content Area -->
                        <div id="visualContentEditor" contenteditable="true" 
                             style="min-height: 340px; padding: 18px; border: 1px solid #EAE0CE; border-radius: 0 0 6px 6px; background: #FFFFFF; font-size: 15px; line-height: 1.8; color: #2B2824; outline: none; overflow-y: auto;">
                            {!! old('content', $article->content) !!}
                        </div>

                        <!-- Raw HTML Textarea (hidden by default) -->
                        <textarea name="content" id="rawContentTextarea" style="display: none; width: 100%; min-height: 340px; padding: 14px; border: 1px solid #EAE0CE; border-radius: 0 0 6px 6px; font-family: monospace; font-size: 13px; background: #222; color: #81C784;">{!! old('content', $article->content) !!}</textarea>

                        <!-- Preview Div -->
                        <div id="previewContentDiv" style="display: none; min-height: 340px; padding: 20px; border: 1px solid #EAE0CE; border-radius: 0 0 6px 6px; background: #FAF7F2; line-height: 1.8;"></div>

                        <div style="font-size: 11px; color: #8A6418; background: #FFFDF9; border: 1px dashed #D4AF37; padding: 6px 12px; border-radius: 4px; margin-top: 8px;">
                            💡 <strong>Tip:</strong> Text select करके ऊपर टूलबार से Bold, Heading, या Font Size (A+ / A-) पर क्लिक करें।
                        </div>
                    </div>

                </div>

                <!-- Cover Image & Media Upload (matching Screenshot 4) -->
                <div class="admin-card" style="margin-bottom: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; margin: 0; color: #141414;">
                            🖼 Cover Image Upload
                        </h3>
                        <span style="font-size: 11px; color: #777;">Supported formats: JPG, PNG, WEBP (Max 10MB)</span>
                    </div>

                    <div style="display: grid; grid-template-columns: 140px 1fr; gap: 20px; align-items: center;">
                        <div style="width: 140px; height: 110px; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; background: #FAF7F2; display: flex; align-items: center; justify-content: center;">
                            <img id="coverPreviewImg" src="{{ asset($article->featured_image ?: 'images/blog/home-guide-gemstones.png') }}" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>

                        <div>
                            <input type="hidden" name="featured_image_path" id="featuredImagePathInput" value="{{ old('featured_image_path', $article->featured_image) }}">
                            
                            <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 10px;">
                                <label class="btn-admin-white" style="cursor: pointer; padding: 8px 16px; font-size: 12px; display: inline-flex; align-items: center; gap: 6px;">
                                    <span>⬆ Upload File</span>
                                    <input type="file" name="image" accept="image/*" style="display: none;" onchange="previewLocalImage(this)">
                                </label>

                                <button type="button" class="btn-admin-gold" style="padding: 8px 16px; font-size: 12px;" onclick="openMediaPicker('#featuredImagePathInput', '#coverPreviewImg')">
                                    🖼 Select from Media Library
                                </button>
                            </div>

                            <div style="font-size: 11px; color: #6B655C;">
                                <strong>Presets:</strong> 
                                <a href="javascript:void(0)" onclick="setCoverPreset('images/blog/home-guide-gemstones.png')" style="color: #A67C37; margin: 0 4px;">Gemstones</a> · 
                                <a href="javascript:void(0)" onclick="setCoverPreset('images/blog/home-zodiac-bracelets.png')" style="color: #A67C37; margin: 0 4px;">Zodiac</a> · 
                                <a href="javascript:void(0)" onclick="setCoverPreset('images/blog/home-peaceful-ritual.png')" style="color: #A67C37; margin: 0 4px;">Rituals</a> · 
                                <a href="javascript:void(0)" onclick="setCoverPreset('images/blog/article-small-rituals.png')" style="color: #A67C37; margin: 0 4px;">Care Guide</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Video Upload / Embed Link (Screenshot 4) -->
                @php
                    $storyMeta = $article->in_this_story ?: [];
                    $savedVideoUrl = $storyMeta['video_url'] ?? '';
                    $socialSaved = $storyMeta['social_links'] ?? [];
                    $selectedRecProducts = $storyMeta['recommended_products'] ?? [];
                @endphp
                <div class="admin-card" style="margin-bottom: 24px;">
                    <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; margin: 0 0 12px 0; color: #141414;">
                        🎥 Video Upload / Embed Link
                    </h3>
                    <div>
                        <label class="admin-label">YouTube URL or MP4 Video Link</label>
                        <input type="url" name="video_url" class="admin-input" placeholder="https://www.youtube.com/watch?v=... or https://example.com/video.mp4" value="{{ old('video_url', $savedVideoUrl) }}">
                        <div style="font-size: 11px; color: #7A7670; margin-top: 4px;">Embedded player will display beautifully in the editorial story.</div>
                    </div>
                </div>

                <!-- Social Media Links with "Go ↗" Test Buttons (Screenshot 4) -->
                <div class="admin-card" style="margin-bottom: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; margin: 0; color: #141414;">
                            🔗 Social Media Links
                        </h3>
                        <span style="font-size: 11px; color: #7A7670;">Click "Go ↗" beside any input to test</span>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <!-- WhatsApp Link -->
                        <div>
                            <label class="admin-label">WhatsApp Chat / Share Link</label>
                            <div style="display: flex; gap: 6px;">
                                <input type="text" name="social_whatsapp" id="socialWaInput" class="admin-input" value="{{ old('social_whatsapp', $socialSaved['whatsapp'] ?? 'https://wa.me/919569896239') }}">
                                <button type="button" class="btn-admin-white" style="padding: 6px 12px; font-size: 11px;" onclick="testLink('#socialWaInput')">Go ↗</button>
                            </div>
                        </div>

                        <!-- Facebook Link -->
                        <div>
                            <label class="admin-label">Facebook Link</label>
                            <div style="display: flex; gap: 6px;">
                                <input type="text" name="social_facebook" id="socialFbInput" class="admin-input" value="{{ old('social_facebook', $socialSaved['facebook'] ?? 'https://facebook.com/divingems') }}">
                                <button type="button" class="btn-admin-white" style="padding: 6px 12px; font-size: 11px;" onclick="testLink('#socialFbInput')">Go ↗</button>
                            </div>
                        </div>

                        <!-- Twitter / X Link -->
                        <div>
                            <label class="admin-label">Twitter / X Link</label>
                            <div style="display: flex; gap: 6px;">
                                <input type="text" name="social_twitter" id="socialXInput" class="admin-input" value="{{ old('social_twitter', $socialSaved['twitter'] ?? 'https://twitter.com/divingems') }}">
                                <button type="button" class="btn-admin-white" style="padding: 6px 12px; font-size: 11px;" onclick="testLink('#socialXInput')">Go ↗</button>
                            </div>
                        </div>

                        <!-- Instagram Link -->
                        <div>
                            <label class="admin-label">Instagram Link</label>
                            <div style="display: flex; gap: 6px;">
                                <input type="text" name="social_instagram" id="socialIgInput" class="admin-input" value="{{ old('social_instagram', $socialSaved['instagram'] ?? 'https://instagram.com/divingems') }}">
                                <button type="button" class="btn-admin-white" style="padding: 6px 12px; font-size: 11px;" onclick="testLink('#socialIgInput')">Go ↗</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recommended Products Sub-Module (matching Screenshot 4) -->
                <div class="admin-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
                        <div>
                            <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; margin: 0; color: #141414;">
                                🛍 Recommended Products (Sub-module)
                            </h3>
                            <div style="font-size: 11px; color: #7A7670;">Check products to display under this article with direct "Add to Cart" & "Buy Now" buttons.</div>
                        </div>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <span id="selectedProductCountBadge" style="background: #E8F5E9; color: #2E7D32; font-weight: 700; font-size: 11px; padding: 4px 10px; border-radius: 12px; border: 1px solid #C8E6C9;">
                                {{ count($selectedRecProducts) }} Products Selected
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
                    <div id="recommendedProductGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 12px; max-height: 280px; overflow-y: auto; padding: 4px;">
                        @foreach($products as $p)
                            @php
                                $isChecked = in_array($p->id, $selectedRecProducts);
                            @endphp
                            <label class="rec-product-card" data-title="{{ strtolower($p->title) }}" style="display: flex; align-items: center; gap: 10px; padding: 8px 12px; border: 1px solid {{ $isChecked ? '#B6893B' : '#EAE0CE' }}; border-radius: 4px; background: {{ $isChecked ? '#FDF9EE' : '#FFF' }}; cursor: pointer; transition: all 0.15s;">
                                <input type="checkbox" name="recommended_products[]" value="{{ $p->id }}" {{ $isChecked ? 'checked' : '' }} onchange="updateSelectedProductCount()" style="cursor: pointer;">
                                <img src="{{ asset($p->featured_image ?: 'images/logo-gold.png') }}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 3px; border: 1px solid #EAE0CE;">
                                <div style="flex: 1; overflow: hidden;">
                                    <div style="font-size: 12px; font-weight: 600; color: #141414; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $p->title }}</div>
                                    <div style="font-size: 11px; color: #A67C37; font-weight: 700;">₹{{ number_format($p->price, 2) }}</div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

            </div>

            <!-- Right Column: Meta & Controls -->
            <div>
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
                            <span style="font-size: 13px; font-weight: 600; color: #141414;">Set as Featured Story</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 12px; font-size: 13px; letter-spacing: 1px;">
                        Update & Save Article
                    </button>
                    
                    <a href="{{ route('admin.articles.index') }}" class="btn-admin-white" style="width: 100%; justify-content: center; margin-top: 10px; text-align: center;">
                        Cancel
                    </a>
                </div>
            </div>

        </div>
    </form>

    <!-- Interactive WYSIWYG & Functional Helper Scripts -->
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
            const html = '<div style="background: #FAF7F2; border-left: 4px solid #D4AF37; padding: 14px 18px; margin: 16px 0; font-style: italic; color: #333;">Write your highlighted devotional quote or tip here...</div><p><br></p>';
            document.getElementById('visualContentEditor').focus();
            document.execCommand('insertHTML', false, html);
            syncContent();
        }

        function openMediaPickerForArticle() {
            openMediaPicker('#featuredImagePathInput', null);
            const originalSelect = window.selectMediaItem;
            window.selectMediaItem = function(relPath, fullUrl) {
                const imgHtml = `<p><img src="${fullUrl}" alt="Article Illustration" style="max-width: 100%; border-radius: 4px; margin: 14px 0;"></p><p><br></p>`;
                document.getElementById('visualContentEditor').focus();
                document.execCommand('insertHTML', false, imgHtml);
                syncContent();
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
            if (visual && raw) {
                raw.value = visual.innerHTML;
            }
        }

        function syncFromRaw() {
            const visual = document.getElementById('visualContentEditor');
            const raw = document.getElementById('rawContentTextarea');
            if (visual && raw) {
                visual.innerHTML = raw.value;
            }
        }

        document.getElementById('visualContentEditor').addEventListener('input', syncContent);
        document.getElementById('articleEditForm').addEventListener('submit', syncContent);

        function setCoverPreset(path) {
            document.getElementById('featuredImagePathInput').value = path;
            document.getElementById('coverPreviewImg').src = '/' + path;
        }

        function previewLocalImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('coverPreviewImg').src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function testLink(selector) {
            const val = document.querySelector(selector).value;
            if (val) window.open(val, '_blank');
        }

        function filterRecommendedProducts(term) {
            const q = term.toLowerCase().trim();
            const cards = document.querySelectorAll('.rec-product-card');
            cards.forEach(card => {
                const title = card.dataset.title;
                card.style.display = (!q || title.includes(q)) ? 'flex' : 'none';
            });
        }

        function updateSelectedProductCount() {
            const count = document.querySelectorAll('input[name="recommended_products[]"]:checked').length;
            document.getElementById('selectedProductCountBadge').textContent = `${count} Products Selected`;
        }

        function toggleSelectAllProducts(selectAll) {
            const checkboxes = document.querySelectorAll('input[name="recommended_products[]"]');
            checkboxes.forEach(cb => {
                if (cb.closest('.rec-product-card').style.display !== 'none') {
                    cb.checked = selectAll;
                }
            });
            updateSelectedProductCount();
        }
    </script>

@endsection
