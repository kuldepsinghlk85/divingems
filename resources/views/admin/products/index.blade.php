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
            <select name="per_page" class="admin-select" style="max-width: 150px;" onchange="this.form.submit()" title="Products per page">
                <option value="15" {{ ($perPageInput ?? '15') == '15' ? 'selected' : '' }}>15 per page</option>
                <option value="30" {{ ($perPageInput ?? '15') == '30' ? 'selected' : '' }}>30 per page</option>
                <option value="50" {{ ($perPageInput ?? '15') == '50' ? 'selected' : '' }}>50 per page</option>
                <option value="all" {{ ($perPageInput ?? '15') === 'all' ? 'selected' : '' }}>All Products</option>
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
                                <img src="{{ $p->main_image_url }}" alt="{{ $p->name }}" class="table-product-thumb" style="width: 46px; height: 46px; object-fit: cover; border-radius: 4px; border: 1px solid #EAE0CE;">
                                <div>
                                    <strong style="color: #1F1D1A; display: block;">
                                        @if($p->name_hindi)
                                            {{ $p->name_hindi }}
                                            <span style="font-size: 0.82rem; color: #6B655C; font-weight: 500; display: block;">
                                                {{ $p->name }}
                                            </span>
                                        @else
                                            {{ $p->name }}
                                        @endif
                                    </strong>
                                    <span style="font-size: 0.78rem; color: #8A8175;">{{ $p->subtitle ?: 'Natural & Certified' }}</span>
                                </div>
                            </div>
                        </td>
                        <td><code style="font-size: 0.8rem; background-color: #F5EFE6; padding: 2px 6px; border-radius: 3px;">{{ $p->sku ?: '—' }}</code></td>
                        <td>
                            @php $pCatId = $p->primary_category_id ?? ''; @endphp
                            <form action="{{ route('admin.products.assign_category', $p->id) }}" method="POST" onsubmit="sessionStorage.setItem('prod_scroll_y', String(window.scrollY));">
                                @csrf
                                <select name="category_id" class="admin-select" style="padding: 4px 8px; font-size: 0.78rem; min-width: 155px;" onchange="sessionStorage.setItem('prod_scroll_y', String(window.scrollY)); this.form.submit()">
                                    <option value="">— Uncategorised —</option>
                                    @foreach($allCategories as $catOpt)
                                        <option value="{{ $catOpt->id }}" {{ (string)$pCatId === (string)$catOpt->id ? 'selected' : '' }}>
                                            {{ $catOpt->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                            @if($p->categories->count() > 1)
                                <div style="font-size: 0.7rem; color: #78716C; margin-top: 3px;">+{{ $p->categories->count() - 1 }} more</div>
                            @endif
                        </td>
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
                            <form action="{{ route('admin.products.toggle', $p->id) }}" method="POST" style="display:inline;" onsubmit="sessionStorage.setItem('prod_scroll_y', String(window.scrollY));">
                                @csrf
                                <button type="submit" class="status-pill {{ $p->is_active ? 'status-delivered' : 'status-processing' }}" style="border:none; cursor:pointer;" title="Click to toggle Visible / Hidden">
                                    {{ $p->is_active ? '● Active' : '○ Hidden' }}
                                </button>
                            </form>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 6px; align-items: center;">
                                <!-- WhatsApp Share matching Screenshot 5 -->
                                <a href="https://wa.me/?text={{ urlencode('Check out ' . $p->name . ' (' . $p->formatted_price . ') from DIVINGEMS: ' . route('products.show', $p->slug)) }}" 
                                   target="_blank" 
                                   class="btn-admin-table-action" 
                                   style="background: #E8F5E9; color: #1B5E20; border-color: #C8E6C9; display: inline-flex; align-items: center; gap: 4px;" 
                                   title="Share on WhatsApp">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2z"/>
                                    </svg>
                                    Share
                                </a>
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

        <div style="padding: 16px 20px; border-top: 1px solid var(--admin-border); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
            <div style="font-size: 0.84rem; color: #6B655C;">
                Showing <strong>{{ $products->firstItem() ?? 0 }}</strong>–<strong>{{ $products->lastItem() ?? 0 }}</strong> of <strong>{{ $products->total() }}</strong> products
            </div>
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                @if(($perPageInput ?? '15') !== 'all')
                    {{ $products->links() }}
                    <a href="{{ request()->fullUrlWithQuery(['per_page' => 'all', 'page' => 1]) }}" class="btn-admin-gold" style="padding: 6px 14px; font-size: 0.82rem; font-weight: 700;">
                        All ({{ $products->total() }})
                    </a>
                @else
                    <span style="font-size: 0.82rem; color: #7D561F; font-weight: 700; padding: 6px 12px; background: #FFFDF9; border: 1px solid #D4AF37; border-radius: 4px;">
                        All {{ $products->total() }} Products Shown
                    </span>
                    <a href="{{ request()->fullUrlWithQuery(['per_page' => '15', 'page' => 1]) }}" class="btn-admin-white" style="padding: 6px 14px; font-size: 0.82rem;">
                        Show 15 / page
                    </a>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const y = sessionStorage.getItem('prod_scroll_y');
            if (y !== null) {
                window.scrollTo(0, parseInt(y, 10) || 0);
                sessionStorage.removeItem('prod_scroll_y');
            }
        });
    </script>

@endsection
