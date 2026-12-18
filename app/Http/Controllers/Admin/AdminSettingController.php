<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use App\Models\Coupon;
use App\Models\SubscriptionReminder;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminSettingController extends Controller
{
    public function settings()
    {
        $settings = StoreSetting::all()->pluck('setting_value', 'setting_key');
        return view('admin.settings.index', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $fields = $request->except(['_token', 'payment_qr_image', 'cashfree_enabled', 'cashfree_secret_key', 'cashfree_webhook_secret']);

        foreach ($fields as $key => $val) {
            StoreSetting::set($key, $val);
        }

        // Cashfree toggles & secrets (preserve existing secret if left blank)
        $cfEnabled = $request->boolean('cashfree_enabled');
        StoreSetting::set('cashfree_enabled', $cfEnabled ? '1' : '0');

        if ($request->filled('cashfree_secret_key')) {
            StoreSetting::set('cashfree_secret_key', trim((string) $request->input('cashfree_secret_key')));
        }
        if ($request->filled('cashfree_webhook_secret')) {
            StoreSetting::set('cashfree_webhook_secret', trim((string) $request->input('cashfree_webhook_secret')));
        }

        $appId = trim((string) StoreSetting::get('cashfree_app_id', ''));
        $secretKey = trim((string) StoreSetting::get('cashfree_secret_key', ''));
        StoreSetting::set('payments_configured', ($cfEnabled && $appId !== '' && $secretKey !== '') ? '1' : '0');

        if ($request->hasFile('payment_qr_image')) {
            $request->validate([
                'payment_qr_image' => 'image|mimes:png,jpg,jpeg,webp|max:2048',
            ]);
            $file = $request->file('payment_qr_image');
            $dir = public_path('images/payments');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = 'payment-qr-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            StoreSetting::set('payment_qr_image', 'images/payments/' . $filename);
        }

        ActivityLog::log('Updated store settings', 'StoreSetting');

        return back()->with('success', 'Store settings & Cashfree Payment Gateway configuration saved.');
    }

    public function testCashfree(\App\Services\CashfreeService $cashfree)
    {
        $result = $cashfree->testConnection();
        return response()->json($result, $result['success'] ? 200 : 422);
    }

    public function coupons()
    {
        $coupons = Coupon::withCount('usages')->orderBy('id', 'desc')->get();
        return view('admin.settings.coupons', compact('coupons'));
    }

    public function storeCoupon(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code',
            'description' => 'nullable|string|max:255',
            'description_hindi' => 'nullable|string|max:255',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'min_spend' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
        ]);

        $data['code'] = strtoupper(trim($data['code']));
        $data['is_active'] = true;

        Coupon::create($data);

        ActivityLog::log('Created coupon ' . $data['code'], 'Coupon');

        return back()->with('success', 'Coupon created successfully.');
    }

    public function destroyCoupon($id)
    {
        $coupon = Coupon::findOrFail($id);
        $code = $coupon->code;
        $coupon->delete();

        ActivityLog::log('Deleted coupon ' . $code, 'Coupon');

        return back()->with('success', "Coupon {$code} removed.");
    }

    public function resetCoupons()
    {
        Coupon::query()->delete();

        Coupon::create([
            'code' => 'DIVI10',
            'description' => '10% discount on orders above ₹499',
            'description_hindi' => '10% छूट — ₹499 से ऊपर के ऑर्डर पर',
            'type' => 'percentage',
            'value' => 10.00,
            'min_spend' => 499.00,
            'used_count' => 3,
            'is_active' => true,
        ]);

        Coupon::create([
            'code' => 'GEMS100',
            'description' => 'Flat ₹100 discount on orders above ₹999',
            'description_hindi' => '₹999+ ऑर्डर पर ₹100 की सीधी छूट',
            'type' => 'fixed',
            'value' => 100.00,
            'min_spend' => 999.00,
            'used_count' => 0,
            'is_active' => true,
        ]);

        Coupon::create([
            'code' => 'FREESHIP',
            'description' => 'Free insured delivery on orders above ₹299',
            'description_hindi' => 'मुफ़्त डिलीवरी — ₹299 से ऊपर',
            'type' => 'fixed',
            'value' => 0.00,
            'min_spend' => 299.00,
            'used_count' => 0,
            'is_active' => true,
        ]);

        ActivityLog::log('Reset coupons to system defaults', 'Coupon');

        return back()->with('success', 'Coupons reset to defaults.');
    }

    /**
     * Subscriptions & Reminders
     * Strict requirement: Keep disabled until its rules and delivery channel are configured.
     */
    public function subscriptions(Request $request)
    {
        $tab = $request->query('tab', 'all');
        $search = $request->query('search');

        $query = SubscriptionReminder::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_name_hindi', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('plan_name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $now = Carbon::now();
        $inTenDays = Carbon::now()->addDays(10);

        if ($tab === 'due_soon') {
            $query->where('is_active', true)
                  ->whereBetween('next_reminder_at', [$now, $inTenDays]);
        } elseif ($tab === 'active') {
            $query->where('is_active', true);
        } elseif ($tab === 'paused') {
            $query->where('is_active', false);
        }

        $reminders = $query->orderBy('next_reminder_at', 'asc')->paginate(15)->appends($request->query());

        // Stats
        $totalSubscribers = SubscriptionReminder::count();
        $activeSubscribers = SubscriptionReminder::where('is_active', true)->count();
        $dueInTenDays = SubscriptionReminder::where('is_active', true)
            ->whereBetween('next_reminder_at', [$now, $inTenDays])
            ->count();
        $monthlyValue = SubscriptionReminder::where('is_active', true)->sum('amount');

        $serviceEnabled = (bool) StoreSetting::get('subscription_service_enabled', 0);
        $smsChannelConfigured = (bool) StoreSetting::get('sms_channel_configured', 0);
        $emailChannelConfigured = (bool) StoreSetting::get('email_channel_configured', 0);

        return view('admin.settings.subscriptions', compact(
            'reminders',
            'tab',
            'search',
            'totalSubscribers',
            'activeSubscribers',
            'dueInTenDays',
            'monthlyValue',
            'serviceEnabled',
            'smsChannelConfigured',
            'emailChannelConfigured'
        ));
    }

    public function updateSubscriptions(Request $request)
    {
        $enabled = $request->boolean('subscription_service_enabled');
        
        // Cannot enable unless at least one delivery channel is configured
        $emailConfigured = (bool) StoreSetting::get('email_channel_configured', 0);
        $smsConfigured = (bool) StoreSetting::get('sms_channel_configured', 0);

        if ($enabled && !$emailConfigured && !$smsConfigured) {
            return back()->with('error', 'Cannot enable automated subscriptions: neither Email nor SMS delivery channels have credentials configured.');
        }

        StoreSetting::set('subscription_service_enabled', $enabled ? '1' : '0', 'subscriptions');

        ActivityLog::log('Toggled subscription module status to ' . ($enabled ? 'Enabled' : 'Disabled'));

        return back()->with('success', 'Subscription & Reminders settings updated.');
    }

    public function storeReminder(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_name_hindi' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:255',
            'plan_name' => 'required|string|max:255',
            'reminder_type' => 'required|string|max:50',
            'frequency' => 'required|string|max:50',
            'amount' => 'nullable|numeric|min:0',
            'next_reminder_at' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['amount'] = $validated['amount'] ?? 0;

        SubscriptionReminder::create($validated);

        ActivityLog::log('Created new subscription reminder for ' . $validated['customer_name']);

        return back()->with('success', 'Subscription & reminder client added successfully.');
    }

    public function toggleReminder($id)
    {
        $reminder = SubscriptionReminder::findOrFail($id);
        $reminder->is_active = !$reminder->is_active;
        $reminder->save();

        ActivityLog::log('Toggled subscription status for ' . $reminder->customer_name . ' to ' . ($reminder->is_active ? 'Active' : 'Paused'));

        return back()->with('success', 'Subscription status updated for ' . $reminder->customer_name);
    }

    public function activity()
    {
        $logs = ActivityLog::orderBy('id', 'desc')->paginate(25);
        return view('admin.settings.activity', compact('logs'));
    }

    public function clearActivity()
    {
        ActivityLog::truncate();
        return back()->with('success', 'Activity logs cleared.');
    }
}
