<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tax Invoice — {{ $order->order_number }} — DIVINGEMS</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        body {
            background-color: #FFFFFF;
            color: #1F1D1A;
            padding: 40px;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .invoice-box {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #E8E1D5;
            padding: 40px;
            border-radius: 4px;
        }
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #C2A573;
            padding-bottom: 24px;
            margin-bottom: 30px;
        }
        .invoice-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            color: #1F1D1A;
        }
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }
        .invoice-table th {
            background-color: #FAF6EF;
            border-bottom: 1px solid #DFD5C4;
            padding: 10px 14px;
            text-align: left;
            font-size: 0.8rem;
            text-transform: uppercase;
        }
        .invoice-table td {
            padding: 12px 14px;
            border-bottom: 1px solid #F0EAE1;
            font-size: 0.88rem;
        }
    </style>
</head>
<body>

    <div class="invoice-box">
        <div class="invoice-header">
            <div>
                <div style="font-family: 'Cinzel', serif; font-size: 1.6rem; color: #B6893B; font-weight: 700; letter-spacing: 0.08em;">
                    DIVINGEMS.com
                </div>
                <div style="font-size: 0.75rem; letter-spacing: 0.2em; color: #78716C; text-transform: uppercase;">GEMS · JEWELS · DIVINE</div>
                <div style="font-size: 0.82rem; color: #666; margin-top: 10px; line-height: 1.5;">
                    {{ \App\Models\StoreSetting::get('store_address', '14/1138, Indira Nagar, Lucknow, Uttar Pradesh - 226016') }}<br>
                    {{ \App\Models\StoreSetting::get('contact_phone', '+91 9194269505') }} &bull; {{ \App\Models\StoreSetting::get('contact_email', 'divingems@gmail.com') }}
                </div>
            </div>

            <div style="text-align: right;">
                @php
                    $docMode = request('doc', 'invoice');
                    $docTitle = match ($docMode) {
                        'shipping-label' => 'SHIPPING LABEL',
                        'manifest' => 'PICKUP MANIFEST',
                        default => 'TAX INVOICE',
                    };
                @endphp
                <h1 class="invoice-title">{{ $docTitle }}</h1>
                <div style="font-size: 0.95rem; font-weight: 600; color: #7D561F; margin-top: 4px;">{{ $order->order_number }}</div>
                <div style="font-size: 0.82rem; color: #777; margin-top: 4px;">Date: {{ $order->created_at->format('d M Y') }}</div>
                <div style="font-size: 0.82rem; color: #777;">Tracking / AWB: <strong>{{ $order->awb_code ?: ($order->tracking_reference ?: 'Assigned') }}</strong></div>
                @if($order->courier_name)
                    <div style="font-size: 0.82rem; color: #193A60;">Courier: <strong>{{ $order->courier_name }}</strong></div>
                @endif
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 20px;">
            <div>
                <strong style="font-size: 0.85rem; text-transform: uppercase; color: #9C8255;">Billed & Shipped To:</strong>
                <div style="font-size: 0.95rem; font-weight: 600; margin-top: 4px;">{{ $order->customer_name }}</div>
                <div style="font-size: 0.85rem; color: #555; line-height: 1.5; margin-top: 4px;">
                    {{ $order->shipping_address }}<br>
                    {{ $order->city }}, {{ $order->state }} - {{ $order->postal_code }}<br>
                    {{ $order->country }}<br>
                    Email: {{ $order->customer_email }}<br>
                    Phone: {{ $order->customer_phone ?: '—' }}
                </div>
            </div>

            <div style="text-align: right;">
                <strong style="font-size: 0.85rem; text-transform: uppercase; color: #9C8255;">Payment Information:</strong>
                <div style="font-size: 0.9rem; margin-top: 4px;">Method: <strong>{{ strtoupper($order->payment_method) }}</strong></div>
                <div style="font-size: 0.9rem;">Payment Status: <strong>{{ ucfirst($order->payment_status) }}</strong></div>
                <div style="font-size: 0.9rem;">Currency: <strong>INR (₹)</strong></div>
            </div>
        </div>

        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Item Description</th>
                    <th>Specification / Size</th>
                    <th>Unit Price</th>
                    <th>Qty</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>
                            <strong>{{ $item->product_name }}</strong>
                        </td>
                        <td>
                            {{ $item->variant_name ?: 'Standard' }}
                            @if(!empty($item->specifications_snapshot['Price Per Ratti']))
                                <div style="font-size: 0.74rem; color: #7D561F;">({{ $item->specifications_snapshot['Price Per Ratti'] }} / Ratti)</div>
                            @endif
                        </td>
                        <td>₹{{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td style="text-align: right; font-weight: 600;">₹{{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="display: flex; justify-content: flex-end;">
            <div style="width: 280px; font-size: 0.92rem; display: flex; flex-direction: column; gap: 8px;">
                <div style="display: flex; justify-content: space-between;">
                    <span>Subtotal:</span>
                    <span>₹{{ number_format($order->subtotal, 2) }}</span>
                </div>
                @if($order->discount_amount > 0)
                    <div style="display: flex; justify-content: space-between; color: #2E7D32;">
                        <span>Discount:</span>
                        <span>-₹{{ number_format($order->discount_amount, 2) }}</span>
                    </div>
                @endif
                <div style="display: flex; justify-content: space-between;">
                    <span>Insured Shipping:</span>
                    <span>{{ $order->shipping_amount == 0 ? 'FREE' : '₹' . number_format($order->shipping_amount, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; border-top: 2px solid #C2A573; padding-top: 8px; font-size: 1.15rem; font-weight: 700; color: #7D561F;">
                    <span>Total Amount:</span>
                    <span>₹{{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>

        <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #E8E1D5; text-align: center; font-size: 0.8rem; color: #78716C;">
            Thank you for patronizing DIVINGEMS. May this consecrated piece bring balance, clarity, and grace.<br>
            For support or certifications, contact <strong>divingems@gmail.com</strong>.
        </div>

        <div class="no-print" style="margin-top: 30px; text-align: center;">
            <button onclick="window.print()" class="btn-admin-gold" style="padding: 10px 24px; cursor: pointer;">
                🖨 Print / Save as PDF
            </button>
        </div>
    </div>

</body>
</html>
