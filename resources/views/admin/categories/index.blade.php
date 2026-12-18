@extends('layouts.admin')

@section('title', 'Category Management — DIVINGEMS Admin')
@section('breadcrumb', 'Catalogue / Categories')

@section('content')

    <!-- Top Header Row -->
    <div class="admin-header-row" style="margin-bottom: 24px;">
        <div>
            <h1 class="admin-page-title">Category Management (कैटेगरी मैनेजमेंट)</h1>
            <p class="admin-page-sub">Manage product categories, toggle Visibility (Active/Hidden), customize category photos, and view linked products.</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('admin.categories.index', ['status' => 'all']) }}" class="btn-admin-white" style="font-size: 12px;">Show All</a>
            <a href="{{ route('admin.categories.index', ['status' => 'hidden']) }}" class="btn-admin-white" style="font-size: 12px;">Hidden Only</a>
            <a href="{{ route('admin.categories.index') }}" class="btn-admin-white" style="font-size: 12px;">↻ Refresh</a>
        </div>
    </div>

    <!-- 4 Stats Cards matching Screenshot 9 -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; margin-bottom: 28px;">
        <div class="admin-card" style="padding: 18px 20px;">
            <div style="font-size: 12px; font-weight: 600; color: #7A7670; text-transform: uppercase; margin-bottom: 6px;">Total Categories</div>
            <div style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 2.2rem; font-weight: 700; color: #141414;">{{ $totalCategories }}</div>
        </div>

        <div class="admin-card" style="padding: 18px 20px; border-left: 3px solid #2E7D32;">
            <div style="font-size: 12px; font-weight: 600; color: #2E7D32; text-transform: uppercase; margin-bottom: 6px;">Visible (Showcase)</div>
            <div style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 2.2rem; font-weight: 700; color: #2E7D32;">{{ $visibleCategories }}</div>
        </div>

        <div class="admin-card" style="padding: 18px 20px; border-left: 3px solid #D32F2F;">
            <div style="font-size: 12px; font-weight: 600; color: #D32F2F; text-transform: uppercase; margin-bottom: 6px;">Hidden (Inactive)</div>
            <div style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 2.2rem; font-weight: 700; color: #D32F2F;">{{ $hiddenCategories }}</div>
        </div>

        <div class="admin-card" style="padding: 18px 20px; border-left: 3px solid #A67C37;">
            <div style="font-size: 12px; font-weight: 600; color: #A67C37; text-transform: uppercase; margin-bottom: 6px;">Total Active Products</div>
            <div style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 2.2rem; font-weight: 700; color: #141414;">{{ $totalActiveProducts }}</div>
        </div>
    </div>

    <!-- Add New Category Card matching Screenshot 9 -->
    <div class="admin-card" style="margin-bottom: 32px; background: #FFFFFF; border: 1.5px solid #EAE0CE;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; border-bottom: 1px solid #FAF7F2; padding-bottom: 12px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 18px; color: #A67C37;">+</span>
                <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.5rem; font-weight: 700; color: #141414; margin: 0;">
                    Add New Category
                </h2>
            </div>
            <!-- Quick Voice Dictation Language Switcher -->
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 11px; color: #7A7670;">Voice Dictation:</span>
                <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#catHindiNameInput', 'hi')" title="Speak category in Hindi">
                    🎤 हिन्दी में बोलें
                </button>
            </div>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div style="display: grid; grid-template-columns: 220px 1fr 1fr; gap: 24px; align-items: start;">
                
                <!-- Category Photo Uploader & Gallery Picker -->
                <div>
                    <label class="admin-label" style="margin-bottom: 8px;">Category Photo</label>
                    <div style="border: 2px dashed #D8CFC4; border-radius: 6px; padding: 14px; text-align: center; background: #FAF7F2; position: relative;">
                        <img id="catPreviewImg" src="{{ asset('images/categories/natural-gemstones.png') }}" alt="Preview" 
                             style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; margin: 0 auto 10px auto; display: block; border: 2px solid #D4AF37;">
                        
                        <input type="hidden" name="image_path" id="catImagePathInput" value="images/categories/natural-gemstones.png">
                        
                        <div style="display: flex; flex-direction: column; gap: 6px;">
                            <label class="btn-admin-white" style="cursor: pointer; padding: 5px 10px; font-size: 11px; text-align: center;">
                                <span>Browse Local File</span>
                                <input type="file" name="image" accept="image/*" style="display: none;" onchange="previewCategoryFile(this)">
                            </label>
                            
                            <button type="button" class="btn-admin-gold" style="padding: 5px 10px; font-size: 11px; justify-content: center;" onclick="openMediaPicker('#catImagePathInput', '#catPreviewImg')">
                                🖼 Select from Gallery
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Center: Names (Hindi & English) & Slug -->
                <div>
                    <!-- Category Name in Hindi with Voice Dictate & Transliterate -->
                    <div class="admin-form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <label class="admin-label" style="margin: 0;">Category Name (Hindi)</label>
                            <div style="display: flex; gap: 6px;">
                                <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#catHindiNameInput', 'hi')">
                                    🎤 Bol kar Likhen
                                </button>
                                <button type="button" class="transliterate-btn" onclick="transformHindiToEnglish('#catHindiNameInput', '#catEngNameInput', '#catSlugInput')">
                                    🔄 Hindi → English & Slug
                                </button>
                            </div>
                        </div>
                        <input type="text" name="name_hindi" id="catHindiNameInput" class="admin-input" 
                               placeholder="e.g. प्राकृतिक रत्न या रुद्राक्ष माला">
                    </div>

                    <!-- Category Name in English -->
                    <div class="admin-form-group">
                        <label class="admin-label">Category Name (English) *</label>
                        <input type="text" name="name" id="catEngNameInput" class="admin-input" 
                               placeholder="e.g. Natural Gemstones or Rudraksha Mala" required>
                    </div>

                    <!-- Slug (URL Identifier) -->
                    <div class="admin-form-group">
                        <label class="admin-label">Slug (URL Identifier) *</label>
                        <input type="text" name="slug" id="catSlugInput" class="admin-input" 
                               placeholder="e.g. natural-gemstones">
                    </div>
                </div>

                <!-- Right: Icon, Description & Save -->
                <div>
                    <!-- Default Vector Icon -->
                    <div class="admin-form-group">
                        <label class="admin-label">Default Vector Icon</label>
                        <select name="icon" class="admin-select">
                            <option value="sparkles">✨ Sparkles / Divine Light</option>
                            <option value="gem">💎 Gemstone / Crystal</option>
                            <option value="circle-dot">⭕ Sacred Mala / Circle</option>
                            <option value="sun">☀️ Surya / Sun Energy</option>
                            <option value="moon">🌙 Chandra / Lunar Ritual</option>
                            <option value="shield">🛡️ Protective Kavach / Yantra</option>
                            <option value="crown">👑 Royal Gold & Silver</option>
                        </select>
                    </div>

                    <!-- Category Showcase Video -->
                    <div class="admin-form-group">
                        <label class="admin-label">Showcase Video (YouTube / Vimeo / MP4)</label>
                        <input type="text" name="video_url" class="admin-input" placeholder="e.g. https://www.youtube.com/watch?v=...">
                    </div>

                    <!-- Category Slider Photos (2-3+ photos) -->
                    <div class="admin-form-group">
                        <label class="admin-label">Slider Photos (Upload 2-3+ Photos)</label>
                        <input type="file" name="category_gallery[]" multiple accept="image/*" class="admin-input" style="padding: 6px;">
                    </div>

                    <!-- Description / Included Products -->
                    <div class="admin-form-group">
                        <label class="admin-label">Description / Included Products</label>
                        <textarea name="description" class="admin-textarea" rows="2" 
                                  placeholder="e.g. Ruby, Emerald, Blue Sapphire, Yellow Sapphire & Hessonite"></textarea>
                    </div>

                    <!-- Visible on Homepage Showcase Checkbox -->
                    <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px; cursor: pointer;">
                        <input type="checkbox" name="is_featured_home" value="1" checked>
                        <span style="font-size: 13px; font-weight: 600; color: #141414;">Visible on Homepage Showcase by Default</span>
                    </label>

                    <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 11px 18px; font-size: 13px; letter-spacing: 1px;">
                        + Save New Category
                    </button>
                </div>

            </div>
        </form>
    </div>

    <!-- All Categories & Status Grid Cards matching Screenshot 9 -->
    <div style="margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.6rem; font-weight: 700; color: #141414; margin: 0;">
                All Categories & Status ({{ $categories->count() }})
            </h2>
            <div style="font-size: 12px; color: #7A7670;">Click the Visibility toggle on any category to show or hide it instantly.</div>
        </div>
        <div>
            <input type="text" placeholder="Filter categories..." oninput="filterCategoryCards(this.value)" 
                   style="padding: 7px 14px; border: 1px solid #D8CFC4; border-radius: 4px; font-size: 13px; background: #FFF;">
        </div>
    </div>

    <div id="categoryCardsGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(360px, 1fr)); gap: 18px; margin-bottom: 40px;">
        @foreach($categories as $cat)
            <div class="category-admin-card admin-card" data-title="{{ strtolower($cat->name . ' ' . $cat->name_hindi) }}" style="padding: 20px; border: 1px solid #EAE0CE; position: relative;">
                
                <div style="display: flex; gap: 16px; align-items: start;">
                    <!-- Circular Thumbnail -->
                    <div style="width: 68px; height: 68px; border-radius: 50%; overflow: hidden; border: 2px solid #D4AF37; flex-shrink: 0; background: #FAF7F2; display: flex; align-items: center; justify-content: center;">
                        @php
                            $catImgSrc = ($cat->image && file_exists(public_path($cat->image)))
                                ? $cat->image
                                : (($cat->gallery_images && !empty($cat->gallery_images[0]) && file_exists(public_path($cat->gallery_images[0])))
                                    ? $cat->gallery_images[0]
                                    : 'images/categories/natural-gemstones.png');
                        @endphp
                        <img id="catThumb_{{ $cat->id }}" src="{{ asset($catImgSrc) }}" 
                             alt="{{ $cat->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>

                    <!-- Category Info -->
                    <div style="flex: 1; overflow: hidden;">
                        <div style="display: flex; justify-content: space-between; align-items: start; gap: 8px;">
                            <div>
                                <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; margin: 0;">
                                    @if($cat->name_hindi)
                                        {{ $cat->name_hindi }}
                                        <span style="font-size: 0.85rem; font-family: 'Plus Jakarta Sans', sans-serif; color: #6B655C; font-weight: 500; display: block;">
                                            ({{ $cat->name }})
                                        </span>
                                    @else
                                        {{ $cat->name }}
                                    @endif
                                </h3>
                            </div>

                            <!-- Visibility Toggle Pill -->
                            <form action="{{ route('admin.categories.toggle', $cat->id) }}" method="POST">
                                @csrf
                                <button type="submit" style="padding: 4px 10px; font-size: 11px; font-weight: 700; border-radius: 14px; border: none; cursor: pointer; {{ $cat->is_active ? 'background: #E8F5E9; color: #2E7D32;' : 'background: #FFEBEE; color: #C62828;' }}">
                                    {{ $cat->is_active ? '● Visible' : '○ Hidden' }}
                                </button>
                            </form>
                        </div>

                        <!-- Product Count Badge -->
                        <div style="margin: 6px 0 12px 0;">
                            <span style="background: #FAF7F2; border: 1px solid #EAE0CE; padding: 2px 8px; border-radius: 12px; font-size: 11px; color: #141414; font-weight: 600;">
                                🛍 {{ $cat->products_count }} Products Available
                            </span>
                            <a href="{{ route('admin.products.index', ['category' => $cat->id]) }}" style="font-size: 11px; color: #A67C37; margin-left: 6px; text-decoration: underline;">
                                View List ▾
                            </a>
                        </div>

                        <!-- Quick Action Buttons -->
                        <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center; border-top: 1px solid #FAF7F2; padding-top: 10px;">
                            <button type="button" class="btn-admin-white" style="padding: 4px 10px; font-size: 11px;" 
                                    onclick="openMediaPicker('#catPhotoInput_{{ $cat->id }}', '#catThumb_{{ $cat->id }}')">
                                🖼 Select from Gallery
                            </button>

                            <!-- Hidden input for instant photo update -->
                            <form action="{{ route('admin.categories.update', $cat->id) }}" method="POST" id="catPhotoForm_{{ $cat->id }}" style="display: none;">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="name" value="{{ $cat->name }}">
                                <input type="hidden" name="name_hindi" value="{{ $cat->name_hindi }}">
                                <input type="hidden" name="image_path" id="catPhotoInput_{{ $cat->id }}" value="{{ $cat->image }}" onchange="document.getElementById('catPhotoForm_{{ $cat->id }}').submit()">
                            </form>

                            <button type="button" class="btn-admin-white" style="padding: 4px 10px; font-size: 11px;" 
                                    onclick="openEditCategoryModal({{ $cat->id }}, '{{ addslashes($cat->name) }}', '{{ addslashes($cat->name_hindi ?? '') }}', '{{ $cat->slug }}', '{{ addslashes($cat->description ?? '') }}', '{{ $cat->image }}', '{{ addslashes($cat->video_url ?? '') }}', '{{ addslashes($cat->mobile_image_path ?? '') }}')">
                                ✏ Edit / Mobile Img
                            </button>

                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete category {{ $cat->name }}?');" style="margin-left: auto;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: #C62828; cursor: pointer; font-size: 13px;" title="Delete Category">
                                    🗑
                                </button>
                            </form>
                        </div>

                    </div>
                </div>

            </div>
        @endforeach
    </div>

    <!-- Edit Category Modal -->
    <div id="editCategoryModal" class="admin-modal-backdrop">
        <div class="admin-modal-window" style="max-width: 620px;">
            <div class="admin-modal-header">
                <h3 class="admin-modal-title">Edit Category</h3>
                <button type="button" class="alert-close-btn" onclick="closeEditCategoryModal()">&times;</button>
            </div>
            <form id="editCategoryForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="admin-modal-body">
                    
                    <div class="admin-form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <label class="admin-label" style="margin: 0;">Category Name (Hindi)</label>
                            <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#editCatHindiInput', 'hi')">
                                🎤 Bolen
                            </button>
                        </div>
                        <input type="text" name="name_hindi" id="editCatHindiInput" class="admin-input">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Category Name (English) *</label>
                        <input type="text" name="name" id="editCatNameInput" class="admin-input" required>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Slug</label>
                        <input type="text" name="slug" id="editCatSlugInput" class="admin-input">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Showcase Video (YouTube / Vimeo / MP4)</label>
                        <input type="text" name="video_url" id="editCatVideoInput" class="admin-input" placeholder="e.g. https://www.youtube.com/watch?v=...">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Slider Photos (Add 2-3+ Gallery Photos)</label>
                        <input type="file" name="category_gallery[]" multiple accept="image/*" class="admin-input" style="padding: 6px;">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Category Photo</label>
                        <div style="display: flex; align-items: center; gap: 14px; background: #FAF7F2; border: 1px dashed #D8CFC4; padding: 10px 14px; border-radius: 6px;">
                            <img id="editCatPreviewImg" src="{{ asset('images/categories/natural-gemstones.png') }}" alt="Category Preview" style="width: 56px; height: 56px; border-radius: 50%; object-fit: cover; border: 2px solid #D4AF37;">
                            <div style="flex: 1; display: flex; flex-direction: column; gap: 6px;">
                                <input type="file" name="image" accept="image/*" class="admin-input" style="padding: 5px; font-size: 12px;" onchange="previewEditCategoryFile(this)">
                                <button type="button" class="btn-admin-white" style="padding: 4px 10px; font-size: 11px; align-self: flex-start;" onclick="openMediaPicker('#editCatImageInput', '#editCatPreviewImg')">
                                    🖼 Select from Gallery
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Mobile Version Image (Optional — for /mobile Explore Categories)</label>
                        <div style="display: flex; align-items: center; gap: 14px; background: #FFFDF9; border: 1px dashed #D4AF37; padding: 10px 14px; border-radius: 6px;">
                            <img id="editCatMobilePreviewImg" src="{{ asset('images/categories/natural-gemstones.png') }}" alt="Mobile Preview" style="width: 56px; height: 56px; border-radius: 50%; object-fit: cover; border: 2px solid #D4AF37;">
                            <div style="flex: 1; display: flex; flex-direction: column; gap: 6px;">
                                <input type="file" name="mobile_image" accept="image/*" class="admin-input" style="padding: 5px; font-size: 12px;" onchange="previewEditMobileCategoryFile(this)">
                                <button type="button" class="btn-admin-white" style="padding: 4px 10px; font-size: 11px; align-self: flex-start;" onclick="openMediaPicker('#editCatMobileImageInput', '#editCatMobilePreviewImg')">
                                    📱 Select Mobile Image from Gallery
                                </button>
                            </div>
                        </div>
                        <input type="hidden" name="mobile_image_path" id="editCatMobileImageInput">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Description</label>
                        <textarea name="description" id="editCatDescInput" class="admin-textarea" rows="3"></textarea>
                    </div>

                    <input type="hidden" name="image_path" id="editCatImageInput">

                    <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 11px;">
                        Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewCategoryFile(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('catPreviewImg').src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function filterCategoryCards(term) {
            const q = term.toLowerCase().trim();
            const cards = document.querySelectorAll('.category-admin-card');
            cards.forEach(card => {
                const title = card.dataset.title;
                card.style.display = (!q || title.includes(q)) ? 'block' : 'none';
            });
        }

        function previewEditCategoryFile(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('editCatPreviewImg').src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewEditMobileCategoryFile(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('editCatMobilePreviewImg').src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function openEditCategoryModal(id, name, nameHindi, slug, desc, image, videoUrl, mobileImage) {
            document.getElementById('editCategoryForm').action = '/admin/categories/' + id;
            document.getElementById('editCatNameInput').value = name;
            document.getElementById('editCatHindiInput').value = nameHindi;
            document.getElementById('editCatSlugInput').value = slug;
            document.getElementById('editCatDescInput').value = desc;
            document.getElementById('editCatImageInput').value = image;
            const prevImg = document.getElementById('editCatPreviewImg');
            if (prevImg) {
                prevImg.src = image ? ('/' + image.replace(/^\/+/, '')) : '{{ asset('images/categories/natural-gemstones.png') }}';
            }
            const mobInput = document.getElementById('editCatMobileImageInput');
            if (mobInput) mobInput.value = mobileImage || '';
            const mobPrevImg = document.getElementById('editCatMobilePreviewImg');
            if (mobPrevImg) {
                const resolvedMob = mobileImage || image;
                mobPrevImg.src = resolvedMob ? ('/' + resolvedMob.replace(/^\/+/, '')) : '{{ asset('images/categories/natural-gemstones.png') }}';
            }
            document.getElementById('editCatVideoInput').value = videoUrl || '';
            document.getElementById('editCategoryModal').style.display = 'flex';
        }

        function closeEditCategoryModal() {
            document.getElementById('editCategoryModal').style.display = 'none';
        }
    </script>

@endsection
