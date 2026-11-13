@extends('layouts.admin')

@section('title', 'Coupon Management — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Coupons')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Coupon Management</h1>
            <p class="admin-page-sub">Create, edit, and activate/deactivate coupon codes.</p>
        </div>
        <div class="admin-header-buttons" style="display: flex; gap: 10px;">
            <form action="{{ route('admin.coupons.reset') }}" method="POST" onsubmit="return confirm('Reset coupons to system defaults?');" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-admin-white" style="display: inline-flex; align-items: center; gap: 6px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"></polyline><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path></svg>
                    Reset
                </button>
            </form>
            <button type="button" class="btn-admin-gold" onclick="toggleCouponForm()" style="display: inline-flex; align-items: center; gap: 6px;">
                <span>+</span> New Coupon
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

    <!-- Create Coupon Card (Collapsible) -->
    <div id="newCouponCard" class="admin-card" style="display: none; border: 1.5px solid #D4AF37; background: #FAF9F6; margin-bottom: 25px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #EAE0CE; padding-bottom: 10px;">
            <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #141414; margin: 0;">
                + Create New Promotional Coupon
            </h3>
            <button type="button" class="btn-admin-white" style="font-size: 11px; padding: 4px 10px;" onclick="toggleCouponForm()">✕ Close</button>
        </div>

        <form action="{{ route('admin.coupons.store') }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 15px;">
                <div class="admin-form-group">
                    <label class="admin-label">Coupon Code *</label>
                    <input type="text" name="code" class="admin-input" placeholder="e.g. FESTIVE20" style="text-transform: uppercase; font-weight: 600;" required>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Discount Type *</label>
                    <select name="type" class="admin-select" required>
                        <option value="percentage">% Discount</option>
                        <option value="fixed">Flat ₹ Discount</option>
                    </select>
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Discount Value *</label>
                    <input type="number" step="0.01" name="value" class="admin-input" placeholder="e.g. 10 or 100" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 15px;">
                <div class="admin-form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                        <label class="admin-label" style="margin: 0;">Hindi Description / Subtitle</label>
                        <button type="button" class="voice-dictate-btn" onclick="toggleVoiceDictate('#couponHindiDesc', 'hi')">
                            🎤 बोलें
                        </button>
                    </div>
                    <input type="text" name="description_hindi" id="couponHindiDesc" class="admin-input" placeholder="e.g. 10% छूट — ₹499 से ऊपर के ऑर्डर पर">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">English Description</label>
                    <input type="text" name="description" class="admin-input" placeholder="e.g. 10% off on all spiritual crystals above ₹499">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="admin-form-group">
                    <label class="admin-label">Minimum Order Spend (₹)</label>
                    <input type="number" step="0.01" name="min_spend" class="admin-input" placeholder="e.g. 499">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Max Discount Cap (₹ Optional)</label>
                    <input type="number" step="0.01" name="max_discount" class="admin-input" placeholder="e.g. 500">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Usage Limit (Optional)</label>
                    <input type="number" name="usage_limit" class="admin-input" placeholder="e.g. 100">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="btn-admin-white" onclick="toggleCouponForm()">Cancel</button>
                <button type="submit" class="btn-admin-gold">Create Coupon</button>
            </div>
        </form>
    </div>

    <!-- Coupons Table matching Screenshot 2 -->
    <div class="admin-card" style="padding: 0; overflow: hidden; border: 1.5px solid #EAE0CE;">
        <table class="admin-table">
            <thead>
                <tr style="background: #FAF7F2; border-bottom: 1.5px solid #EAE0CE;">
                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: #78716C; padding: 14px 20px; width: 280px;">CODE</th>
                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: #78716C; padding: 14px 20px;">TYPE</th>
                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: #78716C; padding: 14px 20px;">VALUE</th>
                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: #78716C; padding: 14px 20px;">MIN</th>
                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: #78716C; padding: 14px 20px;">USED</th>
                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: #78716C; padding: 14px 20px;">EXPIRY</th>
                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: #78716C; padding: 14px 20px;">STATUS</th>
                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: #78716C; padding: 14px 20px; text-align: right;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($coupons as $coupon)
                    <tr style="border-bottom: 1px solid #FAF7F2;">
                        <td style="padding: 14px 20px;">
                            <div style="font-family: monospace; font-size: 1.05rem; font-weight: 700; color: #16A34A; letter-spacing: 0.04em;">
                                {{ $coupon->code }}
                            </div>
                            <div style="font-size: 0.8rem; color: #78716C; margin-top: 3px;">
                                {{ $coupon->description_hindi ?: ($coupon->description ?: 'विशेष डिस्काउंट कूपन') }}
                            </div>
                        </td>
                        <td style="font-size: 0.88rem; color: #141414; padding: 14px 20px;">
                            @if($coupon->code === 'FREESHIP' || ($coupon->type === 'fixed' && $coupon->value == 0))
                                Free Delivery
                            @elseif($coupon->type === 'percentage')
                                % Discount
                            @else
                                Flat ₹ Discount
                            @endif
                        </td>
                        <td style="font-size: 0.95rem; font-weight: 600; color: #141414; padding: 14px 20px;">
                            @if($coupon->code === 'FREESHIP' || ($coupon->type === 'fixed' && $coupon->value == 0))
                                —
                            @elseif($coupon->type === 'percentage')
                                {{ rtrim(rtrim(number_format($coupon->value, 2), '0'), '.') }}%
                            @else
                                ₹{{ number_format($coupon->value, 0) }}
                            @endif
                        </td>
                        <td style="font-size: 0.9rem; color: #141414; padding: 14px 20px;">
                            {{ $coupon->min_spend ? '₹'.number_format($coupon->min_spend, 0) : '—' }}
                        </td>
                        <td style="font-size: 0.9rem; color: #141414; padding: 14px 20px;">
                            {{ $coupon->used_count ?? $coupon->usages_count ?? 0 }}
                        </td>
                        <td style="font-size: 0.85rem; color: #78716C; padding: 14px 20px;">
                            {{ $coupon->expires_at ? $coupon->expires_at->format('d/m/Y') : '—' }}
                        </td>
                        <td style="padding: 14px 20px;">
                            @if($coupon->is_active)
                                <span class="status-badge" style="background: #E8F5E9; color: #16A34A; font-weight: 600; font-size: 11px;">Active</span>
                            @else
                                <span class="status-badge" style="background: #F3F4F6; color: #6B7280; font-weight: 600; font-size: 11px;">Inactive</span>
                            @endif
                        </td>
                        <td style="padding: 14px 20px; text-align: right;">
                            <div style="display: inline-flex; align-items: center; gap: 8px;">
                                <button type="button" class="btn-admin-white" style="padding: 6px 8px;" title="Edit" onclick="toggleCouponForm()">
                                    ✏
                                </button>
                                <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" onsubmit="return confirm('Delete coupon {{ $coupon->code }}?');" style="margin: 0; display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-admin-white" style="padding: 6px 8px; color: #DC2626;" title="Delete">
                                        🗑
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 50px 20px; color: #78716C;">
                            No coupon codes configured. Click "+ New Coupon" to create one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        function toggleCouponForm() {
            const card = document.getElementById('newCouponCard');
            if (card.style.display === 'none' || card.style.display === '') {
                card.style.display = 'block';
                card.scrollIntoView({ behavior: 'smooth' });
            } else {
                card.style.display = 'none';
            }
        }
    </script>

@endsection
