<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DIVINGEMS.com — GEMS · JEWELS · DIVINE')</title>
    <meta name="description" content="@yield('meta_description', 'Meaningful gemstone jewellery inspired by zodiac wisdom, sacred symbols and timeless craft.')">
    <link rel="stylesheet" href="{{ asset('css/divingems.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

    <!-- Header (Matching 01, 02, 03, 04, 07) -->
    <header class="site-header">
        <div class="container-wide header-inner">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="brand-logo-wrap">
                <!-- Golden Sun Emblem SVG -->
                <svg class="brand-sun-icon" viewBox="0 0 100 100" fill="none" stroke="currentColor">
                    <circle cx="50" cy="50" r="16" stroke="currentColor" stroke-width="2.5" />
                    <!-- Sun rays -->
                    <path d="M50 8 V24 M50 76 V92 M8 50 H24 M76 50 H92" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
                    <path d="M20.3 20.3 L31.6 31.6 M68.4 68.4 L79.7 79.7 M20.3 79.7 L31.6 68.4 M68.4 31.6 L79.7 20.3" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
                    <!-- Diamond inside circle -->
                    <polygon points="50,38 60,50 50,62 40,50" fill="currentColor" opacity="0.6"/>
                </svg>
                <div class="brand-text">
                    <span class="brand-title">DIVINGEMS<span>.com</span></span>
                    <span class="brand-tagline">Crystals, Gemstones & Spiritual Essentials</span>
                </div>
            </a>

            <!-- Navigation Links -->
            <nav>
                @php
                    $allActiveCats = \App\Models\Category::whereNull('parent_id')
                        ->where('is_active', true)
                        ->where('slug', '!=', 'gold-silver')
                        ->with(['subcategories' => function ($q) {
                            $q->where('is_active', true)->orderBy('display_order');
                        }])
                        ->orderBy('display_order')
                        ->get();

                    $navCategories = $allActiveCats->map(function ($cat) {
                        $catIds = array_merge([$cat->id], $cat->subcategories->pluck('id')->toArray());
                        $cat->total_active_products = \App\Models\Product::where('is_active', true)
                            ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $catIds))
                            ->count();
                        return $cat;
                    })->filter(fn ($cat) => $cat->total_active_products > 0)->values();

                    $navZodiacSigns = \App\Models\ZodiacSign::where('is_active', true)
                        ->withCount(['products' => function ($q) {
                            $q->where('is_active', true);
                        }])
                        ->orderBy('display_order')
                        ->get();
                @endphp
                <ul class="nav-links">
                    <li class="nav-item">
                        <a href="{{ route('collections') }}" class="nav-link {{ request()->is('collections*') ? 'active' : '' }}">
                            Collections
                            <svg viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg>
                        </a>
                        <div class="nav-dropdown" style="max-height: 360px; overflow-y: auto; min-width: 240px;">
                            <a href="{{ route('collections') }}" style="font-weight: 600;">All Collections</a>
                            @foreach($navCategories as $navCat)
                                <a href="{{ route('collection.show', $navCat->slug) }}" style="display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                                    <span>{{ $navCat->name }}</span>
                                    <span style="font-size: 0.72rem; color: #A67C37; opacity: 0.9;">({{ $navCat->total_active_products }})</span>
                                </a>
                            @endforeach
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('collection.show', 'zodiac-bracelets') }}" class="nav-link {{ request()->is('collection/zodiac-bracelets*') ? 'active' : '' }}">
                            Zodiac Bracelets
                            <svg viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg>
                        </a>
                        <div class="nav-dropdown" style="max-height: 360px; overflow-y: auto; min-width: 210px;">
                            <a href="{{ route('collection.show', 'zodiac-bracelets') }}" style="font-weight: 600;">All Zodiac Signs</a>
                            @foreach($navZodiacSigns as $nz)
                                <a href="{{ route('collections', ['zodiac' => $nz->slug]) }}" style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                                    <span>{{ $nz->symbol }} {{ $nz->name }}</span>
                                    <span style="font-size: 0.72rem; color: #A67C37; opacity: 0.9;">({{ $nz->products_count }})</span>
                                </a>
                            @endforeach
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('journal.index') }}" class="nav-link {{ request()->is('journal*') ? 'active' : '' }}">
                            Journal
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('about') }}" class="nav-link {{ request()->is('about*') ? 'active' : '' }}">
                            About Us
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('order.track') }}" class="nav-link {{ request()->is('order/track*') ? 'active' : '' }}">
                            Track Order
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('contact') }}" class="nav-link {{ request()->is('contact*') ? 'active' : '' }}">
                            Contact
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Actions (Search, Account/Login & Shopping Bag) -->
            <div class="header-actions">
                <button type="button" class="header-action-btn" id="openSearchBtn" title="Search Catalogue">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </button>

                <div class="nav-item" style="display: flex; align-items: center;">
                    @auth
                        <a href="{{ route('account.dashboard') }}" class="header-action-btn" title="My Account ({{ auth()->user()->name }})" style="display: inline-flex; align-items: center; gap: 6px; width: auto; padding: 0 8px;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 20px; height: 20px;">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <span style="font-size: 0.8rem; color: #D4AF37; font-weight: 600;">{{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}</span>
                        </a>
                        <div class="nav-dropdown" style="right: 0; left: auto; min-width: 210px;">
                            <a href="{{ route('account.dashboard') }}">My Account & Addresses</a>
                            <a href="{{ route('account.orders') }}">My Orders & Tracking</a>
                            <a href="{{ route('account.queries') }}">My Order Queries</a>
                            <a href="{{ route('order.track') }}">Track Any Order</a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" style="color: #D4AF37; font-weight: 700;">Admin Panel</a>
                            @endif
                            <form action="{{ route('logout') }}" method="POST" style="margin: 0; padding: 4px 14px 8px;">
                                @csrf
                                <button type="submit" style="background: none; border: none; color: #DC2626; font-size: 0.84rem; font-weight: 600; cursor: pointer; padding: 4px 0; width: 100%; text-align: left;">
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="header-action-btn" title="Sign In / Register" style="display: inline-flex; align-items: center; gap: 5px; width: auto; padding: 0 8px;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 20px; height: 20px;">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <span style="font-size: 0.8rem; color: #E2DDD5;">Login</span>
                        </a>
                        <div class="nav-dropdown" style="right: 0; left: auto; min-width: 190px;">
                            <a href="{{ route('login') }}">Sign In</a>
                            <a href="{{ route('register') }}">Create Account</a>
                            <a href="{{ route('password.request') }}">Forgot Password</a>
                            <a href="{{ route('order.track') }}">Track Order Status</a>
                        </div>
                    @endauth
                </div>

                <a href="{{ route('cart.index') }}" class="header-action-btn" title="Shopping Bag">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                    @php
                        $cartCount = array_sum(array_column(session('cart', []), 'quantity'));
                    @endphp
                    @if($cartCount > 0)
                        <span class="cart-count">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>
        </div>
    </header>

    <!-- Global Flash Alerts -->
    @if(session('success'))
        <div style="background-color: #E8F5E9; border-bottom: 1px solid #C8E6C9; color: #1B5E20; padding: 12px 24px; text-align: center; font-size: 0.92rem; font-weight: 500;">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="background-color: #FFEBEE; border-bottom: 1px solid #FFCDD2; color: #B71C1C; padding: 12px 24px; text-align: center; font-size: 0.92rem; font-weight: 500;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer (Matching 01, 02, 03, 04, 07) -->
    <footer class="site-footer">
        <div class="container-wide">
            <div class="footer-top">
                <!-- Brand Info -->
                <div class="footer-brand-col">
                    <a href="{{ route('home') }}" class="brand-logo-wrap" style="margin-bottom: 14px;">
                        <svg class="brand-sun-icon" viewBox="0 0 100 100" fill="none" stroke="currentColor">
                            <circle cx="50" cy="50" r="16" stroke="currentColor" stroke-width="2.5" />
                            <path d="M50 8 V24 M50 76 V92 M8 50 H24 M76 50 H92" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
                            <path d="M20.3 20.3 L31.6 31.6 M68.4 68.4 L79.7 79.7 M20.3 79.7 L31.6 68.4 M68.4 31.6 L79.7 20.3" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
                        </svg>
                        <div class="brand-text">
                            <span class="brand-title">DIVINGEMS<span>.com</span></span>
                            <span class="brand-tagline">Crystals, Gemstones & Spiritual Essentials</span>
                        </div>
                    </a>
                    <p style="font-size: 0.85rem; color: #A39E93; line-height: 1.6; max-width: 280px; margin-bottom: 12px;">
                        Discover bracelets, gemstones, malas and spiritual gifts at DIVINGEMS. Product details and available certification are specified on each listing.
                    </p>
                    <div style="font-size: 0.82rem; color: #D4AF37; line-height: 1.7;">
                        Support: <a href="mailto:divingems@gmail.com" style="color: #D4AF37; text-decoration: underline;">divingems@gmail.com</a><br>
                        Phone: <a href="tel:+919194269505" style="color: #D4AF37; text-decoration: underline;">+91 9194269505</a><br>
                        <span style="color: #A39E93;">14/1138, Indira Nagar, Lucknow, Uttar Pradesh - 226016</span>
                    </div>
                </div>

                <!-- Shop Links -->
                <div>
                    <h4 class="footer-col-title">Shop</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('collections') }}" class="footer-link">All Collections</a></li>
                        @foreach($navCategories->take(4) as $fCat)
                            <li><a href="{{ route('collection.show', $fCat->slug) }}" class="footer-link">{{ $fCat->name }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <!-- About / Discover Links -->
                <div>
                    <h4 class="footer-col-title">About</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('about') }}" class="footer-link">Our Story</a></li>
                        <li><a href="{{ route('about') }}#why-us" class="footer-link">Why Choose Us</a></li>
                        <li><a href="{{ route('journal.index') }}" class="footer-link">The DIVINGEMS Journal</a></li>
                        <li><a href="{{ route('order.track') }}" class="footer-link">Track Your Order</a></li>
                        <li><a href="{{ route('contact') }}" class="footer-link">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Help Links -->
                <div>
                    <h4 class="footer-col-title">Customer Care</h4>
                    <ul class="footer-links">
                        @auth
                            <li><a href="{{ route('account.dashboard') }}" class="footer-link">My Account</a></li>
                            <li><a href="{{ route('account.orders') }}" class="footer-link">My Orders & Tracking</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="footer-link">Customer Sign In</a></li>
                            <li><a href="{{ route('register') }}" class="footer-link">Create Account</a></li>
                        @endauth
                        <li><a href="{{ route('faq') }}" class="footer-link">FAQs & Guidance</a></li>
                        <li><a href="{{ route('shipping') }}" class="footer-link">Shipping & Delivery</a></li>
                        <li><a href="{{ route('returns') }}" class="footer-link">Returns & Refunds</a></li>
                        <li><a href="{{ route('admin.login') }}" class="footer-link">Admin Portal</a></li>
                    </ul>
                </div>

                <!-- Stay Connected Newsletter -->
                <div class="footer-newsletter-box">
                    <h4 class="footer-col-title">Stay Connected</h4>
                    <p class="footer-newsletter-text">Crystals, gemstones and spiritual essentials, chosen with care.</p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-form">
                        @csrf
                        <input type="email" name="email" class="newsletter-input" placeholder="Enter your email address" required>
                        <button type="submit" class="newsletter-btn" title="Subscribe">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </button>
                    </form>
                    @php
                        $igUrl = \App\Models\StoreSetting::get('social_profile_instagram_url', 'https://instagram.com/divingems');
                        $igActive = (bool) \App\Models\StoreSetting::get('social_profile_instagram_active', 1);
                        $ytUrl = \App\Models\StoreSetting::get('social_profile_youtube_url', 'https://youtube.com/@divingems');
                        $ytActive = (bool) \App\Models\StoreSetting::get('social_profile_youtube_active', 1);
                        $fbUrl = \App\Models\StoreSetting::get('social_profile_facebook_url', 'https://facebook.com/divingems');
                        $fbActive = (bool) \App\Models\StoreSetting::get('social_profile_facebook_active', 1);
                        $twUrl = \App\Models\StoreSetting::get('social_profile_twitter_url', '');
                        $twActive = (bool) \App\Models\StoreSetting::get('social_profile_twitter_active', 0);
                        $waUrl = \App\Models\StoreSetting::get('social_profile_whatsapp_url', '');
                        $waActive = (bool) \App\Models\StoreSetting::get('social_profile_whatsapp_active', 0);
                    @endphp
                    <div class="footer-social-icons">
                        @if($igActive && !empty($igUrl))
                            <a href="{{ $igUrl }}" target="_blank" class="footer-social-link" title="Instagram">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                            </a>
                        @endif
                        @if($ytActive && !empty($ytUrl))
                            <a href="{{ $ytUrl }}" target="_blank" class="footer-social-link" title="YouTube">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" fill="currentColor"></polygon></svg>
                            </a>
                        @endif
                        @if($fbActive && !empty($fbUrl))
                            <a href="{{ $fbUrl }}" target="_blank" class="footer-social-link" title="Facebook">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                            </a>
                        @endif
                        @if($twActive && !empty($twUrl))
                            <a href="{{ $twUrl }}" target="_blank" class="footer-social-link" title="X (Twitter)">
                                <span style="font-size: 15px; font-weight: 700;">𝕏</span>
                            </a>
                        @endif
                        @if($waActive && !empty($waUrl))
                            <a href="{{ $waUrl }}" target="_blank" class="footer-social-link" title="WhatsApp">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Footer Disclaimer Notice -->
            <div style="border-top: 1px solid #292524; padding: 14px 0; font-size: 0.76rem; color: #A8A29E; line-height: 1.65;">
                <strong style="color: #D4AF37;">Disclaimer:</strong> All products and information on DIVINGEMS.com are for general informational, spiritual, and personal wellness purposes only. Natural crystals, gemstones, yantras, malas, and puja essentials are sold as spiritual and holistic tools—not a substitute for professional medical, legal, or financial advice, with no guaranteed outcomes.
                <a href="{{ route('disclaimer') }}" style="color: #D4AF37; text-decoration: underline; margin-left: 4px;">Read Full Disclaimer →</a>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom" style="flex-wrap: wrap; gap: 12px;">
                <div>© {{ date('Y') }} DIVINGEMS.com. All Rights Reserved. · Reg No: <strong>09AUDPK6610P2Z7</strong></div>
                <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                    <span style="font-size: 0.72rem; color: #A8A29E; margin-right: 4px;">WE ACCEPT:</span>
                    <span style="font-size: 0.68rem; font-weight: 700; padding: 2px 7px; border: 1px solid #3F3A34; border-radius: 3px; color: #E7E5E4;">VISA</span>
                    <span style="font-size: 0.68rem; font-weight: 700; padding: 2px 7px; border: 1px solid #3F3A34; border-radius: 3px; color: #E7E5E4;">MASTERCARD</span>
                    <span style="font-size: 0.68rem; font-weight: 700; padding: 2px 7px; border: 1px solid #3F3A34; border-radius: 3px; color: #E7E5E4;">RuPay</span>
                    <span style="font-size: 0.68rem; font-weight: 700; padding: 2px 7px; border: 1px solid #3F3A34; border-radius: 3px; color: #E7E5E4;">UPI / QR</span>
                    <span style="font-size: 0.68rem; font-weight: 700; padding: 2px 7px; border: 1px solid #3F3A34; border-radius: 3px; color: #E7E5E4;">BANK TRANSFER</span>
                </div>
                <div class="footer-legal-links">
                    <a href="{{ route('privacy') }}">Privacy Policy</a>
                    <a href="{{ route('disclaimer') }}">Disclaimer</a>
                    <a href="{{ route('returns') }}">Returns & Refunds</a>
                    <a href="{{ route('shipping') }}">Shipping Policy</a>
                    <a href="{{ route('faq') }}">FAQs</a>
                    <a href="{{ route('contact') }}">Contact</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Search Modal -->
    <div class="modal-backdrop" id="searchModal">
        <div class="modal-window" style="max-width: 600px;">
            <button type="button" class="modal-close-btn" id="closeSearchBtn">&times;</button>
            <h3 class="modal-title">Search DIVINGEMS</h3>
            <p style="font-size: 0.88rem; color: #666; margin-bottom: 20px;">Find natural gemstones, zodiac bracelets, crystals, and sacred essentials.</p>
            <form action="{{ route('collections') }}" method="GET">
                <div class="form-group">
                    <input type="text" name="q" class="form-input" placeholder="e.g. Scorpio, Amethyst, Rudraksha..." autofocus required>
                </div>
                <button type="submit" class="btn-gold" style="width: 100%; justify-content: center;">Search Catalogue</button>
            </form>
        </div>
    </div>

    <!-- Enquiry Modal (For Price on request pieces) -->
    <div class="modal-backdrop" id="enquiryModal">
        <div class="modal-window">
            <button type="button" class="modal-close-btn" id="closeEnquiryBtn">&times;</button>
            <span style="font-size: 0.75rem; letter-spacing: 0.16em; text-transform: uppercase; color: #9C712C; font-weight: 600;">Personalised Assistance</span>
            <h3 class="modal-title" id="enquiryProductTitle">Enquire About This Piece</h3>
            <p style="font-size: 0.86rem; color: #555; margin-bottom: 20px;">
                Our gemmologists and artisans will review your requirements and provide verified pricing, stone availability, and bespoke sizing.
            </p>

            <form action="{{ route('enquire.store') }}" method="POST" id="enquiryForm">
                @csrf
                <input type="hidden" name="product_id" id="enquiryProductId" value="">
                <input type="hidden" name="variant_id" id="enquiryVariantId" value="">
                <input type="hidden" name="size" id="enquirySizeInput" value="18 cm">
                <input type="hidden" name="quantity" id="enquiryQuantityInput" value="1">
                <!-- Honeypot -->
                <input type="text" name="website_hp" style="display:none;" tabindex="-1" autocomplete="off">

                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" class="form-input" placeholder="e.g. Priyanshu Sharma" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" class="form-input" placeholder="e.g. priyanshu@example.com" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Phone / WhatsApp Number</label>
                    <input type="text" name="phone" class="form-input" placeholder="e.g. +91 98765 43210">
                </div>

                <div class="form-group">
                    <label class="form-label">Message / Sizing Notes</label>
                    <textarea name="message" class="form-textarea" rows="3" placeholder="Please let us know your preferred wrist size, astrological query or delivery requirements."></textarea>
                </div>

                <button type="submit" class="btn-gold" style="width: 100%; justify-content: center;">Submit Enquiry -></button>
            </form>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Search modal toggle
        const searchModal = document.getElementById('searchModal');
        const openSearchBtn = document.getElementById('openSearchBtn');
        const closeSearchBtn = document.getElementById('closeSearchBtn');
        if (openSearchBtn) openSearchBtn.addEventListener('click', () => searchModal.classList.add('active'));
        if (closeSearchBtn) closeSearchBtn.addEventListener('click', () => searchModal.classList.remove('active'));

        // Enquiry modal toggle
        const enquiryModal = document.getElementById('enquiryModal');
        const closeEnquiryBtn = document.getElementById('closeEnquiryBtn');
        if (closeEnquiryBtn) closeEnquiryBtn.addEventListener('click', () => enquiryModal.classList.remove('active'));

        function openEnquiryModal(productId, productName, size, qty) {
            document.getElementById('enquiryProductId').value = productId;
            document.getElementById('enquiryProductTitle').textContent = 'Enquire: ' + productName;
            document.getElementById('enquirySizeInput').value = size || '18 cm';
            document.getElementById('enquiryQuantityInput').value = qty || 1;
            enquiryModal.classList.add('active');
        }

        // Close on backdrop click
        window.addEventListener('click', (e) => {
            if (e.target === searchModal) searchModal.classList.remove('active');
            if (e.target === enquiryModal) enquiryModal.classList.remove('active');
        });
    </script>
    @stack('scripts')
</body>
</html>
