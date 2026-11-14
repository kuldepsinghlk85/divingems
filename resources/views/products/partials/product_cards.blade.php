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
            <div class="product-card-price">{{ $product->formatted_price }}</div>
            <div class="product-card-actions">
                <a href="{{ route('products.show', $product->slug) }}" class="btn-outline-card">
                    VIEW DETAILS →
                </a>
            </div>
        </div>
    </div>
@endforeach
