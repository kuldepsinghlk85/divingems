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

            <a href="{{ route('admin.products.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.products.index') ? 'active' : '' }}">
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

            <a href="{{ route('admin.slider') }}" class="sidebar-nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                Trust & Proof Banners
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
                Orders
            </a>

            <a href="{{ route('admin.orders.index') }}" class="sidebar-nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                Invoice Designer
            </a>

            <a href="{{ route('admin.enquiries.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                Enquiries
            </a>

            <a href="{{ route('admin.coupons') }}" class="sidebar-nav-link {{ request()->routeIs('admin.coupons') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path></svg>
                Coupons
            </a>

            <a href="{{ route('admin.activity') }}" class="sidebar-nav-link {{ request()->routeIs('admin.activity') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                Activity Logs
            </a>

            <a href="{{ route('admin.settings') }}" class="sidebar-nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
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

        <!-- Main Content Body -->
        <main class="admin-content-body">
            @yield('content')
        </main>
    </div>

</body>
</html>
