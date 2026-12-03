@extends('layouts.admin')

@section('title', 'Order Query ' . $queryTicket->ticket_number . ' — DIVINGEMS Admin')
@section('breadcrumb', 'Order Queries / ' . $queryTicket->ticket_number)

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">{{ $queryTicket->ticket_number }} — {{ $queryTicket->subject }}</h1>
            <p class="admin-page-sub">{{ $queryTicket->category_label }} &bull; Raised by {{ $queryTicket->customer_name }} ({{ $queryTicket->customer_phone ?: $queryTicket->customer_email }})</p>
        </div>
        <div class="admin-header-buttons">
            @if($queryTicket->order)
                <a href="{{ route('admin.orders.show', $queryTicket->order_id) }}" class="btn-admin-gold">📦 Open Order {{ $queryTicket->order->order_number }}</a>
            @endif
            <a href="{{ route('admin.order_queries.index') }}" class="btn-admin-white">← All Queries</a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 24px; align-items: flex-start;">
        <!-- Left: Conversation Thread & Reply Form -->
        <div class="admin-card">
            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.45rem; margin-bottom: 14px;">Query Conversation & Resolution</h2>

            <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 20px;">
                @foreach($queryTicket->messages as $msg)
                    <div style="padding: 12px 14px; border-radius: 6px; background: {{ $msg->sender_type === 'admin' ? '#F0FDF4' : '#FAF7F2' }}; border-left: 3px solid {{ $msg->sender_type === 'admin' ? '#166534' : '#D4AF37' }};">
                        <div style="display: flex; justify-content: space-between; font-size: 0.78rem; color: #78716C; margin-bottom: 4px;">
                            <strong>{{ $msg->sender_type === 'admin' ? '✦ Admin (' . $msg->sender_name . ')' : 'Customer (' . $msg->sender_name . ')' }}</strong>
                            <span>{{ $msg->created_at->format('d M Y, h:i A') }}</span>
                        </div>
                        <div style="font-size: 0.9rem; color: #141414;">{{ $msg->message }}</div>
                    </div>
                @endforeach
            </div>

            <form action="{{ route('admin.order_queries.reply', $queryTicket->id) }}" method="POST" style="border-top: 1px solid #EAE0CE; padding-top: 16px;">
                @csrf
                <div class="admin-form-group">
                    <label class="admin-label">Update Query Status</label>
                    <select name="status" class="admin-select">
                        <option value="open" {{ $queryTicket->status === 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in_progress" {{ $queryTicket->status === 'in_progress' ? 'selected' : '' }}>In Progress (Investigating with Courier)</option>
                        <option value="resolved" {{ $queryTicket->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="closed" {{ $queryTicket->status === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Reply Message to Customer</label>
                    <textarea name="reply_message" class="admin-textarea" rows="3" placeholder="Provide tracking update, courier confirmation, or resolution details..."></textarea>
                </div>

                <button type="submit" class="btn-admin-gold" style="padding: 10px 22px;">
                    Save Reply & Update Query Status
                </button>
            </form>
        </div>

        <!-- Right: Linked Order & Tracking Status Snapshot -->
        <div>
            @if($queryTicket->order)
                @php $o = $queryTicket->order; @endphp
                <div class="admin-card">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.35rem; margin-bottom: 12px;">Linked Order & Live Tracking</h3>
                    <div style="font-size: 0.86rem; display: flex; flex-direction: column; gap: 8px;">
                        <div>Order Number: <strong style="color: #7D561F;">{{ $o->order_number }}</strong></div>
                        <div>Order Status: <span class="status-pill status-{{ strtolower($o->order_status) }}">{{ ucfirst($o->order_status) }}</span></div>
                        <div>Tracking Status: <strong style="color: #193A60;">{{ strtoupper($o->delivery_status ?: ($o->forwardShipment?->shipment_status ?? 'PENDING')) }}</strong></div>
                        <div>Courier: <strong>{{ $o->courier_name ?: 'Not Assigned' }}</strong></div>
                        <div>AWB Code: <strong style="font-family: monospace;">{{ $o->awb_code ?: ($o->tracking_reference ?: '—') }}</strong></div>
                        @if($o->estimated_delivery)
                            <div>ETD: <strong style="color: #166534;">{{ $o->estimated_delivery }}</strong></div>
                        @endif
                        <div>Destination: {{ $o->city }}, {{ $o->state }} - {{ $o->postal_code }}</div>
                    </div>
                    <div style="margin-top: 14px; display: flex; gap: 8px; flex-wrap: wrap;">
                        <a href="{{ route('admin.orders.show', $o->id) }}" class="btn-admin-gold" style="font-size: 12px; padding: 6px 12px;">Manage Order / Shiprocket →</a>
                        @if($o->forwardShipment)
                            <form action="{{ route('admin.delivery.track', $o->forwardShipment->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-admin-white" style="font-size: 12px; padding: 6px 12px;">🔄 Sync Live Tracking</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

@endsection
