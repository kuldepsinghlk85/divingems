@extends('layouts.admin')

@section('title', 'Subscriptions & Reminders — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Subscriptions & Client Reminders')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Subscriptions & Client Reminders</h1>
            <p class="admin-page-sub">Scheduled crystal care, sacred mala inspections, and lunar cleansing notifications.</p>
        </div>
        <div class="admin-header-buttons">
            <button type="button" class="btn-admin-gold" onclick="toggleAddSubscriptionForm()">
                + Add Client Subscription
            </button>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #FFEBEE; border-left: 3px solid #C62828; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #B71C1C;">
            {{ session('error') }}
        </div>
    @endif

    <!-- 4 Stat Cards matching reference -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 25px;">
        <div class="admin-card" style="margin-bottom: 0; padding: 20px;">
            <div style="font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.08em; color: #78716C; margin-bottom: 6px;">Active Subscriptions</div>
            <div style="font-size: 1.8rem; font-weight: 700; color: #141414;">{{ $activeSubscribers }}</div>
            <div style="font-size: 0.78rem; color: #16A34A; margin-top: 4px;">● Live Care Reminders</div>
        </div>

        <div class="admin-card" style="margin-bottom: 0; padding: 20px; border-left: 3px solid #D4AF37; background: #FFFCF7;">
            <div style="font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.08em; color: #92400E; margin-bottom: 6px;">Due in 7-10 Days</div>
            <div style="font-size: 1.8rem; font-weight: 700; color: #B45309;">{{ $dueInTenDays }}</div>
            <div style="font-size: 0.78rem; color: #92400E; margin-top: 4px;">🔔 Requires Action / Dispatch</div>
        </div>

        <div class="admin-card" style="margin-bottom: 0; padding: 20px;">
            <div style="font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.08em; color: #78716C; margin-bottom: 6px;">Monthly Value</div>
            <div style="font-size: 1.8rem; font-weight: 700; color: #141414;">₹{{ number_format($monthlyValue, 0) }}</div>
            <div style="font-size: 0.78rem; color: #78716C; margin-top: 4px;">Recurring Care & Rituals</div>
        </div>

        <div class="admin-card" style="margin-bottom: 0; padding: 20px;">
            <div style="font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.08em; color: #78716C; margin-bottom: 6px;">Total Registered</div>
            <div style="font-size: 1.8rem; font-weight: 700; color: #141414;">{{ $totalSubscribers }}</div>
            <div style="font-size: 0.78rem; color: #78716C; margin-top: 4px;">All Client Profiles</div>
        </div>
    </div>

    <!-- New Client Subscription Form (Collapsible) -->
    <div id="addSubscriptionFormCard" class="admin-card" style="display: none; border: 1px solid #D4AF37; background: #FAF9F6; margin-bottom: 25px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #EAE0CE; padding-bottom: 10px;">
            <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #141414; margin: 0;">
                + Add Client Subscription & Reminder
            </h3>
            <button type="button" class="btn-admin-white" style="font-size: 11px; padding: 4px 10px;" onclick="toggleAddSubscriptionForm()">✕ Close</button>
        </div>

        <form action="{{ route('admin.subscriptions.reminder.store') }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 15px;">
                <div class="admin-form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                        <label class="admin-label" style="margin: 0;">Customer Name (Hindi)</label>
                        <div style="display: flex; gap: 6px;">
                            <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#subClientHindi', 'hi')">
                                🎤 बोलें
                            </button>
                            <button type="button" class="transliterate-btn" onclick="transformHindiToEnglish('#subClientHindi', '#subClientEng')">
                                🔄 Hindi → English
                            </button>
                        </div>
                    </div>
                    <input type="text" name="customer_name_hindi" id="subClientHindi" class="admin-input" placeholder="e.g. राजेश शर्मा">
                </div>

                <div class="admin-form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                        <label class="admin-label" style="margin: 0;">Customer Name (English) *</label>
                        <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#subClientEng', 'en')">
                            🎤 Voice
                        </button>
                    </div>
                    <input type="text" name="customer_name" id="subClientEng" class="admin-input" placeholder="e.g. Rajesh Sharma" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 15px;">
                <div class="admin-form-group">
                    <label class="admin-label">WhatsApp Phone Number *</label>
                    <input type="text" name="phone" class="admin-input" placeholder="e.g. +91 98765 43210" required>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Email Address *</label>
                    <input type="email" name="email" class="admin-input" placeholder="e.g. rajesh@example.com" required>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">City / Delivery Location</label>
                    <input type="text" name="location" class="admin-input" placeholder="e.g. Sector 15, Rohini, New Delhi">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 20px; margin-bottom: 15px;">
                <div class="admin-form-group">
                    <label class="admin-label">Care Plan / Ritual Name *</label>
                    <input type="text" name="plan_name" class="admin-input" placeholder="e.g. Rudraksha Mala Cleansing & Inspection" required>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Reminder Category *</label>
                    <select name="reminder_type" class="admin-select">
                        <option value="care_routine">Care & Restringing</option>
                        <option value="lunar_cleansing">Lunar (Purnima) Cleansing</option>
                        <option value="astrology_renewal">Astrological Renewal</option>
                        <option value="festival_puja">Festival Puja Blessing</option>
                    </select>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Frequency *</label>
                    <select name="frequency" class="admin-select">
                        <option value="monthly">Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="bi_monthly">Bi-Monthly</option>
                        <option value="yearly">Yearly</option>
                        <option value="seasonal">Seasonal</option>
                    </select>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Amount (₹)</label>
                    <input type="number" step="0.01" name="amount" class="admin-input" placeholder="1499.00">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; margin-bottom: 15px;">
                <div class="admin-form-group">
                    <label class="admin-label">Next Reminder Date</label>
                    <input type="date" name="next_reminder_at" class="admin-input" value="{{ date('Y-m-d', strtotime('+8 days')) }}">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Special Notes / Gemstone Details</label>
                    <input type="text" name="notes" class="admin-input" placeholder="e.g. 5 Mukhi Nepali Rudraksha Mala string inspection">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="btn-admin-white" onclick="toggleAddSubscriptionForm()">Cancel</button>
                <button type="submit" class="btn-admin-gold">Save Client Subscription</button>
            </div>
        </form>
    </div>

    <!-- Filter Tabs & Search Bar (Screenshot 2) -->
    <div class="admin-card" style="margin-bottom: 20px; padding: 14px 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <a href="{{ route('admin.subscriptions', ['tab' => 'due_soon']) }}" 
                   class="btn-admin-white {{ $tab === 'due_soon' ? 'active-tab' : '' }}" 
                   style="font-size: 13px; padding: 6px 14px; {{ $tab === 'due_soon' ? 'background: #141414; color: #D4AF37; border-color: #141414;' : '' }}">
                    🔔 Due in 7-10 Days ({{ $dueInTenDays }})
                </a>
                <a href="{{ route('admin.subscriptions', ['tab' => 'all']) }}" 
                   class="btn-admin-white {{ $tab === 'all' ? 'active-tab' : '' }}"
                   style="font-size: 13px; padding: 6px 14px; {{ $tab === 'all' ? 'background: #141414; color: #D4AF37; border-color: #141414;' : '' }}">
                    All Subscribers ({{ $totalSubscribers }})
                </a>
                <a href="{{ route('admin.subscriptions', ['tab' => 'active']) }}" 
                   class="btn-admin-white {{ $tab === 'active' ? 'active-tab' : '' }}"
                   style="font-size: 13px; padding: 6px 14px; {{ $tab === 'active' ? 'background: #141414; color: #D4AF37; border-color: #141414;' : '' }}">
                    Active ({{ $activeSubscribers }})
                </a>
                <a href="{{ route('admin.subscriptions', ['tab' => 'paused']) }}" 
                   class="btn-admin-white {{ $tab === 'paused' ? 'active-tab' : '' }}"
                   style="font-size: 13px; padding: 6px 14px; {{ $tab === 'paused' ? 'background: #141414; color: #D4AF37; border-color: #141414;' : '' }}">
                    Paused ({{ $totalSubscribers - $activeSubscribers }})
                </a>
            </div>

            <!-- Search -->
            <form action="{{ route('admin.subscriptions') }}" method="GET" style="display: flex; gap: 8px;">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <input type="text" name="search" value="{{ $search }}" class="admin-input" placeholder="Search name, phone, city..." style="width: 240px; padding: 6px 12px; font-size: 13px;">
                <button type="submit" class="btn-admin-gold" style="font-size: 12px; padding: 6px 12px;">Search</button>
                @if($search)
                    <a href="{{ route('admin.subscriptions', ['tab' => $tab]) }}" class="btn-admin-white" style="font-size: 12px; padding: 6px 10px;">Clear</a>
                @endif
            </form>
        </div>
    </div>

    <!-- Subscriber Cards Grid -->
    @if($reminders->count() > 0)
        <div style="display: flex; flex-direction: column; gap: 15px; margin-bottom: 25px;">
            @foreach($reminders as $item)
                @php
                    $daysRemaining = $item->next_reminder_at ? now()->diffInDays($item->next_reminder_at, false) : null;
                    $isDueSoon = ($daysRemaining !== null && $daysRemaining >= 0 && $daysRemaining <= 10 && $item->is_active);
                @endphp
                <div class="admin-card" style="margin-bottom: 0; padding: 18px 22px; border-left: 4px solid {{ $isDueSoon ? '#D4AF37' : ($item->is_active ? '#16A34A' : '#9CA3AF') }};">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 15px; margin-bottom: 12px;">
                        <div>
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.35rem; color: #141414; margin: 0;">
                                    {{ $item->customer_name }}
                                </h3>
                                @if($item->customer_name_hindi)
                                    <span style="font-size: 0.92rem; color: #78716C; font-weight: 500;">
                                        ({{ $item->customer_name_hindi }})
                                    </span>
                                @endif

                                @if(!$item->is_active)
                                    <span class="status-badge" style="background: #F3F4F6; color: #6B7280; font-size: 11px;">PAUSED</span>
                                @elseif($isDueSoon)
                                    <span class="status-badge" style="background: #FEF3C7; color: #92400E; font-size: 11px; font-weight: 600;">
                                        🔔 DUE IN {{ ceil($daysRemaining) }} DAYS
                                    </span>
                                @else
                                    <span class="status-badge status-delivered" style="font-size: 11px;">ACTIVE</span>
                                @endif
                            </div>

                            <div style="font-size: 0.85rem; color: #78716C; display: flex; gap: 15px; flex-wrap: wrap;">
                                @if($item->location)
                                    <span>📍 {{ $item->location }}</span>
                                @endif
                                @if($item->phone)
                                    <span>📞 {{ $item->phone }}</span>
                                @endif
                                <span>✉ {{ $item->email }}</span>
                            </div>
                        </div>

                        <!-- Price Tag -->
                        <div style="text-align: right;">
                            <div style="font-size: 1.25rem; font-weight: 700; color: #141414;">
                                ₹{{ number_format($item->amount, 2) }}
                            </div>
                            <div style="font-size: 0.76rem; text-transform: uppercase; color: #78716C;">
                                {{ ucfirst($item->frequency) }} Care
                            </div>
                        </div>
                    </div>

                    <!-- Middle Detail Row -->
                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 15px; background: #FAF9F6; padding: 12px 16px; border-radius: 4px; margin-bottom: 14px; font-size: 0.88rem;">
                        <div>
                            <strong style="color: #141414;">📿 Plan & Inclusions:</strong>
                            <span style="color: #44403C; margin-left: 6px;">{{ $item->plan_name ?: ucwords(str_replace('_', ' ', $item->reminder_type)) }}</span>
                            @if($item->notes)
                                <p style="font-size: 0.8rem; color: #78716C; margin: 4px 0 0 0;">{{ $item->notes }}</p>
                            @endif
                        </div>
                        <div>
                            <strong style="color: #141414;">🗓 Scheduled Date:</strong>
                            <span style="color: #44403C; margin-left: 6px;">
                                {{ $item->next_reminder_at ? $item->next_reminder_at->format('M d, Y') : 'Pending Schedule' }}
                            </span>
                            @if($daysRemaining !== null)
                                <div style="font-size: 0.8rem; color: {{ $isDueSoon ? '#B45309' : '#78716C' }}; margin-top: 2px;">
                                    {{ $daysRemaining >= 0 ? "in {$daysRemaining} days" : abs($daysRemaining)." days overdue" }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Bottom Action Bar with WhatsApp Messenger (Screenshot 2) -->
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <!-- Direct Chat on WhatsApp -->
                            <button type="button" 
                                    class="btn-admin-white" 
                                    style="font-size: 12px; padding: 6px 12px; display: inline-flex; align-items: center; gap: 6px;"
                                    onclick="openWhatsAppChat('{{ $item->phone }}', 'Namaste {{ $item->customer_name }} ji, greeting from DIVINGEMS! We are following up regarding your ritual and crystal care subscription.')">
                                💬 WhatsApp Chat
                            </button>

                            <!-- Send WhatsApp Reminder with pre-filled message -->
                            @php
                                $reminderMsg = "Namaste {$item->customer_name} ji, this is a gentle update from DIVINGEMS regarding your {$item->plan_name}. Your upcoming ritual / care cycle is scheduled for ".($item->next_reminder_at ? $item->next_reminder_at->format('d M Y') : 'this month').". Please let us know if you require Ganga Jal purification, restringing, or delivery assistance.";
                            @endphp
                            <button type="button" 
                                    class="btn-alert-whatsapp" 
                                    style="font-size: 12px; padding: 6px 14px; text-decoration: none;"
                                    onclick="openWhatsAppChat('{{ $item->phone }}', '{{ addslashes($reminderMsg) }}')">
                                🟢 Send WhatsApp Reminder
                            </button>
                        </div>

                        <!-- Status Toggle (Pause / Resume) -->
                        <form action="{{ route('admin.subscriptions.reminder.toggle', $item->id) }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="btn-admin-white" style="font-size: 12px; padding: 6px 12px; color: {{ $item->is_active ? '#DC2626' : '#16A34A' }};">
                                {{ $item->is_active ? '⏸ Pause Subscription' : '▶ Resume Subscription' }}
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="margin-bottom: 30px;">
            {{ $reminders->links() }}
        </div>
    @else
        <div class="admin-card" style="text-align: center; padding: 40px; color: #78716C; margin-bottom: 25px;">
            <p style="font-size: 1.1rem; margin-bottom: 10px;">No client subscriptions found in this view.</p>
            <button type="button" class="btn-admin-gold" onclick="toggleAddSubscriptionForm()">+ Add First Subscription</button>
        </div>
    @endif

    <!-- System Safety & Channel Configuration (Strict Compliance) -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-top: 20px;">
        <div class="admin-card">
            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 14px; border-bottom: 1px solid #E8E5DF; padding-bottom: 8px;">
                Daemon Service Status
            </h2>
            <form action="{{ route('admin.subscriptions.update') }}" method="POST">
                @csrf
                <div style="margin-bottom: 16px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; background: #FAF9F6; border: 1px solid #E8E5DF; border-radius: 4px; margin-bottom: 12px;">
                        <div>
                            <strong>Automated Daemon:</strong>
                            @if($serviceEnabled)
                                <span class="status-badge status-delivered" style="margin-left: 8px;">ENABLED</span>
                            @else
                                <span class="status-badge status-cancelled" style="margin-left: 8px;">DISABLED / SAFE-LOCKED</span>
                            @endif
                        </div>
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" name="subscription_service_enabled" value="1" {{ $serviceEnabled ? 'checked' : '' }}>
                            <span style="font-size: 0.88rem; font-weight: 500;">Enable</span>
                        </label>
                    </div>

                    <div style="font-size: 0.82rem; color: #7A7670; line-height: 1.5;">
                        <p><strong>Configured Delivery Channels:</strong></p>
                        <ul style="padding-left: 20px; margin-top: 4px;">
                            <li>Email (SMTP) Channel: 
                                @if($emailChannelConfigured)
                                    <span style="color: #2E7D32;">✓ Configured</span>
                                @else
                                    <span style="color: #C62828;">✗ Not Configured</span>
                                @endif
                            </li>
                            <li>SMS / WhatsApp Gateway: 
                                @if($smsChannelConfigured)
                                    <span style="color: #2E7D32;">✓ Configured</span>
                                @else
                                    <span style="color: #C62828;">✗ Not Configured (Direct WhatsApp Web available)</span>
                                @endif
                            </li>
                        </ul>
                    </div>
                </div>

                <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 10px;">
                    Update Daemon Status
                </button>
            </form>
        </div>

        <div class="admin-card">
            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 14px; border-bottom: 1px solid #E8E5DF; padding-bottom: 8px;">
                Automated Care Rules
            </h2>
            <div style="display: flex; flex-direction: column; gap: 10px; font-size: 0.86rem;">
                <div style="border: 1px solid #E8E5DF; padding: 10px 14px; border-radius: 4px; background: #FAF9F6;">
                    <strong>Lunar Cleansing Alert (Purnima)</strong>
                    <p style="font-size: 0.8rem; color: #7A7670; margin-top: 2px;">24 hours prior to Full Moon for raw crystal salt & moonlight bathing.</p>
                </div>
                <div style="border: 1px solid #E8E5DF; padding: 10px 14px; border-radius: 4px; background: #FAF9F6;">
                    <strong>Annual String & Threading Inspection</strong>
                    <p style="font-size: 0.8rem; color: #7A7670; margin-top: 2px;">Notifies patrons 11 months post-delivery for complimentary restringing.</p>
                </div>
                <div style="border: 1px solid #E8E5DF; padding: 10px 14px; border-radius: 4px; background: #FAF9F6;">
                    <strong>Solar & Zodiac Transit Notification</strong>
                    <p style="font-size: 0.8rem; color: #7A7670; margin-top: 2px;">Personalized planetary shift notifications based on patron's registered zodiac sign.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleAddSubscriptionForm() {
            const card = document.getElementById('addSubscriptionFormCard');
            if (card.style.display === 'none' || card.style.display === '') {
                card.style.display = 'block';
                card.scrollIntoView({ behavior: 'smooth' });
            } else {
                card.style.display = 'none';
            }
        }
    </script>

@endsection
