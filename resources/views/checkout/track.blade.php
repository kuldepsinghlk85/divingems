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
                    <label class="form-label">Order Reference Number *</label>
                    <input type="text" name="order_number" value="{{ request('order_number') }}" class="form-input" placeholder="e.g. #DG-1003 or #DG-1001" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Verification (Customer Email or Phone) *</label>
                    <input type="text" name="email_or_phone" value="{{ request('email_or_phone') }}" class="form-input" placeholder="e.g. aarav.sharma@example.com or +91 98201 12345" required>
                </div>

                <button type="submit" class="btn-gold" style="width: 100%; justify-content: center; padding: 12px;">
                    Track Order Status →
                </button>
            </form>
        </div>

        @if($searched)
            @if($order)
                <div style="max-width: 750px; margin: 0 auto; background-color: #FFFFFF; border: 1px solid var(--border-card); border-radius: var(--radius-sm); padding: 32px; box-shadow: 0 4px 15px rgba(0,0,0,0.04);">
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #DFD5C4; padding-bottom: 16px; margin-bottom: 24px;">
                        <div>
                            <span style="font-size: 0.78rem; letter-spacing: 0.12em; text-transform: uppercase; color: #9C712C; font-weight: 600;">Order Details</span>
                            <h2 style="font-family: var(--font-serif); font-size: 1.8rem; margin-top: 4px;">{{ $order->order_number }}</h2>
                        </div>
                        <span class="status-pill status-{{ $order->order_status }}" style="font-size: 0.88rem; padding: 6px 16px;">
                            {{ ucfirst($order->order_status) }}
                        </span>
                    </div>

                    <!-- Details grid -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; font-size: 0.9rem; margin-bottom: 24px;">
                        <div>
                            <div style="color: #777; margin-bottom: 2px;">Customer:</div>
                            <strong>{{ $order->customer_name }}</strong>
                        </div>
                        <div>
                            <div style="color: #777; margin-bottom: 2px;">Courier Tracking:</div>
                            <strong style="color: #9C712C;">{{ $order->tracking_reference ?: 'Assigned upon dispatch' }}</strong>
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
                    <div style="border-top: 1px solid #DFD5C4; padding-top: 16px;">
                        <h4 style="font-family: var(--font-serif); font-size: 1.25rem; margin-bottom: 14px;">Shipment History</h4>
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
                </div>
            @else
                <div style="text-align: center; padding: 40px; background-color: #FFF5F5; border: 1px solid #FED7D7; border-radius: var(--radius-sm); max-width: 650px; margin: 0 auto;">
                    <h3 style="font-family: var(--font-serif); font-size: 1.5rem; color: #C53030; margin-bottom: 8px;">Order Not Found</h3>
                    <p style="font-size: 0.9rem; color: #742A2A;">
                        We could not verify an order matching reference <strong>{{ request('order_number') }}</strong> with the provided contact information. Please verify your reference details.
                    </p>
                </div>
            @endif
        @endif
    </section>

@endsection
