<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $recipientType === 'admin' ? 'New Order Alert' : 'Order Confirmation' }} — {{ $order->order_number }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F7F3EC; font-family: Georgia, 'Times New Roman', serif; color: #1C1917;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #F7F3EC; padding: 28px 12px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 640px; background-color: #FFFFFF; border: 1px solid #DFD5C4; border-radius: 6px; overflow: hidden;">
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #141414; padding: 24px 28px; text-align: center;">
                            <div style="font-size: 22px; letter-spacing: 0.14em; color: #D4AF37; font-weight: bold;">
                                DIVINGEMS<span style="color: #FFFFFF; font-weight: normal; font-size: 16px;">.com</span>
                            </div>
                            <div style="font-family: Arial, sans-serif; font-size: 11px; letter-spacing: 0.18em; color: #A39E93; margin-top: 6px; text-transform: uppercase;">
                                {{ $recipientType === 'admin' ? 'New Order Admin Alert' : 'Official Order Confirmation' }}
                            </div>
                        </td>
                    </tr>

                    <!-- Greeting Banner -->
                    <tr>
                        <td style="padding: 28px 28px 16px;">
                            @if($recipientType === 'admin')
                                <div style="font-family: Arial, sans-serif; display: inline-block; background: #DCFCE7; color: #166534; font-size: 11px; font-weight: bold; padding: 4px 10px; border-radius: 4px; text-transform: uppercase; margin-bottom: 12px;">
                                    New Order Received
                                </div>
                                <h1 style="margin: 0 0 10px; font-size: 24px; color: #141414; font-weight: normal;">
                                    Order {{ $order->order_number }} — ₹{{ number_format((float) $order->total, 2) }}
                                </h1>
                                <p style="margin: 0; font-family: Arial, sans-serif; font-size: 14px; line-height: 1.6; color: #57534E;">
                                    <strong>{{ $order->customer_name }}</strong> ({{ $order->customer_phone }}) ने अभी-अभी एक नया ऑर्डर प्लेस किया है। कृपया नीचे दिए गए विवरण देखें।
                                </p>
                            @else
                                <div style="font-family: Arial, sans-serif; display: inline-block; background: #E8F5E9; color: #2E7D32; font-size: 11px; font-weight: bold; padding: 4px 10px; border-radius: 4px; text-transform: uppercase; margin-bottom: 12px;">
                                    ✓ Order Confirmed
                                </div>
                                <h1 style="margin: 0 0 10px; font-size: 26px; color: #141414; font-weight: normal;">
                                    Namaste {{ $order->customer_name }} जी,
                                </h1>
                                <p style="margin: 0; font-family: Arial, sans-serif; font-size: 14px; line-height: 1.6; color: #57534E;">
                                    DIVINGEMS.com पर आपका ऑर्डर <strong>{{ $order->order_number }}</strong> सफलतापूर्वक कन्फर्म हो गया है। आपका ऑर्डर श्रद्धा और पूरी देखभाल के साथ तैयार किया जा रहा है।
                                </p>
                            @endif
                        </td>
                    </tr>

                    <!-- Order Meta Grid -->
                    <tr>
                        <td style="padding: 0 28px 20px;">
                            <table width="100%" cellpadding="8" cellspacing="0" border="0" style="background: #FFFDF9; border: 1px solid #EAE0CE; border-radius: 4px; font-family: Arial, sans-serif; font-size: 13px;">
                                <tr>
                                    <td style="color: #78716C; border-bottom: 1px solid #EFE8DC;">Order Number</td>
                                    <td align="right" style="color: #9C712C; font-weight: bold; border-bottom: 1px solid #EFE8DC;">{{ $order->order_number }}</td>
                                </tr>
                                <tr>
                                    <td style="color: #78716C; border-bottom: 1px solid #EFE8DC;">Order Date</td>
                                    <td align="right" style="color: #1C1917; border-bottom: 1px solid #EFE8DC;">{{ $order->created_at ? $order->created_at->format('d M Y, h:i A') : now()->format('d M Y, h:i A') }}</td>
                                </tr>
                                <tr>
                                    <td style="color: #78716C; border-bottom: 1px solid #EFE8DC;">Payment Method</td>
                                    <td align="right" style="color: #1C1917; border-bottom: 1px solid #EFE8DC;">{{ strtoupper($order->payment_method) }} ({{ ucfirst($order->payment_status) }})</td>
                                </tr>
                                <tr>
                                    <td style="color: #78716C;">Tracking Reference</td>
                                    <td align="right" style="color: #1C1917; font-weight: bold;">{{ $order->awb_code ?: ($order->tracking_reference ?: 'Assigned on dispatch') }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Items Table -->
                    <tr>
                        <td style="padding: 0 28px 20px;">
                            <div style="font-size: 15px; font-weight: bold; color: #141414; margin-bottom: 10px;">Ordered Items</div>
                            <table width="100%" cellpadding="8" cellspacing="0" border="0" style="border-collapse: collapse; font-family: Arial, sans-serif; font-size: 13px;">
                                <thead>
                                    <tr style="background: #F5EFE6; color: #5C5449; text-align: left;">
                                        <th style="padding: 8px; border-bottom: 1px solid #DFD5C4;">Product</th>
                                        <th style="padding: 8px; border-bottom: 1px solid #DFD5C4; text-align: center;">Qty</th>
                                        <th style="padding: 8px; border-bottom: 1px solid #DFD5C4; text-align: right;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td style="padding: 10px 8px; border-bottom: 1px solid #EFE8DC;">
                                                <strong style="color: #1C1917;">{{ $item->product_name }}</strong>
                                                @if(!empty($item->variant_name))
                                                    <div style="font-size: 11px; color: #78716C; margin-top: 2px;">
                                                        {{ str_contains($item->variant_name, 'Ratti') ? 'Weight' : 'Size' }}: {{ $item->variant_name }}
                                                        @if(!empty($item->specifications_snapshot['Price Per Ratti']))
                                                            &bull; {{ $item->specifications_snapshot['Price Per Ratti'] }}/Ratti
                                                        @endif
                                                    </div>
                                                @endif
                                            </td>
                                            <td style="padding: 10px 8px; border-bottom: 1px solid #EFE8DC; text-align: center;">{{ $item->quantity }}</td>
                                            <td style="padding: 10px 8px; border-bottom: 1px solid #EFE8DC; text-align: right; font-weight: bold;">₹{{ number_format((float) $item->subtotal, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="2" align="right" style="padding: 8px 8px 4px; color: #78716C;">Subtotal:</td>
                                        <td align="right" style="padding: 8px 8px 4px;">₹{{ number_format((float) $order->subtotal, 2) }}</td>
                                    </tr>
                                    @if((float) $order->discount_amount > 0)
                                        <tr>
                                            <td colspan="2" align="right" style="padding: 4px 8px; color: #2E7D32;">Discount:</td>
                                            <td align="right" style="padding: 4px 8px; color: #2E7D32;">-₹{{ number_format((float) $order->discount_amount, 2) }}</td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td colspan="2" align="right" style="padding: 4px 8px; color: #78716C;">Shipping:</td>
                                        <td align="right" style="padding: 4px 8px;">{{ (float) $order->shipping_amount == 0 ? 'FREE' : '₹' . number_format((float) $order->shipping_amount, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" align="right" style="padding: 10px 8px; font-size: 15px; font-weight: bold; color: #141414; border-top: 1px solid #DFD5C4;">Total Amount:</td>
                                        <td align="right" style="padding: 10px 8px; font-size: 16px; font-weight: bold; color: #9C712C; border-top: 1px solid #DFD5C4;">₹{{ number_format((float) $order->total, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </td>
                    </tr>

                    <!-- Shipping Details -->
                    <tr>
                        <td style="padding: 0 28px 24px;">
                            <div style="background: #FAF7F2; border: 1px solid #EAE0CE; border-radius: 4px; padding: 14px 16px; font-family: Arial, sans-serif; font-size: 13px; line-height: 1.6; color: #44403C;">
                                <div style="font-weight: bold; color: #141414; margin-bottom: 4px;">Customer &amp; Delivery Address</div>
                                <div><strong>{{ $order->customer_name }}</strong></div>
                                <div>Phone: {{ $order->customer_phone }} | Email: {{ $order->customer_email }}</div>
                                <div>{{ $order->shipping_address }}, {{ $order->city }}, {{ $order->state }} - {{ $order->postal_code }}, {{ $order->country }}</div>
                                @if(!empty($order->notes))
                                    <div style="margin-top: 6px; color: #78716C;"><em>Note: {{ $order->notes }}</em></div>
                                @endif
                            </div>
                        </td>
                    </tr>

                    <!-- Action Button -->
                    <tr>
                        <td align="center" style="padding: 0 28px 28px;">
                            @if($recipientType === 'admin')
                                <a href="{{ $adminOrderUrl }}" style="display: inline-block; background: #A67C37; color: #FFFFFF; text-decoration: none; font-family: Arial, sans-serif; font-size: 13px; font-weight: bold; padding: 12px 26px; border-radius: 4px; letter-spacing: 0.04em;">
                                    Open Order in Admin Panel →
                                </a>
                            @else
                                <a href="{{ $trackUrl }}" style="display: inline-block; background: #141414; color: #D4AF37; text-decoration: none; font-family: Arial, sans-serif; font-size: 13px; font-weight: bold; padding: 12px 26px; border-radius: 4px; letter-spacing: 0.04em;">
                                    Track Your Order →
                                </a>
                            @endif
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background: #FAF7F2; border-top: 1px solid #EAE0CE; padding: 18px 28px; text-align: center; font-family: Arial, sans-serif; font-size: 12px; color: #78716C; line-height: 1.6;">
                            <strong>DIVINGEMS.com</strong> — Crystals, Gemstones &amp; Spiritual Essentials<br>
                            Support: divingems@gmail.com | WhatsApp: +91 9194269505<br>
                            14/1138, Indira Nagar, Lucknow, Uttar Pradesh - 226016
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
