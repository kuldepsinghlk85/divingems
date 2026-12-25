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
                                    <span style="font-size: 0.78rem; color: #78716C;">
                                        {{ str_contains($item->variant_name ?? '', 'Ratti') ? 'Weight' : 'Size' }}: <strong>{{ $item->variant_name ?: 'Standard' }}</strong>
                                        @if(!empty($item->specifications_snapshot['Price Per Ratti']))
                                            &bull; {{ $item->specifications_snapshot['Price Per Ratti'] }} / Ratti
                                        @endif
                                    </span>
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
                        <div>{{ $order->city }}, {{ $order->state }} - <strong>{{ $order->postal_code }}</strong></div>
                        <div>{{ $order->country }}</div>
                    </div>
                </div>
            </div>

            <!-- WhatsApp & Email Order Notifications Box -->
            <div class="admin-card" style="border: 1.5px solid #BBF7D0; background: #FCFFFD;">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #DCFCE7; padding-bottom: 10px; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
                    <div>
                        <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.35rem; margin: 0; color: #14532D;">
                            💬 WhatsApp &amp; Email Notifications
                        </h3>
                        <span style="font-size: 0.78rem; color: #57534E;">
                            @if(!empty($notifyLog['dispatched_at']))
                                Last processed: <strong>{{ $notifyLog['dispatched_at'] }}</strong>
                            @else
                                Not dispatched yet for this order.
                            @endif
                        </span>
                    </div>
                    <form action="{{ route('admin.orders.resend_notifications', $order->id) }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn-admin-gold" style="font-size: 0.78rem; padding: 6px 12px;">
                            🔄 Resend All (WA + Email)
                        </button>
                    </form>
                </div>

                @php
                    $channels = [
                        ['label' => 'Customer WhatsApp', 'target' => $order->customer_phone ?: '—', 'data' => $notifyLog['customer_whatsapp'] ?? null],
                        ['label' => 'Admin WhatsApp', 'target' => $adminPhone ?? '—', 'data' => $notifyLog['admin_whatsapp'] ?? null],
                        ['label' => 'Customer Email', 'target' => $order->customer_email ?: '—', 'data' => $notifyLog['customer_email'] ?? null],
                        ['label' => 'Admin Email', 'target' => $adminEmail ?? '—', 'data' => $notifyLog['admin_email'] ?? null],
                    ];
                @endphp

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 10px; margin-bottom: 14px;">
                    @foreach($channels as $ch)
                        @php
                            $st = $ch['data']['status'] ?? 'pending';
                            $bg = match($st) {
                                'sent' => '#DCFCE7',
                                'ready_manual' => '#FEF3C7',
                                'failed' => '#FEE2E2',
                                default => '#F3F4F6',
                            };
                            $fg = match($st) {
                                'sent' => '#166534',
                                'ready_manual' => '#92400E',
                                'failed' => '#991B1B',
                                default => '#4B5563',
                            };
                        @endphp
                        <div style="border: 1px solid #EAE0CE; background: #FFF; border-radius: 5px; padding: 10px 12px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 6px; margin-bottom: 4px;">
                                <strong style="font-size: 0.82rem; color: #1C1917;">{{ $ch['label'] }}</strong>
                                <span style="font-size: 0.68rem; font-weight: 700; text-transform: uppercase; background: {{ $bg }}; color: {{ $fg }}; padding: 2px 6px; border-radius: 3px;">
                                    {{ str_replace('_', ' ', $st) }}
                                </span>
                            </div>
                            <div style="font-size: 0.78rem; color: #78716C; word-break: break-word;">{{ $ch['target'] }}</div>
                            @if(!empty($ch['data']['message']))
                                <div style="font-size: 0.72rem; color: #8A8175; margin-top: 3px;">{{ $ch['data']['message'] }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    @if(!empty($customerWhatsAppUrl))
                        <a href="{{ $customerWhatsAppUrl }}" target="_blank" rel="noopener" style="background: #16A34A; color: #FFF; text-decoration: none; font-size: 0.82rem; font-weight: 700; padding: 7px 14px; border-radius: 4px;">
                            💬 Send Customer WhatsApp Copy
                        </a>
                    @endif
                    @if(!empty($adminWhatsAppUrl))
                        <a href="{{ $adminWhatsAppUrl }}" target="_blank" rel="noopener" style="background: #141414; color: #D4AF37; text-decoration: none; font-size: 0.82rem; font-weight: 700; padding: 7px 14px; border-radius: 4px;">
                            🔔 Send Admin WhatsApp Alert
                        </a>
                    @endif
                    <a href="{{ route('admin.notifications.index') }}" class="btn-admin-white" style="font-size: 0.82rem; padding: 7px 14px;">
                        ⚙ Configure WhatsApp API
                    </a>
                </div>
            </div>

            <!-- Shiprocket Fulfillment & Live Tracking Console -->
            @php
                $activeShipment = $order->shipments->where('type', 'forward')->whereNotIn('shipment_status', ['CANCELLED', 'CANCELED'])->first();
                $allShipments = $order->shipments;
            @endphp
            <div class="admin-card" style="border: 1.5px solid #D4AF37;">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #EAE0CE; padding-bottom: 12px; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                    <div>
                        <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.45rem; margin: 0;">
                            🚚 Shiprocket Delivery & Courier Fulfillment
                        </h3>
                        <span style="font-size: 0.78rem; color: #78716C;">
                            Mode: <strong>{{ strtoupper($srDefaults['mode']) }}</strong> &bull; Pickup Warehouse: <strong>{{ $srDefaults['pickup_location'] }}</strong> ({{ $srDefaults['pickup_pincode'] }})
                        </span>
                    </div>
                    <a href="{{ route('admin.delivery.index') }}" class="btn-admin-white" style="font-size: 12px; padding: 5px 10px;">Delivery Hub →</a>
                </div>

                @if(!$activeShipment)
                    <!-- Step 1: Create Shiprocket Order / 1-Click Auto Ship -->
                    <form action="{{ route('admin.delivery.push', $order->id) }}" method="POST" id="srPushForm">
                        @csrf
                        <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; margin-bottom: 14px;">
                            <div class="admin-form-group" style="margin: 0;">
                                <label class="admin-label">Pickup</label>
                                <input type="text" name="pickup_location" value="{{ $srDefaults['pickup_location'] }}" class="admin-input">
                            </div>
                            <div class="admin-form-group" style="margin: 0;">
                                <label class="admin-label">Weight (kg)</label>
                                <input type="number" step="0.05" name="weight" id="srWeight" value="{{ $srDefaults['weight'] }}" class="admin-input">
                            </div>
                            <div class="admin-form-group" style="margin: 0;">
                                <label class="admin-label">Length (cm)</label>
                                <input type="number" step="0.5" name="length" value="{{ $srDefaults['length'] }}" class="admin-input">
                            </div>
                            <div class="admin-form-group" style="margin: 0;">
                                <label class="admin-label">Breadth (cm)</label>
                                <input type="number" step="0.5" name="breadth" value="{{ $srDefaults['breadth'] }}" class="admin-input">
                            </div>
                            <div class="admin-form-group" style="margin: 0;">
                                <label class="admin-label">Height (cm)</label>
                                <input type="number" step="0.5" name="height" value="{{ $srDefaults['height'] }}" class="admin-input">
                            </div>
                        </div>

                        <div style="margin-bottom: 14px;">
                            <button type="button" onclick="fetchOrderCouriers('{{ $srDefaults['pickup_pincode'] }}', '{{ $order->postal_code }}', {{ strtolower($order->payment_method) === 'cod' ? 'true' : 'false' }}, {{ (float) $order->total }})" class="btn-admin-white" style="font-size: 12px;">
                                🔍 Check Available Couriers & Rates for PIN {{ $order->postal_code }}
                            </button>
                            <div id="orderCourierRates" style="margin-top: 10px;"></div>
                        </div>

                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <button type="submit" class="btn-admin-white" style="padding: 9px 16px;">
                                1. Create Shiprocket Order Only
                            </button>
                            <button type="submit" name="quick_ship" value="1" class="btn-admin-gold" style="padding: 9px 20px;">
                                ⚡ 1-Click Auto-Ship (Create + AWB + Pickup + Label)
                            </button>
                        </div>
                    </form>
                @else
                    <!-- Active Shipment Dashboard -->
                    @php $badge = $activeShipment->status_badge_style; @endphp
                    <div style="background: #FAF7F2; border: 1px solid #EAE0CE; border-radius: 6px; padding: 14px 16px; margin-bottom: 16px;">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; font-size: 0.85rem;">
                            <div>
                                <div style="color: #78716C; font-size: 0.74rem;">STATUS</div>
                                <span style="display: inline-block; margin-top: 2px; padding: 3px 9px; border-radius: 4px; font-size: 11px; font-weight: 700; background: {{ $badge['bg'] }}; color: {{ $badge['color'] }};">
                                    {{ strtoupper($activeShipment->shipment_status) }}
                                </span>
                            </div>
                            <div>
                                <div style="color: #78716C; font-size: 0.74rem;">SHIPROCKET IDS</div>
                                <strong>Order: {{ $activeShipment->shiprocket_order_id }}</strong>
                                <div style="font-size: 0.76rem; color: #57534E;">Ship: {{ $activeShipment->shiprocket_shipment_id }}</div>
                            </div>
                            <div>
                                <div style="color: #78716C; font-size: 0.74rem;">COURIER & AWB</div>
                                <strong>{{ $activeShipment->courier_name ?: 'Not Assigned Yet' }}</strong>
                                <div style="font-family: monospace; font-weight: 700; color: #193A60;">{{ $activeShipment->awb_code ?: 'Pending AWB' }}</div>
                            </div>
                            <div>
                                <div style="color: #78716C; font-size: 0.74rem;">PICKUP & ETD</div>
                                <div>ETD: <strong>{{ $activeShipment->etd ?: 'TBD' }}</strong></div>
                                @if($activeShipment->pickup_scheduled_date)
                                    <div style="font-size: 0.74rem; color: #15803D;">Pickup: {{ $activeShipment->pickup_scheduled_date->format('d M, h:i A') }}</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if(empty($activeShipment->awb_code))
                        <!-- Courier Picker for AWB Assignment -->
                        <div style="margin-bottom: 14px; padding: 12px; border: 1px dashed #C2A573; border-radius: 6px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; flex-wrap: wrap; gap: 8px;">
                                <strong style="font-size: 0.9rem;">Step 2: Assign Courier & Generate AWB</strong>
                                <button type="button" onclick="fetchShipmentCouriers('{{ $srDefaults['pickup_pincode'] }}', '{{ $order->postal_code }}', {{ (float) $activeShipment->weight }}, {{ strtolower($order->payment_method) === 'cod' ? 'true' : 'false' }}, '{{ $activeShipment->shiprocket_order_id }}')" class="btn-admin-white" style="font-size: 12px; padding: 4px 10px;">
                                    🔍 Load Courier Rates
                                </button>
                            </div>
                            <form action="{{ route('admin.delivery.assign_awb', $activeShipment->id) }}" method="POST">
                                @csrf
                                <div id="shipmentCourierList" style="margin-bottom: 10px; font-size: 0.83rem; color: #57534E;">
                                    Click "Load Courier Rates" to select a specific courier, or click below to auto-assign Shiprocket's recommended courier.
                                </div>
                                <button type="submit" class="btn-admin-gold" style="padding: 8px 16px;">
                                    Generate AWB & Assign Courier
                                </button>
                            </form>
                        </div>
                    @endif

                    <!-- Action Toolbar -->
                    <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px;">
                        @if($activeShipment->awb_code && !$activeShipment->pickup_scheduled_date)
                            <form action="{{ route('admin.delivery.pickup', $activeShipment->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-admin-gold" style="font-size: 12px; padding: 7px 14px;">📅 Schedule Pickup</button>
                            </form>
                        @endif

                        @if($activeShipment->awb_code)
                            <form action="{{ route('admin.delivery.label', $activeShipment->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-admin-white" style="font-size: 12px; padding: 7px 12px;">🏷 {{ $activeShipment->label_url ? 'Refresh Label' : 'Generate Label' }}</button>
                            </form>
                            <form action="{{ route('admin.delivery.manifest', $activeShipment->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-admin-white" style="font-size: 12px; padding: 7px 12px;">📋 {{ $activeShipment->manifest_url ? 'Refresh Manifest' : 'Generate Manifest' }}</button>
                            </form>
                        @endif

                        <form action="{{ route('admin.delivery.invoice', $activeShipment->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-admin-white" style="font-size: 12px; padding: 7px 12px;">🧾 SR Tax Invoice</button>
                        </form>

                        <form action="{{ route('admin.delivery.track', $activeShipment->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-admin-white" style="font-size: 12px; padding: 7px 12px; color: #193A60; border-color: #193A60;">
                                🔄 {{ $srDefaults['mode'] === 'simulation' ? 'Advance / Sync Tracking' : 'Sync Live Tracking' }}
                            </button>
                        </form>

                        @if($activeShipment->isDelivered())
                            <form action="{{ route('admin.delivery.return', $order->id) }}" method="POST" onsubmit="return confirm('Create a Reverse Pickup Return Order in Shiprocket?');">
                                @csrf
                                <button type="submit" class="btn-admin-white" style="font-size: 12px; padding: 7px 12px; color: #B45309;">↩ Create Return Pickup</button>
                            </form>
                        @elseif(!$activeShipment->isCancelled())
                            <form action="{{ route('admin.delivery.cancel', $activeShipment->id) }}" method="POST" onsubmit="return confirm('Cancel this Shiprocket shipment?');">
                                @csrf
                                <button type="submit" class="btn-admin-white" style="font-size: 12px; padding: 7px 12px; color: #DC2626; border-color: #FECACA;">✕ Cancel Shipment</button>
                            </form>
                        @endif
                    </div>

                    <!-- Document Downloads -->
                    @if($activeShipment->label_url || $activeShipment->manifest_url || $activeShipment->invoice_url || $activeShipment->track_url)
                        <div style="display: flex; gap: 10px; flex-wrap: wrap; padding: 10px 14px; background: #F0FDF4; border: 1px solid #BBF7D0; border-radius: 6px; margin-bottom: 16px; font-size: 0.84rem;">
                            <strong>Ready Documents:</strong>
                            @if($activeShipment->label_url)
                                <a href="{{ $activeShipment->label_url }}" target="_blank" style="color: #15803D; font-weight: 700;">⬇ Shipping Label PDF</a>
                            @endif
                            @if($activeShipment->manifest_url)
                                <a href="{{ $activeShipment->manifest_url }}" target="_blank" style="color: #15803D; font-weight: 700;">⬇ Pickup Manifest</a>
                            @endif
                            @if($activeShipment->invoice_url)
                                <a href="{{ $activeShipment->invoice_url }}" target="_blank" style="color: #15803D; font-weight: 700;">⬇ Shiprocket Invoice</a>
                            @endif
                            @if($activeShipment->track_url)
                                <a href="{{ $activeShipment->track_url }}" target="_blank" style="color: #193A60; font-weight: 700;">🔗 Public Tracking URL</a>
                            @endif
                        </div>
                    @endif

                    <!-- Live Courier Scan Timeline -->
                    @if(!empty($activeShipment->tracking_scans))
                        <div>
                            <h4 style="font-size: 0.92rem; margin-bottom: 10px; color: #141414;">Live Courier Scan Timeline</h4>
                            <div style="display: flex; flex-direction: column; gap: 8px; max-height: 240px; overflow-y: auto; padding-left: 8px;">
                                @foreach($activeShipment->tracking_scans as $scan)
                                    <div style="border-left: 2px solid #193A60; padding-left: 10px; font-size: 0.82rem;">
                                        <div style="font-weight: 600; color: #141414;">{{ $scan['activity'] ?? ($scan['sr-status-label'] ?? 'Status Update') }}</div>
                                        <div style="color: #78716C; font-size: 0.75rem;">
                                            {{ $scan['location'] ?? '' }} &bull; {{ $scan['date'] ?? '' }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif

                @if($allShipments->count() > 1 || ($allShipments->first()?->type === 'return'))
                    <div style="margin-top: 16px; border-top: 1px solid #EAE0CE; padding-top: 12px; font-size: 0.82rem;">
                        <strong>Shipment History ({{ $allShipments->count() }}):</strong>
                        @foreach($allShipments as $sh)
                            <div style="padding: 4px 0; color: #57534E;">
                                [{{ strtoupper($sh->type) }}] SR#{{ $sh->shiprocket_order_id }} &bull; AWB: {{ $sh->awb_code ?: '—' }} &bull; <strong>{{ $sh->shipment_status }}</strong>
                            </div>
                        @endforeach
                    </div>
                @endif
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
                            <option value="packed" {{ $order->order_status == 'packed' ? 'selected' : '' }}>Packed</option>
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
                        <textarea name="comment" class="admin-textarea" rows="2" placeholder="e.g. Packed securely and handed to courier."></textarea>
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

            <!-- Customer Order Queries for this Order -->
            <div class="admin-card" id="admin-order-queries">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin: 0;">Order Queries ({{ $order->queries->count() }})</h3>
                    @if($order->user_id)
                        <a href="{{ route('admin.clients.show', $order->user_id) }}" style="font-size: 12px; color: #7D561F; font-weight: 600;">Client Profile →</a>
                    @endif
                </div>

                @if($order->queries->count() > 0)
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        @foreach($order->queries as $oq)
                            @php $qb = $oq->status_badge_style; @endphp
                            <div style="border: 1px solid #EAE0CE; border-radius: 6px; padding: 12px; background: #FAF7F2;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; gap: 6px;">
                                    <strong style="font-size: 0.84rem;">{{ $oq->ticket_number }} — {{ $oq->subject }}</strong>
                                    <span style="padding: 2px 7px; border-radius: 4px; font-size: 10px; font-weight: 700; background: {{ $qb['bg'] }}; color: {{ $qb['color'] }};">
                                        {{ strtoupper(str_replace('_', ' ', $oq->status)) }}
                                    </span>
                                </div>
                                @foreach($oq->messages as $msg)
                                    <div style="padding: 6px 8px; margin-top: 4px; border-radius: 4px; background: {{ $msg->sender_type === 'admin' ? '#F0FDF4' : '#FFFFFF' }}; border-left: 2px solid {{ $msg->sender_type === 'admin' ? '#166534' : '#D4AF37' }}; font-size: 0.78rem;">
                                        <strong>{{ $msg->sender_type === 'admin' ? 'Admin' : 'Customer' }}:</strong> {{ $msg->message }}
                                    </div>
                                @endforeach
                                <form action="{{ route('admin.order_queries.reply', $oq->id) }}" method="POST" style="margin-top: 8px; display: flex; flex-direction: column; gap: 6px;">
                                    @csrf
                                    <select name="status" class="admin-select" style="font-size: 11px; padding: 4px 8px;">
                                        <option value="open" {{ $oq->status === 'open' ? 'selected' : '' }}>Status: Open</option>
                                        <option value="in_progress" {{ $oq->status === 'in_progress' ? 'selected' : '' }}>Status: In Progress</option>
                                        <option value="resolved" {{ $oq->status === 'resolved' ? 'selected' : '' }}>Status: Resolved</option>
                                        <option value="closed" {{ $oq->status === 'closed' ? 'selected' : '' }}>Status: Closed</option>
                                    </select>
                                    <textarea name="reply_message" class="admin-textarea" rows="2" placeholder="Write reply to customer..." style="font-size: 12px;"></textarea>
                                    <button type="submit" class="btn-admin-gold" style="font-size: 11px; padding: 6px 10px;">Send Reply & Update</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p style="font-size: 0.82rem; color: #78716C; margin: 0;">No queries raised by customer for this order.</p>
                @endif
            </div>
        </div>
    </div>

    <script>
        async function fetchOrderCouriers(pickup, delivery, cod, declaredValue) {
            const box = document.getElementById('orderCourierRates');
            const weight = document.getElementById('srWeight')?.value || 0.5;
            box.innerHTML = '<span style="font-size:12px;color:#78716C;">Checking courier availability...</span>';
            try {
                const res = await fetch("{{ route('admin.delivery.check_rates') }}", {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    body: JSON.stringify({ pickup_postcode: pickup, delivery_postcode: delivery, weight, cod, declared_value: declaredValue })
                });
                const data = await res.json();
                if (res.ok && data.success && data.couriers?.length) {
                    let html = '<input type="hidden" name="courier_name" id="orderCourierNameInput" value="' + data.couriers[0].courier_name.replace(/"/g, '') + '">';
                    html += '<div style="display:flex;flex-direction:column;gap:6px;max-height:200px;overflow-y:auto;">';
                    data.couriers.slice(0, 6).forEach((c, idx) => {
                        const rate = c.rate ?? c.freight_charge ?? 0;
                        const safeName = (c.courier_name || '').replace(/'/g, '').replace(/"/g, '');
                        html += `<label style="display:flex;justify-content:space-between;align-items:center;padding:7px 10px;border:1px solid #EAE0CE;border-radius:4px;background:#FAF7F2;cursor:pointer;font-size:12px;">
                            <span><input type="radio" name="courier_id" value="${c.courier_company_id}" ${idx === 0 ? 'checked' : ''} onchange="document.getElementById('orderCourierNameInput').value='${safeName}'"> <strong>${c.courier_name}</strong> &bull; ETD: ${c.etd || (c.estimated_delivery_days + ' days')}</span>
                            <strong style="color:#7D561F;">₹${parseFloat(rate).toFixed(2)}</strong>
                        </label>`;
                    });
                    html += '</div>';
                    box.innerHTML = html;
                } else {
                    box.innerHTML = `<span style="font-size:12px;color:#B91C1C;">${data.message || 'No couriers returned.'}</span>`;
                }
            } catch (e) {
                box.innerHTML = '<span style="font-size:12px;color:#B91C1C;">Error fetching courier rates.</span>';
            }
        }

        async function fetchShipmentCouriers(pickup, delivery, weight, cod, srOrderId) {
            const box = document.getElementById('shipmentCourierList');
            box.innerHTML = '<span style="color:#78716C;">Loading Shiprocket courier partners...</span>';
            try {
                const res = await fetch("{{ route('admin.delivery.check_rates') }}", {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    body: JSON.stringify({ pickup_postcode: pickup, delivery_postcode: delivery, weight, cod, shiprocket_order_id: srOrderId })
                });
                const data = await res.json();
                if (res.ok && data.success && data.couriers?.length) {
                    let html = '<input type="hidden" name="courier_name" id="awbCourierNameInput" value="' + data.couriers[0].courier_name + '">';
                    html += '<div style="display:flex;flex-direction:column;gap:6px;max-height:200px;overflow-y:auto;">';
                    data.couriers.slice(0, 6).forEach((c, idx) => {
                        const rate = c.rate ?? c.freight_charge ?? 0;
                        html += `<label style="display:flex;justify-content:space-between;align-items:center;padding:7px 10px;border:1px solid #EAE0CE;border-radius:4px;background:#FAF7F2;cursor:pointer;">
                            <span><input type="radio" name="courier_company_id" value="${c.courier_company_id}" ${idx === 0 ? 'checked' : ''} onchange="document.getElementById('awbCourierNameInput').value='${c.courier_name.replace(/'/g, '')}'"> <strong>${c.courier_name}</strong> (ETD: ${c.etd || (c.estimated_delivery_days + ' days')}, ⭐ ${c.rating || '4.5'})</span>
                            <strong style="color:#7D561F;">₹${parseFloat(rate).toFixed(2)}</strong>
                        </label>`;
                    });
                    html += '</div>';
                    box.innerHTML = html;
                } else {
                    box.innerHTML = `<span style="color:#B91C1C;">${data.message || 'No couriers serviceable.'}</span>`;
                }
            } catch (e) {
                box.innerHTML = '<span style="color:#B91C1C;">Error loading couriers.</span>';
            }
        }
    </script>

@endsection
