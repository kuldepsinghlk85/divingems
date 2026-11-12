@extends('layouts.app')

@section('title', 'DIVINGEMS.com — GEMS · JEWELS · DIVINE')

@section('content')

    <!-- 1. Hero Section (01-homepage.png) -->
    <section class="hero-section">
        <div class="container-wide">
            <div class="hero-grid">
                <div class="hero-content">
                    <h1 class="hero-title">Adorn your faith.<br>Express your light.</h1>
                    <div class="hero-star-symbol">✦</div>
                    <p class="hero-desc">
                        Meaningful gemstone jewellery inspired by zodiac wisdom, sacred symbols and timeless craft.
                    </p>
                    <a href="{{ route('collection.show', 'zodiac-bracelets') }}" class="btn-gold">
                        SHOP COLLECTION
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
                <div class="hero-visual">
                    <!-- High quality cropped scorpio constellation centerpiece on stone from reference -->
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Four Main Category Cards (01-homepage.png) -->
    <section class="collection-cards-section">
        <div class="container-wide">
            <div class="collection-cards-grid">
                <!-- Card 1: Natural Gemstones -->
                <a href="{{ route('collection.show', 'natural-gemstones') }}" class="collection-card">
                    <img src="{{ asset('images/categories/natural-gemstones.png') }}" alt="Natural Gemstones">
                    <div class="collection-card-overlay">
                        <div class="collection-card-title">
                            Natural Gemstones <span>→</span>
                        </div>
                    </div>
                </a>

                <!-- Card 2: Zodiac Bracelets -->
                <a href="{{ route('collection.show', 'zodiac-bracelets') }}" class="collection-card">
                    <img src="{{ asset('images/categories/zodiac-bracelets.png') }}" alt="Zodiac Bracelets">
                    <div class="collection-card-overlay">
                        <div class="collection-card-title">
                            Zodiac Bracelets <span>→</span>
                        </div>
                    </div>
                </a>

                <!-- Card 3: Gold & Silver -->
                <a href="{{ route('collection.show', 'gold-silver') }}" class="collection-card">
                    <img src="{{ asset('images/categories/gold-silver.png') }}" alt="Gold & Silver">
                    <div class="collection-card-overlay">
                        <div class="collection-card-title">
                            Gold & Silver <span>→</span>
                        </div>
                    </div>
                </a>

                <!-- Card 4: Sacred Essentials -->
                <a href="{{ route('collection.show', 'sacred-essentials') }}" class="collection-card">
                    <img src="{{ asset('images/categories/sacred-essentials.png') }}" alt="Sacred Essentials">
                    <div class="collection-card-overlay">
                        <div class="collection-card-title">
                            Sacred Essentials <span>→</span>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- 3. Featured Selections (01-homepage.png) -->
    <section class="featured-selections-section">
        <div class="container-wide">
            <div class="section-heading-wrap">
                <h2 class="section-heading-title">Featured Selections</h2>
            </div>

            <div class="products-grid-4">
                @foreach($featuredProducts as $product)
                    <div class="product-card">
                        <a href="{{ route('products.show', $product->slug) }}" class="product-card-img-wrap">
                            <img src="{{ $product->main_image_url }}" alt="{{ $product->name }}">
                        </a>
                        <div class="product-card-info">
                            <h3 class="product-card-title">
                                <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                            </h3>
                            @if($product->subtitle)
                                <div class="product-card-subtitle">({{ $product->subtitle }})</div>
                            @endif
                            <div class="product-card-actions">
                                <a href="{{ route('products.show', $product->slug) }}" class="btn-outline-card">
                                    VIEW DETAILS →
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. Browse by Zodiac Sign (01-homepage.png) -->
    <section class="zodiac-strip-section">
        <div class="container-wide">
            <div class="zodiac-strip-inner">
                <div class="zodiac-strip-title">
                    Browse by<br>Zodiac Sign
                </div>
                <div class="zodiac-icons-row">
                    @foreach($zodiacSigns as $z)
                        <a href="{{ route('collections', ['zodiac' => $z->slug]) }}" class="zodiac-icon-btn {{ $z->slug === 'scorpio' ? 'active' : '' }}">
                            <div class="zodiac-circle">
                                <span>{{ $z->symbol }}</span>
                            </div>
                            <span class="zodiac-label">{{ $z->name }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- 5. The DIVINGEMS Journal (01-homepage.png) -->
    <section class="journal-section">
        <div class="container-wide">
            <div class="section-heading-wrap">
                <h2 class="section-heading-title">The DIVINGEMS Journal</h2>
                <p class="section-heading-subtitle">Insights, stories and simple guides on gemstones, zodiac wisdom and mindful living.</p>
            </div>

            <div class="journal-previews-grid">
                @foreach($journalPreviews as $article)
                    <a href="{{ route('journal.show', $article->slug) }}" class="journal-card">
                        <div class="journal-card-img">
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}">
                        </div>
                        <h3 class="journal-card-title">{{ $article->title }}</h3>
                        <div class="journal-card-link">
                            Read Article →
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 6. Join Our Community (01-homepage.png & 04-article-social.png) -->
    <section class="community-section" id="community">
        <div class="container-wide">
            <div class="section-heading-wrap">
                <h2 class="section-heading-title">Join Our Community</h2>
                <p class="section-heading-subtitle">Be part of the DIVINGEMS family for inspiration, updates and new collections.</p>
            </div>

            <div class="community-cards-grid">
                <!-- Instagram Card -->
                <a href="https://instagram.com/divingems" target="_blank" class="community-card-horizontal">
                    <div class="community-icon">
                        <!-- Instagram color gradient camera icon -->
                        <svg width="40" height="40" viewBox="0 0 48 48">
                            <defs>
                                <radialGradient id="igGrad" cx="30%" cy="107%" r="150%">
                                    <stop offset="0%" stop-color="#fdf497" />
                                    <stop offset="5%" stop-color="#fdf497" />
                                    <stop offset="45%" stop-color="#fd5949" />
                                    <stop offset="60%" stop-color="#d6249f" />
                                    <stop offset="90%" stop-color="#285AEB" />
                                </radialGradient>
                            </defs>
                            <rect width="48" height="48" rx="12" fill="url(#igGrad)" />
                            <path fill="#fff" d="M34 14c2.2 0 4 1.8 4 4v12c0 2.2-1.8 4-4 4H14c-2.2 0-4-1.8-4-4V18c0-2.2 1.8-4 4-4h20m0-2H14c-3.3 0-6 2.7-6 6v12c0 3.3 2.7 6 6 6h20c3.3 0 6-2.7 6-6V18c0-3.3-2.7-6-6-6z"/>
                            <path fill="#fff" d="M24 19c-2.8 0-5 2.2-5 5s2.2 5 5 5 5-2.2 5-5-2.2-5-5-5zm0 8c-1.7 0-3-1.3-3-3s1.3-3 3-3 3 1.3 3 3-1.3 3-3 3zm6.5-8.8c-.7 0-1.2.5-1.2 1.2s.5 1.2 1.2 1.2 1.2-.5 1.2-1.2-.5-1.2-1.2-1.2z"/>
                        </svg>
                    </div>
                    <div class="community-card-info">
                        <div class="community-card-title">Follow on Instagram</div>
                        <div class="community-card-sub">New collections, behind the scenes & more →</div>
                    </div>
                </a>

                <!-- YouTube Card -->
                <a href="https://youtube.com/@divingems" target="_blank" class="community-card-horizontal">
                    <div class="community-icon">
                        <svg width="40" height="40" viewBox="0 0 48 48">
                            <rect width="48" height="48" rx="10" fill="#FF0000" />
                            <polygon points="20,15 32,24 20,33" fill="#FFFFFF" />
                        </svg>
                    </div>
                    <div class="community-card-info">
                        <div class="community-card-title">Subscribe on YouTube</div>
                        <div class="community-card-sub">Guides, stories & spiritual inspiration →</div>
                    </div>
                </a>

                <!-- Facebook Card -->
                <a href="https://facebook.com/divingems" target="_blank" class="community-card-horizontal">
                    <div class="community-icon">
                        <svg width="40" height="40" viewBox="0 0 48 48">
                            <circle cx="24" cy="24" r="22" fill="#1877F2" />
                            <path d="M29 24h-4v14h-6V24h-3v-5h3v-3.5C19 12.5 21.2 10 25.5 10H30v5h-3c-1.2 0-1.5.6-1.5 1.5V19h4.5L29 24z" fill="#FFFFFF" />
                        </svg>
                    </div>
                    <div class="community-card-info">
                        <div class="community-card-title">Join on Facebook</div>
                        <div class="community-card-sub">Updates, community talks & exclusive drops →</div>
                    </div>
                </a>
            </div>
        </div>
    </section>

@endsection
