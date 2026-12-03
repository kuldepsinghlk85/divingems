@extends('layouts.admin')

@section('title', 'Order Queries & Support Tracking — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Order Queries')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Customer Order Queries & Tracking Support</h1>
            <p class="admin-page-sub">Track customer queries linked to specific orders, check shipment status & send verified responses.</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('admin.orders.index') }}" class="btn-admin-white">📦 Back to Orders</a>
        </div>
    </div>

    <!-- Filter Tabs & Search -->
    <div class="admin-card" style="padding: 14px 20px; margin-bottom: 18px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <a href="{{ route('admin.order_queries.index') }}" class="{{ !request('status') ? 'btn-admin-gold' : 'btn-admin-white' }}" style="font-size: 12px; padding: 6px 12px;">All ({{ $counts['all'] }})</a>
            <a href="{{ route('admin.order_queries.index', ['status' => 'open']) }}" class="{{ request('status') === 'open' ? 'btn-admin-gold' : 'btn-admin-white' }}" style="font-size: 12px; padding: 6px 12px;">Open ({{ $counts['open'] }})</a>
            <a href="{{ route('admin.order_queries.index', ['status' => 'in_progress']) }}" class="{{ request('status') === 'in_progress' ? 'btn-admin-gold' : 'btn-admin-white' }}" style="font-size: 12px; padding: 6px 12px;">In Progress ({{ $counts['in_progress'] }})</a>
            <a href="{{ route('admin.order_queries.index', ['status' => 'resolved']) }}" class="{{ request('status') === 'resolved' ? 'btn-admin-gold' : 'btn-admin-white' }}" style="font-size: 12px; padding: 6px 12px;">Resolved ({{ $counts['resolved'] }})</a>
        </div>
        <form action="{{ route('admin.order_queries.index') }}" method="GET" style="display: flex; gap: 8px;">
            <input type="text" name="q" value="{{ request('q') }}" class="admin-input" placeholder="Search ticket #, order #, AWB, mobile..." style="font-size: 12px; width: 250px;">
            <button type="submit" class="btn-admin-gold" style="font-size: 12px; padding: 6px 12px;">Search</button>
        </form>
    </div>

    <div class="admin-card">
        @if($queries->count() > 0)
            <div style="overflow-x: auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Ticket & Subject</th>
                            <th>Customer</th>
                            <th>Order & Tracking Status</th>
                            <th>Query Status</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($queries as $q)
                            @php $qb = $q->status_badge_style; @endphp
                            <tr>
                                <td>
                                    <strong style="font-family: monospace; color: #7D561F;">{{ $q->ticket_number }}</strong>
                                    <div style="font-weight: 600; color: #141414;">{{ $q->subject }}</div>
                                    <div style="font-size: 0.75rem; color: #78716C;">{{ $q->category_label }} &bull; {{ $q->created_at->diffForHumans() }}</div>
                                </td>
                                <td style="font-size: 0.82rem;">
                                    <strong>{{ $q->customer_name }}</strong>
                                    <div>📱 {{ $q->customer_phone ?: '—' }}</div>
                                    @if($q->user_id)
                                        <a href="{{ route('admin.clients.show', $q->user_id) }}" style="font-size: 0.74rem; color: #7D561F;">Client Profile →</a>
                                    @endif
                                </td>
                                <td style="font-size: 0.82rem;">
                                    @if($q->order)
                                        <a href="{{ route('admin.orders.show', $q->order_id) }}" style="font-family: monospace; font-weight: 700; color: #7D561F;">{{ $q->order->order_number }}</a>
                                        <div>Order: <strong>{{ ucfirst($q->order->order_status) }}</strong></div>
                                        <div style="color: #193A60;">Track: {{ strtoupper($q->order->delivery_status ?: ($q->order->forwardShipment?->shipment_status ?? 'PENDING')) }}</div>
                                        @if($q->order->awb_code)
                                            <div style="font-family: monospace; font-size: 0.74rem;">AWB: {{ $q->order->awb_code }}</div>
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    <span style="padding: 3px 9px; border-radius: 4px; font-size: 11px; font-weight: 700; background: {{ $qb['bg'] }}; color: {{ $qb['color'] }};">
                                        {{ strtoupper(str_replace('_', ' ', $q->status)) }}
                                    </span>
                                    <div style="font-size: 0.74rem; color: #78716C; margin-top: 3px;">{{ $q->messages->count() }} message(s)</div>
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('admin.order_queries.show', $q->id) }}" class="btn-admin-gold" style="font-size: 12px; padding: 6px 12px;">
                                        View & Reply →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 16px;">{{ $queries->links() }}</div>
        @else
            <div style="text-align: center; padding: 45px; color: #78716C;">
                ✓ No customer order queries match this filter.
            </div>
        @endif
    </div>

@endsection
