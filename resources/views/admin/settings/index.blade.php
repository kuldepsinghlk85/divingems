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
                    <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? 'care@divingems.com' }}" class="admin-input">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Direct Concierge Phone / WhatsApp</label>
                    <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '+91 95980 69505' }}" class="admin-input">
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
                        <h4 style="font-family: 'Cormorant Garamond', serif; font-size: 1.15rem; margin-bottom: 10px; color: #A67C37;">Cards / UPI / Razorpay / Netbanking</h4>
                        <div class="admin-form-group">
                            <label class="admin-label">Payment Gateway Mode</label>
                            <select name="payment_mode" class="admin-select">
                                <option value="sandbox" {{ ($settings['payment_mode'] ?? 'sandbox') === 'sandbox' ? 'selected' : '' }}>Test / Sandbox Mode (Verified Direct Checkout)</option>
                                <option value="live" {{ ($settings['payment_mode'] ?? '') === 'live' ? 'selected' : '' }}>Live Production Gateway</option>
                            </select>
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-label">Sandbox / Live Key ID</label>
                            <input type="text" name="razorpay_key" value="{{ $settings['razorpay_key'] ?? 'rzp_test_divingems_demo_key' }}" class="admin-input">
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
