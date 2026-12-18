@extends('layouts.admin')

@section('title', 'Process Enquiry ' . $enquiry->enquiry_number . ' — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Enquiry Processing')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Enquiry {{ $enquiry->enquiry_number }}</h1>
            <p class="admin-page-sub">Received {{ $enquiry->created_at->format('d M Y, h:i A') }} &bull; {{ $enquiry->product_name }}</p>
        </div>
        <div class="admin-header-buttons" style="display: flex; gap: 10px;">
            <a href="{{ route('admin.enquiries.index') }}" class="btn-admin-white">← Back to Enquiries</a>
            <form action="{{ route('admin.enquiries.destroy', $enquiry->id) }}" method="POST" onsubmit="return confirm('Delete this enquiry permanently?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-admin-white" style="color: #B91C1C; border-color: #FECACA;">Delete</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Processing Pipeline Stepper -->
    @php
        $stages = ['new' => '1. New Enquiry', 'in_progress' => '2. Under Review', 'quoted' => '3. Quote Sent', 'closed' => '4. Closed / Ordered'];
        $stageKeys = array_keys($stages);
        $currentIdx = array_search($enquiry->status, $stageKeys);
        if ($currentIdx === false) $currentIdx = 0;
    @endphp
    <div class="admin-card" style="padding: 16px 20px; margin-bottom: 24px;">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px;">
            @foreach($stages as $sKey => $sLabel)
                @php $idx = array_search($sKey, $stageKeys); $done = $idx <= $currentIdx; @endphp
                <div style="padding: 10px 14px; border-radius: 6px; text-align: center; font-size: 0.84rem; font-weight: 700; border: 1.5px solid {{ $done ? '#D4AF37' : '#E8E5DF' }}; background: {{ $sKey === $enquiry->status ? '#141414' : ($done ? '#FFFDF5' : '#FAFAFA') }}; color: {{ $sKey === $enquiry->status ? '#D4AF37' : ($done ? '#8A6D1C' : '#9CA3AF') }};">
                    {{ $sLabel }}
                </div>
            @endforeach
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1.6fr 1fr; gap: 28px; align-items: start;">
        <!-- Left Column: Requested Piece, Client Info & Processing Timeline -->
        <div>
            <div class="admin-card">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px;">Requested Piece</h3>

                <div style="display: flex; gap: 16px; align-items: center; margin-bottom: 20px; justify-content: space-between; flex-wrap: wrap;">
                    <div style="display: flex; gap: 16px; align-items: center;">
                        @if($enquiry->product)
                            <img src="{{ $enquiry->product->main_image_url }}" alt="{{ $enquiry->product_name }}" style="width: 72px; height: 72px; object-fit: cover; border-radius: 4px; border: 1px solid #EAE0CE;">
                        @endif
                        <div>
                            <h4 style="font-size: 1.15rem; font-weight: 600; margin: 0 0 4px;">{{ $enquiry->product_name }}</h4>
                            <div style="font-size: 0.84rem; color: #78716C;">
                                Size: <strong>{{ $enquiry->size ?: 'Standard' }}</strong> &bull; Quantity: <strong>{{ $enquiry->quantity }}</strong>
                            </div>
                        </div>
                    </div>
                    @if($enquiry->product)
                        <a href="{{ route('products.show', $enquiry->product->slug) }}" target="_blank" class="btn-admin-white" style="font-size: 12px; padding: 6px 12px;">
                            View Product ↗
                        </a>
                    @endif
                </div>

                <div style="background-color: #FAF6EF; border: 1px solid var(--admin-border-card); padding: 16px 18px; border-radius: 4px;">
                    <div style="font-weight: 700; font-size: 0.82rem; color: #9C8255; margin-bottom: 6px; text-transform: uppercase;">Client Message</div>
                    <p style="font-size: 0.95rem; color: #38332C; line-height: 1.6; margin: 0; white-space: pre-line;">{{ $enquiry->message ?: 'Customer requested pricing and availability details.' }}</p>
                </div>
            </div>

            <div class="admin-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin: 0;">Client Contact &amp; Quick Reply</h3>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        @php
                            $waDigits = preg_replace('/[^0-9]/', '', (string) $enquiry->phone);
                            if (strlen($waDigits) === 10) $waDigits = '91' . $waDigits;
                            $quotePart = !empty($meta['quoted_price']) ? ('Quoted Price: ₹' . number_format((float) $meta['quoted_price'], 0) . '. ') : '';
                            $waMsg = rawurlencode("Namaste {$enquiry->name}, thank you for your DIVINGEMS enquiry ({$enquiry->enquiry_number}) for {$enquiry->product_name}. {$quotePart}Please let us know if you would like to proceed.");
                            $mailSubject = rawurlencode("DIVINGEMS Quotation for {$enquiry->product_name} ({$enquiry->enquiry_number})");
                            $mailBody = rawurlencode("Namaste {$enquiry->name},\n\nThank you for your enquiry ({$enquiry->enquiry_number}) for {$enquiry->product_name}.\n{$quotePart}\nEstimated Delivery: " . ($meta['delivery_estimate'] ?? '5-7 business days') . ".\n\nWarm regards,\nDIVINGEMS Concierge");
                        @endphp
                        @if($waDigits)
                            <a href="https://wa.me/{{ $waDigits }}?text={{ $waMsg }}" target="_blank" class="btn-alert-whatsapp" style="font-size: 12px; padding: 6px 12px; text-decoration: none;">
                                💬 Reply on WhatsApp
                            </a>
                        @endif
                        <a href="mailto:{{ $enquiry->email }}?subject={{ $mailSubject }}&body={{ $mailBody }}" class="btn-admin-white" style="font-size: 12px; padding: 6px 12px;">
                            ✉ Send Email Quote
                        </a>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; font-size: 0.9rem;">
                    <div>
                        <div style="color: #78716C;">Name:</div>
                        <strong>{{ $enquiry->name }}</strong>
                    </div>
                    <div>
                        <div style="color: #78716C;">Email:</div>
                        <a href="mailto:{{ $enquiry->email }}" style="color: #9C712C; font-weight: 600;">{{ $enquiry->email }}</a>
                    </div>
                    <div>
                        <div style="color: #78716C;">Phone / WhatsApp:</div>
                        <div>{{ $enquiry->phone ?: 'Not provided' }}</div>
                    </div>
                    <div>
                        <div style="color: #78716C;">Client IP:</div>
                        <div style="font-family: monospace; font-size: 0.8rem;">{{ $enquiry->ip_address ?: '127.0.0.1' }}</div>
                    </div>
                </div>
            </div>

            @if(!empty($meta['converted_order_id']))
                <div class="admin-card" style="background: #F0FDF4; border: 1px solid #BBF7D0;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <strong style="color: #166534;">✓ Converted to Order {{ $meta['converted_order_number'] ?? '' }}</strong>
                            <div style="font-size: 0.82rem; color: #15803D;">This enquiry has been converted into a live store order.</div>
                        </div>
                        <a href="{{ route('admin.orders.show', $meta['converted_order_id']) }}" class="btn-admin-gold" style="padding: 8px 14px;">
                            Open Order →
                        </a>
                    </div>
                </div>
            @endif

            <!-- Processing Timeline -->
            <div class="admin-card">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.35rem; margin-bottom: 14px;">Processing History</h3>
                @if(empty($meta['history']))
                    <div style="font-size: 0.86rem; color: #78716C;">No processing updates recorded yet. Update status or quotation on the right to log activity.</div>
                @else
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        @foreach($meta['history'] as $h)
                            <div style="border-left: 3px solid #D4AF37; padding: 6px 12px; background: #FFFDF9; font-size: 0.84rem;">
                                <div style="font-weight: 600; color: #141414;">{{ $h['text'] ?? '' }}</div>
                                <div style="font-size: 0.74rem; color: #78716C; margin-top: 2px;">{{ $h['by'] ?? 'Admin' }} &bull; {{ $h['at'] ?? '' }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Column: Quotation, Status Update & Convert to Order -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div class="admin-card" style="margin-bottom: 0;">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.35rem; margin-bottom: 16px;">Process &amp; Quote Enquiry</h3>

                <form action="{{ route('admin.enquiries.update', $enquiry->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="admin-form-group">
                        <label class="admin-label">Processing Status</label>
                        <select name="status" class="admin-select">
                            <option value="new" {{ $enquiry->status === 'new' ? 'selected' : '' }}>New</option>
                            <option value="in_progress" {{ $enquiry->status === 'in_progress' ? 'selected' : '' }}>In Progress (Reviewing)</option>
                            <option value="quoted" {{ $enquiry->status === 'quoted' ? 'selected' : '' }}>Quoted (Price Sent)</option>
                            <option value="closed" {{ $enquiry->status === 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Quoted Price per Unit (₹)</label>
                        <input type="number" name="quoted_price" step="1" min="0" value="{{ $meta['quoted_price'] ?? '' }}" placeholder="e.g. 4500" class="admin-input">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Delivery Estimate</label>
                        <input type="text" name="delivery_estimate" value="{{ $meta['delivery_estimate'] ?? '5-7 business days' }}" class="admin-input">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Follow-up Reminder Date</label>
                        <input type="date" name="follow_up_date" value="{{ $meta['follow_up_date'] ?? '' }}" class="admin-input">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Internal Admin Notes</label>
                        <textarea name="admin_notes" class="admin-textarea" rows="4" placeholder="Quotation details, stone availability, certificate number, client preferences...">{{ $enquiry->admin_notes }}</textarea>
                    </div>

                    <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 10px;">
                        Save Processing Update
                    </button>
                </form>
            </div>

            @if(empty($meta['converted_order_id']))
                <div class="admin-card" style="border: 1.5px solid #D4AF37; background: #FFFDF9; margin-bottom: 0;">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 10px;">Convert Enquiry to Order</h3>
                    <p style="font-size: 0.8rem; color: #57534E; margin-bottom: 14px;">
                        Once the client agrees to the quotation, convert this enquiry directly into a live order.
                    </p>
                    <form action="{{ route('admin.enquiries.convert', $enquiry->id) }}" method="POST">
                        @csrf
                        <div class="admin-form-group">
                            <label class="admin-label">Agreed Unit Price (₹) *</label>
                            <input type="number" name="order_price" step="1" min="1" value="{{ $meta['quoted_price'] ?? ($enquiry->product->effective_price ?? '') }}" required class="admin-input" placeholder="Enter final agreed price">
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-label">Delivery Address (Optional)</label>
                            <input type="text" name="shipping_address" class="admin-input" placeholder="Client shipping address">
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                            <div class="admin-form-group">
                                <label class="admin-label">City</label>
                                <input type="text" name="city" value="Lucknow" class="admin-input">
                            </div>
                            <div class="admin-form-group">
                                <label class="admin-label">PIN Code</label>
                                <input type="text" name="postal_code" value="226016" class="admin-input">
                            </div>
                        </div>
                        <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 10px; background: #141414; color: #D4AF37;">
                            ✦ Convert to Live Order →
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

@endsection
