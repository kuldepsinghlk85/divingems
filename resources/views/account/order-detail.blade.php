@extends('layouts.app')

@section('title', 'Order ' . $order->order_number . ' Tracking — DIVINGEMS.com')

@section('content')

    <div class="container-wide">
        <div class="breadcrumbs-bar">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('account.dashboard') }}">My Account</a>
            <span>/</span>
            <a href="{{ route('account.orders') }}">Orders</a>
            <span>/</span>
            <strong>{{ $order->order_number }}</strong>
        </div>
    </div>

    <section class="container-wide" style="padding-bottom: 70px;">
        <div style="max-width: 860px; margin: 0 auto; background: #FFFFFF; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 32px; box-shadow: 0 6px 20px rgba(0,0,0,0.04);">
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #DFD5C4; padding-bottom: 16px; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
                <div>
                    <span style="font-size: 0.78rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--color-gold); font-weight: 600;">Live Order Tracking Status</span>
                    <h1 style="font-family: var(--font-serif); font-size: 2rem; margin-top: 4px;">{{ $order->order_number }}</h1>
                </div>
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <span class="status-pill status-{{ $order->order_status }}" style="font-size: 0.88rem; padding: 6px 16px;">
                        {{ strtoupper($shipment?->shipment_status ?? $order->delivery_status ?? $order->order_status) }}
                    </span>
                    @if($shipment)
                        <a href="{{ route('account.orders.show', ['id' => $order->id, 'refresh' => 1]) }}" class="btn-outline-card" style="width: auto; padding: 7px 14px; font-size: 0.82rem;">
                            🔄 Refresh Live Status
                        </a>
                    @endif
                </div>
            </div>

            @php
                $st = strtolower((string) $order->order_status);
                $srSt = strtoupper((string) ($shipment?->shipment_status ?? $order->delivery_status ?? ''));
                $stepIdx = match (true) {
                    $st === 'delivered' || (str_contains($srSt, 'DELIVERED') && !str_contains($srSt, 'UNDELIVERED')) => 4,
                    str_contains($srSt, 'OUT FOR DELIVERY') => 3,
                    $st === 'shipped' || str_contains($srSt, 'TRANSIT') || str_contains($srSt, 'PICKED UP') || str_contains($srSt, 'SHIPPED') => 2,
                    $st === 'packed' || !empty($shipment?->awb_code) => 1,
                    default => 0,
                };
                $milestones = ['Order Confirmed', 'Packed & AWB Assigned', 'In Transit', 'Out for Delivery', 'Delivered'];
            @endphp

            @if($st !== 'cancelled')
                <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; margin-bottom: 28px; background: #FAF7F2; border: 1px solid #EAE0CE; padding: 18px; border-radius: 6px;">
                    @foreach($milestones as $idx => $label)
                        <div style="text-align: center;">
                            <div style="width: 30px; height: 30px; border-radius: 50%; margin: 0 auto 6px; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 700; background: {{ $idx <= $stepIdx ? '#A67C37' : '#E5E7EB' }}; color: {{ $idx <= $stepIdx ? '#FFFFFF' : '#6B7280' }};">
                                {{ $idx <= $stepIdx ? '✓' : ($idx + 1) }}
                            </div>
                            <div style="font-size: 0.76rem; font-weight: {{ $idx <= $stepIdx ? '700' : '500' }}; color: {{ $idx <= $stepIdx ? '#141414' : '#78716C' }};">
                                {{ $label }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 14px 18px; border-radius: 6px; margin-bottom: 24px; font-weight: 600;">
                    ✕ This order has been cancelled.
                </div>
            @endif

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; font-size: 0.9rem; margin-bottom: 24px;">
                <div>
                    <div style="color: #777; margin-bottom: 2px;">Courier & AWB Tracking:</div>
                    <strong style="color: #9C712C;">
                        {{ $order->courier_name ?: 'Shiprocket Logistics' }} &mdash; {{ $order->awb_code ?: ($order->tracking_reference ?: 'Assigned upon dispatch') }}
                    </strong>
                    @if($order->estimated_delivery)
                        <div style="font-size: 0.82rem; color: #15803D; margin-top: 3px;">Estimated Delivery: <strong>{{ $order->estimated_delivery }}</strong></div>
                    @endif
                </div>
                <div>
                    <div style="color: #777; margin-bottom: 2px;">Payment & Total:</div>
                    <div>{{ strtoupper($order->payment_method) }} ({{ ucfirst($order->payment_status) }}) &bull; <strong>₹{{ number_format($order->total, 2) }}</strong></div>
                </div>
                <div style="grid-column: span 2;">
                    <div style="color: #777; margin-bottom: 2px;">Delivery Address:</div>
                    <div>{{ $order->customer_name }} — {{ $order->shipping_address }}, {{ $order->city }}, {{ $order->state }} - {{ $order->postal_code }}</div>
                </div>
            </div>

            @if($shipment && !empty($shipment->tracking_scans))
                <div style="border-top: 1px solid #DFD5C4; padding-top: 16px; margin-bottom: 24px;">
                    <h3 style="font-family: var(--font-serif); font-size: 1.3rem; margin-bottom: 12px;">Live Courier Scan Timeline</h3>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        @foreach($shipment->tracking_scans as $scan)
                            <div style="border-left: 2px solid #9C712C; padding-left: 12px; font-size: 0.86rem;">
                                <strong style="color: #141414;">{{ $scan['activity'] ?? ($scan['sr-status-label'] ?? 'Update') }}</strong>
                                <div style="color: #777; font-size: 0.78rem; margin-top: 2px;">
                                    {{ $scan['location'] ?? 'Hub' }} &bull; {{ $scan['date'] ?? '' }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div style="border-top: 1px solid #DFD5C4; padding-top: 16px; margin-bottom: 24px;">
                <h3 style="font-family: var(--font-serif); font-size: 1.3rem; margin-bottom: 12px;">Ordered Pieces</h3>
                @foreach($order->items as $item)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #F5EFE6;">
                        <div>
                            <strong>{{ $item->product_name }}</strong>
                            <span style="font-size: 0.8rem; color: #777; margin-left: 8px;">({{ $item->variant_name }}) × {{ $item->quantity }}</span>
                        </div>
                        <div style="font-family: var(--font-serif); font-weight: 600;">₹{{ number_format($item->subtotal, 2) }}</div>
                    </div>
                @endforeach
            </div>

            <div style="border-top: 1px solid #DFD5C4; padding-top: 16px; margin-bottom: 24px;">
                <h3 style="font-family: var(--font-serif); font-size: 1.3rem; margin-bottom: 12px;">Order Status History</h3>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    @foreach($order->statusHistories as $h)
                        <div style="display: flex; gap: 14px; font-size: 0.86rem;">
                            <span style="color: #9C712C; font-weight: 600; min-width: 90px;">{{ ucfirst($h->status) }}</span>
                            <span style="color: #444; flex-grow: 1;">{{ $h->comment }}</span>
                            <span style="color: #888; font-size: 0.78rem;">{{ $h->created_at->format('M d, Y h:i A') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Query & Support Section -->
            <div style="border-top: 2px solid #C2A573; padding-top: 22px;" id="order-queries">
                <h3 style="font-family: var(--font-serif); font-size: 1.45rem; margin-bottom: 6px;">❓ Query Regarding This Order</h3>
                <p style="font-size: 0.84rem; color: #57534E; margin-bottom: 16px;">Have a question about delivery timing, address update, tracking, or certification? Submit a query below and track admin updates here.</p>

                @if($order->queries->count() > 0)
                    <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 20px;">
                        @foreach($order->queries as $oq)
                            @php $qb = $oq->status_badge_style; @endphp
                            <div style="border: 1px solid #EAE0CE; border-radius: 6px; padding: 14px; background: #FAF7F2;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; flex-wrap: wrap; gap: 6px;">
                                    <strong>{{ $oq->ticket_number }} — {{ $oq->subject }}</strong>
                                    <span style="padding: 2px 9px; border-radius: 4px; font-size: 11px; font-weight: 700; background: {{ $qb['bg'] }}; color: {{ $qb['color'] }};">
                                        {{ strtoupper(str_replace('_', ' ', $oq->status)) }}
                                    </span>
                                </div>
                                @foreach($oq->messages as $msg)
                                    <div style="padding: 8px 12px; margin-top: 6px; border-radius: 4px; background: {{ $msg->sender_type === 'admin' ? '#F0FDF4' : '#FFFFFF' }}; border-left: 3px solid {{ $msg->sender_type === 'admin' ? '#166534' : '#A67C37' }}; font-size: 0.84rem;">
                                        <div style="font-size: 0.74rem; color: #78716C;">
                                            <strong>{{ $msg->sender_type === 'admin' ? '✦ DIVINGEMS Support' : $msg->sender_name }}</strong> &bull; {{ $msg->created_at->format('d M, h:i A') }}
                                        </div>
                                        <div style="margin-top: 2px;">{{ $msg->message }}</div>
                                    </div>
                                @endforeach
                                <form action="{{ route('account.queries.reply', $oq->id) }}" method="POST" style="display: flex; gap: 8px; margin-top: 10px;">
                                    @csrf
                                    <input type="text" name="message" class="form-input" placeholder="Reply to this ticket..." required style="background: #fff; padding: 7px 10px; font-size: 0.83rem;">
                                    <button type="submit" class="btn-outline-card" style="width: auto; padding: 7px 14px; font-size: 0.8rem;">Reply</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('account.orders.query', $order->id) }}" method="POST" style="background: #FBF8F3; border: 1px solid #EAE0CE; padding: 18px; border-radius: 6px;">
                    @csrf
                    <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 12px;">
                        <div class="form-group">
                            <label class="form-label">Query Type *</label>
                            <select name="category" class="form-select" style="background: #fff;">
                                <option value="tracking_issue">Order Tracking / Dispatch Status</option>
                                <option value="delivery_delay">Delivery Delay</option>
                                <option value="address_change">Address / Phone Update</option>
                                <option value="certificate_invoice">Lab Certificate / Invoice</option>
                                <option value="damaged_wrong_item">Damaged / Wrong Item</option>
                                <option value="cancellation_refund">Cancellation / Refund</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Subject *</label>
                            <input type="text" name="subject" class="form-input" placeholder="e.g. When will my package arrive?" required style="background: #fff;">
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom: 12px;">
                        <label class="form-label">Describe Your Query *</label>
                        <textarea name="message" class="form-textarea" rows="2" placeholder="Write your question or request here..." required style="background: #fff;"></textarea>
                    </div>
                    <button type="submit" class="btn-gold" style="padding: 9px 20px; font-size: 0.86rem;">
                        Submit Order Query →
                    </button>
                </form>
            </div>
        </div>
    </section>

@endsection
