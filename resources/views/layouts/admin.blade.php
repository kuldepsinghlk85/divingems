<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DIVINGEMS Admin Portal')</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="admin-body">

    <!-- Sidebar Matching 06-admin-dashboard.png -->
    <aside class="admin-sidebar">
        <!-- Brand Logo Header -->
        <div class="sidebar-logo-box">
            <a href="{{ route('admin.dashboard') }}" style="display: flex; flex-direction: column; align-items: center; text-decoration: none;">
                <svg width="40" height="40" viewBox="0 0 100 100" fill="none" stroke="#D4AF37" style="margin-bottom: 6px;">
                    <circle cx="50" cy="50" r="16" stroke="#D4AF37" stroke-width="2.5" />
                    <path d="M50 8 V24 M50 76 V92 M8 50 H24 M76 50 H92" stroke="#D4AF37" stroke-width="2.5" stroke-linecap="round" />
                    <path d="M20.3 20.3 L31.6 31.6 M68.4 68.4 L79.7 79.7 M20.3 79.7 L31.6 68.4 M68.4 31.6 L79.7 20.3" stroke="#D4AF37" stroke-width="2.5" stroke-linecap="round" />
                    <polygon points="50,38 60,50 50,62 40,50" fill="#D4AF37" opacity="0.6"/>
                </svg>
                <span class="sidebar-brand-name">DIVINGEMS<sup style="font-size: 0.6em;">®</sup></span>
                <span class="sidebar-brand-sub">ADMIN PANEL</span>
            </a>
        </div>

        <!-- Navigation Menu -->
        <div class="sidebar-nav-container">
            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                Dashboard
            </a>

            <!-- Analytics -->
            <a href="{{ route('admin.activity') }}" class="sidebar-nav-link {{ request()->routeIs('admin.activity') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                Analytics
            </a>

            <!-- Section: CATALOGUE -->
            <div class="sidebar-section-heading">CATALOGUE</div>

            <a href="{{ route('admin.categories.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
                Categories
            </a>

            <a href="{{ route('admin.products.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.products.*') && !request()->routeIs('admin.products.import') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                Products
            </a>

            <a href="{{ route('admin.products.related') }}" class="sidebar-nav-link {{ request()->routeIs('admin.products.related') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path></svg>
                Combos & Gift Sets
            </a>

            <a href="{{ route('admin.subscriptions') }}" class="sidebar-nav-link {{ request()->routeIs('admin.subscriptions') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"></polyline><polyline points="1 20 1 14 7 14"></polyline><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
                Subscriptions & Reminders
            </a>

            <a href="{{ route('admin.products.import') }}" class="sidebar-nav-link {{ request()->routeIs('admin.products.import') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                Smart Import
            </a>

            <!-- Section: CONTENT -->
            <div class="sidebar-section-heading">CONTENT & DESIGN</div>

            <a href="{{ route('admin.designer.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.designer.*') ? 'active' : '' }}" style="{{ request()->routeIs('admin.designer.*') ? 'background: rgba(212, 175, 55, 0.15); color: #D4AF37; font-weight: 700;' : 'color: #D4AF37; font-weight: 600;' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                होम पेज डिजाइनर
            </a>

            <a href="{{ route('admin.slider') }}" class="sidebar-nav-link {{ request()->routeIs('admin.slider') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                Homepage Slider
            </a>

            <a href="{{ route('admin.trust') }}" class="sidebar-nav-link {{ request()->routeIs('admin.trust*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                Trust & Proof Banners
            </a>

            <a href="{{ route('admin.mission') }}" class="sidebar-nav-link {{ request()->routeIs('admin.mission*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 12 12 22 22 12"></polygon><circle cx="12" cy="12" r="3"></circle></svg>
                Mission & Philosophy
            </a>

            <a href="{{ route('admin.header_themes') }}" class="sidebar-nav-link {{ request()->routeIs('admin.header_themes*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
                Page Themes & Banners
            </a>

            <a href="{{ route('admin.articles.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                Blog & Articles
            </a>

            <a href="{{ route('admin.social') }}" class="sidebar-nav-link {{ request()->routeIs('admin.social') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
                Social Media Hub
            </a>

            <a href="{{ route('admin.media') }}" class="sidebar-nav-link {{ request()->routeIs('admin.media') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                Media Library
            </a>

            <!-- Section: BUSINESS -->
            <div class="sidebar-section-heading">BUSINESS</div>

            <a href="{{ route('admin.orders.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                Orders & Tracking
            </a>

            @php $openQueriesCount = \App\Models\OrderQuery::whereIn('status', ['open', 'in_progress'])->count(); @endphp
            <a href="{{ route('admin.order_queries.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.order_queries.*') ? 'active' : '' }}" style="display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                    <span>Order Queries</span>
                </div>
                @if($openQueriesCount > 0)
                    <span style="background: #DC2626; color: #fff; font-size: 11px; font-weight: 700; padding: 1px 7px; border-radius: 10px;">{{ $openQueriesCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.clients.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                Clients & Registrations
            </a>

            @php $newEnquiryCount = \App\Models\Enquiry::where('status', 'new')->count(); @endphp
            <a href="{{ route('admin.enquiries.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}" style="display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                    <span>Product Enquiries</span>
                </div>
                @if($newEnquiryCount > 0)
                    <span style="background: #D97706; color: #fff; font-size: 11px; font-weight: 700; padding: 1px 7px; border-radius: 10px;">{{ $newEnquiryCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.delivery.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.delivery.index') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                Delivery & Shiprocket
            </a>

            <a href="{{ route('admin.delivery.ndr') }}" class="sidebar-nav-link {{ request()->routeIs('admin.delivery.ndr*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"></polyline><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path></svg>
                NDR & Returns
            </a>

            <a href="{{ route('admin.delivery.settings') }}" class="sidebar-nav-link {{ request()->routeIs('admin.delivery.settings*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                Shiprocket Setup & Rates
            </a>

            <a href="{{ route('admin.invoice_designer.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.invoice_designer.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                Receipt / Invoice Designer
            </a>

            @php $unreadCount = \App\Models\Notification::where('is_read', false)->count(); @endphp
            <a href="{{ route('admin.notifications.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}" style="display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                    <span>Notifications</span>
                </div>
                @if($unreadCount > 0)
                    <span style="background: #16A34A; color: #fff; font-size: 11px; font-weight: 700; padding: 1px 7px; border-radius: 10px;">{{ $unreadCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.templates') }}" class="sidebar-nav-link {{ request()->routeIs('admin.templates*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                Templates
            </a>

            <a href="{{ route('admin.coupons') }}" class="sidebar-nav-link {{ request()->routeIs('admin.coupons*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path></svg>
                Coupons
            </a>

            <a href="{{ route('admin.activity') }}" class="sidebar-nav-link {{ request()->routeIs('admin.activity*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                Activity Logs
            </a>

            <a href="{{ route('admin.settings') }}" class="sidebar-nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                Settings
            </a>
        </div>

        <!-- Sidebar User Footer -->
        <div class="sidebar-user-footer">
            <div class="sidebar-user-info">
                <div class="sidebar-user-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'SA', 0, 2)) }}
                </div>
                <div class="sidebar-user-name">Store Admin</div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="sidebar-logout-btn" style="background:none; border:none; cursor:pointer;" title="Logout">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="admin-main-wrapper">
        <!-- Topbar -->
        <header class="admin-topbar">
            <div class="admin-breadcrumbs">
                <a href="{{ route('admin.dashboard') }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
                </a>
                <span>/</span>
                <span>Admin</span>
                <span>/</span>
                <strong style="color: #1F1D1A;">@yield('breadcrumb', 'Dashboard')</strong>
            </div>

            <div class="admin-top-actions">
                <div class="admin-search-wrap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="text" class="admin-search-input" placeholder="Search products, orders, articles...">
                </div>

                <a href="{{ route('admin.enquiries.index') }}" class="admin-top-icon-btn" title="Notifications">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                    <span class="admin-bell-badge"></span>
                </a>

                <div class="admin-avatar-small" title="Logged in as Store Admin">
                    {{ strtoupper(substr(auth()->user()->name ?? 'SA', 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- Flash messages in admin -->
        @if(session('success'))
            <div style="background-color: #E8F5E9; border-bottom: 1px solid #C8E6C9; color: #1B5E20; padding: 10px 32px; font-size: 0.88rem; font-weight: 500;">
                ✓ {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="background-color: #FFEBEE; border-bottom: 1px solid #FFCDD2; color: #B71C1C; padding: 10px 32px; font-size: 0.88rem; font-weight: 500;">
                ✕ {{ session('error') }}
            </div>
        @endif

        <!-- Top Order Alert Bar (matching functional screenshots) -->
        @php
            $latestAlertOrder = \App\Models\Order::with('items')->latest()->first();
        @endphp
        @if($latestAlertOrder)
            <div class="admin-top-order-alert" id="adminTopOrderAlert">
                <div class="admin-top-order-alert-left">
                    <div class="alert-bell-pulse">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                        <span class="bell-ping-dot"></span>
                    </div>
                    <span class="order-alert-badge">🎉 NEW ORDER RECEIVED!</span>
                    <div class="order-alert-details">
                        <strong>New Order {{ $latestAlertOrder->order_number }}</strong> — 
                        <span class="order-alert-price">₹{{ number_format($latestAlertOrder->total_amount, 2) }}</span>
                        <span class="order-alert-meta">
                            {{ $latestAlertOrder->shipping_name ?: 'Customer' }} · {{ $latestAlertOrder->shipping_phone ?: '+91 9194269505' }} · {{ $latestAlertOrder->items->count() ?: 1 }} Item(s) · {{ strtoupper($latestAlertOrder->payment_method ?: 'COD') }}
                        </span>
                    </div>
                </div>
                <div class="admin-top-order-alert-actions">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $latestAlertOrder->shipping_phone ?: '919194269505') }}?text={{ urlencode('Namaste ' . ($latestAlertOrder->shipping_name ?: 'Valued Patron') . ', your sacred DIVINGEMS order ' . $latestAlertOrder->order_number . ' (₹' . number_format($latestAlertOrder->total_amount, 2) . ') has been received and is under preparation with laboratory documentation.') }}" target="_blank" class="btn-alert-whatsapp" title="Send WhatsApp alert to customer / team">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2z"/>
                        </svg>
                        Admin WhatsApp Alert
                    </a>
                    <a href="{{ route('admin.orders.show', $latestAlertOrder->id) }}" class="btn-alert-view">
                        📦 View Orders
                    </a>
                    <button type="button" class="alert-close-btn" onclick="document.getElementById('adminTopOrderAlert').style.display='none'" title="Dismiss Alert">&times;</button>
                </div>
            </div>
        @endif

        <!-- Main Content Body -->
        <main class="admin-content-body">
            @yield('content')
        </main>
    </div>

    <!-- Floating Voice Dictation Indicator -->
    <div id="globalVoiceFloater" class="voice-indicator-floater">
        <div style="display: flex; align-items: center; gap: 8px;">
            <div style="width: 10px; height: 10px; border-radius: 50%; background: #EF5350; animation: pingDot 1s infinite;"></div>
            <strong id="voiceFloaterStatus" style="font-size: 13px;">बोलिए... Listening</strong>
        </div>
        <div class="voice-wave-anim">
            <span class="voice-wave-bar"></span>
            <span class="voice-wave-bar"></span>
            <span class="voice-wave-bar"></span>
            <span class="voice-wave-bar"></span>
        </div>
        <button type="button" onclick="stopGlobalVoiceDictation()" style="background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); color: #FFF; padding: 4px 10px; border-radius: 12px; font-size: 11px; cursor: pointer;">
            Stop ⏹
        </button>
    </div>

    <!-- Universal Media Library & Image Uploader Modal -->
    <div id="universalMediaPickerModal" class="admin-modal-backdrop">
        <div class="admin-modal-window">
            <div class="admin-modal-header">
                <div>
                    <h3 class="admin-modal-title">Media Library & Image Uploader</h3>
                    <div style="font-size: 12px; color: #7A7670;">Select existing photo or drag & drop a new file directly</div>
                </div>
                <button type="button" class="alert-close-btn" onclick="closeMediaPicker()">&times;</button>
            </div>

            <div style="background: #FAF7F2; padding: 12px 24px; border-bottom: 1px solid #EAE0CE; display: flex; gap: 14px; align-items: center; justify-content: space-between; flex-wrap: wrap;">
                <div style="display: flex; gap: 10px; align-items: center; flex: 1; max-width: 450px;">
                    <input type="text" id="mediaSearchInput" placeholder="Search images by name (e.g. bracelet, ruby, mala)..." 
                           style="width: 100%; padding: 8px 12px; border: 1px solid #D8CFC4; border-radius: 4px; font-size: 13px;">
                </div>
                
                <div style="display: flex; gap: 10px; align-items: center;">
                    <label class="btn-admin-gold" style="padding: 7px 16px; font-size: 12px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; margin: 0;">
                        <span>⬆ Upload New Image</span>
                        <input type="file" id="mediaPickerFileInput" accept="image/*" style="display: none;" onchange="handleMediaPickerUpload(this)">
                    </label>
                </div>
            </div>

            <div class="admin-modal-body">
                <div id="mediaPickerLoading" style="display: none; text-align: center; padding: 40px; color: #A67C37; font-weight: 600;">
                    Loading media items...
                </div>
                <div id="mediaPickerGrid" class="media-grid-picker">
                    <!-- Populated dynamically via AJAX -->
                </div>
            </div>
        </div>
    </div>

    <!-- Universal Functional JavaScript -->
    <script>
        // -------------------------------------------------------------
        // 1. GLOBAL VOICE-TO-TEXT DICTATION (HINDI & ENGLISH)
        // -------------------------------------------------------------
        let globalSpeechRecognition = null;
        let activeVoiceTargetInput = null;
        let currentVoiceLang = 'hi-IN'; // default Hindi, toggles with English

        function setVoiceLanguage(lang) {
            currentVoiceLang = (lang === 'en') ? 'en-IN' : 'hi-IN';
            const statusLabel = document.getElementById('voiceFloaterStatus');
            if (statusLabel) {
                statusLabel.textContent = (currentVoiceLang === 'hi-IN') ? 'बोलिए (Listening in Hindi)...' : 'Speak now (Listening in English)...';
            }
        }

        function toggleVoiceDictate(targetSelector, lang = null) {
            if (lang) {
                setVoiceLanguage(lang);
            }

            const targetEl = (typeof targetSelector === 'string') ? document.querySelector(targetSelector) : targetSelector;
            if (!targetEl) {
                console.warn('Target element not found for voice dictate: ' + targetSelector);
                return;
            }

            const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
            if (!SpeechRec) {
                alert('Voice-to-Text is not supported in this browser. Please use Google Chrome or Microsoft Edge.');
                return;
            }

            if (globalSpeechRecognition) {
                stopGlobalVoiceDictation();
                return;
            }

            activeVoiceTargetInput = targetEl;
            globalSpeechRecognition = new SpeechRec();
            globalSpeechRecognition.lang = currentVoiceLang;
            globalSpeechRecognition.continuous = true;
            globalSpeechRecognition.interimResults = true;

            const floater = document.getElementById('globalVoiceFloater');
            const statusLabel = document.getElementById('voiceFloaterStatus');
            if (floater) floater.style.display = 'flex';
            if (statusLabel) {
                statusLabel.textContent = (currentVoiceLang === 'hi-IN') ? 'बोलिए (Listening in Hindi)...' : 'Speak now (Listening in English)...';
            }

            // Highlight target
            targetEl.style.boxShadow = '0 0 0 3px rgba(212, 175, 55, 0.4)';

            globalSpeechRecognition.onresult = function(event) {
                let finalTranscript = '';
                for (let i = event.resultIndex; i < event.results.length; ++i) {
                    if (event.results[i].isFinal) {
                        finalTranscript += event.results[i][0].transcript;
                    }
                }
                if (finalTranscript) {
                    if (targetEl.tagName === 'INPUT' || targetEl.tagName === 'TEXTAREA') {
                        const cur = targetEl.value;
                        targetEl.value = cur ? (cur + ' ' + finalTranscript.trim()) : finalTranscript.trim();
                        targetEl.dispatchEvent(new Event('input', { bubbles: true }));
                    } else if (targetEl.isContentEditable) {
                        targetEl.focus();
                        document.execCommand('insertText', false, ' ' + finalTranscript.trim());
                    }
                }
            };

            globalSpeechRecognition.onerror = function(event) {
                console.warn('Speech recognition error:', event.error);
                if (event.error === 'not-allowed') {
                    alert('Microphone access was denied. Please allow microphone permissions in your browser address bar.');
                }
                stopGlobalVoiceDictation();
            };

            globalSpeechRecognition.onend = function() {
                stopGlobalVoiceDictation();
            };

            try {
                globalSpeechRecognition.start();
            } catch(e) {
                console.error(e);
            }
        }

        function stopGlobalVoiceDictation() {
            if (globalSpeechRecognition) {
                try { globalSpeechRecognition.stop(); } catch(e) {}
                globalSpeechRecognition = null;
            }
            const floater = document.getElementById('globalVoiceFloater');
            if (floater) floater.style.display = 'none';
            if (activeVoiceTargetInput) {
                activeVoiceTargetInput.style.boxShadow = '';
                activeVoiceTargetInput = null;
            }
        }

        // -------------------------------------------------------------
        // 2. HINDI TO ENGLISH TRANSLITERATION & SLUG ENGINE
        // -------------------------------------------------------------
        const spiritualDict = {
            'रुद्राक्ष': 'Rudraksha',
            'ब्रेसलेट': 'Bracelet',
            'माला': 'Mala',
            'रत्न': 'Gemstone',
            'स्फटिक': 'Sphatik',
            'माणिक': 'Ruby',
            'पन्ना': 'Emerald',
            'पुखराज': 'Yellow Sapphire',
            'नीलम': 'Blue Sapphire',
            'मोती': 'Pearl',
            'गोमेद': 'Hessonite Garnet',
            'लहसुनिया': 'Cats Eye',
            'यंत्र': 'Yantra',
            'पिरामिड': 'Pyramid',
            'कवच': 'Kavach',
            'सूर्य': 'Surya Sun',
            'चन्द्र': 'Chandra Moon',
            'चांदी': 'Silver',
            'सोना': 'Gold',
            'नवग्रह': 'Navgrah 9 Planets',
            'वास्तु': 'Vastu',
            'ऊर्जा': 'Energy',
            'प्राकृतिक': 'Natural',
            'शुद्ध': 'Pure',
            'सर्टिफाइड': 'Certified',
            'सर्टिफिकेट': 'Certificate'
        };

        const hindiCharMap = {
            'क':'k','ख':'kh','ग':'g','घ':'gh','ङ':'ng',
            'च':'ch','छ':'chh','ज':'j','झ':'jh','ञ':'ny',
            'ट':'t','ठ':'th','ड':'d','ढ':'dh','ण':'n',
            'त':'t','थ':'th','द':'d','ध':'dh','न':'n',
            'प':'p','फ':'ph','ब':'b','भ':'bh','म':'m',
            'य':'y','र':'r','ल':'l','व':'v','श':'sh',
            'ष':'sh','स':'s','ह':'h',
            'ा':'a','ि':'i','ी':'ee','ु':'u','ू':'oo',
            'े':'e','ै':'ai','ो':'o','ौ':'au','ं':'n','्':''
        };

        function transliterateHindi(text) {
            if (!text) return '';
            let out = text;
            // First check dictionary phrases
            for (const [hindi, eng] of Object.entries(spiritualDict)) {
                out = out.split(hindi).join(eng);
            }
            // Character map remaining
            let res = '';
            for (let i = 0; i < out.length; i++) {
                const char = out[i];
                res += hindiCharMap[char] !== undefined ? hindiCharMap[char] : char;
            }
            return res.replace(/\s+/g, ' ').trim();
        }

        function createSlug(text) {
            return text
                .toString()
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }

        function transformHindiToEnglish(sourceHindiSelector, targetEngSelector, targetSlugSelector = null) {
            const hindiEl = document.querySelector(sourceHindiSelector);
            const engEl = document.querySelector(targetEngSelector);
            if (!hindiEl || !engEl) return;

            const hindiVal = hindiEl.value;
            if (!hindiVal) {
                alert('कृपया पहले हिंदी में नाम या शीर्षक लिखें या बोलें।');
                return;
            }

            const converted = transliterateHindi(hindiVal);
            engEl.value = converted;
            engEl.dispatchEvent(new Event('input', { bubbles: true }));

            if (targetSlugSelector) {
                const slugEl = document.querySelector(targetSlugSelector);
                if (slugEl) {
                    slugEl.value = createSlug(converted);
                    slugEl.dispatchEvent(new Event('input', { bubbles: true }));
                }
            }
        }

        // -------------------------------------------------------------
        // 3. UNIVERSAL MEDIA LIBRARY PICKER MODAL
        // -------------------------------------------------------------
        let targetMediaInput = null;
        let targetMediaPreview = null;
        let cachedMediaItems = [];

        function openMediaPicker(targetInputSelector, previewImgSelector = null) {
            targetMediaInput = document.querySelector(targetInputSelector);
            targetMediaPreview = previewImgSelector ? document.querySelector(previewImgSelector) : null;

            const modal = document.getElementById('universalMediaPickerModal');
            if (modal) {
                modal.style.display = 'flex';
                loadMediaLibrary();
            }
        }

        function closeMediaPicker() {
            const modal = document.getElementById('universalMediaPickerModal');
            if (modal) modal.style.display = 'none';
        }

        function loadMediaLibrary(searchTerm = '') {
            const grid = document.getElementById('mediaPickerGrid');
            const loading = document.getElementById('mediaPickerLoading');
            if (!grid) return;

            loading.style.display = 'block';
            grid.innerHTML = '';

            fetch('{{ route("admin.media.json") }}' + (searchTerm ? '?search=' + encodeURIComponent(searchTerm) : ''))
                .then(res => res.json())
                .then(data => {
                    loading.style.display = 'none';
                    if (data.success && data.data) {
                        cachedMediaItems = data.data;
                        renderMediaCards(data.data);
                    }
                })
                .catch(err => {
                    loading.style.display = 'none';
                    console.error('Error fetching media:', err);
                });
        }

        function renderMediaCards(items) {
            const grid = document.getElementById('mediaPickerGrid');
            if (!grid) return;

            if (items.length === 0) {
                grid.innerHTML = '<div style="grid-column: 1/-1; text-align: center; color: #777; padding: 30px;">No images found. Upload a new image using the button above.</div>';
                return;
            }

            let html = '';
            items.forEach(item => {
                html += `
                    <div class="media-picker-card" onclick="selectMediaItem('${item.relative_path}', '${item.url}')" title="${item.title}">
                        <img src="${item.url}" alt="${item.title}" loading="lazy" onerror="this.src='/images/logo-gold.png'">
                        <div class="media-title">${item.title}</div>
                    </div>
                `;
            });
            grid.innerHTML = html;
        }

        function selectMediaItem(relativePath, fullUrl) {
            if (targetMediaInput) {
                targetMediaInput.value = relativePath;
                targetMediaInput.dispatchEvent(new Event('input', { bubbles: true }));
                targetMediaInput.dispatchEvent(new Event('change', { bubbles: true }));
            }
            if (targetMediaPreview) {
                targetMediaPreview.src = fullUrl;
                targetMediaPreview.style.display = 'block';
            }
            closeMediaPicker();
        }

        function handleMediaPickerUpload(fileInput) {
            if (!fileInput.files || fileInput.files.length === 0) return;
            const file = fileInput.files[0];

            const formData = new FormData();
            formData.append('file', file);
            formData.append('_token', '{{ csrf_token() }}');

            const loading = document.getElementById('mediaPickerLoading');
            loading.style.display = 'block';
            loading.textContent = 'Uploading image...';

            fetch('{{ route("admin.media.upload") }}', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                loading.style.display = 'none';
                if (data.success && data.media) {
                    selectMediaItem(data.media.relative_path, data.media.url);
                } else {
                    alert('Upload failed: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(err => {
                loading.style.display = 'none';
                console.error('Upload error:', err);
                alert('Upload error. Please try again.');
            });
        }

        // Live Search in Media Picker
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('mediaSearchInput');
            if (searchInput) {
                let debounceTimer;
                searchInput.addEventListener('input', function() {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(() => {
                        loadMediaLibrary(searchInput.value.trim());
                    }, 300);
                });
            }
        });

        // -------------------------------------------------------------
        // 4. WHATSAPP CUSTOMER MESSENGER HELPER
        // -------------------------------------------------------------
        function openWhatsAppChat(phone, message = '') {
            const cleanPhone = phone ? phone.replace(/[^0-9]/g, '') : '';
            const url = `https://wa.me/${cleanPhone}?text=${encodeURIComponent(message)}`;
            window.open(url, '_blank');
        }

        // Preview local image file on input change
        function previewLocalImage(input, previewSelector = '#productCoverPreview, #editProductCoverPreview') {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewEl = document.querySelector(previewSelector);
                    if (previewEl) {
                        previewEl.src = e.target.result;
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
