@extends('layouts.admin')

@section('title', 'Receipt & Invoice Designer — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Receipt & Invoice Designer')

@section('content')

    <div class="admin-header-row">
        <div>
            <div style="display: inline-block; background: #FAF9F6; border: 1px solid #D4AF37; color: #8A6D1C; font-size: 11px; font-weight: 600; padding: 2px 10px; border-radius: 20px; margin-bottom: 6px;">
                Customizable Receipt & Marketing Designer
            </div>
            <h1 class="admin-page-title">Receipt / Invoice Designer</h1>
            <p class="admin-page-sub">Customize invoice header, company address, branding colors, promotional product banner (offer & image), and footer notes.</p>
        </div>
        <div class="admin-header-buttons" style="display: flex; gap: 10px;">
            <form action="{{ route('admin.invoice_designer.reset') }}" method="POST" onsubmit="return confirm('Reset invoice designer to system defaults?');" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-admin-white" style="display: inline-flex; align-items: center; gap: 6px;">
                    ↺ Reset Defaults
                </button>
            </form>
            <button type="button" class="btn-admin-white" onclick="window.print()">
                ⬇ Download Sample PDF
            </button>
            <button type="button" class="btn-admin-gold" onclick="document.getElementById('invoiceDesignerForm').submit()">
                💾 Save Template
            </button>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20;">
            {{ session('success') }}
        </div>
    @endif

    <!-- 4 Tabs matching Screenshot 6 -->
    <div style="display: flex; gap: 10px; margin-bottom: 24px; flex-wrap: wrap;">
        <button type="button" class="btn-admin-white" id="tabHeaderBtn" onclick="switchInvoiceTab('header')" style="font-size: 13px; padding: 8px 18px; background: #141414; color: #D4AF37; border-color: #141414;">
            📋 Header & Address
        </button>
        <button type="button" class="btn-admin-white" id="tabPromoBtn" onclick="switchInvoiceTab('promo')" style="font-size: 13px; padding: 8px 18px;">
            🎁 Promotional Banner
        </button>
        <button type="button" class="btn-admin-white" id="tabThemeBtn" onclick="switchInvoiceTab('theme')" style="font-size: 13px; padding: 8px 18px;">
            🎨 Colors & Theme
        </button>
        <button type="button" class="btn-admin-white" id="tabFooterBtn" onclick="switchInvoiceTab('footer')" style="font-size: 13px; padding: 8px 18px;">
            📄 Footer & Terms
        </button>
    </div>

    <!-- 2 Column Editor and Live Preview matching Screenshot 6 -->
    <div style="display: grid; grid-template-columns: 1.25fr 1fr; gap: 30px;">
        <!-- Left: Template Editor Form -->
        <form action="{{ route('admin.invoice_designer.update') }}" method="POST" id="invoiceDesignerForm">
            @csrf

            <!-- Tab 1: Header & Address -->
            <div id="sectionHeaderTab" class="admin-card" style="border: 1.5px solid #EAE0CE;">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.35rem; color: #141414; margin-bottom: 6px;">
                    Company Details & Invoice Header
                </h3>
                <p style="font-size: 0.82rem; color: #78716C; margin-bottom: 18px;">Customize the organization name, address, tagline, title, and legal identifiers.</p>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 14px;">
                    <div class="admin-form-group">
                        <label class="admin-label">Company Name *</label>
                        <input type="text" name="company_name" id="invCompanyName" class="admin-input" value="{{ $settings['company_name'] }}" required oninput="updateInvoicePreview()">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Invoice Title *</label>
                        <input type="text" name="invoice_title" id="invInvoiceTitle" class="admin-input" value="{{ $settings['invoice_title'] }}" required oninput="updateInvoicePreview()">
                    </div>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Tagline / Mission</label>
                    <input type="text" name="tagline" id="invTagline" class="admin-input" value="{{ $settings['tagline'] }}" oninput="updateInvoicePreview()">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Company Address</label>
                    <input type="text" name="company_address" id="invAddress" class="admin-input" value="{{ $settings['company_address'] }}" oninput="updateInvoicePreview()">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div class="admin-form-group">
                        <label class="admin-label">GSTIN (Optional)</label>
                        <input type="text" name="gstin" id="invGstin" class="admin-input" value="{{ $settings['gstin'] }}" oninput="updateInvoicePreview()">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">CIN / Registration No. (Optional)</label>
                        <input type="text" name="cin" id="invCin" class="admin-input" value="{{ $settings['cin'] }}" oninput="updateInvoicePreview()">
                    </div>
                </div>

                <!-- Logo Settings -->
                <div style="border-top: 1px solid #FAF7F2; padding-top: 16px; margin-top: 10px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <div>
                            <strong style="font-size: 0.92rem; color: #141414;">Company Logo (Side Placement)</strong>
                            <p style="font-size: 0.78rem; color: #78716C; margin: 2px 0 0 0;">Toggle brand logo in invoice header.</p>
                        </div>
                        <label style="cursor: pointer;">
                            <input type="checkbox" name="show_logo" value="1" {{ $settings['show_logo'] ? 'checked' : '' }} onchange="updateInvoicePreview()">
                            <span style="font-size: 0.88rem; font-weight: 500; margin-left: 6px;">Enable Logo</span>
                        </label>
                    </div>

                    <input type="hidden" name="logo_url" id="invLogoUrl" value="{{ $settings['logo_url'] }}">

                    <div style="display: flex; gap: 10px; margin-bottom: 14px;">
                        <button type="button" class="btn-admin-gold" style="font-size: 12px; padding: 6px 12px;" onclick="openMediaPicker('#invLogoUrl', '#invLogoPreviewImg')">
                            🖼 Select from Media Library
                        </button>
                        <button type="button" class="btn-admin-white" style="font-size: 12px; padding: 6px 12px;" onclick="document.getElementById('invLogoUrl').value='images/logo.png'; updateInvoicePreview();">
                            Default Brand Logo
                        </button>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Logo Position / Side Placement</label>
                        <div style="display: flex; gap: 10px;">
                            <label style="display: flex; align-items: center; gap: 6px; font-size: 0.88rem; cursor: pointer; background: #FAF9F6; border: 1px solid #EAE0CE; padding: 6px 14px; border-radius: 4px;">
                                <input type="radio" name="logo_position" value="left" {{ $settings['logo_position'] === 'left' ? 'checked' : '' }} onchange="updateInvoicePreview()">
                                <span>Left Side</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 6px; font-size: 0.88rem; cursor: pointer; background: #FAF9F6; border: 1px solid #EAE0CE; padding: 6px 14px; border-radius: 4px;">
                                <input type="radio" name="logo_position" value="right" {{ $settings['logo_position'] === 'right' ? 'checked' : '' }} onchange="updateInvoicePreview()">
                                <span>Right Side</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Promotional Banner -->
            <div id="sectionPromoTab" class="admin-card" style="display: none; border: 1.5px solid #EAE0CE;">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.35rem; color: #141414; margin-bottom: 6px;">
                    Invoice Promotional Banner & Offer
                </h3>
                <p style="font-size: 0.82rem; color: #78716C; margin-bottom: 18px;">Include repeat-purchase coupon codes, care instructions, or marketing highlights.</p>

                <div class="admin-form-group">
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; cursor: pointer;">
                        <input type="checkbox" name="promo_banner_enabled" value="1" {{ $settings['promo_banner_enabled'] ? 'checked' : '' }} onchange="updateInvoicePreview()">
                        <span>Show Promotional Offer Banner on Invoices</span>
                    </label>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Offer Title *</label>
                    <input type="text" name="promo_title" id="invPromoTitle" class="admin-input" value="{{ $settings['promo_title'] }}" oninput="updateInvoicePreview()">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Offer Text / Description *</label>
                    <textarea name="promo_text" id="invPromoText" class="admin-textarea" rows="3" oninput="updateInvoicePreview()">{{ $settings['promo_text'] }}</textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="admin-form-group">
                        <label class="admin-label">Coupon Code Highlight</label>
                        <input type="text" name="promo_code" id="invPromoCode" class="admin-input" value="{{ $settings['promo_code'] }}" oninput="updateInvoicePreview()">
                    </div>

                    <div class="admin-form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <label class="admin-label" style="margin: 0;">Featured Thumbnail</label>
                            <button type="button" class="btn-admin-gold" style="font-size: 11px; padding: 2px 8px;" onclick="openMediaPicker('#invPromoImage', '#invPromoImgPreview')">
                                Gallery
                            </button>
                        </div>
                        <input type="text" name="promo_image" id="invPromoImage" class="admin-input" value="{{ $settings['promo_image'] }}" oninput="updateInvoicePreview()">
                    </div>
                </div>
            </div>

            <!-- Tab 3: Colors & Theme -->
            <div id="sectionThemeTab" class="admin-card" style="display: none; border: 1.5px solid #EAE0CE;">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.35rem; color: #141414; margin-bottom: 6px;">
                    Invoice Theme & Accent Colors
                </h3>
                <div class="admin-form-group" style="max-width: 250px;">
                    <label class="admin-label">Header Accent Color</label>
                    <input type="color" name="accent_color" id="invAccentColor" class="admin-input" value="{{ $settings['accent_color'] }}" style="height: 44px; padding: 4px;" onchange="updateInvoicePreview()">
                </div>
            </div>

            <!-- Tab 4: Footer & Terms -->
            <div id="sectionFooterTab" class="admin-card" style="display: none; border: 1.5px solid #EAE0CE;">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.35rem; color: #141414; margin-bottom: 6px;">
                    Footer Terms & Legal Disclaimer
                </h3>
                <div class="admin-form-group">
                    <label class="admin-label">Invoice Footer Terms & Support Notice</label>
                    <textarea name="footer_terms" id="invFooterTerms" class="admin-textarea" rows="4" oninput="updateInvoicePreview()">{{ $settings['footer_terms'] }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 12px; font-size: 0.95rem;">
                💾 Save Invoice Template
            </button>
        </form>

        <!-- Right: Live Receipt Preview (Screenshot 6) -->
        <div>
            <div class="admin-card" style="border: 1.5px solid #EAE0CE; background: #fff; padding: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; border-bottom: 1px solid #FAF7F2; padding-bottom: 8px;">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin: 0; color: #141414;">Live Receipt Preview</h3>
                    <a href="{{ route('admin.orders.index') }}" target="_blank" style="font-size: 11px; color: #8A6D1C; font-weight: 600; text-decoration: none;">
                        Open in New Window ↗
                    </a>
                </div>

                <!-- Rendered Invoice Box -->
                <div id="invoicePreviewBox" style="border: 1px solid #D4D4D8; border-radius: 6px; padding: 20px; background: #fff; font-size: 12px; line-height: 1.5;">
                    <!-- Invoice Header -->
                    <div id="prevHeaderRow" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; border-bottom: 2px solid #141414; padding-bottom: 14px;">
                        <div>
                            <div id="prevCompanyName" style="font-size: 1.4rem; font-weight: 700; color: #141414; font-family: 'Cormorant Garamond', serif;">
                                {{ $settings['company_name'] }}
                            </div>
                            <div id="prevTagline" style="font-size: 10px; color: #78716C; margin-top: 2px;">
                                {{ $settings['tagline'] }}
                            </div>
                            <div id="prevAddress" style="font-size: 10px; color: #57534E; margin-top: 4px;">
                                {{ $settings['company_address'] }}
                            </div>
                            <div style="font-size: 10px; color: #78716C; margin-top: 2px;">
                                <span id="prevGstin">GSTIN: {{ $settings['gstin'] }}</span> · <span id="prevCin">CIN: {{ $settings['cin'] }}</span>
                            </div>
                        </div>

                        <div style="text-align: right;">
                            <div id="prevInvoiceTitle" style="display: inline-block; background: #141414; color: #fff; padding: 4px 10px; font-weight: 700; font-size: 11px; letter-spacing: 0.05em; border-radius: 2px;">
                                {{ $settings['invoice_title'] }}
                            </div>
                            <div style="font-size: 10px; color: #78716C; margin-top: 4px;">Original for Recipient</div>
                        </div>
                    </div>

                    <!-- Billed to & Order Meta -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 16px; font-size: 11px;">
                        <div>
                            <strong style="color: #78716C; text-transform: uppercase; font-size: 9px;">BILLED TO:</strong>
                            <div style="font-weight: 700; color: #141414; font-size: 12px; margin-top: 2px;">Rajesh Kumar</div>
                            <div style="color: #57534E;">📞 +91 98765 43210</div>
                            <div style="color: #57534E;">Sector 15, Rohini, New Delhi - 110085</div>
                        </div>

                        <div style="text-align: right;">
                            <strong style="color: #78716C; text-transform: uppercase; font-size: 9px;">ORDER DETAILS:</strong>
                            <div style="color: #141414;"><strong>Order ID:</strong> DG-SAMPLE-849</div>
                            <div style="color: #57534E;"><strong>Date:</strong> {{ date('d/m/Y') }}</div>
                            <div style="color: #57534E;"><strong>Payment:</strong> Cash on Delivery</div>
                            <div style="color: #57534E;"><strong>Status:</strong> Confirmed</div>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <table style="width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 11px;">
                        <thead>
                            <tr style="background: #FAF7F2; border-top: 1px solid #EAE0CE; border-bottom: 1px solid #EAE0CE;">
                                <th style="text-align: left; padding: 6px 8px; color: #78716C;">#</th>
                                <th style="text-align: left; padding: 6px 8px; color: #78716C;">Item Description</th>
                                <th style="text-align: center; padding: 6px 8px; color: #78716C;">Qty</th>
                                <th style="text-align: right; padding: 6px 8px; color: #78716C;">Rate</th>
                                <th style="text-align: right; padding: 6px 8px; color: #78716C;">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="border-bottom: 1px solid #F5EFEB;">
                                <td style="padding: 6px 8px;">1</td>
                                <td style="padding: 6px 8px; font-weight: 600;">5 Mukhi Nepali Rudraksha Mala</td>
                                <td style="text-align: center; padding: 6px 8px;">1</td>
                                <td style="text-align: right; padding: 6px 8px;">₹1,850</td>
                                <td style="text-align: right; padding: 6px 8px;">₹1,850</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #F5EFEB;">
                                <td style="padding: 6px 8px;">2</td>
                                <td style="padding: 6px 8px; font-weight: 600;">Natural Sphatik Crystal Bracelet</td>
                                <td style="text-align: center; padding: 6px 8px;">1</td>
                                <td style="text-align: right; padding: 6px 8px;">₹799</td>
                                <td style="text-align: right; padding: 6px 8px;">₹799</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Totals -->
                    <div style="display: flex; justify-content: flex-end; margin-bottom: 14px;">
                        <div style="width: 200px; font-size: 11px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 3px;">
                                <span style="color: #78716C;">Subtotal:</span>
                                <span>₹2,649.00</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 3px;">
                                <span style="color: #78716C;">Insured Delivery:</span>
                                <span style="color: #16A34A; font-weight: 600;">FREE</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                                <span style="color: #78716C;">Discount (DIVI10):</span>
                                <span style="color: #DC2626;">-₹60.00</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; border-top: 1.5px solid #141414; padding-top: 6px; font-weight: 700; font-size: 13px;">
                                <span>Total Amount:</span>
                                <span>₹2,589.00</span>
                            </div>
                        </div>
                    </div>

                    <!-- Promotional Banner inside Invoice (Screenshot 6) -->
                    <div id="prevPromoBox" style="background: #FFFBF0; border: 1px solid #FDE68A; border-radius: 4px; padding: 12px; margin-bottom: 14px; display: flex; align-items: center; gap: 12px;">
                        <img id="invPromoImgPreview" src="{{ asset('images/products/scorpio-bracelet.png') }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #EAE0CE;">
                        <div style="flex: 1;">
                            <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 2px;">
                                <span style="background: #B45309; color: #fff; font-size: 9px; font-weight: 700; padding: 1px 5px; border-radius: 2px;">SPECIAL OFFER</span>
                                <strong id="prevPromoTitle" style="font-size: 11px; color: #92400E;">{{ $settings['promo_title'] }}</strong>
                            </div>
                            <p id="prevPromoText" style="font-size: 10px; color: #78350F; margin: 0; line-height: 1.3;">
                                {{ $settings['promo_text'] }}
                            </p>
                            <div style="margin-top: 4px;">
                                <span style="font-size: 9px; color: #78716C;">Use Coupon:</span>
                                <code id="prevPromoCode" style="background: #FEF3C7; color: #92400E; font-weight: 700; font-size: 10px; padding: 1px 4px; border-radius: 2px;">{{ $settings['promo_code'] }}</code>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Terms -->
                    <div id="prevFooterTerms" style="border-top: 1px solid #EAE0CE; padding-top: 10px; font-size: 9px; color: #78716C; text-align: center; line-height: 1.4;">
                        {{ $settings['footer_terms'] }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchInvoiceTab(tab) {
            ['header', 'promo', 'theme', 'footer'].forEach(t => {
                const el = document.getElementById('section' + t.charAt(0).toUpperCase() + t.slice(1) + 'Tab');
                const btn = document.getElementById('tab' + t.charAt(0).toUpperCase() + t.slice(1) + 'Btn');
                if (t === tab) {
                    if (el) el.style.display = 'block';
                    if (btn) {
                        btn.style.background = '#141414';
                        btn.style.color = '#D4AF37';
                        btn.style.borderColor = '#141414';
                    }
                } else {
                    if (el) el.style.display = 'none';
                    if (btn) {
                        btn.style.background = '#fff';
                        btn.style.color = '#141414';
                        btn.style.borderColor = '#EAE0CE';
                    }
                }
            });
        }

        function updateInvoicePreview() {
            document.getElementById('prevCompanyName').textContent = document.getElementById('invCompanyName').value;
            document.getElementById('prevInvoiceTitle').textContent = document.getElementById('invInvoiceTitle').value;
            document.getElementById('prevTagline').textContent = document.getElementById('invTagline').value;
            document.getElementById('prevAddress').textContent = document.getElementById('invAddress').value;
            document.getElementById('prevGstin').textContent = 'GSTIN: ' + document.getElementById('invGstin').value;
            document.getElementById('prevCin').textContent = 'CIN: ' + document.getElementById('invCin').value;
            
            document.getElementById('prevPromoTitle').textContent = document.getElementById('invPromoTitle').value;
            document.getElementById('prevPromoText').textContent = document.getElementById('invPromoText').value;
            document.getElementById('prevPromoCode').textContent = document.getElementById('invPromoCode').value;
            document.getElementById('prevFooterTerms').textContent = document.getElementById('invFooterTerms').value;

            const accent = document.getElementById('invAccentColor').value;
            document.getElementById('prevHeaderRow').style.borderBottomColor = accent;
            document.getElementById('prevInvoiceTitle').style.backgroundColor = accent;
        }

        document.addEventListener('DOMContentLoaded', updateInvoicePreview);
    </script>

@endsection
