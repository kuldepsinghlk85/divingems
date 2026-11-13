<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\StoreSetting;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = Notification::orderBy('created_at', 'desc')->paginate(20);
        $soundEnabled = (bool) StoreSetting::get('notification_sound_enabled', 1);
        $browserEnabled = (bool) StoreSetting::get('notification_browser_enabled', 0);
        $whatsappAlertEnabled = (bool) StoreSetting::get('notification_whatsapp_alert_enabled', 1);
        $adminPhone = StoreSetting::get('admin_whatsapp_mobile', '+919991841515');

        return view('admin.notifications.index', compact(
            'notifications',
            'soundEnabled',
            'browserEnabled',
            'whatsappAlertEnabled',
            'adminPhone'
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
        if ($request->filled('admin_phone')) {
            StoreSetting::set('admin_whatsapp_mobile', $request->admin_phone);
        }

        ActivityLog::log('Updated notification delivery preferences');
        return back()->with('success', 'Notification preferences saved.');
    }

    public function templates(Request $request)
    {
        $currentTab = $request->query('tab', 'status_update');

        $templates = [
            'order_confirmation' => StoreSetting::get('tpl_order_confirmation', "नमस्ते {{name}} 🌿\n\nDIVINGEMS से आपका ऑर्डर {{orderId}} सफलतापूर्वक कन्फर्म हो गया है!\n👉 स्थिति: {{status}}\n\nTotal Amount: ₹{{total}}\nसामग्री: {{items}}\nडिलीवरी पता: {{address}}\n\nट्रैक करें: {{trackUrl}}\n\nशुभकामनाएँ,\nDIVINGEMS टीम"),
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
            'order_confirmation' => "नमस्ते {{name}} 🌿\n\nDIVINGEMS से आपका ऑर्डर {{orderId}} सफलतापूर्वक कन्फर्म हो गया है!\n👉 स्थिति: {{status}}\n\nTotal Amount: ₹{{total}}\nसामग्री: {{items}}\nडिलीवरी पता: {{address}}\n\nट्रैक करें: {{trackUrl}}\n\nशुभकामनाएँ,\nDIVINGEMS टीम",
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
