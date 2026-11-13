@extends('layouts.admin')

@section('title', 'Edit ' . $product->name . ' — DIVINGEMS Admin')
@section('breadcrumb', 'Catalogue / Edit Product')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Edit Product</h1>
            <p class="admin-page-sub">{{ $product->name }} (SKU: {{ $product->sku ?: 'N/A' }})</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="btn-admin-white">View on Store ↗</a>
            <a href="{{ route('admin.products.index') }}" class="btn-admin-white">← Back to Products</a>
        </div>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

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
                                <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#editProdHindiName', 'hi')">
                                    🎤 हिन्दी में बोलें
                                </button>
                                <button type="button" class="transliterate-btn" onclick="transformHindiToEnglish('#editProdHindiName', '#editProdEngName')">
                                    🔄 Hindi → English
                                </button>
                            </div>
                        </div>
                        <input type="text" name="name_hindi" id="editProdHindiName" class="admin-input" value="{{ $product->name_hindi }}" placeholder="e.g. प्राकृतिक रुद्राक्ष ब्रेसलेट">
                    </div>

                    <div class="admin-form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <label class="admin-label" style="margin: 0;">Product Name (English) *</label>
                            <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#editProdEngName', 'en')">
                                🎤 Voice
                            </button>
                        </div>
                        <input type="text" name="name" id="editProdEngName" class="admin-input" value="{{ $product->name }}" required>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Subtitle / Tagline</label>
                        <input type="text" name="subtitle" class="admin-input" value="{{ $product->subtitle }}">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">SKU</label>
                        <input type="text" name="sku" class="admin-input" value="{{ $product->sku }}">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Short Description</label>
                        <textarea name="short_description" class="admin-textarea" rows="2">{{ $product->short_description }}</textarea>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Expanded Description</label>
                        <textarea name="description" class="admin-textarea" rows="5">{{ $product->description }}</textarea>
                    </div>
                </div>

                <!-- Pricing & Stock -->
                <div class="admin-card">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px;">Pricing & Inventory</h3>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="admin-form-group">
                            <label class="admin-label">Pricing Type *</label>
                            <select name="price_type" class="admin-select">
                                <option value="on_request" {{ $product->price_type === 'on_request' ? 'selected' : '' }}>Price on request (Enquiries Only)</option>
                                <option value="fixed" {{ $product->price_type === 'fixed' ? 'selected' : '' }}>Fixed Price (Direct Checkout Allowed)</option>
                            </select>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-label">Price (INR ₹)</label>
                            <input type="number" step="0.01" name="price" value="{{ $product->price }}" class="admin-input">
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-label">Sale Price (Optional)</label>
                            <input type="number" step="0.01" name="sale_price" value="{{ $product->sale_price }}" class="admin-input">
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-label">Stock Quantity</label>
                            <input type="number" name="stock" value="{{ $product->stock }}" class="admin-input">
                        </div>
                    </div>
                </div>

                <!-- Care Guide & Delivery -->
                <div class="admin-card">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px;">Care & Delivery Details</h3>

                    <div class="admin-form-group">
                        <label class="admin-label">Care Guide Instructions</label>
                        <textarea name="care_guide" class="admin-textarea" rows="3">{{ $product->care_guide }}</textarea>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Delivery & Returns Information</label>
                        <textarea name="delivery_returns" class="admin-textarea" rows="3">{{ $product->delivery_returns }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar Column -->
            <div>
                <!-- Save Box -->
                <div class="admin-card">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 14px;">Publish Controls</h3>
                    <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; cursor: pointer;">
                        <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }}>
                        <span>Published & Visible in Store</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 20px; cursor: pointer;">
                        <input type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }}>
                        <span>Feature on Homepage</span>
                    </label>
                    <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 12px;">
                        Update Product
                    </button>
                </div>

                <!-- Current Primary Image -->
                <div class="admin-card">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 14px;">Main Photograph</h3>
                    <div style="text-align: center; margin-bottom: 12px;">
                        <img id="editProductCoverPreview" src="{{ $product->main_image_url }}" alt="{{ $product->name }}" style="width: 110px; height: 110px; object-fit: cover; border-radius: 6px; border: 1px solid #EAE0CE; margin: 0 auto; display: block; background-color: #F0EAE1;">
                    </div>
                    <input type="hidden" name="image_path" id="editProductImagePathInput" value="{{ $product->image_path }}">
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <button type="button" class="btn-admin-gold" style="justify-content: center; font-size: 12px; padding: 7px 12px;" onclick="openMediaPicker('#editProductImagePathInput', '#editProductCoverPreview')">
                            🖼 Select from Media Library
                        </button>
                        <input type="file" name="image" class="admin-input" accept="image/*" onchange="previewLocalImage(this)">
                    </div>
                    <p style="font-size: 0.78rem; color: #78716C; margin-top: 6px;">Choose from media library or upload a replacement photograph.</p>
                </div>

                <!-- Categories -->
                <div class="admin-card">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 14px;">Collections</h3>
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
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 14px;">Zodiac Associations</h3>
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

@endsection
