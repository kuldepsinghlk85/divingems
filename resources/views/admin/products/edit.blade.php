@extends('layouts.admin')

@section('title', 'Edit ' . $product->name . ' — DIVINGEMS Admin')
@section('breadcrumb', 'Catalogue / Edit Product')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Edit Product & Sacred Jewellery</h1>
            <p class="admin-page-sub">{{ $product->name }} (SKU: {{ $product->sku ?: 'N/A' }}) — Tabbed Editorial Controls</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="btn-admin-gold">View on Store ↗</a>
            <a href="{{ route('admin.products.index') }}" class="btn-admin-white">← Back to Products</a>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20; display: flex; align-items: center; gap: 8px;">
            <strong>✓</strong> <span>{{ session('success') }}</span>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="productEditForm">
        @csrf
        @method('PUT')

        <div style="display: grid; grid-template-columns: 2.2fr 1fr; gap: 28px; align-items: start;">
            
            <!-- Left Column: Tabbed Product Management -->
            <div>
                <!-- Navigation Tabs Bar -->
                <div style="display: flex; gap: 8px; margin-bottom: 18px; border-bottom: 2px solid #EAE0CE; padding-bottom: 10px; flex-wrap: wrap;">
                    <button type="button" id="tabBtnBasic" onclick="switchProductTab('basic')" style="padding: 8px 16px; border-radius: 4px; font-size: 12px; font-weight: 700; cursor: pointer; border: none; background: #141414; color: #D4AF37;">
                        📋 Basic Info & Pricing
                    </button>
                    <button type="button" id="tabBtnDesc" onclick="switchProductTab('desc')" style="padding: 8px 16px; border-radius: 4px; font-size: 12px; font-weight: 600; cursor: pointer; border: 1px solid #D8CFC4; background: #FAF7F2; color: #333;">
                        📑 Editorial Description & Care
                    </button>
                    <button type="button" id="tabBtnSpecs" onclick="switchProductTab('specs')" style="padding: 8px 16px; border-radius: 4px; font-size: 12px; font-weight: 600; cursor: pointer; border: 1px solid #D8CFC4; background: #FAF7F2; color: #333;">
                        🔬 Specifications & Lab Report
                    </button>
                    <button type="button" id="tabBtnArticles" onclick="switchProductTab('articles')" style="padding: 8px 16px; border-radius: 4px; font-size: 12px; font-weight: 600; cursor: pointer; border: 1px solid #D8CFC4; background: #FAF7F2; color: #333;">
                        📰 Connected Articles & Guides
                    </button>
                </div>

                <!-- TAB 1: BASIC INFO & PRICING -->
                <div id="productTabBasic">
                    <div class="admin-card" style="margin-bottom: 24px;">
                        <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; margin-bottom: 16px; color: #141414;">
                            Identity & Titles
                        </h3>

                        <!-- Hindi Name + Voice Dictation -->
                        <div class="admin-form-group">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                <label class="admin-label" style="margin: 0;">Product Name (Hindi)</label>
                                <div style="display: flex; gap: 6px;">
                                    <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#editProdHindiName', 'hi')">
                                        🎤 हिन्दी में बोलें
                                    </button>
                                    <button type="button" class="transliterate-btn" onclick="transformHindiToEnglish('#editProdHindiName', '#editProdEngName')">
                                        🔄 Hindi → English
                                    </button>
                                </div>
                            </div>
                            <input type="text" name="name_hindi" id="editProdHindiName" class="admin-input" value="{{ old('name_hindi', $product->name_hindi) }}" placeholder="e.g. प्राकृतिक रुद्राक्ष ब्रेसलेट">
                        </div>

                        <!-- English Name + Voice Dictation -->
                        <div class="admin-form-group">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                <label class="admin-label" style="margin: 0;">Product Name (English) *</label>
                                <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#editProdEngName', 'en')">
                                    🎤 Voice
                                </button>
                            </div>
                            <input type="text" name="name" id="editProdEngName" class="admin-input" value="{{ old('name', $product->name) }}" required>
                        </div>

                        <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 16px;">
                            <div class="admin-form-group">
                                <label class="admin-label">Subtitle / Metaphysical Tagline</label>
                                <input type="text" name="subtitle" class="admin-input" value="{{ old('subtitle', $product->subtitle) }}" placeholder="e.g. Grounding Resilience · Solar Alignment">
                            </div>

                            <div class="admin-form-group">
                                <label class="admin-label">SKU (Inventory Identifier)</label>
                                <input type="text" name="sku" class="admin-input" value="{{ old('sku', $product->sku) }}">
                            </div>
                        </div>
                    </div>

                    <!-- Pricing & Inventory -->
                    <div class="admin-card">
                        <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; margin-bottom: 16px; color: #141414;">
                            Pricing & Inventory
                        </h3>

                        <div style="display: grid; grid-template-columns: 1.2fr 1fr 1fr 1fr; gap: 16px;">
                            <div class="admin-form-group">
                                <label class="admin-label">Pricing Type *</label>
                                <select name="price_type" class="admin-select">
                                    <option value="fixed" {{ $product->price_type === 'fixed' ? 'selected' : '' }}>Fixed Price (Cart Allowed)</option>
                                    <option value="on_request" {{ $product->price_type === 'on_request' ? 'selected' : '' }}>Price on Request (Enquiry)</option>
                                </select>
                            </div>

                            <div class="admin-form-group">
                                <label class="admin-label">Price (INR ₹)</label>
                                <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="admin-input">
                            </div>

                            <div class="admin-form-group">
                                <label class="admin-label">Sale Price (Optional)</label>
                                <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" class="admin-input">
                            </div>

                            <div class="admin-form-group">
                                <label class="admin-label">In Stock Count</label>
                                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="admin-input">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: EDITORIAL DESCRIPTION & CARE -->
                <div id="productTabDesc" style="display: none;">
                    <div class="admin-card" style="margin-bottom: 24px;">
                        <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; margin-bottom: 16px; color: #141414;">
                            Editorial Descriptions (Tabbed Presentation on Store)
                        </h3>

                        <div class="admin-form-group">
                            <label class="admin-label">Short Summary (Card & Overview)</label>
                            <textarea name="short_description" class="admin-textarea" rows="2">{{ old('short_description', $product->short_description) }}</textarea>
                        </div>

                        <div class="admin-form-group">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                <label class="admin-label" style="margin: 0;">Full Description & Spiritual Craft (HTML)</label>
                                <span style="font-size: 11px; color: #8A6D1C;">Displayed in primary 'Description' tab</span>
                            </div>
                            <textarea name="description" class="admin-textarea" rows="7" style="font-family: monospace; font-size: 13px;">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="admin-form-group">
                                <label class="admin-label">Care Guide Instructions (Cleansing & Storage)</label>
                                <textarea name="care_guide" class="admin-textarea" rows="4">{{ old('care_guide', $product->care_guide) }}</textarea>
                            </div>

                            <div class="admin-form-group">
                                <label class="admin-label">Delivery, Returns & Laboratory Inclusions</label>
                                <textarea name="delivery_returns" class="admin-textarea" rows="4">{{ old('delivery_returns', $product->delivery_returns) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: SPECIFICATIONS & LAB REPORT -->
                <div id="productTabSpecs" style="display: none;">
                    <div class="admin-card">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #FAF7F2; padding-bottom: 10px;">
                            <div>
                                <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; margin: 0; color: #141414;">
                                    Material & Laboratory Specifications
                                </h3>
                                <div style="font-size: 11px; color: #78716C;">Rendered in the 'Specifications' table tab on the product details page.</div>
                            </div>
                            <button type="button" class="btn-admin-white" onclick="addProductSpecRow()" style="font-size: 11px; padding: 4px 10px;">+ Add Specification</button>
                        </div>

                        <div id="prodSpecsContainer" style="display: flex; flex-direction: column; gap: 10px;">
                            @if($product->specifications && $product->specifications->count() > 0)
                                @foreach($product->specifications as $spec)
                                    <div style="display: grid; grid-template-columns: 1fr 1.5fr 36px; gap: 10px; align-items: center;">
                                        <input type="text" name="spec_keys[]" value="{{ $spec->spec_key }}" placeholder="Attribute (e.g. Origin)" class="admin-input" style="font-size: 12px; padding: 6px 10px;">
                                        <input type="text" name="spec_values[]" value="{{ $spec->spec_value }}" placeholder="Value (e.g. African Natural)" class="admin-input" style="font-size: 12px; padding: 6px 10px;">
                                        <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; color: #DC2626; cursor: pointer; font-size: 16px;">✕</button>
                                    </div>
                                @endforeach
                            @else
                                <div style="display: grid; grid-template-columns: 1fr 1.5fr 36px; gap: 10px; align-items: center;">
                                    <input type="text" name="spec_keys[]" value="Primary Gemstone" placeholder="Attribute" class="admin-input" style="font-size: 12px; padding: 6px 10px;">
                                    <input type="text" name="spec_values[]" value="Natural Certified Gemstone" placeholder="Value" class="admin-input" style="font-size: 12px; padding: 6px 10px;">
                                    <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; color: #DC2626; cursor: pointer; font-size: 16px;">✕</button>
                                </div>
                                <div style="display: grid; grid-template-columns: 1fr 1.5fr 36px; gap: 10px; align-items: center;">
                                    <input type="text" name="spec_keys[]" value="Bead Diameter" placeholder="Attribute" class="admin-input" style="font-size: 12px; padding: 6px 10px;">
                                    <input type="text" name="spec_values[]" value="8 mm Round Beads" placeholder="Value" class="admin-input" style="font-size: 12px; padding: 6px 10px;">
                                    <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; color: #DC2626; cursor: pointer; font-size: 16px;">✕</button>
                                </div>
                                <div style="display: grid; grid-template-columns: 1fr 1.5fr 36px; gap: 10px; align-items: center;">
                                    <input type="text" name="spec_keys[]" value="Certification" placeholder="Attribute" class="admin-input" style="font-size: 12px; padding: 6px 10px;">
                                    <input type="text" name="spec_values[]" value="Laboratory Verified with Individual Report" placeholder="Value" class="admin-input" style="font-size: 12px; padding: 6px 10px;">
                                    <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; color: #DC2626; cursor: pointer; font-size: 16px;">✕</button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- TAB 4: CONNECTED ARTICLES & GUIDES -->
                <div id="productTabArticles" style="display: none;">
                    <div class="admin-card">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #FAF7F2; padding-bottom: 10px;">
                            <div>
                                <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; margin: 0; color: #141414;">
                                    Connected Journal Articles & Educational Guides
                                </h3>
                                <div style="font-size: 11px; color: #78716C;">Articles in the DIVINGEMS Journal that mention or feature this sacred piece.</div>
                            </div>
                            <a href="{{ route('admin.articles.create') }}" target="_blank" class="btn-admin-white" style="font-size: 11px; padding: 4px 10px;">+ Write New Article</a>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            @php
                                $linkedArticles = $articles->filter(function($a) use ($product) {
                                    $meta = $a->in_this_story ?: [];
                                    $rec = $meta['recommended_products'] ?? [];
                                    return in_array($product->id, $rec);
                                });
                            @endphp

                            @if($linkedArticles->count() > 0)
                                @foreach($linkedArticles as $la)
                                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px; border: 1px solid #EAE0CE; border-radius: 4px; background: #FAF7F2;">
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            <img src="{{ $la->image_url }}" style="width: 50px; height: 35px; object-fit: cover; border-radius: 3px;">
                                            <div>
                                                <strong style="color: #141414; font-size: 13px;">{{ $la->title }}</strong>
                                                <div style="font-size: 11px; color: #8A6D1C;">{{ $la->type_badge }} · {{ $la->read_time }}</div>
                                            </div>
                                        </div>
                                        <div style="display: flex; gap: 6px;">
                                            <a href="{{ route('admin.articles.edit', $la->id) }}" class="btn-admin-white" style="font-size: 11px; padding: 3px 8px;">✏ Edit Article</a>
                                            <a href="{{ route('journal.show', $la->slug) }}" target="_blank" class="btn-admin-white" style="font-size: 11px; padding: 3px 8px;">View ↗</a>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div style="text-align: center; padding: 30px; color: #78716C; background: #FAF7F2; border-radius: 4px;">
                                    <p style="margin: 0 0 10px 0; font-size: 13px;">No journal articles currently attach this product at their bottom.</p>
                                    <p style="font-size: 11px; color: #8A8175; margin: 0;">You can edit any article in the <a href="{{ route('admin.articles.index') }}" style="color: #A67C37; text-decoration: underline;">Blog & Articles Manager</a> and attach this product under "Attached Products".</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Sidebar Column -->
            <div>
                <!-- Save Box -->
                <div class="admin-card" style="margin-bottom: 24px; position: sticky; top: 80px;">
                    <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.3rem; margin-bottom: 14px; border-bottom: 1px solid #FAF7F2; padding-bottom: 8px;">
                        Publish Controls
                    </h3>
                    <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; cursor: pointer;">
                        <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }}>
                        <span style="font-size: 13px; font-weight: 600; color: #141414;">Published & Visible in Store</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 20px; cursor: pointer;">
                        <input type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }}>
                        <span style="font-size: 13px; font-weight: 600; color: #141414;">Feature on Homepage</span>
                    </label>
                    <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 13px; font-size: 1rem; font-weight: 700;">
                        💾 Save Product Changes
                    </button>
                </div>

                <!-- Product Multi-Photo Slider Gallery Manager -->
                <div class="admin-card" style="margin-bottom: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; border-bottom: 1px solid #FAF7F2; padding-bottom: 8px;">
                        <div>
                            <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.3rem; margin: 0; color: #141414;">
                                📸 Photo Slider & Gallery
                            </h3>
                            <div style="font-size: 11px; color: #78716C;">Add 2, 3 or more photos for interactive customer slider.</div>
                        </div>
                    </div>

                    <!-- Current Photos Grid -->
                    @if($product->images && $product->images->count() > 0)
                        <div style="margin-bottom: 14px;">
                            <label style="font-size: 11px; font-weight: 700; color: #78716C; text-transform: uppercase; margin-bottom: 6px; display: block;">
                                Existing Photos (Select Primary / Delete)
                            </label>
                            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 10px;">
                                @foreach($product->images as $img)
                                    <div style="border: 1px solid {{ $img->is_primary ? '#D4AF37' : '#EAE0CE' }}; border-radius: 6px; padding: 6px; background: #FFF; position: relative; text-align: center; box-shadow: {{ $img->is_primary ? '0 0 0 2px rgba(212, 175, 55, 0.3)' : 'none' }};">
                                        <img src="{{ $img->url }}" alt="Product Photo" style="width: 100%; height: 75px; object-fit: cover; border-radius: 4px; display: block; margin-bottom: 6px;">
                                        
                                        <div style="display: flex; align-items: center; justify-content: space-between; font-size: 10px;">
                                            <label style="display: flex; align-items: center; gap: 3px; cursor: pointer;" title="Set as Primary Cover">
                                                <input type="radio" name="primary_image_id" value="{{ $img->id }}" {{ $img->is_primary ? 'checked' : '' }}>
                                                <span style="font-weight: 600; color: {{ $img->is_primary ? '#8C6426' : '#666' }};">Cover</span>
                                            </label>

                                            <label style="display: flex; align-items: center; gap: 2px; cursor: pointer; color: #DC2626;" title="Mark to Delete">
                                                <input type="checkbox" name="delete_image_ids[]" value="{{ $img->id }}">
                                                <span>✕</span>
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div style="text-align: center; margin-bottom: 12px;">
                            <img id="editProductCoverPreview" src="{{ $product->main_image_url }}" alt="{{ $product->name }}" style="width: 120px; height: 120px; object-fit: cover; border-radius: 6px; border: 1px solid #EAE0CE; margin: 0 auto; display: block; background-color: #F0EAE1;">
                        </div>
                    @endif

                    <input type="hidden" name="image_path" id="editProductImagePathInput" value="{{ $product->featured_image }}">

                    <!-- Actions to Add More Photos -->
                    <div style="display: flex; flex-direction: column; gap: 8px; margin-top: 10px;">
                        <label class="btn-admin-gold" style="cursor: pointer; padding: 8px 12px; font-size: 12px; text-align: center; margin: 0; justify-content: center; display: flex; align-items: center; gap: 6px;">
                            📁 + Upload 2-3+ Photos
                            <input type="file" name="additional_images[]" multiple accept="image/*" style="display: none;" onchange="previewMultipleImages(this)">
                        </label>

                        <button type="button" class="btn-admin-white" style="justify-content: center; font-size: 12px; padding: 7px 12px;" onclick="openMediaPicker('#editProductImagePathInput', '#editProductCoverPreview')">
                            🖼 + Choose from Media Library
                        </button>
                    </div>

                    <!-- New Upload Previews Container -->
                    <div id="newPhotosPreviewContainer" style="display: none; margin-top: 12px; padding-top: 10px; border-top: 1px dashed #EAE0CE;">
                        <div style="font-size: 11px; font-weight: 700; color: #16A34A; margin-bottom: 6px;">New Photos Selected:</div>
                        <div id="newPhotosPreviewGrid" style="display: flex; gap: 6px; flex-wrap: wrap;"></div>
                    </div>
                </div>

                <!-- Product Showcase Video Card -->
                <div class="admin-card" style="margin-bottom: 24px;">
                    <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.3rem; margin-bottom: 8px; color: #141414;">
                        🎥 Product Showcase Video
                    </h3>
                    <div style="font-size: 11px; color: #78716C; margin-bottom: 12px;">
                        YouTube, Vimeo, or direct MP4 link. Displayed in slider & description tab.
                    </div>

                    <div style="display: flex; gap: 6px; margin-bottom: 8px;">
                        <input type="text" name="video_url" id="productVideoUrlInput" value="{{ $product->video_url }}" 
                               placeholder="e.g. https://www.youtube.com/watch?v=..." 
                               class="admin-input" style="font-size: 12px; padding: 8px 10px;">
                        <button type="button" class="btn-voice-dictate" onclick="startProductVoiceVideo()" style="padding: 6px 10px; font-size: 12px;" title="बोलकर लिखें">
                            🎤
                        </button>
                    </div>

                    @if(!empty($product->video_embed_url))
                        <div style="margin-top: 10px; border-radius: 6px; overflow: hidden; border: 1px solid #EAE0CE; background: #000; height: 140px;">
                            <iframe src="{{ $product->video_embed_url }}" style="width: 100%; height: 100%; border: none;" allowfullscreen></iframe>
                        </div>
                    @endif
                </div>

                <!-- Collections -->
                <div class="admin-card" style="margin-bottom: 24px;">
                    <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.3rem; margin-bottom: 14px;">Collections</h3>
                    <div style="display: flex; flex-direction: column; gap: 8px; max-height: 200px; overflow-y: auto;">
                        @php $selectedCats = $product->categories->pluck('id')->toArray(); @endphp
                        @foreach($categories as $cat)
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 0.88rem; cursor: pointer;">
                                <input type="checkbox" name="categories[]" value="{{ $cat->id }}" {{ in_array($cat->id, $selectedCats) ? 'checked' : '' }}>
                                <span>{{ $cat->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Zodiac Signs -->
                <div class="admin-card">
                    <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.3rem; margin-bottom: 14px;">Zodiac Associations</h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; max-height: 200px; overflow-y: auto;">
                        @php $selectedZodiacs = $product->zodiacSigns->pluck('id')->toArray(); @endphp
                        @foreach($zodiacSigns as $z)
                            <label style="display: flex; align-items: center; gap: 6px; font-size: 0.84rem; cursor: pointer;">
                                <input type="checkbox" name="zodiac_signs[]" value="{{ $z->id }}" {{ in_array($z->id, $selectedZodiacs) ? 'checked' : '' }}>
                                <span>{{ $z->symbol }} {{ $z->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

            </div>

        </div>
    </form>

    <script>
        function switchProductTab(tab) {
            const tabs = ['basic', 'desc', 'specs', 'articles'];
            tabs.forEach(t => {
                const el = document.getElementById('productTab' + t.charAt(0).toUpperCase() + t.slice(1));
                const btn = document.getElementById('tabBtn' + t.charAt(0).toUpperCase() + t.slice(1));
                if (t === tab) {
                    if (el) el.style.display = 'block';
                    if (btn) {
                        btn.style.background = '#141414';
                        btn.style.color = '#D4AF37';
                        btn.style.border = 'none';
                    }
                } else {
                    if (el) el.style.display = 'none';
                    if (btn) {
                        btn.style.background = '#FAF7F2';
                        btn.style.color = '#333';
                        btn.style.border = '1px solid #D8CFC4';
                    }
                }
            });
        }

        function addProductSpecRow() {
            const cont = document.getElementById('prodSpecsContainer');
            const row = document.createElement('div');
            row.style.display = 'grid';
            row.style.gridTemplateColumns = '1fr 1.5fr 36px';
            row.style.gap = '10px';
            row.style.alignItems = 'center';
            row.innerHTML = `
                <input type="text" name="spec_keys[]" placeholder="Attribute (e.g. Origin)" class="admin-input" style="font-size: 12px; padding: 6px 10px;">
                <input type="text" name="spec_values[]" placeholder="Value (e.g. Colombian Natural)" class="admin-input" style="font-size: 12px; padding: 6px 10px;">
                <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; color: #DC2626; cursor: pointer; font-size: 16px;">✕</button>
            `;
            cont.appendChild(row);
        }

        function previewMultipleImages(input) {
            const container = document.getElementById('newPhotosPreviewContainer');
            const grid = document.getElementById('newPhotosPreviewGrid');
            grid.innerHTML = '';
            if (input.files && input.files.length > 0) {
                container.style.display = 'block';
                Array.from(input.files).forEach(file => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.style.width = '60px';
                        img.style.height = '60px';
                        img.style.objectFit = 'cover';
                        img.style.borderRadius = '4px';
                        img.style.border = '1px solid #16A34A';
                        grid.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                });
            } else {
                container.style.display = 'none';
            }
        }

        function startProductVoiceVideo() {
            if (!('webkitSpeechRecognition' in window || 'SpeechRecognition' in window)) {
                alert('Voice speech recognition is not supported in this browser.');
                return;
            }
            const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
            const rec = new SpeechRec();
            rec.lang = 'en-US';
            rec.start();
            rec.onresult = function(e) {
                const text = e.results[0][0].transcript;
                document.getElementById('productVideoUrlInput').value = text;
            };
        }
    </script>


@endsection
