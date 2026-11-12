@extends('layouts.admin')

@section('title', 'Manual Related Pieces Manager — DIVINGEMS Admin')
@section('breadcrumb', 'Catalogue / Related Pieces')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Manage Related Products</h1>
            <p class="admin-page-sub">Manually select and order the "Complete your collection" recommendations for any piece.</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('admin.dashboard') }}" class="btn-admin-white">← Dashboard</a>
            <a href="{{ route('admin.products.index') }}" class="btn-admin-white">Products List</a>
        </div>
    </div>

    <!-- Product Picker -->
    <div class="admin-card" style="margin-bottom: 24px;">
        <form action="{{ route('admin.products.related') }}" method="GET" style="display: flex; gap: 16px; align-items: flex-end;">
            <div style="flex-grow: 1;">
                <label class="admin-label">Select Primary Piece to Manage Recommendations For:</label>
                <select name="product_id" class="admin-select" onchange="this.form.submit()">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ $currentProduct && $currentProduct->id == $p->id ? 'selected' : '' }}>
                            {{ $p->name }} (SKU: {{ $p->sku ?: 'N/A' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-admin-gold" style="padding: 10px 20px;">Load Piece</button>
        </form>
    </div>

    @if($currentProduct)
        <div class="admin-card">
            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px; border-bottom: 1px solid var(--admin-border); padding-bottom: 16px;">
                <img src="{{ $currentProduct->main_image_url }}" alt="{{ $currentProduct->name }}" style="width: 60px; height: 50px; object-fit: cover; border-radius: 4px;">
                <div>
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.6rem; color: #1F1D1A; line-height: 1.2;">
                        {{ $currentProduct->name }}
                    </h3>
                    <p style="font-size: 0.85rem; color: #78716C;">
                        {{ $currentProduct->subtitle ?: 'Standard Edition' }} &bull; Current manually assigned related pieces: <strong>{{ $currentProduct->manualRelatedProducts->count() }}</strong>
                    </p>
                </div>
            </div>

            <form action="{{ route('admin.products.related.update') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $currentProduct->id }}">

                <p style="font-size: 0.88rem; color: #555; margin-bottom: 16px;">
                    Select the pieces you want displayed in the "Complete your collection" carousel on this product's page. The selected order will be respected first; automatic category/zodiac fallbacks will only be used if fewer than 4 are chosen.
                </p>

                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 14px; margin-bottom: 28px; max-height: 450px; overflow-y: auto; padding: 10px; background-color: #FAF6EF; border: 1px solid var(--admin-border-card); border-radius: 4px;">
                    @php
                        $manualIds = $currentProduct->manualRelatedProducts->pluck('id')->toArray();
                    @endphp

                    @foreach($products as $p)
                        @if($p->id !== $currentProduct->id)
                            <label style="display: flex; align-items: center; gap: 12px; padding: 10px 12px; background-color: #FFFFFF; border: 1px solid {{ in_array($p->id, $manualIds) ? 'var(--admin-gold)' : 'var(--admin-border-card)' }}; border-radius: 4px; cursor: pointer;">
                                <input type="checkbox" name="related_ids[]" value="{{ $p->id }}" {{ in_array($p->id, $manualIds) ? 'checked' : '' }}>
                                <img src="{{ $p->main_image_url }}" alt="{{ $p->name }}" style="width: 40px; height: 35px; object-fit: cover; border-radius: 2px;">
                                <div style="min-width: 0;">
                                    <div style="font-size: 0.85rem; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #1F1D1A;">{{ $p->name }}</div>
                                    <div style="font-size: 0.75rem; color: #7D561F;">{{ $p->formatted_price }}</div>
                                </div>
                            </label>
                        @endif
                    @endforeach
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 14px;">
                    <a href="{{ route('products.show', $currentProduct->slug) }}" target="_blank" class="btn-admin-white">
                        Preview on Store ↗
                    </a>
                    <button type="submit" class="btn-admin-gold" style="padding: 11px 24px;">
                        Save Related Pieces Configuration →
                    </button>
                </div>
            </form>
        </div>
    @endif

@endsection
