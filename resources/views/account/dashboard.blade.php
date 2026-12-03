@extends('layouts.app')

@section('title', 'My Account, Saved Addresses & Order Tracking — DIVINGEMS.com')

@section('content')

    <div class="container-wide">
        <div class="breadcrumbs-bar">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <strong>My Account</strong>
        </div>
    </div>

    <section class="container-wide" style="padding-bottom: 70px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
            <div>
                <h1 class="section-heading-title" style="margin: 0; font-size: 2.3rem;">Namaste, {{ $user->name }}</h1>
                <p style="color: var(--color-text-secondary); font-size: 0.92rem; margin-top: 4px;">
                    📱 {{ $user->phone ?: 'No mobile set' }} &bull; Profile Completeness: <strong style="color: var(--color-gold-dark);">{{ $user->profile_completion }}%</strong>
                </p>
            </div>
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <a href="{{ route('account.orders') }}" class="btn-outline-card" style="width: auto; padding: 9px 18px;">
                    📦 All Orders ({{ $stats['total_orders'] }})
                </a>
                <a href="{{ route('account.queries') }}" class="btn-outline-card" style="width: auto; padding: 9px 18px;">
                    💬 My Queries ({{ $stats['open_queries'] }} Open)
                </a>
                <a href="{{ route('order.track') }}" class="btn-gold" style="padding: 9px 18px;">
                    🔍 Track Any Order
                </a>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-outline-card" style="width: auto; padding: 9px 16px; border-color: #FECACA; color: #991B1B;">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>

        <!-- KPI Stats -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(175px, 1fr)); gap: 14px; margin-bottom: 28px;">
            <div style="background: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 16px 18px;">
                <div style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--color-text-muted);">Total Orders</div>
                <div style="font-family: var(--font-serif); font-size: 1.9rem; font-weight: 600;">{{ $stats['total_orders'] }}</div>
            </div>
            <div style="background: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 16px 18px;">
                <div style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--color-text-muted);">Active / In Transit</div>
                <div style="font-family: var(--font-serif); font-size: 1.9rem; font-weight: 600; color: #193A60;">{{ $stats['active_orders'] }}</div>
            </div>
            <div style="background: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 16px 18px;">
                <div style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--color-text-muted);">Delivered</div>
                <div style="font-family: var(--font-serif); font-size: 1.9rem; font-weight: 600; color: #166534;">{{ $stats['delivered_orders'] }}</div>
            </div>
            <div style="background: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 16px 18px;">
                <div style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--color-text-muted);">Saved Addresses</div>
                <div style="font-family: var(--font-serif); font-size: 1.9rem; font-weight: 600; color: var(--color-gold-dark);">{{ $user->addresses->count() }}</div>
            </div>
            <div style="background: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 16px 18px;">
                <div style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--color-text-muted);">Open Queries</div>
                <div style="font-family: var(--font-serif); font-size: 1.9rem; font-weight: 600; color: #92400E;">{{ $stats['open_queries'] }}</div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1.45fr 1fr; gap: 26px; align-items: flex-start;">
            <!-- Left Column: Recent Orders + Saved Addresses + Order Queries -->
            <div style="display: flex; flex-direction: column; gap: 24px;">
                <!-- Recent Orders & Live Tracking -->
                <div style="background: #FFFFFF; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #EAE0CE; padding-bottom: 12px; margin-bottom: 16px;">
                        <h2 style="font-family: var(--font-serif); font-size: 1.6rem; margin: 0;">Recent Orders & Tracking Status</h2>
                        <a href="{{ route('account.orders') }}" style="font-size: 0.84rem; color: var(--color-gold-dark); font-weight: 600; text-decoration: underline;">View All →</a>
                    </div>

                    @if($recentOrders->count() > 0)
                        <div style="display: flex; flex-direction: column; gap: 14px;">
                            @foreach($recentOrders as $order)
                                @php
                                    $shipment = $order->forwardShipment;
                                    $st = strtolower((string) $order->order_status);
                                    $srSt = strtoupper((string) ($shipment?->shipment_status ?? $order->delivery_status ?? ''));
                                    $stepIdx = match (true) {
                                        $st === 'delivered' || (str_contains($srSt, 'DELIVERED') && !str_contains($srSt, 'UNDELIVERED')) => 4,
                                        str_contains($srSt, 'OUT FOR DELIVERY') => 3,
                                        $st === 'shipped' || str_contains($srSt, 'TRANSIT') || str_contains($srSt, 'PICKED UP') || str_contains($srSt, 'SHIPPED') => 2,
                                        $st === 'packed' || !empty($shipment?->awb_code) => 1,
                                        default => 0,
                                    };
                                @endphp
                                <div style="border: 1px solid #EAE0CE; border-radius: 6px; padding: 15px; background: #FBF8F3;">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 10px;">
                                        <div>
                                            <a href="{{ route('account.orders.show', $order->id) }}" style="font-family: monospace; font-size: 1.05rem; font-weight: 700; color: var(--color-gold-dark);">
                                                {{ $order->order_number }}
                                            </a>
                                            <span class="status-pill status-{{ $order->order_status }}" style="margin-left: 6px; font-size: 0.72rem; padding: 2px 9px;">
                                                {{ strtoupper($srSt ?: $order->order_status) }}
                                            </span>
                                            <div style="font-size: 0.78rem; color: #78716C; margin-top: 3px;">
                                                Placed {{ $order->created_at->format('M d, Y') }} &bull; {{ $order->items->count() }} item(s)
                                            </div>
                                        </div>
                                        <div style="text-align: right;">
                                            <div style="font-family: var(--font-serif); font-size: 1.3rem; font-weight: 600;">₹{{ number_format($order->total, 2) }}</div>
                                            @if($order->awb_code)
                                                <div style="font-size: 0.75rem; color: #193A60; font-weight: 600;">AWB: {{ $order->awb_code }}</div>
                                            @endif
                                        </div>
                                    </div>

                                    @if($st !== 'cancelled')
                                        <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 6px; margin: 12px 0; text-align: center;">
                                            @foreach(['Confirmed', 'Packed', 'In Transit', 'Out for Delivery', 'Delivered'] as $idx => $lbl)
                                                <div>
                                                    <div style="height: 5px; border-radius: 4px; background: {{ $idx <= $stepIdx ? '#A67C37' : '#E5E7EB' }}; margin-bottom: 4px;"></div>
                                                    <span style="font-size: 0.68rem; color: {{ $idx <= $stepIdx ? '#1C1917' : '#9CA3AF' }}; font-weight: {{ $idx <= $stepIdx ? '700' : '400' }};">{{ $lbl }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 10px; border-top: 1px solid #EAE0CE; font-size: 0.8rem; flex-wrap: wrap; gap: 8px;">
                                        <span style="color: #57534E;">
                                            {{ $order->courier_name ? 'Courier: ' . $order->courier_name : 'Insured Delivery' }}
                                            @if($order->queries->count() > 0)
                                                &bull; <strong style="color: #92400E;">{{ $order->queries->count() }} Query</strong>
                                            @endif
                                        </span>
                                        <a href="{{ route('account.orders.show', $order->id) }}" style="color: var(--color-gold-dark); font-weight: 700;">
                                            Track Status / Raise Query →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div style="text-align: center; padding: 30px 20px; color: #78716C;">
                            <p style="margin-bottom: 12px;">You haven't placed any orders yet.</p>
                            <a href="{{ route('collections') }}" class="btn-gold">Explore Sacred Collections →</a>
                        </div>
                    @endif
                </div>

                <!-- Multiple Saved Delivery Addresses -->
                <div style="background: #FFFFFF; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 24px;" id="saved-addresses">
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #EAE0CE; padding-bottom: 12px; margin-bottom: 16px;">
                        <h2 style="font-family: var(--font-serif); font-size: 1.6rem; margin: 0;">Saved Delivery Addresses ({{ $user->addresses->count() }})</h2>
                    </div>

                    @if($user->addresses->count() > 0)
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px; margin-bottom: 18px;">
                            @foreach($user->addresses as $addr)
                                <div style="border: 1.5px solid {{ $addr->is_default ? '#A67C37' : '#EAE0CE' }}; background: {{ $addr->is_default ? '#FBF8F3' : '#FFFFFF' }}; border-radius: 6px; padding: 14px;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                        <span style="font-size: 0.74rem; font-weight: 700; text-transform: uppercase; background: #EFE6D4; color: #7D561F; padding: 2px 8px; border-radius: 4px;">
                                            {{ $addr->label }}
                                        </span>
                                        @if($addr->is_default)
                                            <span style="font-size: 0.72rem; font-weight: 700; color: #166534;">✓ Default</span>
                                        @endif
                                    </div>
                                    <div style="font-weight: 600; font-size: 0.92rem;">{{ $addr->recipient_name }}</div>
                                    <div style="font-size: 0.82rem; color: #57534E; line-height: 1.45; margin: 4px 0;">
                                        {{ $addr->formatted_address }}<br>
                                        {{ $addr->city }}, {{ $addr->state }} - <strong>{{ $addr->postal_code }}</strong>
                                    </div>
                                    <div style="font-size: 0.8rem; color: #78716C;">📞 {{ $addr->phone }}</div>
                                    <div style="display: flex; gap: 8px; margin-top: 10px; padding-top: 8px; border-top: 1px solid #F1ECE3; font-size: 0.76rem;">
                                        @if(!$addr->is_default)
                                            <form action="{{ route('account.addresses.default', $addr->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" style="background: none; border: none; color: #7D561F; font-weight: 600; cursor: pointer; padding: 0;">Set Default</button>
                                            </form>
                                            <span>·</span>
                                        @endif
                                        <form action="{{ route('account.addresses.destroy', $addr->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Remove this saved address?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="background: none; border: none; color: #B91C1C; font-weight: 600; cursor: pointer; padding: 0;">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <details style="border: 1px dashed #C2A573; border-radius: 6px; padding: 12px 16px; background: #FAF7F2;" {{ $user->addresses->count() === 0 ? 'open' : '' }}>
                        <summary style="cursor: pointer; font-weight: 700; color: var(--color-gold-dark); font-size: 0.9rem;">
                            + Add New Delivery Address
                        </summary>
                        <form action="{{ route('account.addresses.store') }}" method="POST" style="margin-top: 14px;">
                            @csrf
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <div class="form-group">
                                    <label class="form-label">Address Label *</label>
                                    <select name="label" class="form-select" style="background: #fff;">
                                        <option value="Home">Home</option>
                                        <option value="Office">Office</option>
                                        <option value="Family / Gift">Family / Gift</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Recipient Full Name *</label>
                                    <input type="text" name="recipient_name" value="{{ $user->name !== 'DIVINGEMS Patron' ? $user->name : '' }}" class="form-input" required style="background: #fff;">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Delivery Phone *</label>
                                    <input type="tel" name="phone" value="{{ $user->phone }}" class="form-input" required style="background: #fff;">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">PIN Code *</label>
                                    <input type="text" name="postal_code" class="form-input" placeholder="e.g. 302001" required style="background: #fff;">
                                </div>
                                <div class="form-group" style="grid-column: span 2;">
                                    <label class="form-label">House / Flat / Street Address *</label>
                                    <input type="text" name="address_line1" class="form-input" placeholder="House/Flat No, Building, Street" required style="background: #fff;">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Area / Locality (Optional)</label>
                                    <input type="text" name="address_line2" class="form-input" style="background: #fff;">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Landmark (Optional)</label>
                                    <input type="text" name="landmark" class="form-input" style="background: #fff;">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">City *</label>
                                    <input type="text" name="city" class="form-input" required style="background: #fff;">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">State *</label>
                                    <input type="text" name="state" class="form-input" required style="background: #fff;">
                                </div>
                            </div>
                            <label style="display: flex; align-items: center; gap: 6px; font-size: 0.84rem; margin-bottom: 12px;">
                                <input type="checkbox" name="is_default" value="1" checked> Set as default shipping address
                            </label>
                            <button type="submit" class="btn-gold" style="padding: 9px 20px; font-size: 0.86rem;">
                                Save Address
                            </button>
                        </form>
                    </details>
                </div>

                <!-- Recent Order Queries -->
                @if($recentQueries->count() > 0)
                    <div style="background: #FFFFFF; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 24px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #EAE0CE; padding-bottom: 12px; margin-bottom: 14px;">
                            <h2 style="font-family: var(--font-serif); font-size: 1.5rem; margin: 0;">Your Order Queries</h2>
                            <a href="{{ route('account.queries') }}" style="font-size: 0.84rem; color: var(--color-gold-dark); font-weight: 600; text-decoration: underline;">View All →</a>
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            @foreach($recentQueries as $q)
                                @php $qBadge = $q->status_badge_style; @endphp
                                <div style="border: 1px solid #EAE0CE; padding: 12px; border-radius: 6px; background: #FAF7F2;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <strong>{{ $q->ticket_number }} — {{ $q->subject }}</strong>
                                        <span style="padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; background: {{ $qBadge['bg'] }}; color: {{ $qBadge['color'] }};">
                                            {{ strtoupper(str_replace('_', ' ', $q->status)) }}
                                        </span>
                                    </div>
                                    <div style="font-size: 0.78rem; color: #78716C; margin-top: 3px;">
                                        Order {{ $q->order?->order_number }} &bull; {{ $q->category_label }}
                                    </div>
                                    @if($q->admin_reply)
                                        <div style="margin-top: 8px; padding: 8px 10px; background: #F0FDF4; border-left: 3px solid #166534; font-size: 0.82rem; color: #14532D;">
                                            <strong>DIVINGEMS Reply:</strong> {{ $q->admin_reply }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Column: Complete Profile Details & Password Security -->
            <div style="display: flex; flex-direction: column; gap: 22px;">
                <div style="background: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 24px;">
                    <h3 style="font-family: var(--font-serif); font-size: 1.5rem; margin-bottom: 14px; border-bottom: 1px solid #DFD5C4; padding-bottom: 8px;">Complete Your Profile</h3>
                    <form action="{{ route('account.profile.update') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-input" required style="background: #fff;">
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div class="form-group">
                                <label class="form-label">Primary Mobile *</label>
                                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="form-input" required style="background: #fff;">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Alternate Phone</label>
                                <input type="tel" name="alt_phone" value="{{ old('alt_phone', $user->alt_phone) }}" class="form-input" style="background: #fff;">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-input" placeholder="Add email for receipts & reset" style="background: #fff;">
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div class="form-group">
                                <label class="form-label">Zodiac Sign (Rashi)</label>
                                <input type="text" name="zodiac_sign" value="{{ old('zodiac_sign', $user->zodiac_sign) }}" class="form-input" placeholder="e.g. Scorpio / Leo" style="background: #fff;">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Gender</label>
                                <select name="gender" class="form-select" style="background: #fff;">
                                    <option value="">Select</option>
                                    <option value="Male" {{ $user->gender === 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ $user->gender === 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ $user->gender === 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div class="form-group">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}" class="form-input" style="background: #fff;">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Birth Time (Optional)</label>
                                <input type="text" name="birth_time" value="{{ old('birth_time', $user->birth_time) }}" class="form-input" placeholder="e.g. 07:30 AM" style="background: #fff;">
                            </div>
                        </div>
                        <div class="form-group" style="margin-bottom: 16px;">
                            <label class="form-label">Birth Place (For Energisation / Horoscope)</label>
                            <input type="text" name="birth_place" value="{{ old('birth_place', $user->birth_place) }}" class="form-input" placeholder="e.g. Jaipur, Rajasthan" style="background: #fff;">
                        </div>
                        <button type="submit" class="btn-gold" style="width: 100%; justify-content: center; padding: 10px;">
                            Save Full Profile
                        </button>
                    </form>
                </div>

                <div style="background: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 24px;">
                    <h3 style="font-family: var(--font-serif); font-size: 1.45rem; margin-bottom: 14px; border-bottom: 1px solid #DFD5C4; padding-bottom: 8px;">Change Password</h3>
                    <form action="{{ route('account.password.update') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Current Password *</label>
                            <input type="password" name="current_password" class="form-input" required style="background: #fff;">
                        </div>
                        <div class="form-group">
                            <label class="form-label">New Password * (min 6 chars)</label>
                            <input type="password" name="password" class="form-input" required minlength="6" style="background: #fff;">
                        </div>
                        <div class="form-group" style="margin-bottom: 16px;">
                            <label class="form-label">Confirm New Password *</label>
                            <input type="password" name="password_confirmation" class="form-input" required minlength="6" style="background: #fff;">
                        </div>
                        <button type="submit" class="btn-outline-card" style="width: 100%; justify-content: center; padding: 10px;">
                            Update Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

@endsection
