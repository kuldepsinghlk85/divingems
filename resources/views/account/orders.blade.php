@extends('layouts.app')

@section('title', 'My Orders & Live Tracking — DIVINGEMS.com')

@section('content')

    <div class="container-wide">
        <div class="breadcrumbs-bar">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('account.dashboard') }}">My Account</a>
            <span>/</span>
            <strong>My Orders</strong>
        </div>
    </div>

    <section class="container-wide" style="padding-bottom: 70px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
            <div>
                <h1 class="section-heading-title" style="margin: 0; font-size: 2.2rem;">My Orders & Tracking Status</h1>
                <p style="color: var(--color-text-secondary); font-size: 0.9rem;">Complete history and real-time shipment status for all your orders.</p>
            </div>
            <a href="{{ route('account.dashboard') }}" class="btn-outline-card" style="width: auto; padding: 9px 18px;">← Back to Account</a>
        </div>

        @if($orders->count() > 0)
            <div style="display: flex; flex-direction: column; gap: 18px;">
                @foreach($orders as $order)
                    @php
                        $shipment = $order->forwardShipment;
                        $srStatus = strtoupper((string) ($shipment?->shipment_status ?? $order->delivery_status ?? $order->order_status));
                    @endphp
                    <div style="background: #FFFFFF; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 22px;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 14px; border-bottom: 1px solid #F1ECE3; padding-bottom: 12px; margin-bottom: 12px;">
                            <div>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <strong style="font-family: monospace; font-size: 1.15rem; color: var(--color-gold-dark);">{{ $order->order_number }}</strong>
                                    <span class="status-pill status-{{ $order->order_status }}">{{ $srStatus }}</span>
                                </div>
                                <div style="font-size: 0.82rem; color: #78716C; margin-top: 4px;">
                                    Placed on {{ $order->created_at->format('M d, Y h:i A') }} &bull; Payment: {{ strtoupper($order->payment_method) }}
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-family: var(--font-serif); font-size: 1.5rem; font-weight: 600;">₹{{ number_format($order->total, 2) }}</div>
                                @if($order->awb_code)
                                    <div style="font-size: 0.78rem; color: #193A60; font-weight: 700;">{{ $order->courier_name ?: 'Shiprocket' }} &bull; AWB: {{ $order->awb_code }}</div>
                                @endif
                            </div>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                            <div style="font-size: 0.86rem; color: #57534E;">
                                @foreach($order->items as $item)
                                    <span>{{ $item->product_name }} (×{{ $item->quantity }})</span>@if(!$loop->last), @endif
                                @endforeach
                            </div>
                            <a href="{{ route('account.orders.show', $order->id) }}" class="btn-gold" style="padding: 8px 18px; font-size: 0.85rem;">
                                Track Order Status →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="margin-top: 24px;">
                {{ $orders->links() }}
            </div>
        @else
            <div style="background: var(--bg-card); border: 1px solid var(--border-card); padding: 45px; text-align: center; border-radius: var(--radius-md);">
                <h3 style="font-family: var(--font-serif); font-size: 1.6rem; margin-bottom: 10px;">No Orders Found</h3>
                <p style="color: #57534E; margin-bottom: 18px;">Explore our certified gemstones, zodiac bracelets and sacred malas.</p>
                <a href="{{ route('collections') }}" class="btn-gold">Browse Collections →</a>
            </div>
        @endif
    </section>

@endsection
