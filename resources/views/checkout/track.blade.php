@extends('layouts.app')

@section('title', 'Track Your Order — DIVINGEMS.com')

@section('content')

    <div class="container-wide">
        <div class="breadcrumbs-bar">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <strong>Track Order</strong>
        </div>
    </div>

    <section class="container-wide" style="padding-bottom: 70px;">
        <div class="section-heading-wrap" style="margin: 10px 0 35px;">
            <h1 class="section-heading-title">Track Your Consignment</h1>
            <p class="section-heading-subtitle">Real-time status of your consecrated jewellery shipment.</p>
        </div>

        <div style="max-width: 650px; margin: 0 auto; background-color: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-sm); padding: 32px; margin-bottom: 40px;">
            <form action="{{ route('order.track') }}" method="GET">
                <div class="form-group">
                    <label class="form-label">Order Number or Courier AWB Number *</label>
                    <input type="text" name="order_number" value="{{ request('order_number') }}" class="form-input" placeholder="e.g. #DG-1003 or Shiprocket AWB number" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Verification (Customer Email or Phone — Optional if tracking by AWB)</label>
                    <input type="text" name="email_or_phone" value="{{ request('email_or_phone') }}" class="form-input" placeholder="e.g. aarav.sharma@example.com or +91 98201 12345">
                </div>

                <button type="submit" class="btn-gold" style="width: 100%; justify-content: center; padding: 12px;">
                    Track Order & Live Courier Status →
                </button>
            </form>
        </div>

        @auth
            @if(isset($recentUserOrders) && $recentUserOrders->count() > 0)
                <div style="max-width: 820px; margin: 0 auto 36px; background: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-sm); padding: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                        <h3 style="font-family: var(--font-serif); font-size: 1.45rem; margin: 0;">Your Recent Orders</h3>
                        <a href="{{ route('account.orders') }}" style="font-size: 0.82rem; color: #9C712C; font-weight: 600; text-decoration: underline;">All Orders →</a>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 12px;">
                        @foreach($recentUserOrders as $ruo)
                            <a href="{{ route('order.track', ['order_number' => $ruo->order_number]) }}" style="display: block; background: #FFFFFF; border: 1px solid #DFD5C4; border-radius: 4px; padding: 12px 14px; text-decoration: none;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                    <strong style="font-family: monospace; color: #7D561F;">{{ $ruo->order_number }}</strong>
                                    <span class="status-pill status-{{ $ruo->order_status }}" style="font-size: 0.72rem; padding: 2px 8px;">{{ ucfirst($ruo->order_status) }}</span>
                                </div>
                                <div style="font-size: 0.78rem; color: #57534E;">
                                    ₹{{ number_format($ruo->total, 2) }} &bull; {{ $ruo->created_at->format('d M Y') }}
                                </div>
                                <div style="font-size: 0.74rem; color: #9C712C; font-weight: 600; margin-top: 6px;">View Live Tracking →</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        @endauth

        @if($searched)
            @if($order)
                <div style="max-width: 820px; margin: 0 auto; background-color: #FFFFFF; border: 1px solid var(--border-card); border-radius: var(--radius-sm); padding: 32px; box-shadow: 0 4px 15px rgba(0,0,0,0.04);">
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #DFD5C4; padding-bottom: 16px; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
                        <div>
                            <span style="font-size: 0.78rem; letter-spacing: 0.12em; text-transform: uppercase; color: #9C712C; font-weight: 600;">Consignment Details</span>
                            <h2 style="font-family: var(--font-serif); font-size: 1.8rem; margin-top: 4px;">{{ $order->order_number }}</h2>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span class="status-pill status-{{ $order->order_status }}" style="font-size: 0.88rem; padding: 6px 16px;">
                                {{ ucfirst($order->order_status) }}
                            </span>
                            @if($shipment)
                                <a href="{{ route('order.track', ['order_number' => $order->order_number, 'email_or_phone' => request('email_or_phone'), 'refresh' => 1]) }}" class="btn-outline-card" style="width: auto; padding: 6px 14px; font-size: 0.8rem;">
                                    🔄 Refresh Live Status
                                </a>
                            @endif
                        </div>
                    </div>

                    @php
                        $st = strtolower((string) $order->order_status);
                        $srSt = strtoupper((string) ($shipment?->shipment_status ?? $order->delivery_status ?? ''));
                        $stepIdx = match (true) {
                            $st === 'delivered' || str_contains($srSt, 'DELIVERED') && !str_contains($srSt, 'UNDELIVERED') => 4,
                            str_contains($srSt, 'OUT FOR DELIVERY') => 3,
                            $st === 'shipped' || str_contains($srSt, 'TRANSIT') || str_contains($srSt, 'PICKED UP') || str_contains($srSt, 'SHIPPED') => 2,
                            $st === 'packed' || !empty($shipment?->awb_code) => 1,
                            default => 0,
                        };
                        $milestones = ['Order Confirmed', 'Packed & AWB Assigned', 'In Transit', 'Out for Delivery', 'Delivered'];
                    @endphp

                    @if($st !== 'cancelled')
                        <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; margin-bottom: 28px; background: #FAF7F2; border: 1px solid #EAE0CE; padding: 16px; border-radius: 6px;">
                            @foreach($milestones as $idx => $label)
                                <div style="text-align: center;">
                                    <div style="width: 28px; height: 28px; border-radius: 50%; margin: 0 auto 6px; display: flex; align-items: center; justify-content: center; font-size: 0.78rem; font-weight: 700; background: {{ $idx <= $stepIdx ? '#9C712C' : '#E5E7EB' }}; color: {{ $idx <= $stepIdx ? '#FFFFFF' : '#6B7280' }};">
                                        {{ $idx <= $stepIdx ? '✓' : ($idx + 1) }}
                                    </div>
                                    <div style="font-size: 0.74rem; font-weight: {{ $idx <= $stepIdx ? '700' : '500' }}; color: {{ $idx <= $stepIdx ? '#141414' : '#78716C' }};">
                                        {{ $label }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Details grid -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; font-size: 0.9rem; margin-bottom: 24px;">
                        <div>
                            <div style="color: #777; margin-bottom: 2px;">Customer:</div>
                            <strong>{{ $order->customer_name }}</strong>
                        </div>
                        <div>
                            <div style="color: #777; margin-bottom: 2px;">Courier & AWB Tracking:</div>
                            <strong style="color: #9C712C;">
                                {{ $order->courier_name ?: 'Shiprocket Logistics' }} &mdash; {{ $order->awb_code ?: ($order->tracking_reference ?: 'Assigned upon dispatch') }}
                            </strong>
                            @if($order->estimated_delivery)
                                <div style="font-size: 0.8rem; color: #15803D; margin-top: 2px;">Estimated Arrival: <strong>{{ $order->estimated_delivery }}</strong></div>
                            @endif
                        </div>
                        <div>
                            <div style="color: #777; margin-bottom: 2px;">Shipping Address:</div>
                            <div>{{ $order->shipping_address }}, {{ $order->city }}, {{ $order->state }} - {{ $order->postal_code }}</div>
                        </div>
                        <div>
                            <div style="color: #777; margin-bottom: 2px;">Payment:</div>
                            <div>{{ strtoupper($order->payment_method) }} ({{ ucfirst($order->payment_status) }}) &bull; ₹{{ number_format($order->total, 2) }}</div>
                        </div>
                    </div>

                    <!-- Live Courier Scan History from Shiprocket -->
                    @if($shipment && !empty($shipment->tracking_scans))
                        <div style="border-top: 1px solid #DFD5C4; padding-top: 16px; margin-bottom: 24px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                                <h4 style="font-family: var(--font-serif); font-size: 1.25rem; margin: 0;">Live Courier Tracking Updates</h4>
                                @if($shipment->track_url && str_starts_with($shipment->track_url, 'https://'))
                                    <a href="{{ $shipment->track_url }}" target="_blank" style="font-size: 0.8rem; color: #9C712C; font-weight: 600;">Open Carrier Page ↗</a>
                                @endif
                            </div>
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

                    <!-- Items -->
                    <div style="border-top: 1px solid #DFD5C4; padding-top: 16px; margin-bottom: 24px;">
                        <h4 style="font-family: var(--font-serif); font-size: 1.25rem; margin-bottom: 12px;">Pieces in this Order</h4>
                        @foreach($order->items as $item)
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #F5EFE6;">
                                <div>
                                    <strong>{{ $item->product_name }}</strong>
                                    <span style="font-size: 0.8rem; color: #777; margin-left: 8px;">({{ $item->variant_name }}) x {{ $item->quantity }}</span>
                                </div>
                                <div style="font-family: var(--font-serif); font-weight: 600;">₹{{ number_format($item->subtotal, 2) }}</div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Status Timeline -->
                    <div style="border-top: 1px solid #DFD5C4; padding-top: 16px; margin-bottom: 24px;">
                        <h4 style="font-family: var(--font-serif); font-size: 1.25rem; margin-bottom: 14px;">Order Audit History</h4>
                        <div style="display: flex; flex-direction: column; gap: 12px;">
                            @foreach($order->statusHistories as $h)
                                <div style="display: flex; gap: 14px; font-size: 0.86rem;">
                                    <span style="color: #9C712C; font-weight: 600; min-width: 80px;">{{ ucfirst($h->status) }}</span>
                                    <span style="color: #444; flex-grow: 1;">{{ $h->comment }}</span>
                                    <span style="color: #888; font-size: 0.78rem;">{{ $h->created_at->format('M d, Y h:i A') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Order Query & Support Section -->
                    <div style="border-top: 2px solid #C2A573; padding-top: 20px;" id="track-order-queries">
                        <h4 style="font-family: var(--font-serif); font-size: 1.35rem; margin-bottom: 6px;">❓ Order Queries & Support Updates</h4>
                        <p style="font-size: 0.84rem; color: #57534E; margin-bottom: 14px;">Need help with this order's delivery or tracking? Raise a query below and see all admin responses here.</p>

                        @if($order->queries && $order->queries->count() > 0)
                            <div style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 18px;">
                                @foreach($order->queries as $oq)
                                    @php $qb = $oq->status_badge_style; @endphp
                                    <div style="border: 1px solid #EAE0CE; border-radius: 6px; padding: 12px; background: #FAF7F2;">
                                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; flex-wrap: wrap; gap: 6px;">
                                            <strong>{{ $oq->ticket_number }} — {{ $oq->subject }}</strong>
                                            <span style="padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; background: {{ $qb['bg'] }}; color: {{ $qb['color'] }};">
                                                {{ strtoupper(str_replace('_', ' ', $oq->status)) }}
                                            </span>
                                        </div>
                                        @foreach($oq->messages as $msg)
                                            <div style="padding: 7px 10px; margin-top: 5px; border-radius: 4px; background: {{ $msg->sender_type === 'admin' ? '#F0FDF4' : '#FFFFFF' }}; border-left: 3px solid {{ $msg->sender_type === 'admin' ? '#166534' : '#A67C37' }}; font-size: 0.82rem;">
                                                <div style="font-size: 0.72rem; color: #78716C;">
                                                    <strong>{{ $msg->sender_type === 'admin' ? '✦ DIVINGEMS Concierge' : $msg->sender_name }}</strong> &bull; {{ $msg->created_at->format('d M, h:i A') }}
                                                </div>
                                                <div>{{ $msg->message }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <form action="{{ route('order.track.query') }}" method="POST" style="background: #FBF8F3; border: 1px solid #EAE0CE; padding: 16px; border-radius: 6px;">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 10px;">
                                <div class="form-group">
                                    <label class="form-label">Query Category *</label>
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
                                    <input type="text" name="subject" class="form-input" placeholder="e.g. Delivery date confirmation" required style="background: #fff;">
                                </div>
                            </div>
                            <div class="form-group" style="margin-bottom: 10px;">
                                <label class="form-label">Message *</label>
                                <textarea name="message" class="form-textarea" rows="2" placeholder="Describe your query regarding order {{ $order->order_number }}..." required style="background: #fff;"></textarea>
                            </div>
                            <button type="submit" class="btn-gold" style="padding: 8px 18px; font-size: 0.85rem;">
                                Submit Order Query →
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div style="text-align: center; padding: 40px; background-color: #FFF5F5; border: 1px solid #FED7D7; border-radius: var(--radius-sm); max-width: 650px; margin: 0 auto;">
                    <h3 style="font-family: var(--font-serif); font-size: 1.5rem; color: #C53030; margin-bottom: 8px;">Order Not Found</h3>
                    <p style="font-size: 0.9rem; color: #742A2A;">
                        We could not verify an order matching reference <strong>{{ request('order_number') }}</strong>. Please verify your Order Number or AWB code.
                    </p>
                </div>
            @endif
        @endif
    </section>

@endsection
