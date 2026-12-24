@extends('layouts.app')

@section('title', 'DIVINGEMS.com — GEMS · JEWELS · DIVINE')

@section('content')

    {{-- LOOP THROUGH DYNAMIC HOMEPAGE SECTIONS IN DISPLAY ORDER --}}
    @foreach($sections as $section)

        {{-- 1. HERO SLIDER MODULE --}}
        @if($section->type === 'hero_slider')
            @php
                $activeSlides = isset($slides) && $slides->count() > 0 ? $slides : collect([
                    (object)[
                        'id' => 1,
                        'title' => $section->title ?: 'Adorn your faith. Express your light.',
                        'title_hindi' => null,
                        'subtitle' => $section->badge_text ?: 'MEANINGFUL PIECES · THOUGHTFULLY CHOSEN',
                        'description' => $section->subtitle ?: 'Meaningful gemstone jewellery inspired by zodiac wisdom, sacred symbols and timeless craft.',
                        'button_text' => $section->button_text ?: 'EXPLORE CRYSTALS',
                        'button_link' => $section->button_link ?: '/collection/zodiac-bracelets',
                        'background_image' => 'images/hero/scorpio-hero.png',
                    ]
                ]);
                $sliderAutoplay = \App\Models\StoreSetting::get('slider_autoplay', '1');
                $sliderInterval = (int)\App\Models\StoreSetting::get('slider_interval', '5000');
                $sliderShowArrows = \App\Models\StoreSetting::get('slider_show_arrows', '1');
                $sliderShowDots = \App\Models\StoreSetting::get('slider_show_dots', '1');
            @endphp
            <section class="hero-section" id="divingemsHeroCarousel" data-autoplay="{{ $sliderAutoplay }}" data-interval="{{ $sliderInterval }}">
                <div class="hero-slides-wrapper">
                    @foreach($activeSlides as $sIdx => $slide)
                        @php
                            $slideBg = !empty($slide->background_image) ? asset($slide->background_image) : asset('images/hero/scorpio-hero.png');
                            $slideBadge = $slide->subtitle ?: ($section->badge_text ?: 'MEANINGFUL PIECES · THOUGHTFULLY CHOSEN');
                            $slideTitle = $slide->title ?: $section->title;
                            $slideDesc = $slide->description ?: $section->subtitle;
                            $slideBtnText = $slide->button_text ?: ($section->button_text ?: 'EXPLORE COLLECTION');
                            $slideBtnLink = $slide->button_link ?: ($section->button_link ?: '/collection/zodiac-bracelets');
                        @endphp
                        <div class="hero-slide {{ $sIdx === 0 ? 'active' : '' }}" data-slide-index="{{ $sIdx }}" style="background-image: linear-gradient(to right, #0E0E0E 0%, #0E0E0E 38%, rgba(14, 14, 14, 0.8) 50%, rgba(14, 14, 14, 0.15) 65%, transparent 75%), url('{{ $slideBg }}');">
                            <div class="container-wide">
                                <div class="hero-grid">
                                    <div class="hero-content">
                                        @if($slideBadge)
                                            <div class="hero-badge">
                                                {{ $slideBadge }}
                                            </div>
                                        @endif

                                        <h1 class="hero-title">{!! nl2br(e($slideTitle)) !!}</h1>

                                        @if(!empty($slide->title_hindi))
                                            <div class="hero-hindi-title">
                                                {{ $slide->title_hindi }}
                                            </div>
                                        @endif

                                        <div class="hero-star-symbol">✦</div>

                                        @if($slideDesc)
                                            <p class="hero-desc">{{ $slideDesc }}</p>
                                        @endif
                                        
                                        <div style="display: flex; gap: 14px; flex-wrap: wrap; align-items: center;">
                                            <a href="{{ $slideBtnLink }}" class="btn-gold">
                                                {{ $slideBtnText }}
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                                    <polyline points="12 5 19 12 12 19"></polyline>
                                                </svg>
                                            </a>

                                            @if(!empty($section->content_data['secondary_button_text']))
                                                <a href="{{ $section->content_data['secondary_button_link'] ?? '/collections' }}" style="display: inline-flex; align-items: center; justify-content: center; padding: 12px 24px; font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #FFF; border: 1px solid rgba(255,255,255,0.4); text-decoration: none; border-radius: 2px; transition: all 0.2s;">
                                                    {{ $section->content_data['secondary_button_text'] }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="hero-visual">
                                        <!-- Hero Scorpio Constellation / Gemstone Visual -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Slider Nav Controls (Prev & Next Arrows) --}}
                @if($activeSlides->count() > 1 && $sliderShowArrows == '1')
                    <button type="button" class="hero-nav-arrow hero-nav-prev" onclick="prevHeroSlide()" aria-label="Previous Slide">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </button>
                    <button type="button" class="hero-nav-arrow hero-nav-next" onclick="nextHeroSlide()" aria-label="Next Slide">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                @endif

                {{-- Luxury Slider Dots / Count --}}
                @if($activeSlides->count() > 1 && $sliderShowDots == '1')
                    <div class="hero-carousel-dots">
                        @foreach($activeSlides as $sIdx => $slide)
                            <button type="button" class="hero-dot {{ $sIdx === 0 ? 'active' : '' }}" onclick="goToHeroSlide({{ $sIdx }})" aria-label="Slide {{ $sIdx + 1 }}">
                                <span class="hero-dot-num">0{{ $sIdx + 1 }}</span>
                                <span class="hero-dot-bar"></span>
                            </button>
                        @endforeach
                    </div>
                @endif
            </section>

        {{-- 2. CIRCULAR CATEGORIES BAR MODULE --}}
        @elseif($section->type === 'circle_categories')
            @if(!empty($section->content_data['marquee_text']))
                <div class="announcement-bar">
                    {{ $section->content_data['marquee_text'] }}
                </div>
            @endif

            <section class="circle-categories-bar">
                <div class="container-wide">
                    @if($section->title)
                        <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 14px;">
                            <div>
                                <h3 style="font-family: var(--font-serif); font-size: 1.6rem; font-weight: 700; color: #141414; margin: 0;">
                                    {{ $section->title }}
                                </h3>
                                @if($section->subtitle)
                                    <p style="font-size: 12px; color: #777; margin: 2px 0 0 0;">{{ $section->subtitle }}</p>
                                @endif
                            </div>
                            @if($section->button_text)
                                <a href="{{ $section->button_link ?: '/collections' }}" style="font-size: 12px; font-weight: 700; color: #8C6426; text-decoration: none;">
                                    {{ $section->button_text }} →
                                </a>
                            @endif
                        </div>
                    @endif

                    <!-- Horizontal Scroll Container with all reference categories -->
                    <div class="circle-categories-scroll">
                        @foreach($circleCategories as $cat)
                            <a href="{{ route('collection.show', $cat->slug) }}" class="circle-category-item">
                                <div class="circle-category-img-wrap">
                                    <img src="{{ $cat->display_image_url }}"
                                         onerror="this.onerror=null;this.src='{{ asset('images/categories/natural-gemstones.png') }}';"
                                         alt="{{ $cat->name }}">
                                </div>
                                <span class="circle-category-title">{{ $cat->name }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>

        {{-- 3. PROMO GRID 4 MODULE --}}
        @elseif($section->type === 'promo_grid_4')
            <section class="promo-grid-4-wrap">
                <div class="container-wide">
                    @if($section->title)
                        <div class="modular-section-header">
                            @if($section->badge_text)
                                <div class="modular-section-badge">{{ $section->badge_text }}</div>
                            @endif
                            <h2 class="modular-section-title">{{ $section->title }}</h2>
                            <div class="modular-section-divider">✦</div>
                            @if($section->subtitle)
                                <p class="modular-section-sub">{{ $section->subtitle }}</p>
                            @endif
                        </div>
                    @endif

                    @php
                        $promoCards = $section->content_data['cards'] ?? [
                            ['title' => 'Festive Divine Hampers', 'tagline' => 'Sacred idols & silver essentials', 'image' => 'images/categories/gold-silver.png', 'link' => '/collection/festive-collection'],
                            ['title' => 'Wealth & Prosperity Sets', 'tagline' => 'Pyrite, Citrine & Green Aventurine', 'image' => 'images/categories/natural-gemstones.png', 'link' => '/collection/money-magnet-collection'],
                            ['title' => 'Healing Corner Crystals', 'tagline' => 'Raw geodes, wands & pyramids', 'image' => 'images/categories/sacred-essentials.png', 'link' => '/collection/raw-crystals'],
                            ['title' => 'Sacred Zodiac Talismans', 'tagline' => 'Astrologically tuned gemstones', 'image' => 'images/categories/zodiac-bracelets.png', 'link' => '/collection/zodiac-bracelets'],
                        ];
                        $sliderAutoplay = $section->content_data['autoplay'] ?? true;
                        $sliderInterval = $section->content_data['interval'] ?? 4500;
                    @endphp

                    <div class="promo-slider-container" id="promoSliderContainer_{{ $section->id }}" data-autoplay="{{ $sliderAutoplay ? '1' : '0' }}" data-interval="{{ $sliderInterval }}">
                        <button type="button" class="promo-slider-nav-btn promo-nav-prev" onclick="window.movePromoSlider_{{ $section->id }} && window.movePromoSlider_{{ $section->id }}(-1)" aria-label="Previous Slide">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        </button>

                        <div class="promo-slider-viewport" id="promoSliderViewport_{{ $section->id }}">
                            <div class="promo-slider-track" id="promoSliderTrack_{{ $section->id }}">
                                @foreach($promoCards as $card)
                                    <div class="promo-slide-item">
                                        <a href="{{ $card['link'] ?? '/collections' }}" class="promo-card">
                                            <img src="{{ asset($card['image']) }}" alt="{{ $card['title'] }}" loading="lazy">
                                            <div class="promo-card-overlay">
                                                <span class="promo-card-tag">{{ $card['tagline'] }}</span>
                                                <h3 class="promo-card-title">{{ $card['title'] }}</h3>
                                                <span class="promo-card-link-hint">Explore Edition →</span>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <button type="button" class="promo-slider-nav-btn promo-nav-next" onclick="window.movePromoSlider_{{ $section->id }} && window.movePromoSlider_{{ $section->id }}(1)" aria-label="Next Slide">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                    </div>

                    <div class="promo-slider-dots" id="promoSliderDots_{{ $section->id }}"></div>
                </div>
            </section>

        {{-- 4 & 5. PRODUCT GRIDS (4 COLUMNS / 3 COLUMNS) --}}
        @elseif(in_array($section->type, ['product_grid_4', 'product_grid_3']))
            <section class="modular-products-wrap">
                <div class="container-wide">
                    <div class="modular-section-header">
                        @if($section->badge_text)
                            <div class="modular-section-badge">{{ $section->badge_text }}</div>
                        @endif
                        <h2 class="modular-section-title">{{ $section->title }}</h2>
                        <div class="modular-section-divider">✦</div>
                        @if($section->subtitle)
                            <p class="modular-section-sub">{{ $section->subtitle }}</p>
                        @endif
                        @if($section->button_text)
                            <div class="modular-section-action">
                                <a href="{{ $section->button_link ?: ($section->category ? route('collection.show', $section->category->slug) : '/collections') }}" class="modular-section-link">
                                    {{ $section->button_text }}
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="{{ $section->columns == 3 ? 'products-grid-3' : 'products-grid-4' }}">
                        @foreach($section->loaded_products ?? [] as $product)
                            <div class="modular-product-card">
                                @if($loop->first || $loop->iteration == 4)
                                    <span class="modular-card-badge">{{ $loop->first ? '★ BEST VALUE' : '-20% OFF' }}</span>
                                @endif

                                <div class="modular-card-img-wrap">
                                    <a href="{{ route('products.show', $product->slug) }}">
                                        @if($product->primaryImage)
                                            <img src="{{ asset($product->primaryImage->image_path) }}" alt="{{ $product->name }}">
                                        @else
                                            <img src="{{ asset('images/products/scorpio-bracelet-main.png') }}" alt="{{ $product->name }}">
                                        @endif
                                    </a>
                                </div>

                                <div class="modular-card-body">
                                    <div class="modular-card-rating">★★★★★ (5.0)</div>
                                    <h3 class="modular-card-title">
                                        <a href="{{ route('products.show', $product->slug) }}">
                                            {{ $product->name }}
                                        </a>
                                    </h3>

                                    <div class="modular-card-price-row">
                                        @if($product->price_type === 'on_request' || is_null($product->price))
                                            <span class="modular-card-price-request">Price on request</span>
                                        @else
                                            <span class="modular-card-price" style="font-size: 1.45rem; font-weight: 700; color: #141414;">{{ $product->formatted_price }}</span>
                                            @if($product->has_discount)
                                                <span style="font-size: 1rem; color: #8A8175; text-decoration: line-through; font-weight: 500; margin-left: 4px;">
                                                    ₹{{ number_format($product->price, 0) }}
                                                </span>
                                                <span style="font-size: 0.85rem; font-weight: 800; color: #FFFFFF; background: linear-gradient(135deg, #B91C1C 0%, #DC2626 100%); padding: 4px 10px; border-radius: 5px; letter-spacing: 0.04em; box-shadow: 0 2px 6px rgba(185, 28, 28, 0.28); white-space: nowrap; display: inline-block; margin-left: 4px;">
                                                    {{ $product->discount_percent }}% OFF
                                                </span>
                                            @endif
                                        @endif
                                    </div>

                                    @if($product->price_type === 'on_request' || is_null($product->price))
                                        <a href="{{ route('products.show', $product->slug) }}" class="modular-card-cta">
                                            VIEW DETAILS →
                                        </a>
                                    @else
                                        <form action="{{ route('cart.add') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="modular-card-cta" style="width: 100%;">
                                                ADD TO BAG
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

        {{-- 6. EXCLUSIVE GEMSTONES ON CRIMSON SILK --}}
        @elseif($section->type === 'exclusive_gemstones')
            <section class="exclusive-gemstones-section">
                <div class="container-wide">
                    <div class="modular-section-header">
                        @if($section->badge_text)
                            <div class="modular-section-badge">{{ $section->badge_text }}</div>
                        @endif
                        <h2 class="modular-section-title">{{ $section->title }}</h2>
                        <div class="modular-section-divider">✦</div>
                        @if($section->subtitle)
                            <p class="modular-section-sub">{{ $section->subtitle }}</p>
                        @endif
                    </div>

                    <div class="products-grid-4">
                        @foreach($section->loaded_products ?? [] as $product)
                            <div class="modular-product-card exclusive-card">
                                <span class="modular-card-badge" style="background: #A67C37; color: #141414; font-weight: 800;">
                                    LAB CERTIFIED
                                </span>

                                <div class="modular-card-img-wrap" style="background: #250509;">
                                    <a href="{{ route('products.show', $product->slug) }}">
                                        @if($product->primaryImage)
                                            <img src="{{ asset($product->primaryImage->image_path) }}" alt="{{ $product->name }}">
                                        @else
                                            <img src="{{ asset('images/categories/natural-gemstones.png') }}" alt="{{ $product->name }}">
                                        @endif
                                    </a>
                                </div>

                                <div class="modular-card-body">
                                    <div class="modular-card-rating" style="color: #FFE082;">★★★★★ (CGL Certified)</div>
                                    <h3 class="modular-card-title">
                                        <a href="{{ route('products.show', $product->slug) }}">
                                            {{ $product->name }}
                                        </a>
                                    </h3>

                                    <div class="modular-card-price-row">
                                        @if($product->price_type === 'on_request' || is_null($product->price))
                                            <span class="modular-card-price-request">Price on request</span>
                                        @else
                                            <span class="modular-card-price" style="font-size: 1.45rem; font-weight: 700; color: #141414;">{{ $product->formatted_price }}</span>
                                            @if($product->has_discount)
                                                <span style="font-size: 1rem; color: #8A8175; text-decoration: line-through; font-weight: 500; margin-left: 4px;">
                                                    ₹{{ number_format($product->price, 0) }}
                                                </span>
                                                <span style="font-size: 0.85rem; font-weight: 800; color: #FFFFFF; background: linear-gradient(135deg, #B91C1C 0%, #DC2626 100%); padding: 4px 10px; border-radius: 5px; letter-spacing: 0.04em; box-shadow: 0 2px 6px rgba(185, 28, 28, 0.28); white-space: nowrap; display: inline-block; margin-left: 4px;">
                                                    {{ $product->discount_percent }}% OFF
                                                </span>
                                            @endif
                                        @endif
                                    </div>

                                    <a href="{{ route('products.show', $product->slug) }}" class="modular-card-cta" style="background: #A67C37; color: #141414; border: 1px solid #FFE082;">
                                        ENQUIRE / VIEW →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

        {{-- 7. SPLIT ZODIAC FEATURE BANNER --}}
        @elseif($section->type === 'split_banner')
            <section class="split-banner-wrap">
                <div class="container-wide">
                    <div class="split-banner-grid">
                        <div>
                            @if($section->badge_text)
                                <div class="split-banner-badge">{{ $section->badge_text }}</div>
                            @endif
                            <h2 class="split-banner-title">{{ $section->title }}</h2>
                            
                            <ul class="split-banner-bullets">
                                @foreach($section->content_data['bullets'] ?? [] as $bullet)
                                    <li>{{ $bullet }}</li>
                                @endforeach
                            </ul>

                            <a href="{{ $section->button_link ?: route('collection.show', 'zodiac-bracelets') }}" class="btn-gold">
                                {{ $section->button_text ?: 'FIND YOUR ZODIAC CRYSTAL' }} →
                            </a>
                        </div>

                        <div class="split-banner-visual">
                            <img src="{{ asset($section->content_data['image'] ?? 'images/blog/home-zodiac-bracelets.png') }}" alt="Zodiac Bracelets Circle">
                        </div>
                    </div>
                </div>
            </section>

        {{-- 8. TRUST BADGES STRIP & RUNNING SLIDER --}}
        @elseif($section->type === 'trust_strip')
            @php
                $trustMotion = \App\Models\StoreSetting::get('trust_motion_mode', 'marquee');
                $tickerSpeed = (int)\App\Models\StoreSetting::get('trust_ticker_speed', '26');
                $pauseOnHover = \App\Models\StoreSetting::get('trust_pause_on_hover', '1') == '1';
                $badgesList = $section->content_data['badges'] ?? [
                    ['icon' => '💎', 'title' => '100% Certified Natural', 'desc' => 'Cambay Gem Lab tested & verified'],
                    ['icon' => '✨', 'title' => 'Energized by Experts', 'desc' => 'Vedic mantra cleansed before dispatch'],
                    ['icon' => '📦', 'title' => 'Free Express Delivery', 'desc' => 'Insured courier across India on ₹2000+'],
                    ['icon' => '🛡️', 'title' => 'Authenticity Guarantee', 'desc' => 'Lifetime purity & 7-day hassle-free returns']
                ];

                $statPatrons = \App\Models\StoreSetting::get('trust_stat_patrons', '15,000+');
                $statRating = \App\Models\StoreSetting::get('trust_stat_rating', '4.9/5 ★');
                $statLegacy = \App\Models\StoreSetting::get('trust_stat_legacy', '12+ Years Offline');
                $statCertified = \App\Models\StoreSetting::get('trust_stat_certified', '100% Lab Tested');
            @endphp
            <section class="trust-strip-wrap" style="position: relative; overflow: hidden;">
                @if($section->badge_text || $section->title)
                    <div class="container-wide" style="margin-bottom: 18px; text-align: center;">
                        @if($section->badge_text)
                            <div class="modular-section-badge" style="margin-bottom: 4px;">{{ $section->badge_text }}</div>
                        @endif
                        @if($section->title)
                            <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.8rem; margin: 0; color: #141414;">{{ $section->title }}</h2>
                        @endif
                        @if($section->subtitle)
                            <p style="font-size: 13px; color: #78716C; margin: 4px 0 0 0;">{{ $section->subtitle }}</p>
                        @endif
                    </div>
                @endif

                @if($trustMotion === 'marquee')
                    <!-- Continuous Infinite Running Marquee Slider (चलने वाला स्लाइडर) -->
                    <div class="trust-marquee-container">
                        <div class="trust-marquee-track {{ $pauseOnHover ? 'pause-on-hover' : '' }}" style="animation-duration: {{ $tickerSpeed }}s;">
                            @for($i = 0; $i < 2; $i++)
                                @foreach($badgesList as $badge)
                                    <div class="trust-badge-pill">
                                        <div class="trust-icon-box">{{ $badge['icon'] }}</div>
                                        <div class="trust-text-box">
                                            <h4>{{ $badge['title'] }}</h4>
                                            <p>{{ $badge['desc'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            @endfor
                        </div>
                    </div>
                @else
                    <!-- Static 4-Column Luxury Grid -->
                    <div class="container-wide">
                        <div class="trust-grid">
                            @foreach($badgesList as $badge)
                                <div class="trust-item">
                                    <div class="trust-icon-box">{{ $badge['icon'] }}</div>
                                    <div class="trust-text-box">
                                        <h4>{{ $badge['title'] }}</h4>
                                        <p>{{ $badge['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Trust Metrics Quick Strip -->
                <div class="container-wide" style="margin-top: 18px; padding-top: 14px; border-top: 1px dashed rgba(212, 175, 55, 0.4); display: flex; justify-content: center; align-items: center; gap: 30px; flex-wrap: wrap; font-size: 12px; color: #78716C;">
                    <div><strong style="color: #141414;">{{ $statPatrons }}</strong> Blessed Patrons</div>
                    <span style="color: #D4AF37;">•</span>
                    <div><strong style="color: #141414;">{{ $statRating }}</strong> Verified Satisfaction</div>
                    <span style="color: #D4AF37;">•</span>
                    <div><strong style="color: #141414;">{{ $statLegacy }}</strong> Heritage</div>
                    <span style="color: #D4AF37;">•</span>
                    <div><strong style="color: #141414;">{{ $statCertified }}</strong> Cambay Lab Stones</div>
                </div>
            </section>

        {{-- 9. ASYMMETRIC MULTI-RATIO BENTO GRID (MONEY MAGNET COLLECTION) --}}
        @elseif($section->type === 'bento_grid')
            <section class="bento-section-wrap">
                <div class="container-wide">
                    <div class="modular-section-header">
                        @if($section->badge_text)
                            <div class="modular-section-badge">{{ $section->badge_text }}</div>
                        @endif
                        <h2 class="modular-section-title">{{ $section->title }}</h2>
                        <div class="modular-section-divider">✦</div>
                        @if($section->subtitle)
                            <p class="modular-section-sub">{{ $section->subtitle }}</p>
                        @endif
                    </div>

                    <!-- Top Row: Asymmetric 3 columns -->
                    <div class="bento-top-row">
                        <!-- Left: Tall Card (Power Pen) -->
                        <div class="bento-card-tall">
                            <img src="{{ asset($section->content_data['power_pen_image'] ?? 'images/blog/article-closer-look-details.png') }}" alt="Power Pen">
                            <div class="bento-card-overlay-bottom">
                                <span style="font-size: 10px; font-weight: 700; color: #D4AF37; letter-spacing: 1.5px; text-transform: uppercase;">MANIFEST WHILE WRITING</span>
                                <h3 style="font-family: var(--font-serif); font-size: 24px; color: #FFF; margin: 4px 0 8px 0;">
                                    {{ $section->content_data['power_pen_title'] ?? 'The Power Pen' }}
                                </h3>
                                <p style="font-size: 12px; color: #DDD; margin: 0 0 14px 0;">
                                    {{ $section->content_data['power_pen_subtitle'] ?? 'Natural gemstones embedded inside an elegant metallic writing instrument.' }}
                                </p>
                                <a href="/collection/money-magnet-collection" style="color: #D4AF37; font-size: 12px; font-weight: 700; text-decoration: none;">
                                    EXPLORE POWER PEN →
                                </a>
                            </div>
                        </div>

                        <!-- Center: Writing Ritual Square Card -->
                        <div class="bento-card-square">
                            <img src="{{ asset($section->content_data['writing_ritual_image'] ?? 'images/blog/home-guide-gemstones.png') }}" alt="Writing Ritual">
                            <div class="bento-card-overlay-bottom">
                                <span style="font-size: 10px; font-weight: 700; color: #D4AF37; letter-spacing: 1px;">SACRED SCRIPTURE</span>
                                <h4 style="font-family: var(--font-serif); font-size: 20px; color: #FFF; margin: 4px 0;">
                                    Abundance Affirmations
                                </h4>
                            </div>
                        </div>

                        <!-- Right: Orgone Pyramid Square Card -->
                        <div class="bento-card-square">
                            <img src="{{ asset($section->content_data['pyramid_ritual_image'] ?? 'images/categories/sacred-essentials.png') }}" alt="Sacred Pyramid">
                            <div class="bento-card-overlay-bottom">
                                <span style="font-size: 10px; font-weight: 700; color: #D4AF37; letter-spacing: 1px;">ENERGY AMPLIFIER</span>
                                <h4 style="font-family: var(--font-serif); font-size: 20px; color: #FFF; margin: 4px 0;">
                                    Orgone Pyramid Harmony
                                </h4>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Row: Large Wide Banner -->
                    <div class="bento-bottom-banner">
                        <div class="bento-banner-content">
                            <div style="font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #8A6418; margin-bottom: 8px;">
                                COMPLETE ABUNDANCE SET
                            </div>
                            <h3 style="font-family: var(--font-serif); font-size: 2.2rem; font-weight: 700; color: #141414; margin: 0 0 12px 0;">
                                {{ $section->content_data['main_banner_title'] ?? 'MONEY MAGNET COLLECTION' }}
                            </h3>
                            <p style="font-size: 14px; color: #555; line-height: 1.5; margin: 0 0 20px 0; max-width: 480px;">
                                {{ $section->content_data['main_banner_desc'] ?? 'A sacred synergy of 7-Chakra gemstone tree, energized pyramid, crystal mala, bracelet and manifestation power pen.' }}
                            </p>
                            <a href="{{ $section->content_data['main_banner_link'] ?? '/collection/money-magnet-collection' }}" class="btn-gold" style="display: inline-block;">
                                SHOP MONEY MAGNET SET →
                            </a>
                        </div>
                        <img class="bento-banner-img" src="{{ asset($section->content_data['main_banner_image'] ?? 'images/categories/natural-gemstones.png') }}" alt="Money Magnet Tree and Set">
                    </div>
                </div>
            </section>

        {{-- 10. REELS & VIDEO STORIES STRIP --}}
        @elseif($section->type === 'reels_strip')
            <section class="reels-section-wrap">
                <div class="container-wide">
                    <div class="modular-section-header">
                        @if($section->badge_text)
                            <div class="modular-section-badge" style="color: #D4AF37;">{{ $section->badge_text }}</div>
                        @endif
                        <h2 class="modular-section-title">{{ $section->title }}</h2>
                        <div class="modular-section-divider">✦</div>
                        @if($section->subtitle)
                            <p class="modular-section-sub">{{ $section->subtitle }}</p>
                        @endif
                    </div>

                    <div class="reels-grid-5">
                        @foreach($section->content_data['reels'] ?? [] as $reel)
                            <a href="{{ $reel['link'] ?? 'https://instagram.com/divingems' }}" target="_blank" class="reel-card">
                                <img src="{{ asset($reel['image']) }}" alt="{{ $reel['title'] }}">
                                <div class="reel-overlay">
                                    <span class="reel-views-badge">👁️ {{ $reel['views'] }}</span>
                                    <div class="reel-play-btn">▶</div>
                                    <div class="reel-caption">{{ $reel['title'] }}</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>

        {{-- 11. YANTRAS & SACRED FRAMES MODULE --}}
        @elseif($section->type === 'yantras_grid')
            <section class="modular-products-wrap" style="background: #FDF9F0;">
                <div class="container-wide">
                    <div class="modular-section-header">
                        @if($section->badge_text)
                            <div class="modular-section-badge">{{ $section->badge_text }}</div>
                        @endif
                        <h2 class="modular-section-title">{{ $section->title }}</h2>
                        <div class="modular-section-divider">✦</div>
                        @if($section->subtitle)
                            <p class="modular-section-sub">{{ $section->subtitle }}</p>
                        @endif
                    </div>

                    <div class="products-grid-4">
                        @foreach($section->loaded_products ?? [] as $product)
                            <div class="modular-product-card" style="border-color: #E6D8BA;">
                                <div class="modular-card-img-wrap">
                                    <a href="{{ route('products.show', $product->slug) }}">
                                        @if($product->primaryImage)
                                            <img src="{{ asset($product->primaryImage->image_path) }}" alt="{{ $product->name }}">
                                        @else
                                            <img src="{{ asset('images/categories/gold-silver.png') }}" alt="{{ $product->name }}">
                                        @endif
                                    </a>
                                </div>
                                <div class="modular-card-body">
                                    <div class="modular-card-rating">★★★★★ (24K Gold Plated)</div>
                                    <h3 class="modular-card-title">
                                        <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                                    </h3>
                                    <div class="modular-card-price-row">
                                        <span class="modular-card-price" style="font-size: 1.45rem; font-weight: 700; color: #141414;">{{ $product->price ? $product->formatted_price : '₹2,950' }}</span>
                                        @if($product->has_discount)
                                            <span style="font-size: 1rem; color: #8A8175; text-decoration: line-through; font-weight: 500; margin-left: 4px;">
                                                ₹{{ number_format($product->price, 0) }}
                                            </span>
                                            <span style="font-size: 0.85rem; font-weight: 800; color: #FFFFFF; background: linear-gradient(135deg, #B91C1C 0%, #DC2626 100%); padding: 4px 10px; border-radius: 5px; letter-spacing: 0.04em; box-shadow: 0 2px 6px rgba(185, 28, 28, 0.28); white-space: nowrap; display: inline-block; margin-left: 4px;">
                                                {{ $product->discount_percent }}% OFF
                                            </span>
                                        @endif
                                    </div>
                                    <a href="{{ route('products.show', $product->slug) }}" class="modular-card-cta">
                                        VIEW SACRED FRAME →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

        {{-- 12. FULL WIDTH DECOR STORY MASTER BANNER --}}
        @elseif($section->type === 'full_banner')
            <section class="decor-master-banner">
                <img class="decor-banner-bg" src="{{ asset($section->content_data['image'] ?? 'images/blog/home-peaceful-ritual.png') }}" alt="Decor Banner">
                <div class="container-wide">
                    <div class="decor-banner-inner">
                        @if($section->badge_text)
                            <div style="font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #D4AF37; margin-bottom: 8px;">
                                {{ $section->badge_text }}
                            </div>
                        @endif
                        <h2 class="decor-banner-title">{{ $section->title }}</h2>
                        <p style="font-size: 15px; color: #DDD; line-height: 1.6; margin: 0;">
                            {{ $section->subtitle }}
                        </p>

                        <div class="decor-banner-features">
                            @foreach($section->content_data['features'] ?? ['Natural Gemstones', 'Cleansed & Blessed', 'Artisan Handcrafted', 'Vastu Aligned'] as $feature)
                                <div class="decor-feature-pill">✦ {{ $feature }}</div>
                            @endforeach
                        </div>

                        <a href="{{ $section->button_link ?: '/collections' }}" class="btn-gold" style="display: inline-block;">
                            {{ $section->button_text ?: 'SHOP DECOR COLLECTION' }} →
                        </a>
                    </div>
                </div>
            </section>

        {{-- 13. CUSTOMER TESTIMONIALS MODULE --}}
        @elseif($section->type === 'testimonials')
            <section class="testimonials-section-wrap">
                <div class="container-wide">
                    <div class="modular-section-header">
                        @if($section->badge_text)
                            <div class="modular-section-badge">{{ $section->badge_text }}</div>
                        @endif
                        <h2 class="modular-section-title">{{ $section->title }}</h2>
                        <div class="modular-section-divider">✦</div>
                        @if($section->subtitle)
                            <p class="modular-section-sub">{{ $section->subtitle }}</p>
                        @endif
                    </div>

                    <div class="testimonials-grid-2">
                        @foreach($section->content_data['reviews'] ?? [] as $review)
                            <div class="testimonial-card">
                                <div class="testimonial-stars">★★★★★</div>
                                <h4 style="font-family: var(--font-serif); font-size: 19px; font-weight: 700; color: #141414; margin: 0 0 10px 0;">
                                    "{{ $review['title'] }}"
                                </h4>
                                <p class="testimonial-quote">
                                    {{ $review['quote'] }}
                                </p>
                                <div class="testimonial-author-row">
                                    <img class="testimonial-author-avatar" src="{{ asset($review['image'] ?? 'images/blog/article-choosing-piece.png') }}" alt="{{ $review['author'] }}">
                                    <div>
                                        <div class="testimonial-author-name">
                                            {{ $review['author'] }}
                                            <span style="font-size: 11px; color: #2E7D32; font-weight: 600; margin-left: 6px;">✓ Verified Buyer</span>
                                        </div>
                                        <div class="testimonial-author-loc">{{ $review['location'] }} • {{ $review['product'] }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

        {{-- 14. JOURNAL & SACRED WISDOM MODULE --}}
        @elseif($section->type === 'journal_grid')
            <section class="journal-previews-section">
                <div class="container-wide">
                    <div class="modular-section-header">
                        @if($section->badge_text)
                            <div class="modular-section-badge">{{ $section->badge_text }}</div>
                        @endif
                        <h2 class="modular-section-title">{{ $section->title }}</h2>
                        <div class="modular-section-divider">✦</div>
                        @if($section->subtitle)
                            <p class="modular-section-sub">{{ $section->subtitle }}</p>
                        @endif
                    </div>

                    <div class="journal-previews-grid">
                        @foreach($journalArticles as $article)
                            <article class="journal-preview-card">
                                <a href="{{ route('journal.show', $article->slug) }}" class="journal-preview-thumb">
                                    <img src="{{ asset($article->featured_image ?: 'images/blog/home-guide-gemstones.png') }}" alt="{{ $article->title }}">
                                </a>
                                <h3 class="journal-preview-title">
                                    <a href="{{ route('journal.show', $article->slug) }}">{{ $article->title }}</a>
                                </h3>
                                <a href="{{ route('journal.show', $article->slug) }}" class="read-article-link">Read Article →</a>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

        {{-- 12. ABOUT INTRO & PILLARS MODULE --}}
        @elseif($section->type === 'about_intro')
            <section class="modular-section" style="background: #FAF7F2; padding: 70px 0; border-top: 1px solid #EAE0CE; border-bottom: 1px solid #EAE0CE;">
                <div class="container-wide">
                    <div class="modular-section-header" style="max-width: 820px; margin: 0 auto 40px auto; text-align: center;">
                        <div class="modular-section-badge">{{ $section->badge_text ?: 'ABOUT DIVINGEMS' }}</div>
                        <h2 class="modular-section-title">{{ $section->title ?: 'Meaningful Pieces. Thoughtfully Chosen.' }}</h2>
                        <div class="modular-section-divider">✦</div>
                        <p class="modular-section-sub" style="font-size: 1.05rem; line-height: 1.8; color: #4A4641; margin-top: 16px;">
                            {{ $section->content_data['intro_text'] ?? ($section->subtitle ?: 'DIVINGEMS brings together crystals, gemstones and spiritual essentials with the care of an experienced offline business and the convenience of online shopping. Explore crystal bracelets, sacred malas, Vastu items, Feng Shui accessories and thoughtful spiritual gifts. We value clear product descriptions, material transparency and laboratory documentation where specified. Whether you are choosing something for yourself, your home or a loved one, our aim is to make the experience informed, personal and easy to navigate.') }}
                        </p>
                    </div>

                    <!-- 4 Pillars Grid (Why Choose Us) -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px; margin-bottom: 40px;">
                        <div style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; padding: 28px 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
                            <div style="font-size: 24px; margin-bottom: 12px; color: #A67C37;">🏛️</div>
                            <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.3rem; font-weight: 700; color: #141414; margin: 0 0 8px 0;">
                                Experience Behind the Store
                            </h3>
                            <p style="font-size: 0.9rem; line-height: 1.65; color: #5C564F; margin: 0;">
                                Our online journey grows from an established background in offline business and customer service.
                            </p>
                        </div>

                        <div style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; padding: 28px 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
                            <div style="font-size: 24px; margin-bottom: 12px; color: #A67C37;">✨</div>
                            <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.3rem; font-weight: 700; color: #141414; margin: 0 0 8px 0;">
                                A Considered Collection
                            </h3>
                            <p style="font-size: 0.9rem; line-height: 1.65; color: #5C564F; margin: 0;">
                                Explore bracelets, malas, gemstones, Vastu items, Feng Shui accessories and spiritual gifts in one place.
                            </p>
                        </div>

                        <div style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; padding: 28px 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
                            <div style="font-size: 24px; margin-bottom: 12px; color: #A67C37;">🔍</div>
                            <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.3rem; font-weight: 700; color: #141414; margin: 0 0 8px 0;">
                                Product Info That Matters
                            </h3>
                            <p style="font-size: 0.9rem; line-height: 1.65; color: #5C564F; margin: 0;">
                                Choose with attention to materials, measurements, finish and the documentation offered for the specific product.
                            </p>
                        </div>

                        <div style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; padding: 28px 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
                            <div style="font-size: 24px; margin-bottom: 12px; color: #A67C37;">📜</div>
                            <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.3rem; font-weight: 700; color: #141414; margin: 0 0 8px 0;">
                                Certification Where Specified
                            </h3>
                            <p style="font-size: 0.9rem; line-height: 1.65; color: #5C564F; margin: 0;">
                                Laboratory-certified products are identified individually. Review report details and inclusions on each listing.
                            </p>
                        </div>
                    </div>

                    <div style="text-align: center;">
                        <a href="{{ route('about') }}" class="btn-gold" style="display: inline-flex; align-items: center; gap: 8px;">
                            <span>Read Our Full Story</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </section>
        @endif

    @endforeach

    <!-- DIVINGEMS Sacred Vedic Mission, Vision & Diamond Showcase -->
    @include('partials.mission_vision_showcase')

    <!-- Newsletter Bar matching approved design -->
    <section class="newsletter-strip">
        <div class="container-wide newsletter-strip-inner">
            <div class="newsletter-strip-content">
                <h3 class="newsletter-strip-title">Stay Connected</h3>
                <p class="newsletter-strip-desc">Get collection updates, new arrivals and mindful stories from DIVINGEMS.</p>
            </div>
            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-strip-form">
                @csrf
                <input type="email" name="email" placeholder="Enter your email address" required class="newsletter-strip-input">
                <button type="submit" class="newsletter-strip-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            </form>
        </div>
    </section>

    {{-- Frontend Hero Carousel Controls Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const carousel = document.getElementById('divingemsHeroCarousel');
            if (!carousel) return;

            const wrapper = carousel.querySelector('.hero-slides-wrapper');
            const slides = carousel.querySelectorAll('.hero-slide');
            const dots = carousel.querySelectorAll('.hero-dot');
            if (slides.length <= 1) return;

            let currentIndex = 0;
            let slideTimer = null;
            const autoplay = carousel.getAttribute('data-autoplay') !== '0';
            const interval = parseInt(carousel.getAttribute('data-interval')) || 5000;

            function showSlide(index) {
                if (index < 0) index = slides.length - 1;
                if (index >= slides.length) index = 0;

                if (wrapper) {
                    wrapper.style.transform = 'translateX(-' + (index * 100) + '%)';
                }

                slides.forEach((slide, i) => {
                    slide.classList.toggle('active', i === index);
                });

                dots.forEach((dot, i) => {
                    dot.classList.toggle('active', i === index);
                });

                currentIndex = index;
            }

            window.nextHeroSlide = function() {
                showSlide(currentIndex + 1);
                resetTimer();
            };

            window.prevHeroSlide = function() {
                showSlide(currentIndex - 1);
                resetTimer();
            };

            window.goToHeroSlide = function(idx) {
                showSlide(idx);
                resetTimer();
            };

            function startTimer() {
                if (!autoplay) return;
                slideTimer = setInterval(() => {
                    showSlide(currentIndex + 1);
                }, interval);
            }

            function resetTimer() {
                if (slideTimer) clearInterval(slideTimer);
                startTimer();
            }

            carousel.addEventListener('mouseenter', () => {
                if (slideTimer) clearInterval(slideTimer);
            });

            carousel.addEventListener('mouseleave', () => {
                startTimer();
            });

            // Touch swipe support for mobile
            let touchStartX = 0;
            let touchEndX = 0;
            carousel.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });

            carousel.addEventListener('touchend', (e) => {
                touchEndX = e.changedTouches[0].screenX;
                if (touchStartX - touchEndX > 50) {
                    nextHeroSlide();
                } else if (touchEndX - touchStartX > 50) {
                    prevHeroSlide();
                }
            }, { passive: true });

            startTimer();
        });
    </script>

    {{-- Frontend Curated Editions Slider Controller --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.promo-slider-container').forEach(function(container) {
                const sectionIdMatch = container.id.match(/\d+/);
                const sectionId = sectionIdMatch ? sectionIdMatch[0] : '';
                const viewport = container.querySelector('.promo-slider-viewport');
                const track = container.querySelector('.promo-slider-track');
                const prevBtn = container.querySelector('.promo-nav-prev');
                const nextBtn = container.querySelector('.promo-nav-next');
                const dotsContainer = document.getElementById('promoSliderDots_' + sectionId);

                if (!viewport || !track) return;

                const items = track.querySelectorAll('.promo-slide-item');
                const totalItems = items.length;
                if (totalItems <= 1) {
                    if (prevBtn) prevBtn.style.display = 'none';
                    if (nextBtn) nextBtn.style.display = 'none';
                    return;
                }

                let currentIndex = 0;
                let autoTimer = null;
                const isAutoplay = container.getAttribute('data-autoplay') !== '0';
                const interval = parseInt(container.getAttribute('data-interval'), 10) || 4500;

                function getVisibleCount() {
                    const w = window.innerWidth;
                    if (w <= 600) return 1;
                    if (w <= 900) return 2;
                    if (w <= 1199) return 3;
                    return 4;
                }

                function getMaxIndex() {
                    const visible = getVisibleCount();
                    return Math.max(0, totalItems - visible);
                }

                function getStep() {
                    if (!items[0]) return 0;
                    const itemWidth = items[0].getBoundingClientRect().width;
                    const gap = parseFloat(window.getComputedStyle(track).gap) || 20;
                    return itemWidth + gap;
                }

                function createDots() {
                    if (!dotsContainer) return;
                    dotsContainer.innerHTML = '';
                    const maxIdx = getMaxIndex();
                    for (let i = 0; i <= maxIdx; i++) {
                        const dot = document.createElement('button');
                        dot.type = 'button';
                        dot.className = 'promo-dot' + (i === currentIndex ? ' active' : '');
                        dot.setAttribute('aria-label', 'Go to curated edition ' + (i + 1));
                        dot.addEventListener('click', function(e) {
                            e.preventDefault();
                            goToSlide(i);
                            resetAutoplay();
                        });
                        dotsContainer.appendChild(dot);
                    }
                }

                function updateDots() {
                    if (!dotsContainer) return;
                    const dots = dotsContainer.querySelectorAll('.promo-dot');
                    dots.forEach((dot, idx) => {
                        dot.classList.toggle('active', idx === currentIndex);
                    });
                }

                function goToSlide(index) {
                    const maxIdx = getMaxIndex();
                    if (index < 0) {
                        index = maxIdx;
                    } else if (index > maxIdx) {
                        index = 0;
                    }
                    currentIndex = index;

                    const step = getStep();
                    track.style.transform = 'translateX(-' + Math.round(currentIndex * step) + 'px)';
                    updateDots();
                }

                function moveSlide(direction) {
                    goToSlide(currentIndex + direction);
                    resetAutoplay();
                }

                if (sectionId) {
                    window['movePromoSlider_' + sectionId] = moveSlide;
                }

                function startAutoplay() {
                    if (!isAutoplay) return;
                    if (autoTimer) clearInterval(autoTimer);
                    autoTimer = setInterval(function() {
                        const maxIdx = getMaxIndex();
                        if (currentIndex >= maxIdx) {
                            goToSlide(0);
                        } else {
                            goToSlide(currentIndex + 1);
                        }
                    }, interval);
                }

                function resetAutoplay() {
                    if (autoTimer) clearInterval(autoTimer);
                    startAutoplay();
                }

                container.addEventListener('mouseenter', function() {
                    if (autoTimer) clearInterval(autoTimer);
                });

                container.addEventListener('mouseleave', function() {
                    startAutoplay();
                });

                // Touch swipe support for mobile & tablet
                let touchStartX = 0;
                let touchMoved = false;

                viewport.addEventListener('touchstart', function(e) {
                    touchStartX = e.touches[0].clientX;
                    touchMoved = false;
                    if (autoTimer) clearInterval(autoTimer);
                }, { passive: true });

                viewport.addEventListener('touchmove', function(e) {
                    const currentX = e.touches[0].clientX;
                    if (Math.abs(currentX - touchStartX) > 10) {
                        touchMoved = true;
                    }
                }, { passive: true });

                viewport.addEventListener('touchend', function(e) {
                    const endX = e.changedTouches[0].clientX;
                    const diff = endX - touchStartX;
                    if (Math.abs(diff) > 40) {
                        if (diff < 0) {
                            moveSlide(1);
                        } else {
                            moveSlide(-1);
                        }
                    } else {
                        startAutoplay();
                    }
                }, { passive: true });

                // Mouse drag support for desktop
                let mouseStartX = 0;
                let isMouseDown = false;
                let hasDragged = false;

                viewport.addEventListener('mousedown', function(e) {
                    if (e.button !== 0) return;
                    isMouseDown = true;
                    hasDragged = false;
                    mouseStartX = e.clientX;
                    viewport.classList.add('is-dragging');
                    if (autoTimer) clearInterval(autoTimer);
                });

                window.addEventListener('mousemove', function(e) {
                    if (!isMouseDown) return;
                    if (Math.abs(e.clientX - mouseStartX) > 8) {
                        hasDragged = true;
                    }
                });

                window.addEventListener('mouseup', function(e) {
                    if (!isMouseDown) return;
                    isMouseDown = false;
                    viewport.classList.remove('is-dragging');
                    const diff = e.clientX - mouseStartX;
                    if (hasDragged && Math.abs(diff) > 45) {
                        if (diff < 0) {
                            moveSlide(1);
                        } else {
                            moveSlide(-1);
                        }
                    } else {
                        startAutoplay();
                    }
                });

                // Suppress click navigation if user was dragging
                viewport.querySelectorAll('a').forEach(function(link) {
                    link.addEventListener('click', function(e) {
                        if (hasDragged || touchMoved) {
                            e.preventDefault();
                            hasDragged = false;
                            touchMoved = false;
                        }
                    });
                });

                // Window resize handler
                let resizeTimer;
                window.addEventListener('resize', function() {
                    clearTimeout(resizeTimer);
                    resizeTimer = setTimeout(function() {
                        const maxIdx = getMaxIndex();
                        if (currentIndex > maxIdx) {
                            currentIndex = maxIdx;
                        }
                        createDots();
                        goToSlide(currentIndex);
                    }, 150);
                });

                // Init dots and slide
                createDots();
                goToSlide(0);
                startAutoplay();
            });
        });
    </script>

@endsection
