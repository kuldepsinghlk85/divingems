@extends('layouts.admin')

@section('title', 'Order Notifications — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Order Notifications')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Order Notifications</h1>
            <p class="admin-page-sub">Notifications for new orders and status updates.</p>
        </div>
        <div class="admin-header-buttons" style="display: flex; gap: 10px;">
            <form action="{{ route('admin.notifications.read_all') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-admin-white" style="display: inline-flex; align-items: center; gap: 6px;">
                    ✓ Mark All as Read
                </button>
            </form>
            <form action="{{ route('admin.notifications.clear') }}" method="POST" onsubmit="return confirm('Clear all notifications?');" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-admin-white" style="display: inline-flex; align-items: center; gap: 6px; color: #DC2626;">
                    🗑 Clear All
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Preferences & Admin WhatsApp Alert Mobile Bar matching Screenshot 5 -->
    <div class="admin-card" style="border: 1.5px solid #EAE0CE; padding: 18px 22px; margin-bottom: 25px; background: #FAF9F6;">
        <form action="{{ route('admin.notifications.settings') }}" method="POST">
            @csrf
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; margin-bottom: 14px;">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; cursor: pointer;">
                    <input type="checkbox" name="sound_enabled" value="1" {{ $soundEnabled ? 'checked' : '' }}>
                    <span>🔊 Play sound on new order</span>
                </label>

                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; cursor: pointer;">
                    <input type="checkbox" name="browser_enabled" value="1" {{ $browserEnabled ? 'checked' : '' }}>
                    <span>🖥 Browser Notifications</span>
                </label>

                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; cursor: pointer;">
                    <input type="checkbox" name="whatsapp_alert_enabled" value="1" {{ $whatsappAlertEnabled ? 'checked' : '' }}>
                    <span>💬 Show WhatsApp Alert Button</span>
                </label>
            </div>

            <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap; border-top: 1px solid #EAE0CE; padding-top: 12px;">
                <div style="display: flex; align-items: center; gap: 6px; font-size: 0.88rem; color: #141414; font-weight: 500;">
                    <span>📞 Admin WhatsApp Alert Mobile Number:</span>
                    <span style="font-size: 0.8rem; color: #78716C; font-weight: normal;">(Automatic ping will be sent to this number when a new order arrives)</span>
                </div>
                <div style="display: flex; gap: 8px; flex: 1; max-width: 400px;">
                    <input type="text" name="admin_phone" value="{{ $adminPhone }}" class="admin-input" placeholder="+91 99918 41515" style="padding: 6px 12px; font-size: 0.9rem;">
                    <button type="submit" class="btn-admin-gold" style="font-size: 0.84rem; padding: 6px 16px;">
                        Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Notification Cards List matching Screenshot 5 -->
    @if($notifications->count() > 0)
        <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 25px;">
            @foreach($notifications as $item)
                @php
                    $isNew = !$item->is_read;
                    $phone = $item->customer_phone ?: '+919569896239';
                    $orderNum = $item->order_number ?: 'DG849102';
                    $amount = $item->amount ? number_format($item->amount, 0) : '2,589';
                @endphp
                <div class="admin-card" style="margin-bottom: 0; padding: 14px 20px; border-left: 4px solid {{ $isNew ? '#16A34A' : '#D1D5DB' }}; background: {{ $isNew ? '#FFFFFF' : '#FAF9F6' }}; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <!-- Bell Icon with Pulse -->
                        <div style="width: 38px; height: 38px; border-radius: 50%; background: {{ $isNew ? '#DCFCE7' : '#F3F4F6' }}; color: {{ $isNew ? '#16A34A' : '#9CA3AF' }}; display: flex; align-items: center; justify-content: center; position: relative;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                            @if($isNew)
                                <span style="position: absolute; top: 0; right: 0; width: 9px; height: 9px; border-radius: 50%; background: #EF4444; border: 2px solid #fff;"></span>
                            @endif
                        </div>

                        <div>
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 3px;">
                                <strong style="font-size: 0.98rem; color: #141414;">{{ $item->title }}</strong>
                                @if($isNew)
                                    <span style="background: #FEF3C7; color: #B45309; font-size: 10px; font-weight: 700; padding: 1px 6px; border-radius: 4px; text-transform: uppercase;">NEW</span>
                                @endif
                            </div>
                            <div style="font-size: 0.82rem; color: #78716C;">
                                {{ $item->customer_name ?: 'Valued Patron' }} · {{ $phone }} · {{ $item->items_count ?? 1 }} Item(s) · {{ $item->payment_method ?? 'COD' }} · {{ $item->created_at->format('d/m/Y, h:i:s a') }}
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <!-- Admin WhatsApp Ping -->
                        <button type="button" 
                                class="btn-alert-whatsapp" 
                                style="font-size: 12px; padding: 6px 12px; border-radius: 4px;"
                                onclick="openWhatsAppChat('{{ $adminPhone }}', 'DIVINGEMS Admin Alert: New order {{ $orderNum }} received from {{ $item->customer_name }} for ₹{{ $amount }}. Mode: {{ $item->payment_method ?? 'COD' }}.')">
                            💬 Admin WhatsApp Ping
                        </button>

                        <!-- Customer WhatsApp -->
                        <button type="button" 
                                class="btn-admin-white" 
                                style="font-size: 12px; padding: 6px 12px; border-radius: 4px; color: #16A34A; border-color: #16A34A;"
                                onclick="openWhatsAppChat('{{ $phone }}', 'Namaste {{ $item->customer_name }} ji 🌿 Your DIVINGEMS order {{ $orderNum }} (₹{{ $amount }}) has been received and is being prepared for dispatch.')">
                            💬 Customer WhatsApp
                        </button>

                        <span style="font-size: 11px; color: #78716C; padding: 4px 8px;">
                            {{ $isNew ? 'Unread' : 'Read' }}
                        </span>

                        <a href="{{ route('admin.orders.index') }}" class="btn-admin-white" style="font-size: 12px; padding: 6px 12px; border-radius: 4px;">
                            🧾 Invoice
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="margin-bottom: 30px;">
            {{ $notifications->links() }}
        </div>
    @else
        <div class="admin-card" style="text-align: center; padding: 60px 20px; color: #78716C;">
            <p style="font-size: 1rem; color: #57534E; margin: 0;">No order notifications right now.</p>
        </div>
    @endif

@endsection
