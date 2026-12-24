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

                        @php
                            $selectedCats = $product->categories->pluck('id')->toArray();
                            $primaryCatId = old('primary_category_id', $product->primary_category_id ?? ($selectedCats[0] ?? ''));
                        @endphp
                        <div class="admin-form-group" style="margin-top: 6px; padding: 14px 16px; background: #FFFDF9; border: 1.5px solid #D4AF37; border-radius: 6px;">
                            <label class="admin-label" for="editPrimaryCategorySelect" style="color: #7D561F; font-weight: 700; margin-bottom: 6px;">
                                📂 Primary Category (कैटेगरी चुनें / बदलें) *
                            </label>
                            <select name="primary_category_id" id="editPrimaryCategorySelect" class="admin-select" style="background: #FFFFFF; border-color: #D4AF37; font-weight: 600;" onchange="syncPrimaryCategorySelection(this)">
                                <option value="">— Select Category —</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ (string)$primaryCatId === (string)$cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}{{ $cat->name_hindi ? ' (' . $cat->name_hindi . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <div style="font-size: 11px; color: #78716C; margin-top: 5px;">
                                यहाँ से प्रोडक्ट की मुख्य कैटेगरी बदलें और दाईं तरफ <strong>Save Product Changes</strong> बटन दबाएँ। अतिरिक्त कलेक्शन नीचे/बाईं ओर चेकबॉक्स से चुन सकते हैं।
                            </div>
                        </div>
                        <script>
                            function syncPrimaryCategorySelection(selectEl) {
                                const val = selectEl.value;
                                if (val) {
                                    const cb = document.querySelector('input[name="categories[]"][value="' + val + '"]');
                                    if (cb) cb.checked = true;
                                }
                                const badge = document.getElementById('sidebarPrimaryCatBadge');
                                if (badge) {
                                    const label = selectEl.options[selectEl.selectedIndex]?.text || 'Not Selected';
                                    badge.textContent = val ? label : 'Not Selected';
                                }
                            }
                        </script>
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

                        <!-- Dynamic Weight-Based (Ratti) Gemstone Pricing -->
                        @php $rattiCfg = $product->ratti_config; @endphp
                        <div style="margin-top: 16px; background: #FFFDF9; border: 1.5px solid #D4AF37; border-radius: 6px; padding: 16px;">
                            <label style="display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 0.92rem; color: #141414; cursor: pointer; margin-bottom: 10px;">
                                <input type="checkbox" name="ratti_enabled" value="1" {{ !empty($rattiCfg['enabled']) ? 'checked' : '' }} onchange="document.getElementById('editRattiFields').style.display = this.checked ? 'block' : 'none';">
                                <span>💎 Enable Dynamic Weight-Based (Ratti) Pricing</span>
                            </label>
                            <div id="editRattiFields" style="display: {{ !empty($rattiCfg['enabled']) ? 'block' : 'none' }};">
                                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 12px;">
                                    <div class="admin-form-group" style="margin-bottom: 0;">
                                        <label class="admin-label">Base Weight (Ratti)</label>
                                        <input type="number" step="0.25" min="0.25" name="ratti_base_weight" id="editRattiBaseWeight" value="{{ $rattiCfg['base_weight'] ?? 5 }}" class="admin-input" oninput="updateEditRattiPreview()">
                                    </div>
                                    <div class="admin-form-group" style="margin-bottom: 0;">
                                        <label class="admin-label">Base Price for Base Weight (₹)</label>
                                        <input type="number" step="0.01" min="0" name="ratti_base_price" id="editRattiBasePrice" value="{{ $rattiCfg['base_price'] ?? '' }}" placeholder="e.g. 5000" class="admin-input" oninput="updateEditRattiPreview()">
                                    </div>
                                    <div class="admin-form-group" style="margin-bottom: 0;">
                                        <label class="admin-label">Min Weight (Ratti)</label>
                                        <input type="number" step="0.25" min="0.25" name="ratti_min_weight" value="{{ $rattiCfg['min_weight'] ?? 1 }}" class="admin-input">
                                    </div>
                                    <div class="admin-form-group" style="margin-bottom: 0;">
                                        <label class="admin-label">Max Weight (Ratti)</label>
                                        <input type="number" step="0.25" min="0.25" name="ratti_max_weight" value="{{ $rattiCfg['max_weight'] ?? 15 }}" class="admin-input">
                                    </div>
                                    <div class="admin-form-group" style="margin-bottom: 0;">
                                        <label class="admin-label">Weight Increment (Step)</label>
                                        <input type="number" step="0.05" min="0.05" name="ratti_step" value="{{ $rattiCfg['step'] ?? 0.25 }}" class="admin-input">
                                    </div>
                                </div>
                                <div id="editRattiPreview" style="margin-top: 10px; font-size: 0.82rem; color: #7D561F; background: #FAF7F2; border: 1px dashed #D4AF37; padding: 8px 12px; border-radius: 4px;">
                                    @if(!empty($rattiCfg['price_per_ratti']))
                                        Calculated Rate: <strong>₹{{ number_format($rattiCfg['price_per_ratti'], 2) }} / Ratti</strong> (₹{{ number_format($rattiCfg['base_price'] ?? 0, 2) }} ÷ {{ $rattiCfg['base_weight'] ?? 5 }} Ratti)
                                    @else
                                        Formula: <strong>Price Per Ratti = Base Price / Base Weight</strong>.
                                    @endif
                                </div>
                            </div>
                            <script>
                                function updateEditRattiPreview() {
                                    const bw = parseFloat(document.getElementById('editRattiBaseWeight')?.value) || 5;
                                    const bp = parseFloat(document.getElementById('editRattiBasePrice')?.value) || 0;
                                    const out = document.getElementById('editRattiPreview');
                                    if (out && bp > 0 && bw > 0) {
                                        out.innerHTML = 'Calculated Rate: <strong>₹' + (bp / bw).toLocaleString('en-IN', { maximumFractionDigits: 2 }) + ' / Ratti</strong> (₹' + bp.toLocaleString('en-IN') + ' ÷ ' + bw + ' Ratti)';
                                    }
                                }
                            </script>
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

                        <!-- Dual-Mode Full Description (Original Text & HTML Source) -->
                        <div class="admin-form-group" style="margin-bottom: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 8px;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <label class="admin-label" style="margin: 0; font-weight: 700; color: #141414; font-size: 0.95rem;">
                                        Full Description & Spiritual Craft *
                                    </label>
                                    <!-- Mode Switch Tabs -->
                                    <div style="display: inline-flex; border: 1.5px solid #D4AF37; border-radius: 5px; overflow: hidden; background: #FFF;">
                                        <button type="button" id="editDescTabOriginal" onclick="switchEditDescMode('original')" 
                                            style="padding: 5px 14px; font-size: 12px; border: none; cursor: pointer; background: #D4AF37; color: #141414; font-weight: 700; transition: all 0.2s; display: inline-flex; align-items: center; gap: 5px;">
                                            📝 Original Text
                                        </button>
                                        <button type="button" id="editDescTabHtml" onclick="switchEditDescMode('html')" 
                                            style="padding: 5px 14px; font-size: 12px; border: none; cursor: pointer; background: #FAF7F2; color: #78716C; font-weight: 600; border-left: 1px solid #D4AF37; transition: all 0.2s; display: inline-flex; align-items: center; gap: 5px;">
                                            &lt;&gt; HTML Source
                                        </button>
                                    </div>
                                </div>

                                <!-- Voice Dictate & Sync Indicator -->
                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#editProdDescOriginal')" title="बोलकर हिन्दी में लिखें">
                                        🎤 बोलें (Hindi)
                                    </button>
                                    <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#editProdDescOriginal', 'en')" title="Voice dictate in English">
                                        🎤 Voice (Eng)
                                    </button>
                                    <span id="editDescSyncBadge" style="font-size: 11px; color: #166534; font-weight: 600; padding: 3px 8px; background: #DCFCE7; border: 1px solid #BBF7D0; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px;">
                                        ✓ Auto-generates HTML
                                    </span>
                                </div>
                            </div>

                            <!-- View 1: Original Clean Text (Active by Default) -->
                            <div id="editDescOriginalPane" style="display: block;">
                                <textarea id="editProdDescOriginal" class="admin-textarea" rows="8" 
                                    placeholder="यहाँ प्रोडक्ट का विवरण लिखें या पेस्ट करें (हिंदी या इंग्लिश)... पेस्ट करने पर HTML अपने आप तैयार हो जाएगा।"
                                    style="font-size: 13.5px; line-height: 1.65; color: #1C1917; background: #FFFFFF; border: 1.5px solid #D4AF37; box-shadow: inset 0 1px 3px rgba(0,0,0,0.04);"></textarea>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 5px; font-size: 11px; color: #78716C;">
                                    <span>💡 <em>Original Text:</em> यहाँ साधारण पठनीय टेक्स्ट दिखेगा। टाइप या पेस्ट करने पर HTML अपने आप अपडेट हो जाता है।</span>
                                    <span id="editDescWordCount" style="font-weight: 600;">0 words</span>
                                </div>
                            </div>

                            <!-- View 2: Raw HTML Source (Hidden by default, shown on HTML tab click) -->
                            <div id="editDescHtmlPane" style="display: none;">
                                <textarea name="description" id="editProdDescHtml" class="admin-textarea" rows="8" 
                                    style="font-family: 'Consolas', 'Monaco', 'Courier New', monospace; font-size: 12.5px; line-height: 1.5; color: #0F172A; background: #F8FAFC; border: 1.5px solid #94A3B8;">{{ old('description', $product->description) }}</textarea>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 5px; font-size: 11px; color: #78716C;">
                                    <span>💻 <em>HTML Source:</em> स्टोर पर जाने वाला वास्तविक कोड।</span>
                                    <button type="button" onclick="beautifyEditHtml()" style="background: none; border: none; color: #8A6D1C; cursor: pointer; text-decoration: underline; font-size: 11px; font-weight: 600;">
                                        ✨ Format HTML
                                    </button>
                                </div>
                            </div>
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
                <div class="admin-card" style="margin-bottom: 24px;">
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

                <!-- Collections (Prominent right below Publish Controls) -->
                <div class="admin-card" style="margin-bottom: 24px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                        <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.3rem; margin: 0;">Category &amp; Collections</h3>
                        <label style="display: flex; align-items: center; gap: 5px; font-size: 0.78rem; font-weight: 600; color: #8C6426; cursor: pointer;">
                            <input type="checkbox" onchange="document.querySelectorAll('input[name=\'categories[]\']').forEach(cb => cb.checked = this.checked)">
                            <span>Select All</span>
                        </label>
                    </div>
                    <div style="margin-bottom: 10px; padding: 7px 10px; background: #FFFDF9; border: 1px solid #EAE0CE; border-radius: 4px; font-size: 0.8rem; color: #5C5449;">
                        Primary: <strong id="sidebarPrimaryCatBadge" style="color: #7D561F;">{{ optional($categories->firstWhere('id', (int) $primaryCatId))->name ?? 'Not Selected' }}</strong>
                    </div>
                    <div style="font-size: 0.72rem; font-weight: 700; color: #78716C; text-transform: uppercase; margin-bottom: 6px;">Also Show In Collections:</div>
                    <div style="display: flex; flex-direction: column; gap: 7px; max-height: 190px; overflow-y: auto; padding-right: 4px;">
                        @foreach($categories as $cat)
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 0.86rem; cursor: pointer;">
                                <input type="checkbox" name="categories[]" value="{{ $cat->id }}" {{ in_array($cat->id, $selectedCats) ? 'checked' : '' }}>
                                <span>{{ $cat->name }}</span>
                            </label>
                        @endforeach
                    </div>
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
                                Existing Photos (Reorder / Cover / Delete)
                            </label>
                            <div id="deletedPhotosBucket"></div>
                            <div id="existingPhotosGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(112px, 1fr)); gap: 10px;">
                                @foreach($product->images as $img)
                                    <div class="existing-photo-card" style="border: 1px solid {{ $img->is_primary ? '#D4AF37' : '#EAE0CE' }}; border-radius: 6px; padding: 6px; background: #FFF; position: relative; text-align: center; box-shadow: {{ $img->is_primary ? '0 0 0 2px rgba(212, 175, 55, 0.3)' : 'none' }};">
                                        <input type="hidden" name="image_order[]" value="{{ $img->id }}">
                                        <img src="{{ $img->url }}" alt="Product Photo" style="width: 100%; height: 75px; object-fit: cover; border-radius: 4px; display: block; margin-bottom: 6px;">

                                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 4px; margin-bottom: 4px;">
                                            <button type="button" onclick="moveExistingPhoto(this, -1)" title="Move Left" style="flex:1; background:#FAF7F2; border:1px solid #EAE0CE; border-radius:4px; font-size:11px; padding:2px 0; cursor:pointer;">←</button>
                                            <button type="button" onclick="moveExistingPhoto(this, 1)" title="Move Right" style="flex:1; background:#FAF7F2; border:1px solid #EAE0CE; border-radius:4px; font-size:11px; padding:2px 0; cursor:pointer;">→</button>
                                        </div>

                                        <div style="display: flex; align-items: center; justify-content: space-between; font-size: 10px;">
                                            <label style="display: flex; align-items: center; gap: 3px; cursor: pointer;" title="Set as Primary Cover">
                                                <input type="radio" name="primary_image_id" value="{{ $img->id }}" {{ $img->is_primary ? 'checked' : '' }}>
                                                <span style="font-weight: 600; color: {{ $img->is_primary ? '#8C6426' : '#666' }};">Cover</span>
                                            </label>

                                            <button type="button" onclick="removeExistingPhoto(this, {{ $img->id }})" style="background:#FEE2E2; border:1px solid #FECACA; color:#DC2626; border-radius:4px; font-size:10px; font-weight:600; padding:1px 6px; cursor:pointer;" title="Delete Photo">
                                                Delete
                                            </button>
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

                    <input type="hidden" name="image_path" id="editProductImagePathInput" value="">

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

                <!-- Zodiac Signs -->
                <div class="admin-card">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                        <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.3rem; margin: 0;">Zodiac Associations</h3>
                        <label style="display: flex; align-items: center; gap: 5px; font-size: 0.78rem; font-weight: 600; color: #8C6426; cursor: pointer;">
                            <input type="checkbox" onchange="document.querySelectorAll('input[name=\'zodiac_signs[]\']').forEach(cb => cb.checked = this.checked)">
                            <span>Select All</span>
                        </label>
                    </div>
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

        // Product Description Clean Text & HTML Sync
        function convertHtmlToCleanText(html) {
            if (!html) return '';
            let clean = html.replace(/<br\s*[\/]?>/gi, '\n');
            clean = clean.replace(/<\/(p|h[1-6]|div|li|tr)>/gi, '\n\n');
            clean = clean.replace(/<[^>]+>/g, '');
            clean = clean.replace(/&nbsp;/g, ' ').replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/&quot;/g, '"');
            const paras = clean.split(/\n\s*\n/).map(p => p.trim()).filter(Boolean);
            return paras.join('\n\n');
        }

        function convertTextToHtml(text) {
            if (!text || !text.trim()) return '';
            const clean = text.trim();
            if (/<(p|div|h[1-6]|ul|ol|li|table|section|article|blockquote|br|strong|em)\b/i.test(clean)) return clean;
            const paras = clean.split(/\n\s*\n/).map(p => p.trim()).filter(Boolean);
            const body = paras.map(p => '  <p>' + p.replace(/\n/g, '<br>') + '</p>').join('\n');
            return '<div class="product-editorial-overview">\n' + body + '\n</div>';
        }

        function updateEditDescWordCount(text) {
            const el = document.getElementById('editDescWordCount');
            if (!el) return;
            const words = text ? text.trim().split(/\s+/).filter(Boolean).length : 0;
            el.textContent = words + ' words';
        }

        function switchEditDescMode(mode) {
            const origPane = document.getElementById('editDescOriginalPane');
            const htmlPane = document.getElementById('editDescHtmlPane');
            const tabOrig = document.getElementById('editDescTabOriginal');
            const tabHtml = document.getElementById('editDescTabHtml');
            const origInput = document.getElementById('editProdDescOriginal');
            const htmlInput = document.getElementById('editProdDescHtml');

            if (!origPane || !htmlPane) return;

            if (mode === 'original') {
                if (htmlInput && htmlInput.value.trim()) {
                    origInput.value = convertHtmlToCleanText(htmlInput.value);
                }
                updateEditDescWordCount(origInput.value);

                origPane.style.display = 'block';
                htmlPane.style.display = 'none';

                if (tabOrig) {
                    tabOrig.style.background = '#D4AF37';
                    tabOrig.style.color = '#141414';
                    tabOrig.style.fontWeight = '700';
                }
                if (tabHtml) {
                    tabHtml.style.background = '#FAF7F2';
                    tabHtml.style.color = '#78716C';
                    tabHtml.style.fontWeight = '600';
                }
            } else {
                if (origInput && origInput.value.trim()) {
                    htmlInput.value = convertTextToHtml(origInput.value);
                }
                origPane.style.display = 'none';
                htmlPane.style.display = 'block';

                if (tabHtml) {
                    tabHtml.style.background = '#D4AF37';
                    tabHtml.style.color = '#141414';
                    tabHtml.style.fontWeight = '700';
                }
                if (tabOrig) {
                    tabOrig.style.background = '#FAF7F2';
                    tabOrig.style.color = '#78716C';
                    tabOrig.style.fontWeight = '600';
                }
            }
        }

        function syncEditDescOriginalToHtml() {
            const origInput = document.getElementById('editProdDescOriginal');
            const htmlInput = document.getElementById('editProdDescHtml');
            const badge = document.getElementById('editDescSyncBadge');

            if (!origInput || !htmlInput) return;
            htmlInput.value = convertTextToHtml(origInput.value);
            updateEditDescWordCount(origInput.value);

            if (badge) {
                badge.innerHTML = '⚡ HTML Generated';
                badge.style.background = '#FEF08A';
                badge.style.color = '#854D0E';
                badge.style.borderColor = '#FDE047';
                clearTimeout(window._editSyncBadgeTimer);
                window._editSyncBadgeTimer = setTimeout(() => {
                    badge.innerHTML = '✓ Auto-generates HTML';
                    badge.style.background = '#DCFCE7';
                    badge.style.color = '#166534';
                    badge.style.borderColor = '#BBF7D0';
                }, 1200);
            }
        }

        function syncEditDescHtmlToOriginal() {
            const origInput = document.getElementById('editProdDescOriginal');
            const htmlInput = document.getElementById('editProdDescHtml');
            if (!origInput || !htmlInput) return;
            origInput.value = convertHtmlToCleanText(htmlInput.value);
            updateEditDescWordCount(origInput.value);
        }

        function beautifyEditHtml() {
            const htmlInput = document.getElementById('editProdDescHtml');
            if (!htmlInput || !htmlInput.value.trim()) return;
            const clean = convertHtmlToCleanText(htmlInput.value);
            htmlInput.value = convertTextToHtml(clean);
            syncEditDescHtmlToOriginal();
        }

        document.addEventListener('DOMContentLoaded', function() {
            const origDesc = document.getElementById('editProdDescOriginal');
            const htmlDesc = document.getElementById('editProdDescHtml');

            if (origDesc && htmlDesc) {
                // Initialize clean text from current HTML
                if (htmlDesc.value.trim()) {
                    origDesc.value = convertHtmlToCleanText(htmlDesc.value);
                    updateEditDescWordCount(origDesc.value);
                }

                ['input', 'paste', 'change'].forEach(evt => {
                    origDesc.addEventListener(evt, () => setTimeout(syncEditDescOriginalToHtml, 15));
                });

                ['input', 'change', 'keyup'].forEach(evt => {
                    htmlDesc.addEventListener(evt, () => syncEditDescHtmlToOriginal());
                });
            }

            // Sync on form submit
            const productForm = document.querySelector('form[action*="products"]');
            if (productForm) {
                productForm.addEventListener('submit', function() {
                    const origPane = document.getElementById('editDescOriginalPane');
                    const isOrigVisible = origPane && origPane.style.display !== 'none';
                    if (origDesc && htmlDesc && (isOrigVisible || !htmlDesc.value.trim())) {
                        htmlDesc.value = convertTextToHtml(origDesc.value);
                    }
                });
            }
        });

        function moveExistingPhoto(btn, direction) {
            const card = btn.closest('.existing-photo-card');
            const grid = document.getElementById('existingPhotosGrid');
            if (!card || !grid) return;
            if (direction < 0 && card.previousElementSibling) {
                grid.insertBefore(card, card.previousElementSibling);
            } else if (direction > 0 && card.nextElementSibling) {
                grid.insertBefore(card.nextElementSibling, card);
            }
        }

        function removeExistingPhoto(btn, imgId) {
            const card = btn.closest('.existing-photo-card');
            const bucket = document.getElementById('deletedPhotosBucket');
            if (!card || !bucket) return;
            const wasPrimary = card.querySelector('input[name="primary_image_id"]')?.checked;
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'delete_image_ids[]';
            input.value = imgId;
            bucket.appendChild(input);
            card.remove();
            if (wasPrimary) {
                const nextRadio = document.querySelector('#existingPhotosGrid input[name="primary_image_id"]');
                if (nextRadio) nextRadio.checked = true;
            }
        }
    </script>


@endsection
