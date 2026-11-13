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

                    <div class="admin-form-group">
                        <label class="admin-label">Expanded Description</label>
                        <textarea name="description" class="admin-textarea" rows="5" placeholder="Detailed storytelling, symbolism, and artisan background."></textarea>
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
                    <input type="hidden" name="image_path" id="productImagePathInput" value="images/products/scorpio-bracelet.png">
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
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 14px;">Collections</h3>
                    <div style="display: flex; flex-direction: column; gap: 8px; max-height: 200px; overflow-y: auto;">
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
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 14px;">Zodiac Signs</h3>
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

@endsection
