@foreach($products as $product)
    <div class="product-card animate-product-card">
        <a href="{{ route('products.show', $product->slug) }}" class="product-card-img-wrap">
            <img src="{{ $product->main_image_url }}" alt="{{ $product->name }}" loading="lazy">
        </a>
        <div class="product-card-info">
            <h3 class="product-card-title">
                <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
            </h3>
            @if($product->subtitle)
                <div class="product-card-subtitle">({{ $product->subtitle }})</div>
            @endif
            <div class="product-card-price">
                {{ $product->formatted_price }}
                @if($product->has_discount)
                    <span style="font-size: 0.85rem; color: #8C867B; text-decoration: line-through; margin-left: 6px; font-weight: 400;">₹{{ number_format($product->price, 0) }}</span>
                    <span style="font-size: 0.68rem; font-weight: 700; color: #166534; background: #DCFCE7; padding: 2px 6px; border-radius: 3px; margin-left: 6px; vertical-align: middle;">{{ $product->discount_percent }}% OFF</span>
                @endif
            </div>
            <div class="product-card-actions">
                <a href="{{ route('products.show', $product->slug) }}" class="btn-outline-card">
                    VIEW DETAILS →
                </a>
            </div>
        </div>
    </div>
@endforeach
