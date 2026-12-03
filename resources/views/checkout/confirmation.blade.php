@extends('layouts.app')

@section('title', 'Order Confirmed — DIVINGEMS.com')

@section('content')

    <section class="container-wide" style="padding: 60px 0 90px; text-align: center;">
        <div style="max-width: 650px; margin: 0 auto; background-color: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-sm); padding: 40px;">
            <div style="width: 60px; height: 60px; border-radius: 50%; background-color: #E8F5E9; color: #2E7D32; display: flex; align-items: center; justify-content: center; margin: 0 auto 18px; font-size: 1.8rem;">
                ✓
            </div>
            
            <span style="font-size: 0.8rem; letter-spacing: 0.16em; text-transform: uppercase; color: #9C712C; font-weight: 600;">Order Confirmed</span>
            <h1 style="font-family: var(--font-serif); font-size: 2.6rem; font-weight: 400; margin: 6px 0 16px;">
                Thank You, {{ $order->customer_name }}
            </h1>
            <p style="font-size: 0.95rem; color: #555; line-height: 1.6; margin-bottom: 24px;">
                Your sacred order <strong style="color: #1C1917;">{{ $order->order_number }}</strong> has been recorded and is being prepared with spiritual reverence. A confirmation has been sent to <strong>{{ $order->customer_email }}</strong>.
            </p>

            <div style="background-color: #FFFFFF; border: 1px solid #DFD5C4; padding: 20px; border-radius: 4px; text-align: left; margin-bottom: 24px;">
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #EFE8DC; padding-bottom: 8px; margin-bottom: 12px; font-size: 0.88rem;">
                    <span style="color: #777;">Order Reference:</span>
                    <strong style="color: #9C712C;">{{ $order->order_number }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #EFE8DC; padding-bottom: 8px; margin-bottom: 12px; font-size: 0.88rem;">
                    <span style="color: #777;">Tracking / AWB Reference:</span>
                    <strong>{{ $order->awb_code ?: ($order->tracking_reference ?: 'Assigned upon dispatch') }}</strong>
                </div>
                @if($order->courier_name)
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #EFE8DC; padding-bottom: 8px; margin-bottom: 12px; font-size: 0.88rem;">
                    <span style="color: #777;">Courier Partner:</span>
                    <strong>{{ $order->courier_name }}</strong>
                </div>
                @endif
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #EFE8DC; padding-bottom: 8px; margin-bottom: 12px; font-size: 0.88rem;">
                    <span style="color: #777;">Payment Method:</span>
                    <strong>{{ strtoupper($order->payment_method) }} ({{ ucfirst($order->payment_status) }})</strong>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 1rem; font-weight: 600;">
                    <span>Total Amount:</span>
                    <span style="color: #7D561F;">₹{{ number_format($order->total, 2) }}</span>
                </div>
            </div>

            <div style="display: flex; gap: 14px; justify-content: center;">
                <a href="{{ route('order.track', ['order_number' => $order->order_number]) }}" class="btn-outline-card" style="width: auto; padding: 10px 20px;">
                    Track Order Status →
                </a>
                <a href="{{ route('collections') }}" class="btn-gold" style="padding: 10px 24px;">
                    Continue Browsing
                </a>
            </div>
        </div>
    </section>

@endsection
