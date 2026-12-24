@extends('layouts.admin')

@section('title', 'Add New Product — DIVINGEMS Admin')
@section('breadcrumb', 'Catalogue / Add Product')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Add New Product</h1>
            <p class="admin-page-sub">Create a new jewellery item, zodiac piece, or gemstone specimen.</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('admin.products.index') }}" class="btn-admin-white">← Back to Products</a>
        </div>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
            <!-- Left Main Column -->
            <div>
                <!-- General Info -->
                <div class="admin-card">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px;">Product Information</h3>

                    <div class="admin-form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <label class="admin-label" style="margin: 0;">Product Name (Hindi)</label>
                            <div style="display: flex; gap: 6px;">
                                <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#prodHindiName', 'hi')">
                                    🎤 हिन्दी में बोलें
                                </button>
                                <button type="button" class="transliterate-btn" onclick="transformHindiToEnglish('#prodHindiName', '#prodEngName')">
                                    🔄 Hindi → English
                                </button>
                            </div>
                        </div>
                        <input type="text" name="name_hindi" id="prodHindiName" class="admin-input" placeholder="e.g. प्राकृतिक रुद्राक्ष ब्रेसलेट">
                    </div>

                    <div class="admin-form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <label class="admin-label" style="margin: 0;">Product Name (English) *</label>
                            <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#prodEngName', 'en')">
                                🎤 Voice
                            </button>
                        </div>
                        <input type="text" name="name" id="prodEngName" class="admin-input" placeholder="e.g. Scorpio Crystal Bracelet" required>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Subtitle / Tagline</label>
                        <input type="text" name="subtitle" class="admin-input" placeholder="e.g. A personal expression of strength and style.">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">SKU</label>
                        <input type="text" name="sku" class="admin-input" placeholder="e.g. DG-ZOD-SCORP-02">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Short Description</label>
                        <textarea name="short_description" class="admin-textarea" rows="2" placeholder="Brief overview displayed on product card and search previews."></textarea>
                    </div>

                    <!-- Dual-Mode Expanded Description (Original Text & HTML Source) -->
                    <div class="admin-form-group" style="margin-bottom: 20px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 8px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <label class="admin-label" style="margin: 0; font-weight: 700; color: #141414; font-size: 0.95rem;">
                                    Expanded Description *
                                </label>
                                <!-- Mode Switch Tabs -->
                                <div style="display: inline-flex; border: 1.5px solid #D4AF37; border-radius: 5px; overflow: hidden; background: #FFF;">
                                    <button type="button" id="createDescTabOriginal" onclick="switchCreateDescMode('original')" 
                                        style="padding: 5px 14px; font-size: 12px; border: none; cursor: pointer; background: #D4AF37; color: #141414; font-weight: 700; transition: all 0.2s; display: inline-flex; align-items: center; gap: 5px;">
                                        📝 Original Text
                                    </button>
                                    <button type="button" id="createDescTabHtml" onclick="switchCreateDescMode('html')" 
                                        style="padding: 5px 14px; font-size: 12px; border: none; cursor: pointer; background: #FAF7F2; color: #78716C; font-weight: 600; border-left: 1px solid #D4AF37; transition: all 0.2s; display: inline-flex; align-items: center; gap: 5px;">
                                        &lt;&gt; HTML Source
                                    </button>
                                </div>
                            </div>

                            <!-- Voice Dictate & Sync Indicator -->
                            <div style="display: flex; align-items: center; gap: 6px;">
                                <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#createProdDescOriginal')" title="बोलकर हिन्दी में लिखें">
                                    🎤 बोलें (Hindi)
                                </button>
                                <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#createProdDescOriginal', 'en')" title="Voice dictate in English">
                                    🎤 Voice (Eng)
                                </button>
                                <span id="createDescSyncBadge" style="font-size: 11px; color: #166534; font-weight: 600; padding: 3px 8px; background: #DCFCE7; border: 1px solid #BBF7D0; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px;">
                                    ✓ Auto-generates HTML
                                </span>
                            </div>
                        </div>

                        <!-- View 1: Original Clean Text (Active by Default) -->
                        <div id="createDescOriginalPane" style="display: block;">
                            <textarea id="createProdDescOriginal" class="admin-textarea" rows="7" 
                                placeholder="यहाँ प्रोडक्ट का विवरण लिखें या पेस्ट करें (हिंदी या इंग्लिश)... पेस्ट करने पर HTML अपने आप तैयार हो जाएगा।"
                                style="font-size: 13.5px; line-height: 1.65; color: #1C1917; background: #FFFFFF; border: 1.5px solid #D4AF37; box-shadow: inset 0 1px 3px rgba(0,0,0,0.04);"></textarea>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 5px; font-size: 11px; color: #78716C;">
                                <span>💡 <em>Original Text:</em> यहाँ साधारण पठनीय टेक्स्ट दिखेगा। टाइप या पेस्ट करने पर HTML अपने आप बैकग्राउंड में बन जाता है।</span>
                                <span id="createDescWordCount" style="font-weight: 600;">0 words</span>
                            </div>
                        </div>

                        <!-- View 2: Raw HTML Source (Hidden by default, shown on HTML tab click) -->
                        <div id="createDescHtmlPane" style="display: none;">
                            <textarea name="description" id="createProdDescHtml" class="admin-textarea" rows="7" 
                                style="font-family: 'Consolas', 'Monaco', 'Courier New', monospace; font-size: 12.5px; line-height: 1.5; color: #0F172A; background: #F8FAFC; border: 1.5px solid #94A3B8;"></textarea>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 5px; font-size: 11px; color: #78716C;">
                                <span>💻 <em>HTML Source:</em> स्टोर पर जाने वाला वास्तविक कोड।</span>
                                <button type="button" onclick="beautifyCreateHtml()" style="background: none; border: none; color: #8A6D1C; cursor: pointer; text-decoration: underline; font-size: 11px; font-weight: 600;">
                                    ✨ Format HTML
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pricing & Stock -->
                <div class="admin-card">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px;">Pricing & Inventory</h3>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="admin-form-group">
                            <label class="admin-label">Pricing Type *</label>
                            <select name="price_type" class="admin-select" id="priceTypeSelect" onchange="togglePriceFields()">
                                <option value="on_request">Price on request (Enquiries Only)</option>
                                <option value="fixed">Fixed Price (Direct Checkout Allowed)</option>
                            </select>
                        </div>

                        <div class="admin-form-group" id="fixedPriceGroup">
                            <label class="admin-label">Price (INR ₹)</label>
                            <input type="number" step="0.01" name="price" class="admin-input" placeholder="e.g. 3450.00">
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-label">Sale / Promotional Price (Optional)</label>
                            <input type="number" step="0.01" name="sale_price" class="admin-input" placeholder="e.g. 2990.00">
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-label">Stock Quantity</label>
                            <input type="number" name="stock" value="10" class="admin-input">
                        </div>
                    </div>

                    <!-- Dynamic Weight-Based (Ratti) Gemstone Pricing -->
                    <div style="margin-top: 16px; background: #FFFDF9; border: 1.5px solid #D4AF37; border-radius: 6px; padding: 16px;">
                        <label style="display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 0.92rem; color: #141414; cursor: pointer; margin-bottom: 10px;">
                            <input type="checkbox" name="ratti_enabled" value="1" onchange="document.getElementById('createRattiFields').style.display = this.checked ? 'block' : 'none';">
                            <span>💎 Enable Dynamic Weight-Based (Ratti) Pricing</span>
                        </label>
                        <div id="createRattiFields" style="display: none;">
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 12px;">
                                <div class="admin-form-group" style="margin-bottom: 0;">
                                    <label class="admin-label">Base Weight (Ratti)</label>
                                    <input type="number" step="0.25" min="0.25" name="ratti_base_weight" id="createRattiBaseWeight" value="5" class="admin-input" oninput="updateCreateRattiPreview()">
                                </div>
                                <div class="admin-form-group" style="margin-bottom: 0;">
                                    <label class="admin-label">Base Price for Base Weight (₹)</label>
                                    <input type="number" step="0.01" min="0" name="ratti_base_price" id="createRattiBasePrice" placeholder="e.g. 5000" class="admin-input" oninput="updateCreateRattiPreview()">
                                </div>
                                <div class="admin-form-group" style="margin-bottom: 0;">
                                    <label class="admin-label">Min Weight (Ratti)</label>
                                    <input type="number" step="0.25" min="0.25" name="ratti_min_weight" value="1" class="admin-input">
                                </div>
                                <div class="admin-form-group" style="margin-bottom: 0;">
                                    <label class="admin-label">Max Weight (Ratti)</label>
                                    <input type="number" step="0.25" min="0.25" name="ratti_max_weight" value="15" class="admin-input">
                                </div>
                                <div class="admin-form-group" style="margin-bottom: 0;">
                                    <label class="admin-label">Weight Increment (Step)</label>
                                    <input type="number" step="0.05" min="0.05" name="ratti_step" value="0.25" class="admin-input">
                                </div>
                            </div>
                            <div id="createRattiPreview" style="margin-top: 10px; font-size: 0.82rem; color: #7D561F; background: #FAF7F2; border: 1px dashed #D4AF37; padding: 8px 12px; border-radius: 4px;">
                                Formula: <strong>Price Per Ratti = Base Price / Base Weight</strong> (defaults to product fixed price if Base Price is blank).
                            </div>
                        </div>
                        <script>
                            function updateCreateRattiPreview() {
                                const bw = parseFloat(document.getElementById('createRattiBaseWeight')?.value) || 5;
                                const bp = parseFloat(document.getElementById('createRattiBasePrice')?.value) || 0;
                                const out = document.getElementById('createRattiPreview');
                                if (out && bp > 0 && bw > 0) {
                                    out.innerHTML = 'Calculated Rate: <strong>₹' + (bp / bw).toLocaleString('en-IN', { maximumFractionDigits: 2 }) + ' / Ratti</strong> (₹' + bp.toLocaleString('en-IN') + ' ÷ ' + bw + ' Ratti)';
                                }
                            }
                        </script>
                    </div>
                </div>

                <!-- Specifications Table Builder -->
                <div class="admin-card">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px;">Specifications Table</h3>
                    <div id="specsContainer">
                        <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 12px; margin-bottom: 10px;">
                            <input type="text" name="specs[0][key]" value="Collection" class="admin-input">
                            <input type="text" name="specs[0][val]" value="Zodiac Collection" class="admin-input">
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 12px; margin-bottom: 10px;">
                            <input type="text" name="specs[1][key]" value="Design" class="admin-input">
                            <input type="text" name="specs[1][val]" value="Scorpio-inspired bead bracelet" class="admin-input">
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 12px; margin-bottom: 10px;">
                            <input type="text" name="specs[2][key]" value="Finish" class="admin-input">
                            <input type="text" name="specs[2][val]" value="Dark beads with clear accents" class="admin-input">
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 12px; margin-bottom: 10px;">
                            <input type="text" name="specs[3][key]" value="Materials" class="admin-input">
                            <input type="text" name="specs[3][val]" value="Final specifications to be confirmed" class="admin-input">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar Column -->
            <div>
                <!-- Publish Box -->
                <div class="admin-card">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 14px;">Publish Status</h3>
                    <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; cursor: pointer;">
                        <input type="checkbox" name="is_active" value="1" checked>
                        <span>Published & Visible in Store</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 20px; cursor: pointer;">
                        <input type="checkbox" name="is_featured" value="1">
                        <span>Feature on Homepage</span>
                    </label>
                    <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 12px;">
                        Save Product
                    </button>
                </div>

                <!-- Primary Image -->
                <div class="admin-card">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 14px;">Main Photograph</h3>
                    <div style="text-align: center; margin-bottom: 12px;">
                        <img id="productCoverPreview" src="{{ asset('images/products/scorpio-bracelet.png') }}" style="width: 110px; height: 110px; object-fit: cover; border-radius: 6px; border: 1px solid #EAE0CE; margin: 0 auto; display: block;">
                    </div>
                    <input type="hidden" name="image_path" id="productImagePathInput" value="">
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <button type="button" class="btn-admin-gold" style="justify-content: center; font-size: 12px; padding: 7px 12px;" onclick="openMediaPicker('#productImagePathInput', '#productCoverPreview')">
                            🖼 Select from Media Library
                        </button>
                        <input type="file" name="image" class="admin-input" accept="image/*" onchange="previewLocalImage(this)">
                    </div>
                    <p style="font-size: 0.78rem; color: #78716C; margin-top: 6px;">Select from gallery or upload a new square photo (PNG/JPEG).</p>
                </div>

                <!-- Categories Selection -->
                <div class="admin-card">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                        <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin: 0;">Category &amp; Collections</h3>
                        <label style="display: flex; align-items: center; gap: 5px; font-size: 0.78rem; font-weight: 600; color: #8C6426; cursor: pointer;">
                            <input type="checkbox" onchange="document.querySelectorAll('input[name=\'categories[]\']').forEach(cb => cb.checked = this.checked)">
                            <span>Select All</span>
                        </label>
                    </div>

                    <div class="admin-form-group" style="margin-bottom: 14px;">
                        <label class="admin-label">Primary Category *</label>
                        <select name="primary_category_id" id="createPrimaryCategorySelect" class="admin-select" onchange="if(this.value){ const cb = document.querySelector('input[name=\'categories[]\'][value=\'' + this.value + '\']'); if(cb) cb.checked = true; }">
                            <option value="">— Select Category —</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}{{ $cat->name_hindi ? ' (' . $cat->name_hindi . ')' : '' }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div style="font-size: 0.75rem; font-weight: 700; color: #78716C; text-transform: uppercase; margin-bottom: 6px;">Also Show In Collections:</div>
                    <div style="display: flex; flex-direction: column; gap: 8px; max-height: 180px; overflow-y: auto;">
                        @foreach($categories as $cat)
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 0.88rem; cursor: pointer;">
                                <input type="checkbox" name="categories[]" value="{{ $cat->id }}">
                                <span>{{ $cat->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Zodiac Signs Selection -->
                <div class="admin-card">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                        <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin: 0;">Zodiac Signs</h3>
                        <label style="display: flex; align-items: center; gap: 5px; font-size: 0.78rem; font-weight: 600; color: #8C6426; cursor: pointer;">
                            <input type="checkbox" onchange="document.querySelectorAll('input[name=\'zodiac_signs[]\']').forEach(cb => cb.checked = this.checked)">
                            <span>Select All</span>
                        </label>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; max-height: 200px; overflow-y: auto;">
                        @foreach($zodiacSigns as $z)
                            <label style="display: flex; align-items: center; gap: 6px; font-size: 0.84rem; cursor: pointer;">
                                <input type="checkbox" name="zodiac_signs[]" value="{{ $z->id }}">
                                <span>{{ $z->symbol }} {{ $z->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        function togglePriceFields() {
            const type = document.getElementById('priceTypeSelect').value;
            const group = document.getElementById('fixedPriceGroup');
            if (group) group.style.display = (type === 'fixed') ? 'block' : 'none';
        }

        // Clean Text & HTML Sync Utilities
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

        function updateCreateDescWordCount(text) {
            const el = document.getElementById('createDescWordCount');
            if (!el) return;
            const words = text ? text.trim().split(/\s+/).filter(Boolean).length : 0;
            el.textContent = words + ' words';
        }

        function switchCreateDescMode(mode) {
            const origPane = document.getElementById('createDescOriginalPane');
            const htmlPane = document.getElementById('createDescHtmlPane');
            const tabOrig = document.getElementById('createDescTabOriginal');
            const tabHtml = document.getElementById('createDescTabHtml');
            const origInput = document.getElementById('createProdDescOriginal');
            const htmlInput = document.getElementById('createProdDescHtml');

            if (!origPane || !htmlPane) return;

            if (mode === 'original') {
                if (htmlInput && htmlInput.value.trim()) {
                    origInput.value = convertHtmlToCleanText(htmlInput.value);
                }
                updateCreateDescWordCount(origInput.value);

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

        function syncCreateDescOriginalToHtml() {
            const origInput = document.getElementById('createProdDescOriginal');
            const htmlInput = document.getElementById('createProdDescHtml');
            const badge = document.getElementById('createDescSyncBadge');

            if (!origInput || !htmlInput) return;
            htmlInput.value = convertTextToHtml(origInput.value);
            updateCreateDescWordCount(origInput.value);

            if (badge) {
                badge.innerHTML = '⚡ HTML Generated';
                badge.style.background = '#FEF08A';
                badge.style.color = '#854D0E';
                badge.style.borderColor = '#FDE047';
                clearTimeout(window._createSyncBadgeTimer);
                window._createSyncBadgeTimer = setTimeout(() => {
                    badge.innerHTML = '✓ Auto-generates HTML';
                    badge.style.background = '#DCFCE7';
                    badge.style.color = '#166534';
                    badge.style.borderColor = '#BBF7D0';
                }, 1200);
            }
        }

        function syncCreateDescHtmlToOriginal() {
            const origInput = document.getElementById('createProdDescOriginal');
            const htmlInput = document.getElementById('createProdDescHtml');
            if (!origInput || !htmlInput) return;
            origInput.value = convertHtmlToCleanText(htmlInput.value);
            updateCreateDescWordCount(origInput.value);
        }

        function beautifyCreateHtml() {
            const htmlInput = document.getElementById('createProdDescHtml');
            if (!htmlInput || !htmlInput.value.trim()) return;
            const clean = convertHtmlToCleanText(htmlInput.value);
            htmlInput.value = convertTextToHtml(clean);
            syncCreateDescHtmlToOriginal();
        }

        document.addEventListener('DOMContentLoaded', function() {
            const origDesc = document.getElementById('createProdDescOriginal');
            const htmlDesc = document.getElementById('createProdDescHtml');

            if (origDesc && htmlDesc) {
                if (htmlDesc.value.trim()) {
                    origDesc.value = convertHtmlToCleanText(htmlDesc.value);
                    updateCreateDescWordCount(origDesc.value);
                }

                ['input', 'paste', 'change'].forEach(evt => {
                    origDesc.addEventListener(evt, () => setTimeout(syncCreateDescOriginalToHtml, 15));
                });

                ['input', 'change'].forEach(evt => {
                    htmlDesc.addEventListener(evt, () => syncCreateDescHtmlToOriginal());
                });
            }

            const prodForm = document.querySelector('form[action*="products"]');
            if (prodForm) {
                prodForm.addEventListener('submit', function() {
                    const origPane = document.getElementById('createDescOriginalPane');
                    const isOrigVisible = origPane && origPane.style.display !== 'none';
                    if (origDesc && htmlDesc && (isOrigVisible || !htmlDesc.value.trim())) {
                        htmlDesc.value = convertTextToHtml(origDesc.value);
                    }
                });
            }
        });
    </script>

@endsection
