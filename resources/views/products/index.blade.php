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

    <!-- Collection Header -->
    <section class="container-wide" style="margin-bottom: 30px;">
        <div class="section-heading-wrap" style="margin-top: 10px;">
            <h1 class="section-heading-title">
                {{ $currentCategory ? $currentCategory->name : 'Fine Jewellery & Sacred Gemstones' }}
            </h1>
            <p class="section-heading-subtitle">
                {{ $currentCategory ? $currentCategory->description : 'Handcrafted natural crystals, astrological zodiac bracelets, gold & silver pieces, and sacred prayer essentials.' }}
            </p>
        </div>

        <!-- Filter & Search Bar -->
        <div style="background-color: #F8F3EA; border: 1px solid var(--border-card); padding: 18px 24px; border-radius: var(--radius-sm); margin-bottom: 35px;">
            <form action="{{ route('collections') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) 120px; gap: 14px; align-items: flex-end;">
                
                <!-- Category Filter -->
                <div>
                    <label class="form-label">Collection</label>
                    <select name="category" class="form-select" onchange="this.form.submit()">
                        <option value="">All Collections</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ (request('category') == $cat->slug || ($currentCategory && $currentCategory->slug == $cat->slug)) ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Zodiac Sign Filter -->
                <div>
                    <label class="form-label">Zodiac Sign</label>
                    <select name="zodiac" class="form-select" onchange="this.form.submit()">
                        <option value="">All Zodiac Signs</option>
                        @foreach($zodiacSigns as $z)
                            <option value="{{ $z->slug }}" {{ request('zodiac') == $z->slug ? 'selected' : '' }}>
                                {{ $z->symbol }} {{ $z->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Price Type Filter -->
                <div>
                    <label class="form-label">Pricing Type</label>
                    <select name="price_type" class="form-select" onchange="this.form.submit()">
                        <option value="">All Pieces</option>
                        <option value="fixed" {{ request('price_type') == 'fixed' ? 'selected' : '' }}>Available for Direct Order</option>
                        <option value="on_request" {{ request('price_type') == 'on_request' ? 'selected' : '' }}>Price on Request</option>
                    </select>
                </div>

                <!-- Sort -->
                <div>
                    <label class="form-label">Sort By</label>
                    <select name="sort" class="form-select" onchange="this.form.submit()">
                        <option value="default" {{ request('sort') == 'default' ? 'selected' : '' }}>Featured</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest Additions</option>
                    </select>
                </div>

                <!-- Submit / Clear -->
                <div>
                    <a href="{{ route('collections') }}" class="btn-outline-card" style="padding: 10px; text-align: center; justify-content: center;">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Products Grid -->
        @if($products->isEmpty())
            <!-- Useful Empty State -->
            <div style="text-align: center; padding: 60px 20px; background-color: var(--bg-card); border: 1px dashed var(--border-card); border-radius: var(--radius-sm); margin: 30px 0;">
                <div style="font-size: 2.4rem; color: #B6893B; margin-bottom: 12px;">✦</div>
                <h3 style="font-family: var(--font-serif); font-size: 1.8rem; margin-bottom: 8px;">No Pieces Found</h3>
                <p style="font-size: 0.95rem; color: #666; max-width: 500px; margin: 0 auto 20px;">
                    We could not find any jewellery items matching your selected criteria. Try resetting filters or exploring our curated categories.
                </p>
                <a href="{{ route('collections') }}" class="btn-gold">View Full Collection</a>
            </div>
        @else
            <div class="products-grid-4">
                @foreach($products as $product)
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
                            <div class="product-card-price">{{ $product->formatted_price }}</div>
                            <div class="product-card-actions">
                                <a href="{{ route('products.show', $product->slug) }}" class="btn-outline-card">
                                    View Details →
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pagination-row">
                {{ $products->links() }}
            </div>
        @endif
    </section>

@endsection
