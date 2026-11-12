@extends('layouts.admin')

@section('title', 'Subscriptions & Reminders — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Subscriptions')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Automated Subscriptions & Ritual Reminders</h1>
            <p class="admin-page-sub">Configure scheduled cleansing reminders, zodiac transit advisories, and seasonal maintenance alerts.</p>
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

    <!-- Strict Notice Banner -->
    <div style="background: #FFF9ED; border-left: 3px solid #A67C37; padding: 16px 20px; margin-bottom: 25px; border-radius: 2px;">
        <h4 style="font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; color: #141414; margin-bottom: 6px;">
            Delivery Channel Configuration Required
        </h4>
        <p style="font-size: 0.86rem; color: #694C12; line-height: 1.5; margin: 0;">
            In accordance with system security and compliance guidelines, the automated notification & reminder daemon is <strong>strictly disabled by default</strong>. It cannot be activated until verified SMTP/Email or SMS gateway credentials have been saved and validated. Unconnected channels will never falsely simulate live transmissions.
        </p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
        <!-- Status & Activation -->
        <div class="admin-card">
            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px; border-bottom: 1px solid #E8E5DF; padding-bottom: 10px;">Module Activation</h2>

            <form action="{{ route('admin.subscriptions.update') }}" method="POST">
                @csrf
                <div style="margin-bottom: 20px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; background: #FAF9F6; border: 1px solid #E8E5DF; border-radius: 4px; margin-bottom: 16px;">
                        <div>
                            <strong>Service Status:</strong>
                            @if($serviceEnabled)
                                <span class="status-badge status-delivered" style="margin-left: 8px;">ENABLED</span>
                            @else
                                <span class="status-badge status-cancelled" style="margin-left: 8px;">DISABLED / SAFE-LOCKED</span>
                            @endif
                        </div>
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" name="subscription_service_enabled" value="1" {{ $serviceEnabled ? 'checked' : '' }}>
                            <span style="font-size: 0.88rem; font-weight: 500;">Enable Service</span>
                        </label>
                    </div>

                    <div style="font-size: 0.82rem; color: #7A7670; line-height: 1.5;">
                        <p><strong>Channel Verification:</strong></p>
                        <ul style="padding-left: 20px; margin-top: 6px;">
                            <li>Email (SMTP) Channel: 
                                @if($emailChannelConfigured)
                                    <span style="color: #2E7D32;">✓ Configured</span>
                                @else
                                    <span style="color: #C62828;">✗ Not Configured (Disabled)</span>
                                @endif
                            </li>
                            <li>SMS (Twilio / Gupshup) Channel: 
                                @if($smsChannelConfigured)
                                    <span style="color: #2E7D32;">✓ Configured</span>
                                @else
                                    <span style="color: #C62828;">✗ Not Configured (Disabled)</span>
                                @endif
                            </li>
                        </ul>
                    </div>
                </div>

                <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 12px;">
                    Update Subscription Status
                </button>
            </form>
        </div>

        <!-- Available Reminder Types -->
        <div class="admin-card">
            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px; border-bottom: 1px solid #E8E5DF; padding-bottom: 10px;">Available Reminder Rules</h2>
            <div style="display: flex; flex-direction: column; gap: 14px; font-size: 0.88rem;">
                <div style="border: 1px solid #E8E5DF; padding: 12px; border-radius: 4px; background: #fff;">
                    <strong>Lunar Cleansing Alert</strong>
                    <p style="font-size: 0.8rem; color: #7A7670; margin-top: 4px;">Notifies owners of raw and natural crystals 24 hours prior to Full Moon for ritual salt & moonlight cleansing.</p>
                </div>
                <div style="border: 1px solid #E8E5DF; padding: 12px; border-radius: 4px; background: #fff;">
                    <strong>Annual String & Threading Inspection</strong>
                    <p style="font-size: 0.8rem; color: #7A7670; margin-top: 4px;">Sends complimentary restringing & prong security inspection notices 11 months post-delivery.</p>
                </div>
                <div style="border: 1px solid #E8E5DF; padding: 12px; border-radius: 4px; background: #fff;">
                    <strong>Solar & Zodiac Transit Notification</strong>
                    <p style="font-size: 0.8rem; color: #7A7670; margin-top: 4px;">Personalized planetary shift insights based on the patron's registered zodiac sign.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Reminders List -->
    <div class="admin-card">
        <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px;">Scheduled Client Reminders ({{ $reminders->total() }})</h2>

        @if($reminders->count() > 0)
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Customer / Recipient</th>
                        <th>Reminder Type</th>
                        <th>Frequency</th>
                        <th>Scheduled Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reminders as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->customer_name }}</strong><br>
                                <small style="color: #7A7670;">{{ $item->email }} {{ $item->phone ? '· '.$item->phone : '' }}</small>
                            </td>
                            <td>{{ ucwords(str_replace('_', ' ', $item->reminder_type)) }}</td>
                            <td>{{ ucfirst($item->frequency) }}</td>
                            <td>{{ $item->next_reminder_at ? $item->next_reminder_at->format('M d, Y') : 'Pending Rule' }}</td>
                            <td>
                                @if($item->is_active)
                                    <span class="status-badge status-delivered">ACTIVE</span>
                                @else
                                    <span class="status-badge status-cancelled">DISABLED</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="margin-top: 20px;">
                {{ $reminders->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 40px; color: #7A7670;">
                <p>No reminders scheduled in the queue.</p>
            </div>
        @endif
    </div>

@endsection
