@extends('layouts.admin')

@section('title', 'Shiprocket Setup, Warehouses & Rate Calculator — DIVINGEMS Admin')
@section('breadcrumb', 'Delivery / Shiprocket Setup')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Shiprocket API Setup & Warehouses</h1>
            <p class="admin-page-sub">Configure Shiprocket API User credentials, pickup locations, automation, webhooks, and test courier rates.</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('admin.delivery.index') }}" class="btn-admin-white">← Back to Delivery Center</a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1.3fr 1fr; gap: 24px; align-items: flex-start;">
        <!-- Left Column: Credentials & Automation -->
        <div>
            <form action="{{ route('admin.delivery.settings.update') }}" method="POST">
                @csrf
                <div class="admin-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #E8E5DF; padding-bottom: 12px; margin-bottom: 16px;">
                        <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.45rem; margin: 0;">1. Shiprocket API Authentication</h2>
                        <button type="button" onclick="testShiprocketConnection()" class="btn-admin-white" id="testConnBtn" style="font-size: 12px; padding: 6px 12px;">
                            🔌 Test API Connection
                        </button>
                    </div>

                    <div id="connTestResult" style="display: none; padding: 10px 14px; border-radius: 4px; margin-bottom: 14px; font-size: 0.85rem;"></div>

                    <div class="admin-form-group">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 600;">
                            <input type="checkbox" name="shiprocket_enabled" value="1" {{ ($settings['shiprocket_enabled'] ?? '1') ? 'checked' : '' }}>
                            Enable Shiprocket Delivery & Pincode Serviceability Module
                        </label>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Operation Mode</label>
                        <select name="shiprocket_mode" class="admin-select">
                            <option value="simulation" {{ $mode === 'simulation' ? 'selected' : '' }}>Simulation / Test Sandbox Mode (No Live Courier Billing)</option>
                            <option value="live" {{ $mode === 'live' ? 'selected' : '' }}>Live Shiprocket API (apiv2.shiprocket.in)</option>
                        </select>
                        <small style="color: #78716C; font-size: 0.78rem;">In Live mode, create an API User in Shiprocket Panel → Settings → API → Add New API User.</small>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                        <div class="admin-form-group">
                            <label class="admin-label">Shiprocket API User Email</label>
                            <input type="email" name="shiprocket_email" value="{{ $settings['shiprocket_email'] ?? '' }}" class="admin-input" placeholder="api@divingems.com">
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-label">Shiprocket API Password {{ $hasCredentials ? '(Saved — leave blank to keep)' : '' }}</label>
                            <input type="password" name="shiprocket_password" value="" class="admin-input" placeholder="{{ $hasCredentials ? '••••••••••••' : 'Enter API password' }}">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px;">
                        <div class="admin-form-group">
                            <label class="admin-label">Default Pickup Location Name *</label>
                            <input type="text" name="shiprocket_pickup_location" value="{{ $settings['shiprocket_pickup_location'] ?? 'Primary' }}" class="admin-input" placeholder="Primary" required>
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-label">Pickup Pincode *</label>
                            <input type="text" name="shiprocket_pickup_pincode" value="{{ $settings['shiprocket_pickup_pincode'] ?? '302001' }}" class="admin-input" placeholder="302001" required>
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-label">Channel ID (Optional)</label>
                            <input type="text" name="shiprocket_channel_id" value="{{ $settings['shiprocket_channel_id'] ?? '' }}" class="admin-input" placeholder="Custom Channel ID">
                        </div>
                    </div>
                </div>

                <!-- Package Defaults & Automation -->
                <div class="admin-card">
                    <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.45rem; margin-bottom: 14px; border-bottom: 1px solid #E8E5DF; padding-bottom: 10px;">
                        2. Default Package Dimensions & Automation
                    </h2>

                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px;">
                        <div class="admin-form-group">
                            <label class="admin-label">Weight (kg) *</label>
                            <input type="number" step="0.05" name="shiprocket_default_weight" value="{{ $settings['shiprocket_default_weight'] ?? '0.5' }}" class="admin-input" required>
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-label">Length (cm) *</label>
                            <input type="number" step="0.5" name="shiprocket_default_length" value="{{ $settings['shiprocket_default_length'] ?? '15' }}" class="admin-input" required>
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-label">Breadth (cm) *</label>
                            <input type="number" step="0.5" name="shiprocket_default_breadth" value="{{ $settings['shiprocket_default_breadth'] ?? '12' }}" class="admin-input" required>
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-label">Height (cm) *</label>
                            <input type="number" step="0.5" name="shiprocket_default_height" value="{{ $settings['shiprocket_default_height'] ?? '8' }}" class="admin-input" required>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 6px;">
                        <div class="admin-form-group">
                            <label class="admin-label">Checkout Flat Shipping Charge (₹)</label>
                            <input type="number" step="1" name="shipping_flat_rate" value="{{ $settings['shipping_flat_rate'] ?? '150' }}" class="admin-input">
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-label">Free Shipping Above (₹)</label>
                            <input type="number" step="1" name="free_shipping_threshold" value="{{ $settings['free_shipping_threshold'] ?? '2000' }}" class="admin-input">
                        </div>
                    </div>

                    <div style="background: #FAF7F2; border: 1px solid #EAE0CE; padding: 12px 14px; border-radius: 6px; display: flex; flex-direction: column; gap: 8px; margin-bottom: 16px;">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.88rem;">
                            <input type="checkbox" name="shiprocket_auto_push" value="1" {{ ($settings['shiprocket_auto_push'] ?? '0') ? 'checked' : '' }}>
                            <strong>Auto-Create Shiprocket Order</strong> automatically when customer completes checkout
                        </label>
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.88rem;">
                            <input type="checkbox" name="shiprocket_auto_assign_awb" value="1" {{ ($settings['shiprocket_auto_assign_awb'] ?? '0') ? 'checked' : '' }}>
                            <strong>Auto-Assign Best Courier & AWB + Schedule Pickup</strong> immediately upon order creation
                        </label>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Webhook Security Token (x-api-key)</label>
                        <input type="text" name="shiprocket_webhook_token" value="{{ $settings['shiprocket_webhook_token'] ?? '' }}" class="admin-input" style="font-family: monospace;">
                    </div>

                    <button type="submit" class="btn-admin-gold" style="padding: 11px 26px;">
                        Save Shiprocket Settings
                    </button>
                </div>
            </form>

            <!-- Pickup Warehouses List & Add Form -->
            <div class="admin-card">
                <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.45rem; margin-bottom: 12px; border-bottom: 1px solid #E8E5DF; padding-bottom: 10px;">
                    3. Shiprocket Pickup Locations / Warehouses
                </h2>

                @if($pickupError)
                    <div style="background: #FEE2E2; color: #991B1B; padding: 10px 14px; border-radius: 4px; font-size: 0.84rem; margin-bottom: 12px;">
                        {{ $pickupError }}
                    </div>
                @endif

                @if(count($pickupLocations) > 0)
                    <div style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 18px;">
                        @foreach($pickupLocations as $loc)
                            <div style="border: 1px solid #EAE0CE; padding: 10px 14px; border-radius: 6px; background: #FAF7F2; display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                                <div>
                                    <strong style="color: #141414;">{{ $loc['pickup_location'] ?? 'Warehouse' }}</strong>
                                    @if(($settings['shiprocket_pickup_location'] ?? 'Primary') === ($loc['pickup_location'] ?? ''))
                                        <span style="background: #DCFCE7; color: #166534; font-size: 10px; font-weight: 700; padding: 2px 6px; border-radius: 3px; margin-left: 6px;">DEFAULT</span>
                                    @endif
                                    <div style="font-size: 0.8rem; color: #57534E; margin-top: 2px;">
                                        {{ $loc['address'] ?? '' }}, {{ $loc['city'] ?? '' }}, {{ $loc['state'] ?? '' }} - <strong>{{ $loc['pin_code'] ?? '' }}</strong>
                                    </div>
                                </div>
                                <div style="font-size: 0.78rem; color: #78716C; text-align: right;">
                                    📞 {{ $loc['phone'] ?? '—' }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <details style="border: 1px solid #DFD5C4; border-radius: 6px; padding: 12px 16px;">
                    <summary style="cursor: pointer; font-weight: 600; color: #7D561F;">+ Add New Pickup Warehouse to Shiprocket</summary>
                    <form action="{{ route('admin.delivery.pickup.store') }}" method="POST" style="margin-top: 14px;">
                        @csrf
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div class="admin-form-group">
                                <label class="admin-label">Location Nickname *</label>
                                <input type="text" name="pickup_location" class="admin-input" placeholder="e.g. Jaipur Atelier" required>
                            </div>
                            <div class="admin-form-group">
                                <label class="admin-label">Contact Person Name *</label>
                                <input type="text" name="name" class="admin-input" placeholder="e.g. Store Manager" required>
                            </div>
                            <div class="admin-form-group">
                                <label class="admin-label">Email *</label>
                                <input type="email" name="email" class="admin-input" required>
                            </div>
                            <div class="admin-form-group">
                                <label class="admin-label">Phone (10 digits) *</label>
                                <input type="text" name="phone" class="admin-input" required>
                            </div>
                            <div class="admin-form-group" style="grid-column: span 2;">
                                <label class="admin-label">Street Address *</label>
                                <input type="text" name="address" class="admin-input" required>
                            </div>
                            <div class="admin-form-group">
                                <label class="admin-label">City *</label>
                                <input type="text" name="city" class="admin-input" required>
                            </div>
                            <div class="admin-form-group">
                                <label class="admin-label">State *</label>
                                <input type="text" name="state" class="admin-input" required>
                            </div>
                            <div class="admin-form-group">
                                <label class="admin-label">Pincode *</label>
                                <input type="text" name="pin_code" class="admin-input" required>
                            </div>
                            <div class="admin-form-group" style="display: flex; align-items: center;">
                                <label style="display: flex; align-items: center; gap: 6px; font-size: 0.85rem; margin-top: 18px;">
                                    <input type="checkbox" name="set_as_default" value="1" checked> Set as Default Warehouse
                                </label>
                            </div>
                        </div>
                        <button type="submit" class="btn-admin-gold" style="padding: 8px 18px; font-size: 13px;">Create Warehouse in Shiprocket</button>
                    </form>
                </details>
            </div>
        </div>

        <!-- Right Column: Live Rate Calculator & Webhook Guide -->
        <div>
            <!-- Live Courier Rate & Serviceability Calculator -->
            <div class="admin-card">
                <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 12px; border-bottom: 1px solid #E8E5DF; padding-bottom: 8px;">
                    Live Rate & Serviceability Checker
                </h2>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div class="admin-form-group">
                        <label class="admin-label">Pickup Pincode</label>
                        <input type="text" id="calcPickup" value="{{ $settings['shiprocket_pickup_pincode'] ?? '302001' }}" class="admin-input">
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Delivery Pincode</label>
                        <input type="text" id="calcDelivery" value="110001" class="admin-input" placeholder="e.g. 110001">
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Weight (kg)</label>
                        <input type="number" step="0.1" id="calcWeight" value="0.5" class="admin-input">
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Payment Mode</label>
                        <select id="calcCod" class="admin-select">
                            <option value="0">Prepaid</option>
                            <option value="1">Cash on Delivery (COD)</option>
                        </select>
                    </div>
                </div>
                <button type="button" onclick="calculateLiveRates()" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 9px;">
                    Check Available Couriers & Rates
                </button>
                <div id="rateCalcResults" style="margin-top: 14px; font-size: 0.84rem;"></div>
            </div>

            <!-- Webhook Configuration -->
            <div class="admin-card">
                <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 10px; border-bottom: 1px solid #E8E5DF; padding-bottom: 8px;">
                    Real-Time Webhook Integration
                </h2>
                <p style="font-size: 0.82rem; color: #57534E; line-height: 1.5; margin-bottom: 12px;">
                    In your Shiprocket dashboard, go to <strong>Settings → API → Webhooks</strong> and paste the URL & Token below. Per Shiprocket rules, this endpoint deliberately avoids restricted keywords.
                </p>

                <div class="admin-form-group">
                    <label class="admin-label">Webhook Callback URL (POST)</label>
                    <input type="text" readonly value="{{ $webhookUrl }}" class="admin-input" style="font-family: monospace; font-size: 12px; background: #FAF7F2;" onclick="this.select();">
                </div>
                <div class="admin-form-group">
                    <label class="admin-label">Security Header Token (<code>x-api-key</code>)</label>
                    <input type="text" readonly value="{{ $settings['shiprocket_webhook_token'] ?? '' }}" class="admin-input" style="font-family: monospace; font-size: 12px; background: #FAF7F2;" onclick="this.select();">
                </div>

                @if($webhookLogs->count() > 0)
                    <h4 style="font-size: 0.85rem; margin: 16px 0 8px; color: #141414;">Recent Webhook Events</h4>
                    <div style="display: flex; flex-direction: column; gap: 6px; max-height: 240px; overflow-y: auto;">
                        @foreach($webhookLogs as $wl)
                            <div style="padding: 8px 10px; border: 1px solid #EAE0CE; border-radius: 4px; font-size: 0.78rem; background: #FAF7F2;">
                                <div style="display: flex; justify-content: space-between;">
                                    <strong>{{ $wl->status ?: $wl->event_type }}</strong>
                                    <span style="color: {{ $wl->processed ? '#15803D' : '#B91C1C' }};">{{ $wl->processed ? 'Processed' : 'Pending/Err' }}</span>
                                </div>
                                <div style="color: #78716C; margin-top: 2px;">
                                    AWB: {{ $wl->awb_code ?: '—' }} &bull; {{ $wl->created_at->diffForHumans() }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        async function testShiprocketConnection() {
            const btn = document.getElementById('testConnBtn');
            const box = document.getElementById('connTestResult');
            btn.disabled = true;
            btn.innerText = 'Testing...';
            box.style.display = 'block';
            box.style.background = '#FEF3C7';
            box.style.color = '#92400E';
            box.innerText = 'Connecting to Shiprocket API...';

            try {
                const res = await fetch("{{ route('admin.delivery.test_connection') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    box.style.background = '#DCFCE7';
                    box.style.color = '#166534';
                    box.innerHTML = `<strong>✓ Connected (${data.mode.toUpperCase()})!</strong> ${data.message} ` +
                        (data.wallet_balance !== null ? `| Wallet: ₹${data.wallet_balance} ` : '') +
                        `| Pickup Warehouses: ${data.pickup_count}`;
                } else {
                    box.style.background = '#FEE2E2';
                    box.style.color = '#991B1B';
                    box.innerText = '✕ ' + (data.message || 'Connection failed.');
                }
            } catch (e) {
                box.style.background = '#FEE2E2';
                box.style.color = '#991B1B';
                box.innerText = '✕ Network error while testing connection.';
            } finally {
                btn.disabled = false;
                btn.innerText = '🔌 Test API Connection';
            }
        }

        async function calculateLiveRates() {
            const container = document.getElementById('rateCalcResults');
            container.innerHTML = '<div style="color:#78716C;">Fetching available Shiprocket couriers...</div>';

            try {
                const res = await fetch("{{ route('admin.delivery.check_rates') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        pickup_postcode: document.getElementById('calcPickup').value,
                        delivery_postcode: document.getElementById('calcDelivery').value,
                        weight: document.getElementById('calcWeight').value,
                        cod: document.getElementById('calcCod').value === '1'
                    })
                });
                const data = await res.json();
                if (res.ok && data.success && data.couriers && data.couriers.length) {
                    let html = `<div style="margin-bottom:8px;font-weight:600;color:#15803D;">✓ ${data.couriers.length} couriers available (${data.mode.toUpperCase()}):</div>`;
                    html += '<div style="display:flex;flex-direction:column;gap:8px;max-height:300px;overflow-y:auto;">';
                    data.couriers.slice(0, 8).forEach(c => {
                        const rate = c.rate ?? c.freight_charge ?? 0;
                        html += `<div style="padding:8px 10px;border:1px solid #EAE0CE;border-radius:4px;background:#FAF7F2;display:flex;justify-content:space-between;align-items:center;">
                            <div>
                                <strong>${c.courier_name}</strong>
                                <div style="font-size:0.75rem;color:#78716C;">ETD: ${c.etd || (c.estimated_delivery_days + ' days')} &bull; Rating: ⭐ ${c.rating || '4.5'}</div>
                            </div>
                            <div style="font-weight:700;color:#7D561F;">₹${parseFloat(rate).toFixed(2)}</div>
                        </div>`;
                    });
                    html += '</div>';
                    container.innerHTML = html;
                } else {
                    container.innerHTML = `<div style="color:#B91C1C;">✕ ${data.message || 'Not serviceable for entered pincode.'}</div>`;
                }
            } catch (e) {
                container.innerHTML = '<div style="color:#B91C1C;">✕ Failed to fetch courier rates.</div>';
            }
        }
    </script>

@endsection
