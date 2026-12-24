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
            <div class="product-card-price" style="display: flex; align-items: center; justify-content: center; gap: 8px; flex-wrap: wrap;">
                <span style="font-size: 1.45rem; font-weight: 700; color: #141414;">{{ $product->formatted_price }}</span>
                @if($product->has_discount)
                    <span style="font-size: 1rem; color: #8A8175; text-decoration: line-through; font-weight: 500;">₹{{ number_format($product->price, 0) }}</span>
                    <span style="font-size: 0.85rem; font-weight: 800; color: #FFFFFF; background: linear-gradient(135deg, #B91C1C 0%, #DC2626 100%); padding: 4px 10px; border-radius: 5px; letter-spacing: 0.04em; box-shadow: 0 2px 6px rgba(185, 28, 28, 0.28); white-space: nowrap; display: inline-block;">{{ $product->discount_percent }}% OFF</span>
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
