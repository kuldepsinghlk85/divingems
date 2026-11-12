<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use App\Models\Coupon;
use App\Models\SubscriptionReminder;
use App\Models\ActivityLog;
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
        $fields = $request->except(['_token']);

        foreach ($fields as $key => $val) {
            StoreSetting::set($key, $val);
        }

        ActivityLog::log('Updated store settings', 'StoreSetting');

        return back()->with('success', 'Store settings updated successfully.');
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
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:1',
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

    /**
     * Subscriptions & Reminders
     * Strict requirement: Keep disabled until its rules and delivery channel are configured.
     */
    public function subscriptions()
    {
        $reminders = SubscriptionReminder::orderBy('id', 'desc')->paginate(15);
        $serviceEnabled = (bool) StoreSetting::get('subscription_service_enabled', 0);
        $smsChannelConfigured = (bool) StoreSetting::get('sms_channel_configured', 0);
        $emailChannelConfigured = (bool) StoreSetting::get('email_channel_configured', 0);

        return view('admin.settings.subscriptions', compact(
            'reminders',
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

    public function activity()
    {
        $logs = ActivityLog::orderBy('id', 'desc')->paginate(25);
        return view('admin.settings.activity', compact('logs'));
    }
}
