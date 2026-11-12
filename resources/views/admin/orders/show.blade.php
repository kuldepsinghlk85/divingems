@extends('layouts.admin')

@section('title', 'Order ' . $order->order_number . ' — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Order Details')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Order {{ $order->order_number }}</h1>
            <p class="admin-page-sub">Placed on {{ $order->created_at->format('M d, Y h:i A') }}</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="btn-admin-gold">
                🖨 Print Invoice
            </a>
            <a href="{{ route('admin.orders.index') }}" class="btn-admin-white">← Back to Orders</a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        <!-- Left: Items & Details -->
        <div>
            <!-- Items Box -->
            <div class="admin-card">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px;">Purchased Items</h3>

                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Piece</th>
                            <th>Unit Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <strong style="color: #1F1D1A; display: block;">{{ $item->product_name }}</strong>
                                    <span style="font-size: 0.78rem; color: #78716C;">Size: {{ $item->variant_name ?: 'Standard' }}</span>
                                </td>
                                <td>₹{{ number_format($item->price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td style="font-family: 'Cormorant Garamond', serif; font-weight: 600; font-size: 1.1rem; color: #7D561F;">
                                    ₹{{ number_format($item->subtotal, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div style="border-top: 1px solid var(--admin-border); margin-top: 16px; padding-top: 16px; display: flex; flex-direction: column; gap: 8px; align-items: flex-end; font-size: 0.9rem;">
                    <div>Subtotal: <strong>₹{{ number_format($order->subtotal, 2) }}</strong></div>
                    @if($order->discount_amount > 0)
                        <div style="color: #2E7D32;">Discount: <strong>-₹{{ number_format($order->discount_amount, 2) }}</strong></div>
                    @endif
                    <div>Insured Delivery: <strong>{{ $order->shipping_amount == 0 ? 'FREE' : '₹' . number_format($order->shipping_amount, 2) }}</strong></div>
                    <div style="font-size: 1.25rem; font-weight: 600; color: #7D561F; border-top: 1px solid #DFD5C4; padding-top: 6px;">
                        Total: ₹{{ number_format($order->total, 2) }}
                    </div>
                </div>
            </div>

            <!-- Customer & Shipping Box -->
            <div class="admin-card">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px;">Customer & Shipping</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; font-size: 0.9rem;">
                    <div>
                        <div style="color: #78716C; margin-bottom: 4px;">Recipient Name:</div>
                        <strong>{{ $order->customer_name }}</strong>
                        <div style="margin-top: 8px; color: #78716C;">Email:</div>
                        <div>{{ $order->customer_email }}</div>
                        <div style="margin-top: 8px; color: #78716C;">Phone:</div>
                        <div>{{ $order->customer_phone ?: '—' }}</div>
                    </div>
                    <div>
                        <div style="color: #78716C; margin-bottom: 4px;">Delivery Address:</div>
                        <div>{{ $order->shipping_address }}</div>
                        <div>{{ $order->city }}, {{ $order->state }} - {{ $order->postal_code }}</div>
                        <div>{{ $order->country }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Status Update -->
        <div>
            <div class="admin-card">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 16px;">Update Order Status</h3>

                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                    @csrf
                    <div class="admin-form-group">
                        <label class="admin-label">Status</label>
                        <select name="order_status" class="admin-select">
                            <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="enquiry" {{ $order->order_status == 'enquiry' ? 'selected' : '' }}>Enquiry</option>
                            <option value="shipped" {{ $order->order_status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Tracking Reference</label>
                        <input type="text" name="tracking_reference" value="{{ $order->tracking_reference }}" class="admin-input" placeholder="e.g. BLUEDART-889123">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Status Note / Log Comment</label>
                        <textarea name="comment" class="admin-textarea" rows="2" placeholder="e.g. Packed in presentation box and handed to courier."></textarea>
                    </div>

                    <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 10px;">
                        Save Status Update
                    </button>
                </form>
            </div>

            <!-- Status History -->
            <div class="admin-card">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 14px;">Status History</h3>
                <div style="display: flex; flex-direction: column; gap: 10px; font-size: 0.84rem;">
                    @foreach($order->statusHistories as $h)
                        <div style="border-left: 2px solid var(--admin-gold); padding-left: 10px;">
                            <span class="status-pill status-{{ strtolower($h->status) }}">{{ ucfirst($h->status) }}</span>
                            <div style="color: #444; margin-top: 4px;">{{ $h->comment }}</div>
                            <div style="color: #888; font-size: 0.75rem; margin-top: 2px;">{{ $h->created_at->format('M d, Y h:i A') }} &bull; {{ $h->created_by }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

@endsection
