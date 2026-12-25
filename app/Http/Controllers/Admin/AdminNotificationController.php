<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\StoreSetting;
use App\Models\ActivityLog;
use App\Services\OrderNotificationService;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
    public function index(Request $request, OrderNotificationService $notifier)
    {
        $notifications = Notification::orderBy('created_at', 'desc')->paginate(20);
        $soundEnabled = (bool) StoreSetting::get('notification_sound_enabled', 1);
        $browserEnabled = (bool) StoreSetting::get('notification_browser_enabled', 0);
        $whatsappAlertEnabled = (bool) StoreSetting::get('notification_whatsapp_alert_enabled', 1);
        $adminPhone = $notifier->getAdminPhone();
        $adminEmail = $notifier->getAdminEmail();
        $customerEmailEnabled = (bool) StoreSetting::get('order_email_customer_enabled', 1);
        $adminEmailEnabled = (bool) StoreSetting::get('order_email_admin_enabled', 1);
        $customerWaEnabled = (bool) StoreSetting::get('order_whatsapp_customer_enabled', 1);
        $adminWaEnabled = (bool) StoreSetting::get('order_whatsapp_admin_enabled', 1);
        $waProvider = (string) StoreSetting::get('whatsapp_provider', 'manual');
        $waMetaPhoneId = (string) StoreSetting::get('whatsapp_meta_phone_id', '');
        $waMetaToken = (string) StoreSetting::get('whatsapp_meta_token', '');
        $waMetaVersion = (string) StoreSetting::get('whatsapp_meta_version', 'v21.0');
        $waWebhookUrl = (string) StoreSetting::get('whatsapp_webhook_url', '');
        $waWebhookToken = (string) StoreSetting::get('whatsapp_webhook_token', '');
        $mailMailer = config('mail.default');

        return view('admin.notifications.index', compact(
            'notifications',
            'soundEnabled',
            'browserEnabled',
            'whatsappAlertEnabled',
            'adminPhone',
            'adminEmail',
            'customerEmailEnabled',
            'adminEmailEnabled',
            'customerWaEnabled',
            'adminWaEnabled',
            'waProvider',
            'waMetaPhoneId',
            'waMetaToken',
            'waMetaVersion',
            'waWebhookUrl',
            'waWebhookToken',
            'mailMailer'
        ));
    }

    public function markAllRead()
    {
        Notification::where('is_read', false)->update(['is_read' => true]);
        ActivityLog::log('Marked all order notifications as read');
        return back()->with('success', 'All notifications marked as read.');
    }

    public function clearAll()
    {
        Notification::truncate();
        ActivityLog::log('Cleared all order notifications');
        return back()->with('success', 'All order notifications cleared.');
    }

    public function updateSettings(Request $request)
    {
        StoreSetting::set('notification_sound_enabled', $request->has('sound_enabled') ? '1' : '0');
        StoreSetting::set('notification_browser_enabled', $request->has('browser_enabled') ? '1' : '0');
        StoreSetting::set('notification_whatsapp_alert_enabled', $request->has('whatsapp_alert_enabled') ? '1' : '0');
        StoreSetting::set('order_email_customer_enabled', $request->has('order_email_customer_enabled') ? '1' : '0');
        StoreSetting::set('order_email_admin_enabled', $request->has('order_email_admin_enabled') ? '1' : '0');
        StoreSetting::set('order_whatsapp_customer_enabled', $request->has('order_whatsapp_customer_enabled') ? '1' : '0');
        StoreSetting::set('order_whatsapp_admin_enabled', $request->has('order_whatsapp_admin_enabled') ? '1' : '0');

        if ($request->filled('admin_phone')) {
            StoreSetting::set('admin_whatsapp_mobile', trim($request->admin_phone));
        }
        if ($request->filled('admin_notification_email')) {
            StoreSetting::set('admin_notification_email', trim($request->admin_notification_email));
        }

        $provider = $request->input('whatsapp_provider', 'manual');
        if (in_array($provider, ['manual', 'meta_cloud', 'webhook'], true)) {
            StoreSetting::set('whatsapp_provider', $provider);
        }
        StoreSetting::set('whatsapp_meta_phone_id', trim((string) $request->input('whatsapp_meta_phone_id', '')));
        if ($request->filled('whatsapp_meta_token')) {
            StoreSetting::set('whatsapp_meta_token', trim((string) $request->input('whatsapp_meta_token')));
        }
        StoreSetting::set('whatsapp_meta_version', trim((string) $request->input('whatsapp_meta_version', 'v21.0')) ?: 'v21.0');
        StoreSetting::set('whatsapp_webhook_url', trim((string) $request->input('whatsapp_webhook_url', '')));
        if ($request->filled('whatsapp_webhook_token')) {
            StoreSetting::set('whatsapp_webhook_token', trim((string) $request->input('whatsapp_webhook_token')));
        }

        ActivityLog::log('Updated order WhatsApp & Email notification settings');
        return back()->with('success', 'Order WhatsApp & Email notification settings saved successfully.');
    }

    public function sendTest(Request $request, OrderNotificationService $notifier)
    {
        $request->validate([
            'test_email' => 'nullable|email',
            'test_phone' => 'nullable|string|max:20',
        ]);

        $email = $request->input('test_email') ?: $notifier->getAdminEmail();
        $phone = $request->input('test_phone') ?: $notifier->getAdminPhone();

        $results = $notifier->sendTestNotifications($email, $phone);
        $parts = [];
        if (isset($results['email'])) {
            $parts[] = "Email ({$results['email']['status']}): {$results['email']['message']}";
        }
        if (isset($results['whatsapp'])) {
            $parts[] = "WhatsApp ({$results['whatsapp']['status']}): {$results['whatsapp']['message']}";
        }

        return back()->with('success', 'Test completed — ' . implode(' | ', $parts));
    }

    public function templates(Request $request)
    {
        $currentTab = $request->query('tab', 'status_update');

        $templates = [
            'order_confirmation' => StoreSetting::get('tpl_order_confirmation', OrderNotificationService::DEFAULT_CUSTOMER_TEMPLATE),
            'admin_new_order' => StoreSetting::get('tpl_admin_new_order', OrderNotificationService::DEFAULT_ADMIN_TEMPLATE),
            'status_update' => StoreSetting::get('tpl_status_update', "नमस्ते {{name}} 🌿\n\nआपके DIVINGEMS ऑर्डर {{orderId}} का स्टेटस अपडेट हुआ है:\n👉 {{status}}\n\nTotal Amount: ₹{{total}}\nअनुमानित डिलीवरी: {{eta}}\n\nट्रैक करें: {{trackUrl}}"),
            'delivery_complete' => StoreSetting::get('tpl_delivery_complete', "नमस्ते {{name}} 🌸\n\nआपका DIVINGEMS ऑर्डर {{orderId}} सफलतापूर्वक डिलीवर हो गया है।\nआशा है कि आपके रत्न एवं आध्यात्मिक सामग्रियाँ आपके जीवन में सुख और शांति लाएँगी।\n\nप्रमाणपत्र एवं केयर गाइड: {{trackUrl}}"),
            'custom_message' => StoreSetting::get('tpl_custom_message', "नमस्ते {{name}} जी,\n\nDIVINGEMS की ओर से सादर अभिवादन। आपके ऑर्डर {{orderId}} के संदर्भ में यह महत्वपूर्ण सूचना है।\n\nकिसी भी सहायता के लिए हमें रिप्लाई करें।"),
        ];

        return view('admin.notifications.templates', compact('templates', 'currentTab'));
    }

    public function updateTemplate(Request $request)
    {
        $tab = $request->input('tab', 'status_update');
        $content = $request->input('template_content');

        StoreSetting::set('tpl_' . $tab, $content);
        ActivityLog::log("Updated WhatsApp notification template: {$tab}");

        return redirect()->route('admin.templates', ['tab' => $tab])->with('success', 'WhatsApp template updated successfully.');
    }

    public function resetTemplate(Request $request)
    {
        $tab = $request->input('tab', 'status_update');
        
        $defaults = [
            'order_confirmation' => OrderNotificationService::DEFAULT_CUSTOMER_TEMPLATE,
            'admin_new_order' => OrderNotificationService::DEFAULT_ADMIN_TEMPLATE,
            'status_update' => "नमस्ते {{name}} 🌿\n\nआपके DIVINGEMS ऑर्डर {{orderId}} का स्टेटस अपडेट हुआ है:\n👉 {{status}}\n\nTotal Amount: ₹{{total}}\nअनुमानित डिलीवरी: {{eta}}\n\nट्रैक करें: {{trackUrl}}",
            'delivery_complete' => "नमस्ते {{name}} 🌸\n\nआपका DIVINGEMS ऑर्डर {{orderId}} सफलतापूर्वक डिलीवर हो गया है।\nआशा है कि आपके रत्न एवं आध्यात्मिक सामग्रियाँ आपके जीवन में सुख और शांति लाएँगी।\n\nप्रमाणपत्र एवं केयर गाइड: {{trackUrl}}",
            'custom_message' => "नमस्ते {{name}} जी,\n\nDIVINGEMS की ओर से सादर अभिवादन। आपके ऑर्डर {{orderId}} के संदर्भ में यह महत्वपूर्ण सूचना है।\n\nकिसी भी सहायता के लिए हमें रिप्लाई करें।",
        ];

        if (isset($defaults[$tab])) {
            StoreSetting::set('tpl_' . $tab, $defaults[$tab]);
        }

        return redirect()->route('admin.templates', ['tab' => $tab])->with('success', 'Template reset to default.');
    }
}
