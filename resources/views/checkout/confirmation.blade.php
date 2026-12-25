@extends('layouts.app')

@section('title', 'Order Confirmed — DIVINGEMS.com')

@section('content')

    <section class="container-wide" style="padding: 60px 0 90px; text-align: center;">
        <div style="max-width: 650px; margin: 0 auto; background-color: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-sm); padding: 40px;">
            <div style="width: 60px; height: 60px; border-radius: 50%; background-color: #E8F5E9; color: #2E7D32; display: flex; align-items: center; justify-content: center; margin: 0 auto 18px; font-size: 1.8rem;">
                ✓
            </div>
            
            <span style="font-size: 0.8rem; letter-spacing: 0.16em; text-transform: uppercase; color: #9C712C; font-weight: 600;">Order Confirmed</span>
            <h1 style="font-family: var(--font-serif); font-size: 2.6rem; font-weight: 400; margin: 6px 0 16px;">
                Thank You, {{ $order->customer_name }}
            </h1>
            <p style="font-size: 0.95rem; color: #555; line-height: 1.6; margin-bottom: 18px;">
                Your sacred order <strong style="color: #1C1917;">{{ $order->order_number }}</strong> has been recorded and is being prepared with spiritual reverence. A confirmation copy has been processed for <strong>{{ $order->customer_email }}</strong> and WhatsApp <strong>{{ $order->customer_phone }}</strong>.
            </p>

            @if(!empty($customerWhatsAppUrl))
                <div style="background: #F0FDF4; border: 1px solid #BBF7D0; border-radius: 6px; padding: 14px 18px; margin-bottom: 22px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; text-align: left;">
                    <div>
                        <div style="font-size: 0.88rem; font-weight: 700; color: #166534;">💬 Order Confirmation on WhatsApp</div>
                        <div style="font-size: 0.78rem; color: #15803D;">
                            @if(($notifyLog['customer_whatsapp']['status'] ?? '') === 'sent')
                                Confirmation sent automatically to {{ $order->customer_phone }}.
                            @else
                                Tap below to view &amp; save your confirmed order copy on WhatsApp.
                            @endif
                        </div>
                    </div>
                    <a href="{{ $customerWhatsAppUrl }}" target="_blank" rel="noopener" style="background: #16A34A; color: #FFFFFF; text-decoration: none; font-size: 0.82rem; font-weight: 700; padding: 8px 16px; border-radius: 5px; white-space: nowrap;">
                        Open on WhatsApp →
                    </a>
                </div>
            @endif

            <div style="background-color: #FFFFFF; border: 1px solid #DFD5C4; padding: 20px; border-radius: 4px; text-align: left; margin-bottom: 24px;">
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #EFE8DC; padding-bottom: 8px; margin-bottom: 12px; font-size: 0.88rem;">
                    <span style="color: #777;">Order Reference:</span>
                    <strong style="color: #9C712C;">{{ $order->order_number }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #EFE8DC; padding-bottom: 8px; margin-bottom: 12px; font-size: 0.88rem;">
                    <span style="color: #777;">Tracking / AWB Reference:</span>
                    <strong>{{ $order->awb_code ?: ($order->tracking_reference ?: 'Assigned upon dispatch') }}</strong>
                </div>
                @if($order->courier_name)
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #EFE8DC; padding-bottom: 8px; margin-bottom: 12px; font-size: 0.88rem;">
                    <span style="color: #777;">Courier Partner:</span>
                    <strong>{{ $order->courier_name }}</strong>
                </div>
                @endif
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #EFE8DC; padding-bottom: 8px; margin-bottom: 12px; font-size: 0.88rem;">
                    <span style="color: #777;">Payment Method:</span>
                    <strong>{{ strtoupper($order->payment_method) }} ({{ ucfirst($order->payment_status) }})</strong>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 1rem; font-weight: 600;">
                    <span>Total Amount:</span>
                    <span style="color: #7D561F;">₹{{ number_format($order->total, 2) }}</span>
                </div>
            </div>

            @if($order->payment_method === 'bank_transfer' && isset($bankDetails))
                <div style="background: #FFFDF9; border: 1px solid #DFD5C4; border-left: 4px solid #A67C37; border-radius: 4px; padding: 18px; text-align: left; margin-bottom: 24px;">
                    <div style="font-family: var(--font-serif); font-size: 1.15rem; font-weight: 700; color: #1C1917; margin-bottom: 10px;">
                        Complete Your Bank Transfer / UPI QR Payment
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap;">
                        <div style="font-size: 0.85rem; color: #44403C; line-height: 1.7;">
                            <div><strong>Beneficiary:</strong> {{ $bankDetails['account_name'] }}</div>
                            <div><strong>Bank Name:</strong> {{ $bankDetails['bank_name'] }}</div>
                            <div><strong>Account No.:</strong> <strong>{{ $bankDetails['account_number'] }}</strong></div>
                            <div><strong>IFSC Code:</strong> <strong>{{ $bankDetails['ifsc'] }}</strong></div>
                            <div><strong>UPI ID:</strong> <strong style="color: #9C712C;">{{ $bankDetails['upi_id'] }}</strong></div>
                        </div>
                        <div style="text-align: center;">
                            @if(!empty($bankDetails['qr_image']) && file_exists(public_path($bankDetails['qr_image'])))
                                <img src="{{ asset($bankDetails['qr_image']) }}" alt="Payment QR" style="width: 110px; height: 110px; object-fit: contain; border: 1px solid #EAE0CE; padding: 4px; background: #fff;">
                            @else
                                @php
                                    $upiUri = 'upi://pay?pa=' . urlencode($bankDetails['upi_id']) . '&pn=' . urlencode($bankDetails['account_name']) . '&am=' . number_format($order->total, 2, '.', '') . '&cu=INR';
                                @endphp
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&data={{ urlencode($upiUri) }}" alt="Scan QR" style="width: 110px; height: 110px; border: 1px solid #EAE0CE; padding: 4px; background: #fff;">
                            @endif
                            <div style="font-size: 0.68rem; font-weight: 700; color: #7D561F; margin-top: 4px;">SCAN TO PAY</div>
                        </div>
                    </div>
                </div>
            @endif

            <div style="display: flex; gap: 14px; justify-content: center;">
                <a href="{{ route('order.track', ['order_number' => $order->order_number]) }}" class="btn-outline-card" style="width: auto; padding: 10px 20px;">
                    Track Order Status →
                </a>
                <a href="{{ route('collections') }}" class="btn-gold" style="padding: 10px 24px;">
                    Continue Browsing
                </a>
            </div>
        </div>
    </section>

@endsection
