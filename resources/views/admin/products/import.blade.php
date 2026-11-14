@extends('layouts.admin')

@section('title', 'Smart Product & Catalogue Importer — DIVINGEMS Admin')
@section('breadcrumb', 'Catalogue / Smart Import')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Smart Product & Document AI Importer</h1>
            <p class="admin-page-sub">Upload product flyers, brochure scans, or certificates — AI automatically extracts images, specifications, tabbed descriptions, and optionally drafts an editorial blog article.</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('admin.products.index') }}" class="btn-admin-white">← Back to Products</a>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20; display: flex; align-items: center; gap: 8px;">
            <strong>✓</strong> <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div style="background: #FFEBEE; border-left: 3px solid #C62828; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #B71C1C;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Import Method Tabs -->
    <div style="display: flex; gap: 10px; margin-bottom: 24px; border-bottom: 1px solid #EAE0CE; padding-bottom: 12px;">
        <button type="button" id="tabBtnAi" onclick="switchImportTab('ai')" style="padding: 9px 20px; border-radius: 4px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; background: #141414; color: #D4AF37; display: flex; align-items: center; gap: 8px;">
            <span>🧠</span> AI Visual & Flyer Importer
        </button>
        <button type="button" id="tabBtnCsv" onclick="switchImportTab('csv')" style="padding: 9px 20px; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer; border: 1px solid #D8CFC4; background: #FAF7F2; color: #333; display: flex; align-items: center; gap: 8px;">
            <span>📊</span> Bulk CSV Spreadsheet Import
        </button>
    </div>

    <!-- TAB 1: AI VISUAL & FLYER IMPORTER -->
    <div id="aiImportSection">
        <!-- Upload & Analysis Dropzone Box -->
        <div class="admin-card" style="border: 2px dashed #D4AF37; background: #FAF7F2; margin-bottom: 24px;">
            <div style="text-align: center; max-width: 650px; margin: 0 auto; padding: 20px 0;">
                <div style="width: 56px; height: 56px; border-radius: 50%; background: #141414; color: #D4AF37; display: inline-flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 12px; box-shadow: 0 4px 12px rgba(212, 175, 55, 0.25);">
                    🧠
                </div>
                <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.6rem; color: #141414; margin: 0 0 6px 0;">
                    Drop Product Flyer, Brochure Scan or Photograph
                </h3>
                <p style="font-size: 0.88rem; color: #78716C; margin: 0 0 18px 0; line-height: 1.5;">
                    Upload a single product photo, promotional brochure, certificate, or catalog flyer. The AI vision engine will extract the product photo, name, pricing, specifications, and generate full tabbed descriptions.
                </p>

                <!-- Drag & Drop Zone -->
                <div id="flyerDropzone" style="border: 1.5px dashed #B6893B; border-radius: 6px; padding: 20px; background: #FFF; margin-bottom: 16px; cursor: pointer;"
                     onclick="document.getElementById('flyerFileInput').click()"
                     ondragover="event.preventDefault(); this.style.borderColor='#141414';"
                     ondragleave="this.style.borderColor='#B6893B';"
                     ondrop="handleFlyerDrop(event)">
                    <input type="file" id="flyerFileInput" accept="image/*,.pdf" style="display: none;" onchange="handleFlyerSelect(this)">
                    <div id="flyerSelectedInfo">
                        <span style="font-size: 14px; font-weight: 600; color: #141414;">📁 Click to browse or drag file here</span>
                        <div style="font-size: 11px; color: #8A8175; margin-top: 4px;">Supports PNG, JPG, WEBP, PDF up to 15MB</div>
                    </div>
                </div>

                <!-- Optional Text / OCR Paste -->
                <div style="text-align: left; margin-bottom: 16px;">
                    <label class="admin-label" style="font-size: 12px;">Optional: Paste Any Text, Price or Keywords from Brochure</label>
                    <input type="text" id="documentTextInput" class="admin-input" placeholder="e.g. Amethyst Grade AAA 8mm beads, ₹2950, Shani Dev meditation, Lab Certified">
                </div>

                <div style="display: flex; justify-content: center; gap: 12px;">
                    <button type="button" class="btn-admin-gold" id="btnRunAiAnalysis" onclick="runAiAnalysis()" style="padding: 12px 32px; font-size: 14px; font-weight: 700; display: inline-flex; align-items: center; gap: 8px;">
                        <span>⚡ Analyze with AI Vision Engine</span>
                    </button>
                </div>

                <!-- Analysis Progress State -->
                <div id="aiAnalyzingState" style="display: none; margin-top: 20px; padding: 14px; background: #FFF; border-radius: 6px; border: 1px solid #EAE0CE;">
                    <div style="display: flex; align-items: center; justify-content: center; gap: 10px; color: #8A6D1C; font-weight: 600; font-size: 13px;">
                        <span class="bell-ping-dot" style="position: static; display: inline-block;"></span>
                        <span id="aiProgressText">Analyzing visual attributes & gemstone properties...</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- AUTO-FILLED PRODUCT & ARTICLE DRAFT FORM -->
        <div id="autoFilledFormCard" style="display: none;">
            <form action="{{ route('admin.products.smart.store') }}" method="POST">
                @csrf
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start;">
                    
                    <!-- Left: Product Details & Tabbed Description -->
                    <div>
                        <div class="admin-card" style="margin-bottom: 24px; border: 1.5px solid #EAE0CE;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #FAF7F2; padding-bottom: 10px;">
                                <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.45rem; color: #141414; margin: 0;">
                                    ✨ Auto-Filled Product Data (Review & Edit)
                                </h3>
                                <span style="font-size: 11px; background: #E8F5E9; color: #1B5E20; padding: 3px 8px; border-radius: 10px; font-weight: 700;">
                                    AI Extraction Complete
                                </span>
                            </div>

                            <!-- Product Names (Hindi + English) -->
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 14px;">
                                <div class="admin-form-group">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                        <label class="admin-label" style="margin: 0;">Product Name (Hindi)</label>
                                        <div style="display: flex; gap: 4px;">
                                            <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#smartProdHindi')">🎤 बोलें</button>
                                            <button type="button" class="transliterate-btn" onclick="transformHindiToEnglish('#smartProdHindi', '#smartProdEng')">🔄 Hindi → Eng</button>
                                        </div>
                                    </div>
                                    <input type="text" name="name_hindi" id="smartProdHindi" class="admin-input">
                                </div>

                                <div class="admin-form-group">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                        <label class="admin-label" style="margin: 0;">Product Name (English) *</label>
                                        <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#smartProdEng', 'en')">🎤 Voice</button>
                                    </div>
                                    <input type="text" name="name" id="smartProdEng" class="admin-input" required>
                                </div>
                            </div>

                            <!-- Subtitle & SKU -->
                            <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 16px; margin-bottom: 14px;">
                                <div class="admin-form-group">
                                    <label class="admin-label">Subtitle / Metaphysical Tagline</label>
                                    <input type="text" name="subtitle" id="smartProdSub" class="admin-input">
                                </div>

                                <div class="admin-form-group">
                                    <label class="admin-label">Product SKU *</label>
                                    <input type="text" name="sku" id="smartProdSku" class="admin-input" required>
                                </div>
                            </div>

                            <!-- Pricing & Category -->
                            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                                <div class="admin-form-group">
                                    <label class="admin-label">Standard Price (₹)</label>
                                    <input type="number" step="0.01" name="price" id="smartProdPrice" class="admin-input">
                                </div>

                                <div class="admin-form-group">
                                    <label class="admin-label">Sale / Offer Price (₹)</label>
                                    <input type="number" step="0.01" name="sale_price" id="smartProdSalePrice" class="admin-input">
                                </div>

                                <div class="admin-form-group">
                                    <label class="admin-label">Category *</label>
                                    <select name="category_id" id="smartProdCategory" class="admin-select" required>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Short Description -->
                            <div class="admin-form-group">
                                <label class="admin-label">Concise Summary / Bullet Feature</label>
                                <textarea name="short_description" id="smartProdShortDesc" class="admin-textarea" rows="2"></textarea>
                            </div>

                            <!-- Dual-Mode Full Product Description (Original Text & HTML Source) -->
                            <div class="admin-form-group" style="margin-bottom: 20px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 8px;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <label class="admin-label" style="margin: 0; font-weight: 700; color: #141414; font-size: 0.95rem;">
                                            Full Product Description *
                                        </label>
                                        <!-- Mode Switch Tabs -->
                                        <div style="display: inline-flex; border: 1.5px solid #D4AF37; border-radius: 5px; overflow: hidden; background: #FFF;">
                                            <button type="button" id="smartDescTabOriginal" onclick="switchSmartDescMode('original')" 
                                                style="padding: 5px 14px; font-size: 12px; border: none; cursor: pointer; background: #D4AF37; color: #141414; font-weight: 700; transition: all 0.2s; display: inline-flex; align-items: center; gap: 5px;">
                                                📝 Original Text
                                            </button>
                                            <button type="button" id="smartDescTabHtml" onclick="switchSmartDescMode('html')" 
                                                style="padding: 5px 14px; font-size: 12px; border: none; cursor: pointer; background: #FAF7F2; color: #78716C; font-weight: 600; border-left: 1px solid #D4AF37; transition: all 0.2s; display: inline-flex; align-items: center; gap: 5px;">
                                                &lt;&gt; HTML Source
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Voice Dictate & Real-Time Sync Indicator -->
                                    <div style="display: flex; align-items: center; gap: 6px;">
                                        <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#smartProdDescOriginal')" title="बोलकर हिन्दी में लिखें">
                                            🎤 बोलें (Hindi)
                                        </button>
                                        <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#smartProdDescOriginal', 'en')" title="Voice dictate in English">
                                            🎤 Voice (Eng)
                                        </button>
                                        <span id="smartDescSyncBadge" style="font-size: 11px; color: #166534; font-weight: 600; padding: 3px 8px; background: #DCFCE7; border: 1px solid #BBF7D0; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px;">
                                            ✓ Auto-generates HTML
                                        </span>
                                    </div>
                                </div>

                                <!-- View 1: Original Clean Text (Active by Default) -->
                                <div id="smartDescOriginalPane" style="display: block;">
                                    <textarea id="smartProdDescOriginal" class="admin-textarea" rows="8" 
                                        placeholder="यहाँ प्रोडक्ट का विवरण लिखें या पेस्ट करें (हिंदी या इंग्लिश)... पेस्ट करने पर HTML अपने आप तैयार हो जाएगा।"
                                        style="font-size: 13.5px; line-height: 1.65; color: #1C1917; background: #FFFFFF; border: 1.5px solid #D4AF37; box-shadow: inset 0 1px 3px rgba(0,0,0,0.04);"></textarea>
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 5px; font-size: 11px; color: #78716C;">
                                        <span>💡 <em>Original Text:</em> स्वच्छ टेक्स्ट दिखेगा। पैराग्राफ या टेक्स्ट टाइप / पेस्ट करें — HTML अपने आप बैकग्राउंड में बन जाता है।</span>
                                        <span id="smartDescWordCount" style="font-weight: 600;">0 words</span>
                                    </div>
                                </div>

                                <!-- View 2: Raw HTML Source (Hidden by default, shown on HTML tab click) -->
                                <div id="smartDescHtmlPane" style="display: none;">
                                    <textarea name="description" id="smartProdDesc" class="admin-textarea" rows="8" 
                                        style="font-family: 'Consolas', 'Monaco', 'Courier New', monospace; font-size: 12.5px; line-height: 1.5; color: #0F172A; background: #F8FAFC; border: 1.5px solid #94A3B8;"></textarea>
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 5px; font-size: 11px; color: #78716C;">
                                        <span>💻 <em>HTML Source:</em> स्टोर पर जाने वाला वास्तविक कोड। यहाँ बदलाव करने पर Original Text भी अपडेट होगा।</span>
                                        <button type="button" onclick="beautifySmartHtml()" style="background: none; border: none; color: #8A6D1C; cursor: pointer; text-decoration: underline; font-size: 11px; font-weight: 600;">
                                            ✨ Format HTML
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Care Guide & Delivery -->
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 14px;">
                                <div class="admin-form-group">
                                    <label class="admin-label">Sacred Cleansing & Care Guide</label>
                                    <textarea name="care_guide" id="smartProdCare" class="admin-textarea" rows="3"></textarea>
                                </div>

                                <div class="admin-form-group">
                                    <label class="admin-label">Insured Delivery & Verification Details</label>
                                    <textarea name="delivery_returns" id="smartProdDelivery" class="admin-textarea" rows="3"></textarea>
                                </div>
                            </div>

                            <!-- Dynamic Specifications Table -->
                            <div style="border-top: 1px solid #FAF7F2; padding-top: 16px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                                    <label class="admin-label" style="margin: 0;">Laboratory & Material Specifications Table</label>
                                    <button type="button" class="btn-admin-white" style="font-size: 11px; padding: 3px 8px;" onclick="addSmartSpecRow()">+ Add Spec Row</button>
                                </div>

                                <div id="smartSpecsContainer" style="display: flex; flex-direction: column; gap: 8px;">
                                    <!-- Populated dynamically via AI analysis -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Sidebar: Product Image & Optional Linked Article -->
                    <div>
                        <!-- Primary Image Card -->
                        <div class="admin-card" style="margin-bottom: 24px;">
                            <h4 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.3rem; margin: 0 0 12px 0;">
                                Extracted Product Photograph
                            </h4>
                            <div style="width: 100%; height: 210px; border-radius: 6px; overflow: hidden; background: #FAF7F2; border: 1.5px solid #EAE0CE; margin-bottom: 12px; display: flex; align-items: center; justify-content: center;">
                                <img id="smartPreviewImg" src="{{ asset('images/products/scorpio-bracelet-card.png') }}" alt="Product Photo" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <input type="hidden" name="image_path" id="smartImagePathInput" value="images/products/scorpio-bracelet-card.png">

                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                <button type="button" class="btn-admin-gold" style="font-size: 12px; padding: 7px 12px; justify-content: center;" onclick="openMediaPicker('#smartImagePathInput', '#smartPreviewImg')">
                                    🖼 Pick Different Image from Media Library
                                </button>
                            </div>
                        </div>

                        <!-- Optional Linked Editorial Article Generator Card -->
                        <div class="admin-card" style="margin-bottom: 24px; border: 1.5px solid #D4AF37; background: #FFFDF9;">
                            <div style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px;">
                                <input type="checkbox" name="generate_article" id="chkGenerateArticle" value="1" checked onchange="toggleArticleDraftPreview(this)" style="margin-top: 3px; cursor: pointer;">
                                <div>
                                    <label for="chkGenerateArticle" style="font-weight: 700; font-size: 13px; color: #141414; cursor: pointer;">
                                        📰 Also Publish Linked Journal Article
                                    </label>
                                    <div style="font-size: 11px; color: #78716C;">
                                        AI will simultaneously create and publish an editorial story in the Journal with this piece attached at the bottom!
                                    </div>
                                </div>
                            </div>

                            <div id="smartArticleDraftWrap" style="border-top: 1px dashed #D4AF37; padding-top: 12px;">
                                <div class="admin-form-group">
                                    <label class="admin-label" style="font-size: 11px;">Article Title</label>
                                    <input type="text" name="article_title" id="smartArticleTitle" class="admin-input" style="font-size: 12px;">
                                </div>

                                <div class="admin-form-group">
                                    <label class="admin-label" style="font-size: 11px;">Article Subtitle</label>
                                    <input type="text" name="article_subtitle" id="smartArticleSub" class="admin-input" style="font-size: 12px;">
                                </div>

                                <div class="admin-form-group">
                                    <label class="admin-label" style="font-size: 11px;">Type Badge</label>
                                    <input type="text" name="article_type_badge" id="smartArticleBadge" class="admin-input" value="GEMSTONE GUIDE" style="font-size: 12px;">
                                </div>

                                <div class="admin-form-group" style="margin-bottom: 0;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                        <label class="admin-label" style="font-size: 11px; margin: 0;">Draft Content</label>
                                        <div style="display: flex; align-items: center; gap: 6px;">
                                            <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#smartArticleContentOriginal')" style="font-size: 10px; padding: 2px 6px;">🎤 बोलें</button>
                                            <div style="display: inline-flex; border: 1px solid #D4AF37; border-radius: 3px; overflow: hidden; background: #FFF;">
                                                <button type="button" id="smartArtTabOriginal" onclick="switchSmartArtMode('original')" style="padding: 2px 8px; font-size: 10px; border: none; cursor: pointer; background: #D4AF37; color: #141414; font-weight: 700;">📝 Original</button>
                                                <button type="button" id="smartArtTabHtml" onclick="switchSmartArtMode('html')" style="padding: 2px 8px; font-size: 10px; border: none; cursor: pointer; background: #FAF7F2; color: #78716C; font-weight: 600; border-left: 1px solid #D4AF37;">&lt;&gt; HTML</button>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="smartArtOriginalPane" style="display: block;">
                                        <textarea id="smartArticleContentOriginal" class="admin-textarea" rows="4" style="font-size: 12px; line-height: 1.5;" placeholder="यहाँ आर्टिकल का टेक्स्ट लिखें या पेस्ट करें..."></textarea>
                                    </div>
                                    <div id="smartArtHtmlPane" style="display: none;">
                                        <textarea name="article_content" id="smartArticleContent" class="admin-textarea" rows="4" style="font-size: 12px; font-family: monospace;"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="admin-card">
                            <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 14px; font-size: 1rem; font-weight: 700;">
                                🚀 Publish Product to Store
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- TAB 2: BULK CSV SPREADSHEET IMPORT -->
    <div id="csvImportSection" style="display: none;">
        <div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 30px;">
            <div class="admin-card">
                <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.4rem; margin-bottom: 16px;">Upload CSV Catalogue Spreadsheet</h3>

                <form action="{{ route('admin.products.import.process') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="admin-form-group">
                        <label class="admin-label">Choose .CSV File *</label>
                        <input type="file" name="csv_file" class="admin-input" accept=".csv,text/csv" required>
                        <p style="font-size: 0.78rem; color: #78716C; margin-top: 6px;">Supported format: UTF-8 CSV with comma separation.</p>
                    </div>

                    <button type="submit" class="btn-admin-gold" style="padding: 12px 24px;">
                        Validate & Import Products →
                    </button>
                </form>
            </div>

            <div class="admin-card">
                <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.4rem; margin-bottom: 12px;">Expected CSV Headers</h3>
                <p style="font-size: 0.85rem; color: #555; margin-bottom: 16px;">
                    Your CSV file must include these column headers in the first row:
                </p>

                <div style="background-color: #FAF6EF; border: 1px solid var(--admin-border-card); padding: 14px; border-radius: 4px; font-family: monospace; font-size: 0.78rem; line-height: 1.6; color: #1C1917;">
                    name,sku,subtitle,price_type,price,category,stock,short_description<br>
                    "Amethyst Bead Bracelet","DG-GEM-AM-02","Natural Amethyst","fixed",3450,"Natural Gemstones",10,"Natural calming crystal"<br>
                    "Scorpio Smoky Bracelet","DG-ZOD-SCORP-03","Grounding Resilience","on_request",,"Zodiac Bracelets",8,"Smoky quartz beads"
                </div>

                <div style="margin-top: 16px; font-size: 0.82rem; color: #78716C;">
                    ✦ <strong>Price on request:</strong> set <code>price_type</code> to <code>on_request</code> and leave <code>price</code> blank.<br>
                    ✦ Existing SKUs will be updated; new SKUs will create new pieces.
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchImportTab(tab) {
            const aiSec = document.getElementById('aiImportSection');
            const csvSec = document.getElementById('csvImportSection');
            const btnAi = document.getElementById('tabBtnAi');
            const btnCsv = document.getElementById('tabBtnCsv');

            if (tab === 'ai') {
                aiSec.style.display = 'block';
                csvSec.style.display = 'none';
                btnAi.style.background = '#141414';
                btnAi.style.color = '#D4AF37';
                btnCsv.style.background = '#FAF7F2';
                btnCsv.style.color = '#333';
            } else {
                aiSec.style.display = 'none';
                csvSec.style.display = 'block';
                btnCsv.style.background = '#141414';
                btnCsv.style.color = '#D4AF37';
                btnAi.style.background = '#FAF7F2';
                btnAi.style.color = '#333';
            }
        }

        let selectedFlyerFile = null;

        function handleFlyerSelect(input) {
            if (input.files && input.files[0]) {
                selectedFlyerFile = input.files[0];
                updateFlyerInfo(selectedFlyerFile.name, selectedFlyerFile.size);
            }
        }

        function handleFlyerDrop(e) {
            e.preventDefault();
            e.stopPropagation();
            if (e.dataTransfer.files && e.dataTransfer.files[0]) {
                selectedFlyerFile = e.dataTransfer.files[0];
                const input = document.getElementById('flyerFileInput');
                const dt = new DataTransfer();
                dt.items.add(selectedFlyerFile);
                input.files = dt.files;
                updateFlyerInfo(selectedFlyerFile.name, selectedFlyerFile.size);
            }
        }

        function updateFlyerInfo(name, size) {
            const info = document.getElementById('flyerSelectedInfo');
            info.innerHTML = `
                <div style="display: flex; align-items: center; justify-content: center; gap: 8px; color: #16A34A; font-weight: 700;">
                    <span>✓ Ready for Analysis:</span>
                    <span>${name} (${(size / 1024).toFixed(1)} KB)</span>
                </div>
                <div style="font-size: 11px; color: #78716C; margin-top: 4px;">Click 'Analyze with AI Vision Engine' button below</div>
            `;
        }

        function runAiAnalysis() {
            const fileInput = document.getElementById('flyerFileInput');
            const textInput = document.getElementById('documentTextInput');
            
            const formData = new FormData();
            if (fileInput.files && fileInput.files[0]) {
                formData.append('flyer_image', fileInput.files[0]);
            }
            if (textInput.value) {
                formData.append('document_text', textInput.value);
            }
            formData.append('_token', '{{ csrf_token() }}');

            const stateDiv = document.getElementById('aiAnalyzingState');
            const progressText = document.getElementById('aiProgressText');
            const btn = document.getElementById('btnRunAiAnalysis');

            stateDiv.style.display = 'block';
            btn.disabled = true;
            btn.style.opacity = '0.5';

            const steps = [
                'Scanning visual features & brochure artwork...',
                'Detecting crystalline structure, gemstone type & origin...',
                'Extracting price points, bead measurements & lab seals...',
                'Writing mindful Vedic significance & care guides...',
                'Drafting accompanying editorial Journal article...'
            ];

            let stepIdx = 0;
            const timer = setInterval(() => {
                stepIdx = (stepIdx + 1) % steps.length;
                progressText.textContent = steps[stepIdx];
            }, 700);

            fetch('{{ route("admin.products.smart.analyze") }}', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                clearInterval(timer);
                stateDiv.style.display = 'none';
                btn.disabled = false;
                btn.style.opacity = '1';

                if (data.success && data.product) {
                    populateAutoFilledForm(data);
                } else {
                    alert('Analysis failed: ' + (data.message || 'Could not parse document.'));
                }
            })
            .catch(err => {
                clearInterval(timer);
                stateDiv.style.display = 'none';
                btn.disabled = false;
                btn.style.opacity = '1';
                console.error(err);
                alert('Analysis error. Please try again.');
            });
        }

        function populateAutoFilledForm(data) {
            const formCard = document.getElementById('autoFilledFormCard');
            formCard.style.display = 'block';
            formCard.scrollIntoView({ behavior: 'smooth' });

            const prod = data.product;
            document.getElementById('smartProdHindi').value = prod.name_hindi || '';
            document.getElementById('smartProdEng').value = prod.name || '';
            document.getElementById('smartProdSub').value = prod.subtitle || '';
            document.getElementById('smartProdSku').value = prod.sku || '';
            document.getElementById('smartProdPrice').value = prod.price || '';
            document.getElementById('smartProdSalePrice').value = prod.sale_price || '';
            document.getElementById('smartProdCategory').value = prod.category_id || 1;
            document.getElementById('smartProdShortDesc').value = prod.short_description || '';
            
            // Full Description: populate HTML and show Clean Original Text by default
            const rawDesc = prod.description || '';
            document.getElementById('smartProdDesc').value = rawDesc;
            const origDescEl = document.getElementById('smartProdDescOriginal');
            if (origDescEl) {
                origDescEl.value = convertHtmlToCleanText(rawDesc);
                updateDescWordCount(origDescEl.value);
            }
            switchSmartDescMode('original');

            document.getElementById('smartProdCare').value = prod.care_guide || '';
            document.getElementById('smartProdDelivery').value = prod.delivery_returns || '';

            // Image
            if (data.image_path) {
                document.getElementById('smartImagePathInput').value = data.image_path;
            }
            if (data.image_url) {
                document.getElementById('smartPreviewImg').src = data.image_url;
            }

            // Specs
            const specCont = document.getElementById('smartSpecsContainer');
            specCont.innerHTML = '';
            if (prod.specifications) {
                Object.entries(prod.specifications).forEach(([k, v]) => {
                    addSmartSpecRow(k, v);
                });
            }

            // Article
            if (data.article) {
                document.getElementById('smartArticleTitle').value = data.article.title || '';
                document.getElementById('smartArticleSub').value = data.article.subtitle || '';
                document.getElementById('smartArticleBadge').value = data.article.type_badge || 'GUIDE';
                const rawArt = data.article.content || '';
                document.getElementById('smartArticleContent').value = rawArt;
                const origArtEl = document.getElementById('smartArticleContentOriginal');
                if (origArtEl) {
                    origArtEl.value = convertHtmlToCleanText(rawArt);
                }
                switchSmartArtMode('original');
            }
        }

        // Clean Text & HTML Bidirectional Conversion Utilities
        function convertHtmlToCleanText(html) {
            if (!html) return '';
            let clean = html.replace(/<br\s*[\/]?>/gi, '\n');
            clean = clean.replace(/<\/p>/gi, '\n\n');
            clean = clean.replace(/<[^>]+>/g, '');
            clean = clean.replace(/&nbsp;/g, ' ').replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/&quot;/g, '"');
            const paras = clean.split(/\n\s*\n/).map(p => p.trim()).filter(Boolean);
            return paras.join('\n\n');
        }

        function convertTextToHtml(text) {
            if (!text || !text.trim()) return '';
            const clean = text.trim();
            if (clean.startsWith('<div') || clean.startsWith('<p>')) return clean;
            const paras = clean.split(/\n\s*\n/).map(p => p.trim()).filter(Boolean);
            const body = paras.map(p => '  <p>' + p.replace(/\n/g, '<br>') + '</p>').join('\n');
            return '<div class="product-editorial-overview">\n' + body + '\n</div>';
        }

        function convertArticleTextToHtml(text) {
            if (!text || !text.trim()) return '';
            const clean = text.trim();
            if (clean.startsWith('<div') || clean.startsWith('<p>')) return clean;
            const paras = clean.split(/\n\s*\n/).map(p => p.trim()).filter(Boolean);
            return paras.map(p => '<p>' + p.replace(/\n/g, '<br>') + '</p>').join('\n');
        }

        function updateDescWordCount(text) {
            const el = document.getElementById('smartDescWordCount');
            if (!el) return;
            const words = text ? text.trim().split(/\s+/).filter(Boolean).length : 0;
            el.textContent = words + ' words';
        }

        function switchSmartDescMode(mode) {
            const origPane = document.getElementById('smartDescOriginalPane');
            const htmlPane = document.getElementById('smartDescHtmlPane');
            const tabOrig = document.getElementById('smartDescTabOriginal');
            const tabHtml = document.getElementById('smartDescTabHtml');
            const origInput = document.getElementById('smartProdDescOriginal');
            const htmlInput = document.getElementById('smartProdDesc');

            if (!origPane || !htmlPane) return;

            if (mode === 'original') {
                if (htmlInput && htmlInput.value.trim()) {
                    origInput.value = convertHtmlToCleanText(htmlInput.value);
                }
                updateDescWordCount(origInput.value);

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

        function syncSmartDescOriginalToHtml() {
            const origInput = document.getElementById('smartProdDescOriginal');
            const htmlInput = document.getElementById('smartProdDesc');
            const badge = document.getElementById('smartDescSyncBadge');

            if (!origInput || !htmlInput) return;
            htmlInput.value = convertTextToHtml(origInput.value);
            updateDescWordCount(origInput.value);

            if (badge) {
                badge.innerHTML = '⚡ HTML Generated';
                badge.style.background = '#FEF08A';
                badge.style.color = '#854D0E';
                badge.style.borderColor = '#FDE047';
                clearTimeout(window._syncBadgeTimer);
                window._syncBadgeTimer = setTimeout(() => {
                    badge.innerHTML = '✓ Auto-generates HTML';
                    badge.style.background = '#DCFCE7';
                    badge.style.color = '#166534';
                    badge.style.borderColor = '#BBF7D0';
                }, 1200);
            }
        }

        function syncSmartDescHtmlToOriginal() {
            const origInput = document.getElementById('smartProdDescOriginal');
            const htmlInput = document.getElementById('smartProdDesc');
            if (!origInput || !htmlInput) return;
            origInput.value = convertHtmlToCleanText(htmlInput.value);
            updateDescWordCount(origInput.value);
        }

        function beautifySmartHtml() {
            const htmlInput = document.getElementById('smartProdDesc');
            if (!htmlInput || !htmlInput.value.trim()) return;
            const clean = convertHtmlToCleanText(htmlInput.value);
            htmlInput.value = convertTextToHtml(clean);
            syncSmartDescHtmlToOriginal();
        }

        function switchSmartArtMode(mode) {
            const origPane = document.getElementById('smartArtOriginalPane');
            const htmlPane = document.getElementById('smartArtHtmlPane');
            const tabOrig = document.getElementById('smartArtTabOriginal');
            const tabHtml = document.getElementById('smartArtTabHtml');
            const origInput = document.getElementById('smartArticleContentOriginal');
            const htmlInput = document.getElementById('smartArticleContent');

            if (!origPane || !htmlPane) return;

            if (mode === 'original') {
                if (htmlInput && htmlInput.value.trim()) {
                    origInput.value = convertHtmlToCleanText(htmlInput.value);
                }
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
                    htmlInput.value = convertArticleTextToHtml(origInput.value);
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

        function syncSmartArtOriginalToHtml() {
            const origInput = document.getElementById('smartArticleContentOriginal');
            const htmlInput = document.getElementById('smartArticleContent');
            if (!origInput || !htmlInput) return;
            htmlInput.value = convertArticleTextToHtml(origInput.value);
        }

        function syncSmartArtHtmlToOriginal() {
            const origInput = document.getElementById('smartArticleContentOriginal');
            const htmlInput = document.getElementById('smartArticleContent');
            if (!origInput || !htmlInput) return;
            origInput.value = convertHtmlToCleanText(htmlInput.value);
        }

        function addSmartSpecRow(key = '', val = '') {
            const container = document.getElementById('smartSpecsContainer');
            const row = document.createElement('div');
            row.style.display = 'grid';
            row.style.gridTemplateColumns = '1fr 1.5fr 36px';
            row.style.gap = '8px';
            row.style.alignItems = 'center';
            row.innerHTML = `
                <input type="text" name="spec_keys[]" value="${key}" placeholder="Attribute (e.g. Origin)" class="admin-input" style="font-size: 12px; padding: 6px 10px;">
                <input type="text" name="spec_values[]" value="${val}" placeholder="Value (e.g. African Natural)" class="admin-input" style="font-size: 12px; padding: 6px 10px;">
                <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; color: #DC2626; cursor: pointer; font-size: 16px;">✕</button>
            `;
            container.appendChild(row);
        }

        function toggleArticleDraftPreview(chk) {
            const wrap = document.getElementById('smartArticleDraftWrap');
            wrap.style.display = chk.checked ? 'block' : 'none';
        }

        document.addEventListener('DOMContentLoaded', function() {
            const origDesc = document.getElementById('smartProdDescOriginal');
            const htmlDesc = document.getElementById('smartProdDesc');
            if (origDesc) {
                ['input', 'paste', 'change', 'keyup'].forEach(evt => {
                    origDesc.addEventListener(evt, () => setTimeout(syncSmartDescOriginalToHtml, 15));
                });
            }
            if (htmlDesc) {
                ['input', 'change', 'keyup'].forEach(evt => {
                    htmlDesc.addEventListener(evt, () => syncSmartDescHtmlToOriginal());
                });
            }

            const origArt = document.getElementById('smartArticleContentOriginal');
            const htmlArt = document.getElementById('smartArticleContent');
            if (origArt) {
                ['input', 'paste', 'change', 'keyup'].forEach(evt => {
                    origArt.addEventListener(evt, () => setTimeout(syncSmartArtOriginalToHtml, 15));
                });
            }
            if (htmlArt) {
                ['input', 'change', 'keyup'].forEach(evt => {
                    htmlArt.addEventListener(evt, () => syncSmartArtHtmlToOriginal());
                });
            }

            // Sync on form submit
            const smartForm = document.querySelector('#autoFilledFormCard form');
            if (smartForm) {
                smartForm.addEventListener('submit', function() {
                    if (origDesc && origDesc.value.trim() && (!htmlDesc.value || !htmlDesc.value.trim())) {
                        htmlDesc.value = convertTextToHtml(origDesc.value);
                    }
                    if (origArt && origArt.value.trim() && (!htmlArt.value || !htmlArt.value.trim())) {
                        htmlArt.value = convertArticleTextToHtml(origArt.value);
                    }
                });
            }
        });
    </script>

@endsection
