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
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #DFD5C4; padding-bottom: 10px; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
                        <h3 style="font-family: var(--font-serif); font-size: 1.6rem; margin: 0;">
                            1. Delivery Details
                        </h3>
                        @guest
                            <span style="font-size: 0.82rem; color: #57534E;">
                                Returning patron? <a href="{{ route('login') }}" style="color: #9C712C; font-weight: 700; text-decoration: underline;">Sign In</a>
                            </span>
                        @endguest
                    </div>

                    @if(isset($savedAddresses) && $savedAddresses->count() > 0)
                        <div style="margin-bottom: 18px;">
                            <label class="form-label" style="margin-bottom: 8px; display: block;">Choose from Saved Addresses:</label>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 10px;">
                                @foreach($savedAddresses as $addr)
                                    <div onclick="applySavedAddress(this)"
                                         data-name="{{ $addr->recipient_name }}"
                                         data-phone="{{ $addr->phone }}"
                                         data-address="{{ $addr->formatted_address }}"
                                         data-city="{{ $addr->city }}"
                                         data-state="{{ $addr->state }}"
                                         data-pin="{{ $addr->postal_code }}"
                                         style="cursor: pointer; background: #FFFFFF; border: 1.5px solid {{ $addr->is_default ? '#A67C37' : '#DFD5C4' }}; border-radius: 6px; padding: 10px 12px; font-size: 0.8rem;">
                                        <div style="display: flex; justify-content: space-between; margin-bottom: 3px;">
                                            <strong style="color: #7D561F; text-transform: uppercase; font-size: 0.72rem;">{{ $addr->label }}</strong>
                                            @if($addr->is_default)<span style="color: #166534; font-weight: 700; font-size: 0.7rem;">Default</span>@endif
                                        </div>
                                        <div style="font-weight: 600;">{{ $addr->recipient_name }}</div>
                                        <div style="color: #57534E;">{{ $addr->city }} - {{ $addr->postal_code }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @php $defAddr = isset($savedAddresses) ? ($savedAddresses->firstWhere('is_default', true) ?? $savedAddresses->first()) : null; @endphp

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group" style="grid-column: span 2;">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="customer_name" id="coName" class="form-input" value="{{ old('customer_name', $defAddr->recipient_name ?? (auth()->user()->name ?? '')) }}" placeholder="e.g. Aarav Sharma" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="customer_email" class="form-input" value="{{ old('customer_email', auth()->user()->email ?? '') }}" placeholder="e.g. aarav@example.com" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Mobile Number *</label>
                            <input type="tel" name="customer_phone" id="coPhone" class="form-input" value="{{ old('customer_phone', $defAddr->phone ?? (auth()->user()->phone ?? '')) }}" placeholder="e.g. +91 98201 12345" required>
                        </div>

                        <div class="form-group" style="grid-column: span 2;">
                            <label class="form-label">Street Address *</label>
                            <textarea name="shipping_address" id="coAddress" class="form-textarea" rows="2" placeholder="House/Flat number, building, street and landmark" required>{{ old('shipping_address', $defAddr->formatted_address ?? '') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">City *</label>
                            <input type="text" name="city" id="coCity" class="form-input" value="{{ old('city', $defAddr->city ?? 'Jaipur') }}" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">State *</label>
                            <input type="text" name="state" id="coState" class="form-input" value="{{ old('state', $defAddr->state ?? 'Rajasthan') }}" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">PIN / Postal Code *</label>
                            <input type="text" name="postal_code" id="checkoutPincode" maxlength="6" class="form-input" value="{{ old('postal_code', $defAddr->postal_code ?? '') }}" placeholder="e.g. 302001" required onblur="checkCheckoutPincode()" oninput="if(this.value.length===6) checkCheckoutPincode()">
                            <div id="checkoutPincodeNotice" style="display:none; font-size:0.78rem; margin-top:6px; padding:6px 10px; border-radius:4px;"></div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Country</label>
                            <input type="text" class="form-input" value="India" readonly style="background-color: #EFE7DA;">
                        </div>
                    </div>

                    @auth
                        <div style="margin-top: 8px; margin-bottom: 10px;">
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 0.84rem; color: #44403C; cursor: pointer;">
                                <input type="checkbox" name="save_address" value="1" checked>
                                Save this delivery address to my DIVINGEMS Account
                            </label>
                        </div>
                    @endauth

                    <script>
                        function applySavedAddress(el) {
                            document.getElementById('coName').value = el.dataset.name || '';
                            document.getElementById('coPhone').value = el.dataset.phone || '';
                            document.getElementById('coAddress').value = el.dataset.address || '';
                            document.getElementById('coCity').value = el.dataset.city || '';
                            document.getElementById('coState').value = el.dataset.state || '';
                            document.getElementById('checkoutPincode').value = el.dataset.pin || '';
                            checkCheckoutPincode();
                        }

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
                                <input type="radio" name="payment_method" value="{{ $methodKey }}" {{ ($methodKey === 'cod' && $p['enabled']) ? 'checked' : '' }} {{ !$p['enabled'] ? 'disabled' : '' }} onchange="togglePaymentDetails('{{ $methodKey }}')" style="margin-top: 4px;">
                                <div style="flex: 1;">
                                    <div style="font-weight: 600; color: #222; display: flex; align-items: center; flex-wrap: wrap; gap: 8px;">
                                        <span>{{ $p['name'] }}</span>
                                        @if($methodKey === 'cashfree' || $methodKey === 'razorpay')
                                            <span style="display: inline-flex; gap: 4px; align-items: center;">
                                                <span style="font-size: 0.68rem; font-weight: 700; padding: 2px 6px; border: 1px solid #D1D5DB; border-radius: 3px; color: #1E3A8A; background: #EFF6FF;">VISA</span>
                                                <span style="font-size: 0.68rem; font-weight: 700; padding: 2px 6px; border: 1px solid #D1D5DB; border-radius: 3px; color: #B91C1C; background: #FEF2F2;">MASTERCARD</span>
                                                <span style="font-size: 0.68rem; font-weight: 700; padding: 2px 6px; border: 1px solid #D1D5DB; border-radius: 3px; color: #0F766E; background: #F0FDFA;">RuPay</span>
                                                <span style="font-size: 0.68rem; font-weight: 700; padding: 2px 6px; border: 1px solid #D1D5DB; border-radius: 3px; color: #4338CA; background: #EEF2FF;">UPI</span>
                                            </span>
                                        @endif
                                        @if(!$p['enabled'])
                                            <span style="font-size: 0.72rem; color: #D97706; background-color: #FEF3C7; padding: 2px 6px; border-radius: 4px;">Setup Pending</span>
                                        @endif
                                    </div>
                                    <div style="font-size: 0.82rem; color: #666; margin-top: 2px;">{{ $p['desc'] }}</div>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <!-- Bank Details, QR / Barcode & Accepted Cards Box -->
                    <div id="bankQrDetailsBox" style="margin-top: 16px; background: #FFFDF9; border: 1px solid #DFD5C4; border-left: 4px solid #A67C37; border-radius: 6px; padding: 18px;">
                        <div style="font-family: var(--font-serif); font-size: 1.15rem; font-weight: 700; color: #1C1917; margin-bottom: 12px;">
                            Official Bank Details &amp; Scan QR / Barcode
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr auto; gap: 18px; align-items: center;">
                            <div style="font-size: 0.85rem; color: #44403C; line-height: 1.75;">
                                <div><strong>Beneficiary:</strong> {{ $bankDetails['account_name'] }}</div>
                                <div><strong>Bank Name:</strong> {{ $bankDetails['bank_name'] }}</div>
                                <div><strong>Account No.:</strong> <span style="font-family: monospace; font-weight: 700; color: #141414;">{{ $bankDetails['account_number'] }}</span></div>
                                <div><strong>IFSC Code:</strong> <span style="font-family: monospace; font-weight: 700; color: #141414;">{{ $bankDetails['ifsc'] }}</span></div>
                                <div><strong>UPI ID:</strong> <span style="font-family: monospace; font-weight: 700; color: #9C712C;">{{ $bankDetails['upi_id'] }}</span></div>
                                @if(!empty($bankDetails['instructions']))
                                    <div style="margin-top: 6px; font-size: 0.78rem; color: #78716C;">{{ $bankDetails['instructions'] }}</div>
                                @endif
                            </div>
                            <div style="text-align: center; background: #FFFFFF; border: 1px solid #EAE0CE; padding: 10px; border-radius: 6px;">
                                @if(!empty($bankDetails['qr_image']) && file_exists(public_path($bankDetails['qr_image'])))
                                    <img src="{{ asset($bankDetails['qr_image']) }}" alt="DIVINGEMS Payment QR Barcode" style="width: 120px; height: 120px; object-fit: contain; display: block; margin: 0 auto;">
                                @else
                                    @php
                                        $upiUri = 'upi://pay?pa=' . urlencode($bankDetails['upi_id']) . '&pn=' . urlencode($bankDetails['account_name']) . '&am=' . number_format($total, 2, '.', '') . '&cu=INR';
                                    @endphp
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=130x130&data={{ urlencode($upiUri) }}" alt="Scan UPI QR Barcode" style="width: 120px; height: 120px; display: block; margin: 0 auto;">
                                @endif
                                <div style="font-size: 0.7rem; font-weight: 700; color: #7D561F; margin-top: 6px; letter-spacing: 0.5px;">SCAN QR / BARCODE</div>
                            </div>
                        </div>
                        <div style="margin-top: 12px; padding-top: 10px; border-top: 1px dashed #DFD5C4; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; font-size: 0.76rem; color: #57534E;">
                            <span><strong>Accepted Cards &amp; Methods:</strong> {{ $bankDetails['accepted_cards'] }}</span>
                        </div>
                    </div>

                    <script>
                        function togglePaymentDetails(method) {
                            const box = document.getElementById('bankQrDetailsBox');
                            if (!box) return;
                            box.style.borderColor = method === 'bank_transfer' ? '#A67C37' : '#DFD5C4';
                        }
                    </script>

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
                                        <div style="font-size: 0.78rem; color: #777;">
                                            Qty: {{ $item['quantity'] }} &bull;
                                            @if(!empty($item['ratti_weight']))
                                                <strong>Weight: {{ $item['size'] }}</strong>
                                                @if(!empty($item['price_per_ratti']))
                                                    (₹{{ number_format((float) $item['price_per_ratti'], 2) }}/Ratti)
                                                @endif
                                            @else
                                                {{ $item['size'] }}
                                            @endif
                                        </div>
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
