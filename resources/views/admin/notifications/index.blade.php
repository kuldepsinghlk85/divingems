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

    <!-- Preferences, Admin Email & WhatsApp Automation Gateway -->
    <div class="admin-card" style="border: 1.5px solid #D4AF37; padding: 20px 24px; margin-bottom: 22px; background: #FFFDF9;">
        <form action="{{ route('admin.notifications.settings') }}" method="POST">
            @csrf
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #EAE0CE; padding-bottom: 10px; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                <div>
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.35rem; margin: 0; color: #141414;">
                        💬 Order WhatsApp &amp; Email Automation Settings
                    </h3>
                    <div style="font-size: 0.78rem; color: #78716C;">
                        Active Mailer: <strong>{{ strtoupper($mailMailer ?? 'log') }}</strong>
                        @if(($mailMailer ?? 'log') === 'log')
                            (Emails saved in <code>storage/logs/laravel.log</code> — configure SMTP in <code>.env</code> for live inbox delivery)
                        @endif
                    </div>
                </div>
                <a href="{{ route('admin.templates', ['tab' => 'order_confirmation']) }}" class="btn-admin-white" style="font-size: 0.8rem; padding: 5px 12px;">
                    ✏ Edit Message Templates
                </a>
            </div>

            <!-- Channel Toggles -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; margin-bottom: 18px;">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.86rem; cursor: pointer;">
                    <input type="checkbox" name="order_whatsapp_customer_enabled" value="1" {{ ($customerWaEnabled ?? true) ? 'checked' : '' }}>
                    <span>💬 Customer WhatsApp Confirmation</span>
                </label>
                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.86rem; cursor: pointer;">
                    <input type="checkbox" name="order_whatsapp_admin_enabled" value="1" {{ ($adminWaEnabled ?? true) ? 'checked' : '' }}>
                    <span>🔔 Admin WhatsApp New-Order Alert</span>
                </label>
                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.86rem; cursor: pointer;">
                    <input type="checkbox" name="order_email_customer_enabled" value="1" {{ ($customerEmailEnabled ?? true) ? 'checked' : '' }}>
                    <span>✉ Customer Email Order Copy</span>
                </label>
                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.86rem; cursor: pointer;">
                    <input type="checkbox" name="order_email_admin_enabled" value="1" {{ ($adminEmailEnabled ?? true) ? 'checked' : '' }}>
                    <span>📨 Admin Email Order Copy</span>
                </label>
                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.86rem; cursor: pointer;">
                    <input type="checkbox" name="sound_enabled" value="1" {{ $soundEnabled ? 'checked' : '' }}>
                    <span>🔊 Play sound on new order</span>
                </label>
                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.86rem; cursor: pointer;">
                    <input type="checkbox" name="browser_enabled" value="1" {{ $browserEnabled ? 'checked' : '' }}>
                    <span>🖥 Browser Notifications</span>
                </label>
                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.86rem; cursor: pointer;">
                    <input type="checkbox" name="whatsapp_alert_enabled" value="1" {{ $whatsappAlertEnabled ? 'checked' : '' }}>
                    <span>📲 Show WhatsApp Alert Button</span>
                </label>
            </div>

            <!-- Admin Recipients -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px; border-top: 1px solid #EAE0CE; padding-top: 14px; margin-bottom: 14px;">
                <div class="admin-form-group" style="margin: 0;">
                    <label class="admin-label">Admin WhatsApp Mobile Number</label>
                    <input type="text" name="admin_phone" value="{{ $adminPhone }}" class="admin-input" placeholder="+919194269505">
                </div>
                <div class="admin-form-group" style="margin: 0;">
                    <label class="admin-label">Admin Order Notification Email</label>
                    <input type="email" name="admin_notification_email" value="{{ $adminEmail ?? 'divingems@gmail.com' }}" class="admin-input" placeholder="divingems@gmail.com">
                </div>
                <div class="admin-form-group" style="margin: 0;">
                    <label class="admin-label">WhatsApp Delivery Mode</label>
                    <select name="whatsapp_provider" id="waProviderSelect" class="admin-select" onchange="toggleWaProviderFields()">
                        <option value="manual" {{ ($waProvider ?? 'manual') === 'manual' ? 'selected' : '' }}>Manual 1-Click (wa.me Links)</option>
                        <option value="meta_cloud" {{ ($waProvider ?? 'manual') === 'meta_cloud' ? 'selected' : '' }}>Auto: Meta WhatsApp Cloud API</option>
                        <option value="webhook" {{ ($waProvider ?? 'manual') === 'webhook' ? 'selected' : '' }}>Auto: Custom Gateway / Webhook POST</option>
                    </select>
                </div>
            </div>

            <!-- Meta Cloud API Fields -->
            <div id="waMetaFields" style="display: {{ ($waProvider ?? 'manual') === 'meta_cloud' ? 'grid' : 'none' }}; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; background: #FAF7F2; border: 1px dashed #D4AF37; padding: 12px; border-radius: 5px; margin-bottom: 14px;">
                <div class="admin-form-group" style="margin: 0;">
                    <label class="admin-label">Meta Phone Number ID</label>
                    <input type="text" name="whatsapp_meta_phone_id" value="{{ $waMetaPhoneId ?? '' }}" class="admin-input" placeholder="e.g. 123456789012345">
                </div>
                <div class="admin-form-group" style="margin: 0;">
                    <label class="admin-label">Meta Access Token {{ !empty($waMetaToken) ? '(Saved — leave blank to keep)' : '' }}</label>
                    <input type="password" name="whatsapp_meta_token" value="" class="admin-input" placeholder="EAAG...">
                </div>
                <div class="admin-form-group" style="margin: 0;">
                    <label class="admin-label">Graph API Version</label>
                    <input type="text" name="whatsapp_meta_version" value="{{ $waMetaVersion ?? 'v21.0' }}" class="admin-input" placeholder="v21.0">
                </div>
            </div>

            <!-- Custom Webhook Fields -->
            <div id="waWebhookFields" style="display: {{ ($waProvider ?? 'manual') === 'webhook' ? 'grid' : 'none' }}; grid-template-columns: 2fr 1fr; gap: 12px; background: #FAF7F2; border: 1px dashed #D4AF37; padding: 12px; border-radius: 5px; margin-bottom: 14px;">
                <div class="admin-form-group" style="margin: 0;">
                    <label class="admin-label">WhatsApp Gateway Webhook URL (POST JSON)</label>
                    <input type="url" name="whatsapp_webhook_url" value="{{ $waWebhookUrl ?? '' }}" class="admin-input" placeholder="https://your-gateway.example.com/send">
                </div>
                <div class="admin-form-group" style="margin: 0;">
                    <label class="admin-label">Bearer Token (Optional) {{ !empty($waWebhookToken) ? '(Saved)' : '' }}</label>
                    <input type="password" name="whatsapp_webhook_token" value="" class="admin-input" placeholder="Optional API token">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end;">
                <button type="submit" class="btn-admin-gold" style="padding: 8px 22px; font-weight: 700;">
                    💾 Save Notification Settings
                </button>
            </div>
        </form>

        <!-- Test Notification Bar -->
        <form action="{{ route('admin.notifications.test') }}" method="POST" style="border-top: 1px solid #EAE0CE; margin-top: 16px; padding-top: 14px; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            @csrf
            <span style="font-size: 0.84rem; font-weight: 700; color: #5C5449;">🧪 Test Alert:</span>
            <input type="email" name="test_email" value="{{ $adminEmail ?? 'divingems@gmail.com' }}" class="admin-input" style="max-width: 240px; padding: 6px 10px; font-size: 0.84rem;" placeholder="Test email">
            <input type="text" name="test_phone" value="{{ $adminPhone }}" class="admin-input" style="max-width: 180px; padding: 6px 10px; font-size: 0.84rem;" placeholder="Test mobile">
            <button type="submit" class="btn-admin-white" style="padding: 6px 14px; font-size: 0.84rem; font-weight: 600;">
                Send Test Email &amp; WhatsApp
            </button>
        </form>
    </div>

    <script>
        function toggleWaProviderFields() {
            const val = document.getElementById('waProviderSelect')?.value || 'manual';
            document.getElementById('waMetaFields').style.display = val === 'meta_cloud' ? 'grid' : 'none';
            document.getElementById('waWebhookFields').style.display = val === 'webhook' ? 'grid' : 'none';
        }
    </script>

    <!-- Notification Cards List matching Screenshot 5 -->
    @if($notifications->count() > 0)
        <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 25px;">
            @foreach($notifications as $item)
                @php
                    $isNew = !$item->is_read;
                    $phone = $item->customer_phone ?: '+919194269505';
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
