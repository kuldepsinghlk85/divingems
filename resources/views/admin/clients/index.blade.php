@extends('layouts.admin')

@section('title', 'Client Registrations & Profiles — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Clients & Registrations')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Client Registrations & Directory</h1>
            <p class="admin-page-sub">Manage registered customers, mobile registrations, saved addresses, order tracking statuses & support queries.</p>
        </div>
        <div class="admin-header-buttons">
            <button type="button" onclick="document.getElementById('registerClientCard').style.display='block'; document.getElementById('regPhone').focus();" class="btn-admin-gold">
                + Register New Client
            </button>
        </div>
    </div>

    <!-- KPI Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 22px;">
        <div class="admin-card" style="padding: 18px; margin: 0;">
            <div style="font-size: 0.76rem; color: #78716C; text-transform: uppercase;">Total Clients</div>
            <div style="font-family: 'Cormorant Garamond', serif; font-size: 2rem; font-weight: 700;">{{ $stats['total_clients'] }}</div>
        </div>
        <div class="admin-card" style="padding: 18px; margin: 0;">
            <div style="font-size: 0.76rem; color: #78716C; text-transform: uppercase;">With Saved Addresses</div>
            <div style="font-family: 'Cormorant Garamond', serif; font-size: 2rem; font-weight: 700; color: #7D561F;">{{ $stats['with_addresses'] }}</div>
        </div>
        <div class="admin-card" style="padding: 18px; margin: 0;">
            <div style="font-size: 0.76rem; color: #78716C; text-transform: uppercase;">Registered Today</div>
            <div style="font-family: 'Cormorant Garamond', serif; font-size: 2rem; font-weight: 700; color: #166534;">{{ $stats['today_registered'] }}</div>
        </div>
        <div class="admin-card" style="padding: 18px; margin: 0;">
            <div style="font-size: 0.76rem; color: #78716C; text-transform: uppercase;">Open Order Queries</div>
            <div style="font-family: 'Cormorant Garamond', serif; font-size: 2rem; font-weight: 700; color: #B91C1C;">{{ $stats['open_queries'] }}</div>
        </div>
    </div>

    <!-- Quick Admin Client Registration Card -->
    <div class="admin-card" id="registerClientCard" style="display: {{ $errors->any() ? 'block' : 'none' }}; border: 1.5px solid #D4AF37; margin-bottom: 22px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.45rem; margin: 0;">Quick Register Client (Only Mobile Number Required)</h2>
            <button type="button" onclick="document.getElementById('registerClientCard').style.display='none'" class="btn-admin-white" style="padding: 4px 10px;">✕</button>
        </div>

        @if($errors->any())
            <div style="background: #FEE2E2; color: #991B1B; padding: 10px 14px; border-radius: 4px; margin-bottom: 12px; font-size: 0.85rem;">
                @foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach
            </div>
        @endif

        <form action="{{ route('admin.clients.store') }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 12px;">
                <div class="admin-form-group">
                    <label class="admin-label">Mobile Number * (10 digits)</label>
                    <input type="tel" name="phone" id="regPhone" value="{{ old('phone') }}" class="admin-input" placeholder="e.g. 9820112345" required>
                </div>
                <div class="admin-form-group">
                    <label class="admin-label">Full Name (Optional)</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="admin-input" placeholder="e.g. Aarav Sharma">
                </div>
                <div class="admin-form-group">
                    <label class="admin-label">Email Address (Optional)</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="admin-input" placeholder="e.g. aarav@example.com">
                </div>
                <div class="admin-form-group">
                    <label class="admin-label">Initial Password (Optional)</label>
                    <input type="text" name="password" class="admin-input" placeholder="Auto-generated if blank">
                </div>
                <div class="admin-form-group">
                    <label class="admin-label">Zodiac Sign (Optional)</label>
                    <input type="text" name="zodiac_sign" value="{{ old('zodiac_sign') }}" class="admin-input" placeholder="e.g. Scorpio">
                </div>
                <div class="admin-form-group">
                    <label class="admin-label">Street Address (Optional)</label>
                    <input type="text" name="address_line1" value="{{ old('address_line1') }}" class="admin-input" placeholder="Address line 1">
                </div>
                <div class="admin-form-group">
                    <label class="admin-label">City (Optional)</label>
                    <input type="text" name="city" value="{{ old('city') }}" class="admin-input" placeholder="Jaipur">
                </div>
                <div class="admin-form-group">
                    <label class="admin-label">PIN Code (Optional)</label>
                    <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="admin-input" placeholder="302001">
                </div>
            </div>
            <button type="submit" class="btn-admin-gold" style="padding: 9px 22px;">Save & Register Client</button>
        </form>
    </div>

    <!-- Search Bar -->
    <div class="admin-card" style="padding: 14px 20px; margin-bottom: 18px;">
        <form action="{{ route('admin.clients.index') }}" method="GET" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <input type="text" name="q" value="{{ request('q') }}" class="admin-input" style="max-width: 340px; font-size: 13px;" placeholder="Search by mobile, name, email, or zodiac...">
            <button type="submit" class="btn-admin-gold" style="padding: 7px 16px; font-size: 13px;">Search</button>
            @if(request('q'))
                <a href="{{ route('admin.clients.index') }}" class="btn-admin-white" style="padding: 7px 14px; font-size: 13px;">Reset</a>
            @endif
        </form>
    </div>

    <!-- Clients Directory -->
    <div class="admin-card">
        @if($clients->count() > 0)
            <div style="overflow-x: auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Client & Mobile</th>
                            <th>Profile & Joined</th>
                            <th>Saved Addresses</th>
                            <th>Orders & Latest Tracking</th>
                            <th>Queries</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clients as $c)
                            <tr>
                                <td>
                                    <strong style="color: #141414;">{{ $c->name }}</strong>
                                    <div style="font-size: 0.82rem; color: #193A60; font-weight: 600;">📱 {{ $c->phone ?: '—' }}</div>
                                    @if($c->email)
                                        <div style="font-size: 0.76rem; color: #78716C;">✉ {{ $c->email }}</div>
                                    @endif
                                </td>
                                <td style="font-size: 0.8rem;">
                                    <div>Completeness: <strong>{{ $c->profile_completion }}%</strong></div>
                                    @if($c->zodiac_sign)
                                        <div style="color: #7D561F;">✦ {{ $c->zodiac_sign }}</div>
                                    @endif
                                    <div style="color: #78716C; font-size: 0.74rem;">Joined {{ $c->created_at->format('d M Y') }}</div>
                                </td>
                                <td>
                                    <span style="background: #FAF7F2; border: 1px solid #EAE0CE; padding: 3px 9px; border-radius: 4px; font-size: 0.8rem; font-weight: 600;">
                                        📍 {{ $c->addresses_count }} Address(es)
                                    </span>
                                </td>
                                <td style="font-size: 0.82rem;">
                                    <div><strong>{{ $c->computed_orders_count }}</strong> Orders &bull; ₹{{ number_format($c->computed_total_spent, 2) }}</div>
                                    @if($c->latest_order)
                                        <div style="font-size: 0.75rem; color: #193A60; margin-top: 2px;">
                                            Latest: {{ strtoupper($c->latest_order->delivery_status ?: $c->latest_order->order_status) }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span style="font-size: 0.8rem; font-weight: 600; color: {{ $c->order_queries_count > 0 ? '#92400E' : '#78716C' }};">
                                        💬 {{ $c->order_queries_count }}
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('admin.clients.show', $c->id) }}" class="btn-admin-gold" style="font-size: 12px; padding: 5px 12px;">
                                        View 360° Profile →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 16px;">{{ $clients->links() }}</div>
        @else
            <div style="text-align: center; padding: 40px; color: #78716C;">
                No registered clients found yet. Click <strong>+ Register New Client</strong> above to add one.
            </div>
        @endif
    </div>

@endsection
