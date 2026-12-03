@extends('layouts.app')

@section('title', 'Checkout — DIVINGEMS.com')

@section('content')

    <div class="container-wide">
        <div class="breadcrumbs-bar">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('cart.index') }}">Shopping Bag</a>
            <span>/</span>
            <strong>Secure Checkout</strong>
        </div>
    </div>

    <section class="container-wide" style="padding-bottom: 70px;">
        <div class="section-heading-wrap" style="margin: 10px 0 35px;">
            <h1 class="section-heading-title">Complete Your Sacred Order</h1>
            <p class="section-heading-subtitle">Insured delivery with certificate of authenticity.</p>
        </div>

        <form action="{{ route('checkout.process') }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 40px; align-items: flex-start;">
                <!-- Left: Shipping & Billing Details -->
                <div style="background-color: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-sm); padding: 32px;">
                    <h3 style="font-family: var(--font-serif); font-size: 1.6rem; margin-bottom: 20px; border-bottom: 1px solid #DFD5C4; padding-bottom: 10px;">
                        1. Delivery Details
                    </h3>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group" style="grid-column: span 2;">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="customer_name" class="form-input" value="{{ old('customer_name', auth()->user()->name ?? '') }}" placeholder="e.g. Aarav Sharma" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="customer_email" class="form-input" value="{{ old('customer_email', auth()->user()->email ?? '') }}" placeholder="e.g. aarav@example.com" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Mobile Number *</label>
                            <input type="tel" name="customer_phone" class="form-input" value="{{ old('customer_phone') }}" placeholder="e.g. +91 98201 12345" required>
                        </div>

                        <div class="form-group" style="grid-column: span 2;">
                            <label class="form-label">Street Address *</label>
                            <textarea name="shipping_address" class="form-textarea" rows="2" placeholder="House/Flat number, building, street and landmark" required>{{ old('shipping_address') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">City *</label>
                            <input type="text" name="city" class="form-input" value="{{ old('city', 'Jaipur') }}" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">State *</label>
                            <input type="text" name="state" class="form-input" value="{{ old('state', 'Rajasthan') }}" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">PIN / Postal Code *</label>
                            <input type="text" name="postal_code" id="checkoutPincode" maxlength="6" class="form-input" value="{{ old('postal_code') }}" placeholder="e.g. 302001" required onblur="checkCheckoutPincode()" oninput="if(this.value.length===6) checkCheckoutPincode()">
                            <div id="checkoutPincodeNotice" style="display:none; font-size:0.78rem; margin-top:6px; padding:6px 10px; border-radius:4px;"></div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Country</label>
                            <input type="text" class="form-input" value="India" readonly style="background-color: #EFE7DA;">
                        </div>
                    </div>

                    <script>
                        async function checkCheckoutPincode() {
                            const pin = (document.getElementById('checkoutPincode')?.value || '').trim();
                            const box = document.getElementById('checkoutPincodeNotice');
                            if (!/^[1-9][0-9]{5}$/.test(pin)) {
                                box.style.display = 'none';
                                return;
                            }
                            box.style.display = 'block';
                            box.style.background = '#FEF3C7';
                            box.style.color = '#92400E';
                            box.innerText = 'Checking Shiprocket courier availability...';
                            try {
                                const r = await fetch("{{ route('delivery.check_pincode') }}", {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                                    body: JSON.stringify({ pincode: pin })
                                });
                                const data = await r.json();
                                if (r.ok && data.serviceable) {
                                    box.style.background = '#F0FDF4';
                                    box.style.color = '#166534';
                                    box.innerHTML = `✓ Express delivery available via <strong>${data.courier_name}</strong> (Est. ${data.etd})`;
                                } else {
                                    box.style.background = '#FEF2F2';
                                    box.style.color = '#B91C1C';
                                    box.innerText = '⚠ ' + (data.message || 'Courier delivery limited for this PIN.');
                                }
                            } catch (e) {
                                box.style.display = 'none';
                            }
                        }
                    </script>

                    <!-- Payment Method Section -->
                    <h3 style="font-family: var(--font-serif); font-size: 1.6rem; margin: 30px 0 16px; border-bottom: 1px solid #DFD5C4; padding-bottom: 10px;">
                        2. Payment Method
                    </h3>

                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        @foreach($payments as $methodKey => $p)
                            <label style="display: flex; align-items: flex-start; gap: 12px; padding: 14px; border: 1px solid {{ $p['enabled'] ? 'var(--border-card)' : '#E0E0E0' }}; border-radius: var(--radius-sm); background-color: {{ $p['enabled'] ? '#FFFFFF' : '#F5F5F5' }}; cursor: {{ $p['enabled'] ? 'pointer' : 'not-allowed' }}; opacity: {{ $p['enabled'] ? '1' : '0.6' }};">
                                <input type="radio" name="payment_method" value="{{ $methodKey }}" {{ ($methodKey === 'cod' && $p['enabled']) ? 'checked' : '' }} {{ !$p['enabled'] ? 'disabled' : '' }} style="margin-top: 4px;">
                                <div>
                                    <div style="font-weight: 600; color: #222;">
                                        {{ $p['name'] }}
                                        @if(!$p['enabled'])
                                            <span style="font-size: 0.72rem; color: #D97706; background-color: #FEF3C7; padding: 2px 6px; border-radius: 4px; margin-left: 8px;">Setup Pending</span>
                                        @endif
                                    </div>
                                    <div style="font-size: 0.82rem; color: #666; margin-top: 2px;">{{ $p['desc'] }}</div>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <div class="form-group" style="margin-top: 20px;">
                        <label class="form-label">Order Notes / Auspicious Occasion Details (Optional)</label>
                        <textarea name="notes" class="form-textarea" rows="2" placeholder="Gift messaging, delivery instructions, or birth details for planetary energisation."></textarea>
                    </div>
                </div>

                <!-- Right: Order Summary -->
                <div style="background-color: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-sm); padding: 28px;">
                    <h3 style="font-family: var(--font-serif); font-size: 1.5rem; margin-bottom: 18px;">Items in Your Order</h3>

                    <div style="display: flex; flex-direction: column; gap: 14px; margin-bottom: 20px;">
                        @foreach($cart as $item)
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; font-size: 0.9rem;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" style="width: 44px; height: 35px; object-fit: cover; border-radius: 2px;">
                                    <div>
                                        <div style="font-weight: 500;">{{ $item['name'] }}</div>
                                        <div style="font-size: 0.78rem; color: #777;">Qty: {{ $item['quantity'] }} &bull; {{ $item['size'] }}</div>
                                    </div>
                                </div>
                                <div style="font-family: var(--font-serif); font-weight: 600;">
                                    ₹{{ number_format($item['price'] * $item['quantity'], 2) }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div style="border-top: 1px solid #DFD5C4; padding-top: 14px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 0.9rem;">
                            <span>Subtotal</span>
                            <span>₹{{ number_format($subtotal, 2) }}</span>
                        </div>
                        @if($discount > 0)
                            <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 0.9rem; color: #2E7D32;">
                                <span>Coupon ({{ $coupon->code }})</span>
                                <span>-₹{{ number_format($discount, 2) }}</span>
                            </div>
                        @endif
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 0.9rem;">
                            <span>Insured Delivery</span>
                            <span>{{ $shipping == 0 ? 'FREE' : '₹' . number_format($shipping, 2) }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-top: 14px; font-size: 1.2rem; font-weight: 600; color: #1C1917; border-top: 1px solid #DFD5C4; padding-top: 12px;">
                            <span>Total Payable</span>
                            <span style="font-family: var(--font-serif); font-size: 1.6rem; color: #7D561F;">₹{{ number_format($total, 2) }}</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-gold" style="width: 100%; justify-content: center; margin-top: 24px; padding: 14px;">
                        Place Insured Order →
                    </button>

                    <div style="margin-top: 16px; text-align: center; font-size: 0.78rem; color: #78716C;">
                        ✦ Certified Authenticity &bull; 100% Insured Shipping &bull; Encrypted Checkout
                    </div>
                </div>
            </div>
        </form>
    </section>

@endsection
