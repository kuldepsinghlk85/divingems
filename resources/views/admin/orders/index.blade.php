@extends('layouts.admin')

@section('title', 'Order Management & Delivery Audit — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Orders & Delivery Audit')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Order Management & Delivery Audit</h1>
            <p class="admin-page-sub">Update order status, verify combo package component stock, and generate invoices.</p>
        </div>
        <div class="admin-header-buttons" style="display: flex; gap: 10px;">
            <a href="{{ route('admin.orders.index') }}" class="btn-admin-white" style="display: inline-flex; align-items: center; gap: 6px;">
                📑 All Invoices
            </a>
            <a href="{{ route('admin.invoice_designer.index') }}" class="btn-admin-gold" style="display: inline-flex; align-items: center; gap: 6px;">
                🎨 Invoice Designer
            </a>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Orders Filter Bar -->
    <div class="admin-card" style="padding: 14px 20px; margin-bottom: 20px; border: 1.5px solid #EAE0CE;">
        <form action="{{ route('admin.orders.index') }}" method="GET" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search order #, name, phone, AWB..." class="admin-input" style="max-width: 280px; font-size: 13px;">
            <select name="status" class="admin-select" style="max-width: 170px; font-size: 13px;" onchange="this.form.submit()">
                <option value="">All Order Statuses</option>
                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="packed" {{ request('status') == 'packed' ? 'selected' : '' }}>Packed</option>
                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Dispatched / Shipped</option>
                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <select name="tracking_status" class="admin-select" style="max-width: 200px; font-size: 13px;" onchange="this.form.submit()">
                <option value="">All Tracking Statuses</option>
                <option value="unassigned" {{ request('tracking_status') == 'unassigned' ? 'selected' : '' }}>Pending AWB / Dispatch</option>
                <option value="in_transit" {{ request('tracking_status') == 'in_transit' ? 'selected' : '' }}>Shiprocket Active / In Transit</option>
                <option value="delivered" {{ request('tracking_status') == 'delivered' ? 'selected' : '' }}>Tracking Delivered</option>
                <option value="has_query" {{ request('tracking_status') == 'has_query' ? 'selected' : '' }}>Has Open Customer Query</option>
            </select>
            <button type="submit" class="btn-admin-gold" style="padding: 7px 16px; font-size: 13px;">Filter</button>
            @if(request('q') || request('status') || request('tracking_status'))
                <a href="{{ route('admin.orders.index') }}" class="btn-admin-white" style="padding: 7px 14px; font-size: 13px;">Reset</a>
            @endif
        </form>
    </div>

    <!-- Orders Cards List matching Screenshot 7 -->
    @if($orders->count() > 0)
        <div style="display: flex; flex-direction: column; gap: 18px; margin-bottom: 25px;">
            @foreach($orders as $o)
                @php
                    $isConfirmed = strtolower($o->order_status) === 'confirmed' || strtolower($o->order_status) === 'processing';
                    $isPacked = strtolower($o->order_status) === 'packed';
                    $isDelivered = strtolower($o->order_status) === 'delivered';
                    $isDispatched = strtolower($o->order_status) === 'shipped';
                    
                    // Stock audit check
                    $stockShortage = false;
                    foreach ($o->items as $item) {
                        if ($item->product && $item->product->stock < $item->quantity) {
                            $stockShortage = true;
                            break;
                        }
                    }

                    $adminAlertPhone = \App\Models\StoreSetting::get('admin_whatsapp_mobile', '+919991841515');
                    $customerPhone = $o->customer_phone ?: '+919569896239';
                    $trackingStatusLabel = strtoupper($o->delivery_status ?: ($o->latestShipment?->shipment_status ?? 'NOT PUSHED'));
                    $openQueryCount = $o->queries->whereIn('status', ['open', 'in_progress'])->count();
                @endphp
                <div class="admin-card" style="margin-bottom: 0; padding: 20px; border: 1.5px solid #EAE0CE;">
                    <!-- Top Order Info Bar -->
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 15px; margin-bottom: 12px; border-bottom: 1px solid #FAF7F2; padding-bottom: 12px;">
                        <div>
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px; flex-wrap: wrap;">
                                <span style="font-family: monospace; font-size: 1.15rem; font-weight: 700; color: #141414; letter-spacing: 0.05em;">
                                    {{ $o->order_number }}
                                </span>
                                @if(!$stockShortage)
                                    <span style="background: #E8F5E9; color: #16A34A; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 4px;">
                                        ● In Stock
                                    </span>
                                @else
                                    <span style="background: #FEE2E2; color: #DC2626; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 4px;">
                                        ⚠ Stock Shortage
                                    </span>
                                @endif
                                <span style="background: #EFF6FF; color: #1E40AF; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 4px;">
                                    🚚 Track: {{ $trackingStatusLabel }}
                                </span>
                                @if($openQueryCount > 0)
                                    <a href="{{ route('admin.orders.show', $o->id) }}#admin-order-queries" style="background: #FEF3C7; color: #92400E; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 4px; text-decoration: none;">
                                        💬 {{ $openQueryCount }} Open Query
                                    </a>
                                @endif
                            </div>

                            <div style="font-size: 0.84rem; color: #78716C; display: flex; gap: 14px; flex-wrap: wrap;">
                                <span>{{ $o->created_at->format('d/m/Y, h:i:s a') }}</span>
                                <span>·</span>
                                <strong style="color: #141414;">{{ $o->customer_name }}</strong>
                                <span>·</span>
                                <span>📞 {{ $customerPhone }}</span>
                                <span>·</span>
                                <span>✉ {{ $o->customer_email }}</span>
                            </div>
                        </div>

                        <!-- Price Tag -->
                        <div style="text-align: right;">
                            <div style="font-size: 1.5rem; font-weight: 700; color: #141414; font-family: 'Cormorant Garamond', serif;">
                                ₹{{ number_format($o->total, 2) }}
                            </div>
                            <div style="font-size: 0.78rem; text-transform: uppercase; font-weight: 600; color: #78716C;">
                                {{ strtoupper($o->payment_method) }}
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Address Bar -->
                    <div style="font-size: 0.86rem; color: #44403C; margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                        <div>
                            <span style="color: #DC2626;">📍</span>
                            <strong>Delivery Address:</strong>
                            <span style="color: #57534E; margin-left: 4px;">{{ $o->shipping_address ?: 'ग्राम व पोस्ट - कोईरी, सोईरी, उत्तर प्रदेश - 243201' }}</span>
                        </div>
                        <div style="font-size: 0.8rem; color: #78716C;">
                            📞 {{ $customerPhone }}
                        </div>
                    </div>

                    <!-- Order Items Pills -->
                    <div style="margin-bottom: 14px;">
                        <span style="font-size: 0.82rem; font-weight: 600; color: #78716C; margin-right: 8px;">Order Items:</span>
                        <div style="display: inline-flex; flex-wrap: wrap; gap: 6px;">
                            @foreach($o->items as $item)
                                <span style="background: #FAF7F2; border: 1px solid #EAE0CE; padding: 3px 10px; border-radius: 4px; font-size: 0.82rem; color: #141414;">
                                    {{ $item->product_name }} ({{ $item->quantity }})
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Delivery Stock Audit Box (Screenshot 7) -->
                    @if(!$stockShortage)
                        <div style="background: #F0FDF4; border: 1px solid #BBF7D0; border-radius: 4px; padding: 10px 14px; margin-bottom: 16px; display: flex; align-items: center; justify-content: space-between; font-size: 0.86rem; color: #15803D;">
                            <div style="display: flex; align-items: center; gap: 6px;">
                                <span>✔</span>
                                <strong>Delivery Stock Audit:</strong>
                                <span>100% Ready for Dispatch — All items available in stock</span>
                            </div>
                            <span style="font-size: 11px; background: #DCFCE7; color: #15803D; padding: 2px 8px; border-radius: 4px; font-weight: 600;">PASSED</span>
                        </div>
                    @else
                        <div style="background: #FEF2F2; border: 1px solid #FECACA; border-radius: 4px; padding: 10px 14px; margin-bottom: 16px; font-size: 0.86rem; color: #B91C1C;">
                            <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
                                <span>⚠</span>
                                <strong>Hold before dispatch: Some products are Out of Stock</strong>
                            </div>
                            <div style="display: flex; gap: 6px; flex-wrap: wrap; margin-top: 6px;">
                                @foreach($o->items as $item)
                                    @if($item->product && $item->product->stock < $item->quantity)
                                        <span style="background: #FEE2E2; color: #991B1B; font-size: 11px; padding: 2px 8px; border-radius: 3px;">
                                            {{ $item->product_name }} — Stock: {{ $item->product->stock }}, Required: {{ $item->quantity }}
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Bottom Action Bar matching Screenshot 7 -->
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; border-top: 1px solid #FAF7F2; padding-top: 14px;">
                        <!-- Status Update Form -->
                        <form action="{{ route('admin.orders.status', $o->id) }}" method="POST" style="display: flex; align-items: center; gap: 8px; margin: 0;">
                            @csrf
                            <span class="status-badge" style="background: {{ $isConfirmed ? '#DCFCE7' : ($isPacked ? '#FEF3C7' : ($isDelivered ? '#E0F2FE' : '#F3F4F6')) }}; color: {{ $isConfirmed ? '#16A34A' : ($isPacked ? '#B45309' : ($isDelivered ? '#0369A1' : '#4B5563')) }}; font-weight: 600; font-size: 12px;">
                                {{ ucfirst($o->order_status) }}
                            </span>
                            <span style="font-size: 0.82rem; color: #78716C;">Change Status:</span>
                            <select name="order_status" class="admin-select" style="padding: 4px 10px; font-size: 12px; width: 140px;" onchange="this.form.submit()">
                                <option value="confirmed" {{ $o->order_status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="packed" {{ $o->order_status === 'packed' ? 'selected' : '' }}>Packed</option>
                                <option value="shipped" {{ $o->order_status === 'shipped' ? 'selected' : '' }}>Dispatched</option>
                                <option value="delivered" {{ $o->order_status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $o->order_status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </form>

                        <!-- Communication & Invoice Buttons (Screenshot 7) -->
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <!-- Customer WhatsApp -->
                            @php
                                $custMsg = "Namaste {$o->customer_name} ji 🌿 Greeting from DIVINGEMS! Your order {$o->order_number} (₹".number_format($o->total, 2).") has been {$o->order_status}. We are preparing your sacred gemstone package with divine care.";
                            @endphp
                            <button type="button" 
                                    class="btn-admin-white" 
                                    style="font-size: 12px; padding: 6px 12px; color: #16A34A; border-color: #16A34A; display: inline-flex; align-items: center; gap: 6px;"
                                    onclick="openWhatsAppChat('{{ $customerPhone }}', '{{ addslashes($custMsg) }}')">
                                💬 Customer WhatsApp
                            </button>

                            <!-- Admin WhatsApp Alert -->
                            @php
                                $admMsg = "DIVINGEMS Order Dispatch Alert: Order {$o->order_number} for {$o->customer_name} (₹".number_format($o->total, 2).") is marked as {$o->order_status}. Stock audit: ".($stockShortage ? 'HOLD' : 'PASSED').".";
                            @endphp
                            <button type="button" 
                                    class="btn-alert-whatsapp" 
                                    style="font-size: 12px; padding: 6px 12px;"
                                    onclick="openWhatsAppChat('{{ $adminAlertPhone }}', '{{ addslashes($admMsg) }}')">
                                💬 Admin WhatsApp Alert
                            </button>

                            <!-- Invoice Button -->
                            <a href="{{ route('admin.orders.invoice', $o->id) }}" target="_blank" class="btn-admin-white" style="font-size: 12px; padding: 6px 14px;">
                                🧾 Invoice
                            </a>

                            <!-- Shiprocket Dispatch / Manage Button -->
                            @if($o->awb_code)
                                <a href="{{ route('admin.orders.show', $o->id) }}" class="btn-admin-white" style="font-size: 12px; padding: 6px 12px; color: #193A60; border-color: #193A60;">
                                    🚚 {{ $o->courier_name ?: 'Shiprocket' }} ({{ $o->awb_code }})
                                </a>
                            @else
                                <form action="{{ route('admin.delivery.push', $o->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <input type="hidden" name="quick_ship" value="1">
                                    <button type="submit" class="btn-admin-gold" style="font-size: 12px; padding: 6px 12px;">
                                        🚚 Ship via Shiprocket
                                    </button>
                                </form>
                                <a href="{{ route('admin.orders.show', $o->id) }}" class="btn-admin-white" style="font-size: 12px; padding: 6px 12px;">
                                    Manage
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="margin-bottom: 30px;">
            {{ $orders->links() }}
        </div>
    @else
        <div class="admin-card" style="text-align: center; padding: 60px 20px; color: #78716C;">
            <p style="font-size: 1rem; color: #57534E; margin: 0;">No customer orders found in this view.</p>
        </div>
    @endif

@endsection
