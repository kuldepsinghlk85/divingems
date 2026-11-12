@extends('layouts.admin')

@section('title', 'Coupons & Vouchers — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Coupons')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Coupons & Promotional Vouchers</h1>
            <p class="admin-page-sub">Manage celebratory discounts and private client promotion codes.</p>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20;">
            {{ session('success') }}
        </div>
    @endif

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        <!-- Coupon List -->
        <div class="admin-card">
            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px;">Active Vouchers ({{ $coupons->count() }})</h2>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Type & Discount</th>
                        <th>Min Spend</th>
                        <th>Usage Count</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($coupons as $coupon)
                        <tr>
                            <td>
                                <strong style="font-family: monospace; font-size: 0.95rem; color: #141414; letter-spacing: 0.05em; background: #FAF9F6; padding: 3px 8px; border: 1px solid #E8E5DF; border-radius: 3px;">
                                    {{ $coupon->code }}
                                </strong>
                            </td>
                            <td>
                                @if($coupon->type === 'percentage')
                                    <span style="color: #A67C37; font-weight: 600;">{{ $coupon->value }}% OFF</span>
                                    @if($coupon->max_discount)
                                        <span style="font-size: 0.75rem; color: #7A7670;">(Up to ₹{{ number_format($coupon->max_discount) }})</span>
                                    @endif
                                @else
                                    <span style="color: #A67C37; font-weight: 600;">₹{{ number_format($coupon->value) }} FLAT OFF</span>
                                @endif
                            </td>
                            <td>
                                @if($coupon->min_spend)
                                    ₹{{ number_format($coupon->min_spend) }}
                                @else
                                    <span style="color: #7A7670;">None</span>
                                @endif
                            </td>
                            <td>
                                <span>{{ $coupon->usages_count }}</span>
                                @if($coupon->usage_limit)
                                    <span style="font-size: 0.75rem; color: #7A7670;"> / {{ $coupon->usage_limit }}</span>
                                @endif
                            </td>
                            <td>
                                @if($coupon->is_active)
                                    <span class="status-badge status-delivered">ACTIVE</span>
                                @else
                                    <span class="status-badge status-cancelled">INACTIVE</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Create Coupon Form -->
        <div class="admin-card">
            <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 14px;">Issue New Coupon</h3>

            <form action="{{ route('admin.coupons.store') }}" method="POST">
                @csrf
                <div class="admin-form-group">
                    <label class="admin-label">Coupon Code *</label>
                    <input type="text" name="code" class="admin-input" placeholder="e.g. FESTIVE20" style="text-transform: uppercase;" required>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Discount Type *</label>
                    <select name="type" class="admin-select" required>
                        <option value="percentage">Percentage (%) Discount</option>
                        <option value="fixed">Fixed Amount (₹) Off</option>
                    </select>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Discount Value *</label>
                    <input type="number" name="value" class="admin-input" placeholder="e.g. 10 for 10% or 500 for ₹500" step="0.01" min="1" required>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Minimum Cart Subtotal (₹)</label>
                    <input type="number" name="min_spend" class="admin-input" placeholder="e.g. 2500" step="1">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Maximum Discount Cap (₹) - For % only</label>
                    <input type="number" name="max_discount" class="admin-input" placeholder="e.g. 1000" step="1">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Total Usage Limit</label>
                    <input type="number" name="usage_limit" class="admin-input" placeholder="Leave empty for unlimited" min="1">
                </div>

                <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 12px; margin-top: 10px;">
                    Create & Activate Voucher
                </button>
            </form>
        </div>
    </div>

@endsection
