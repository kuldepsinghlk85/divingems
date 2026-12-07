@extends('layouts.admin')

@section('title', 'होम पेज डिजाइनर — DIVINGEMS Admin')
@section('breadcrumb', 'होम पेज डिजाइनर (Homepage Designer)')

@section('content')

    <!-- Flash message -->
    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 4px solid #2E7D32; color: #1B5E20; padding: 14px 18px; border-radius: 4px; margin-bottom: 24px; font-weight: 500; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" style="background:none; border:none; cursor:pointer; font-size:18px; color:#1B5E20;">✕</button>
        </div>
    @endif

    <!-- Header Box with Quick Actions -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 32px; font-weight: 700; color: #141414; margin: 0 0 6px 0; display: flex; align-items: center; gap: 10px;">
                <span style="color: #D4AF37;">✦</span> होम पेज डिजाइनर
                <span style="font-size: 14px; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 600; background: rgba(212, 175, 55, 0.15); color: #8A6418; padding: 3px 10px; border-radius: 20px; border: 1px solid rgba(212, 175, 55, 0.4);">
                    VISUAL HOMEPAGE ARCHITECT
                </span>
            </h1>
            <p style="color: #666; font-size: 14px; margin: 0; max-width: 760px;">
                होमपेज के सभी मॉड्यूल्स (हीरो स्लाइडर, सर्कल कैटेगरी, 4-कॉलम ग्रिड, 3-कॉलम, मल्टी-रेशियो बेंटो ग्रिड, वीडियो रील्स स्ट्रिप) को अपनी मर्जी से विजिबल / इनविजिबल करें, क्रम बदलें या नई कैटेगरीज जोड़ें।
            </p>
        </div>

        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button onclick="openModal('addSectionModal')" class="btn-primary" style="background: #141414; color: #D4AF37; border: 1px solid #D4AF37; padding: 10px 18px; font-weight: 600; font-size: 13px; border-radius: 4px; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                नया सेक्शन जोड़ें (Add Section)
            </button>

            <button onclick="openModal('addCategoryModal')" class="btn-secondary" style="background: #A67C37; color: #FFF; border: none; padding: 10px 18px; font-weight: 600; font-size: 13px; border-radius: 4px; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
                नई कैटेगरी बनाएं (New Category)
            </button>

            <a href="{{ route('home') }}" target="_blank" style="background: #F4ECE1; color: #141414; border: 1px solid #D8C7A5; padding: 10px 18px; font-weight: 600; font-size: 13px; border-radius: 4px; text-decoration: none; display: flex; align-items: center; gap: 6px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                लाइव स्टोर देखें ↗
            </a>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div style="display: flex; gap: 4px; border-bottom: 2px solid #EBE4D5; margin-bottom: 24px;">
        <button id="tabBtnSections" onclick="switchTab('sections')" style="padding: 12px 24px; font-size: 14px; font-weight: 700; background: none; border: none; border-bottom: 3px solid #A67C37; color: #141414; cursor: pointer; display: flex; align-items: center; gap: 8px;">
            <span>📐</span> होमपेज मॉड्यूल्स & लेआउट्स ({{ $sections->count() }})
        </button>
        <button id="tabBtnCategories" onclick="switchTab('categories')" style="padding: 12px 24px; font-size: 14px; font-weight: 600; background: none; border: none; border-bottom: 3px solid transparent; color: #666; cursor: pointer; display: flex; align-items: center; gap: 8px;">
            <span>📁</span> कैटेगरी मैनेजर ({{ $categories->count() }})
        </button>
    </div>

    <!-- ========================================== -->
    <!-- TAB 1: HOMEPAGE SECTIONS & VISIBILITY      -->
    <!-- ========================================== -->
    <div id="tabSectionsContent">
        <!-- Quick Stats bar -->
        <div style="background: #FFF; border: 1px solid #EBE4D5; border-radius: 6px; padding: 16px 20px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div style="display: flex; gap: 24px; align-items: center; font-size: 13px;">
                <div>
                    <span style="color: #666;">कुल मॉड्यूल्स:</span>
                    <strong style="color: #141414; font-size: 15px; margin-left: 4px;">{{ $sections->count() }}</strong>
                </div>
                <div>
                    <span style="color: #666;">विजिबल (Visible):</span>
                    <strong style="color: #2E7D32; font-size: 15px; margin-left: 4px;">{{ $sections->where('is_visible', true)->count() }}</strong>
                </div>
                <div>
                    <span style="color: #666;">छिपे हुए (Invisible):</span>
                    <strong style="color: #757575; font-size: 15px; margin-left: 4px;">{{ $sections->where('is_visible', false)->count() }}</strong>
                </div>
            </div>

            <div style="font-size: 12px; color: #8A6418; background: #FFF8E7; padding: 6px 12px; border-radius: 4px; border: 1px solid #FFE082;">
                💡 <strong>टिप:</strong> किसी भी मॉड्यूल को ऑन/ऑफ करने के लिए सीधे टॉगल स्विच दबाएं। बदलाव तुरंत होमपेज पर लागू होते हैं।
            </div>
        </div>

        <!-- Sections List -->
        <div style="display: flex; flex-direction: column; gap: 14px;">
            @foreach($sections as $index => $section)
                <div style="background: #FFF; border: 1px solid {{ $section->is_visible ? '#E0D4BE' : '#E0E0E0' }}; border-radius: 8px; padding: 18px 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.03); transition: all 0.2s; opacity: {{ $section->is_visible ? '1' : '0.65' }}; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                    
                    <!-- Left: Order & Drag controls -->
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <!-- Order buttons -->
                        <div style="display: flex; flex-direction: column; gap: 2px;">
                            <form action="{{ route('admin.designer.move', [$section->id, 'up']) }}" method="POST">
                                @csrf
                                <button type="submit" title="ऊपर ले जाएं" style="background: #F4ECE1; border: 1px solid #D8C7A5; width: 26px; height: 22px; border-radius: 3px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 10px; color: #141414;">▲</button>
                            </form>
                            <form action="{{ route('admin.designer.move', [$section->id, 'down']) }}" method="POST">
                                @csrf
                                <button type="submit" title="नीचे ले जाएं" style="background: #F4ECE1; border: 1px solid #D8C7A5; width: 26px; height: 22px; border-radius: 3px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 10px; color: #141414;">▼</button>
                            </form>
                        </div>

                        <!-- Number badge -->
                        <div style="width: 32px; height: 32px; border-radius: 50%; background: {{ $section->is_visible ? '#141414' : '#9E9E9E' }}; color: #D4AF37; font-weight: 700; font-size: 13px; display: flex; align-items: center; justify-content: center;">
                            {{ $section->display_order }}
                        </div>

                        <!-- Type Icon & Details -->
                        <div>
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px; flex-wrap: wrap;">
                                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; background: #F4ECE1; color: #6D4C15; padding: 2px 8px; border-radius: 4px; border: 1px solid #D8C7A5;">
                                    {{ $sectionTypes[$section->type]['name'] ?? strtoupper(str_replace('_', ' ', $section->type)) }}
                                </span>

                                @if($section->category)
                                    <span style="font-size: 11px; font-weight: 600; background: #E8F5E9; color: #2E7D32; padding: 2px 8px; border-radius: 4px;">
                                        📁 {{ $section->category->name }}
                                    </span>
                                @endif

                                @if($section->columns > 1)
                                    <span style="font-size: 11px; font-weight: 600; background: #EDE7F6; color: #512DA8; padding: 2px 8px; border-radius: 4px;">
                                        {{ $section->columns }} Columns
                                    </span>
                                @endif
                            </div>

                            <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 20px; font-weight: 700; color: #141414; margin: 0 0 2px 0;">
                                {{ $section->title }}
                            </h3>

                            @if($section->subtitle)
                                <p style="font-size: 12px; color: #777; margin: 0;">
                                    {{ $section->subtitle }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Right: Toggle Switch & Actions -->
                    <div style="display: flex; align-items: center; gap: 18px;">
                        
                        <!-- Visible / Invisible Status Switch -->
                        <form action="{{ route('admin.designer.toggle', $section->id) }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" style="background: none; border: none; cursor: pointer; display: flex; align-items: center; gap: 8px; padding: 6px 12px; border-radius: 20px; background: {{ $section->is_visible ? '#E8F5E9' : '#EEEEEE' }}; border: 1px solid {{ $section->is_visible ? '#A5D6A7' : '#BDBDBD' }}; transition: all 0.2s;">
                                <!-- Toggle icon -->
                                <div style="width: 32px; height: 18px; border-radius: 10px; background: {{ $section->is_visible ? '#2E7D32' : '#9E9E9E' }}; position: relative; transition: all 0.2s;">
                                    <div style="width: 14px; height: 14px; border-radius: 50%; background: #FFF; position: absolute; top: 2px; left: {{ $section->is_visible ? '16px' : '2px' }}; transition: all 0.2s;"></div>
                                </div>
                                <span style="font-size: 12px; font-weight: 700; color: {{ $section->is_visible ? '#1B5E20' : '#616161' }};">
                                    {{ $section->is_visible ? 'विजिबल (Visible)' : 'छिपा हुआ (Hidden)' }}
                                </span>
                            </button>
                        </form>

                        <!-- Edit Button -->
                        <button onclick='editSection(@json($section))' style="background: #F9F9F9; border: 1px solid #CCC; color: #333; padding: 7px 12px; border-radius: 4px; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 4px;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                            एडिट
                        </button>

                        <!-- Delete Button -->
                        <form action="{{ route('admin.designer.sections.destroy', $section->id) }}" method="POST" onsubmit="return confirm('क्या आप वाकई इस सेक्शन को होमपेज से हटाना चाहते हैं?');" style="margin: 0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: #FFEBEE; border: 1px solid #FFCDD2; color: #C62828; padding: 7px 10px; border-radius: 4px; font-size: 12px; cursor: pointer;" title="डिलीट">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                            </button>
                        </form>
                    </div>

                </div>
            @endforeach
        </div>
    </div>

    <!-- ========================================== -->
    <!-- TAB 2: CATEGORIES MANAGER                  -->
    <!-- ========================================== -->
    <div id="tabCategoriesContent" style="display: none;">
        
        <!-- Header & Quick Add category banner -->
        <div style="background: #FFF; border: 1px solid #EBE4D5; border-radius: 8px; padding: 20px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <div>
                <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 22px; font-weight: 700; color: #141414; margin: 0 0 4px 0;">
                    कैटेगरी प्रबंधन (Categories & Quick Links)
                </h3>
                <p style="color: #666; font-size: 13px; margin: 0;">
                    सभी 20+ क्रिस्टल, ब्रेसलेट्स और सेक्रेड कैटेगरीज जो होमपेज के राउंड बार व सेक्शन्स में दिखती हैं।
                </p>
            </div>

            <button onclick="openModal('addCategoryModal')" style="background: #A67C37; color: #FFF; border: none; padding: 10px 20px; border-radius: 4px; font-weight: 600; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                नई कैटेगरी बनाएं
            </button>
        </div>

        <!-- Categories Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px;">
            @foreach($categories as $category)
                <div style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; padding: 16px; display: flex; gap: 14px; align-items: center; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                    <!-- Category Icon/Image -->
                    <div style="width: 52px; height: 52px; border-radius: 50%; background: #F8F4EC; border: 1px solid #D8C7A5; display: flex; align-items: center; justify-content: center; font-size: 24px; flex-shrink: 0; overflow: hidden;">
                        @if($category->image && file_exists(public_path($category->image)))
                            <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            {{ $category->icon ?: '💎' }}
                        @endif
                    </div>

                    <!-- Details -->
                    <div style="flex: 1; min-width: 0;">
                        <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 2px;">
                            <h4 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 18px; font-weight: 700; color: #141414; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $category->name }}
                            </h4>
                        </div>
                        <div style="font-size: 11px; color: #888; margin-bottom: 4px;">
                            /collection/{{ $category->slug }}
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 11px; background: #F4ECE1; color: #6D4C15; padding: 1px 6px; border-radius: 3px; font-weight: 600;">
                                {{ $category->products_count }} Products
                            </span>
                            @if($category->is_featured_home)
                                <span style="font-size: 11px; background: #E8F5E9; color: #2E7D32; padding: 1px 6px; border-radius: 3px; font-weight: 600;">
                                    ● होमपेज सर्कल
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Edit Trigger -->
                    <button onclick='editCategory(@json($category))' style="background: none; border: 1px solid #CCC; color: #444; width: 30px; height: 30px; border-radius: 4px; display: flex; align-items: center; justify-content: center; cursor: pointer;" title="कैटेगरी एडिट करें">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                    </button>
                </div>
            @endforeach
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL 1: ADD NEW SECTION                   -->
    <!-- ========================================== -->
    <div id="addSectionModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 1000; align-items: center; justify-content: center; padding: 20px;">
        <div style="background: #FFF; width: 100%; max-width: 600px; border-radius: 8px; max-height: 90vh; overflow-y: auto; padding: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
            
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #EEE; padding-bottom: 14px; margin-bottom: 20px;">
                <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 24px; font-weight: 700; color: #141414; margin: 0;">
                    नया होमपेज सेक्शन जोड़ें (Add Section)
                </h3>
                <button onclick="closeModal('addSectionModal')" style="background:none; border:none; font-size: 20px; cursor: pointer; color: #888;">✕</button>
            </div>

            <form action="{{ route('admin.designer.sections.store') }}" method="POST">
                @csrf

                <!-- Section Type -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                        सेक्शन लेआउट टाइप चुनें <span style="color: red;">*</span>
                    </label>
                    <select name="type" required style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; background: #FFF;">
                        @foreach($sectionTypes as $key => $type)
                            <option value="{{ $key }}">{{ $type['icon'] }} {{ $type['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Title -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                        मुख्य शीर्षक (Section Title) <span style="color: red;">*</span>
                    </label>
                    <input type="text" name="title" required placeholder="जैसे: Festive Divine Hampers, Top Best Sellers..." style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                </div>

                <!-- Subtitle -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                        उप-शीर्षक (Subtitle / Tagline)
                    </label>
                    <input type="text" name="subtitle" placeholder="जैसे: HANDCRAFTED WITH SACRED INTENT" style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                </div>

                <!-- Category connection -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                        लिंक्ड कैटेगरी (अगर प्रोडक्ट ग्रिड है)
                    </label>
                    <select name="category_id" style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; background: #FFF;">
                        <option value="">-- कोई लिंक्ड कैटेगरी नहीं (कस्टम कार्ड्स) --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->products_count }} items)</option>
                        @endforeach
                    </select>
                </div>

                <!-- Grid Columns -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                            कॉलम्स संख्या (Layout Columns)
                        </label>
                        <select name="columns" style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; background: #FFF;">
                            <option value="4" selected>4 Columns (स्टैंडर्ड)</option>
                            <option value="3">3 Columns (बड़े कार्ड्स)</option>
                            <option value="2">2 Columns (स्प्लिट बैनर)</option>
                            <option value="1">1 Column (फुल विड्थ बैनर)</option>
                            <option value="5">5 Columns (रील्स स्ट्रिप)</option>
                            <option value="12">12 Columns (सर्कल बार)</option>
                        </select>
                    </div>

                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                            बैज टेक्स्ट (Badge Tag)
                        </label>
                        <input type="text" name="badge_text" placeholder="जैसे: NEW, EXCLUSIVE..." style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                    </div>
                </div>

                <!-- Button text & link -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                            बटन टेक्स्ट (CTA Text)
                        </label>
                        <input type="text" name="button_text" placeholder="VIEW ALL ITEMS →" style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                    </div>

                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                            बटन लिंक (CTA Link)
                        </label>
                        <input type="text" name="button_link" placeholder="/collections" style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                    </div>
                </div>

                <!-- Visibility Checkbox -->
                <div style="margin-bottom: 24px; background: #F8F9FA; padding: 12px; border-radius: 4px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 14px; font-weight: 600; color: #141414;">
                        <input type="checkbox" name="is_visible" value="1" checked style="width: 18px; height: 18px;">
                        होमपेज पर तुरंत विजिबल (दिखाई दें) रखें
                    </label>
                </div>

                <!-- Submit buttons -->
                <div style="display: flex; justify-content: flex-end; gap: 12px;">
                    <button type="button" onclick="closeModal('addSectionModal')" style="padding: 10px 18px; background: #EEEEEE; border: none; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer;">
                        रद्द करें
                    </button>
                    <button type="submit" style="padding: 10px 22px; background: #A67C37; color: #FFF; border: none; border-radius: 4px; font-size: 13px; font-weight: 700; cursor: pointer;">
                        सेक्शन बनाएं (Create Section)
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL 2: EDIT SECTION                      -->
    <!-- ========================================== -->
    <div id="editSectionModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 1000; align-items: center; justify-content: center; padding: 20px;">
        <div style="background: #FFF; width: 100%; max-width: 600px; border-radius: 8px; max-height: 90vh; overflow-y: auto; padding: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
            
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #EEE; padding-bottom: 14px; margin-bottom: 20px;">
                <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 24px; font-weight: 700; color: #141414; margin: 0;">
                    सेक्शन एडिट करें (Edit Section)
                </h3>
                <button onclick="closeModal('editSectionModal')" style="background:none; border:none; font-size: 20px; cursor: pointer; color: #888;">✕</button>
            </div>

            <form id="editSectionForm" method="POST">
                @csrf
                @method('PUT')

                <!-- Section Type -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                        सेक्शन लेआउट टाइप <span style="color: red;">*</span>
                    </label>
                    <select id="edit_type" name="type" required style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; background: #FFF;">
                        @foreach($sectionTypes as $key => $type)
                            <option value="{{ $key }}">{{ $type['icon'] }} {{ $type['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Title -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                        मुख्य शीर्षक (Title) <span style="color: red;">*</span>
                    </label>
                    <input type="text" id="edit_title" name="title" required style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                </div>

                <!-- Subtitle -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                        उप-शीर्षक (Subtitle)
                    </label>
                    <input type="text" id="edit_subtitle" name="subtitle" style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                </div>

                <!-- Category connection -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                        लिंक्ड कैटेगरी
                    </label>
                    <select id="edit_category_id" name="category_id" style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; background: #FFF;">
                        <option value="">-- कोई लिंक्ड कैटेगरी नहीं --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Grid Columns & Order -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                            कॉलम्स संख्या
                        </label>
                        <select id="edit_columns" name="columns" style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; background: #FFF;">
                            <option value="4">4 Columns</option>
                            <option value="3">3 Columns</option>
                            <option value="2">2 Columns</option>
                            <option value="1">1 Column</option>
                            <option value="5">5 Columns</option>
                            <option value="12">12 Columns</option>
                        </select>
                    </div>

                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                            क्रम संख्या (Display Order)
                        </label>
                        <input type="number" id="edit_display_order" name="display_order" required style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                    </div>
                </div>

                <!-- Button text & link -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                            बटन टेक्स्ट
                        </label>
                        <input type="text" id="edit_button_text" name="button_text" style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                    </div>

                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                            बटन लिंक
                        </label>
                        <input type="text" id="edit_button_link" name="button_link" style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                    </div>
                </div>

                <!-- Visibility Checkbox -->
                <div style="margin-bottom: 24px; background: #F8F9FA; padding: 12px; border-radius: 4px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 14px; font-weight: 600; color: #141414;">
                        <input type="checkbox" id="edit_is_visible" name="is_visible" value="1" style="width: 18px; height: 18px;">
                        होमपेज पर विजिबल (Visible) रखें
                    </label>
                </div>

                <!-- Submit buttons -->
                <div style="display: flex; justify-content: flex-end; gap: 12px;">
                    <button type="button" onclick="closeModal('editSectionModal')" style="padding: 10px 18px; background: #EEEEEE; border: none; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer;">
                        रद्द करें
                    </button>
                    <button type="submit" style="padding: 10px 22px; background: #141414; color: #D4AF37; border: 1px solid #D4AF37; border-radius: 4px; font-size: 13px; font-weight: 700; cursor: pointer;">
                        अपडेट सेव करें (Save Changes)
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL 3: ADD NEW CATEGORY                  -->
    <!-- ========================================== -->
    <div id="addCategoryModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 1000; align-items: center; justify-content: center; padding: 20px;">
        <div style="background: #FFF; width: 100%; max-width: 560px; border-radius: 8px; max-height: 90vh; overflow-y: auto; padding: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
            
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #EEE; padding-bottom: 14px; margin-bottom: 20px;">
                <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 24px; font-weight: 700; color: #141414; margin: 0;">
                    नई कैटेगरी बनाएं (New Category)
                </h3>
                <button onclick="closeModal('addCategoryModal')" style="background:none; border:none; font-size: 20px; cursor: pointer; color: #888;">✕</button>
            </div>

            <form action="{{ route('admin.designer.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Category Name -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                        कैटेगरी का नाम <span style="color: red;">*</span>
                    </label>
                    <input type="text" name="name" required placeholder="जैसे: Healing Pyramids, Rudraksha..." style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                </div>

                <!-- Slug & Icon -->
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 14px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                            स्लग (URL Slug)
                        </label>
                        <input type="text" name="slug" placeholder="ऑटो-जेनरेट होगा (खाली छोड़ सकते हैं)" style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                    </div>

                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                            आइकॉन / इमोजी
                        </label>
                        <input type="text" name="icon" placeholder="💎, 📿, 🌳..." style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                    </div>
                </div>

                <!-- Description -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                        विवरण (Description)
                    </label>
                    <textarea name="description" rows="2" placeholder="कैटेगरी का आध्यात्मिक एवं क्रिस्टल विवरण..." style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;"></textarea>
                </div>

                <!-- Image Upload -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                        कैटेगरी इमेज (Thumbnail Image)
                    </label>
                    <input type="file" name="image" accept="image/*" style="width: 100%; padding: 8px; border: 1px solid #CCC; border-radius: 4px; font-size: 13px; background: #FFF;">
                </div>

                <!-- Show in Homepage Circle bar -->
                <div style="margin-bottom: 24px; background: #F8F9FA; padding: 12px; border-radius: 4px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 14px; font-weight: 600; color: #141414;">
                        <input type="checkbox" name="is_featured_home" value="1" checked style="width: 18px; height: 18px;">
                        होमपेज के राउंड सर्कल बार में दिखाएं (Show in Circular Bar)
                    </label>
                </div>

                <!-- Submit buttons -->
                <div style="display: flex; justify-content: flex-end; gap: 12px;">
                    <button type="button" onclick="closeModal('addCategoryModal')" style="padding: 10px 18px; background: #EEEEEE; border: none; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer;">
                        रद्द करें
                    </button>
                    <button type="submit" style="padding: 10px 22px; background: #A67C37; color: #FFF; border: none; border-radius: 4px; font-size: 13px; font-weight: 700; cursor: pointer;">
                        कैटेगरी सेव करें (Save Category)
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL 4: EDIT CATEGORY                    -->
    <!-- ========================================== -->
    <div id="editCategoryModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 1000; align-items: center; justify-content: center; padding: 20px;">
        <div style="background: #FFF; width: 100%; max-width: 560px; border-radius: 8px; max-height: 90vh; overflow-y: auto; padding: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
            
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #EEE; padding-bottom: 14px; margin-bottom: 20px;">
                <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 24px; font-weight: 700; color: #141414; margin: 0;">
                    कैटेगरी एडिट करें (Edit Category)
                </h3>
                <button onclick="closeModal('editCategoryModal')" style="background:none; border:none; font-size: 20px; cursor: pointer; color: #888;">✕</button>
            </div>

            <form id="editCategoryForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Category Name -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                        कैटेगरी का नाम <span style="color: red;">*</span>
                    </label>
                    <input type="text" id="edit_cat_name" name="name" required style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                </div>

                <!-- Slug & Icon -->
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 14px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                            स्लग (URL Slug) <span style="color: red;">*</span>
                        </label>
                        <input type="text" id="edit_cat_slug" name="slug" required style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                    </div>

                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                            आइकॉन / इमोजी
                        </label>
                        <input type="text" id="edit_cat_icon" name="icon" style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                    </div>
                </div>

                <!-- Display Order -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                        क्रम संख्या (Display Order) <span style="color: red;">*</span>
                    </label>
                    <input type="number" id="edit_cat_order" name="display_order" required style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                </div>

                <!-- Description -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                        विवरण (Description)
                    </label>
                    <textarea id="edit_cat_desc" name="description" rows="2" style="width: 100%; padding: 10px; border: 1px solid #CCC; border-radius: 4px; font-size: 14px; box-sizing: border-box;"></textarea>
                </div>

                <!-- Image Upload -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">
                        नई इमेज अपलोड करें (वैकल्पिक)
                    </label>
                    <input type="file" name="image" accept="image/*" style="width: 100%; padding: 8px; border: 1px solid #CCC; border-radius: 4px; font-size: 13px; background: #FFF;">
                </div>

                <!-- Show in Homepage Circle bar -->
                <div style="margin-bottom: 24px; background: #F8F9FA; padding: 12px; border-radius: 4px; display: flex; flex-direction: column; gap: 8px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 14px; font-weight: 600; color: #141414;">
                        <input type="checkbox" id="edit_cat_featured" name="is_featured_home" value="1" style="width: 18px; height: 18px;">
                        होमपेज के राउंड सर्कल बार में दिखाएं
                    </label>
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 14px; font-weight: 600; color: #141414;">
                        <input type="checkbox" id="edit_cat_active" name="is_active" value="1" style="width: 18px; height: 18px;">
                        सक्रिय रखें (Active)
                    </label>
                </div>

                <!-- Submit buttons -->
                <div style="display: flex; justify-content: flex-end; gap: 12px;">
                    <button type="button" onclick="closeModal('editCategoryModal')" style="padding: 10px 18px; background: #EEEEEE; border: none; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer;">
                        रद्द करें
                    </button>
                    <button type="submit" style="padding: 10px 22px; background: #141414; color: #D4AF37; border: 1px solid #D4AF37; border-radius: 4px; font-size: 13px; font-weight: 700; cursor: pointer;">
                        अपडेट करें (Update Category)
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- Scripts for Tabs and Modals -->
    <script>
        function switchTab(tab) {
            const sectionsTab = document.getElementById('tabSectionsContent');
            const categoriesTab = document.getElementById('tabCategoriesContent');
            const btnSec = document.getElementById('tabBtnSections');
            const btnCat = document.getElementById('tabBtnCategories');

            if (tab === 'sections') {
                sectionsTab.style.display = 'block';
                categoriesTab.style.display = 'none';
                btnSec.style.borderBottomColor = '#A67C37';
                btnSec.style.color = '#141414';
                btnCat.style.borderBottomColor = 'transparent';
                btnCat.style.color = '#666';
            } else {
                sectionsTab.style.display = 'none';
                categoriesTab.style.display = 'block';
                btnCat.style.borderBottomColor = '#A67C37';
                btnCat.style.color = '#141414';
                btnSec.style.borderBottomColor = 'transparent';
                btnSec.style.color = '#666';
            }
        }

        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) modal.style.display = 'flex';
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) modal.style.display = 'none';
        }

        function editSection(section) {
            document.getElementById('editSectionForm').action = '/admin/homepage-designer/sections/' + section.id;
            document.getElementById('edit_type').value = section.type;
            document.getElementById('edit_title').value = section.title;
            document.getElementById('edit_subtitle').value = section.subtitle || '';
            document.getElementById('edit_category_id').value = section.category_id || '';
            document.getElementById('edit_columns').value = section.columns || 4;
            document.getElementById('edit_display_order').value = section.display_order;
            document.getElementById('edit_button_text').value = section.button_text || '';
            document.getElementById('edit_button_link').value = section.button_link || '';
            document.getElementById('edit_is_visible').checked = section.is_visible;

            openModal('editSectionModal');
        }

        function editCategory(category) {
            document.getElementById('editCategoryForm').action = '/admin/homepage-designer/categories/' + category.id;
            document.getElementById('edit_cat_name').value = category.name;
            document.getElementById('edit_cat_slug').value = category.slug;
            document.getElementById('edit_cat_icon').value = category.icon || '';
            document.getElementById('edit_cat_order').value = category.display_order;
            document.getElementById('edit_cat_desc').value = category.description || '';
            document.getElementById('edit_cat_featured').checked = category.is_featured_home;
            document.getElementById('edit_cat_active').checked = category.is_active;

            openModal('editCategoryModal');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            ['addSectionModal', 'editSectionModal', 'addCategoryModal', 'editCategoryModal'].forEach(id => {
                const el = document.getElementById(id);
                if (event.target === el) {
                    el.style.display = 'none';
                }
            });
        };

        // Preserve scroll position when toggling or reordering homepage modules
        document.addEventListener('DOMContentLoaded', () => {
            const savedY = sessionStorage.getItem('hd_scroll_y');
            if (savedY !== null) {
                window.scrollTo(0, parseInt(savedY, 10) || 0);
                sessionStorage.removeItem('hd_scroll_y');
            }
            document.querySelectorAll('form').forEach(f => {
                f.addEventListener('submit', () => {
                    sessionStorage.setItem('hd_scroll_y', String(window.scrollY));
                });
            });
        });
    </script>

@endsection
