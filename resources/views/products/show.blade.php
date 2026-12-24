@extends('layouts.app')

@section('title', $product->name . ' — DIVINGEMS.com')
@section('meta_description', strip_tags($product->short_description))

@section('content')
    <style>
        .product-description-html p { margin-bottom: 12px; }
        .product-description-html h2,
        .product-description-html h3,
        .product-description-html h4 { font-family: var(--font-serif); color: #141414; margin: 16px 0 8px; }
        .product-description-html ul,
        .product-description-html ol { padding-left: 20px; margin-bottom: 12px; }
        .product-description-html li { margin-bottom: 6px; }
    </style>

    <!-- Breadcrumbs -->
    <div class="container-wide">
        <div class="breadcrumbs-bar">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            @if($product->categories->isNotEmpty())
                <a href="{{ route('collection.show', $product->categories->first()->slug) }}">{{ $product->categories->first()->name }}</a>
                <span>/</span>
            @endif
            <strong>{{ $product->name }}</strong>
        </div>
    </div>

    <!-- Product Details Main Layout (02 & 07-Product-Description.png) -->
    <section class="container-wide">
        <div class="product-detail-layout">
            <!-- Left: Gallery & Slider -->
            @php
                $allImages = $product->images->isNotEmpty() ? $product->images : collect([
                    (object)['url' => $product->main_image_url, 'alt_text' => $product->name, 'is_primary' => true]
                ]);
                $hasVideo = !empty($product->video_embed_url);
                $totalMediaCount = $allImages->count() + ($hasVideo ? 1 : 0);
            @endphp
            <div class="product-gallery-wrap">
                <!-- Main Slider Viewport -->
                <div class="product-slider-container" style="position: relative; border-radius: 6px; overflow: hidden; background: #FAF7F2; border: 1px solid #EAE0CE;">
                    
                    <!-- Media Counter / Type Badge -->
                    <div id="mediaCounterBadge" style="position: absolute; top: 12px; left: 12px; z-index: 5; background: rgba(20,20,20,0.8); color: #D4AF37; padding: 4px 10px; border-radius: 4px; font-size: 11px; font-weight: 600; letter-spacing: 0.5px; backdrop-filter: blur(4px);">
                        Photo 1 of {{ $totalMediaCount }}
                    </div>

                    <!-- Main Image Viewport -->
                    <div class="product-main-image" id="mainProductImageWrap" style="position: relative; height: 480px; display: flex; align-items: center; justify-content: center; background: #FAF7F2;">
                        <img id="mainProductImg" src="{{ $product->main_image_url }}" alt="{{ $product->name }}" style="max-height: 100%; max-width: 100%; object-fit: contain; transition: opacity 0.25s ease;">
                    </div>

                    <!-- Main Video Viewport (Hidden until video slide is selected) -->
                    @if($hasVideo)
                        <div id="mainProductVideoWrap" style="display: none; height: 480px; width: 100%; background: #000; align-items: center; justify-content: center;">
                            <iframe id="mainProductVideoIframe" src="" data-src="{{ $product->video_embed_url }}" style="width: 100%; height: 100%; border: none;" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    @endif

                    <!-- Prev / Next Slider Arrows -->
                    @if($totalMediaCount > 1)
                        <button type="button" class="gallery-nav-btn gallery-nav-prev" onclick="navigateProductMedia(-1)" aria-label="Previous Slide">
                            ‹
                        </button>
                        <button type="button" class="gallery-nav-btn gallery-nav-next" onclick="navigateProductMedia(1)" aria-label="Next Slide">
                            ›
                        </button>
                    @endif
                </div>

                <!-- Thumbnails Strip (Detail View / Alternate View / Video) -->
                @if($totalMediaCount > 1)
                    <div class="product-thumbs-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(84px, 1fr)); gap: 10px; margin-top: 14px;">
                        @foreach($allImages as $idx => $img)
                            <div class="product-thumb-item {{ $idx === 0 ? 'active' : '' }}" 
                                 id="thumbItem_{{ $idx }}"
                                 onclick="selectProductMedia({{ $idx }})">
                                <img src="{{ $img->url }}" alt="{{ $img->alt_text ?: $product->name }}" style="width: 100%; height: 72px; object-fit: cover; display: block;">
                                <div style="font-size: 9px; font-weight: 700; text-align: center; padding: 3px 0; background: #FAF7F2; color: #444; border-top: 1px solid #EAE0CE; text-transform: uppercase;">
                                    {{ $idx === 0 ? 'Main View' : ($idx === 1 ? 'Detail View' : 'Alternate View') }}
                                </div>
                            </div>
                        @endforeach

                        @if($hasVideo)
                            <div class="product-thumb-item" 
                                 id="thumbItem_{{ $allImages->count() }}"
                                 onclick="selectProductMedia({{ $allImages->count() }})" 
                                 style="background: #141414; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 93px;">
                                <div style="width: 28px; height: 28px; border-radius: 50%; background: #D4AF37; display: flex; align-items: center; justify-content: center; margin-bottom: 4px;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="#141414"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                                </div>
                                <span style="font-size: 9px; font-weight: 700; color: #D4AF37; text-transform: uppercase; letter-spacing: 0.5px;">Video View</span>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Right: Product Info & Actions -->
            <div class="product-info-panel">
                <div class="product-badge-eyebrow">
                    {{ $product->specifications->where('spec_key', 'Collection')->first()->spec_value ?? 'THE ZODIAC COLLECTION' }}
                </div>
                <h1 class="product-headline">{{ $product->name }}</h1>
                @if($product->subtitle)
                    <div class="product-sub-italic">{{ $product->subtitle }}</div>
                @endif

                <!-- Divine Star Divider -->
                <div class="divine-star-divider">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2l2.4 6.6L21 11l-5.4 4.4L17 22l-5-4-5 4 1.4-6.6L3 11l6.6-2.4z"/>
                    </svg>
                </div>

                <!-- Price or Price on request -->
                @php
                    $isPerRatti = $product->is_per_ratti;
                    $rattiCfg = $product->ratti_config;
                    $rattiBaseWeight = $isPerRatti ? (float) ($rattiCfg['base_weight'] ?? 5) : 5;
                    $rattiBasePrice = $isPerRatti ? (float) ($rattiCfg['base_price'] ?? 0) : 0;
                    $pricePerRatti = $isPerRatti ? (float) ($rattiCfg['price_per_ratti'] ?? 0) : 0;
                    $rattiMinWeight = $isPerRatti ? (float) ($rattiCfg['min_weight'] ?? 1) : 1;
                    $rattiMaxWeight = $isPerRatti ? (float) ($rattiCfg['max_weight'] ?? 15) : 15;
                    $rattiStep = $isPerRatti ? (float) ($rattiCfg['step'] ?? 0.25) : 0.25;
                    $defaultRatti = $rattiBaseWeight;
                    $fmtDefaultRatti = rtrim(rtrim(number_format($defaultRatti, 2, '.', ''), '0'), '.');
                @endphp
                <div class="product-price-label" style="display: flex; align-items: baseline; gap: 10px; flex-wrap: wrap;">
                    @if($isPerRatti)
                        <span id="displayTotalPrice">₹{{ number_format($pricePerRatti * $defaultRatti, 0) }}</span>
                        <span style="font-size: 0.92rem; color: #8A6418; font-weight: 600;">
                            for <span id="displaySelectedRatti">{{ $fmtDefaultRatti }}</span> Ratti
                        </span>
                    @else
                        <span style="font-size: 2.15rem; font-weight: 700; color: #141414;">{{ $product->formatted_price }}</span>
                        @if($product->has_discount)
                            <span style="font-size: 1.25rem; color: #8A8175; text-decoration: line-through; font-weight: 500;">
                                ₹{{ number_format($product->price, 0) }}
                            </span>
                            <span style="font-size: 1rem; font-weight: 800; color: #FFFFFF; background: linear-gradient(135deg, #B91C1C 0%, #DC2626 100%); padding: 5px 14px; border-radius: 6px; letter-spacing: 0.04em; box-shadow: 0 3px 8px rgba(185, 28, 28, 0.28); white-space: nowrap; display: inline-block;">
                                {{ $product->discount_percent }}% OFF
                            </span>
                        @endif
                    @endif
                </div>

                <!-- Size / Variant / Dynamic Ratti Weight Selector -->
                @php
                    $haystack = strtolower($product->name . ' ' . $product->slug . ' ' . $product->categories->pluck('name')->implode(' '));
                    $hasBeadSpec = $product->specifications->contains(function ($s) {
                        $k = strtolower($s->spec_key ?? '');
                        $v = strtolower($s->spec_value ?? '');
                        return str_contains($k, 'bead') || str_contains($v, '8.00 mm') || str_contains($v, '8 mm') || str_contains($v, '8mm');
                    });
                    $isNonBracelet = str_contains($haystack, 'mala') || str_contains($haystack, 'pyramid') || str_contains($haystack, 'bag') || str_contains($haystack, 'yantra') || str_contains($haystack, 'ring') || str_contains($haystack, 'pendant');
                    $isBracelet = str_contains($haystack, 'bracelet') || ($hasBeadSpec && !$isNonBracelet);
                    if ($isPerRatti) {
                        $sizes = collect([(object)['id' => null, 'size' => $fmtDefaultRatti . ' Ratti']]);
                    } elseif ($isBracelet) {
                        $sizes = collect([
                            (object)['id' => $product->variants->first()->id ?? null, 'size' => '8 mm'],
                        ]);
                    } elseif ($product->variants->isNotEmpty()) {
                        $sizes = $product->variants;
                    } else {
                        $sizes = collect([
                            (object)['id' => null, 'size' => 'Standard'],
                        ]);
                    }
                    $defaultSize = $sizes->first()->size ?? '8 mm';
                @endphp
                <div class="variant-selector-group">
                    @if($isPerRatti)
                        <div style="font-size: 0.85rem; color: #7D561F; font-weight: 600; margin-bottom: 8px;">
                            Price will be calculated based on the selected weight (Ratti).
                        </div>
                        <div style="background: #FAF7F2; border: 1px solid #EAE0CE; border-left: 3px solid #A67C37; border-radius: 6px; padding: 14px 16px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                                <div>
                                    <div class="variant-label" style="margin-bottom: 6px;">Weight (Ratti):</div>
                                    <div class="quantity-control" style="display: inline-flex; align-items: center;">
                                        <button type="button" class="quantity-btn" onclick="stepRattiWeight(-1)" aria-label="Decrease Ratti">−</button>
                                        <input type="number" id="rattiWeightInput" class="quantity-input" value="{{ number_format($defaultRatti, 2, '.', '') }}" min="{{ $rattiMinWeight }}" max="{{ $rattiMaxWeight }}" step="{{ $rattiStep }}" style="width: 78px; text-align: center; font-weight: 700;" oninput="onRattiInputChange(this.value)" onblur="clampRattiWeight()">
                                        <button type="button" class="quantity-btn" onclick="stepRattiWeight(1)" aria-label="Increase Ratti">+</button>
                                    </div>
                                    <div style="font-size: 0.72rem; color: #78716C; margin-top: 4px;">
                                        Min: {{ $rattiMinWeight }} &bull; Max: {{ $rattiMaxWeight }} Ratti &bull; Step: {{ $rattiStep }}
                                    </div>
                                </div>
                                <div style="font-size: 0.84rem; color: #44403C; line-height: 1.65; text-align: right;">
                                    <div>Default Weight: <strong>{{ $fmtDefaultRatti }} Ratti</strong></div>
                                    <div>Price per Ratti: <strong style="color: #7D561F;">₹{{ number_format($pricePerRatti, 2) }}</strong></div>
                                    <div>Calculated Price: <strong id="rattiSummaryCalcPrice" style="color: #141414; font-size: 1rem;">₹{{ number_format($pricePerRatti * $defaultRatti, 2) }}</strong></div>
                                </div>
                            </div>
                        </div>
                        <script>
                            const __pricePerRatti = {{ $pricePerRatti }};
                            const __rattiMin = {{ $rattiMinWeight }};
                            const __rattiMax = {{ $rattiMaxWeight }};
                            const __rattiStep = {{ $rattiStep }};

                            function formatRattiClean(val) {
                                return parseFloat(val.toFixed(2)).toString();
                            }

                            function updateRattiUi(ratti) {
                                const total = ratti * __pricePerRatti;
                                const cleanRatti = formatRattiClean(ratti);
                                const dispPrice = document.getElementById('displayTotalPrice');
                                const dispRatti = document.getElementById('displaySelectedRatti');
                                const summaryCalc = document.getElementById('rattiSummaryCalcPrice');
                                const rattiInp = document.getElementById('selectedRattiInput');
                                const sizeInp = document.getElementById('selectedSizeInput');

                                if (dispPrice) dispPrice.textContent = '₹' + Math.round(total).toLocaleString('en-IN');
                                if (dispRatti) dispRatti.textContent = cleanRatti;
                                if (summaryCalc) summaryCalc.textContent = '₹' + total.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                                if (rattiInp) rattiInp.value = ratti.toFixed(2);
                                if (sizeInp) sizeInp.value = cleanRatti + ' Ratti';
                            }

                            function stepRattiWeight(dir) {
                                const input = document.getElementById('rattiWeightInput');
                                if (!input) return;
                                let current = parseFloat(input.value);
                                if (isNaN(current)) current = {{ $defaultRatti }};
                                let next = Math.round((current + dir * __rattiStep) * 100) / 100;
                                next = Math.max(__rattiMin, Math.min(__rattiMax, next));
                                input.value = next.toFixed(2);
                                updateRattiUi(next);
                            }

                            function onRattiInputChange(val) {
                                const parsed = parseFloat(val);
                                if (isNaN(parsed) || parsed <= 0) return;
                                const bounded = Math.max(__rattiMin, Math.min(__rattiMax, parsed));
                                updateRattiUi(bounded);
                            }

                            function clampRattiWeight() {
                                const input = document.getElementById('rattiWeightInput');
                                if (!input) return;
                                let parsed = parseFloat(input.value);
                                if (isNaN(parsed) || parsed < __rattiMin) parsed = __rattiMin;
                                if (parsed > __rattiMax) parsed = __rattiMax;
                                parsed = Math.round(parsed * 100) / 100;
                                input.value = parsed.toFixed(2);
                                updateRattiUi(parsed);
                            }
                        </script>
                    @else
                        <div class="variant-label">Size:</div>
                        <div class="variant-pills-row" id="sizeSelectorRow">
                            @foreach($sizes as $idx => $v)
                                <button type="button" 
                                        class="variant-pill-btn {{ $idx === 0 ? 'active' : '' }}"
                                        onclick="selectSize('{{ $v->size }}', '{{ $v->id }}', this)">
                                    {{ $v->size }}
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Quantity Selector -->
                <div class="quantity-row">
                    <span class="variant-label" style="margin-bottom:0;">Quantity:</span>
                    <div class="quantity-control">
                        <button type="button" class="quantity-btn" onclick="adjustQty(-1)">−</button>
                        <input type="text" id="productQuantity" class="quantity-input" value="1" readonly>
                        <button type="button" class="quantity-btn" onclick="adjustQty(1)">+</button>
                    </div>
                </div>

                <!-- Action Button (Enquire vs Add to Bag) -->
                @if(!$isPerRatti && ($product->price_type === 'on_request' || empty($product->price)))
                    <!-- Strictly Price on request -> Enquiry modal -->
                    <button type="button" class="btn-enquire" onclick="handleEnquireClick()">
                        Enquire About This Piece →
                    </button>
                @else
                    <!-- Priced product -> Shopping Bag Form -->
                    <form action="{{ route('cart.add') }}" method="POST" id="addToCartForm" style="margin-bottom: 10px;">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="variant_id" id="selectedVariantId" value="{{ $sizes->first()->id ?? '' }}">
                        <input type="hidden" name="size" id="selectedSizeInput" value="{{ $defaultSize }}">
                        @if($isPerRatti)
                            <input type="hidden" name="ratti_weight" id="selectedRattiInput" value="{{ $defaultRatti }}">
                        @endif
                        <input type="hidden" name="quantity" id="selectedQuantityInput" value="1">
                        <button type="submit" class="btn-enquire">
                            Add to Shopping Bag →
                        </button>
                    </form>
                @endif

                <!-- Wishlist Button -->
                <div style="margin-top: 10px;">
                    <button type="button" class="btn-wishlist" id="wishlistBtn" onclick="toggleWishlist('{{ $product->id }}')">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                        Add to Wishlist
                    </button>
                </div>

                <!-- Shipping & Live Pincode Delivery Checker -->
                <div class="shipping-availability-notice" style="flex-direction: column; align-items: stretch; gap: 10px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                            <rect x="1" y="3" width="15" height="13"></rect>
                            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                            <circle cx="5.5" cy="18.5" r="2.5"></circle>
                            <circle cx="18.5" cy="18.5" r="2.5"></circle>
                        </svg>
                        <span>Check insured delivery & estimated arrival to your PIN code:</span>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <input type="text" id="productPincodeInput" maxlength="6" placeholder="Enter 6-digit PIN (e.g. 110001)" class="form-input" style="padding: 8px 12px; font-size: 0.86rem; background: #fff;">
                        <button type="button" onclick="checkProductDeliveryPincode()" class="btn-outline-card" style="width: auto; white-space: nowrap; padding: 8px 16px; font-size: 0.84rem;">
                            Check
                        </button>
                    </div>
                    <div id="productPincodeResult" style="display: none; font-size: 0.83rem; padding: 8px 10px; border-radius: 4px;"></div>
                </div>

                <script>
                    async function checkProductDeliveryPincode() {
                        const pin = (document.getElementById('productPincodeInput')?.value || '').trim();
                        const resBox = document.getElementById('productPincodeResult');
                        if (!/^[1-9][0-9]{5}$/.test(pin)) {
                            resBox.style.display = 'block';
                            resBox.style.background = '#FEF2F2';
                            resBox.style.color = '#B91C1C';
                            resBox.innerText = 'Please enter a valid 6-digit Indian PIN code.';
                            return;
                        }
                        resBox.style.display = 'block';
                        resBox.style.background = '#FEF3C7';
                        resBox.style.color = '#92400E';
                        resBox.innerText = 'Checking courier serviceability...';

                        try {
                            const r = await fetch("{{ route('delivery.check_pincode') }}", {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                                body: JSON.stringify({ pincode: pin })
                            });
                            const data = await r.json();
                            if (r.ok && data.serviceable) {
                                resBox.style.background = '#F0FDF4';
                                resBox.style.color = '#166534';
                                resBox.innerHTML = `<strong>✓ Deliverable to ${pin}</strong><br>Estimated Delivery: <strong>${data.etd}</strong> (${data.estimated_days} days) via ${data.courier_name}` +
                                    (data.cod_available ? ' &bull; COD Available' : '');
                            } else {
                                resBox.style.background = '#FEF2F2';
                                resBox.style.color = '#B91C1C';
                                resBox.innerText = '✕ ' + (data.message || 'Not serviceable at this PIN code.');
                            }
                        } catch (e) {
                            resBox.style.background = '#FEF2F2';
                            resBox.style.color = '#B91C1C';
                            resBox.innerText = 'Could not verify pincode right now.';
                        }
                    }
                </script>

                <!-- Description excerpt -->
                @if($product->short_description)
                    @php
                        $shortDesc = $product->short_description;
                        for ($i = 0; $i < 3; $i++) {
                            if (str_contains($shortDesc, '&lt;') || str_contains($shortDesc, '&gt;')) {
                                $shortDesc = html_entity_decode($shortDesc, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                            } else {
                                break;
                            }
                        }
                        $shortHasHtml = preg_match('/<[a-z][\s\S]*>/i', $shortDesc);
                    @endphp
                    <div style="font-size: 0.95rem; color: #57534E; line-height: 1.6; margin-top: 16px;">
                        {!! $shortHasHtml ? $shortDesc : nl2br(e($shortDesc)) !!}
                    </div>
                @endif
            </div>
        </div>

        <!-- Tabs Section (Matching 07-Product-Description.png) -->
        <div class="product-tabs-header">
            <button class="product-tab-btn active" onclick="openTab('tab-description', this)">Description</button>
            <button class="product-tab-btn" onclick="openTab('tab-details', this)">Product Details</button>
            <button class="product-tab-btn" onclick="openTab('tab-care', this)">Care Guide</button>
            <button class="product-tab-btn" onclick="openTab('tab-delivery', this)">Delivery & Returns</button>
        </div>

        <!-- Tab 1: Description -->
        <div class="product-tab-content active" id="tab-description">
            <div class="product-description-grid">
                <div class="product-description-text">
                    <h3>A piece with personal meaning.</h3>
                    @php
                        $rawDescription = $product->description ?: '';
                        for ($i = 0; $i < 3; $i++) {
                            if ($rawDescription !== '' && (str_contains($rawDescription, '&lt;') || str_contains($rawDescription, '&gt;'))) {
                                $rawDescription = html_entity_decode($rawDescription, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                            } else {
                                break;
                            }
                        }
                        $hasHtmlTags = $rawDescription !== '' && preg_match('/<[a-z][\s\S]*>/i', $rawDescription);
                    @endphp
                    <div class="product-description-html" style="font-size: 0.96rem; color: #3D3832; line-height: 1.75;">
                        @if($rawDescription !== '')
                            @if($hasHtmlTags)
                                {!! $rawDescription !!}
                            @else
                                {!! nl2br(e($rawDescription)) !!}
                            @endif
                        @else
                            <p>Thoughtfully designed, this bracelet brings together striking natural beads and clear crystal accents, centred with a detailed zodiac symbol. It reflects the intensity, depth and self-assured spirit often associated with this sacred talisman.</p><p>With its bold yet refined look, it pairs effortlessly with everyday styles — from casual to formal — adding a distinctive and personal touch to your jewellery collection.</p>
                        @endif
                    </div>

                    <!-- Specifications Table in Description -->
                    <table class="specifications-table">
                        <tbody>
                            @if($product->specifications->isNotEmpty())
                                @foreach($product->specifications as $spec)
                                    <tr>
                                        <td>{{ $spec->spec_key }}:</td>
                                        <td>{{ $spec->spec_value }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr><td>Collection:</td><td>Zodiac Collection</td></tr>
                                <tr><td>Design:</td><td>Scorpio-inspired bead bracelet</td></tr>
                                <tr><td>Finish:</td><td>Dark beads with clear accents</td></tr>
                                <tr><td>Materials:</td><td>Final specifications to be confirmed</td></tr>
                                <tr><td>Sizing:</td><td>Options subject to availability.</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="product-macro-image" style="display: flex; flex-direction: column; gap: 14px;">
                    @if(!empty($product->video_embed_url))
                        <div style="border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; background: #000; box-shadow: 0 4px 14px rgba(0,0,0,0.06);">
                            <div style="background: #141414; color: #D4AF37; padding: 7px 12px; font-size: 11px; font-weight: 700; letter-spacing: 0.5px; display: flex; align-items: center; gap: 6px;">
                                <span>▶</span> SACRED SHOWCASE VIDEO
                            </div>
                            <div style="position: relative; padding-bottom: 56.25%; height: 0;">
                                <iframe src="{{ $product->video_embed_url }}" style="position: absolute; top:0; left:0; width:100%; height:100%; border:none;" allowfullscreen></iframe>
                            </div>
                        </div>
                    @endif

                    @if($product->images->count() > 1)
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            @foreach($product->images->slice(1, 2) as $dIdx => $extraImg)
                                <div style="border: 1px solid #EAE0CE; border-radius: 4px; overflow: hidden; background: #FFF; text-align: center;">
                                    <img src="{{ $extraImg->url }}" alt="{{ $product->name }}" style="width: 100%; height: 140px; object-fit: cover; display: block;">
                                    <div style="padding: 5px; font-size: 10px; font-weight: 700; color: #141414; background: #FAF7F2; border-top: 1px solid #EAE0CE; text-transform: uppercase;">
                                        {{ $dIdx === 0 ? 'Detail View' : 'Alternate View' }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Tab 2: Product Details -->
        <div class="product-tab-content" id="tab-details">
            <div style="background-color: #F8F3EA; border: 1px solid #DFD5C4; padding: 24px; border-radius: 4px;">
                <h4 style="font-family: var(--font-serif); font-size: 1.5rem; margin-bottom: 14px;">Material & Gemstone Specifications</h4>
                <p style="font-size: 0.92rem; color: #555; margin-bottom: 20px;">
                    Each piece at DIVINGEMS is inspected for structural integrity, mineral purity, and metaphysical alignment.
                </p>
                <table class="specifications-table">
                    <tbody>
                        @foreach($product->specifications as $spec)
                            <tr>
                                <td>{{ $spec->spec_key }}</td>
                                <td>{{ $spec->spec_value }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tab 3: Care Guide -->
        <div class="product-tab-content" id="tab-care">
            <div style="background-color: #F8F3EA; border: 1px solid #DFD5C4; padding: 24px; border-radius: 4px; max-width: 800px;">
                <h4 style="font-family: var(--font-serif); font-size: 1.5rem; margin-bottom: 14px;">Preserving Your Sacred Jewellery</h4>
                <div style="font-size: 0.95rem; color: #4D4841; line-height: 1.7; margin-bottom: 14px;">
                    {!! $product->care_guide ?: 'Your jewellery stays beautiful for longer with simple, mindful habits. Keep your pieces away from perfumes, lotions, and harsh cleaners, as the chemicals can dull their natural shine and affect the finish over time. Store each piece separately in a soft pouch or a lined jewellery box.' !!}
                </div>
                <a href="{{ route('journal.show', 'small-rituals-for-lasting-beauty') }}" style="color: #9C712C; font-weight: 600; font-size: 0.9rem;">Read our full Jewellery Care Guide →</a>
            </div>
        </div>

        <!-- Tab 4: Delivery & Returns -->
        <div class="product-tab-content" id="tab-delivery">
            @php
                $deliveryText = $product->delivery_returns ?: 'Each order is consecrated, energetically cleansed, and packed with reverence in secure tamper-evident packaging. All shipments are fully insured in transit.';
                if (str_contains($deliveryText, '&lt;') || str_contains($deliveryText, '&gt;')) {
                    $deliveryText = html_entity_decode($deliveryText, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                }
                // Remove any Velvet Presentation Box / Presentation Box mention and normalize delivery window to 5-7 Days
                $deliveryText = preg_replace('/[^.]*\bvelvet\s*(?:presentation\s*)?box\b[^.]*\.?/i', '', $deliveryText);
                $deliveryText = preg_replace('/\b(?:a\s+premium\s+protective\s+)?presentation\s*box\b/i', 'secure tamper-evident packaging', $deliveryText);
                $deliveryText = preg_replace('/\b(1[\s\-–]+2|2[\s\-–]+4|3[\s\-–]+5)\s*(business\s+)?days?\b/i', '5-7 business days', $deliveryText);
                $deliveryText = trim($deliveryText);
                if ($deliveryText === '') {
                    $deliveryText = 'Each order is consecrated, energetically cleansed, and packed with reverence in secure tamper-evident packaging. All shipments are fully insured in transit.';
                }
            @endphp
            <div style="background-color: #F8F3EA; border: 1px solid #DFD5C4; padding: 24px; border-radius: 4px; max-width: 800px;">
                <h4 style="font-family: var(--font-serif); font-size: 1.5rem; margin-bottom: 14px;">Insured Delivery &amp; Hassle-Free Returns</h4>
                <div style="font-size: 0.95rem; color: #4D4841; line-height: 1.7; margin-bottom: 14px;">
                    {!! $deliveryText !!}
                </div>
                <div style="background: #FFFDF9; border: 1px solid #EAE0CE; border-radius: 4px; padding: 14px 16px; font-size: 0.9rem; color: #2B2824; line-height: 1.65;">
                    <div><strong>Estimated Delivery Time:</strong> 5–7 Days across India (Insured Transit).</div>
                    <div style="margin-top: 6px;">
                        <strong>Return Policy:</strong> ₹100/- Delivery Charge + ₹50 Admin Cost will be deducted on returns. Return conditions applied as per DIVINGEMS Policy.
                        <a href="{{ route('returns') }}" style="color: #9C712C; font-weight: 600; margin-left: 6px;">Read Full Return Policy →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Star Divider -->
    <div class="container-wide">
        <div class="divine-star-divider" style="margin: 40px 0;">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2l2.4 6.6L21 11l-5.4 4.4L17 22l-5-4-5 4 1.4-6.6L3 11l6.6-2.4z"/>
            </svg>
        </div>
    </div>

    <!-- Complete Your Collection (Matching 07-Product-Description.png) -->
    <section class="container-wide">
        <div class="section-header-with-arrows">
            <div>
                <h2 style="font-family: var(--font-serif); font-size: 2.4rem; font-weight: 400; line-height: 1.2;">Complete your collection</h2>
                <div style="font-family: var(--font-serif); font-style: italic; font-size: 1.15rem; color: #665F55;">More pieces you may love</div>
            </div>
            <div class="carousel-nav-arrows">
                <button type="button" class="carousel-arrow-btn" onclick="scrollCarousel(-1)">‹</button>
                <button type="button" class="carousel-arrow-btn" onclick="scrollCarousel(1)">›</button>
            </div>
        </div>

        <div class="products-grid-4" id="relatedCarousel">
            @foreach($relatedProducts as $rel)
                <div class="product-card">
                    <a href="{{ route('products.show', $rel->slug) }}" class="product-card-img-wrap">
                        <img src="{{ $rel->main_image_url }}" alt="{{ $rel->name }}">
                    </a>
                    <div class="product-card-info">
                        <h3 class="product-card-title">
                            <a href="{{ route('products.show', $rel->slug) }}">{{ $rel->name }}</a>
                        </h3>
                        <div class="product-card-price" style="display: flex; align-items: center; justify-content: center; gap: 8px; flex-wrap: wrap;">
                            <span style="font-size: 1.4rem; font-weight: 700; color: #141414;">{{ $rel->formatted_price }}</span>
                            @if($rel->has_discount)
                                <span style="font-size: 0.98rem; color: #8A8175; text-decoration: line-through; font-weight: 500;">₹{{ number_format($rel->price, 0) }}</span>
                                <span style="font-size: 0.82rem; font-weight: 800; color: #FFFFFF; background: linear-gradient(135deg, #B91C1C 0%, #DC2626 100%); padding: 3px 10px; border-radius: 5px; letter-spacing: 0.04em; box-shadow: 0 2px 6px rgba(185, 28, 28, 0.26); white-space: nowrap; display: inline-block;">{{ $rel->discount_percent }}% OFF</span>
                            @endif
                        </div>
                        <div class="product-card-actions">
                            <a href="{{ route('products.show', $rel->slug) }}" class="btn-outline-card">
                                View Details →
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Star Divider -->
    <div class="container-wide">
        <div class="divine-star-divider" style="margin: 40px 0;">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2l2.4 6.6L21 11l-5.4 4.4L17 22l-5-4-5 4 1.4-6.6L3 11l6.6-2.4z"/>
            </svg>
        </div>
    </div>

    <!-- Recently Viewed (Matching 07-Product-Description.png) -->
    @if($recentlyViewed->isNotEmpty())
        <section class="container-wide">
            <h3 style="font-family: var(--font-serif); font-size: 2rem; font-weight: 400; margin-bottom: 20px;">Recently viewed</h3>
            <div class="recently-viewed-grid">
                @foreach($recentlyViewed as $recent)
                    <div class="recent-product-card">
                        <img src="{{ $recent->main_image_url }}" alt="{{ $recent->name }}" class="recent-product-img">
                        <div class="recent-product-info">
                            <h4 class="recent-product-title">{{ $recent->name }}</h4>
                            <div class="recent-product-price" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 10px;">
                                <span style="font-size: 1.38rem; font-weight: 700; color: #141414;">{{ $recent->formatted_price }}</span>
                                @if($recent->has_discount)
                                    <span style="font-size: 0.95rem; color: #8A8175; text-decoration: line-through; font-weight: 500;">₹{{ number_format($recent->price, 0) }}</span>
                                    <span style="font-size: 0.82rem; font-weight: 800; color: #FFFFFF; background: linear-gradient(135deg, #B91C1C 0%, #DC2626 100%); padding: 3px 10px; border-radius: 5px; letter-spacing: 0.04em; box-shadow: 0 2px 6px rgba(185, 28, 28, 0.26); white-space: nowrap; display: inline-block;">{{ $recent->discount_percent }}% OFF</span>
                                @endif
                            </div>
                            <a href="{{ route('products.show', $recent->slug) }}" class="btn-outline-card" style="width: auto; display: inline-flex; padding: 6px 14px;">
                                View Details →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Newsletter Strip Bar (07-Product-Description.png) -->
    <div class="newsletter-strip-bar">
        <div class="container-wide newsletter-strip-inner">
            <div class="newsletter-strip-brand">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                    <polyline points="22,6 12,13 2,6"></polyline>
                </svg>
                <span>Stay connected with DIVINGEMS.com</span>
            </div>
            <div class="newsletter-strip-desc">
                Get updates on new collections, featured pieces and inspiring stories from our world of gems and jewellery.
            </div>
            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-strip-form">
                @csrf
                <input type="email" name="email" class="form-input" style="border-radius: 2px 0 0 2px;" placeholder="Enter your email address" required>
                <button type="submit" class="btn-gold" style="border-radius: 0 2px 2px 0; padding: 10px 20px;">Subscribe</button>
            </form>
        </div>
    </div>

    <!-- Notice banner matching 07 footer -->
    <div style="background-color: #0E0E0E; color: #8C867B; font-family: var(--font-serif); font-style: italic; font-size: 0.82rem; text-align: center; padding: 10px 0; border-top: 1px solid #222;">
        Design preview • Final product information to be confirmed.
    </div>

@endsection

@push('scripts')
<script>
    let currentSelectedSize = '{{ $defaultSize }}';
    let currentVariantId = '{{ $sizes->first()->id ?? '' }}';
    let currentQuantity = 1;

    const mediaSlides = [
        @foreach($allImages as $idx => $img)
            { type: 'image', src: '{{ $img->url }}', label: '{{ $idx === 0 ? "Main View" : ($idx === 1 ? "Detail View" : "Alternate View") }}' },
        @endforeach
        @if($hasVideo)
            { type: 'video', src: '{{ $product->video_embed_url }}', label: 'Video Showcase' },
        @endif
    ];
    let currentMediaIndex = 0;

    function selectProductMedia(index) {
        if (!mediaSlides || mediaSlides.length === 0) return;
        if (index < 0) index = mediaSlides.length - 1;
        if (index >= mediaSlides.length) index = 0;
        currentMediaIndex = index;
        const item = mediaSlides[index];

        const imgWrap = document.getElementById('mainProductImageWrap');
        const imgEl = document.getElementById('mainProductImg');
        const videoWrap = document.getElementById('mainProductVideoWrap');
        const videoIframe = document.getElementById('mainProductVideoIframe');
        const badge = document.getElementById('mediaCounterBadge');

        if (item.type === 'video') {
            if (imgWrap) imgWrap.style.display = 'none';
            if (videoWrap) {
                videoWrap.style.display = 'flex';
                if (videoIframe && !videoIframe.src) {
                    videoIframe.src = item.src;
                }
            }
            if (badge) badge.textContent = '▶ Video Showcase';
        } else {
            if (videoWrap) videoWrap.style.display = 'none';
            if (imgWrap) imgWrap.style.display = 'flex';
            if (imgEl) {
                imgEl.style.opacity = '0.3';
                imgEl.src = item.src;
                setTimeout(() => imgEl.style.opacity = '1', 50);
            }
            if (badge) badge.textContent = `Photo ${index + 1} of ${mediaSlides.length}`;
        }

        document.querySelectorAll('.product-thumb-item').forEach((t, i) => {
            t.classList.toggle('active', i === index);
        });
    }

    function navigateProductMedia(delta) {
        navigateMediaSlide(delta);
    }

    function navigateMediaSlide(delta) {
        selectProductMedia(currentMediaIndex + delta);
    }

    function switchMainImage(url, thumbEl) {
        selectProductMedia(0);
    }

    function selectSize(size, variantId, btn) {
        currentSelectedSize = size;
        currentVariantId = variantId;
        document.querySelectorAll('.variant-pill-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const sizeInput = document.getElementById('selectedSizeInput');
        if (sizeInput) sizeInput.value = size;
        const variantInput = document.getElementById('selectedVariantId');
        if (variantInput) variantInput.value = variantId;
    }

    function adjustQty(delta) {
        currentQuantity = Math.max(1, Math.min(10, currentQuantity + delta));
        document.getElementById('productQuantity').value = currentQuantity;
        const qtyInput = document.getElementById('selectedQuantityInput');
        if (qtyInput) qtyInput.value = currentQuantity;
    }

    function openTab(tabId, btn) {
        document.querySelectorAll('.product-tab-content').forEach(c => c.classList.remove('active'));
        document.querySelectorAll('.product-tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById(tabId).classList.add('active');
        btn.classList.add('active');
    }

    function handleEnquireClick() {
        openEnquiryModal('{{ $product->id }}', '{{ addslashes($product->name) }}', currentSelectedSize, currentQuantity);
    }

    function scrollCarousel(direction) {
        const carousel = document.getElementById('relatedCarousel');
        carousel.scrollBy({ left: direction * 300, behavior: 'smooth' });
    }

    function toggleWishlist(productId) {
        const btn = document.getElementById('wishlistBtn');
        btn.style.color = '#B6893B';
        btn.innerHTML = '♥ Added to Wishlist';
    }
</script>
@endpush
