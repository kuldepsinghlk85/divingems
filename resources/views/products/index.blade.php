@extends('layouts.app')

@section('title', ($currentCategory ? $currentCategory->name : 'All Collections') . ' — DIVINGEMS.com')

@section('content')

    <!-- Breadcrumbs -->
    <div class="container-wide">
        <div class="breadcrumbs-bar">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('collections') }}">Collections</a>
            @if($currentCategory)
                <span>/</span>
                <strong>{{ $currentCategory->name }}</strong>
            @endif
        </div>
    </div>

    <!-- Collection Main Section -->
    <section class="container-wide" style="margin-bottom: 50px;">
        
        <!-- Header Section -->
        <div style="margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid #EAE0CE;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 14px;">
                <div>
                    <h1 class="section-heading-title" style="margin-bottom: 6px;">
                        {{ $currentCategory ? $currentCategory->name : 'Fine Jewellery & Sacred Gemstones' }}
                    </h1>
                    <p class="section-heading-subtitle" style="margin: 0; max-width: 800px;">
                        {{ $currentCategory ? $currentCategory->description : 'Handcrafted natural crystals, astrological zodiac bracelets, gold & silver pieces, and sacred prayer essentials.' }}
                    </p>
                </div>

                @if($currentCategory && !empty($currentCategory->video_embed_url))
                    <button type="button" class="btn-outline-card" onclick="document.getElementById('catVideoModal').style.display='flex'" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; font-size: 12px; font-weight: 700; border-color: #D4AF37; color: #141414; background: #FAF7F2;">
                        <span style="color: #D4AF37;">▶</span> Watch Category Film
                    </button>
                @endif
            </div>

            @php
                $showCollectionBanner = \App\Models\StoreSetting::get('header_collection_banner_active', '1') == '1';
                $collectionBannerHeight = \App\Models\StoreSetting::get('header_collection_banner_height', '260');
                
                // Determine appropriate banner image for this category
                $catSlug = $currentCategory ? $currentCategory->slug : 'all';
                $defaultBanner = \App\Models\StoreSetting::get('header_collection_default_banner', 'images/themes/category-default-banner.jpg');
                
                // Category-specific mapping
                $categoryBanners = [
                    'natural-gemstones' => 'images/themes/category-gemstones-banner.jpg',
                    'precious-gems' => 'images/themes/category-gemstones-banner.jpg',
                    'healing-crystals' => 'images/themes/category-gemstones-banner.jpg',
                    'raw-crystals' => 'images/themes/category-gemstones-banner.jpg',
                    'rudraksha-malas' => 'images/themes/category-malas-banner.jpg',
                    'japa-malas' => 'images/themes/category-malas-banner.jpg',
                    'sacred-essentials' => 'images/themes/category-malas-banner.jpg',
                    'sacred-pyramids' => 'images/themes/category-pyramids-banner.jpg',
                    'hanging-pyramids-vastu' => 'images/themes/category-pyramids-banner.jpg',
                    'gold-silver' => 'images/hero/hero-slide-dhan-silver.png',
                    'dhan-yog' => 'images/hero/hero-slide-dhan-yog.png',
                ];
                
                $fallbackBannerImg = $categoryBanners[$catSlug] ?? null;
                if (!$fallbackBannerImg) {
                    $fallbackBannerImg = !empty($currentCategory?->banner_image) ? $currentCategory->banner_image : $defaultBanner;
                }
            @endphp

            <!-- Category Gallery Image Slider (if current category has gallery photos) -->
            @if($currentCategory && !empty($currentCategory->gallery_images) && count($currentCategory->gallery_images) > 0)
                <div class="category-slider-wrap" id="catSliderWrap" style="position: relative; margin-top: 18px; border-radius: 6px; overflow: hidden; height: {{ $collectionBannerHeight }}px; background: #141414; border: 1px solid #EAE0CE;">
                    <div id="catSlidesContainer" style="display: flex; height: 100%; transition: transform 0.5s ease;">
                        @foreach($currentCategory->gallery_images as $cgIdx => $cgImg)
                            <div style="min-width: 100%; height: 100%; background: url('{{ asset($cgImg) }}') center/cover no-repeat; position: relative;">
                                <div style="position: absolute; bottom: 12px; right: 16px; background: rgba(20,20,20,0.7); color: #D4AF37; padding: 4px 10px; border-radius: 4px; font-size: 11px; font-weight: 600;">
                                    View {{ $cgIdx + 1 }} of {{ count($currentCategory->gallery_images) }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if(count($currentCategory->gallery_images) > 1)
                        <button type="button" class="gallery-nav-btn gallery-nav-prev" onclick="moveCategorySlide(-1)">‹</button>
                        <button type="button" class="gallery-nav-btn gallery-nav-next" onclick="moveCategorySlide(1)">›</button>
                    @endif
                </div>

                <script>
                    let currentCatSlide = 0;
                    const totalCatSlides = {{ count($currentCategory->gallery_images) }};
                    function moveCategorySlide(delta) {
                        currentCatSlide = (currentCatSlide + delta + totalCatSlides) % totalCatSlides;
                        document.getElementById('catSlidesContainer').style.transform = `translateX(-${currentCatSlide * 100}%)`;
                    }
                </script>
            @elseif($showCollectionBanner)
                <!-- Category Themed Luxury Hero Banner (Prevents Empty Void on Categories) -->
                <div class="category-slider-wrap" style="position: relative; margin-top: 18px; border-radius: 6px; overflow: hidden; height: {{ $collectionBannerHeight }}px; background: #141414 url('{{ asset($fallbackBannerImg) }}') center/cover no-repeat; border: 1px solid #EAE0CE; box-shadow: 0 4px 15px rgba(0,0,0,0.06);">
                    <!-- Subtle Dark Vignette & Gold Frame Overlay -->
                    <div style="position: absolute; inset: 0; background: linear-gradient(90deg, rgba(18,18,18,0.75) 0%, rgba(18,18,18,0.2) 50%, rgba(18,18,18,0.65) 100%); pointer-events: none;"></div>
                    <div style="position: absolute; top: 0; left: 0; right: 0; height: 1.5px; background: linear-gradient(90deg, transparent, #D4AF37, transparent);"></div>
                    <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 1.5px; background: linear-gradient(90deg, transparent, #D4AF37, transparent);"></div>

                    <!-- Category Badge & Details -->
                    <div style="position: absolute; bottom: 16px; left: 20px; z-index: 2;">
                        <span style="font-size: 11px; font-weight: 700; letter-spacing: 1.8px; text-transform: uppercase; color: #D4AF37; background: rgba(14,14,14,0.75); padding: 5px 12px; border-radius: 4px; border: 1px solid rgba(212,175,55,0.4); backdrop-filter: blur(4px);">
                            ✦ {{ $currentCategory ? $currentCategory->name : 'DIVINGEMS SACRED COLLECTION' }}
                        </span>
                    </div>

                    <div style="position: absolute; bottom: 16px; right: 20px; z-index: 2; color: #FAF7F2; font-size: 11px; font-weight: 600; background: rgba(14,14,14,0.75); padding: 5px 12px; border-radius: 4px; border: 1px solid rgba(212,175,55,0.3); backdrop-filter: blur(4px);">
                        {{ $currentCategory ? ($products->total() ?? 0) . ' Handcrafted Pieces' : '100% Lab Tested & Certified' }}
                    </div>
                </div>
            @endif

            <!-- Category Video Modal -->
            @if($currentCategory && !empty($currentCategory->video_embed_url))
                <div id="catVideoModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
                    <div style="position: relative; width: 90%; max-width: 800px; background: #000; border-radius: 8px; overflow: hidden; border: 1px solid #D4AF37;">
                        <button type="button" onclick="document.getElementById('catVideoModal').style.display='none'" style="position: absolute; top: 10px; right: 14px; background: none; border: none; color: #FFF; font-size: 24px; cursor: pointer; z-index: 10;">✕</button>
                        <div style="padding-bottom: 56.25%; height: 0; position: relative;">
                            <iframe src="{{ $currentCategory->video_embed_url }}" style="position: absolute; top:0; left:0; width:100%; height:100%; border:none;" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Catalog Top Toolbar -->
        <div class="catalog-toolbar">
            <div class="catalog-toolbar-left">
                <!-- Toggle Filter Button (Click to collapse/expand left menu) -->
                <button type="button" id="toggleFilterBtn" class="btn-toggle-filters" onclick="toggleCatalogSidebar()">
                    <span id="toggleIcon">◀</span>
                    <span id="toggleText">Hide Filters</span>
                    @php
                        $activeFiltersCount = (request('q') ? 1 : 0) + (request('category') || $currentCategory ? 1 : 0) + (request('zodiac') ? 1 : 0) + (request('price_type') ? 1 : 0) + (request('material') ? 1 : 0);
                    @endphp
                    @if($activeFiltersCount > 0)
                        <span class="filter-badge-active">{{ $activeFiltersCount }}</span>
                    @endif
                </button>

                <!-- Results Counter -->
                <div class="catalog-results-count">
                    Showing <strong>{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</strong> of <strong>{{ $products->total() }}</strong> handcrafted pieces
                </div>
            </div>

            <div class="catalog-toolbar-right">
                <!-- Sort Dropdown -->
                <form action="{{ route('collections') }}" method="GET" id="catalogQuickSortForm" style="display: flex; align-items: center; gap: 8px;">
                    @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    @if(request('zodiac')) <input type="hidden" name="zodiac" value="{{ request('zodiac') }}"> @endif
                    @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
                    @if(request('price_type')) <input type="hidden" name="price_type" value="{{ request('price_type') }}"> @endif

                    <label for="catalogSortSelect" style="font-size: 0.82rem; color: #78716C; font-weight: 500;">Sort:</label>
                    <select name="sort" id="catalogSortSelect" class="form-select" style="padding: 6px 12px; font-size: 0.82rem; min-width: 150px; background: #fff;" onchange="this.form.submit()">
                        <option value="default" {{ request('sort') == 'default' ? 'selected' : '' }}>Featured</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest Additions</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Active Filter Chips -->
        @if($activeFiltersCount > 0)
            <div class="active-filter-chips">
                <span style="font-size: 0.78rem; color: #78716C; align-self: center; font-weight: 600;">ACTIVE FILTERS:</span>
                
                @if(request('q'))
                    <a href="{{ request()->fullUrlWithQuery(['q' => null]) }}" class="filter-chip" title="Remove search filter">
                        Search: "{{ request('q') }}" <span class="filter-chip-remove">✕</span>
                    </a>
                @endif

                @if($currentCategory || request('category'))
                    @php $catSlug = $currentCategory ? $currentCategory->slug : request('category'); @endphp
                    <a href="{{ route('collections', array_merge(request()->except(['category', 'page']))) }}" class="filter-chip" title="Remove collection filter">
                        Collection: {{ $currentCategory ? $currentCategory->name : ucfirst(str_replace('-', ' ', request('category'))) }} <span class="filter-chip-remove">✕</span>
                    </a>
                @endif

                @if(request('zodiac') && $selectedZodiac)
                    <a href="{{ request()->fullUrlWithQuery(['zodiac' => null]) }}" class="filter-chip" title="Remove zodiac filter">
                        Zodiac: {{ $selectedZodiac->symbol }} {{ $selectedZodiac->name }} <span class="filter-chip-remove">✕</span>
                    </a>
                @endif

                @if(request('price_type'))
                    <a href="{{ request()->fullUrlWithQuery(['price_type' => null]) }}" class="filter-chip" title="Remove pricing filter">
                        {{ request('price_type') === 'fixed' ? 'Direct Order Pieces' : 'Price on Request' }} <span class="filter-chip-remove">✕</span>
                    </a>
                @endif

                <a href="{{ route('collections') }}" style="font-size: 0.78rem; color: #8C6426; text-decoration: underline; align-self: center; margin-left: 6px; font-weight: 600;">
                    Clear All
                </a>
            </div>
        @endif

        <!-- Two Column Layout: Left Filter Sidebar + Right Products Area -->
        <div class="catalog-layout-container" id="catalogLayoutContainer">
            
            <!-- Left Collapsible Sidebar Engine -->
            <aside class="catalog-filter-sidebar" id="catalogFilterSidebar">
                <form action="{{ route('collections') }}" method="GET" id="catalogSidebarFilterForm">
                    @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif

                    <!-- Sidebar Header with Close/Collapse Icon -->
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid #EAE0CE;">
                        <span style="font-family: var(--font-serif); font-size: 1.05rem; font-weight: 700; color: #141414; letter-spacing: 0.05em;">
                            FILTERS & SEARCH
                        </span>
                        <button type="button" onclick="toggleCatalogSidebar()" style="background: none; border: none; cursor: pointer; color: #78716C; font-size: 18px; padding: 2px 6px;" title="Collapse Menu">
                            ✕
                        </button>
                    </div>

                    <!-- 1. Search Box Engine -->
                    <div class="filter-group-wrap">
                        <label class="filter-group-heading">Search Pieces</label>
                        <div class="sidebar-search-container">
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Gemstone, mala, bracelet..." class="sidebar-search-input">
                            <button type="submit" class="sidebar-search-btn" title="Search">
                                🔍
                            </button>
                        </div>
                    </div>

                    <!-- 2. Collections & Categories -->
                    <div class="filter-group-wrap">
                        <div class="filter-group-heading">
                            <span>Collections</span>
                            @if(request('category') || $currentCategory)
                                <a href="{{ route('collections', request()->except(['category', 'page'])) }}" style="font-size: 10px; color: #8C6426; text-transform: none; text-decoration: underline;">Reset</a>
                            @endif
                        </div>
                        <ul class="filter-item-list">
                            <li>
                                <a href="{{ route('collections', request()->except(['category', 'page'])) }}" class="filter-item-link {{ (!request('category') && !$currentCategory) ? 'active' : '' }}">
                                    <span>All Collections</span>
                                    <span class="filter-count-pill">{{ \App\Models\Product::where('is_active', true)->count() }}</span>
                                </a>
                            </li>
                            @foreach($categories as $cat)
                                @php
                                    $isSelectedCat = (request('category') == $cat->slug || ($currentCategory && $currentCategory->slug == $cat->slug));
                                @endphp
                                <li>
                                    <a href="{{ route('collections', array_merge(request()->except('page'), ['category' => $cat->slug])) }}" class="filter-item-link {{ $isSelectedCat ? 'active' : '' }}">
                                        <span>{{ $cat->name }}</span>
                                        <span class="filter-count-pill">{{ $cat->products_count }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- 3. Zodiac Signs Filter -->
                    <div class="filter-group-wrap">
                        <div class="filter-group-heading">
                            <span>Zodiac Signs</span>
                            @if(request('zodiac'))
                                <a href="{{ request()->fullUrlWithQuery(['zodiac' => null]) }}" style="font-size: 10px; color: #8C6426; text-transform: none; text-decoration: underline;">Reset</a>
                            @endif
                        </div>
                        <div class="filter-zodiac-grid">
                            @foreach($zodiacSigns as $z)
                                @php $isZodiacActive = request('zodiac') == $z->slug; @endphp
                                <a href="{{ $isZodiacActive ? request()->fullUrlWithQuery(['zodiac' => null]) : request()->fullUrlWithQuery(['zodiac' => $z->slug]) }}" 
                                   class="filter-zodiac-btn {{ $isZodiacActive ? 'active' : '' }}" 
                                   title="{{ $z->name }}">
                                    <span class="filter-zodiac-symbol">{{ $z->symbol }}</span>
                                    <span>{{ $z->name }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- 4. Pricing / Ordering Type -->
                    <div class="filter-group-wrap">
                        <div class="filter-group-heading">
                            <span>Order Type</span>
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <label class="filter-radio-label">
                                <input type="radio" name="price_type" value="" {{ !request('price_type') ? 'checked' : '' }} onchange="this.form.submit()">
                                <span>All Sacred Pieces</span>
                            </label>
                            <label class="filter-radio-label">
                                <input type="radio" name="price_type" value="fixed" {{ request('price_type') == 'fixed' ? 'checked' : '' }} onchange="this.form.submit()">
                                <span>Direct Order (Fixed Price)</span>
                            </label>
                            <label class="filter-radio-label">
                                <input type="radio" name="price_type" value="on_request" {{ request('price_type') == 'on_request' ? 'checked' : '' }} onchange="this.form.submit()">
                                <span>Exclusive (Price on Request)</span>
                            </label>
                        </div>
                    </div>

                    <!-- 5. Action Buttons -->
                    <div style="display: flex; flex-direction: column; gap: 8px; margin-top: 14px;">
                        <button type="submit" class="btn-gold" style="width: 100%; text-align: center; justify-content: center; padding: 10px;">
                            Apply Filters
                        </button>
                        <a href="{{ route('collections') }}" class="btn-outline-card" style="width: 100%; text-align: center; justify-content: center; padding: 8px; font-size: 11px;">
                            Reset All Filters
                        </a>
                    </div>
                </form>
            </aside>

            <!-- Right Products Area -->
            <main class="catalog-products-area" id="catalogProductsArea">
                @if($products->isEmpty())
                    <!-- Empty State -->
                    <div style="text-align: center; padding: 70px 24px; background-color: #FAF7F2; border: 1px dashed #EAE0CE; border-radius: 6px; margin: 10px 0 40px;">
                        <div style="font-size: 2.5rem; color: #D4AF37; margin-bottom: 12px;">✦</div>
                        <h3 style="font-family: var(--font-serif); font-size: 1.8rem; margin-bottom: 8px; color: #141414;">No Matching Pieces Found</h3>
                        <p style="font-size: 0.95rem; color: #78716C; max-width: 480px; margin: 0 auto 24px; line-height: 1.5;">
                            We could not find any jewellery items matching your selected criteria. Try adjusting your search keywords or resetting filters.
                        </p>
                        <a href="{{ route('collections') }}" class="btn-gold">
                            Reset All Filters
                        </a>
                    </div>
                @else
                    <!-- Products Responsive Grid -->
                    <div class="catalog-grid" id="catalogGrid">
                        @include('products.partials.product_cards', ['products' => $products])
                    </div>

                    <!-- Infinite Scroll Trigger Sentinel (Observed by IntersectionObserver) -->
                    <div id="infiniteScrollSentinel" style="height: 20px; margin: 10px 0;"></div>

                    <!-- Luxury Loading Indicator while mouse slides down / scrolling -->
                    <div id="infiniteScrollLoading" style="display: none; text-align: center; padding: 24px 0 32px 0;">
                        <div style="display: inline-flex; align-items: center; gap: 12px; background: #FAF7F2; border: 1.5px solid #D4AF37; padding: 10px 24px; border-radius: 30px; box-shadow: 0 4px 15px rgba(212,175,55,0.15);">
                            <span class="sacred-scroll-spinner" style="width: 18px; height: 18px; border: 2.5px solid #D4AF37; border-top-color: transparent; border-radius: 50%; display: inline-block; animation: sacredSpin 0.75s linear infinite;"></span>
                            <span style="font-size: 13px; font-weight: 600; color: #141414; letter-spacing: 0.5px;">Loading more sacred pieces...</span>
                        </div>
                    </div>

                    <!-- End of Collection Notification -->
                    <div id="infiniteScrollEnd" style="display: {{ $products->hasMorePages() ? 'none' : 'block' }}; text-align: center; padding: 28px 0 40px; color: #8A6418; font-size: 13px; font-weight: 600;">
                        <span style="display: inline-flex; align-items: center; gap: 12px;">
                            <span style="height: 1px; width: 45px; background: #D4AF37; opacity: 0.5;"></span>
                            <span>✦ You have viewed all {{ $products->total() }} handcrafted pieces ✦</span>
                            <span style="height: 1px; width: 45px; background: #D4AF37; opacity: 0.5;"></span>
                        </span>
                    </div>

                    <!-- Fallback Pagination (for non-JS search crawlers) -->
                    <noscript>
                        <div class="pagination-row" style="margin: 40px 0 20px;">
                            {{ $products->links() }}
                        </div>
                    </noscript>
                @endif
            </main>
        </div>
    </section>

    <!-- Interactive Sidebar Toggle Script -->
    <script>
        function toggleCatalogSidebar() {
            const sidebar = document.getElementById('catalogFilterSidebar');
            const toggleBtn = document.getElementById('toggleFilterBtn');
            const toggleIcon = document.getElementById('toggleIcon');
            const toggleText = document.getElementById('toggleText');

            if (!sidebar) return;

            const isCollapsed = sidebar.classList.toggle('collapsed');

            if (isCollapsed) {
                toggleBtn.classList.add('sidebar-closed');
                toggleIcon.textContent = '▶';
                toggleText.textContent = 'Show Filters';
                localStorage.setItem('divingems_catalog_sidebar', 'collapsed');
            } else {
                toggleBtn.classList.remove('sidebar-closed');
                toggleIcon.textContent = '◀';
                toggleText.textContent = 'Hide Filters';
                localStorage.setItem('divingems_catalog_sidebar', 'expanded');
            }
        }

        // Restore user's previous preference if saved (default open on desktop, collapsed on mobile)
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('catalogFilterSidebar');
            if (!sidebar) return;

            const isMobile = window.innerWidth <= 900;
            const savedPref = localStorage.getItem('divingems_catalog_sidebar');

            if (savedPref === 'collapsed' || (isMobile && savedPref !== 'expanded')) {
                sidebar.classList.add('collapsed');
                const toggleBtn = document.getElementById('toggleFilterBtn');
                const toggleIcon = document.getElementById('toggleIcon');
                const toggleText = document.getElementById('toggleText');
                if (toggleBtn) toggleBtn.classList.add('sidebar-closed');
                if (toggleIcon) toggleIcon.textContent = '▶';
                if (toggleText) toggleText.textContent = 'Show Filters';
            }
        });

        // =========================================================================
        // INFINITE SCROLL: AUTOMATICALLY LOAD PRODUCTS AS MOUSE SLIDES DOWN
        // =========================================================================
        let currentCatalogPage = {{ $products->currentPage() }};
        let hasMoreCatalogPages = {{ $products->hasMorePages() ? 'true' : 'false' }};
        let isCatalogLoading = false;

        function loadNextProducts() {
            if (isCatalogLoading || !hasMoreCatalogPages) return;

            isCatalogLoading = true;
            const loadingIndicator = document.getElementById('infiniteScrollLoading');
            const endMessage = document.getElementById('infiniteScrollEnd');
            const grid = document.getElementById('catalogGrid');

            if (loadingIndicator) loadingIndicator.style.display = 'block';

            const nextPage = currentCatalogPage + 1;
            const currentUrl = new URL(window.location.href);
            currentUrl.searchParams.set('page', nextPage);

            fetch(currentUrl.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(res => {
                if (!res.ok) throw new Error('HTTP error ' + res.status);
                return res.json();
            })
            .then(data => {
                if (data.success && data.html) {
                    const temp = document.createElement('div');
                    temp.innerHTML = data.html;
                    const newCards = Array.from(temp.querySelectorAll('.product-card'));
                    
                    newCards.forEach(card => {
                        card.style.opacity = '0';
                        card.style.transform = 'translateY(16px)';
                        card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                        grid.appendChild(card);
                        requestAnimationFrame(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        });
                    });

                    currentCatalogPage = data.currentPage;
                    hasMoreCatalogPages = data.hasMore;

                    // Update results counter in top toolbar
                    const counter = document.querySelector('.catalog-results-count');
                    if (counter && data.to && data.total) {
                        counter.innerHTML = 'Showing <strong>1–' + data.to + '</strong> of <strong>' + data.total + '</strong> handcrafted pieces';
                    }

                    // Update browser address bar without page reload
                    window.history.replaceState(null, '', currentUrl.toString());

                    if (!hasMoreCatalogPages) {
                        if (endMessage) endMessage.style.display = 'block';
                    }
                }
            })
            .catch(err => {
                console.error('Error auto-loading products on slide down:', err);
            })
            .finally(() => {
                isCatalogLoading = false;
                if (loadingIndicator) loadingIndicator.style.display = 'none';
            });
        }

        // Initialize IntersectionObserver & Scroll Listeners
        document.addEventListener('DOMContentLoaded', function() {
            const sentinel = document.getElementById('infiniteScrollSentinel');

            if (sentinel && 'IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            loadNextProducts();
                        }
                    });
                }, {
                    rootMargin: '300px' // Automatically starts fetching 300px before reaching the end of current list
                });

                observer.observe(sentinel);
            }

            // Window scroll fallback for fast mouse slide down
            window.addEventListener('scroll', function() {
                if (isCatalogLoading || !hasMoreCatalogPages) return;
                const scrollY = window.scrollY || window.pageYOffset;
                const windowHeight = window.innerHeight;
                const docHeight = document.documentElement.scrollHeight;

                if (scrollY + windowHeight >= docHeight - 450) {
                    loadNextProducts();
                }
            }, { passive: true });
        });
    </script>

@endsection
