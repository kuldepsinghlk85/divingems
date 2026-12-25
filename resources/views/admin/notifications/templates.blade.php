@extends('layouts.admin')

@section('title', 'Notification Templates — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Notification Templates')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Notification Templates</h1>
            <p class="admin-page-sub">Edit WhatsApp notification templates sent to customers.</p>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Template Category Tabs matching Screenshot 3 -->
    <div style="display: flex; gap: 10px; margin-bottom: 24px; flex-wrap: wrap;">
        <a href="{{ route('admin.templates', ['tab' => 'order_confirmation']) }}" 
           class="btn-admin-white" 
           style="font-size: 13px; padding: 8px 18px; border-radius: 4px; {{ $currentTab === 'order_confirmation' ? 'background: #16A34A; color: #fff; border-color: #16A34A;' : '' }}">
            ✉ ऑर्डर कन्फर्मेशन (Customer)
        </a>
        <a href="{{ route('admin.templates', ['tab' => 'admin_new_order']) }}" 
           class="btn-admin-white" 
           style="font-size: 13px; padding: 8px 18px; border-radius: 4px; {{ $currentTab === 'admin_new_order' ? 'background: #16A34A; color: #fff; border-color: #16A34A;' : '' }}">
            🔔 नया ऑर्डर अलर्ट (Admin)
        </a>
        <a href="{{ route('admin.templates', ['tab' => 'status_update']) }}" 
           class="btn-admin-white" 
           style="font-size: 13px; padding: 8px 18px; border-radius: 4px; {{ $currentTab === 'status_update' ? 'background: #16A34A; color: #fff; border-color: #16A34A;' : '' }}">
            👉 स्टेटस अपडेट
        </a>
        <a href="{{ route('admin.templates', ['tab' => 'delivery_complete']) }}" 
           class="btn-admin-white" 
           style="font-size: 13px; padding: 8px 18px; border-radius: 4px; {{ $currentTab === 'delivery_complete' ? 'background: #16A34A; color: #fff; border-color: #16A34A;' : '' }}">
            🌸 डिलीवरी पूरी
        </a>
        <a href="{{ route('admin.templates', ['tab' => 'custom_message']) }}" 
           class="btn-admin-white" 
           style="font-size: 13px; padding: 8px 18px; border-radius: 4px; {{ $currentTab === 'custom_message' ? 'background: #16A34A; color: #fff; border-color: #16A34A;' : '' }}">
            💬 कस्टम संदेश
        </a>
    </div>

    <!-- 2 Column Editor & Live Preview matching Screenshot 3 -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <!-- Left Column: Message Template Form -->
        <div class="admin-card" style="border: 1.5px solid #EAE0CE;">
            <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 14px; color: #141414;">Message Template</h3>

            <form action="{{ route('admin.templates.update') }}" method="POST" id="templateForm">
                @csrf
                <input type="hidden" name="tab" value="{{ $currentTab }}">

                <div class="admin-form-group">
                    <textarea name="template_content" id="templateContentInput" class="admin-textarea" rows="12" style="font-family: inherit; font-size: 0.92rem; line-height: 1.6;" required oninput="updateLivePreview()">{{ $templates[$currentTab] ?? '' }}</textarea>
                </div>

                <!-- Clickable Variable Tags -->
                <div style="margin-bottom: 20px;">
                    <div style="font-size: 0.78rem; font-weight: 600; color: #78716C; margin-bottom: 8px; text-transform: uppercase;">Click to insert variables:</div>
                    <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                        @php
                            $variables = ['{{name}}', '{{orderId}}', '{{status}}', '{{total}}', '{{items}}', '{{eta}}', '{{phone}}', '{{address}}', '{{payment}}', '{{trackUrl}}'];
                        @endphp
                        @foreach($variables as $var)
                            <button type="button" class="btn-admin-white" style="font-size: 11px; padding: 4px 8px; font-family: monospace; background: #FAF9F6;" onclick="insertVariable('{{ $var }}')">
                                {{ $var }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div style="display: flex; gap: 10px; align-items: center;">
                    <button type="submit" class="btn-admin-gold" style="padding: 10px 20px; font-weight: 600;">
                        Save Changes
                    </button>
                    </form>
                    <form action="{{ route('admin.templates.reset') }}" method="POST" onsubmit="return confirm('Reset this template to system default?');" style="margin: 0;">
                        @csrf
                        <input type="hidden" name="tab" value="{{ $currentTab }}">
                        <button type="submit" class="btn-admin-white" style="padding: 10px 16px;">
                            ↺ Reset to Default
                        </button>
                    </form>
                </div>
        </div>

        <!-- Right Column: Live WhatsApp Preview matching Screenshot 3 -->
        <div class="admin-card" style="border: 1.5px solid #EAE0CE; background: #FFFFFF;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; border-bottom: 1px solid #FAF7F2; padding-bottom: 8px;">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin: 0; color: #141414;">Live Preview (Order DG849102)</h3>
                <span style="font-size: 11px; color: #16A34A; font-weight: 600;">● Real-time Simulation</span>
            </div>

            <!-- WhatsApp Chat Bubble Container -->
            <div style="background: #EFEAE2; background-image: radial-gradient(#D5CFC5 1px, transparent 1px); background-size: 16px 16px; padding: 20px; border-radius: 8px; min-height: 380px;">
                <div style="max-width: 90%; background: #DCF8C6; border-radius: 8px 8px 8px 2px; padding: 14px 16px; box-shadow: 0 1px 2px rgba(0,0,0,0.12); position: relative;">
                    <div id="livePreviewBox" style="font-size: 0.88rem; line-height: 1.6; color: #111; white-space: pre-wrap; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;"></div>
                    <div style="text-align: right; font-size: 0.7rem; color: #667781; margin-top: 6px;">
                        {{ date('h:i A') }} ✓✓
                    </div>
                </div>
            </div>

            <div style="font-size: 0.78rem; color: #78716C; margin-top: 12px; line-height: 1.4;">
                💡 <strong>Dynamic Preview Note:</strong> Variables like <code>@{{name}}</code>, <code>@{{orderId}}</code>, and <code>@{{total}}</code> are replaced with real order values when clicking <em>Customer WhatsApp</em> or <em>Send WhatsApp Reminder</em>.
            </div>
        </div>
    </div>

@verbatim
    <script>
        function insertVariable(variable) {
            const textarea = document.getElementById('templateContentInput');
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            textarea.value = text.substring(0, start) + variable + text.substring(end);
            textarea.focus();
            textarea.selectionStart = textarea.selectionEnd = start + variable.length;
            updateLivePreview();
        }

        function updateLivePreview() {
            const raw = document.getElementById('templateContentInput').value;
            const sampleData = {
                '{{name}}': 'Kisan Kumar (राजेश कुमार)',
                '{{orderId}}': 'DG849102',
                '{{status}}': 'Confirmed (कन्फर्म)',
                '{{total}}': '2589.00',
                '{{items}}': '7 Items (Rudraksha Mala, Sphatik Bracelet, Vastu Pyramid)',
                '{{eta}}': '16/11/2026',
                '{{phone}}': '+91 9194269505',
                '{{address}}': 'Sector 15, Rohini, New Delhi - 110085',
                '{{payment}}': 'COD (Cash on Delivery)',
                '{{trackUrl}}': 'https://divingems.com/track-order?ref=DG849102',
                '{{notes}}': 'Your blessed Rudraksha Mala has been purified in Ganga Jal.'
            };

            let preview = raw;
            for (const [k, v] of Object.entries(sampleData)) {
                preview = preview.split(k).join(v);
            }
            document.getElementById('livePreviewBox').textContent = preview;
        }

        document.addEventListener('DOMContentLoaded', updateLivePreview);
    </script>
@endverbatim

@endsection
