<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>DIVINGEMS.com — Mobile App</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #FAF7F2;
            --surface: #FFFFFF;
            --dark: #141414;
            --gold: #B6893B;
            --gold-light: #D4AF37;
            --text: #1C1917;
            --muted: #78716C;
            --border: #E7E0D6;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; -webkit-tap-highlight-color: transparent; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            padding-bottom: 76px;
            max-width: 480px;
            margin: 0 auto;
            box-shadow: 0 0 30px rgba(0,0,0,0.08);
            min-height: 100vh;
            overflow-x: hidden;
        }
        a { text-decoration: none; color: inherit; }
        button { font-family: inherit; cursor: pointer; }

        /* Sticky Mobile Header */
        .m-header {
            position: sticky;
            top: 0;
            z-index: 50;
            background: var(--dark);
            color: #fff;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(212,175,55,0.25);
        }
        .m-brand {
            font-family: 'Cinzel', serif;
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #fff;
        }
        .m-brand span { color: var(--gold-light); font-size: 0.85rem; }
        .m-icon-btn {
            background: none;
            border: none;
            color: #fff;
            padding: 6px;
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .m-badge {
            position: absolute;
            top: 0;
            right: 0;
            background: var(--gold-light);
            color: var(--dark);
            font-size: 0.65rem;
            font-weight: 700;
            min-width: 16px;
            height: 16px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
        }

        /* Search Bar */
        .m-search-wrap {
            background: var(--dark);
            padding: 0 14px 10px;
        }
        .m-search-form {
            display: flex;
            background: #24211E;
            border: 1px solid rgba(212,175,55,0.3);
            border-radius: 8px;
            overflow: hidden;
        }
        .m-search-form input {
            flex: 1;
            background: transparent;
            border: none;
            color: #fff;
            padding: 9px 12px;
            font-size: 0.85rem;
            outline: none;
        }
        .m-search-form input::placeholder { color: #A8A29E; }
        .m-search-form button {
            background: var(--gold);
            color: #fff;
            border: none;
            padding: 0 14px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Announcement */
        .m-announce {
            background: #7F1D1D;
            color: #FEF3C7;
            font-size: 0.72rem;
            font-weight: 500;
            text-align: center;
            padding: 7px 10px;
            letter-spacing: 0.02em;
        }

        /* Tab Panels */
        .m-tab-panel { display: none; }
        .m-tab-panel.active { display: block; }

        /* Hero Slider */
        .m-hero { position: relative; background: #141414; color: #fff; overflow: hidden; }
        .m-hero-track { display: flex; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; }
        .m-hero-track::-webkit-scrollbar { display: none; }
        .m-hero-slide {
            min-width: 100%;
            scroll-snap-align: start;
            position: relative;
            min-height: 220px;
            display: flex;
            align-items: flex-end;
            padding: 20px 16px;
            background-size: cover;
            background-position: center;
        }
        .m-hero-slide::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(20,20,20,0.92) 15%, rgba(20,20,20,0.35) 100%);
        }
        .m-hero-content { position: relative; z-index: 2; }
        .m-hero-eyebrow { font-size: 0.68rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--gold-light); margin-bottom: 4px; }
        .m-hero-title { font-family: 'Cinzel', serif; font-size: 1.35rem; line-height: 1.2; margin-bottom: 10px; }
        .m-hero-cta {
            display: inline-block;
            background: var(--gold);
            color: #fff;
            border: none;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 4px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        /* Section */
        .m-section { padding: 16px 14px; }
        .m-section-head { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 12px; }
        .m-section-title { font-family: 'Cinzel', serif; font-size: 1.02rem; font-weight: 700; color: var(--dark); }
        .m-section-link { font-size: 0.75rem; color: var(--gold); font-weight: 600; background: none; border: none; }

        /* Horizontal Categories */
        .m-cat-row { display: flex; align-items: flex-start; gap: 12px; overflow-x: auto; padding-bottom: 6px; scrollbar-width: none; }
        .m-cat-row::-webkit-scrollbar { display: none; }
        .m-cat-item { flex: 0 0 74px; text-align: center; background: none; border: none; }
        .m-cat-img {
            width: 64px; height: 64px; border-radius: 50%; object-fit: cover;
            border: 2px solid var(--gold-light); background: #fff; margin: 0 auto 6px; display: block;
        }
        .m-cat-name { font-size: 0.7rem; font-weight: 500; line-height: 1.2; color: var(--text); }

        /* 2-Col Product Grid */
        .m-prod-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; }
        .m-prod-card {
            background: var(--surface); border: 1px solid var(--border); border-radius: 8px;
            overflow: hidden; display: flex; flex-direction: column; text-align: left;
        }
        .m-prod-img { width: 100%; aspect-ratio: 1 / 1; object-fit: cover; background: #F5F0E8; }
        .m-prod-body { padding: 9px; flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .m-prod-title {
            font-size: 0.8rem; font-weight: 600; line-height: 1.25; margin-bottom: 4px;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        .m-prod-price { font-size: 0.85rem; font-weight: 700; color: var(--dark); }

        /* Filter Pills */
        .m-pill-row { display: flex; gap: 8px; overflow-x: auto; padding-bottom: 10px; scrollbar-width: none; }
        .m-pill-row::-webkit-scrollbar { display: none; }
        .m-pill {
            flex: 0 0 auto; background: #fff; color: var(--text); border: 1px solid var(--border);
            border-radius: 999px; padding: 6px 12px; font-size: 0.75rem; font-weight: 600;
        }
        .m-pill.active { background: var(--dark); color: var(--gold-light); border-color: var(--dark); }

        /* Cards & Forms */
        .m-card { background: #fff; border: 1px solid var(--border); border-radius: 8px; padding: 14px; margin-bottom: 12px; }
        .m-input {
            width: 100%; padding: 10px 12px; border: 1px solid var(--border); border-radius: 6px;
            font-size: 0.85rem; margin-bottom: 10px; background: #FAF7F2;
        }
        .m-btn-primary {
            width: 100%; background: var(--dark); color: var(--gold-light); border: none;
            padding: 11px; border-radius: 6px; font-size: 0.85rem; font-weight: 700; letter-spacing: 0.04em;
        }

        /* Drawer Menu */
        .m-drawer-backdrop { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.55); z-index: 90; }
        .m-drawer {
            display: none; position: fixed; top: 0; left: 0; bottom: 0; width: 78%; max-width: 300px;
            background: var(--dark); color: #fff; z-index: 100; padding: 18px 16px; overflow-y: auto;
        }
        .m-drawer.open, .m-drawer-backdrop.open { display: block; }
        .m-drawer-link {
            display: block; width: 100%; text-align: left; background: none; border: none;
            padding: 12px 4px; border-bottom: 1px solid rgba(255,255,255,0.08);
            font-size: 0.92rem; color: #E7E5E4;
        }

        /* Bottom Nav */
        .m-bottom-nav {
            position: fixed; bottom: 0; left: 50%; transform: translateX(-50%); width: 100%; max-width: 480px;
            background: var(--dark); border-top: 1px solid rgba(212,175,55,0.25);
            display: grid; grid-template-columns: repeat(5, 1fr); z-index: 60; padding: 6px 0 8px;
        }
        .m-nav-item {
            display: flex; flex-direction: column; align-items: center; gap: 3px;
            color: #A8A29E; font-size: 0.65rem; font-weight: 500; background: none; border: none;
        }
        .m-nav-item.active { color: var(--gold-light); }
    </style>
</head>
<body>
    <!-- Mobile Header -->
    <header class="m-header">
        <button class="m-icon-btn" onclick="toggleMobileDrawer()" aria-label="Menu">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <button onclick="switchMobileTab('home')" class="m-brand" style="background:none;border:none;">DIVINGEMS<span>.com</span></button>
        <button onclick="switchMobileTab('cart')" class="m-icon-btn" aria-label="Cart">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            @php $cart = session('cart', []); $cartCount = array_sum(array_column($cart, 'quantity')); @endphp
            @if($cartCount > 0)
                <span class="m-badge">{{ $cartCount }}</span>
            @endif
        </button>
    </header>

    <!-- Search Bar -->
    <div class="m-search-wrap">
        <form onsubmit="event.preventDefault(); searchMobileShop(this.q.value);" class="m-search-form">
            <input type="text" name="q" id="mobileSearchInput" placeholder="Search crystals, bracelets, malas...">
            <button type="submit">Search</button>
        </form>
    </div>

    <!-- Announcement -->
    <div class="m-announce">
        Free Express Delivery on Orders Above ₹2000 • 100% Certified Natural Crystals
    </div>

    <!-- TAB 1: HOME -->
    <div id="tab-home" class="m-tab-panel active">
        <section class="m-hero">
            <div class="m-hero-track" id="mHeroTrack">
                @forelse($slides as $slide)
                    @php $slideBg = !empty($slide->background_image) ? asset($slide->background_image) : asset('images/hero/scorpio-hero.png'); @endphp
                    <div class="m-hero-slide" style="background-image: url('{{ $slideBg }}');">
                        <div class="m-hero-content">
                            <div class="m-hero-eyebrow">{{ $slide->subtitle ?? 'GEMS · JEWELS · DIVINE' }}</div>
                            <h1 class="m-hero-title">{{ $slide->title ?? 'Adorn your faith. Express your light.' }}</h1>
                            <button onclick="switchMobileTab('shop')" class="m-hero-cta">{{ $slide->button_text ?? 'Shop Collection' }}</button>
                        </div>
                    </div>
                @empty
                    <div class="m-hero-slide" style="background-image: url('{{ asset('images/hero/scorpio-hero.png') }}');">
                        <div class="m-hero-content">
                            <div class="m-hero-eyebrow">GEMS · JEWELS · DIVINE</div>
                            <h1 class="m-hero-title">Adorn your faith. Express your light.</h1>
                            <button onclick="switchMobileTab('shop')" class="m-hero-cta">Shop Collection</button>
                        </div>
                    </div>
                @endforelse
            </div>
            @if($slides->count() > 1)
                <div id="mHeroDots" style="position:absolute;bottom:10px;right:14px;z-index:5;display:flex;gap:6px;">
                    @foreach($slides as $sIdx => $slide)
                        <button type="button" onclick="goMobileSlide({{ $sIdx }})" class="m-hero-dot" style="width:{{ $sIdx === 0 ? '18px' : '7px' }};height:7px;border-radius:999px;border:none;background:{{ $sIdx === 0 ? 'var(--gold-light)' : 'rgba(255,255,255,0.45)' }};transition:all 0.25s;"></button>
                    @endforeach
                </div>
            @endif
        </section>

        @if($circleCategories->isNotEmpty())
            <section class="m-section">
                <div class="m-section-head">
                    <h2 class="m-section-title">Explore Categories</h2>
                    <button onclick="switchMobileTab('shop')" class="m-section-link">View All →</button>
                </div>
                <div class="m-cat-row">
                    @foreach($circleCategories as $cat)
                        <button onclick="filterMobileCategory('{{ $cat->slug }}')" class="m-cat-item">
                            <img src="{{ $cat->mobile_image_url }}"
                                 onerror="this.onerror=null;this.src='{{ asset('images/categories/natural-gemstones.png') }}';"
                                 alt="{{ $cat->name }}" class="m-cat-img">
                            <div class="m-cat-name">{{ $cat->name }}</div>
                        </button>
                    @endforeach
                </div>
            </section>
        @endif

        @if($featuredProducts->isNotEmpty())
            <section class="m-section" style="padding-top: 6px;">
                <div class="m-section-head">
                    <h2 class="m-section-title">Featured Treasures</h2>
                    <button onclick="switchMobileTab('shop')" class="m-section-link">See More →</button>
                </div>
                <div class="m-prod-grid">
                    @foreach($featuredProducts->take(8) as $product)
                        <button type="button"
                                onclick="openMobileProduct({{ $product->id }}, {{ json_encode($product->name) }}, {{ (float) ($product->effective_price ?? 0) }}, {{ json_encode($product->main_image_url) }}, {{ json_encode(Str::limit(strip_tags($product->short_description ?? $product->description ?? 'Certified natural crystal & sacred design.'), 140)) }})"
                                class="m-prod-card">
                            <img src="{{ $product->main_image_url }}" alt="{{ $product->name }}" class="m-prod-img">
                            <div class="m-prod-body">
                                <div class="m-prod-title">{{ $product->name }}</div>
                                <div class="m-prod-price">
                                    <span style="font-size: 1.05rem; font-weight: 700; color: #141414;">{{ $product->formatted_price }}</span>
                                    @if($product->has_discount)
                                        <span style="font-size: 0.82rem; color: #8A8175; text-decoration: line-through; margin-left: 4px; font-weight: 500;">₹{{ number_format((float) $product->price, 0) }}</span>
                                        <span style="font-size: 0.7rem; font-weight: 800; color: #FFFFFF; background: linear-gradient(135deg, #B91C1C 0%, #DC2626 100%); padding: 2px 7px; border-radius: 4px; margin-left: 4px; letter-spacing: 0.03em; display: inline-block;">{{ $product->discount_percent }}% OFF</span>
                                    @endif
                                </div>
                            </div>
                        </button>
                    @endforeach
                </div>
            </section>
        @endif

        @if($zodiacSigns->isNotEmpty())
            <section class="m-section" style="padding-top: 6px;">
                <div class="m-section-head">
                    <h2 class="m-section-title">Zodiac Bracelets</h2>
                    <button onclick="switchMobileTab('shop')" class="m-section-link">Explore →</button>
                </div>
                <div class="m-pill-row">
                    @foreach($zodiacSigns as $sign)
                        <button onclick="searchMobileShop('{{ $sign->name }}')" class="m-pill">{{ $sign->name }}</button>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="m-section" style="padding-top: 6px;">
            <div class="m-card" style="background: #141414; color: #fff; border-color: rgba(212,175,55,0.3);">
                <div style="font-size:0.68rem; letter-spacing:0.14em; color:var(--gold-light); text-transform:uppercase; margin-bottom:4px;">100% Verified Authenticity</div>
                <div style="font-family:'Cinzel',serif; font-size:1rem; margin-bottom:10px;">The DIVINGEMS Promise</div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; font-size:0.74rem; color:#E7E5E4;">
                    <div>✦ Energized by Experts</div>
                    <div>✦ Free Delivery ₹2000+</div>
                    <div>✦ 100% Lab Tested</div>
                    <div>✦ 7-Day Easy Returns</div>
                </div>
            </div>
            <div class="m-card" style="font-size: 0.8rem; line-height: 1.6; color: var(--muted);">
                <strong style="color: var(--dark);">DIVINGEMS Concierge</strong><br>
                Phone: <a href="tel:+919194269505" style="color: var(--gold); font-weight: 600;">+91 9194269505</a><br>
                Address: 14/1138, Indira Nagar, Lucknow, Uttar Pradesh - 226016
            </div>
        </section>
    </div>

    <!-- TAB 2: SHOP -->
    <div id="tab-shop" class="m-tab-panel">
        <section class="m-section">
            <div class="m-section-head">
                <h2 class="m-section-title">Shop Collection</h2>
                <button onclick="filterMobileCategory('all')" class="m-section-link">Reset</button>
            </div>
            <div class="m-pill-row">
                <button class="m-pill active" data-cat="all" onclick="filterMobileCategory('all')">All</button>
                @foreach($circleCategories as $cat)
                    <button class="m-pill" data-cat="{{ $cat->slug }}" onclick="filterMobileCategory('{{ $cat->slug }}')">{{ $cat->name }}</button>
                @endforeach
            </div>
            <div class="m-prod-grid" id="mobileShopGrid">
                @foreach($featuredProducts as $product)
                    <button type="button"
                            onclick="openMobileProduct({{ $product->id }}, {{ json_encode($product->name) }}, {{ (float) ($product->effective_price ?? 0) }}, {{ json_encode($product->main_image_url) }}, {{ json_encode(Str::limit(strip_tags($product->short_description ?? $product->description ?? 'Certified natural crystal & sacred design.'), 140)) }})"
                            class="m-prod-card mobile-shop-item"
                            data-name="{{ strtolower($product->name) }}"
                            data-cat="{{ $product->categories->pluck('slug')->implode(' ') }}">
                        <img src="{{ $product->main_image_url }}" alt="{{ $product->name }}" class="m-prod-img">
                        <div class="m-prod-body">
                            <div class="m-prod-title">{{ $product->name }}</div>
                            <div class="m-prod-price">
                                <span style="font-size: 1.05rem; font-weight: 700; color: #141414;">{{ $product->formatted_price }}</span>
                                @if($product->has_discount)
                                    <span style="font-size: 0.82rem; color: #8A8175; text-decoration: line-through; margin-left: 4px; font-weight: 500;">₹{{ number_format((float) $product->price, 0) }}</span>
                                    <span style="font-size: 0.7rem; font-weight: 800; color: #FFFFFF; background: linear-gradient(135deg, #B91C1C 0%, #DC2626 100%); padding: 2px 7px; border-radius: 4px; margin-left: 4px; letter-spacing: 0.03em; display: inline-block;">{{ $product->discount_percent }}% OFF</span>
                                @endif
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>
        </section>
    </div>

    <!-- TAB 3: TRACK ORDER -->
    <div id="tab-track" class="m-tab-panel">
        <section class="m-section">
            <h2 class="m-section-title" style="margin-bottom: 12px;">Track Your Order</h2>
            <div class="m-card">
                <form id="mTrackForm" onsubmit="submitMobileTrack(event)">
                    <label style="display:block;font-size:0.75rem;font-weight:600;margin-bottom:4px;">Order Number or AWB *</label>
                    <input type="text" name="order_number" id="mTrackOrderNum" class="m-input" placeholder="e.g. #DG-1017" required>
                    <label style="display:block;font-size:0.75rem;font-weight:600;margin-bottom:4px;">Mobile / Email (Optional for AWB)</label>
                    <input type="text" name="contact" id="mTrackContact" class="m-input" placeholder="Registered phone or email">
                    <button type="submit" id="mTrackBtn" class="m-btn-primary">Track Shipment</button>
                </form>
            </div>
            <div id="mTrackResult" class="m-card" style="display:none;font-size:0.82rem;line-height:1.5;"></div>
        </section>
    </div>

    <!-- TAB 4: ACCOUNT -->
    <div id="tab-account" class="m-tab-panel">
        <section class="m-section">
            <h2 class="m-section-title" style="margin-bottom: 12px;">My Account</h2>
            @auth
                <div class="m-card">
                    <div style="font-weight:700;font-size:0.95rem;margin-bottom:4px;">{{ auth()->user()->name }}</div>
                    <div style="font-size:0.8rem;color:var(--muted);margin-bottom:12px;">{{ auth()->user()->email ?: auth()->user()->phone }}</div>
                    <a href="{{ route('account.dashboard') }}" class="m-btn-primary" style="display:block;text-align:center;">Open Full Dashboard</a>
                </div>
            @else
                <div class="m-card">
                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <label style="display:block;font-size:0.75rem;font-weight:600;margin-bottom:4px;">Mobile or Email</label>
                        <input type="text" name="email" class="m-input" placeholder="Enter mobile or email" required>
                        <label style="display:block;font-size:0.75rem;font-weight:600;margin-bottom:4px;">Password</label>
                        <input type="password" name="password" class="m-input" placeholder="Password" required>
                        <button type="submit" class="m-btn-primary">Sign In</button>
                    </form>
                    <div style="text-align:center;margin-top:10px;font-size:0.8rem;">
                        New customer? <a href="{{ route('register') }}" style="color:var(--gold);font-weight:600;">Create Account</a>
                    </div>
                </div>
            @endauth
        </section>
    </div>

    <!-- TAB 5: CART -->
    <div id="tab-cart" class="m-tab-panel">
        <section class="m-section">
            <h2 class="m-section-title" style="margin-bottom: 12px;">Your Bag ({{ $cartCount }})</h2>
            @if(empty($cart))
                <div class="m-card" style="text-align:center;padding:28px 14px;">
                    <p style="font-size:0.85rem;color:var(--muted);margin-bottom:12px;">Your shopping bag is currently empty.</p>
                    <button onclick="switchMobileTab('shop')" class="m-btn-primary">Browse Collections</button>
                </div>
            @else
                @php $subtotal = 0; @endphp
                @foreach($cart as $item)
                    @php $lineTotal = ($item['price'] ?? 0) * ($item['quantity'] ?? 1); $subtotal += $lineTotal; @endphp
                    <div class="m-card" style="display:flex;justify-content:space-between;align-items:center;gap:10px;">
                        <div>
                            <div style="font-size:0.85rem;font-weight:600;">{{ $item['name'] ?? 'Item' }}</div>
                            <div style="font-size:0.75rem;color:var(--muted);">Qty: {{ $item['quantity'] ?? 1 }} × ₹{{ number_format((float)($item['price'] ?? 0), 0) }}</div>
                        </div>
                        <div style="font-weight:700;font-size:0.88rem;">₹{{ number_format($lineTotal, 0) }}</div>
                    </div>
                @endforeach
                <div class="m-card">
                    <div style="display:flex;justify-content:space-between;font-weight:700;margin-bottom:12px;">
                        <span>Subtotal</span>
                        <span>₹{{ number_format($subtotal, 0) }}</span>
                    </div>
                    <button type="button" onclick="switchMobileTab('checkout')" class="m-btn-primary">Proceed to Checkout →</button>
                </div>
            @endif
        </section>
    </div>

    <!-- TAB 6: CHECKOUT (inside /mobile) -->
    <div id="tab-checkout" class="m-tab-panel">
        <section class="m-section">
            <div class="m-section-head">
                <h2 class="m-section-title">Mobile Checkout</h2>
                <button type="button" onclick="switchMobileTab('cart')" class="m-section-link">← Back to Bag</button>
            </div>
            <div class="m-card">
                <form id="mCheckoutForm" onsubmit="submitMobileCheckout(event)">
                    @csrf
                    <label style="display:block;font-size:0.75rem;font-weight:600;margin-bottom:4px;">Full Name *</label>
                    <input type="text" name="customer_name" class="m-input" value="{{ auth()->user()->name ?? '' }}" required>

                    <label style="display:block;font-size:0.75rem;font-weight:600;margin-bottom:4px;">Email Address *</label>
                    <input type="email" name="customer_email" class="m-input" value="{{ auth()->user()->email ?? '' }}" required>

                    <label style="display:block;font-size:0.75rem;font-weight:600;margin-bottom:4px;">Mobile Number *</label>
                    <input type="tel" name="customer_phone" class="m-input" value="{{ auth()->user()->phone ?? '' }}" placeholder="+91 9194269505" required>

                    <label style="display:block;font-size:0.75rem;font-weight:600;margin-bottom:4px;">Street Address *</label>
                    <textarea name="shipping_address" class="m-input" rows="2" placeholder="House/Flat, Street, Landmark" required></textarea>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                        <div>
                            <label style="display:block;font-size:0.75rem;font-weight:600;margin-bottom:4px;">City *</label>
                            <input type="text" name="city" class="m-input" value="Lucknow" required>
                        </div>
                        <div>
                            <label style="display:block;font-size:0.75rem;font-weight:600;margin-bottom:4px;">State *</label>
                            <input type="text" name="state" class="m-input" value="Uttar Pradesh" required>
                        </div>
                    </div>

                    <label style="display:block;font-size:0.75rem;font-weight:600;margin-bottom:4px;">PIN Code *</label>
                    <input type="text" name="postal_code" maxlength="6" class="m-input" placeholder="e.g. 226016" required>

                    <label style="display:block;font-size:0.75rem;font-weight:600;margin-bottom:4px;">Payment Method *</label>
                    <select name="payment_method" class="m-input">
                        <option value="cod">Cash on Delivery (COD)</option>
                        <option value="online">Online Payment (UPI / Card)</option>
                    </select>

                    <div id="mCheckoutError" style="display:none;color:#B91C1C;font-size:0.78rem;margin-bottom:10px;"></div>
                    <button type="submit" id="mPlaceOrderBtn" class="m-btn-primary">Place Insured Order</button>
                </form>
            </div>
        </section>
    </div>

    <!-- TAB 7: ORDER CONFIRMATION (inside /mobile) -->
    <div id="tab-confirmation" class="m-tab-panel">
        <section class="m-section">
            <div class="m-card" style="text-align:center;padding:26px 16px;">
                <div style="width:48px;height:48px;border-radius:50%;background:#DCFCE7;color:#15803D;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:1.4rem;font-weight:700;">✓</div>
                <h2 style="font-family:'Cinzel',serif;font-size:1.15rem;margin-bottom:6px;color:var(--dark);">Order Confirmed!</h2>
                <p style="font-size:0.82rem;color:var(--muted);margin-bottom:14px;">Thank you for shopping with DIVINGEMS. Your sacred order has been placed.</p>
                <div id="mConfirmedOrderRef" style="font-size:0.85rem;font-weight:700;color:var(--gold);margin-bottom:16px;"></div>
                <button type="button" onclick="switchMobileTab('track')" class="m-btn-primary" style="margin-bottom:8px;">Track Order</button>
                <button type="button" onclick="window.location.href='{{ route('mobile.home') }}'" style="width:100%;background:#fff;border:1px solid var(--border);padding:10px;border-radius:6px;font-size:0.82rem;font-weight:600;">Continue Shopping</button>
            </div>
        </section>
    </div>

    <!-- Slide-out Drawer -->
    <div id="mDrawerBackdrop" class="m-drawer-backdrop" onclick="toggleMobileDrawer()"></div>
    <nav id="mDrawer" class="m-drawer">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <span class="m-brand">DIVINGEMS<span>.com</span></span>
            <button onclick="toggleMobileDrawer()" style="background:none; border:none; color:#fff; font-size:1.3rem;">✕</button>
        </div>
        <button onclick="switchMobileTab('home'); toggleMobileDrawer();" class="m-drawer-link">Home</button>
        <button onclick="switchMobileTab('shop'); toggleMobileDrawer();" class="m-drawer-link">All Collections</button>
        <button onclick="switchMobileTab('track'); toggleMobileDrawer();" class="m-drawer-link">Track Your Order</button>
        <button onclick="switchMobileTab('account'); toggleMobileDrawer();" class="m-drawer-link">My Account</button>
        <button onclick="switchMobileTab('cart'); toggleMobileDrawer();" class="m-drawer-link">Shopping Bag ({{ $cartCount }})</button>
    </nav>

    <!-- Fixed Bottom Navigation (All stay inside /mobile) -->
    <nav class="m-bottom-nav">
        <button onclick="switchMobileTab('home')" class="m-nav-item active" data-tab="home">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
            <span>Home</span>
        </button>
        <button onclick="switchMobileTab('shop')" class="m-nav-item" data-tab="shop">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            <span>Shop</span>
        </button>
        <button onclick="switchMobileTab('track')" class="m-nav-item" data-tab="track">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            <span>Track</span>
        </button>
        <button onclick="switchMobileTab('account')" class="m-nav-item" data-tab="account">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span>Account</span>
        </button>
        <button onclick="switchMobileTab('cart')" class="m-nav-item" data-tab="cart">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
            <span>Cart</span>
        </button>
    </nav>

    <!-- Product Quick-View Modal (stays inside /mobile) -->
    <div id="mProdModalBackdrop" class="m-drawer-backdrop" onclick="closeMobileProduct()"></div>
    <div id="mProdModal" style="display:none; position:fixed; left:50%; bottom:0; transform:translateX(-50%); width:100%; max-width:480px; background:#fff; border-radius:16px 16px 0 0; z-index:110; padding:16px 16px 28px; max-height:88vh; overflow-y:auto; box-shadow:0 -8px 30px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
            <span style="font-size:0.72rem; text-transform:uppercase; letter-spacing:0.1em; color:var(--gold); font-weight:700;">Product Details</span>
            <button type="button" onclick="closeMobileProduct()" style="background:none; border:none; font-size:1.25rem; color:var(--dark);">✕</button>
        </div>
        <img id="mModalImg" src="" alt="" style="width:100%; max-height:190px; object-fit:cover; border-radius:10px; background:#F5F0E8; margin-bottom:10px;">
        <h3 id="mModalTitle" style="font-family:'Cinzel',serif; font-size:1.05rem; margin-bottom:4px; color:var(--dark);"></h3>
        <div id="mModalPrice" style="font-size:1rem; font-weight:700; color:var(--gold); margin-bottom:8px;"></div>
        <p id="mModalDesc" style="font-size:0.82rem; color:var(--muted); line-height:1.5; margin-bottom:14px;"></p>
        <form id="mAddToCartForm" onsubmit="submitMobileAddToCart(event)">
            @csrf
            <input type="hidden" name="product_id" id="mModalProductId" value="">
            <input type="hidden" name="quantity" value="1">
            <button type="submit" id="mAddToCartBtn" class="m-btn-primary">Add to Bag</button>
        </form>
    </div>

    <script>
        function openMobileProduct(id, name, price, imgUrl, desc) {
            document.getElementById('mModalProductId').value = id;
            document.getElementById('mModalTitle').textContent = name;
            document.getElementById('mModalPrice').textContent = '₹' + Number(price).toLocaleString('en-IN');
            document.getElementById('mModalImg').src = imgUrl;
            document.getElementById('mModalImg').alt = name;
            document.getElementById('mModalDesc').textContent = desc;
            document.getElementById('mProdModal').style.display = 'block';
            document.getElementById('mProdModalBackdrop').classList.add('open');
        }

        function closeMobileProduct() {
            document.getElementById('mProdModal').style.display = 'none';
            document.getElementById('mProdModalBackdrop').classList.remove('open');
        }

        async function submitMobileAddToCart(e) {
            e.preventDefault();
            const btn = document.getElementById('mAddToCartBtn');
            btn.disabled = true;
            btn.textContent = 'Adding...';
            try {
                const form = document.getElementById('mAddToCartForm');
                await fetch("{{ route('cart.add') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: new FormData(form)
                });
                closeMobileProduct();
                window.location.href = "{{ route('mobile.home') }}?tab=cart";
            } catch (err) {
                btn.disabled = false;
                btn.textContent = 'Add to Bag';
            }
        }

        async function submitMobileTrack(e) {
            e.preventDefault();
            const btn = document.getElementById('mTrackBtn');
            const box = document.getElementById('mTrackResult');
            const orderNum = document.getElementById('mTrackOrderNum').value.trim();
            const contact = document.getElementById('mTrackContact').value.trim();
            btn.disabled = true;
            btn.textContent = 'Checking...';
            box.style.display = 'none';

            try {
                const url = "{{ route('order.track') }}?order_number=" + encodeURIComponent(orderNum) + "&contact=" + encodeURIComponent(contact);
                const res = await fetch(url);
                const html = await res.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const statusEl = doc.querySelector('.tracking-card, .order-status-badge, [class*="status"]');
                box.innerHTML = statusEl
                    ? '<strong style="color:var(--dark);">Order ' + orderNum + '</strong><div style="margin-top:6px;">' + statusEl.textContent.trim().slice(0, 220) + '</div>'
                    : '<strong style="color:var(--dark);">Order ' + orderNum + '</strong><div style="margin-top:6px;color:var(--muted);">Tracking lookup completed. Please verify your order number if no details appeared.</div>';
                box.style.display = 'block';
            } catch (err) {
                box.innerHTML = '<span style="color:#B91C1C;">Unable to fetch tracking right now.</span>';
                box.style.display = 'block';
            } finally {
                btn.disabled = false;
                btn.textContent = 'Track Shipment';
            }
        }

        async function submitMobileCheckout(e) {
            e.preventDefault();
            const btn = document.getElementById('mPlaceOrderBtn');
            const errBox = document.getElementById('mCheckoutError');
            errBox.style.display = 'none';
            btn.disabled = true;
            btn.textContent = 'Placing Order...';

            try {
                const res = await fetch("{{ route('checkout.process') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: new FormData(document.getElementById('mCheckoutForm'))
                });

                if (res.ok) {
                    const match = (res.url || '').match(/ORD-[A-Z0-9-]+/i);
                    document.getElementById('mConfirmedOrderRef').textContent = match ? ('Order #: ' + match[0]) : 'Order Confirmed';
                    document.querySelectorAll('.m-badge').forEach(b => b.remove());
                    switchMobileTab('confirmation');
                } else {
                    const data = await res.json().catch(() => ({}));
                    errBox.textContent = data.message || 'Please check all required delivery fields.';
                    errBox.style.display = 'block';
                    btn.disabled = false;
                    btn.textContent = 'Place Insured Order';
                }
            } catch (err) {
                errBox.textContent = 'Network error. Please try again.';
                errBox.style.display = 'block';
                btn.disabled = false;
                btn.textContent = 'Place Insured Order';
            }
        }

        let mHeroIdx = 0;
        function goMobileSlide(idx) {
            const track = document.getElementById('mHeroTrack');
            if (!track) return;
            const total = track.querySelectorAll('.m-hero-slide').length;
            if (total <= 1) return;
            mHeroIdx = (idx + total) % total;
            track.scrollTo({ left: mHeroIdx * track.clientWidth, behavior: 'smooth' });
            document.querySelectorAll('.m-hero-dot').forEach((d, i) => {
                d.style.width = i === mHeroIdx ? '18px' : '7px';
                d.style.background = i === mHeroIdx ? 'var(--gold-light)' : 'rgba(255,255,255,0.45)';
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            const tab = new URLSearchParams(window.location.search).get('tab');
            if (tab) switchMobileTab(tab);

            const track = document.getElementById('mHeroTrack');
            if (track && track.querySelectorAll('.m-hero-slide').length > 1) {
                setInterval(() => goMobileSlide(mHeroIdx + 1), 4500);
            }
        });

        function toggleMobileDrawer() {
            document.getElementById('mDrawer').classList.toggle('open');
            document.getElementById('mDrawerBackdrop').classList.toggle('open');
        }

        function switchMobileTab(tab) {
            document.querySelectorAll('.m-tab-panel').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.m-nav-item').forEach(b => b.classList.remove('active'));
            const panel = document.getElementById('tab-' + tab);
            const btn = document.querySelector('.m-nav-item[data-tab="' + tab + '"]');
            if (panel) panel.classList.add('active');
            if (btn) btn.classList.add('active');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function filterMobileCategory(slug) {
            switchMobileTab('shop');
            document.querySelectorAll('.m-pill').forEach(p => {
                p.classList.toggle('active', p.dataset.cat === slug);
            });
            document.querySelectorAll('.mobile-shop-item').forEach(item => {
                item.style.display = (slug === 'all' || item.dataset.cat === slug) ? 'flex' : 'none';
            });
        }

        function searchMobileShop(query) {
            const q = (query || '').trim().toLowerCase();
            switchMobileTab('shop');
            document.querySelectorAll('.mobile-shop-item').forEach(item => {
                item.style.display = (!q || item.dataset.name.includes(q)) ? 'flex' : 'none';
            });
        }
    </script>
</body>
</html>
