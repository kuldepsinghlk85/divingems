@extends('layouts.admin')

@section('title', 'Store Settings — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Settings')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Store & Business Settings</h1>
            <p class="admin-page-sub">Configure store contact information, currency, tax rates, shipping policies, and sandbox payment gateways.</p>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <!-- General & Brand -->
            <div class="admin-card">
                <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px; border-bottom: 1px solid #E8E5DF; padding-bottom: 10px;">Brand & Contact Info</h2>

                <div class="admin-form-group">
                    <label class="admin-label">Store Legal Name</label>
                    <input type="text" name="store_name" value="{{ $settings['store_name'] ?? 'DIVINGEMS Luxury Jewels' }}" class="admin-input">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Brand Tagline</label>
                    <input type="text" name="store_tagline" value="{{ $settings['store_tagline'] ?? 'GEMS · JEWELS · DIVINE' }}" class="admin-input">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Official Concierge Email</label>
                    <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? 'divingems@gmail.com' }}" class="admin-input">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Direct Concierge Phone / WhatsApp</label>
                    <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '+91 9194269505' }}" class="admin-input">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Registered Atelier Address</label>
                    <textarea name="store_address" class="admin-textarea" rows="3">{{ $settings['store_address'] ?? '14/1138, Indira Nagar, Lucknow, Uttar Pradesh - 226016, India' }}</textarea>
                </div>
            </div>

            <!-- Currency, Shipping & Tax -->
            <div class="admin-card">
                <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px; border-bottom: 1px solid #E8E5DF; padding-bottom: 10px;">Orders, Shipping & Invoicing</h2>

                <div class="admin-form-group">
                    <label class="admin-label">Default Currency Symbol</label>
                    <input type="text" name="currency_symbol" value="{{ $settings['currency_symbol'] ?? '₹' }}" class="admin-input">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Standard Delivery Shipping Charge (₹)</label>
                    <input type="number" name="shipping_flat_rate" value="{{ $settings['shipping_flat_rate'] ?? '250' }}" class="admin-input" step="1">
                    <small style="font-size: 0.78rem; color: #7A7670;">Applied at checkout when cart total is below the complimentary threshold.</small>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Complimentary Shipping Threshold (₹)</label>
                    <input type="number" name="free_shipping_threshold" value="{{ $settings['free_shipping_threshold'] ?? '5000' }}" class="admin-input" step="1">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">GST / VAT Identification Number</label>
                    <input type="text" name="tax_id" value="{{ $settings['tax_id'] ?? 'GSTIN08AAAAA0000A1Z5' }}" class="admin-input">
                    <small style="font-size: 0.78rem; color: #7A7670;">Printed automatically on customer tax invoices and order receipts.</small>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Estimated Dispatch Days</label>
                    <input type="text" name="dispatch_time" value="{{ $settings['dispatch_time'] ?? '5-7 business days (Insured Transit)' }}" class="admin-input">
                </div>
            </div>

            <!-- Payment & Security -->
            <div class="admin-card" style="grid-column: span 2;">
                <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px; border-bottom: 1px solid #E8E5DF; padding-bottom: 10px;">Payment Gateways, Bank Details, Barcode (QR) &amp; Cards</h2>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                    <div>
                        @php
                            $cfEnabled = !empty($settings['cashfree_enabled']) && $settings['cashfree_enabled'] == '1';
                            $cfConfigured = $cfEnabled && !empty($settings['cashfree_app_id']) && !empty($settings['cashfree_secret_key']);
                        @endphp
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <h4 style="font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; margin: 0; color: #A67C37;">Cashfree Payment Gateway (Cards / UPI / NetBanking)</h4>
                            <span style="font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 12px; background: {{ $cfConfigured ? '#DCFCE7' : '#FEF3C7' }}; color: {{ $cfConfigured ? '#166534' : '#92400E' }};">
                                {{ $cfConfigured ? '✓ Cashfree Active' : '○ Setup Pending' }}
                            </span>
                        </div>

                        <div style="background: #FFFDF9; border: 1px solid #EAE0CE; border-radius: 6px; padding: 14px; margin-bottom: 14px;">
                            <label style="display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 0.9rem; color: #141414; cursor: pointer; margin-bottom: 12px;">
                                <input type="checkbox" name="cashfree_enabled" value="1" {{ $cfEnabled ? 'checked' : '' }}>
                                <span>Enable Cashfree Online Checkout</span>
                            </label>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                                <div class="admin-form-group">
                                    <label class="admin-label">Environment Mode</label>
                                    <select name="cashfree_env" class="admin-select">
                                        <option value="sandbox" {{ ($settings['cashfree_env'] ?? 'sandbox') === 'sandbox' ? 'selected' : '' }}>Sandbox (Test Mode)</option>
                                        <option value="production" {{ ($settings['cashfree_env'] ?? '') === 'production' ? 'selected' : '' }}>Production (Live Mode)</option>
                                    </select>
                                </div>
                                <div class="admin-form-group">
                                    <label class="admin-label">API Version</label>
                                    <input type="text" name="cashfree_api_version" value="{{ $settings['cashfree_api_version'] ?? '2023-08-01' }}" class="admin-input">
                                </div>
                            </div>

                            <div class="admin-form-group">
                                <label class="admin-label">Cashfree App ID / Client ID *</label>
                                <input type="text" name="cashfree_app_id" value="{{ $settings['cashfree_app_id'] ?? '' }}" placeholder="e.g. TEST1234567890abcdef" class="admin-input">
                            </div>

                            <div class="admin-form-group">
                                <label class="admin-label">Cashfree Secret Key *</label>
                                <input type="password" name="cashfree_secret_key" value="" placeholder="{{ !empty($settings['cashfree_secret_key']) ? '•••••••••••••••• (Saved — leave blank to keep)' : 'Enter Cashfree Secret Key' }}" class="admin-input" autocomplete="new-password">
                            </div>

                            <div class="admin-form-group">
                                <label class="admin-label">Webhook Secret (Optional)</label>
                                <input type="password" name="cashfree_webhook_secret" value="" placeholder="{{ !empty($settings['cashfree_webhook_secret']) ? '•••••••••••••••• (Saved)' : 'Optional webhook signing secret' }}" class="admin-input" autocomplete="new-password">
                            </div>

                            <div style="font-size: 0.78rem; color: #57534E; background: #FAF7F2; border: 1px dashed #D4AF37; padding: 10px; border-radius: 4px; margin-bottom: 10px; line-height: 1.55;">
                                <div><strong>Return URL:</strong> <code>{{ route('payment.cashfree.return') }}</code></div>
                                <div><strong>Webhook URL:</strong> <code>{{ route('webhooks.cashfree') }}</code></div>
                            </div>

                            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                <button type="button" onclick="testCashfreeConnection()" class="btn-admin-white" style="font-size: 12px; padding: 7px 14px;">
                                    ⚡ Test Cashfree Connection
                                </button>
                                <span id="cashfreeTestResult" style="font-size: 0.82rem; font-weight: 600;"></span>
                            </div>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-label">Accepted Cards &amp; Methods</label>
                            <input type="text" name="accepted_cards" value="{{ $settings['accepted_cards'] ?? 'Visa, Mastercard, RuPay, Maestro, Amex, UPI' }}" class="admin-input">
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-label">Official UPI ID (for QR / Barcode)</label>
                            <input type="text" name="upi_id" value="{{ $settings['upi_id'] ?? 'divingems@hdfcbank' }}" class="admin-input" placeholder="e.g. divingems@okhdfcbank">
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-label">Upload Payment QR / Barcode Image</label>
                            <input type="file" name="payment_qr_image" accept="image/*" class="admin-input">
                            @if(!empty($settings['payment_qr_image']) && file_exists(public_path($settings['payment_qr_image'])))
                                <div style="margin-top: 8px;">
                                    <img src="{{ asset($settings['payment_qr_image']) }}" alt="Payment QR" style="max-width: 120px; border: 1px solid #E8E5DF; border-radius: 4px; padding: 4px;">
                                </div>
                            @endif
                        </div>
                    </div>

                    <script>
                        async function testCashfreeConnection() {
                            const out = document.getElementById('cashfreeTestResult');
                            out.style.color = '#92400E';
                            out.textContent = 'Testing Cashfree API...';
                            try {
                                const r = await fetch("{{ route('admin.settings.cashfree.test') }}", {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    }
                                });
                                const data = await r.json();
                                out.style.color = (r.ok && data.success) ? '#166534' : '#B91C1C';
                                out.textContent = (r.ok && data.success ? '✓ ' : '✕ ') + (data.message || 'Check credentials.');
                            } catch (e) {
                                out.style.color = '#B91C1C';
                                out.textContent = '✕ Request failed.';
                            }
                        }
                    </script>

                    <div>
                        <h4 style="font-family: 'Cormorant Garamond', serif; font-size: 1.15rem; margin-bottom: 10px; color: #A67C37;">Bank Account Details (NEFT / IMPS / RTGS)</h4>
                        <div class="admin-form-group">
                            <label class="admin-label">Account Holder / Beneficiary Name</label>
                            <input type="text" name="bank_account_name" value="{{ $settings['bank_account_name'] ?? 'DIVINGEMS HAUTE JEWELS' }}" class="admin-input">
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-label">Bank Name</label>
                            <input type="text" name="bank_name" value="{{ $settings['bank_name'] ?? 'HDFC Bank' }}" class="admin-input">
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-label">Account Number</label>
                            <input type="text" name="bank_account_number" value="{{ $settings['bank_account_number'] ?? '50200012345678' }}" class="admin-input">
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-label">IFSC Code</label>
                            <input type="text" name="bank_ifsc" value="{{ $settings['bank_ifsc'] ?? 'HDFC0001234' }}" class="admin-input">
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-label">Branch / Additional Bank Instructions</label>
                            <textarea name="bank_wire_instructions" class="admin-textarea" rows="2">{{ $settings['bank_wire_instructions'] ?? 'Indira Nagar Branch, Lucknow. Please share payment screenshot with your Order Number on WhatsApp/Email.' }}</textarea>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 24px; text-align: right;">
                    <button type="submit" class="btn-admin-gold" style="padding: 12px 28px;">
                        Save All Store Settings
                    </button>
                </div>
            </div>
        </div>
    </form>

@endsection
