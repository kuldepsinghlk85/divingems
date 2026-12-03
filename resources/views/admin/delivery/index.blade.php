@extends('layouts.admin')

@section('title', 'Delivery & Shiprocket Logistics — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Delivery & Shiprocket')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Delivery & Shiprocket Control Center</h1>
            <p class="admin-page-sub">Push orders, assign couriers & AWBs, schedule pickups, print labels/manifests, and track live shipments.</p>
        </div>
        <div class="admin-header-buttons" style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('admin.delivery.ndr') }}" class="btn-admin-white">
                ↩ NDR & Returns ({{ $stats['returns_ndr'] }})
            </a>
            <a href="{{ route('admin.delivery.settings') }}" class="btn-admin-gold">
                ⚙ Shiprocket API & Warehouses
            </a>
        </div>
    </div>

    <!-- Mode & Wallet Banner -->
    <div class="admin-card" style="padding: 16px 22px; margin-bottom: 22px; border: 1.5px solid {{ $mode === 'live' ? '#BBF7D0' : '#FDE68A' }}; background: {{ $mode === 'live' ? '#F0FDF4' : '#FFFBEB' }}; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <span style="font-size: 1.5rem;">🚚</span>
            <div>
                <div style="font-weight: 700; color: #141414; font-size: 0.96rem;">
                    Shiprocket Status:
                    @if($mode === 'live' && $hasCredentials)
                        <span style="color: #15803D;">● LIVE PRODUCTION CONNECTED</span>
                    @elseif($mode === 'live')
                        <span style="color: #B91C1C;">● LIVE MODE (Credentials Missing)</span>
                    @else
                        <span style="color: #B45309;">● SIMULATION / TEST SANDBOX MODE</span>
                    @endif
                </div>
                <div style="font-size: 0.82rem; color: #57534E; margin-top: 2px;">
                    Pickup Warehouse: <strong>{{ $defaultPickup }}</strong>
                    @if($mode === 'simulation')
                        — You can test the complete dispatch, AWB, pickup, label & live tracking lifecycle right now. Switch to Live API anytime in Settings.
                    @endif
                </div>
            </div>
        </div>
        <div style="display: flex; align-items: center; gap: 14px;">
            @if($walletBalance !== null)
                <div style="background: #FFFFFF; border: 1px solid #DFD5C4; padding: 6px 14px; border-radius: 6px; text-align: right;">
                    <div style="font-size: 0.7rem; text-transform: uppercase; color: #78716C;">Shiprocket Wallet</div>
                    <div style="font-weight: 700; font-size: 1.05rem; color: #141414;">₹{{ number_format($walletBalance, 2) }}</div>
                </div>
            @endif
            <a href="{{ route('admin.delivery.settings') }}" class="btn-admin-white" style="font-size: 12px;">Configure API →</a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <div class="admin-card" style="padding: 18px; margin: 0;">
            <div style="font-size: 0.78rem; color: #78716C; text-transform: uppercase;">Ready to Push</div>
            <div style="font-family: 'Cormorant Garamond', serif; font-size: 2rem; font-weight: 700; color: #B45309;">{{ $stats['ready_to_ship'] }}</div>
        </div>
        <div class="admin-card" style="padding: 18px; margin: 0;">
            <div style="font-size: 0.78rem; color: #78716C; text-transform: uppercase;">Active / In Transit</div>
            <div style="font-family: 'Cormorant Garamond', serif; font-size: 2rem; font-weight: 700; color: #1E40AF;">{{ $stats['in_transit'] }}</div>
        </div>
        <div class="admin-card" style="padding: 18px; margin: 0;">
            <div style="font-size: 0.78rem; color: #78716C; text-transform: uppercase;">Delivered</div>
            <div style="font-family: 'Cormorant Garamond', serif; font-size: 2rem; font-weight: 700; color: #15803D;">{{ $stats['delivered'] }}</div>
        </div>
        <div class="admin-card" style="padding: 18px; margin: 0;">
            <div style="font-size: 0.78rem; color: #78716C; text-transform: uppercase;">Total Shipments</div>
            <div style="font-family: 'Cormorant Garamond', serif; font-size: 2rem; font-weight: 700; color: #141414;">{{ $stats['total_shipments'] }}</div>
        </div>
    </div>

    <!-- Unshipped Orders Queue -->
    @if($unshippedOrders->count() > 0)
        <div class="admin-card" style="margin-bottom: 24px; border: 1.5px solid #EAE0CE;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                <div>
                    <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.45rem; margin: 0;">Orders Pending Shiprocket Dispatch</h2>
                    <p style="font-size: 0.82rem; color: #78716C; margin: 2px 0 0;">Push orders to Shiprocket or use 1-Click Quick Ship to assign best courier & schedule pickup automatically.</p>
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer & PIN</th>
                            <th>Payment / Total</th>
                            <th>Items</th>
                            <th style="text-align: right;">Shiprocket Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($unshippedOrders as $uo)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.orders.show', $uo->id) }}" style="font-family: monospace; font-weight: 700; color: #7D561F; text-decoration: none;">
                                        {{ $uo->order_number }}
                                    </a>
                                    <div style="font-size: 0.75rem; color: #78716C;">{{ $uo->created_at->format('d M, h:i A') }}</div>
                                </td>
                                <td>
                                    <strong>{{ $uo->customer_name }}</strong>
                                    <div style="font-size: 0.78rem; color: #57534E;">{{ $uo->city }}, {{ $uo->state }} — <strong>{{ $uo->postal_code }}</strong></div>
                                </td>
                                <td>
                                    <span style="font-weight: 700;">₹{{ number_format($uo->total, 2) }}</span>
                                    <div style="font-size: 0.74rem; text-transform: uppercase; color: #78716C;">{{ $uo->payment_method }}</div>
                                </td>
                                <td style="font-size: 0.82rem;">{{ $uo->items->count() }} item(s)</td>
                                <td style="text-align: right;">
                                    <div style="display: inline-flex; gap: 6px; flex-wrap: wrap; justify-content: flex-end;">
                                        <form action="{{ route('admin.delivery.push', $uo->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn-admin-white" style="font-size: 12px; padding: 5px 10px;">
                                                + Create SR Order
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.delivery.push', $uo->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <input type="hidden" name="quick_ship" value="1">
                                            <button type="submit" class="btn-admin-gold" style="font-size: 12px; padding: 5px 12px;">
                                                ⚡ 1-Click Auto-Ship
                                            </button>
                                        </form>
                                        <a href="{{ route('admin.orders.show', $uo->id) }}" class="btn-admin-white" style="font-size: 12px; padding: 5px 10px;">
                                            Manage
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Filter Bar for Shipments -->
    <div class="admin-card" style="padding: 14px 20px; margin-bottom: 18px;">
        <form action="{{ route('admin.delivery.index') }}" method="GET" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <input type="text" name="q" value="{{ request('q') }}" class="admin-input" style="max-width: 320px; font-size: 13px;" placeholder="Search AWB, Order #, SR ID, Courier...">
            <select name="status" class="admin-select" style="max-width: 200px; font-size: 13px;" onchange="this.form.submit()">
                <option value="">All Shipments</option>
                <option value="pending_awb" {{ request('status') === 'pending_awb' ? 'selected' : '' }}>Pending AWB Assignment</option>
                <option value="in_transit" {{ request('status') === 'in_transit' ? 'selected' : '' }}>AWB Assigned / In Transit</option>
                <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="returns" {{ request('status') === 'returns' ? 'selected' : '' }}>Return Shipments</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled / RTO</option>
            </select>
            <button type="submit" class="btn-admin-gold" style="padding: 7px 16px; font-size: 13px;">Filter</button>
            @if(request('q') || request('status'))
                <a href="{{ route('admin.delivery.index') }}" class="btn-admin-white" style="padding: 7px 14px; font-size: 13px;">Reset</a>
            @endif
        </form>
    </div>

    <!-- Shipments List -->
    <div class="admin-card">
        <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.45rem; margin-bottom: 14px;">Shiprocket Shipments & Tracking</h2>

        @if($shipments->count() > 0)
            <div style="overflow-x: auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order & SR IDs</th>
                            <th>Customer & Destination</th>
                            <th>Courier & AWB</th>
                            <th>Status & ETD</th>
                            <th>Documents</th>
                            <th style="text-align: right;">Lifecycle Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($shipments as $s)
                            @php $badge = $s->status_badge_style; @endphp
                            <tr>
                                <td>
                                    @if($s->order)
                                        <a href="{{ route('admin.orders.show', $s->order_id) }}" style="font-family: monospace; font-weight: 700; color: #7D561F; text-decoration: none;">
                                            {{ $s->order->order_number }}
                                        </a>
                                    @endif
                                    @if($s->type === 'return')
                                        <span style="background: #FEE2E2; color: #991B1B; font-size: 10px; font-weight: 700; padding: 1px 6px; border-radius: 3px; margin-left: 4px;">RETURN</span>
                                    @endif
                                    <div style="font-size: 0.74rem; color: #78716C; margin-top: 2px;">
                                        SR Order: {{ $s->shiprocket_order_id ?: '—' }}<br>
                                        Shipment: {{ $s->shiprocket_shipment_id ?: '—' }}
                                    </div>
                                </td>
                                <td>
                                    <strong>{{ $s->order?->customer_name ?? '—' }}</strong>
                                    <div style="font-size: 0.76rem; color: #57534E;">
                                        {{ $s->order?->city }}, {{ $s->order?->postal_code }}<br>
                                        {{ $s->weight }} kg ({{ $s->length }}×{{ $s->breadth }}×{{ $s->height }} cm)
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: #141414;">{{ $s->courier_name ?: 'Unassigned' }}</div>
                                    @if($s->awb_code)
                                        <div style="font-family: monospace; font-size: 0.82rem; color: #193A60; font-weight: 700;">AWB: {{ $s->awb_code }}</div>
                                    @else
                                        <span style="font-size: 0.75rem; color: #B45309;">Needs AWB</span>
                                    @endif
                                </td>
                                <td>
                                    <span style="display: inline-block; padding: 3px 9px; border-radius: 4px; font-size: 11px; font-weight: 700; background: {{ $badge['bg'] }}; color: {{ $badge['color'] }};">
                                        {{ strtoupper($s->shipment_status) }}
                                    </span>
                                    @if($s->etd)
                                        <div style="font-size: 0.75rem; color: #57534E; margin-top: 3px;">ETD: {{ $s->etd }}</div>
                                    @endif
                                    @if($s->pickup_scheduled_date)
                                        <div style="font-size: 0.72rem; color: #15803D;">Pickup: {{ $s->pickup_scheduled_date->format('d M, h:i A') }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; flex-direction: column; gap: 4px;">
                                        @if($s->label_url)
                                            <a href="{{ $s->label_url }}" target="_blank" style="font-size: 0.76rem; color: #193A60; font-weight: 600;">🏷 Open Label</a>
                                        @endif
                                        @if($s->manifest_url)
                                            <a href="{{ $s->manifest_url }}" target="_blank" style="font-size: 0.76rem; color: #7D561F; font-weight: 600;">📋 Manifest</a>
                                        @endif
                                        @if($s->invoice_url)
                                            <a href="{{ $s->invoice_url }}" target="_blank" style="font-size: 0.76rem; color: #15803D; font-weight: 600;">🧾 SR Invoice</a>
                                        @endif
                                        @if(!$s->label_url && !$s->manifest_url && !$s->invoice_url)
                                            <span style="font-size: 0.74rem; color: #A8A29E;">No docs yet</span>
                                        @endif
                                    </div>
                                </td>
                                <td style="text-align: right;">
                                    <div style="display: inline-flex; gap: 5px; flex-wrap: wrap; justify-content: flex-end; max-width: 280px;">
                                        @if(!$s->isCancelled())
                                            @if(empty($s->awb_code))
                                                <form action="{{ route('admin.delivery.assign_awb', $s->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn-admin-gold" style="font-size: 11px; padding: 4px 9px;">Auto Assign AWB</button>
                                                </form>
                                            @else
                                                @if(!$s->pickup_scheduled_date)
                                                    <form action="{{ route('admin.delivery.pickup', $s->id) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        <button type="submit" class="btn-admin-white" style="font-size: 11px; padding: 4px 9px;">📅 Pickup</button>
                                                    </form>
                                                @endif
                                                <form action="{{ route('admin.delivery.label', $s->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn-admin-white" style="font-size: 11px; padding: 4px 9px;">🏷 Label</button>
                                                </form>
                                                <form action="{{ route('admin.delivery.manifest', $s->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn-admin-white" style="font-size: 11px; padding: 4px 9px;">📋 Manifest</button>
                                                </form>
                                            @endif
                                            <form action="{{ route('admin.delivery.track', $s->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn-admin-white" style="font-size: 11px; padding: 4px 9px; color: #193A60;">🔄 Sync Track</button>
                                            </form>
                                            @if(!$s->isDelivered())
                                                <form action="{{ route('admin.delivery.cancel', $s->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Cancel this Shiprocket shipment?');">
                                                    @csrf
                                                    <button type="submit" class="btn-admin-white" style="font-size: 11px; padding: 4px 9px; color: #DC2626; border-color: #FECACA;">✕ Cancel</button>
                                                </form>
                                            @endif
                                        @endif
                                        @if($s->order)
                                            <a href="{{ route('admin.orders.show', $s->order_id) }}" class="btn-admin-white" style="font-size: 11px; padding: 4px 9px;">Details →</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 16px;">
                {{ $shipments->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 45px 20px; color: #78716C;">
                No Shiprocket shipments created yet. Push an order from the queue above or open any Order Detail page.
            </div>
        @endif
    </div>

@endsection
