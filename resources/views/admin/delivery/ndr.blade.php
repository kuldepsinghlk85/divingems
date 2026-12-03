@extends('layouts.admin')

@section('title', 'NDR & Return Orders — DIVINGEMS Admin')
@section('breadcrumb', 'Delivery / NDR & Returns')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">NDR (Non-Delivery) & Return Pickups</h1>
            <p class="admin-page-sub">Resolve undelivered shipment exceptions with courier partners and track reverse pickups.</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('admin.delivery.index') }}" class="btn-admin-white">← Back to Delivery Center</a>
        </div>
    </div>

    <!-- NDR Shipments -->
    <div class="admin-card">
        <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.45rem; margin-bottom: 14px;">
            Active NDR (Undelivered) Shipments
        </h2>

        @if($ndrError)
            <div style="background: #FEE2E2; color: #991B1B; padding: 10px 14px; border-radius: 4px; margin-bottom: 12px;">{{ $ndrError }}</div>
        @endif

        @if(count($ndrItems) > 0)
            <div style="overflow-x: auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>AWB & Courier</th>
                            <th>Customer</th>
                            <th>Reason & Attempts</th>
                            <th style="text-align: right;">Take Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ndrItems as $item)
                            <tr>
                                <td>
                                    <strong style="font-family: monospace;">{{ $item['awb_code'] ?? '—' }}</strong>
                                    <div style="font-size: 0.78rem; color: #78716C;">{{ $item['courier'] ?? 'Courier' }}</div>
                                </td>
                                <td>
                                    <strong>{{ $item['customer_name'] ?? 'Customer' }}</strong>
                                    <div style="font-size: 0.78rem; color: #57534E;">{{ $item['customer_phone'] ?? '' }} &bull; {{ $item['customer_city'] ?? '' }}</div>
                                </td>
                                <td>
                                    <div style="color: #B91C1C; font-weight: 600; font-size: 0.84rem;">{{ $item['reason'] ?? 'Undelivered' }}</div>
                                    <div style="font-size: 0.76rem; color: #78716C;">Attempts: {{ $item['attempts'] ?? 1 }}</div>
                                </td>
                                <td style="text-align: right;">
                                    <form action="{{ route('admin.delivery.ndr.action') }}" method="POST" style="display: inline-flex; gap: 6px; align-items: center;">
                                        @csrf
                                        <input type="hidden" name="awb" value="{{ $item['awb_code'] ?? '' }}">
                                        <input type="text" name="comments" class="admin-input" placeholder="Optional instruction" style="width: 170px; padding: 4px 8px; font-size: 12px;">
                                        <button type="submit" name="action" value="re-attempt" class="btn-admin-gold" style="font-size: 11px; padding: 5px 10px;">Re-Attempt</button>
                                        <button type="submit" name="action" value="return" class="btn-admin-white" style="font-size: 11px; padding: 5px 10px; color: #DC2626;">RTO / Return</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="padding: 32px; text-align: center; color: #78716C;">
                ✓ Zero pending NDR issues! All active shipments are moving cleanly.
            </div>
        @endif
    </div>

    <!-- Reverse Pickups / Return Shipments -->
    <div class="admin-card">
        <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.45rem; margin-bottom: 14px;">
            Return & Reverse Pickup Shipments
        </h2>

        @if($returns->count() > 0)
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Shiprocket Return ID</th>
                        <th>AWB / Courier</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($returns as $r)
                        <tr>
                            <td>
                                @if($r->order)
                                    <a href="{{ route('admin.orders.show', $r->order_id) }}" style="font-family: monospace; font-weight: 700; color: #7D561F;">
                                        {{ $r->order->order_number }}
                                    </a>
                                @endif
                            </td>
                            <td style="font-size: 0.82rem;">SR Order: {{ $r->shiprocket_order_id }}<br>Shipment: {{ $r->shiprocket_shipment_id }}</td>
                            <td>
                                <strong>{{ $r->courier_name ?: 'Pending Courier' }}</strong>
                                <div style="font-family: monospace; font-size: 0.78rem;">{{ $r->awb_code ?: 'No AWB yet' }}</div>
                            </td>
                            <td>
                                <span class="status-pill">{{ $r->shipment_status }}</span>
                            </td>
                            <td style="text-align: right;">
                                @if(empty($r->awb_code))
                                    <form action="{{ route('admin.delivery.assign_awb', $r->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn-admin-gold" style="font-size: 11px; padding: 5px 10px;">Assign Return AWB</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.delivery.track', $r->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn-admin-white" style="font-size: 11px; padding: 5px 10px;">🔄 Sync Tracking</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="padding: 32px; text-align: center; color: #78716C;">
                No return orders initiated. You can initiate a Return Pickup from any Delivered order's detail page.
            </div>
        @endif
    </div>

@endsection
