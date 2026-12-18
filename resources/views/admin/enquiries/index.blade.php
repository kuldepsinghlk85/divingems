@extends('layouts.admin')

@section('title', 'Product Enquiries — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Enquiries')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Product Enquiries &amp; Processing</h1>
            <p class="admin-page-sub">Manage all incoming product enquiries, send quotations, follow up via WhatsApp/Email, and convert to orders.</p>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Status Summary Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 14px; margin-bottom: 20px;">
        <a href="{{ route('admin.enquiries.index') }}" class="admin-card" style="padding: 16px; text-decoration: none; border-left: 4px solid #141414; margin-bottom: 0;">
            <div style="font-size: 11px; text-transform: uppercase; color: #78716C; font-weight: 700;">All Enquiries</div>
            <div style="font-family: 'Cormorant Garamond', serif; font-size: 1.9rem; font-weight: 700; color: #141414;">{{ $counts['all'] ?? 0 }}</div>
        </a>
        <a href="{{ route('admin.enquiries.index', ['status' => 'new']) }}" class="admin-card" style="padding: 16px; text-decoration: none; border-left: 4px solid #D97706; margin-bottom: 0;">
            <div style="font-size: 11px; text-transform: uppercase; color: #92400E; font-weight: 700;">New</div>
            <div style="font-family: 'Cormorant Garamond', serif; font-size: 1.9rem; font-weight: 700; color: #D97706;">{{ $counts['new'] ?? 0 }}</div>
        </a>
        <a href="{{ route('admin.enquiries.index', ['status' => 'in_progress']) }}" class="admin-card" style="padding: 16px; text-decoration: none; border-left: 4px solid #2563EB; margin-bottom: 0;">
            <div style="font-size: 11px; text-transform: uppercase; color: #1E40AF; font-weight: 700;">In Progress</div>
            <div style="font-family: 'Cormorant Garamond', serif; font-size: 1.9rem; font-weight: 700; color: #2563EB;">{{ $counts['in_progress'] ?? 0 }}</div>
        </a>
        <a href="{{ route('admin.enquiries.index', ['status' => 'quoted']) }}" class="admin-card" style="padding: 16px; text-decoration: none; border-left: 4px solid #16A34A; margin-bottom: 0;">
            <div style="font-size: 11px; text-transform: uppercase; color: #166534; font-weight: 700;">Quoted</div>
            <div style="font-family: 'Cormorant Garamond', serif; font-size: 1.9rem; font-weight: 700; color: #16A34A;">{{ $counts['quoted'] ?? 0 }}</div>
        </a>
        <a href="{{ route('admin.enquiries.index', ['status' => 'closed']) }}" class="admin-card" style="padding: 16px; text-decoration: none; border-left: 4px solid #6B7280; margin-bottom: 0;">
            <div style="font-size: 11px; text-transform: uppercase; color: #4B5563; font-weight: 700;">Closed / Converted</div>
            <div style="font-family: 'Cormorant Garamond', serif; font-size: 1.9rem; font-weight: 700; color: #4B5563;">{{ $counts['closed'] ?? 0 }}</div>
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="admin-card" style="padding: 16px 20px; margin-bottom: 20px;">
        <form action="{{ route('admin.enquiries.index') }}" method="GET" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by enquiry #, client name, phone, email or product..." class="admin-input" style="max-width: 360px;">
            <select name="status" class="admin-select" style="max-width: 180px;" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New</option>
                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="quoted" {{ request('status') == 'quoted' ? 'selected' : '' }}>Quoted</option>
                <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
            </select>
            <button type="submit" class="btn-admin-gold" style="padding: 9px 16px;">Filter</button>
            <a href="{{ route('admin.enquiries.index') }}" class="btn-admin-white" style="padding: 9px 16px;">Reset</a>
        </form>
    </div>

    <!-- Enquiries Table -->
    <div class="admin-card" style="padding: 0; overflow: hidden;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Enquiry #</th>
                    <th>Requested Piece</th>
                    <th>Client Details</th>
                    <th>Size &amp; Qty</th>
                    <th>Status</th>
                    <th>Received</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enquiries as $enq)
                    <tr>
                        <td>
                            <a href="{{ route('admin.enquiries.show', $enq->id) }}" style="font-weight: 700; color: #9C712C; text-decoration: none;">
                                {{ $enq->enquiry_number }}
                            </a>
                        </td>
                        <td>
                            <strong>{{ $enq->product_name }}</strong>
                            @if($enq->message)
                                <div style="font-size: 0.76rem; color: #78716C; max-width: 240px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ $enq->message }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $enq->name }}</div>
                            <div style="font-size: 0.78rem; color: #78716C;">{{ $enq->email }}</div>
                            @if($enq->phone)<div style="font-size: 0.76rem; color: #166534; font-weight: 600;">{{ $enq->phone }}</div>@endif
                        </td>
                        <td>{{ $enq->size ?: 'Standard' }} (Qty: {{ $enq->quantity }})</td>
                        <td>
                            @php
                                $badgeStyle = match($enq->status) {
                                    'new' => 'background:#FEF3C7; color:#92400E;',
                                    'in_progress' => 'background:#DBEAFE; color:#1E40AF;',
                                    'quoted' => 'background:#DCFCE7; color:#166534;',
                                    default => 'background:#F3F4F6; color:#374151;',
                                };
                            @endphp
                            <span style="font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 12px; {{ $badgeStyle }}">
                                {{ ucfirst(str_replace('_', ' ', $enq->status)) }}
                            </span>
                        </td>
                        <td style="font-size: 0.8rem; color: #78716C;">
                            {{ $enq->created_at->diffForHumans() }}
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <a href="{{ route('admin.enquiries.show', $enq->id) }}" class="btn-admin-table-action">Process Enquiry →</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 36px; color: #78716C;">
                            No enquiries found matching your filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="padding: 16px 20px; border-top: 1px solid var(--admin-border);">
            {{ $enquiries->links() }}
        </div>
    </div>

@endsection
