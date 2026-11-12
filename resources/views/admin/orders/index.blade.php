@extends('layouts.admin')

@section('title', 'Orders Management — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Orders')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Orders Management</h1>
            <p class="admin-page-sub">Track online orders, verified payments, and shipping statuses.</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="admin-card" style="padding: 16px 20px; margin-bottom: 20px;">
        <form action="{{ route('admin.orders.index') }}" method="GET" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by order #, name or email..." class="admin-input" style="max-width: 300px;">
            <select name="status" class="admin-select" style="max-width: 200px;" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                <option value="enquiry" {{ request('status') == 'enquiry' ? 'selected' : '' }}>Enquiry</option>
                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit" class="btn-admin-gold" style="padding: 9px 16px;">Filter</button>
            <a href="{{ route('admin.orders.index') }}" class="btn-admin-white" style="padding: 9px 16px;">Reset</a>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="admin-card" style="padding: 0; overflow: hidden;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Pieces</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $o)
                    <tr>
                        <td>
                            <a href="{{ route('admin.orders.show', $o->id) }}" style="font-weight: 600; color: #1F1D1A; text-decoration: none;">
                                {{ $o->order_number }}
                            </a>
                        </td>
                        <td>
                            <div style="font-weight: 500;">{{ $o->customer_name }}</div>
                            <div style="font-size: 0.78rem; color: #78716C;">{{ $o->customer_email }}</div>
                        </td>
                        <td>
                            @foreach($o->items as $item)
                                <div style="font-size: 0.82rem;">{{ $item->product_name }} ({{ $item->quantity }})</div>
                            @endforeach
                        </td>
                        <td style="font-family: 'Cormorant Garamond', serif; font-size: 1.15rem; font-weight: 600; color: #7D561F;">
                            ₹{{ number_format($o->total, 2) }}
                        </td>
                        <td>
                            <span style="font-size: 0.8rem; text-transform: uppercase;">{{ $o->payment_method }}</span>
                            <div style="font-size: 0.75rem; color: {{ $o->payment_status == 'paid' ? '#2E7D32' : '#D97706' }};">
                                {{ ucfirst($o->payment_status) }}
                            </div>
                        </td>
                        <td>
                            <span class="status-pill status-{{ strtolower($o->order_status) }}">
                                {{ ucfirst($o->order_status) }}
                            </span>
                        </td>
                        <td style="font-size: 0.8rem; color: #78716C;">
                            {{ $o->created_at->format('M d, Y') }}
                        </td>
                        <td style="text-align: right;">
                            <a href="{{ route('admin.orders.show', $o->id) }}" class="btn-admin-table-action">View Details</a>
                            <a href="{{ route('admin.orders.invoice', $o->id) }}" target="_blank" class="btn-admin-table-action">Invoice</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="padding: 16px 20px; border-top: 1px solid var(--admin-border);">
            {{ $orders->links() }}
        </div>
    </div>

@endsection
