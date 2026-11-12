@extends('layouts.admin')

@section('title', 'Admin Dashboard — DIVINGEMS')
@section('breadcrumb', 'Dashboard')

@section('content')

    <!-- Preview Alert matching 06-admin-dashboard.png -->
    <div class="admin-preview-alert">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="16" x2="12" y2="12"></line>
            <line x1="12" y1="8" x2="12.01" y2="8"></line>
        </svg>
        <span>DESIGN PREVIEW — Illustrative dashboard data</span>
    </div>

    <!-- Header & Action Buttons -->
    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Dashboard</h1>
            <p class="admin-page-sub">Your collections, content and orders at a glance.</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('admin.products.create') }}" class="btn-admin-gold">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                Add Product
            </a>
            <a href="{{ route('home') }}" target="_blank" class="btn-admin-white">
                View Store
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
            </a>
        </div>
    </div>

    <!-- 4 Stats Cards (06-admin-dashboard.png) -->
    <div class="admin-stats-grid">
        <!-- Card 1: Total Products -->
        <div class="admin-stat-card">
            <div class="stat-icon-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16.5 9.4 7.5 4.21"></polyline><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Products</div>
                <div class="stat-value">{{ $totalProducts }}</div>
                <a href="{{ route('admin.products.related') }}" class="stat-pill-btn">
                    🔗 Manage Related Products
                </a>
            </div>
        </div>

        <!-- Card 2: Orders -->
        <div class="admin-stat-card">
            <div class="stat-icon-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Orders</div>
                <div class="stat-value">{{ $totalOrders }}</div>
            </div>
        </div>

        <!-- Card 3: Published Articles -->
        <div class="admin-stat-card">
            <div class="stat-icon-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Published Articles</div>
                <div class="stat-value">{{ $publishedArticles }}</div>
            </div>
        </div>

        <!-- Card 4: Enquiries -->
        <div class="admin-stat-card">
            <div class="stat-icon-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Enquiries</div>
                <div class="stat-value">{{ $totalEnquiries }}</div>
            </div>
        </div>
    </div>

    <!-- Row 2: Recent Orders & Quick Actions (06-admin-dashboard.png) -->
    <div class="admin-dashboard-row-2">
        <!-- Recent Orders -->
        <div class="admin-box">
            <h2 class="admin-box-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                Recent Orders
            </h2>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Product</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders->take(3) as $order)
                        @php
                            $firstItem = $order->items->first();
                            $p = $firstItem ? $firstItem->product : null;
                            $thumb = $p ? $p->main_image_url : asset('images/admin/scorpio-table-thumb.png');
                            
                            // Specific thumbnail matches from reference if present
                            if (str_contains($order->order_number, '1003')) {
                                $thumb = asset('images/admin/scorpio-table-thumb.png');
                            } elseif (str_contains($order->order_number, '1002')) {
                                $thumb = asset('images/admin/om-table-thumb.png');
                            } elseif (str_contains($order->order_number, '1001')) {
                                $thumb = asset('images/admin/amethyst-table-thumb.png');
                            }
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('admin.orders.show', $order->id) }}" style="font-weight: 600; color: #1F1D1A; text-decoration: none;">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td>
                                <div class="table-product-cell">
                                    <img src="{{ $thumb }}" alt="{{ $firstItem->product_name ?? 'Jewellery' }}" class="table-product-thumb">
                                    <span>{{ $firstItem->product_name ?? 'Scorpio Bracelet' }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="status-pill status-{{ strtolower($order->order_status) }}">
                                    {{ ucfirst($order->order_status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Quick Actions (6 Grid) -->
        <div class="admin-box">
            <h2 class="admin-box-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                Quick Actions
            </h2>

            <div class="quick-actions-grid">
                <a href="{{ route('admin.products.create') }}" class="quick-action-card">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                    <span>Add Product</span>
                </a>

                <a href="{{ route('admin.articles.create') }}" class="quick-action-card">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                    <span>Add Article</span>
                </a>

                <a href="{{ route('admin.media') }}" class="quick-action-card">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                    <span>Upload Media</span>
                </a>

                <a href="{{ route('admin.slider') }}" class="quick-action-card">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                    <span>Edit Slider</span>
                </a>

                <a href="{{ route('admin.social') }}" class="quick-action-card">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
                    <span>Social Links</span>
                </a>

                <a href="{{ route('admin.coupons') }}" class="quick-action-card">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                    <span>Create Coupon</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Row 3: Content & Publishing & Collection Overview (06-admin-dashboard.png) -->
    <div class="admin-dashboard-row-3">
        <!-- Content & Publishing -->
        <div class="admin-box">
            <h2 class="admin-box-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
                Content & Publishing
            </h2>

            <div class="content-pub-list">
                <!-- Homepage Slider -->
                <div class="content-pub-row">
                    <div class="content-pub-left">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                        <span>Homepage Slider</span>
                    </div>
                    <span class="badge-tag badge-tag-gray">{{ $slidesCount }} slides</span>
                    <a href="{{ route('admin.slider') }}" class="btn-admin-table-action">Manage</a>
                </div>

                <!-- Blog & Articles -->
                <div class="content-pub-row">
                    <div class="content-pub-left">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                        <span>Blog & Articles</span>
                    </div>
                    <span class="badge-tag badge-tag-gray">{{ $publishedArticles }} published / {{ $draftArticles }} drafts</span>
                    <a href="{{ route('admin.articles.index') }}" class="btn-admin-table-action">Edit</a>
                </div>

                <!-- Social Media Hub -->
                <div class="content-pub-row">
                    <div class="content-pub-left">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
                        <span>Social Media Hub</span>
                    </div>
                    <span class="badge-tag badge-tag-yellow">Links pending</span>
                    <a href="{{ route('admin.social') }}" class="btn-admin-table-action">Connect</a>
                </div>

                <!-- Product Descriptions -->
                <div class="content-pub-row">
                    <div class="content-pub-left">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                        <span>Product Descriptions</span>
                    </div>
                    <span class="badge-tag badge-tag-pink">Review needed</span>
                    <a href="{{ route('admin.products.index') }}" class="btn-admin-table-action">Review</a>
                </div>
            </div>
        </div>

        <!-- Collection Overview -->
        <div class="admin-box">
            <h2 class="admin-box-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path></svg>
                Collection Overview
            </h2>

            <div class="collection-overview-list">
                @foreach($collections as $col)
                    <div class="collection-overview-row">
                        <div class="collection-overview-info">
                            <img src="{{ asset($col['image']) }}" alt="{{ $col['name'] }}" class="collection-thumb-img">
                            <div>
                                <div class="collection-name">{{ $col['name'] }}</div>
                                <div class="collection-sub">{{ $col['products_count'] }} products &bull; {{ $col['categories_count'] }} categories</div>
                            </div>
                        </div>
                        <a href="{{ route('admin.products.index', ['category' => $col['slug']]) }}" style="color: #6B655C; font-size: 0.82rem; font-weight: 500; text-decoration: none;">
                            Manage &rsaquo;
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Store Setup Bottom Bar (06-admin-dashboard.png) -->
    <div class="store-setup-bar">
        <div class="store-setup-left">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
            <div>
                <div class="setup-title">Store setup</div>
                <div class="setup-sub">Complete key settings to keep your store ready.</div>
            </div>
        </div>

        <div class="store-setup-checkpoints">
            <!-- Product details -->
            <div class="setup-item">
                <span class="setup-dot-done">✓</span>
                <span><strong>Product details</strong> Configured</span>
            </div>

            <!-- Social profiles -->
            <div class="setup-item">
                <span class="setup-dot-done">✓</span>
                <span><strong>Social profiles</strong> Connected</span>
            </div>

            <!-- Payments -->
            <div class="setup-item">
                <span class="setup-dot-pending"></span>
                <span><strong>Payments</strong> <span class="text-pending">Setup pending</span></span>
            </div>

            <!-- Shipping -->
            <div class="setup-item">
                <span class="setup-dot-pending"></span>
                <span><strong>Shipping</strong> <span class="text-pending">Setup pending</span></span>
            </div>
        </div>

        <div>
            <a href="{{ route('admin.settings') }}" style="color: #7D5D1D; font-weight: 600; font-size: 0.88rem; text-decoration: none;">
                Open Settings →
            </a>
        </div>
    </div>

@endsection
