@extends('layouts.admin')

@section('title', 'Product Enquiries — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Enquiries')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Product Enquiries</h1>
            <p class="admin-page-sub">Client requests for "Price on request" bespoke pieces and customisations.</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="admin-card" style="padding: 16px 20px; margin-bottom: 20px;">
        <form action="{{ route('admin.enquiries.index') }}" method="GET" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by enquiry #, client name or email..." class="admin-input" style="max-width: 320px;">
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
                    <th>Preferred Size & Qty</th>
                    <th>Status</th>
                    <th>Received</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($enquiries as $enq)
                    <tr>
                        <td>
                            <a href="{{ route('admin.enquiries.show', $enq->id) }}" style="font-weight: 600; color: #1F1D1A; text-decoration: none;">
                                {{ $enq->enquiry_number }}
                            </a>
                        </td>
                        <td>
                            <strong>{{ $enq->product_name }}</strong>
                        </td>
                        <td>
                            <div style="font-weight: 500;">{{ $enq->name }}</div>
                            <div style="font-size: 0.78rem; color: #78716C;">{{ $enq->email }}</div>
                            @if($enq->phone)<div style="font-size: 0.75rem; color: #8C8273;">{{ $enq->phone }}</div>@endif
                        </td>
                        <td>{{ $enq->size ?: '18 cm' }} (Qty: {{ $enq->quantity }})</td>
                        <td>
                            <span class="status-pill status-{{ $enq->status === 'new' ? 'processing' : ($enq->status === 'quoted' ? 'delivered' : 'enquiry') }}">
                                {{ ucfirst(str_replace('_', ' ', $enq->status)) }}
                            </span>
                        </td>
                        <td style="font-size: 0.8rem; color: #78716C;">
                            {{ $enq->created_at->diffForHumans() }}
                        </td>
                        <td style="text-align: right;">
                            <a href="{{ route('admin.enquiries.show', $enq->id) }}" class="btn-admin-table-action">View & Reply</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="padding: 16px 20px; border-top: 1px solid var(--admin-border);">
            {{ $enquiries->links() }}
        </div>
    </div>

@endsection
