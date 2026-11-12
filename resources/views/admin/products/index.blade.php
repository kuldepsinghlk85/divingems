@extends('layouts.admin')

@section('title', 'Manage Products — DIVINGEMS Admin')
@section('breadcrumb', 'Catalogue / Products')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Products Catalogue</h1>
            <p class="admin-page-sub">Manage gemstones, zodiac bracelets, gold & silver, and sacred essentials.</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('admin.products.import') }}" class="btn-admin-white">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                Smart CSV Import
            </a>
            <a href="{{ route('admin.products.related') }}" class="btn-admin-white">
                🔗 Related Pieces Manager
            </a>
            <a href="{{ route('admin.products.create') }}" class="btn-admin-gold">
                + Add Product
            </a>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="admin-card" style="padding: 16px 20px; margin-bottom: 20px;">
        <form action="{{ route('admin.products.index') }}" method="GET" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by name or SKU..." class="admin-input" style="max-width: 280px;">
            <select name="category" class="admin-select" style="max-width: 220px;" onchange="this.form.submit()">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-admin-gold" style="padding: 9px 16px;">Filter</button>
            <a href="{{ route('admin.products.index') }}" class="btn-admin-white" style="padding: 9px 16px;">Reset</a>
        </form>
    </div>

    <!-- Products Table -->
    <div class="admin-card" style="padding: 0; overflow: hidden;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Piece</th>
                    <th>SKU</th>
                    <th>Collection</th>
                    <th>Pricing Type</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $p)
                    <tr>
                        <td>
                            <div class="table-product-cell">
                                <img src="{{ $p->main_image_url }}" alt="{{ $p->name }}" class="table-product-thumb" style="width: 44px; height: 44px;">
                                <div>
                                    <strong style="color: #1F1D1A; display: block;">{{ $p->name }}</strong>
                                    <span style="font-size: 0.78rem; color: #78716C;">{{ $p->subtitle ?: 'Standard Edition' }}</span>
                                </div>
                            </div>
                        </td>
                        <td><code style="font-size: 0.8rem; background-color: #F5EFE6; padding: 2px 6px; border-radius: 3px;">{{ $p->sku ?: '—' }}</code></td>
                        <td>{{ $p->categories->pluck('name')->join(', ') ?: 'Uncategorised' }}</td>
                        <td>
                            @if($p->price_type === 'on_request')
                                <span class="badge-tag badge-tag-yellow">Price on request</span>
                            @else
                                <span class="badge-tag badge-tag-gray">Fixed Price</span>
                            @endif
                        </td>
                        <td style="font-family: 'Cormorant Garamond', serif; font-size: 1.15rem; font-weight: 600; color: #7D561F;">
                            {{ $p->formatted_price }}
                        </td>
                        <td>
                            @if($p->is_active)
                                <span class="status-pill status-delivered">Published</span>
                            @else
                                <span class="status-pill status-processing">Draft</span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 8px;">
                                <a href="{{ route('products.show', $p->slug) }}" target="_blank" class="btn-admin-table-action" title="View Public Page">View</a>
                                <a href="{{ route('admin.products.edit', $p->id) }}" class="btn-admin-table-action">Edit</a>
                                <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Delete this product permanently?');" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-admin-table-action" style="color: #A83E3E;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="padding: 16px 20px; border-top: 1px solid var(--admin-border);">
            {{ $products->links() }}
        </div>
    </div>

@endsection
