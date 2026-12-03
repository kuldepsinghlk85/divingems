@extends('layouts.admin')

@section('title', $client->name . ' — Client 360° Profile — DIVINGEMS Admin')
@section('breadcrumb', 'Clients / ' . $client->name)

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">{{ $client->name }}</h1>
            <p class="admin-page-sub">📱 {{ $client->phone ?: 'No Mobile' }} &bull; {{ $client->email ?: 'No Email' }} &bull; Profile Completeness: <strong>{{ $client->profile_completion }}%</strong></p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('admin.clients.index') }}" class="btn-admin-white">← Back to Clients</a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 24px; align-items: flex-start;">
        <!-- Left: Orders + Tracking + Order Queries + Saved Addresses -->
        <div style="display: flex; flex-direction: column; gap: 22px;">
            <!-- Client Orders & Tracking Status -->
            <div class="admin-card">
                <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.45rem; margin-bottom: 14px;">Client Orders & Live Tracking Status ({{ $orders->count() }})</h2>
                @if($orders->count() > 0)
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Order Status</th>
                                <th>Tracking Status / AWB</th>
                                <th>Total</th>
                                <th style="text-align: right;">Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $o)
                                <tr>
                                    <td>
                                        <strong style="font-family: monospace; color: #7D561F;">{{ $o->order_number }}</strong>
                                        <div style="font-size: 0.74rem; color: #78716C;">{{ $o->created_at->format('d M Y') }}</div>
                                    </td>
                                    <td><span class="status-pill status-{{ strtolower($o->order_status) }}">{{ ucfirst($o->order_status) }}</span></td>
                                    <td style="font-size: 0.8rem;">
                                        <strong>{{ strtoupper($o->delivery_status ?: ($o->forwardShipment?->shipment_status ?? 'PENDING PUSH')) }}</strong>
                                        @if($o->awb_code)
                                            <div style="font-family: monospace; color: #193A60;">AWB: {{ $o->awb_code }}</div>
                                        @endif
                                    </td>
                                    <td style="font-weight: 700;">₹{{ number_format($o->total, 2) }}</td>
                                    <td style="text-align: right;">
                                        <a href="{{ route('admin.orders.show', $o->id) }}" class="btn-admin-white" style="font-size: 11px; padding: 4px 10px;">Open Order →</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p style="color: #78716C; font-size: 0.88rem;">No orders placed by this client yet.</p>
                @endif
            </div>

            <!-- Saved Addresses -->
            <div class="admin-card">
                <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.45rem; margin-bottom: 14px;">Saved Multiple Addresses ({{ $client->addresses->count() }})</h2>
                @if($client->addresses->count() > 0)
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; margin-bottom: 16px;">
                        @foreach($client->addresses as $addr)
                            <div style="border: 1px solid {{ $addr->is_default ? '#D4AF37' : '#EAE0CE' }}; padding: 12px; border-radius: 6px; background: #FAF7F2; font-size: 0.82rem;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                                    <strong style="color: #7D561F;">{{ strtoupper($addr->label) }}</strong>
                                    @if($addr->is_default)<span style="color: #166534; font-weight: 700;">Default</span>@endif
                                </div>
                                <div><strong>{{ $addr->recipient_name }}</strong> ({{ $addr->phone }})</div>
                                <div style="color: #57534E; margin-top: 2px;">{{ $addr->formatted_address }}, {{ $addr->city }}, {{ $addr->state }} - <strong>{{ $addr->postal_code }}</strong></div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <details style="border: 1px dashed #C2A573; padding: 10px 14px; border-radius: 6px;">
                    <summary style="cursor: pointer; font-weight: 600; color: #7D561F;">+ Add Address for Client</summary>
                    <form action="{{ route('admin.clients.address.store', $client->id) }}" method="POST" style="margin-top: 12px;">
                        @csrf
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <input type="text" name="label" value="Home" class="admin-input" placeholder="Label (Home/Office)" required>
                            <input type="text" name="recipient_name" value="{{ $client->name }}" class="admin-input" placeholder="Recipient Name" required>
                            <input type="text" name="phone" value="{{ $client->phone }}" class="admin-input" placeholder="Phone" required>
                            <input type="text" name="postal_code" class="admin-input" placeholder="PIN Code" required>
                            <input type="text" name="address_line1" class="admin-input" placeholder="Address Line 1" style="grid-column: span 2;" required>
                            <input type="text" name="city" class="admin-input" placeholder="City" required>
                            <input type="text" name="state" class="admin-input" placeholder="State" required>
                        </div>
                        <button type="submit" class="btn-admin-gold" style="margin-top: 10px; padding: 7px 16px; font-size: 12px;">Save Client Address</button>
                    </form>
                </details>
            </div>

            <!-- Client Order Queries -->
            <div class="admin-card">
                <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.45rem; margin-bottom: 14px;">Client Order Queries ({{ $queries->count() }})</h2>
                @if($queries->count() > 0)
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        @foreach($queries as $q)
                            <div style="border: 1px solid #EAE0CE; padding: 12px; border-radius: 6px; background: #FAF7F2; display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                                <div>
                                    <strong>{{ $q->ticket_number }} — {{ $q->subject }}</strong>
                                    <div style="font-size: 0.78rem; color: #57534E;">Order {{ $q->order?->order_number }} &bull; {{ strtoupper(str_replace('_', ' ', $q->status)) }}</div>
                                </div>
                                <a href="{{ route('admin.order_queries.show', $q->id) }}" class="btn-admin-gold" style="font-size: 11px; padding: 5px 10px;">Open Thread →</a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p style="color: #78716C; font-size: 0.88rem;">No order queries from this client.</p>
                @endif
            </div>
        </div>

        <!-- Right: Edit Full Client Profile & Password -->
        <div class="admin-card">
            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.45rem; margin-bottom: 14px;">Full Client Profile</h2>
            <form action="{{ route('admin.clients.update', $client->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="admin-form-group">
                    <label class="admin-label">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', $client->name) }}" class="admin-input" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div class="admin-form-group">
                        <label class="admin-label">Primary Mobile *</label>
                        <input type="text" name="phone" value="{{ old('phone', $client->phone) }}" class="admin-input" required>
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Alt Phone</label>
                        <input type="text" name="alt_phone" value="{{ old('alt_phone', $client->alt_phone) }}" class="admin-input">
                    </div>
                </div>
                <div class="admin-form-group">
                    <label class="admin-label">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $client->email) }}" class="admin-input">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div class="admin-form-group">
                        <label class="admin-label">Zodiac Sign</label>
                        <input type="text" name="zodiac_sign" value="{{ old('zodiac_sign', $client->zodiac_sign) }}" class="admin-input">
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Gender</label>
                        <select name="gender" class="admin-select">
                            <option value="">Select</option>
                            <option value="Male" {{ $client->gender === 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ $client->gender === 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ $client->gender === 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div class="admin-form-group">
                        <label class="admin-label">Date of Birth</label>
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $client->date_of_birth?->format('Y-m-d')) }}" class="admin-input">
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-label">Birth Time</label>
                        <input type="text" name="birth_time" value="{{ old('birth_time', $client->birth_time) }}" class="admin-input">
                    </div>
                </div>
                <div class="admin-form-group">
                    <label class="admin-label">Birth Place</label>
                    <input type="text" name="birth_place" value="{{ old('birth_place', $client->birth_place) }}" class="admin-input">
                </div>
                <div class="admin-form-group">
                    <label class="admin-label">Concierge Notes</label>
                    <textarea name="notes" class="admin-textarea" rows="2">{{ old('notes', $client->notes) }}</textarea>
                </div>
                <div class="admin-form-group">
                    <label class="admin-label">Set New Password (Leave blank to keep current)</label>
                    <input type="text" name="new_password" class="admin-input" placeholder="Enter new password for client">
                </div>
                <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 10px;">
                    Save Client Profile
                </button>
            </form>
        </div>
    </div>

@endsection
