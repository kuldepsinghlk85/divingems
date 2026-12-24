@extends('layouts.app')

@section('title', 'Shopping Bag — DIVINGEMS.com')

@section('content')

    <div class="container-wide">
        <div class="breadcrumbs-bar">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <strong>Shopping Bag</strong>
        </div>
    </div>

    <section class="container-wide" style="padding-bottom: 60px;">
        <div class="section-heading-wrap" style="margin: 10px 0 30px;">
            <h1 class="section-heading-title">Your Shopping Bag</h1>
        </div>

        @if(empty($cart))
            <div style="text-align: center; padding: 60px 20px; background-color: var(--bg-card); border: 1px dashed var(--border-card); border-radius: var(--radius-sm); margin: 20px 0;">
                <div style="font-size: 2.2rem; color: #B6893B; margin-bottom: 12px;">✦</div>
                <h3 style="font-family: var(--font-serif); font-size: 1.8rem; margin-bottom: 8px;">Your Bag is Currently Empty</h3>
                <p style="font-size: 0.95rem; color: #666; max-width: 500px; margin: 0 auto 24px;">
                    Explore our certified natural gemstones, zodiac energy bracelets, and sacred sterling silver essentials.
                </p>
                <a href="{{ route('collections') }}" class="btn-gold">Explore Collections →</a>
            </div>
        @else
            <div style="display: grid; grid-template-columns: 1.6fr 1fr; gap: 40px; align-items: flex-start;">
                <!-- Cart Items Table -->
                <div style="background-color: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-sm); padding: 24px;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid #DFD5C4; text-align: left; font-size: 0.8rem; text-transform: uppercase; color: #6B655C;">
                                <th style="padding-bottom: 12px;">Piece</th>
                                <th style="padding-bottom: 12px;">Price</th>
                                <th style="padding-bottom: 12px;">Qty</th>
                                <th style="padding-bottom: 12px;">Total</th>
                                <th style="padding-bottom: 12px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $key => $item)
                                <tr style="border-bottom: 1px solid #EAE3D5;">
                                    <td style="padding: 16px 0; display: flex; align-items: center; gap: 16px;">
                                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" style="width: 65px; height: 50px; object-fit: cover; border-radius: 2px;">
                                        <div>
                                            <a href="{{ route('products.show', $item['slug']) }}" style="font-family: var(--font-serif); font-size: 1.15rem; font-weight: 500; display: block;">
                                                {{ $item['name'] }}
                                            </a>
                                            @if(!empty($item['ratti_weight']))
                                                <span style="font-size: 0.8rem; color: #7D561F; font-weight: 600;">
                                                    Weight: {{ $item['size'] }}
                                                    @if(!empty($item['price_per_ratti']))
                                                        (₹{{ number_format((float) $item['price_per_ratti'], 2) }} / Ratti)
                                                    @endif
                                                </span>
                                            @else
                                                <span style="font-size: 0.8rem; color: #78716C;">Size: {{ $item['size'] }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td style="padding: 16px 0; font-family: var(--font-serif); font-size: 1.1rem; color: #7D561F;">
                                        ₹{{ number_format($item['price'], 2) }}
                                    </td>
                                    <td style="padding: 16px 0;">
                                        <form action="{{ route('cart.update') }}" method="POST" style="display: inline-flex; align-items: center;">
                                            @csrf
                                            <input type="hidden" name="key" value="{{ $key }}">
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="10" style="width: 50px; padding: 4px; text-align: center; border: 1px solid #D5C9B6;" onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td style="padding: 16px 0; font-family: var(--font-serif); font-size: 1.15rem; font-weight: 600; color: #1C1917;">
                                        ₹{{ number_format($item['price'] * $item['quantity'], 2) }}
                                    </td>
                                    <td style="padding: 16px 0; text-align: right;">
                                        <form action="{{ route('cart.remove') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="key" value="{{ $key }}">
                                            <button type="submit" style="background: none; border: none; color: #A83E3E; cursor: pointer; font-size: 0.82rem;">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div style="margin-top: 24px; display: flex; justify-content: space-between; align-items: center;">
                        <a href="{{ route('collections') }}" style="font-size: 0.88rem; color: #7D561F; font-weight: 500;">← Continue Browsing</a>
                        <span style="font-size: 0.82rem; color: #666;">Complimentary delivery on orders above ₹1,999</span>
                    </div>
                </div>

                <!-- Order Summary & Coupon -->
                <div style="background-color: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-sm); padding: 24px;">
                    <h3 style="font-family: var(--font-serif); font-size: 1.6rem; margin-bottom: 20px;">Order Summary</h3>
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 0.95rem;">
                        <span>Subtotal</span>
                        <span style="font-family: var(--font-serif); font-size: 1.1rem;">₹{{ number_format($subtotal, 2) }}</span>
                    </div>

                    @if($discount > 0)
                        <div style="display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 0.95rem; color: #2E7D32;">
                            <span>Discount ({{ $coupon->code }})</span>
                            <span style="font-family: var(--font-serif); font-size: 1.1rem;">-₹{{ number_format($discount, 2) }}</span>
                        </div>
                    @endif

                    <div style="display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 0.95rem;">
                        <span>Insured Delivery</span>
                        <span>{{ $shipping == 0 ? 'FREE' : '₹' . number_format($shipping, 2) }}</span>
                    </div>

                    <div style="border-top: 1px solid #DFD5C4; padding-top: 16px; margin-top: 16px; display: flex; justify-content: space-between; align-items: center; font-size: 1.1rem; font-weight: 600;">
                        <span>Total (Incl. GST)</span>
                        <span style="font-family: var(--font-serif); font-size: 1.6rem; color: #7D561F;">₹{{ number_format($total, 2) }}</span>
                    </div>

                    <!-- Coupon Form -->
                    <form action="{{ route('cart.coupon') }}" method="POST" style="margin-top: 24px; display: flex;">
                        @csrf
                        <input type="text" name="code" value="{{ $coupon ? $coupon->code : '' }}" placeholder="Coupon code (e.g. DIVINE10)" class="form-input" style="border-radius: 2px 0 0 2px; text-transform: uppercase;">
                        <button type="submit" class="btn-outline-card" style="border-radius: 0 2px 2px 0; width: auto; padding: 0 16px;">Apply</button>
                    </form>

                    <a href="{{ route('checkout.index') }}" class="btn-gold" style="width: 100%; justify-content: center; margin-top: 24px; padding: 14px;">
                        Proceed to Checkout →
                    </a>
                </div>
            </div>
        @endif
    </section>

@endsection
